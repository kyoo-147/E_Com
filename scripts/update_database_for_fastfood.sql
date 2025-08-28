-- Update database structure for FastFood Store
USE shop_db;

-- Update products table to use new group types for fast food
ALTER TABLE products MODIFY COLUMN group_type ENUM('burger','ga_ran','pizza','do_uong','trang_mieng','combo') DEFAULT 'burger';

-- Optionally, we can also add more product-specific columns for food
-- ALTER TABLE products ADD COLUMN ingredients TEXT NULL AFTER description;
-- ALTER TABLE products ADD COLUMN nutrition_info TEXT NULL AFTER ingredients;
-- ALTER TABLE products ADD COLUMN allergens VARCHAR(255) NULL AFTER nutrition_info;

SELECT 'Database updated for FastFood Store!' as message;
