<header class="topo">
    <a href="index.php" class="logo-vice">
        <span class="logo-sub">VICE</span>
        <span class="logo-main">FIT</span>
    </a>

    <nav class="menu">
        <a href="index.php">Início</a>
        <a href="cadastro.php">Cadastrar</a>
        <a href="listar.php">Alunos</a>
        <button type="button" id="btn-tema" class="btn-tema">Modo Claro</button>
    </nav>
</header>


<?php
require_once "includes/conexao.php";

$erro = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = mysqli_real_escape_string($conexao, trim($_POST["nome"]));
    $telefone = mysqli_real_escape_string($conexao, trim($_POST["telefone"]));
    $plano = mysqli_real_escape_string($conexao, $_POST["plano"]);
    $objetivo = mysqli_real_escape_string($conexao, trim($_POST["objetivo"]));

    if ($nome !== "" && $telefone !== "" && $plano !== "" && $objetivo !== "") {
        $sql = "INSERT INTO alunos (nome, telefone, plano, objetivo) VALUES ('$nome', '$telefone', '$plano', '$objetivo')";
        if (mysqli_query($conexao, $sql)) {
            header("Location: listar.php");
            exit;
        } else {
            $erro = "Erro ao cadastrar.";
        }
    } else {
        $erro = "Preencha todos os campos.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar - Vice Fit</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>
    <header class="topo">
        <h1>Vice Fit</h1>
        <nav class="menu">
            <a href="index.php">Início</a>
            <a href="cadastro.php">Cadastrar</a>
            <a href="listar.php">Alunos</a>
            <button type="button" id="btn-tema">Modo Dark</button>
        </nav>
    </header>

    <main class="container">
        <section class="caixa">
            <h2>Cadastrar Aluno</h2>
            <?php if ($erro !== ""): ?><p class="erro"><?php echo $erro; ?></p><?php endif; ?>
            <p id="erro-js" class="erro"></p>

            <form method="POST" action="cadastro.php" id="form-cadastro">
                <label for="nome">Nome:</label>
                <input type="text" id="nome" name="nome">

                <label for="telefone">Telefone:</label>
                <input type="text" id="telefone" name="telefone">

                <label for="plano">Plano:</label>
                <select id="plano" name="plano">
                    <option value="">Selecione...</option>
                    <option value="Mensal">Mensal</option>
                    <option value="Trimestral">Trimestral</option>
                    <option value="Anual">Anual</option>
                </select>

                <label for="objetivo">Objetivo:</label>
                <input type="text" id="objetivo" name="objetivo">

                <button type="submit">Salvar</button>
            </form>
        </section>
    </main>

    <script src="js/script.js"></script>
</body>
</html>
