<? php
require_once __DIR__ . '/../../classes/Associado.php';
require_once __DIR__ . '/../../classes/Anuidade.php';
require_once __DIR__ . '/../../classes/Pagamento.php';

$associado_id = $_GET['associado_id'] ?? 0;
$anuidade_id = $_GET['anuidade_id'] ?? 0;

$associadoObj = new Associado();
$associado = $associadoObj->buscarPorId($associado_id);

$anuidadeObj = new Anuidade();
$anuidade = $anuidadeObj->buscarPorId($anuidade_id);

if (!$associado || !$anuidade) {
    header('Location: index. php?page=pagamentos');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pagamento = new Pagamento();
    if ($pagamento->registrarPagamento($associado_id, $anuidade_id)) {
        header('Location: index.php?page=pagamentos_checkout&id=' . $associado_id .  '&msg=pago');
        exit;
    }
}
?>

<h2>Confirmar Pagamento</h2>

<div class="form-container">
    <div class="card">
        <h3>Detalhes do Pagamento</h3>
        <p><strong>Associado:</strong> <?php echo htmlspecialchars($associado['nome']); ?></p>
        <p><strong>Anuidade:</strong> <?php echo $anuidade['ano']; ?></p>
        <p><strong>Valor:</strong> R$ <?php echo number_format($anuidade['valor'], 2, ',', '. '); ?></p>
    </div>

    <form method="POST" style="margin-top: 20px;">
        <p style="margin-bottom: 20px;">Confirma o pagamento desta anuidade? </p>
        <button type="submit" class="btn btn-success">Confirmar Pagamento</button>
        <a href="index.php? page=pagamentos_checkout&id=<?php echo $associado_id; ? >" class="btn btn-danger">Cancelar</a>
    </form>
</div>