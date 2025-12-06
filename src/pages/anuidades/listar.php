<? php
require_once __DIR__ . '/../../classes/Anuidade.php';

$anuidade = new Anuidade();
$anuidades = $anuidade->listar();
?>

<h2>Anuidades</h2>

<a href="index.php?page=anuidades_criar" class="btn btn-success">Nova Anuidade</a>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success" style="margin-top: 20px;">
        <? php 
        $msgs = [
            'criado' => 'Anuidade cadastrada com sucesso! ',
            'atualizado' => 'Anuidade atualizada com sucesso!',
            'deletado' => 'Anuidade removida com sucesso!'
        ];
        echo $msgs[$_GET['msg']] ?? '';
        ?>
    </div>
<?php endif; ?>

<table>
    <thead>
        <tr>
            <th>Ano</th>
            <th>Valor</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($anuidades)): ?>
            <tr>
                <td colspan="3" style="text-align: center;">Nenhuma anuidade cadastrada</td>
            </tr>
        <?php else: ?>
            <?php foreach ($anuidades as $a): ?>
                <tr>
                    <td><? php echo $a['ano']; ?></td>
                    <td>R$ <?php echo number_format($a['valor'], 2, ',', '.'); ?></td>
                    <td class="actions">
                        <a href="index.php?page=anuidades_editar&id=<?php echo $a['id']; ? >" class="btn btn-primary">Editar</a>
                        <a href="index.php?page=anuidades_deletar&id=<? php echo $a['id']; ?>" class="btn btn-danger">Excluir</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>