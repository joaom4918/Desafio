<?php

include("./conexao.php");
if(count($_POST)>0){
    $conexao=novaconexao(); 
    //ini_set("display_errors",1);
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
    if(count($erros)==0){

        $inserir_cliente="INSERT INTO clientes (nome,email,cpf,status) Values (?,?,?,?)";
        $stmt=$conexao->prepare($inserir_cliente);
        $params=[$nome,$email,$cpf,$status];
        $stmt->bind_param("ssss",...$params); 
        $stmt->execute();
        
    }
}
?>

<div class="titulo">Adicionar Cliente</div>

<form action="#" method="post">
<label for="nome">Nome</label>
<input type="text" name="nome" class="form-control <?=$erros['nome']?"is-invalid":'' ?>" placeholder="Digite seu nome">

<div class="invalid-feedback">
<?= $erros['nome'] ?>
</div>
<br>
<label for="cpf">Cpf</label>
<input type="text" id="cpf" name="cpf" class="form-control <?= $erros['cpf']?'is-invalid':'' ?>" placeholder="Digite seu cpf"> <br>
<div class="invalid-feedback">
<?= $erros['cpf'] ?>
</div>
<label for="email">email</label>
<input type="email" name="email" class="form-control <?= $erros['email']?'is-invalid':'' ?>" placeholder="Digite seu email">
<div class="invalid-feedback">
<?= $erros['email'] ?>
</div>
<br>
<label for="status">Status</label>

<select name="status" class="form-control">
    <option value="ativo">Ativo</option>
    <option value="inativo">Inativo</option>
    <option value="excluido">excluido</option> 
</select>
<br>

<button class="btn btn-primary"><i class="fa-solid fa-floppy-disk"> Salvar</i></button>
</form>