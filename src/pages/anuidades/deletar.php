<?php
require_once __DIR__ . '/../../classes/Anuidade.php';

$anuidade = new Anuidade();
$id = $_GET['id'] ??  0;
$dados = $anuidade->buscarPorId($id);

if (!$dados) {
    header('Location: index. php?page=anuidades');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($anuidade->deletar($id)) {
        header('Location: index.php?page=anuidades&msg=deletado');
        exit;
    }
}
?>

<h2>Excluir Anuidade</h2>

<div class="form-container">
    <div class="alert alert-danger">
        Tem certeza que deseja excluir a anuidade do ano <strong><?php echo $dados['ano']; ?></strong>? 
    </div>

    <p style="margin-bottom: 20px;"><strong>Valor:</strong> R$ <?php echo number_format($dados['valor'], 2, ',', '.'); ? ></p>

    <form method="POST">
        <button type="submit" class="btn btn-danger">Confirmar Exclusão</button>
        <a href="index.php?page=anuidades" class="btn btn-primary">Cancelar</a>
    </form>
</div>