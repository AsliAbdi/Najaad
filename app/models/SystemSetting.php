<?php
// System Setting Model

namespace App\Models;

use App\Core\Model;
use PDO;

class SystemSetting extends Model {

    /**
     * Retrieve a setting value by its unique key.
     */
    public function get(string $key, ?string $default = null): ?string {
        $stmt = $this->db->prepare("SELECT setting_value FROM system_settings WHERE setting_key = :key");
        $stmt->execute(['key' => $key]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? $row['setting_value'] : $default;
    }

    /**
     * Update or insert a key-value setting.
     */
    public function set(string $key, ?string $value): bool {
        $stmt = $this->db->prepare("
            INSERT INTO system_settings (setting_key, setting_value) 
            VALUES (:key, :value) 
            ON DUPLICATE KEY UPDATE setting_value = :value
        ");
        return $stmt->execute([
            'key'   => $key,
            'value' => $value
        ]);
    }
}
