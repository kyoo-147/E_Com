<?php
class Product
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll($limit = null, $groupType = null)
    {
        try {
            $sql = "SELECT * FROM products WHERE is_active = 1";
            $params = [];

            if ($groupType) {
                $sql .= " AND group_type = ?";
                $params[] = $groupType;
            }

            $sql .= " ORDER BY created_at DESC";

            if ($limit) {
                $sql .= " LIMIT ?";
                $params[] = $limit;
            }

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll();

        } catch (PDOException $e) {
            return [];
        }
    }

    public function getByGroup()
    {
        try {
            $groups = ['burger', 'ga_ran', 'pizza', 'do_uong', 'trang_mieng', 'combo'];
            $result = [];

            foreach ($groups as $group) {
                $stmt = $this->pdo->prepare("
                    SELECT * FROM products 
                    WHERE is_active = 1 AND group_type = ? 
                    ORDER BY created_at DESC 
                    LIMIT 8
                ");
                $stmt->execute([$group]);
                $result[$group] = $stmt->fetchAll();
            }

            return $result;

        } catch (PDOException $e) {
            return [];
        }
    }

    public function findById($id)
    {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM products WHERE id = ? AND is_active = 1");
            $stmt->execute([$id]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            return false;
        }
    }

    public function search($keyword, $limit = 20)
    {
        try {
            $stmt = $this->pdo->prepare("
                SELECT * FROM products 
                WHERE is_active = 1 AND (name LIKE ? OR description LIKE ?) 
                ORDER BY name ASC 
                LIMIT ?
            ");
            $searchTerm = "%$keyword%";
            $stmt->execute([$searchTerm, $searchTerm, $limit]);
            return $stmt->fetchAll();

        } catch (PDOException $e) {
            return [];
        }
    }

    public function getGroupDisplayName($groupType)
    {
        $names = [
            'burger' => 'Burger',
            'ga_ran' => 'Gà rán',
            'pizza' => 'Pizza',
            'do_uong' => 'Đồ uống',
            'trang_mieng' => 'Tráng miệng',
            'combo' => 'Combo tiết kiệm'
        ];

        return $names[$groupType] ?? 'Khác';
    }

    public function formatPrice($price)
    {
        return number_format($price, 0, ',', '.') . ' VND';
    }
}
?>
