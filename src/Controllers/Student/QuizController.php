<?php
/**
 * Contrôleur Quiz Étudiant
 * Edusphere - Plateforme E-Learning
 */

namespace App\Controllers\Student;

use App\Controllers\Controller;
use App\Models\Quiz;
use App\Models\Enrollment;
use App\Models\Badge;

class QuizController extends Controller {
    private Quiz $quizModel;
    private Enrollment $enrollmentModel;
    private Badge $badgeModel;

    public function __construct() {
        $this->quizModel = new Quiz();
        $this->enrollmentModel = new Enrollment();
        $this->badgeModel = new Badge();
    }

    /**
     * Afficher un quiz
     */
    public function show(string $quizId): void {
        require_role('student');

        $userId = current_user()['id'];
        $db = \Database::getInstance();
        
        $quiz = $db->fetchOne(
            "SELECT q.*, cs.course_id, cs.title as section_title, c.title as course_title
             FROM quizzes q
             JOIN course_sections cs ON q.section_id = cs.id
             JOIN courses c ON cs.course_id = c.id
             WHERE q.id = :id",
            ['id' => $quizId]
        );

        if (!$quiz) {
            $this->redirect('/student/courses', ['error' => 'Quiz non trouvé.']);
        }

        // Vérifier l'inscription au cours
        if (!$this->enrollmentModel->isEnrolled($quiz['course_id'], $userId)) {
            $this->redirect('/courses/' . $quiz['course_id'], ['error' => 'Vous devez être inscrit au cours.']);
        }

        // Récupérer les questions
        $questions = $db->fetchAll(
            "SELECT * FROM quiz_questions WHERE quiz_id = :quiz_id ORDER BY order_index",
            ['quiz_id' => $quizId]
        );

        foreach ($questions as &$question) {
            $question['answers'] = $db->fetchAll(
                "SELECT id, answer_text, order_index FROM quiz_answers 
                 WHERE question_id = :question_id ORDER BY order_index",
                ['question_id' => $question['id']]
            );
        }

        // Récupérer les tentatives précédentes
        $attempts = $db->fetchAll(
            "SELECT * FROM quiz_attempts 
             WHERE quiz_id = :quiz_id AND student_id = :student_id
             ORDER BY completed_at DESC",
            ['quiz_id' => $quizId, 'student_id' => $userId]
        );

        $this->view('quiz.show', [
            'quiz' => $quiz,
            'questions' => $questions,
            'attempts' => $attempts
        ]);
    }

    /**
     * Soumettre un quiz
     */
    public function submit(string $quizId): void {
        require_role('student');

        if (!verify_csrf($_POST['csrf_token'] ?? '')) {
            $this->json(['error' => 'Session expirée'], 403);
        }

        $userId = current_user()['id'];
        $db = \Database::getInstance();
        
        $quiz = $db->fetchOne(
            "SELECT q.*, cs.course_id FROM quizzes q
             JOIN course_sections cs ON q.section_id = cs.id
             WHERE q.id = :id",
            ['id' => $quizId]
        );

        if (!$quiz) {
            $this->json(['error' => 'Quiz non trouvé'], 404);
        }

        // Vérifier l'inscription
        if (!$this->enrollmentModel->isEnrolled($quiz['course_id'], $userId)) {
            $this->json(['error' => 'Accès refusé'], 403);
        }

        $answers = $_POST['answers'] ?? [];
        
        // Récupérer les questions avec les bonnes réponses
        $questions = $db->fetchAll(
            "SELECT qq.id, qq.points, qa.id as correct_answer_id
             FROM quiz_questions qq
             JOIN quiz_answers qa ON qq.id = qa.question_id AND qa.is_correct = 1
             WHERE qq.quiz_id = :quiz_id",
            ['quiz_id' => $quizId]
        );

        $score = 0;
        $maxScore = 0;
        $results = [];

        foreach ($questions as $question) {
            $maxScore += $question['points'];
            $userAnswer = $answers[$question['id']] ?? null;
            $isCorrect = ($userAnswer === $question['correct_answer_id']);
            
            if ($isCorrect) {
                $score += $question['points'];
            }

            $results[$question['id']] = [
                'correct' => $isCorrect,
                'correct_answer_id' => $question['correct_answer_id'],
                'user_answer_id' => $userAnswer
            ];
        }

        $percentage = $maxScore > 0 ? round(($score / $maxScore) * 100) : 0;
        $passed = $percentage >= $quiz['passing_score'];

        // Créer la tentative
        $attemptId = $this->generateUUID();
        $db->insert('quiz_attempts', [
            'id' => $attemptId,
            'quiz_id' => $quizId,
            'student_id' => $userId,
            'score' => $score,
            'max_score' => $maxScore,
            'passed' => $passed,
            'completed_at' => date('Y-m-d H:i:s')
        ]);

        // Enregistrer les réponses
        foreach ($answers as $questionId => $answerId) {
            $isCorrect = $results[$questionId]['correct'] ?? false;
            $responseId = $this->generateUUID();
            $db->insert('quiz_responses', [
                'id' => $responseId,
                'attempt_id' => $attemptId,
                'question_id' => $questionId,
                'selected_answer_id' => $answerId,
                'is_correct' => $isCorrect
            ]);
        }

        // Vérifier les badges
        if ($passed) {
            $this->checkQuizBadges($userId);
        }

        $this->json([
            'success' => true,
            'attempt_id' => $attemptId,
            'score' => $score,
            'max_score' => $maxScore,
            'percentage' => $percentage,
            'passed' => $passed,
            'results' => $results
        ]);
    }

    /**
     * Voir les résultats d'une tentative
     */
    public function results(string $attemptId): void {
        require_role('student');

        $userId = current_user()['id'];
        $db = \Database::getInstance();
        
        $attempt = $db->fetchOne(
            "SELECT qa.*, q.title as quiz_title, q.passing_score, 
                    cs.title as section_title, c.title as course_title
             FROM quiz_attempts qa
             JOIN quizzes q ON qa.quiz_id = q.id
             JOIN course_sections cs ON q.section_id = cs.id
             JOIN courses c ON cs.course_id = c.id
             WHERE qa.id = :id AND qa.student_id = :student_id",
            ['id' => $attemptId, 'student_id' => $userId]
        );

        if (!$attempt) {
            $this->redirect('/student/courses', ['error' => 'Tentative non trouvée.']);
        }

        // Récupérer les réponses détaillées
        $responses = $db->fetchAll(
            "SELECT qr.*, qq.question, qq.points,
                    ua.answer_text as user_answer,
                    ca.answer_text as correct_answer
             FROM quiz_responses qr
             JOIN quiz_questions qq ON qr.question_id = qq.id
             LEFT JOIN quiz_answers ua ON qr.selected_answer_id = ua.id
             JOIN quiz_answers ca ON qq.id = ca.question_id AND ca.is_correct = 1
             WHERE qr.attempt_id = :attempt_id
             ORDER BY qq.order_index",
            ['attempt_id' => $attemptId]
        );

        $this->view('quiz.results', [
            'attempt' => $attempt,
            'responses' => $responses
        ]);
    }

    /**
     * Vérifier et attribuer les badges quiz
     */
    private function checkQuizBadges(string $userId): void {
        $db = \Database::getInstance();
        
        // Compter les quiz réussis
        $passedCount = $db->fetchOne(
            "SELECT COUNT(*) as count FROM quiz_attempts 
             WHERE student_id = :student_id AND passed = 1",
            ['student_id' => $userId]
        )['count'];

        $this->badgeModel->checkAndAward($userId, 'quizzes_passed', $passedCount);
    }

    private function generateUUID(): string {
        return sprintf(
            '%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
            mt_rand(0, 0xffff), mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0x0fff) | 0x4000,
            mt_rand(0, 0x3fff) | 0x8000,
            mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
        );
    }
}
