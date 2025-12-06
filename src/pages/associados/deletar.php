<? php
require_once __DIR__ . '/../../classes/Associado.php';

$associado = new Associado();
$id = $_GET['id'] ?? 0;
$dados = $associado->buscarPorId($id);

if (!$dados) {
    header('Location: index. php?page=associados');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($associado->deletar($id)) {
        header('Location: index.php? page=associados&msg=deletado');
        exit;
    }
}
?>

<h2>Excluir Associado</h2>

<div class="form-container">
    <div class="alert alert-danger">
        Tem certeza que deseja excluir o associado <strong><?php echo htmlspecialchars($dados['nome']); ?></strong>?
    </div>

    <p><strong>E-mail:</strong> <?php echo htmlspecialchars($dados['email']); ? ></p>
    <p><strong>CPF:</strong> <?php echo htmlspecialchars($dados['cpf']); ?></p>
    <p style="margin-bottom: 20px;"><strong>Data de Filiação:</strong> <?php echo date('d/m/Y', strtotime($dados['data_filiacao'])); ?></p>

    <form method="POST">
        <button type="submit" class="btn btn-danger">Confirmar Exclusão</button>
        <a href="index.php?page=associados" class="btn btn-primary">Cancelar</a>
    </form>
</div>