<?php
require_once __DIR__ . '/../../classes/Pagamento.php';

$pagamento = new Pagamento();
$associados = $pagamento->verificarStatusAssociados();
?>

<h2>Status de Pagamentos</h2>

<? php if (isset($_GET['msg']) && $_GET['msg'] === 'pago'): ?>
    <div class="alert alert-success">Pagamento registrado com sucesso! </div>
<?php endif; ?>

<table>
    <thead>
        <tr>
            <th>Nome</th>
            <th>E-mail</th>
            <th>Data de Filiação</th>
            <th>Status</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($associados)): ?>
            <tr>
                <td colspan="5" style="text-align: center;">Nenhum associado cadastrado</td>
            </tr>
        <?php else: ?>
            <?php foreach ($associados as $a): ?>
                <tr>
                    <td><?php echo htmlspecialchars($a['nome']); ?></td>
                    <td><? php echo htmlspecialchars($a['email']); ?></td>
                    <td><?php echo date('d/m/Y', strtotime($a['data_filiacao'])); ?></td>
                    <td>
                        <? php if ($a['status_pagamento'] === 'Em Dia'): ?>
                            <span class="status-em-dia">Em Dia</span>
                        <?php else: ?>
                            <span class="status-em-atraso">Em Atraso</span>
                        <? php endif; ?>
                    </td>
                    <td>
                        <a href="index.php?page=pagamentos_checkout&id=<? php echo $a['id']; ?>" class="btn btn-primary">Ver Cobranças</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <? php endif; ?>
    </tbody>
</table>