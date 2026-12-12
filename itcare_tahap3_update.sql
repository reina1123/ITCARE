-- ITCARE tahap 3 (MySQL/MariaDB). Aman diimpor berulang. Impor setelah itcare_tahap2_update.sql.
-- Backup database dulu. Tidak ada data lama yang dihapus.
CREATE TABLE IF NOT EXISTS stock_movements (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  product_id BIGINT UNSIGNED NOT NULL,
  store_id BIGINT UNSIGNED NOT NULL,
  user_id BIGINT UNSIGNED NULL,
  order_id BIGINT UNSIGNED NULL,
  type VARCHAR(20) NOT NULL,
  quantity INT NOT NULL,
  stock_before INT NOT NULL,
  stock_after INT NOT NULL,
  reason VARCHAR(255) NOT NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  KEY stock_movements_user_id_index (user_id),
  KEY stock_movements_order_id_index (order_id),
  KEY stock_movements_product_id_store_id_index (product_id, store_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS order_status_logs (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  order_id BIGINT UNSIGNED NOT NULL,
  field VARCHAR(10) NOT NULL,
  from_value VARCHAR(20) NULL,
  to_value VARCHAR(20) NOT NULL,
  note VARCHAR(255) NULL,
  changed_by BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  KEY order_status_logs_order_id_index (order_id),
  KEY order_status_logs_changed_by_index (changed_by)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET @q := IF((SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='orders' AND COLUMN_NAME='store_id')=0,
  'ALTER TABLE orders ADD COLUMN store_id BIGINT UNSIGNED NULL AFTER user_id, ADD KEY orders_store_id_index (store_id)', 'SELECT 1');
PREPARE s FROM @q; EXECUTE s; DEALLOCATE PREPARE s;

UPDATE orders o JOIN stores s ON o.notes IN (CONCAT('Ambil di toko: ', s.name), CONCAT('Dikirim dari toko: ', s.name))
  SET o.store_id = s.id WHERE o.store_id IS NULL;

INSERT INTO migrations (migration,batch) SELECT '2026_12_12_000002_create_stock_movements_table', COALESCE(MAX(batch),0)+1 FROM migrations
  HAVING NOT EXISTS (SELECT 1 FROM migrations m WHERE m.migration='2026_12_12_000002_create_stock_movements_table');
INSERT INTO migrations (migration,batch) SELECT '2026_12_12_000003_create_order_status_logs_table', COALESCE(MAX(batch),0)+1 FROM migrations
  HAVING NOT EXISTS (SELECT 1 FROM migrations m WHERE m.migration='2026_12_12_000003_create_order_status_logs_table');
INSERT INTO migrations (migration,batch) SELECT '2026_12_12_000004_add_store_id_to_orders_table', COALESCE(MAX(batch),0)+1 FROM migrations
  HAVING NOT EXISTS (SELECT 1 FROM migrations m WHERE m.migration='2026_12_12_000004_add_store_id_to_orders_table');
