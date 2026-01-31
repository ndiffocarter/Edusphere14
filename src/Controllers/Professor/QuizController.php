<?php
/**
 * Contrôleur Quiz Professeur - Corrigé
 * Edusphere - Plateforme E-Learning
 */

namespace App\Controllers\Professor;

use App\Controllers\Controller;
use App\Models\Quiz;
use App\Models\Course;

class QuizController extends Controller {
    private Quiz $quizModel;
    private Course $courseModel;

    public function __construct() {
        $this->quizModel = new Quiz();
        $this->courseModel = new Course();
    }

    /**
     * Formulaire de création de quiz
     */
    public function create(string $sectionId): void {
        require_role('professor');

        $userId = $_SESSION['user_id'];
        $db = \Database::getInstance();
        
        // Vérifier que la section appartient bien au professeur
        $section = $db->fetchOne(
            "SELECT cs.*, c.title as course_title, c.id as course_id
             FROM course_sections cs
             JOIN courses c ON cs.course_id = c.id
             WHERE cs.id = :id AND c.professor_id = :professor_id",
            ['id' => $sectionId, 'professor_id' => $userId]
        );

        if (!$section) {
            flash('error', 'Section non trouvée ou accès refusé.');
            redirect('/professor/courses');
            return;
        }

        $course = $this->courseModel->find($section['course_id']);

        $this->view('professor.quiz.create', [
            'section' => $section,
            'course' => $course
        ]);
    }

    /**
     * Enregistrer un nouveau quiz
     */
    public function store(string $sectionId): void {
        require_role('professor');

        if (!verify_csrf($_POST['csrf_token'] ?? '')) {
            flash('error', 'Session expirée.');
            redirect("/professor/sections/$sectionId/quiz/create");
            return;
        }

        $db = \Database::getInstance();
        $userId = $_SESSION['user_id'];

        // Vérification de propriété
        $section = $db->fetchOne(
            "SELECT cs.*, c.id as course_id FROM course_sections cs 
             JOIN courses c ON cs.course_id = c.id 
             WHERE cs.id = :id AND c.professor_id = :pid",
            ['id' => $sectionId, 'pid' => $userId]
        );

        if (!$section) {
            flash('error', 'Accès refusé.');
            redirect('/professor/courses');
            return;
        }

        $quizId = $this->generateUUID();
        $db->insert('quizzes', [
            'id' => $quizId,
            'section_id' => $sectionId,
            'title' => trim($_POST['title']),
            'description' => trim($_POST['description'] ?? ''),
            'passing_score' => (int)($_POST['passing_score'] ?? 70),
            'created_at' => date('Y-m-d H:i:s')
        ]);

        // Insertion des questions et réponses
        if (!empty($_POST['questions'])) {
            foreach ($_POST['questions'] as $qIdx => $qData) {
                $questionId = $this->generateUUID();
                $db->insert('quiz_questions', [
                    'id' => $questionId,
                    'quiz_id' => $quizId,
                    'question' => $qData['question'],
                    'order_index' => $qIdx
                ]);

                if (!empty($qData['answers'])) {
                    foreach ($qData['answers'] as $aIdx => $aText) {
                        $db->insert('quiz_answers', [
                            'id' => $this->generateUUID(),
                            'question_id' => $questionId,
                            'answer_text' => $aText,
                            'is_correct' => ($aIdx == $qData['correct']),
                            'order_index' => $aIdx
                        ]);
                    }
                }
            }
        }

        flash('success', 'Le quiz a été créé avec succès.');
        redirect("/professor/courses/{$section['course_id']}/edit#tab-quizzes");
    }

    /**
     * Formulaire de modification d'un quiz
     */
    public function edit(string $id): void {
        require_role('professor');
        $db = \Database::getInstance();
        $userId = $_SESSION['user_id'];
        
        $quiz = $db->fetchOne("SELECT * FROM quizzes WHERE id = :id", ['id' => $id]);
        if (!$quiz) {
            flash('error', 'Quiz non trouvé.');
            redirect('/professor/courses');
            return;
        }

        $section = $db->fetchOne("SELECT * FROM course_sections WHERE id = :id", ['id' => $quiz['section_id']]);
        $course = $db->fetchOne("SELECT * FROM courses WHERE id = :id AND professor_id = :pid", [
            'id' => $section['course_id'], 
            'pid' => $userId
        ]);

        if (!$course) {
            flash('error', 'Accès refusé.');
            redirect('/professor/courses');
            return;
        }

        // Récupérer questions et réponses
        $questions = $db->fetchAll("SELECT * FROM quiz_questions WHERE quiz_id = :id ORDER BY order_index", ['id' => $id]);
        foreach($questions as &$q) {
            $q['answers'] = $db->fetchAll("SELECT * FROM quiz_answers WHERE question_id = :qid ORDER BY order_index", ['qid' => $q['id']]);
        }

        $this->view('professor.quiz.edit', [
            'quiz' => $quiz,
            'section' => $section,
            'course' => $course,
            'questions' => $questions
        ]);
    }

    /**
     * Mettre à jour un quiz
     */
    public function update(string $id): void {
        require_role('professor');
        $db = \Database::getInstance();
        $userId = $_SESSION['user_id'];

        $quiz = $db->fetchOne("SELECT * FROM quizzes WHERE id = :id", ['id' => $id]);
        $section = $db->fetchOne("SELECT * FROM course_sections WHERE id = :id", ['id' => $quiz['section_id']]);
        $course = $db->fetchOne("SELECT id FROM courses WHERE id = :id AND professor_id = :pid", [
            'id' => $section['course_id'], 
            'pid' => $userId
        ]);

        if (!$course) {
            flash('error', 'Accès refusé.');
            redirect('/professor/courses');
            return;
        }

        // Mise à jour infos générales
        $db->query("UPDATE quizzes SET title = :t, description = :d, passing_score = :p, updated_at = NOW() WHERE id = :id", [
            't' => trim($_POST['title']),
            'd' => trim($_POST['description'] ?? ''),
            'p' => (int)$_POST['passing_score'],
            'id' => $id
        ]);

        // On nettoie les anciennes questions/réponses pour réinsérer les nouvelles (évite les doublons)
        $db->query("DELETE FROM quiz_answers WHERE question_id IN (SELECT id FROM quiz_questions WHERE quiz_id = :id)", ['id' => $id]);
        $db->query("DELETE FROM quiz_questions WHERE quiz_id = :id", ['id' => $id]);

        if (!empty($_POST['questions'])) {
            foreach ($_POST['questions'] as $qIdx => $qData) {
                $questionId = $this->generateUUID();
                $db->insert('quiz_questions', [
                    'id' => $questionId,
                    'quiz_id' => $id,
                    'question' => $qData['question'],
                    'order_index' => $qIdx
                ]);

                if (!empty($qData['answers'])) {
                    foreach ($qData['answers'] as $aIdx => $aText) {
                        $db->insert('quiz_answers', [
                            'id' => $this->generateUUID(),
                            'question_id' => $questionId,
                            'answer_text' => $aText,
                            'is_correct' => ($aIdx == $qData['correct']),
                            'order_index' => $aIdx
                        ]);
                    }
                }
            }
        }

        flash('success', 'Le quiz a été mis à jour avec succès.');
        redirect("/professor/courses/{$course['id']}/edit#tab-quizzes");
    }

    /**
     * Supprimer un quiz
     */
    public function delete(string $id): void {
        require_role('professor');
        $db = \Database::getInstance();
        $userId = $_SESSION['user_id'];

        $quiz = $db->fetchOne("
            SELECT q.id, cs.course_id 
            FROM quizzes q
            JOIN course_sections cs ON q.section_id = cs.id
            JOIN courses c ON cs.course_id = c.id
            WHERE q.id = :id AND c.professor_id = :pid", 
            ['id' => $id, 'pid' => $userId]
        );

        if ($quiz) {
            // Supprimer réponses -> questions -> quiz (contraintes d'intégrité)
            $db->query("DELETE FROM quiz_answers WHERE question_id IN (SELECT id FROM quiz_questions WHERE quiz_id = :id)", ['id' => $id]);
            $db->query("DELETE FROM quiz_questions WHERE quiz_id = :id", ['id' => $id]);
            $db->delete('quizzes', 'id = :id', ['id' => $id]);
            $this->json(['success' => true]);
        } else {
            $this->json(['success' => false, 'message' => 'Non autorisé ou introuvable'], 403);
        }
    }

    private function generateUUID(): string {
        $data = random_bytes(16);
        $data[6] = chr(ord($data[6]) & 0x0f | 0x40);
        $data[8] = chr(ord($data[8]) & 0x3f | 0x80);
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }
}