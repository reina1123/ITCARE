-- ITCARE tahap 1. Aman diimpor berulang (MySQL/MariaDB). Pilih database ITCARE dulu di phpMyAdmin.
SET @q := IF((SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='users' AND COLUMN_NAME='is_active')=0,
  'ALTER TABLE users ADD COLUMN is_active TINYINT(1) NOT NULL DEFAULT 1 AFTER password', 'SELECT 1');
PREPARE s FROM @q; EXECUTE s; DEALLOCATE PREPARE s;

INSERT INTO roles (name,label,created_at,updated_at) SELECT 'customer','Customer',NOW(),NOW() FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM roles WHERE name='customer');
INSERT INTO roles (name,label,created_at,updated_at) SELECT 'admin','Admin',NOW(),NOW() FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM roles WHERE name='admin');
INSERT INTO roles (name,label,created_at,updated_at) SELECT 'staff','Store Staff',NOW(),NOW() FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM roles WHERE name='staff');
INSERT INTO roles (name,label,created_at,updated_at) SELECT 'technician','Technician',NOW(),NOW() FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM roles WHERE name='technician');
INSERT INTO users (role_id,store_id,name,email,password,created_at,updated_at)
  SELECT id,NULL,'Admin ITCARE','admin@itcare.test','$2y$12$08Sv/ApeOkhaTpTBWT//IO1iC/UxDdm6MgAOPhIjEEi0eGfI2wjtS',NOW(),NOW() FROM roles WHERE name='admin' AND NOT EXISTS (SELECT 1 FROM users WHERE email='admin@itcare.test');
INSERT INTO users (role_id,store_id,name,email,password,created_at,updated_at)
  SELECT id,(SELECT MIN(id) FROM stores),'Sari Petugas','staff@itcare.test','$2y$12$08Sv/ApeOkhaTpTBWT//IO1iC/UxDdm6MgAOPhIjEEi0eGfI2wjtS',NOW(),NOW() FROM roles WHERE name='staff' AND NOT EXISTS (SELECT 1 FROM users WHERE email='staff@itcare.test');
INSERT INTO users (role_id,store_id,name,email,password,created_at,updated_at)
  SELECT id,(SELECT MIN(id) FROM stores),'Bima Teknisi','teknisi@itcare.test','$2y$12$08Sv/ApeOkhaTpTBWT//IO1iC/UxDdm6MgAOPhIjEEi0eGfI2wjtS',NOW(),NOW() FROM roles WHERE name='technician' AND NOT EXISTS (SELECT 1 FROM users WHERE email='teknisi@itcare.test');
INSERT INTO users (role_id,store_id,name,email,password,created_at,updated_at)
  SELECT id,NULL,'Rina Putri','rina@itcare.test','$2y$12$08Sv/ApeOkhaTpTBWT//IO1iC/UxDdm6MgAOPhIjEEi0eGfI2wjtS',NOW(),NOW() FROM roles WHERE name='customer' AND NOT EXISTS (SELECT 1 FROM users WHERE email='rina@itcare.test');

INSERT INTO migrations (migration,batch) SELECT '2026_12_12_000001_add_is_active_to_users_table', COALESCE(MAX(batch),0)+1 FROM migrations
  HAVING NOT EXISTS (SELECT 1 FROM migrations m WHERE m.migration='2026_12_12_000001_add_is_active_to_users_table');
