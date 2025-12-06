<?php
require_once __DIR__ . '/../../classes/Associado.php';
require_once __DIR__ . '/../../classes/Pagamento. php';

$id = $_GET['id'] ?? 0;

$associadoObj = new Associado();
$associado = $associadoObj->buscarPorId($id);

if (!$associado) {
    header('Location: index.php?page=pagamentos');
    exit;
}

$pagamento = new Pagamento();
$ano_filiacao = date('Y', strtotime($associado['data_filiacao']));
$anuidades = $pagamento->buscarAnuidadesDevidas($id, $ano_filiacao);
$total_devido = $pagamento->calcularTotalDevido($id, $ano_filiacao);
?>

<h2>Cobranças - <? php echo htmlspecialchars($associado['nome']); ?></h2>

<div class="card">
    <h3>Dados do Associado</h3>
    <p><strong>Nome:</strong> <? php echo htmlspecialchars($associado['nome']); ? ></p>
    <p><strong>E-mail:</strong> <?php echo htmlspecialchars($associado['email']); ?></p>
    <p><strong>CPF:</strong> <?php echo htmlspecialchars($associado['cpf']); ?></p>
    <p><strong>Filiado desde:</strong> <?php echo date('d/m/Y', strtotime($associado['data_filiacao'])); ?></p>
</div>

<? php if (isset($_GET['msg']) && $_GET['msg'] === 'pago'): ?>
    <div class="alert alert-success">Pagamento registrado com sucesso!</div>
<?php endif; ?>

<h3>Anuidades</h3>

<table>
    <thead>
        <tr>
            <th>Ano</th>
            <th>Valor</th>
            <th>Status</th>
            <th>Ação</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($anuidades)): ?>
            <tr>
                <td colspan="4" style="text-align: center;">Nenhuma anuidade encontrada</td>
            </tr>
        <?php else: ?>
            <?php foreach ($anuidades as $a): ?>
                <tr>
                    <td><?php echo $a['ano']; ? ></td>
                    <td>R$ <?php echo number_format($a['valor'], 2, ',', '.'); ? ></td>
                    <td>
                        <?php if ($a['pago']): ?>
                            <span class="status-em-dia">Pago</span>
                        <?php else: ?>
                            <span class="status-em-atraso">Pendente</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <? php if (! $a['pago']): ?>
                            <a href="index.php?page=pagamentos_pagar&associado_id=<? php echo $id; ?>&anuidade_id=<?php echo $a['id']; ? >" class="btn btn-success">Pagar</a>
                        <?php else: ?>
                            <span style="color: #999;">-</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <? php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<div class="total-box">
    <h3>Total Devido</h3>
    <div class="valor">R$ <?php echo number_format($total_devido, 2, ',', '.'); ? ></div>
</div>

<div style="margin-top: 20px;">
    <a href="index. php?page=pagamentos" class="btn btn-primary">Voltar</a>
</div>