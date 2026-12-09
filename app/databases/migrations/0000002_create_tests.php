<?php

return new class
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        \ALF\Database\Migrate::executeByUpgrade("
            CREATE TABLE IF NOT EXISTS `tests` (
                `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                `title` VARCHAR(255) NOT NULL UNIQUE,
                `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                `updated_at` TIMESTAMP DEFAULT NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        \ALF\Database\Migrate::executeByDowngrade("
            DROP TABLE IF EXISTS `tests`
        ");
    }
};
