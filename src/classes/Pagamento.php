<?php

require_once __DIR__ . '/Database.php';

class Pagamento {
    private $conn;
    private $table = 'pagamentos';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function buscarAnuidadesDevidas($associado_id, $ano_filiacao) {
        $ano_atual = date('Y');
        
        $sql = "SELECT a.*, 
                COALESCE(p. pago, 0) as pago,
                p.id as pagamento_id
                FROM anuidades a
                LEFT JOIN pagamentos p ON p. anuidade_id = a.id AND p.associado_id = ? 
                WHERE a. ano >= ?  AND a.ano <= ?
                ORDER BY a.ano";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("iii", $associado_id, $ano_filiacao, $ano_atual);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function registrarPagamento($associado_id, $anuidade_id) {
        $sql = "INSERT INTO {$this->table} (associado_id, anuidade_id, pago, data_pagamento) 
                VALUES (?, ?, 1, NOW())
                ON DUPLICATE KEY UPDATE pago = 1, data_pagamento = NOW()";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $associado_id, $anuidade_id);
        return $stmt->execute();
    }

    public function cancelarPagamento($associado_id, $anuidade_id) {
        $sql = "UPDATE {$this->table} SET pago = 0, data_pagamento = NULL 
                WHERE associado_id = ? AND anuidade_id = ? ";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $associado_id, $anuidade_id);
        return $stmt->execute();
    }

    public function verificarStatusAssociados() {
        $ano_atual = date('Y');
        
        $sql = "SELECT a.*,
                CASE 
                    WHEN EXISTS (
                        SELECT 1 FROM anuidades an
                        LEFT JOIN pagamentos p ON p.anuidade_id = an. id AND p.associado_id = a.id
                        WHERE an.ano >= YEAR(a.data_filiacao) 
                        AND an.ano <= ? 
                        AND (p.pago IS NULL OR p.pago = 0)
                    ) THEN 'Em Atraso'
                    ELSE 'Em Dia'
                END as status_pagamento
                FROM associados a
                ORDER BY a.nome";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $ano_atual);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function calcularTotalDevido($associado_id, $ano_filiacao) {
        $ano_atual = date('Y');
        
        $sql = "SELECT SUM(a.valor) as total
                FROM anuidades a
                LEFT JOIN pagamentos p ON p.anuidade_id = a.id AND p. associado_id = ?
                WHERE a.ano >= ? AND a.ano <= ? 
                AND (p.pago IS NULL OR p.pago = 0)";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("iii", $associado_id, $ano_filiacao, $ano_atual);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        return $row['total'] ?? 0;
    }
}