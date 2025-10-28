<?php
include("./conexao.php");
$conexao = novaconexao();
ini_set("display_errors", 1);

if (isset($_GET['excluir'])) {
    $id = $_GET['excluir'];

    $sql = "UPDATE pedidos SET status = 'excluido' WHERE idped = ?";
    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location:base.php?dir=pedido&file=lista_pedido");
        exit;
    } else {
        echo "<div class='alert alert-danger'>Erro ao excluir pedido!</div>";
    }
}
?>
