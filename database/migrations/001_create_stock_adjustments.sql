-- Run this migration ONCE in the existing development database.
-- In phpMyAdmin, select the correct database (e.g. bloodbank_new) first.
-- This migration does NOT drop or overwrite any existing tables.
CREATE TABLE IF NOT EXISTS stock_adjustments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    blood_group VARCHAR(10) NOT NULL,
    previous_units INT NOT NULL,
    change_units INT NOT NULL,
    new_units INT NOT NULL,
    adjustment_type ENUM(
        'Manual Update',
        'Request Approval'
    ) NOT NULL,
    reason VARCHAR(255) NOT NULL,
    admin_id INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_adjustment_date (created_at),
    INDEX idx_adjustment_blood (blood_group),
    CONSTRAINT fk_adjustment_admin
        FOREIGN KEY (admin_id)
        REFERENCES admin(id)
        ON DELETE SET NULL
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4;
