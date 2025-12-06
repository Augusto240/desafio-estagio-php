<?php
ob_start(); // buffer output so header() can be used in included pages

$page = isset($_GET['page']) ? $_GET['page'] : 'home';

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Devs do RN - Sistema de Gestão</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>Associação Devs do RN</h1>
            <nav>
                <ul>
                    <li><a href="index.php">Início</a></li>
                    <li><a href="index.php?page=associados">Associados</a></li>
                    <li><a href="index.php?page=anuidades">Anuidades</a></li>
                    <li><a href="index.php?page=pagamentos">Pagamentos</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="container">
        <?php
        switch ($page) {
            case 'associados':
                include 'pages/associados/listar.php';
                break;
            case 'associados_criar':
                include 'pages/associados/criar.php';
                break;
            case 'associados_editar':
                include 'pages/associados/editar.php';
                break;
            case 'associados_deletar':
                include 'pages/associados/deletar.php';
                break;
            case 'anuidades':
                include 'pages/anuidades/listar.php';
                break;
            case 'anuidades_criar':
                include 'pages/anuidades/criar.php';
                break;
            case 'anuidades_editar':
                include 'pages/anuidades/editar.php';
                break;
            case 'anuidades_deletar':
                include 'pages/anuidades/deletar.php';
                break;
            case 'pagamentos':
                include 'pages/pagamentos/listar.php';
                break;
            case 'pagamentos_checkout':
                include 'pages/pagamentos/checkout.php';
                break;
            case 'pagamentos_pagar':
                include 'pages/pagamentos/pagar.php';
                break;
            default:
                include 'pages/home.php';
                break;
        }
        ?>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2025 - Associação Devs do RN</p>
        </div>
    </footer>
</body>
</html>
<?php ob_end_flush(); ?>