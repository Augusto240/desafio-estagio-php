<?php
require_once __DIR__ . '/../../classes/Associado.php';

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ??  '');
    $cpf = trim($_POST['cpf'] ?? '');
    $data_filiacao = $_POST['data_filiacao'] ?? '';

    if (empty($nome) || empty($email) || empty($cpf) || empty($data_filiacao)) {
        $erro = 'Todos os campos são obrigatórios!';
    } else {
        $associado = new Associado();
        try {
            if ($associado->criar($nome, $email, $cpf, $data_filiacao)) {
                header('Location: index.php?page=associados&msg=criado');
                exit;
            }
            $erro = 'Erro ao cadastrar. Verifique se o CPF ou e-mail já existe.';
        } catch (Exception $e) {
            $erro = 'Erro ao cadastrar: ' . htmlspecialchars($e->getMessage());
        }
    }
}
?>

<h2>Novo Associado</h2>

<div class="form-container">
    <?php if ($erro): ?>
        <div class="alert alert-danger"><?php echo $erro; ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label for="nome">Nome</label>
            <input type="text" id="nome" name="nome" required 
                   value="<?php echo htmlspecialchars($_POST['nome'] ?? ''); ?>">
        </div>

        <div class="form-group">
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" required
                   value="<?php echo htmlspecialchars($_POST['email'] ??  ''); ?>">
        </div>

        <div class="form-group">
            <label for="cpf">CPF</label>
            <input type="text" id="cpf" name="cpf" placeholder="000.000.000-00" required
                   value="<?php echo htmlspecialchars($_POST['cpf'] ?? ''); ?>">
        </div>

        <div class="form-group">
            <label for="data_filiacao">Data de Filiação</label>
            <input type="date" id="data_filiacao" name="data_filiacao" required
                   value="<?php echo $_POST['data_filiacao'] ?? ''; ?>">
        </div>

        <button type="submit" class="btn btn-success">Cadastrar</button>
        <a href="index.php?page=associados" class="btn btn-danger">Cancelar</a>
    </form>
</div>