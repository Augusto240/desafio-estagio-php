<?php
require_once __DIR__ .  '/../../classes/Anuidade.php';

$anuidade = new Anuidade();
$id = $_GET['id'] ?? 0;
$dados = $anuidade->buscarPorId($id);

if (!$dados) {
    header('Location: index.php? page=anuidades');
    exit;
}

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ano = $_POST['ano'] ??  '';
    $valor = $_POST['valor'] ?? '';

    $valor = str_replace(',', '.', $valor);

    if (empty($ano) || empty($valor)) {
        $erro = 'Todos os campos são obrigatórios! ';
    } else {
        if ($anuidade->atualizar($id, $ano, $valor)) {
            header('Location: index.php?page=anuidades&msg=atualizado');
            exit;
        } else {
            $erro = 'Erro ao atualizar. Verifique se o ano já existe.';
        }
    }
}
?>

<h2>Editar Anuidade</h2>

<div class="form-container">
    <?php if ($erro): ?>
        <div class="alert alert-danger"><? php echo $erro; ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label for="ano">Ano</label>
            <input type="number" id="ano" name="ano" min="2000" max="2100" required 
                   value="<?php echo $dados['ano']; ?>">
        </div>

        <div class="form-group">
            <label for="valor">Valor (R$)</label>
            <input type="text" id="valor" name="valor" placeholder="100.00" required
                   value="<?php echo $dados['valor']; ?>">
        </div>

        <button type="submit" class="btn btn-success">Salvar</button>
        <a href="index.php?page=anuidades" class="btn btn-danger">Cancelar</a>
    </form>
</div>