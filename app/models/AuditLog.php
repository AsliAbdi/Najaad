<?php
// Audit Log Model

namespace App\Models;

use App\Core\Model;
use App\Core\Database;
use App\Core\Request;
use PDO;

class AuditLog extends Model {

    /**
     * Records a system or security event in the database.
     */
    public static function log(?int $userId, string $action, ?string $details = null): bool {
        try {
            $db = Database::getInstance()->getConnection();
            $ip = Request::ip();
            $userAgent = Request::userAgent();

            $sql = "INSERT INTO audit_logs (user_id, action, details, ip_address, user_agent) 
                    VALUES (:user_id, :action, :details, :ip, :user_agent)";
            
            $stmt = $db->prepare($sql);
            return $stmt->execute([
                'user_id'    => $userId,
                'action'     => $action,
                'details'    => $details,
                'ip'         => $ip,
                'user_agent' => substr($userAgent, 0, 255) // limit length
            ]);
        } catch (\Exception $e) {
            // Write to system error log to avoid breaking execution
            error_log("AuditLog insert failure: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Retrieves recent logs (for Super Admin dashboard view).
     */
    public static function getRecentLogs(int $limit = 10): array {
        try {
            $db = Database::getInstance()->getConnection();
            $sql = "SELECT l.*, u.username, u.full_name 
                    FROM audit_logs l 
                    LEFT JOIN users u ON l.user_id = u.id 
                    ORDER BY l.created_at DESC 
                    LIMIT :limit";
            
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (\Exception $e) {
            error_log("Failed to fetch audit logs: " . $e->getMessage());
            return [];
        }
    }
}
