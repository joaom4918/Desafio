<?php
 



include("conexao.php");
$conexao = novaconexao();
ini_set("display_errors", 1);

// Captura o termo de busca
$busca = isset($_GET['busca']) ? trim($_GET['busca']) : '';

// Monta o SELECT com filtro
$sql = "SELECT idprod, nome, preco, estoque, descricao, status 
        FROM produtos
        WHERE status != 'excluido'";

if ($busca !== '') {
    $sql .= " AND (nome LIKE ? OR descricao LIKE ?)";
    $stmt = $conexao->prepare($sql);
    $like = "%{$busca}%";
    $stmt->bind_param("ss", $like, $like);
    $stmt->execute();
    $resultado = $stmt->get_result();
} else {
    $resultado = $conexao->query($sql);
}

// Preenche o array de registros
$registros = [];
if ($resultado && $resultado->num_rows > 0) {
    while ($row = $resultado->fetch_assoc()) {
        $registros[] = $row;
    }
}
?>



<div class="titulo">Lista de Produto</div>

<form method="get" class="form-inline mb-3">
    <input type="hidden" name="dir" value="produto">
    <input type="hidden" name="file" value="lista_produto">
    
    <input type="text" name="busca" class="form-control mr-2" 
           placeholder="Buscar por nome ou descrição" 
           value="<?= htmlspecialchars($busca) ?>">

    <button class="btn btn-primary" type="submit">Buscar</button>
    <a href="base.php?dir=produto&file=lista_produto" class="btn btn-secondary ml-2">Limpar</a>
</form>

<table class="table table-bodered">

<thead>
    <th>ID</th>
    <th>NOME</th>
    <th>PREÇO</th>
    <th>ESTOQUE</th>
    <th>DESCRIÇÃO</th>
    <th>STATUS</th>
    <th>OPÇÕES</th>
</thead>

<tbody>
    <?php foreach($registros as $registro): ?>
    <tr>
        <td><?= $registro['idprod']  ?></td>
        <td><?= $registro['nome']  ?></td>
        <td><?= $registro['preco']  ?></td>
        <td><?= $registro['estoque']  ?></td>
        <td><?= $registro['descricao']  ?></td>  
        <td><?= $registro['status']  ?></td>     
        <td><a href="base.php?dir=produto&file=alterar_produto&editar=<?=$registro['idprod']  ?>" class="btn btn-warning">editar</a>
          <a href="base.php?dir=produto&file=excluir_produto&excluir=<?=$registro['idprod']  ?>" class="btn btn-danger">excluir</a>
    </td>
    </tr>
    <?php endforeach; ?>
</tbody>
</table>

