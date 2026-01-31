<?php
/**
 * Modèle LiveSession
 * Edusphere - Plateforme E-Learning
 */

namespace App\Models;

class LiveSession extends Model {
    protected string $table = 'live_sessions';

    public function getUpcoming(): array {
        $sql = "SELECT ls.*, p.full_name as professor_name, p.avatar_url as professor_avatar,
                       c.title as course_title,
                       (SELECT COUNT(*) FROM session_participants WHERE session_id = ls.id) as participant_count
                FROM live_sessions ls
                LEFT JOIN profiles p ON ls.professor_id = p.user_id
                LEFT JOIN courses c ON ls.course_id = c.id
                WHERE ls.status IN ('scheduled', 'live') AND ls.scheduled_at >= NOW()
                ORDER BY ls.scheduled_at ASC";
        return $this->db->fetchAll($sql);
    }

    public function getByProfessor(string $professorId): array {
        $sql = "SELECT ls.*, c.title as course_title,
                       (SELECT COUNT(*) FROM session_participants WHERE session_id = ls.id) as participant_count
                FROM live_sessions ls
                LEFT JOIN courses c ON ls.course_id = c.id
                WHERE ls.professor_id = :professor_id
                ORDER BY ls.scheduled_at DESC";
        return $this->db->fetchAll($sql, ['professor_id' => $professorId]);
    }

    public function getForStudent(string $studentId): array {
        $sql = "SELECT ls.*, p.full_name as professor_name, p.avatar_url as professor_avatar,
                       c.title as course_title,
                       (SELECT COUNT(*) FROM session_participants WHERE session_id = ls.id) as participant_count,
                       (SELECT id FROM session_participants WHERE session_id = ls.id AND user_id = :student_id) as is_registered
                FROM live_sessions ls
                LEFT JOIN profiles p ON ls.professor_id = p.user_id
                LEFT JOIN courses c ON ls.course_id = c.id
                WHERE ls.status IN ('scheduled', 'live')
                      AND (ls.course_id IS NULL 
                           OR ls.course_id IN (SELECT course_id FROM enrollments WHERE student_id = :student_id2))
                ORDER BY ls.scheduled_at ASC";
        return $this->db->fetchAll($sql, ['student_id' => $studentId, 'student_id2' => $studentId]);
    }

    public function createSession(string $professorId, array $data): string {
        $roomId = 'edusphere-' . bin2hex(random_bytes(8));
        
        return $this->create([
            'professor_id' => $professorId,
            'course_id' => $data['course_id'] ?? null,
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'room_id' => $roomId,
            'scheduled_at' => $data['scheduled_at'],
            'duration_minutes' => $data['duration_minutes'] ?? 60,
            'max_participants' => $data['max_participants'] ?? 100,
            'status' => 'scheduled'
        ]);
    }

    public function registerParticipant(string $sessionId, string $userId): bool {
        $existing = $this->db->fetchOne(
            "SELECT id FROM session_participants WHERE session_id = :session_id AND user_id = :user_id",
            ['session_id' => $sessionId, 'user_id' => $userId]
        );

        if ($existing) return true;

        $this->db->insert('session_participants', [
            'id' => $this->generateUUID(),
            'session_id' => $sessionId,
            'user_id' => $userId
        ]);

        return true;
    }

    public function joinSession(string $sessionId, string $userId): bool {
        return $this->db->update(
            'session_participants',
            ['joined_at' => date('Y-m-d H:i:s')],
            'session_id = :session_id AND user_id = :user_id',
            ['session_id' => $sessionId, 'user_id' => $userId]
        ) > 0;
    }

    public function leaveSession(string $sessionId, string $userId): bool {
        return $this->db->update(
            'session_participants',
            ['left_at' => date('Y-m-d H:i:s')],
            'session_id = :session_id AND user_id = :user_id',
            ['session_id' => $sessionId, 'user_id' => $userId]
        ) > 0;
    }

    public function startSession(string $sessionId): bool {
        return $this->update($sessionId, ['status' => 'live']);
    }

    public function endSession(string $sessionId): bool {
        return $this->update($sessionId, ['status' => 'ended']);
    }

    public function getParticipants(string $sessionId): array {
        $sql = "SELECT sp.*, p.full_name, p.avatar_url, u.email
                FROM session_participants sp
                JOIN users u ON sp.user_id = u.id
                LEFT JOIN profiles p ON u.id = p.user_id
                WHERE sp.session_id = :session_id
                ORDER BY sp.created_at ASC";
        return $this->db->fetchAll($sql, ['session_id' => $sessionId]);
    }

    public function getJitsiUrl(string $sessionId): string {
        $session = $this->find($sessionId);
        if (!$session) {
            throw new \Exception('Session non trouvée');
        }
        return 'https://' . JITSI_DOMAIN . '/' . $session['room_id'];
    }
}
