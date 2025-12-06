<?php

require_once __DIR__ . '/Database.php';

class Associado {
    private $conn;
    private $table = 'associados';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function criar($nome, $email, $cpf, $data_filiacao) {
        $sql = "INSERT INTO {$this->table} (nome, email, cpf, data_filiacao) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssss", $nome, $email, $cpf, $data_filiacao);
        return $stmt->execute();
    }

    public function listar() {
        $sql = "SELECT * FROM {$this->table} ORDER BY nome";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function buscarPorId($id) {
        $sql = "SELECT * FROM {$this->table} WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function atualizar($id, $nome, $email, $cpf, $data_filiacao) {
        $sql = "UPDATE {$this->table} SET nome = ?, email = ?, cpf = ?, data_filiacao = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssssi", $nome, $email, $cpf, $data_filiacao, $id);
        return $stmt->execute();
    }

    public function deletar($id) {
        $sql = "DELETE FROM {$this->table} WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}