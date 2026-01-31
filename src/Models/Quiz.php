<?php
/**
 * Modèle Quiz
 * Edusphere - Plateforme E-Learning
 */

namespace App\Models;

class Quiz extends Model {
    protected string $table = 'quizzes';

    public function getBySection(string $sectionId): ?array {
        return $this->findWhere(['section_id' => $sectionId]);
    }

    public function getWithQuestions(string $quizId): ?array {
        $quiz = $this->find($quizId);
        if (!$quiz) return null;

        $sql = "SELECT * FROM quiz_questions WHERE quiz_id = :quiz_id ORDER BY order_index";
        $questions = $this->db->fetchAll($sql, ['quiz_id' => $quizId]);

        foreach ($questions as &$question) {
            $sql = "SELECT * FROM quiz_answers WHERE question_id = :question_id ORDER BY order_index";
            $question['answers'] = $this->db->fetchAll($sql, ['question_id' => $question['id']]);
        }

        $quiz['questions'] = $questions;
        return $quiz;
    }

    public function createQuestion(string $quizId, array $data): string {
        $db = $this->db;
        $questionId = $this->generateUUID();
        
        $db->insert('quiz_questions', [
            'id' => $questionId,
            'quiz_id' => $quizId,
            'question' => $data['question'],
            'question_type' => $data['question_type'] ?? 'multiple_choice',
            'order_index' => $data['order_index'] ?? 0,
            'points' => $data['points'] ?? 1
        ]);

        if (isset($data['answers']) && is_array($data['answers'])) {
            foreach ($data['answers'] as $index => $answer) {
                $db->insert('quiz_answers', [
                    'id' => $this->generateUUID(),
                    'question_id' => $questionId,
                    'answer_text' => $answer['text'],
                    'is_correct' => $answer['is_correct'] ?? false,
                    'order_index' => $index
                ]);
            }
        }

        return $questionId;
    }

    public function submitAttempt(string $quizId, string $studentId, array $answers): array {
        $quiz = $this->getWithQuestions($quizId);
        if (!$quiz) {
            throw new \Exception('Quiz non trouvé');
        }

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

        $passed = $maxScore > 0 && (($score / $maxScore) * 100) >= $quiz['passing_score'];

        // Créer la tentative
        $attemptId = $this->generateUUID();
        $this->db->insert('quiz_attempts', [
            'id' => $attemptId,
            'student_id' => $studentId,
            'quiz_id' => $quizId,
            'score' => $score,
            'max_score' => $maxScore,
            'passed' => $passed
        ]);

        // Enregistrer les réponses
        foreach ($responses as $response) {
            $this->db->insert('quiz_responses', [
                'id' => $this->generateUUID(),
                'attempt_id' => $attemptId,
                'question_id' => $response['question_id'],
                'selected_answer_id' => $response['selected_answer_id'],
                'is_correct' => $response['is_correct']
            ]);
        }

        return [
            'attempt_id' => $attemptId,
            'score' => $score,
            'max_score' => $maxScore,
            'passed' => $passed,
            'percentage' => $maxScore > 0 ? round(($score / $maxScore) * 100) : 0
        ];
    }

    public function getAttempts(string $quizId, string $studentId): array {
        $sql = "SELECT * FROM quiz_attempts 
                WHERE quiz_id = :quiz_id AND student_id = :student_id 
                ORDER BY completed_at DESC";
        return $this->db->fetchAll($sql, ['quiz_id' => $quizId, 'student_id' => $studentId]);
    }

    public function getBestAttempt(string $quizId, string $studentId): ?array {
        $sql = "SELECT * FROM quiz_attempts 
                WHERE quiz_id = :quiz_id AND student_id = :student_id 
                ORDER BY score DESC LIMIT 1";
        return $this->db->fetchOne($sql, ['quiz_id' => $quizId, 'student_id' => $studentId]);
    }

    public function getStudentAttempts(string $quizId, string $studentId): array {
        $sql = "SELECT * FROM quiz_attempts 
                WHERE quiz_id = :quiz_id AND student_id = :student_id 
                ORDER BY completed_at DESC";
        return $this->db->fetchAll($sql, ['quiz_id' => $quizId, 'student_id' => $studentId]);
    }

    public function createAttempt(array $data): string {
        $attemptId = $this->generateUUID();
        $this->db->insert('quiz_attempts', [
            'id' => $attemptId,
            'student_id' => $data['student_id'],
            'quiz_id' => $data['quiz_id'],
            'score' => $data['score'],
            'max_score' => $data['max_score'],
            'passed' => $data['passed']
        ]);
        return $attemptId;
    }

    public function createResponse(array $data): string {
        $responseId = $this->generateUUID();
        $this->db->insert('quiz_responses', [
            'id' => $responseId,
            'attempt_id' => $data['attempt_id'],
            'question_id' => $data['question_id'],
            'selected_answer_id' => $data['selected_answer_id'],
            'is_correct' => $data['is_correct']
        ]);
        return $responseId;
    }
}
