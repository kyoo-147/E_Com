<?php
class Validator
{
    public static function validateEmail($email)
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    public static function validateRequired($value)
    {
        return !empty(trim($value));
    }

    public static function validateLength($value, $min = 0, $max = 255)
    {
        $length = strlen(trim($value));
        return $length >= $min && $length <= $max;
    }

    public static function validatePassword($password)
    {
        return strlen($password) >= 8;
    }

    public static function validatePhone($phone)
    {
        if (empty($phone)) return true; // Optional field
        return preg_match('/^[0-9+\-\s()]{10,15}$/', $phone);
    }

    public static function sanitizeInput($input)
    {
        return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
    }

    public static function validateUnique($pdo, $table, $field, $value, $excludeId = null)
    {
        $sql = "SELECT id FROM $table WHERE $field = ?";
        $params = [$value];
        
        if ($excludeId) {
            $sql .= " AND id != ?";
            $params[] = $excludeId;
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->rowCount() === 0;
    }
}
?>
