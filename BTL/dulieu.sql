CREATE DATABASE IF NOT EXISTS "ne"
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE "ne";

CREATE TABLE IF NOT EXISTS "nguoi_dung" (
    "id" INT UNSIGNED NOT NULL AUTO_INCREMENT,
    "ten_dang_nhap" VARCHAR(50) NOT NULL,
    "mat_khau" VARCHAR(255) NOT NULL,
    "email" VARCHAR(100) NOT NULL,
    "so_dien_thoai" VARCHAR(20) NOT NULL,
    PRIMARY KEY ("id"),
    UNIQUE KEY "uq_nguoi_dung_ten_dang_nhap" ("ten_dang_nhap")
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO "nguoi_dung"
    ("ten_dang_nhap", "mat_khau", "email", "so_dien_thoai")
