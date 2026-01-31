<?php
/**
 * Modèle Profile
 * Edusphere - Plateforme E-Learning
 */

namespace App\Models;

class Profile extends Model {
    protected string $table = 'profiles';

    public function findByUserId(string $userId): ?array {
        return $this->findWhere(['user_id' => $userId]);
    }

    public function updateByUserId(string $userId, array $data): bool {
        $rows = $this->db->update($this->table, $data, 'user_id = :user_id', ['user_id' => $userId]);
        return $rows > 0;
    }

    public function updateAvatar(string $userId, string $avatarUrl): bool {
        return $this->updateByUserId($userId, ['avatar_url' => $avatarUrl]);
    }

    public function updatePaymentInfo(string $userId, ?string $paypalEmail, ?string $bankAccount): bool {
        return $this->updateByUserId($userId, [
            'paypal_email' => $paypalEmail,
            'bank_account' => $bankAccount
        ]);
    }
}
