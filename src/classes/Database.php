<?php

require_once __DIR__ . '/../config/database. php';

class Database {
    private $connection;

    public function connect() {
        $this->connection = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

        if ($this->connection->connect_error) {
            die("Erro na conexao: " . $this->connection->connect_error);
        }

        $this->connection->set_charset("utf8");
        return $this->connection;
    }
}