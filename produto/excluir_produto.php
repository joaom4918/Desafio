<?php
include("./conexao.php");
$conexao = novaconexao();
ini_set("display_errors", 1);

if (isset($_GET['excluir'])) {
    $id = $_GET['excluir'];

    $sql = "UPDATE produtos SET status = 'excluido' WHERE idprod = ?";
    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location:base.php?dir=produto&file=lista_produto");
        exit;
    } else {
        echo "<div class='alert alert-danger'>Erro ao excluir Produto!</div>";
    }
}
?>
