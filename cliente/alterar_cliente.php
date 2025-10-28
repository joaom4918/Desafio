<?php

include("./conexao.php");
 $conexao=novaconexao(); 

if($_GET['editar']){
$select="SELECT*FROM clientes WHERE idcli= ? ";  
$stmt=$conexao->prepare($select);
$stmt->bind_param("i",$_GET['editar']);
if($stmt->execute()){
    $result=$stmt->get_result();
    if($result->num_rows>0){
        $dados=$result->fetch_assoc();

    }
}
}
if(count($_POST)>0){
    ini_set("display_errors",1);
    $erros=[];
    if(!filter_input(INPUT_POST,'nome')){

        $erros['nome']="voce não digitou o nome";
    }

     if(!filter_input(INPUT_POST,'cpf')){

        $erros['cpf']="voce não digitou o cpf";
    }

      if(!filter_input(INPUT_POST,'email')){

        $erros['email']="voce não digitou o email";
    }

    $nome=$_POST['nome'];
    $email=$_POST['email'];
    $cpf=$_POST['cpf'];
    $status=$_POST['status'];
    $idcli=$_POST['idcli'];

    if(count($erros)==0){

        $editar_cliente="UPDATE clientes SET nome=?,email=?,cpf=?,status=? WHERE idcli=?";
        $stmt=$conexao->prepare($editar_cliente);
        $params=[$nome,$email,$cpf,$status,$idcli];
        $stmt->bind_param("ssssi",...$params); 
         if($stmt->execute()){
          header("Location:base.php?dir=cliente&file=lista_cliente");
          exit;
        }
        
    }
 

}
?>

<div class="titulo">Atualizar Cliente</div>


<form action="#" method="post">
    <input type="hidden" name="idcli" value="<?= $dados['idcli'] ?>">
<label for="nome">Nome</label>
<input type="text" name="nome" value="<?= $dados['nome'] ?>" class="form-control <?=$erros['nome']?"is-invalid":'' ?>" placeholder="Digite seu nome">

<div class="invalid-feedback">
<?= $erros['nome'] ?>
</div>
<br>
<label for="cpf">Cpf</label>
<input type="text" id="cpf" name="cpf" value="<?= $dados['cpf'] ?>" class="form-control <?= $erros['cpf']?'is-invalid':'' ?>" placeholder="Digite seu cpf"> <br>
<div class="invalid-feedback">
<?= $erros['cpf'] ?>
</div>
<label for="email">email</label>
<input type="email" name="email"  value="<?= $dados['email'] ?>"  class="form-control <?= $erros['email']?'is-invalid':'' ?>" placeholder="Digite seu email">
<div class="invalid-feedback">
<?= $erros['email'] ?>
</div>
<br>
<label for="status">Status</label>

<select name="status" class="form-control">
    <option value="ativo" <?= $dados['status'] == 'ativo' ? 'selected' : '' ?>>Ativo</option>
    <option value="inativo" <?= $dados['status'] == 'inativo' ? 'selected' : '' ?>>Inativo</option>
    <option value="excluido" <?= $dados['status'] == 'excluido' ? 'selected' : '' ?>>Excluído</option>
</select>  
<br>

<button class="btn btn-primary"><i class="fa-solid fa-floppy-disk"> Salvar</i></button>
</form>