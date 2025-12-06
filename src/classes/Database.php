<?php

require_once __DIR__ . '/../config/database.php';

class Database {
    private $connection;

    public function connect() {
        // Disable mysqli throwing exceptions so we can handle duplicate keys gracefully
        mysqli_report(MYSQLI_REPORT_OFF);

        $attempts = 0;
        $maxAttempts = 20; // allow a bit more time on cold start

        while ($attempts < $maxAttempts) {
            $this->connection = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

            if (!($this->connection->connect_errno)) {
                $this->connection->set_charset('utf8');
                return $this->connection;
            }

            $attempts++;
            sleep(1); // wait for MySQL to be ready
        }

        // If still failing after retries, surface the last error
        throw new Exception('Erro na conexão com MySQL: ' . $this->connection->connect_error);
    }
}