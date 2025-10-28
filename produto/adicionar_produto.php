<?php
include('conexao.php');
$conexao=novaconexao();
if(count($_POST)>0){
    //ini_set("display_errors",1);
    $erros=[];
      if(!filter_input(INPUT_POST,'nome')){
        $erros['nome']="voce não digitou o nome";
    }

      if(!filter_input(INPUT_POST,'preco')){

        $erros['preco']="voce não digitou o preco";
    }

      if(!filter_input(INPUT_POST,'estoque')){

        $erros['estoque']="voce não digitou estoque";
    }

      if(!filter_input(INPUT_POST,'descricao')){

        $erros['descricao']="voce não digitou a decricao";
    }

    
    $nome=$_POST['nome'];
    $preco=$_POST['preco'];
    $estoque=$_POST['estoque'];
    $descricao=$_POST['descricao'];
    $status=$_POST['status'];

    if(count($erros)==0){
        $inserir_produto="INSERT INTO produtos (nome,preco,estoque,descricao,status) Values (?,?,?,?,?)";
        $stmt=$conexao->prepare($inserir_produto);
        $params=[$nome,$preco,$estoque,$descricao,$status];
        $stmt->bind_param("sdiss",...$params); 
        
        $stmt->execute();
    }


}
?>

<div class="titulo">Adicionar Produto</div>

<form action="#" method="post">

<label for="nome">nome</label>
<input type="text" name="nome" class="form-control <?=$erros['nome']?'is-invalid':'' ?>" placeholder="Digite  nome">

<div class="invalid-feedback">
    <?= $erros['nome'] ?>
</div>

<br>


<label for="preco">preço</label>
<input type="text" name="preco" class="form-control <?=$erros['preco']?'is-invalid':'' ?>" placeholder="Digite  preço">

<div class="invalid-feedback">
    <?= $erros['preco'] ?>
</div>
<br>


<label for="estoque">estoque</label>
<input type="number" name="estoque" class="form-control <?=$erros['estoque']?'is-invalid':'' ?>" placeholder="Digite estoque">

<div class="invalid-feedback">
    <?= $erros['estoque'] ?>
</div>
<br>
<label for="descricao">Descricao</label><br>
<textarea name="descricao" class="form-control <?= $erros['descricao']?'is-invalid':'' ?>"></textarea>
<div class="invalid-feedback">
    <?= $erros['descricao'] ?>
</div>
<label for="status">Status</label>
<br>
<select name="status" class="form-control">
    <option value="ativo">Ativo</option>
    <option value="inativo">Inativo</option>
    <option value="excluido">excluido</option> 
</select>
<br>
<button class="btn btn-primary">Salvar</button>

</form>