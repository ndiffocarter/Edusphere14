<?php
/**
 * Contrôleur Quiz
 * Edusphere - Plateforme E-Learning
 */

namespace App\Controllers;

use App\Models\Quiz;
use App\Models\Enrollment;
use App\Models\Badge;
use App\Models\Notification;

class QuizController extends Controller {
    private Quiz $quizModel;

    public function __construct() {
        $this->quizModel = new Quiz();
    }

    /**
     * Afficher un quiz
     */
    public function show(string $quizId): void {
        require_auth();

        $quiz = $this->quizModel->getWithQuestions($quizId);
        if (!$quiz) {
            redirect('/student/courses', ['error' => 'Quiz non trouvé']);
        }

        // Vérifier l'accès (étudiant inscrit ou professeur propriétaire)
        $enrollment = new Enrollment();
        $db = \Database::getInstance();
        
        $course = $db->fetchOne("
            SELECT c.* FROM courses c
            JOIN course_sections cs ON c.id = cs.course_id
            WHERE cs.id = :section_id
        ", ['section_id' => $quiz['section_id']]);

        $hasAccess = ($course['professor_id'] === $_SESSION['user_id']) ||
                     $enrollment->isEnrolled($_SESSION['user_id'], $course['id']);

        if (!$hasAccess) {
            redirect('/courses', ['error' => 'Accès non autorisé']);
        }

        // Récupérer les tentatives précédentes
        $attempts = $this->quizModel->getStudentAttempts($quizId, $_SESSION['user_id']);

        $this->view('quiz.show', [
            'quiz' => $quiz,
            'attempts' => $attempts,
            'canRetake' => true // Logique personnalisable
        ]);
    }

    /**
     * Soumettre les réponses d'un quiz
     */
    public function submit(string $quizId): void {
        require_auth();

        $quiz = $this->quizModel->getWithQuestions($quizId);
        if (!$quiz) {
            $this->json(['error' => 'Quiz non trouvé'], 404);
        }

        $answers = $_POST['answers'] ?? [];
        
        // Calculer le score
        $score = 0;
        $maxScore = 0;
        $responses = [];

        foreach ($quiz['questions'] as $question) {
            $maxScore += $question['points'];
            $selectedAnswerId = $answers[$question['id']] ?? null;
            $isCorrect = false;

            if ($selectedAnswerId) {
                foreach ($question['answers'] as $answer) {
                    if ($answer['id'] === $selectedAnswerId && $answer['is_correct']) {
                        $isCorrect = true;
                        $score += $question['points'];
                        break;
                    }
                }
            }

            $responses[] = [
                'question_id' => $question['id'],
                'selected_answer_id' => $selectedAnswerId,
                'is_correct' => $isCorrect
            ];
        }

        $passed = ($maxScore > 0) && (($score / $maxScore * 100) >= $quiz['passing_score']);

        // Enregistrer la tentative
        $attemptId = $this->quizModel->createAttempt([
            'student_id' => $_SESSION['user_id'],
            'quiz_id' => $quizId,
            'score' => $score,
            'max_score' => $maxScore,
            'passed' => $passed
        ]);

        // Enregistrer les réponses
        foreach ($responses as $response) {
            $response['attempt_id'] = $attemptId;
            $this->quizModel->createResponse($response);
        }

        // Vérifier les badges
        $this->checkQuizBadges($_SESSION['user_id']);

        // Notification si réussi
        if ($passed) {
            $notification = new Notification();
            $notification->create([
                'user_id' => $_SESSION['user_id'],
                'type' => 'quiz_passed',
                'title' => 'Quiz réussi !',
                'message' => "Félicitations ! Vous avez réussi le quiz \"{$quiz['title']}\" avec un score de {$score}/{$maxScore}."
            ]);
        }

        $this->json([
            'success' => true,
            'score' => $score,
            'max_score' => $maxScore,
            'percentage' => $maxScore > 0 ? round($score / $maxScore * 100) : 0,
            'passed' => $passed,
            'passing_score' => $quiz['passing_score']
        ]);
    }

    /**
     * Résultats d'une tentative
     */
    public function results(string $attemptId): void {
        require_auth();

        $db = \Database::getInstance();
        
        $attempt = $db->fetchOne("
            SELECT qa.*, q.title as quiz_title, q.passing_score
            FROM quiz_attempts qa
            JOIN quizzes q ON qa.quiz_id = q.id
            WHERE qa.id = :attempt_id AND qa.student_id = :student_id
        ", [
            'attempt_id' => $attemptId,
            'student_id' => $_SESSION['user_id']
        ]);

        if (!$attempt) {
            redirect('/student/courses', ['error' => 'Tentative non trouvée']);
        }

        // Récupérer les réponses détaillées
        $responses = $db->fetchAll("
            SELECT qr.*, qq.question, qq.points,
                   qa_selected.answer_text as selected_answer,
                   qa_correct.answer_text as correct_answer
            FROM quiz_responses qr
            JOIN quiz_questions qq ON qr.question_id = qq.id
            LEFT JOIN quiz_answers qa_selected ON qr.selected_answer_id = qa_selected.id
            LEFT JOIN quiz_answers qa_correct ON qq.id = qa_correct.question_id AND qa_correct.is_correct = 1
            WHERE qr.attempt_id = :attempt_id
            ORDER BY qq.order_index
        ", ['attempt_id' => $attemptId]);

        $this->view('quiz.results', [
            'attempt' => $attempt,
            'responses' => $responses
        ]);
    }

    /**
     * Vérifier et attribuer les badges liés aux quiz
     */
    private function checkQuizBadges(string $userId): void {
        $badge = new Badge();
        $db = \Database::getInstance();

        // Compter les quiz réussis
        $stats = $db->fetchOne("
            SELECT COUNT(*) as passed_count
            FROM quiz_attempts
            WHERE student_id = :user_id AND passed = 1
        ", ['user_id' => $userId]);

        $badge->checkAndAward($userId, 'quizzes_passed', $stats['passed_count']);
    }
}
