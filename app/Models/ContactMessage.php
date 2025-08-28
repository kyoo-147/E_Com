<?php
require_once __DIR__ . '/../Helpers/Validator.php';

class ContactMessage
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function create($data)   
    {
        $errors = [];

        // Validate required fields
        if (!Validator::validateRequired($data['name'])) {
            $errors[] = 'Họ tên không được để trống';
        }

        if (!Validator::validateRequired($data['email'])) {
            $errors[] = 'Email không được để trống';
        }

        if (!Validator::validateRequired($data['message'])) {
            $errors[] = 'Nội dung tin nhắn không được để trống';
        }

        // Validate email format
        if (!empty($data['email']) && !Validator::validateEmail($data['email'])) {
            $errors[] = 'Email không đúng định dạng';
        }

        // Validate phone
        if (!Validator::validatePhone($data['phone'])) {
            $errors[] = 'Số điện thoại không đúng định dạng';
        }

        // Validate length
        if (!Validator::validateLength($data['name'], 1, 150)) {
            $errors[] = 'Họ tên phải từ 1-150 ký tự';
        }

        if (!Validator::validateLength($data['message'], 10, 1000)) {
            $errors[] = 'Nội dung tin nhắn phải từ 10-1000 ký tự';
        }

        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        try {
            $stmt = $this->pdo->prepare("
                INSERT INTO contact_messages (name, email, phone, message) 
                VALUES (?, ?, ?, ?)
            ");

            $stmt->execute([
                $data['name'],
                $data['email'],
                $data['phone'] ?: null,
                $data['message']
            ]);

            return ['success' => true, 'message_id' => $this->pdo->lastInsertId()];

        } catch (PDOException $e) {
            return ['success' => false, 'errors' => ['Lỗi hệ thống: ' . $e->getMessage()]];
        }
    }

    public function getAll($limit = 50)
    {
        try {
            $stmt = $this->pdo->prepare("
                SELECT * FROM contact_messages 
                ORDER BY created_at DESC 
                LIMIT ?
            ");
            $stmt->execute([$limit]);
            return $stmt->fetchAll();

        } catch (PDOException $e) {
            return [];
        }
    }
}
?>
