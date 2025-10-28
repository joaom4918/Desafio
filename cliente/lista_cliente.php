<?php
 


include("conexao.php");
$conexao = novaconexao();
ini_set("display_errors", 1);

$busca = isset($_GET['busca']) ? trim($_GET['busca']) : '';

// Monta o SELECT com filtro
$sql = "SELECT idcli, nome, email, cpf, status 
        FROM clientes 
        WHERE status != 'excluido'";

if ($busca !== '') {
    // Busca pelo termo digitado
    $sql .= " AND (nome LIKE ? OR email LIKE ? OR cpf LIKE ?)";
    $stmt = $conexao->prepare($sql);
    $like = "%{$busca}%";
    $stmt->bind_param("sss", $like, $like, $like);
    $stmt->execute();
    $resultado = $stmt->get_result();
} else {
    // Sem busca: pega todos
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



<div class="titulo">Lista De Clientes</div>

<form method="get" class="form-inline mb-3">
    <input type="hidden" name="dir" value="cliente">
    <input type="hidden" name="file" value="lista_cliente">
    
    <input type="text" name="busca" class="form-control mr-2" 
           placeholder="Buscar por nome, CPF ou e-mail" 
           value="<?= htmlspecialchars($busca) ?>">

    <button class="btn btn-primary" type="submit">Buscar</button>
    <a href="base.php?dir=cliente&file=lista_cliente" class="btn btn-secondary ml-2">Limpar</a>
</form>
<table class="table table-bordered table-striped">
    <thead>
        <th>ID</th>
        <th>NOME</th>
        <th>CPF</th>
        <th>EMAIL</th>
        <th>STATUS</th>
        <th>OPÇÕES</th>
    </thead>

    <tbody>
        <?php foreach($registros as $registro): ?>

    <tr>
        <td><?= $registro['idcli']  ?></td>
        <td><?= $registro['nome']  ?></td>
        <td><?= $registro['cpf']  ?></td>
        <td><?= $registro['email']  ?></td>
        <td><?= $registro['status']  ?></td>  
        <td><a href="base.php?dir=cliente&file=alterar_cliente&editar=<?=$registro['idcli'] ?>" class="btn btn-warning">alterar</a>
            <a href="base.php?dir=cliente&file=excluir_cliente&excluir=<?=$registro['idcli'] ?>" class="btn btn-danger">excluir</a>

    </td>
     
    
    </td>
    </tr>
   <?php endforeach; ?>
    </tbody>
</table>