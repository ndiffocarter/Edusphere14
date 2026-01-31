<?php
namespace App\Controllers\Professor;

use App\Controllers\Controller;

class SectionController extends Controller {
    
    public function __construct() {
        require_role('professor');
    }

    public function store(string $courseId): void {
        $db = \Database::getInstance();
        
        $course = $db->fetchOne("SELECT id FROM courses WHERE id = :id AND professor_id = :pid", [
            'id' => $courseId, 'pid' => $_SESSION['user_id']
        ]);

        if (!$course) {
            flash('error', 'Accès refusé.');
            redirect("/professor/courses");
        }

        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');

        $max = $db->fetchOne("SELECT MAX(order_index) as max_idx FROM course_sections WHERE course_id = :cid", ['cid' => $courseId]);
        $orderIndex = ($max['max_idx'] ?? 0) + 1;

        $db->query("INSERT INTO course_sections (id, course_id, title, description, order_index, created_at) 
                    VALUES (:id, :cid, :title, :desc, :idx, NOW())", [
            'id' => $this->generateUUID(),
            'cid' => $courseId,
            'title' => $title,
            'desc' => $description,
            'idx' => $orderIndex
        ]);

        flash('success', 'Section créée.');
        redirect("/professor/courses/$courseId/edit#tab-content");
    }

    public function update(string $id): void {
        $db = \Database::getInstance();
        $section = $db->fetchOne("SELECT cs.*, c.professor_id FROM course_sections cs JOIN courses c ON cs.course_id = c.id WHERE cs.id = :id", ['id' => $id]);

        if (!$section || $section['professor_id'] !== $_SESSION['user_id']) {
            flash('error', 'Accès refusé.');
            redirect("/professor/courses");
        }

        $db->query("UPDATE course_sections SET title = :t, description = :d WHERE id = :id", [
            't' => trim($_POST['title']),
            'd' => trim($_POST['description']),
            'id' => $id
        ]);

        flash('success', 'Section modifiée.');
        redirect("/professor/courses/{$section['course_id']}/edit#tab-content");
    }

    public function delete(string $id): void {
        $db = \Database::getInstance();
        $section = $db->fetchOne("SELECT cs.*, c.professor_id FROM course_sections cs JOIN courses c ON cs.course_id = c.id WHERE cs.id = :id", ['id' => $id]);

        if ($section && $section['professor_id'] === $_SESSION['user_id']) {
            $db->query("DELETE FROM course_lessons WHERE section_id = :id", ['id' => $id]);
            $db->query("DELETE FROM course_sections WHERE id = :id", ['id' => $id]);
            $this->json(['success' => true]);
        } else {
            $this->json(['success' => false], 403);
        }
    }

    private function generateUUID(): string {
        $data = random_bytes(16);
        $data[6] = chr(ord($data[6]) & 0x0f | 0x40);
        $data[8] = chr(ord($data[8]) & 0x3f | 0x80);
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }
}