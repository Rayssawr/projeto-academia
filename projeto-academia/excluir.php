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

if (isset($_GET["id"])) {
    $id = (int) $_GET["id"];
    mysqli_query($conexao, "DELETE FROM alunos WHERE id = $id");
}

header("Location: listar.php");
exit;
?>
