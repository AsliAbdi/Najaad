<?php
// User Model

namespace App\Models;

use App\Core\Model;
use PDO;

class User extends Model {

    /**
     * Find a user by username, joining the roles table to get role details.
     */
    public function findByUsername(string $username): ?array {
        $sql = "SELECT u.*, r.name as role_name, r.display_name as role_display 
                FROM users u 
                INNER JOIN roles r ON u.role_id = r.id 
                WHERE u.username = :username";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['username' => $username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $user ?: null;
    }

    /**
     * Find a user by email.
     */
    public function findByEmail(string $email): ?array {
        $sql = "SELECT u.*, r.name as role_name, r.display_name as role_display 
                FROM users u 
                INNER JOIN roles r ON u.role_id = r.id 
                WHERE u.email = :email";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $user ?: null;
    }

    /**
     * Find a user by ID.
     */
    public function findById(int $id): ?array {
        $sql = "SELECT u.*, r.name as role_name, r.display_name as role_display 
                FROM users u 
                INNER JOIN roles r ON u.role_id = r.id 
                WHERE u.id = :id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $user ?: null;
    }

    /**
     * Authenticates credentials. 
     * Returns the user array on success.
     * Throws an exception detailing reasons (inactive, pending, invalid) for exact handling.
     */
    public function authenticate(string $username, string $password): array {
        $user = $this->findByUsername($username);
        
        if (!$user) {
            return ['success' => false, 'message' => 'Invalid username or password.'];
        }

        // Verify password
        if (!password_verify($password, $user['password'])) {
            return ['success' => false, 'message' => 'Invalid username or password.'];
        }

        // Check account status
        if ($user['status'] === 'pending') {
            return ['success' => false, 'message' => 'Your account is pending approval by an administrator.'];
        }

        if ($user['status'] === 'rejected') {
            return ['success' => false, 'message' => 'Your account registration request was rejected.'];
        }

        return ['success' => true, 'user' => $user];
    }

    /**
     * Create a new registration request (pending by default)
     */
    public function create(array $data): ?array {
        try {
            $hashedPassword = password_hash($data['password'], PASSWORD_BCRYPT, ['cost' => 12]);
            
            // If they are registering, set default status to pending. 
            // If creating an admin, they might be approved immediately.
            $status = $data['status'] ?? 'pending';

            $sql = "INSERT INTO users (role_id, username, password, email, full_name, status) 
                    VALUES (:role_id, :username, :password, :email, :full_name, :status)";
            
            $stmt = $this->db->prepare($sql);
            $success = $stmt->execute([
                'role_id'   => $data['role_id'],
                'username'  => $data['username'],
                'password'  => $hashedPassword,
                'email'     => $data['email'],
                'full_name' => $data['full_name'],
                'status'    => $status
            ]);

            if ($success) {
                $id = $this->db->lastInsertId();
                return $this->findById($id);
            }
            return null;
        } catch (\PDOException $e) {
            error_log("Database User creation error: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Update user account status (Approval/Rejection)
     */
    public function updateStatus(int $id, string $status): bool {
        $validStatuses = ['pending', 'active', 'rejected'];
        if (!in_array($status, $validStatuses)) {
            return false;
        }

        $sql = "UPDATE users SET status = :status WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'id'     => $id,
            'status' => $status
        ]);
    }

    /**
     * Fetch all users waiting for approval
     */
    public function getPendingUsers(): array {
        $sql = "SELECT u.*, r.display_name as role_display 
                FROM users u 
                INNER JOIN roles r ON u.role_id = r.id 
                WHERE u.status = 'pending' 
                ORDER BY u.created_at ASC";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
