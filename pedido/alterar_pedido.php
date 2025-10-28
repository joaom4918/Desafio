<?php
include("conexao.php");
$conexao = novaconexao();
ini_set("display_errors", 1);

$clientes = [];
$produtos = [];
$erros = [];
$dados = []; // guarda os dados do pedido
$produtos_pedido = [];

// Carrega clientes ativos
$result = $conexao->query("SELECT idcli, nome FROM clientes WHERE status='ativo'");
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) $clientes[] = $row;
}

// Carrega produtos ativos
$result = $conexao->query("SELECT idprod, nome, preco, estoque FROM produtos WHERE status='ativo'");
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) $produtos[] = $row;
}

// Se for edição, busca o pedido e os produtos já vinculados
if (isset($_GET['editar'])) {
    $idped= $_GET['editar'];

    // Pedido principal
    $stmt = $conexao->prepare("SELECT cliente_id FROM pedidos WHERE idped = ?"); 
    $stmt->bind_param("i", $idped);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res->num_rows > 0) {
        $dados = $res->fetch_assoc();
    }

    // Produtos do pedido
    $stmt = $conexao->prepare("SELECT produto_id, quantidade FROM pedido_produtos WHERE pedido_id = ?");
    $stmt->bind_param("i", $idped);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($row = $res->fetch_assoc()) {
        $produtos_pedido[$row['produto_id']] = $row['quantidade'];
    }
}

// Se o formulário foi enviado
if (count($_POST) > 0) {
    $cliente_id = $_POST['cliente_id'];
    $produtos_selecionados = $_POST['produto_id'] ?? [];
    $quantidades = $_POST['quantidade'] ?? [];

    if (!$cliente_id) $erros['cliente'] = "Selecione um cliente";
    if (count($produtos_selecionados) == 0) $erros['produtos'] = "Selecione ao menos um produto";

    if (count($erros) == 0) {
        if (isset($_GET['editar'])) {
            // Atualiza pedido existente
            $idpedido = $_GET['editar'];

            $stmt = $conexao->prepare("UPDATE pedidos SET cliente_id=?, data_alteracao=NOW() WHERE idped=?");
            $stmt->bind_param("ii", $cliente_id, $idpedido);
            $stmt->execute();

            // Remove os produtos antigos
            $conexao->query("DELETE FROM pedido_produtos WHERE pedido_id=$idpedido");

            // Insere os novos
            $stmt_prod = $conexao->prepare("INSERT INTO pedido_produtos (pedido_id, produto_id, quantidade, preco_unitario) VALUES (?, ?, ?, ?)");
            for ($i = 0; $i < count($produtos_selecionados); $i++) {
                $prod_id = $produtos_selecionados[$i];
                $qtde = $quantidades[$i];
                $res = $conexao->query("SELECT preco FROM produtos WHERE idprod=$prod_id");
                $preco = $res->fetch_assoc()['preco'];
                $stmt_prod->bind_param("iiid", $idpedido, $prod_id, $qtde, $preco);
                $stmt_prod->execute();
            }
        } else {
            // Novo pedido
            $stmt = $conexao->prepare("INSERT INTO pedidos (cliente_id, status, data_alteracao) VALUES (?, 'ativo', NOW())");
            $stmt->bind_param("i", $cliente_id);
            $stmt->execute();
            $idpedido = $stmt->insert_id;

            $stmt_prod = $conexao->prepare("INSERT INTO pedido_produtos (pedido_id, produto_id, quantidade, preco_unitario) VALUES (?, ?, ?, ?)");
            for ($i = 0; $i < count($produtos_selecionados); $i++) {
                $prod_id = $produtos_selecionados[$i];
                $qtde = $quantidades[$i];
                $res = $conexao->query("SELECT preco FROM produtos WHERE idprod=$prod_id");
                $preco = $res->fetch_assoc()['preco'];
                $stmt_prod->bind_param("iiid", $idpedido, $prod_id, $qtde, $preco);
                $stmt_prod->execute();
            }
        }

        header("Location: base.php?dir=pedido&file=lista_pedido");
        exit;
    }
}
?>

<div class="titulo">
    <?= isset($_GET['editar']) ? 'Alterar Pedido' : 'Adicionar Pedido' ?>
</div>

<form method="post">
    <label for="cliente">Cliente</label>
    <select name="cliente_id" class="form-control <?= isset($erros['cliente']) ? 'is-invalid' : '' ?>">
        <option value="">Selecione um cliente</option>
        <?php foreach ($clientes as $c): ?>
            <option value="<?= $c['idcli'] ?>"
                <?= ($dados['cliente_id'] ?? '') == $c['idcli'] ? 'selected' : '' ?>>
                <?= $c['nome'] ?>
            </option>
        <?php endforeach; ?>
    </select>
    <div class="invalid-feedback"><?= $erros['cliente'] ?? '' ?></div>
    <br>

    <label>Produtos</label>
    <?php foreach ($produtos as $p): 
        $checked = isset($produtos_pedido[$p['idprod']]) ? 'checked' : '';
        $qtde = $produtos_pedido[$p['idprod']] ?? 1;
    ?>
        <div class="form-inline mb-2">
            <input type="checkbox" name="produto_id[]" value="<?= $p['idprod'] ?>" <?= $checked ?> class="mr-2">
            <?= $p['nome'] ?> (R$ <?= number_format($p['preco'], 2, ",", ".") ?>)
            <input type="number" name="quantidade[]" min="1" value="<?= $qtde ?>" class="form-control ml-2" style="width:80px;">
        </div>
    <?php endforeach; ?>
    <div class="text-danger"><?= $erros['produtos'] ?? '' ?></div>
    <br>

    <button class="btn btn-primary">
        <?= isset($_GET['editar']) ? 'Salvar Alterações' : 'Cadastrar Pedido' ?>
    </button>
</form>
