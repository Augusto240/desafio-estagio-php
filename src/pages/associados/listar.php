<? php
require_once __DIR__ . '/../../classes/Associado. php';

$associado = new Associado();
$associados = $associado->listar();
?>

<h2>Associados</h2>

<a href="index.php?page=associados_criar" class="btn btn-success">Novo Associado</a>

<? php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success" style="margin-top: 20px;">
        <?php 
        $msgs = [
            'criado' => 'Associado cadastrado com sucesso! ',
            'atualizado' => 'Associado atualizado com sucesso!',
            'deletado' => 'Associado removido com sucesso!'
        ];
        echo $msgs[$_GET['msg']] ?? '';
        ?>
    </div>
<?php endif; ?>

<table>
    <thead>
        <tr>
            <th>Nome</th>
            <th>E-mail</th>
            <th>CPF</th>
            <th>Data de Filiação</th>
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
                    <td><?php echo htmlspecialchars($a['email']); ?></td>
                    <td><?php echo htmlspecialchars($a['cpf']); ?></td>
                    <td><? php echo date('d/m/Y', strtotime($a['data_filiacao'])); ?></td>
                    <td class="actions">
                        <a href="index.php?page=pagamentos_checkout&id=<?php echo $a['id']; ?>" class="btn btn-warning">Cobranças</a>
                        <a href="index.php?page=associados_editar&id=<? php echo $a['id']; ?>" class="btn btn-primary">Editar</a>
                        <a href="index.php?page=associados_deletar&id=<? php echo $a['id']; ?>" class="btn btn-danger">Excluir</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>