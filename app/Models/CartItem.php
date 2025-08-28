<?php
class CartItem
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function addItem($productId, $quantity = 1, $userId = null, $sessionId = null)
    {
        try {
            // Check if product exists and is active
            $stmt = $this->pdo->prepare("SELECT id FROM products WHERE id = ? AND is_active = 1");
            $stmt->execute([$productId]);
            if (!$stmt->fetch()) {
                return ['success' => false, 'error' => 'Sản phẩm không tồn tại'];
            }

            // Check if item already exists in cart
            $existing = $this->findExistingItem($productId, $userId, $sessionId);

            if ($existing) {
                // Update quantity
                $stmt = $this->pdo->prepare("
                    UPDATE cart_items 
                    SET quantity = quantity + ? 
                    WHERE id = ?
                ");
                $stmt->execute([$quantity, $existing['id']]);
            } else {
                // Insert new item
                $stmt = $this->pdo->prepare("
                    INSERT INTO cart_items (user_id, session_id, product_id, quantity) 
                    VALUES (?, ?, ?, ?)
                ");
                $stmt->execute([$userId, $sessionId, $productId, $quantity]);
            }

            return ['success' => true];

        } catch (PDOException $e) {
            return ['success' => false, 'error' => 'Lỗi hệ thống'];
        }
    }

    public function updateQuantity($itemId, $quantity, $userId = null, $sessionId = null)
    {
        try {
            if ($quantity <= 0) {
                return $this->removeItem($itemId, $userId, $sessionId);
            }

            $sql = "UPDATE cart_items SET quantity = ? WHERE id = ?";
            $params = [$quantity, $itemId];

            if ($userId) {
                $sql .= " AND user_id = ?";
                $params[] = $userId;
            } else {
                $sql .= " AND session_id = ?";
                $params[] = $sessionId;
            }

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);

            return ['success' => true];

        } catch (PDOException $e) {
            return ['success' => false, 'error' => 'Lỗi hệ thống'];
        }
    }

    public function removeItem($itemId, $userId = null, $sessionId = null)
    {
        try {
            $sql = "DELETE FROM cart_items WHERE id = ?";
            $params = [$itemId];

            if ($userId) {
                $sql .= " AND user_id = ?";
                $params[] = $userId;
            } else {
                $sql .= " AND session_id = ?";
                $params[] = $sessionId;
            }

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);

            return ['success' => true];

        } catch (PDOException $e) {
            return ['success' => false, 'error' => 'Lỗi hệ thống'];
        }
    }

    public function getCartItems($userId = null, $sessionId = null)
    {
        try {
            $sql = "
                SELECT ci.*, p.name, p.price, p.image, p.sku
                FROM cart_items ci
                JOIN products p ON ci.product_id = p.id
                WHERE p.is_active = 1
            ";
            $params = [];

            if ($userId) {
                $sql .= " AND ci.user_id = ?";
                $params[] = $userId;
            } else {
                $sql .= " AND ci.session_id = ?";
                $params[] = $sessionId;
            }

            $sql .= " ORDER BY ci.created_at DESC";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll();

        } catch (PDOException $e) {
            return [];
        }
    }

    public function getCartTotal($userId = null, $sessionId = null)
    {
        try {
            $sql = "
                SELECT SUM(ci.quantity * p.price) as total
                FROM cart_items ci
                JOIN products p ON ci.product_id = p.id
                WHERE p.is_active = 1
            ";
            $params = [];

            if ($userId) {
                $sql .= " AND ci.user_id = ?";
                $params[] = $userId;
            } else {
                $sql .= " AND ci.session_id = ?";
                $params[] = $sessionId;
            }

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            $result = $stmt->fetch();

            return $result['total'] ?: 0;

        } catch (PDOException $e) {
            return 0;
        }
    }

    public function getCartCount($userId = null, $sessionId = null)
    {
        try {
            $sql = "
                SELECT SUM(quantity) as count
                FROM cart_items ci
                JOIN products p ON ci.product_id = p.id
                WHERE p.is_active = 1
            ";
            $params = [];

            if ($userId) {
                $sql .= " AND ci.user_id = ?";
                $params[] = $userId;
            } else {
                $sql .= " AND ci.session_id = ?";
                $params[] = $sessionId;
            }

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            $result = $stmt->fetch();

            return $result['count'] ?: 0;

        } catch (PDOException $e) {
            return 0;
        }
    }

    public function migrateSessionCart($sessionId, $userId)
    {
        try {
            // Get session cart items
            $stmt = $this->pdo->prepare("
                SELECT product_id, quantity 
                FROM cart_items 
                WHERE session_id = ?
            ");
            $stmt->execute([$sessionId]);
            $sessionItems = $stmt->fetchAll();

            foreach ($sessionItems as $item) {
                // Check if user already has this product in cart
                $existing = $this->findExistingItem($item['product_id'], $userId, null);

                if ($existing) {
                    // Update quantity
                    $stmt = $this->pdo->prepare("
                        UPDATE cart_items 
                        SET quantity = quantity + ? 
                        WHERE id = ?
                    ");
                    $stmt->execute([$item['quantity'], $existing['id']]);
                } else {
                    // Insert new item for user
                    $stmt = $this->pdo->prepare("
                        INSERT INTO cart_items (user_id, product_id, quantity) 
                        VALUES (?, ?, ?)
                    ");
                    $stmt->execute([$userId, $item['product_id'], $item['quantity']]);
                }
            }

            // Delete session cart items
            $stmt = $this->pdo->prepare("DELETE FROM cart_items WHERE session_id = ?");
            $stmt->execute([$sessionId]);

            return ['success' => true];

        } catch (PDOException $e) {
            return ['success' => false, 'error' => 'Lỗi hệ thống'];
        }
    }

    private function findExistingItem($productId, $userId = null, $sessionId = null)
    {
        try {
            $sql = "SELECT * FROM cart_items WHERE product_id = ?";
            $params = [$productId];

            if ($userId) {
                $sql .= " AND user_id = ?";
                $params[] = $userId;
            } else {
                $sql .= " AND session_id = ?";
                $params[] = $sessionId;
            }

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetch();

        } catch (PDOException $e) {
            return false;
        }
    }

    public function clearCart($userId = null, $sessionId = null)
    {
        try {
            $sql = "DELETE FROM cart_items WHERE";
            $params = [];

            if ($userId) {
                $sql .= " user_id = ?";
                $params[] = $userId;
            } else {
                $sql .= " session_id = ?";
                $params[] = $sessionId;
            }

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);

            return ['success' => true];

        } catch (PDOException $e) {
            return ['success' => false, 'error' => 'Lỗi hệ thống'];
        }
    }
}
?>
