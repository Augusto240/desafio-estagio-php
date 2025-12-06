<?php
require_once __DIR__ .  '/../../classes/Anuidade.php';

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ano = $_POST['ano'] ??  '';
    $valor = $_POST['valor'] ?? '';

    $valor = str_replace(',', '. ', $valor);

    if (empty($ano) || empty($valor)) {
        $erro = 'Todos os campos são obrigatórios!';
    } else {
        $anuidade = new Anuidade();
        if ($anuidade->criar($ano, $valor)) {
            header('Location: index.php?page=anuidades&msg=criado');
            exit;
        } else {
            $erro = 'Erro ao cadastrar. Verifique se o ano já existe.';
        }
    }
}
?>

<h2>Nova Anuidade</h2>

<div class="form-container">
    <? php if ($erro): ?>
        <div class="alert alert-danger"><?php echo $erro; ?></div>
    <? php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label for="ano">Ano</label>
            <input type="number" id="ano" name="ano" min="2000" max="2100" required 
                   value="<?php echo htmlspecialchars($_POST['ano'] ?? date('Y')); ?>">
        </div>

        <div class="form-group">
            <label for="valor">Valor (R$)</label>
            <input type="text" id="valor" name="valor" placeholder="100.00" required
                   value="<?php echo htmlspecialchars($_POST['valor'] ?? ''); ?>">
        </div>

        <button type="submit" class="btn btn-success">Cadastrar</button>
        <a href="index.php?page=anuidades" class="btn btn-danger">Cancelar</a>
    </form>
</div>