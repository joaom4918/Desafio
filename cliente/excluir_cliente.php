<?php
include("./conexao.php");
$conexao = novaconexao();
ini_set("display_errors", 1);

if (isset($_GET['excluir'])) {
    $id = $_GET['excluir'];

    $sql = "UPDATE clientes SET status = 'excluido' WHERE idcli = ?";
    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location:base.php?dir=cliente&file=lista_cliente");
        exit;
    } else {
        echo "<div class='alert alert-danger'>Erro ao excluir cliente!</div>";
    }
}
?>
