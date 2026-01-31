<?php
/**
 * Modèle Catégorie
 * Edusphere - Plateforme E-Learning
 */

namespace App\Models;

class Category extends Model {
    protected string $table = 'categories';

    /**
     * Récupérer toutes les catégories avec le nombre de cours
     */
    public function allWithCounts(): array {
        return $this->db->fetchAll(
            "SELECT c.*, 
                    (SELECT COUNT(*) FROM courses WHERE category_id = c.id AND status = 'published') as courses_count
             FROM {$this->table} c
             ORDER BY c.name ASC"
        );
    }

    /**
     * Créer une catégorie
     */
    public function create(array $data): string {
        $id = $this->generateUUID();
        
        $this->db->insert($this->table, [
            'id' => $id,
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'icon' => $data['icon'] ?? null
        ]);

        return $id;
    }

    /**
     * Mettre à jour une catégorie
     */
    public function update(string $id, array $data): bool {
        return $this->db->update($this->table, $data, 'id = :id', ['id' => $id]) > 0;
    }

    /**
     * Supprimer une catégorie
     */
    public function delete(string $id): bool {
        // Mettre à null les cours de cette catégorie
        $this->db->update('courses', ['category_id' => null], 'category_id = :id', ['id' => $id]);
        
        return $this->db->delete($this->table, 'id = :id', ['id' => $id]) > 0;
    }

    // Utilise la méthode generateUUID() héritée de Model
}
