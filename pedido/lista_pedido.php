<?php
include("conexao.php");
$conexao = novaconexao();
ini_set("display_errors", 1);

// --- FILTROS ---
$filtroCliente = $_GET['cliente_id'] ?? '';
$filtroStatus = $_GET['status'] ?? '';
 
// Buscar clientes para o filtro
$clientes = [];
$resClientes = $conexao->query("SELECT idcli, nome FROM clientes WHERE status != 'excluido'");
if ($resClientes->num_rows > 0) {
    while ($row = $resClientes->fetch_assoc()) {
        $clientes[] = $row;
    }
}

// --- CONSULTA DE PEDIDOS ---
$sql = "SELECT 
            p.idped,
            c.nome AS cliente_nome,
            p.status,
            p.data_alteracao,
            COALESCE(SUM(pp.quantidade * pp.preco_unitario), 0) AS valor_total,
            COALESCE(SUM(pp.quantidade), 0) AS qtd_total
        FROM pedidos p
        INNER JOIN clientes c ON p.cliente_id = c.idcli
        LEFT JOIN pedido_produtos pp ON pp.pedido_id = p.idped
        WHERE p.status != 'excluido'";

$params = [];
$types = "";

// Filtros dinâmicos
if (!empty($filtroCliente)) {
    $sql .= " AND p.cliente_id = ?";
    $params[] = $filtroCliente;
    $types .= "i";
}

if (!empty($filtroStatus)) {
    $sql .= " AND p.status = ?";
    $params[] = $filtroStatus;
    $types .= "s";
}

$sql .= " GROUP BY p.idped ORDER BY p.idped DESC";

$stmt = $conexao->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$resultado = $stmt->get_result();

$pedidos = [];
if ($resultado->num_rows > 0) {
    while ($row = $resultado->fetch_assoc()) {
        $pedidos[] = $row;
    }
}
?>

<div class="titulo">Lista de Pedidos</div>

<!-- FILTROS -->
<form method="get" class="form-inline mb-3">
    <input type="hidden" name="dir" value="pedido">
    <input type="hidden" name="file" value="lista_pedido">

    <select name="cliente_id" class="form-control mr-2">
        <option value="">Todos os clientes</option>
        <?php foreach($clientes as $c): ?>
            <option value="<?= $c['idcli'] ?>" <?= $filtroCliente == $c['idcli'] ? 'selected' : '' ?>>
                <?= $c['nome'] ?>
            </option>
        <?php endforeach; ?>
    </select>

    <select name="status" class="form-control mr-2">
        <option value="">Todos os status</option>
        <option value="ativo" <?= $filtroStatus == 'ativo' ? 'selected' : '' ?>>Ativo</option>
        <option value="inativo" <?= $filtroStatus == 'inativo' ? 'selected' : '' ?>>Inativo</option>
    </select>

    <button class="btn btn-primary" type="submit">Filtrar</button>
    <a href="base.php?dir=pedido&file=lista_pedido" class="btn btn-secondary ml-2">Limpar</a>
</form>

<!-- TABELA -->
<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Cliente</th>
            <th>Qtd Itens</th>
            <th>Valor Total</th>
            <th>Data</th>
            <th>Status</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        <?php if(count($pedidos) > 0): ?>
            <?php foreach($pedidos as $p): ?>
                <tr>
                    <td><?= $p['idped'] ?></td>
                    <td><?= $p['cliente_nome'] ?></td>
                    <td><?= $p['qtd_total'] ?></td>
                    <td>R$ <?= number_format($p['valor_total'], 2, ',', '.') ?></td>
                    <td><?= date('d/m/Y H:i', strtotime($p['data_alteracao'])) ?></td>
                    <td><?= ucfirst($p['status']) ?></td>
                    <td>
                        <a href="base.php?dir=pedido&file=alterar_pedido&editar=<?= $p['idped'] ?>" class="btn btn-warning btn-sm">Editar</a>
                        <a href="base.php?dir=pedido&file=excluir_pedido&excluir=<?= $p['idped'] ?>" class="btn btn-danger btn-sm">Excluir</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="7" class="text-center">Nenhum pedido encontrado</td></tr>
        <?php endif; ?>
    </tbody>
</table>
