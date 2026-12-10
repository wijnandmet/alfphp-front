<?php

return new class
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        \ALF\Database\Migrate::executeByUpgrade("
            CREATE TABLE IF NOT EXISTS `users` (
                `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                `name` VARCHAR(255) NOT NULL,
                `email` VARCHAR(255) NOT NULL UNIQUE,
                `password` VARCHAR(255) NOT NULL,
                `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                `updated_at` TIMESTAMP DEFAULT NULL,
                `deleted_at` TIMESTAMP DEFAULT NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");

        \ALF\Database\Migrate::executeByUpgrade("
            CREATE TABLE IF NOT EXISTS `password_resets` (
                `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                `email` VARCHAR(255) NOT NULL,
                `token` VARCHAR(255) NOT NULL,
                `expires_at` TIMESTAMP NOT NULL,
                `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        \ALF\Database\Migrate::executeByUpgrade("
            DROP TABLE IF EXISTS `password_resets`
        ");
        \ALF\Database\Migrate::executeByUpgrade("
            DROP TABLE IF EXISTS `users`
        ");
    }
};
