<? php

require_once __DIR__ . '/Database.php';

class Anuidade {
    private $conn;
    private $table = 'anuidades';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function criar($ano, $valor) {
        $sql = "INSERT INTO {$this->table} (ano, valor) VALUES (?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("id", $ano, $valor);
        return $stmt->execute();
    }

    public function listar() {
        $sql = "SELECT * FROM {$this->table} ORDER BY ano DESC";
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

    public function buscarPorAno($ano) {
        $sql = "SELECT * FROM {$this->table} WHERE ano = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $ano);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function atualizar($id, $ano, $valor) {
        $sql = "UPDATE {$this->table} SET ano = ?, valor = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("idi", $ano, $valor, $id);
        return $stmt->execute();
    }

    public function deletar($id) {
        $sql = "DELETE FROM {$this->table} WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}