<?php
namespace App\Controllers\Professor;

use App\Controllers\Controller;

class LessonController extends Controller {
    
    public function __construct() {
        require_role('professor');
    }

    // Création
    public function store(string $sectionId): void {
        $db = \Database::getInstance();
        $section = $db->fetchOne("SELECT cs.*, c.professor_id FROM course_sections cs JOIN courses c ON cs.course_id = c.id WHERE cs.id = :id", ['id' => $sectionId]);

        if (!$section || $section['professor_id'] !== $_SESSION['user_id']) {
            flash('error', 'Accès refusé.');
            redirect("/professor/courses");
        }

        $max = $db->fetchOne("SELECT MAX(order_index) as max_idx FROM course_lessons WHERE section_id = :sid", ['sid' => $sectionId]);
        
        $db->query("INSERT INTO course_lessons (id, section_id, title, content, video_url, duration_minutes, is_free, order_index, created_at) 
                    VALUES (:id, :sid, :title, :content, :vid, :dur, :free, :idx, NOW())", [
            'id' => $this->generateUUID(),
            'sid' => $sectionId,
            'title' => trim($_POST['title']),
            'content' => $_POST['content'],
            'vid' => trim($_POST['video_url']) ?: null,
            'dur' => (int)$_POST['duration_minutes'],
            'free' => isset($_POST['is_free']) ? 1 : 0,
            'idx' => ($max['max_idx'] ?? 0) + 1
        ]);

        flash('success', 'Leçon ajoutée.');
        redirect("/professor/courses/{$section['course_id']}/edit#tab-content");
    }

    // Modification
    public function update(string $id): void {
        $db = \Database::getInstance();
        
        // Vérifier la propriété via la jointure avec le cours
        $lesson = $db->fetchOne("
            SELECT cl.*, c.professor_id, c.id as course_id 
            FROM course_lessons cl 
            JOIN course_sections cs ON cl.section_id = cs.id 
            JOIN courses c ON cs.course_id = c.id 
            WHERE cl.id = :id", ['id' => $id]);

        if (!$lesson || $lesson['professor_id'] !== $_SESSION['user_id']) {
            flash('error', 'Accès refusé.');
            redirect("/professor/courses");
        }

        $db->query("UPDATE course_lessons SET title = :t, content = :c, video_url = :v, duration_minutes = :d, is_free = :f WHERE id = :id", [
            't' => trim($_POST['title']),
            'c' => $_POST['content'],
            'v' => trim($_POST['video_url']) ?: null,
            'd' => (int)$_POST['duration_minutes'],
            'f' => isset($_POST['is_free']) ? 1 : 0,
            'id' => $id
        ]);

        flash('success', 'Leçon mise à jour.');
        redirect("/professor/courses/{$lesson['course_id']}/edit#tab-content");
    }

    // Suppression
    public function delete(string $id): void {
        $db = \Database::getInstance();
        $lesson = $db->fetchOne("SELECT cl.*, c.professor_id FROM course_lessons cl JOIN course_sections cs ON cl.section_id = cs.id JOIN courses c ON cs.course_id = c.id WHERE cl.id = :id", ['id' => $id]);

        if ($lesson && $lesson['professor_id'] === $_SESSION['user_id']) {
            $db->query("DELETE FROM course_lessons WHERE id = :id", ['id' => $id]);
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