<?php
require_once __DIR__ . '/../Helpers/Validator.php';

class User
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
        if (!Validator::validateRequired($data['full_name'])) {
            $errors[] = 'Họ tên không được để trống';
        }

        if (!Validator::validateRequired($data['username'])) {
            $errors[] = 'Tên đăng nhập không được để trống';
        }

        if (!Validator::validateRequired($data['email'])) {
            $errors[] = 'Email không được để trống';
        }

        if (!Validator::validateRequired($data['password'])) {
            $errors[] = 'Mật khẩu không được để trống';
        }

        // Validate email format
        if (!empty($data['email']) && !Validator::validateEmail($data['email'])) {
            $errors[] = 'Email không đúng định dạng';
        }

        // Validate password length
        if (!empty($data['password']) && !Validator::validatePassword($data['password'])) {
            $errors[] = 'Mật khẩu phải có ít nhất 8 ký tự';
        }

        // Validate password confirmation
        if ($data['password'] !== $data['confirm_password']) {
            $errors[] = 'Xác nhận mật khẩu không khớp';
        }

        // Validate phone
        if (!Validator::validatePhone($data['phone'])) {
            $errors[] = 'Số điện thoại không đúng định dạng';
        }

        // Check unique username
        if (!empty($data['username']) && !Validator::validateUnique($this->pdo, 'users', 'username', $data['username'])) {
            $errors[] = 'Tên đăng nhập đã tồn tại';
        }

        // Check unique email
        if (!empty($data['email']) && !Validator::validateUnique($this->pdo, 'users', 'email', $data['email'])) {
            $errors[] = 'Email đã tồn tại';
        }

        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        try {
            $stmt = $this->pdo->prepare("
                INSERT INTO users (full_name, username, email, phone, address, password_hash) 
                VALUES (?, ?, ?, ?, ?, ?)
            ");

            $passwordHash = password_hash($data['password'], PASSWORD_BCRYPT);

            $stmt->execute([
                $data['full_name'],
                $data['username'],
                $data['email'],
                $data['phone'] ?: null,
                $data['address'] ?: null,
                $passwordHash
            ]);

            return ['success' => true, 'user_id' => $this->pdo->lastInsertId()];

        } catch (PDOException $e) {
            return ['success' => false, 'errors' => ['Lỗi hệ thống: ' . $e->getMessage()]];
        }
    }

    public function authenticate($usernameOrEmail, $password)
    {
        try {
            $stmt = $this->pdo->prepare("
                SELECT id, full_name, username, email, password_hash 
                FROM users 
                WHERE username = ? OR email = ?
            ");
            $stmt->execute([$usernameOrEmail, $usernameOrEmail]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password_hash'])) {
                return ['success' => true, 'user' => $user];
            }

            return ['success' => false, 'error' => 'Tên đăng nhập hoặc mật khẩu không đúng'];

        } catch (PDOException $e) {
            return ['success' => false, 'error' => 'Lỗi hệ thống'];
        }
    }

    public function findById($id)
    {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id = ?");
            $stmt->execute([$id]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            return false;
        }
    }
}
?>
