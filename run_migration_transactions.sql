-- Migration untuk menambahkan kolom type dan notes ke tabel transactions
-- Jalankan query ini di database MySQL jika migration Laravel tidak berjalan

ALTER TABLE `transactions` 
ADD COLUMN `type` ENUM('purchase', 'topup') NOT NULL DEFAULT 'purchase' AFTER `id`,
ADD COLUMN `notes` TEXT NULL AFTER `total_price`; 