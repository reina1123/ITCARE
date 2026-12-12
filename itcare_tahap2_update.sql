-- ITCARE tahap 2: tidak ada perubahan skema, hanya baris gambar produk. Aman diimpor berulang.
-- Impor setelah itcare_tahap1_update.sql.
INSERT INTO product_images (product_id,path,is_primary,created_at,updated_at)
  SELECT p.id,'products/laptop-zenbook-14.webp',IF(EXISTS(SELECT 1 FROM product_images a WHERE a.product_id=p.id AND a.is_primary=1),0,1),NOW(),NOW()
  FROM products p WHERE p.name='Laptop Zenbook 14' AND NOT EXISTS (SELECT 1 FROM product_images b WHERE b.product_id=p.id AND b.path='products/laptop-zenbook-14.webp');
INSERT INTO product_images (product_id,path,is_primary,created_at,updated_at)
  SELECT p.id,'products/ssd-nvme-1tb.webp',IF(EXISTS(SELECT 1 FROM product_images a WHERE a.product_id=p.id AND a.is_primary=1),0,1),NOW(),NOW()
  FROM products p WHERE p.name='SSD NVMe 1TB' AND NOT EXISTS (SELECT 1 FROM product_images b WHERE b.product_id=p.id AND b.path='products/ssd-nvme-1tb.webp');
INSERT INTO product_images (product_id,path,is_primary,created_at,updated_at)
  SELECT p.id,'products/printer-laserjet-m111.webp',IF(EXISTS(SELECT 1 FROM product_images a WHERE a.product_id=p.id AND a.is_primary=1),0,1),NOW(),NOW()
  FROM products p WHERE p.name='Printer LaserJet M111' AND NOT EXISTS (SELECT 1 FROM product_images b WHERE b.product_id=p.id AND b.path='products/printer-laserjet-m111.webp');
INSERT INTO product_images (product_id,path,is_primary,created_at,updated_at)
  SELECT p.id,'products/router-ax3000.webp',IF(EXISTS(SELECT 1 FROM product_images a WHERE a.product_id=p.id AND a.is_primary=1),0,1),NOW(),NOW()
  FROM products p WHERE p.name='Router AX3000' AND NOT EXISTS (SELECT 1 FROM product_images b WHERE b.product_id=p.id AND b.path='products/router-ax3000.webp');
INSERT INTO product_images (product_id,path,is_primary,created_at,updated_at)
  SELECT p.id,'products/ram-ddr5-16gb.webp',IF(EXISTS(SELECT 1 FROM product_images a WHERE a.product_id=p.id AND a.is_primary=1),0,1),NOW(),NOW()
  FROM products p WHERE p.name='RAM DDR5 16GB' AND NOT EXISTS (SELECT 1 FROM product_images b WHERE b.product_id=p.id AND b.path='products/ram-ddr5-16gb.webp');
