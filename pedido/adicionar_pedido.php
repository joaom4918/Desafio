<?php
include("conexao.php");
$conexao = novaconexao();
ini_set("display_errors", 1);


$clientes = [];
$result = $conexao->query("SELECT idcli, nome FROM clientes WHERE status='ativo'");
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $clientes[] = $row;
    }
}


$produtos = [];
$result = $conexao->query("SELECT idprod, nome, preco, estoque FROM produtos WHERE status='ativo'");
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $produtos[] = $row;
    }
}

// Inicializa erros
$erros = [];

// Processa o formulário
if(count($_POST) > 0){
    $cliente_id = $_POST['cliente_id'];
    $produtos_selecionados = $_POST['produto_id'] ?? [];
    $quantidades = $_POST['quantidade'] ?? [];

    // Validação simples
    if(!$cliente_id) $erros['cliente'] = "Selecione um cliente";
    if(count($produtos_selecionados) == 0) $erros['produtos'] = "Selecione ao menos um produto";

    if(count($erros) == 0){
        // Inserir pedido
         $stmt = $conexao->prepare("INSERT INTO pedidos (cliente_id, status, data_alteracao) VALUES (?, 'ativo', NOW())");

        $stmt->bind_param("i", $cliente_id);
        $stmt->execute();
        $pedido_id = $stmt->insert_id;

       
        $stmt_prod = $conexao->prepare("INSERT INTO pedido_produtos (pedido_id, produto_id, quantidade, preco_unitario) VALUES (?, ?, ?, ?)");

        for($i=0; $i<count($produtos_selecionados); $i++){
            $prod_id = $produtos_selecionados[$i];
            $qtde = $quantidades[$i];
            
           
            $res = $conexao->query("SELECT preco FROM produtos WHERE idprod=$prod_id");
            $preco = $res->fetch_assoc()['preco'];

            $stmt_prod->bind_param("iiid", $pedido_id, $prod_id, $qtde, $preco);
            $stmt_prod->execute();
        }

        header("Location:base.php?dir=pedido&file=lista_pedido");
        exit;
    }
}
?>

<div class="titulo">Adicionar Pedido</div>

<form method="post">
    <label for="cliente">Cliente</label>
    <select name="cliente_id" class="form-control <?= isset($erros['cliente']) ? 'is-invalid' : '' ?>">
        <option value="">Selecione um cliente</option>
        <?php foreach($clientes as $c): ?>
            <option value="<?= $c['idcli'] ?>"><?= $c['nome'] ?></option>
        <?php endforeach; ?>
    </select>
    <div class="invalid-feedback"><?= $erros['cliente'] ?? '' ?></div>
    <br>

    <label>Produtos</label>
    <?php foreach($produtos as $p): ?>
        <div class="form-inline mb-2">
            <input type="checkbox" name="produto_id[]" value="<?= $p['idprod'] ?>" class="mr-2">
            <?= $p['nome'] ?> (R$ <?= number_format($p['preco'],2,",",".") ?>)
            <input type="number" name="quantidade[]" min="1" value="1" class="form-control ml-2" style="width:80px;">
        </div>
    <?php endforeach; ?>
    <div class="text-danger"><?= $erros['produtos'] ?? '' ?></div>
    <br>

    <button class="btn btn-primary">Salvar Pedido</button>
</form>
