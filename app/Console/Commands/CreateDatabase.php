<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use PDO;
use Exception;

class CreateDatabase extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'db:create {name?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = "Create the database if it doesn't exist";

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $databases = [
            config('database.connections.mysql.database'),
            config('database.connections.pulitikaph.database')
        ];

        foreach (array_unique(array_filter($databases)) as $database) {
            try {
                $this->createDatabase($database);
                $this->info("Database '$database' checked/created successfully.");
            } catch (Exception $e) {
                $this->error("Could not create database '$database': " . $e->getMessage());
            }
        }
    }

    protected function createDatabase($database)
    {
        $connection = 'mysql'; // Default to mysql driver for creation
        $config = config("database.connections.$connection");

        $host = $config['host'] ?? '127.0.0.1';
        $port = $config['port'] ?? '3306';
        $username = $config['username'] ?? 'root';
        $password = $config['password'] ?? '';

        $pdo = new PDO("mysql:host=$host;port=$port", $username, $password);
        $pdo->exec("CREATE DATABASE IF NOT EXISTS `$database` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;");
    }
}
