<?php

return new class
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        \ALF\Database\Migrate::executeByUpgrade("
            CREATE TABLE IF NOT EXISTS `migrations` (
                `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                `migration` VARCHAR(255) NOT NULL UNIQUE,
                `batch` INT NOT NULL,
                `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        \ALF\Database\Migrate::executeByDowngrade("
            DROP TABLE IF EXISTS `migrations`
        ");
    }
};
