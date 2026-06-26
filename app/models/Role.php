<?php
// Role Model

namespace App\Models;

use App\Core\Model;
use PDO;

class Role extends Model {

    /**
     * Retrieve all roles from the database.
     */
    public function getAll(): array {
        $stmt = $this->db->query("SELECT * FROM roles ORDER BY id ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Find a role by its unique ID.
     */
    public function find(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM roles WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ?: null;
    }
}
