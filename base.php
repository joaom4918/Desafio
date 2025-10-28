<!DOCTYPE html>
<html lang="pt-br">
<head>
    <?php include("./layout/includes/topo.php"); ?>
    <title>Página inicial</title>
</head>
<body>
    <header class="cabecalho">
        <h1>DESAFIO</h1>
    </header>

    <?php include("./layout/includes/menu.php"); ?>

    <div class="principal">
        <div class="conteudo">
         <?php include("{$_GET['dir']}/{$_GET['file']}.php") ?>
        </div>
    </div>

    <?php include("./layout/includes/rodape.php"); ?>
</body>
</html>
