<?php
include('conexao.php'); 
$conexao=novaconexao();

if($_GET['editar']){
$select="SELECT*FROM produtos WHERE idprod= ? ";  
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
    $idprod=$_POST['idprod'];

    if(count($erros)==0){
        $editar_produto="UPDATE produtos SET nome=?,preco=?,estoque=?,descricao=?,status=? WHERE idprod=?";
        $stmt=$conexao->prepare($editar_produto);
        $params=[$nome,$preco,$estoque,$descricao,$status,$idprod];
        $stmt->bind_param("sdissi",...$params); 
        
        if($stmt->execute()){
         header("Location:base.php?dir=produto&file=lista_produto");
          exit;
        }
       
    }


}
?>
 
<div class="titulo">Adicionar Produto</div>

<form action="#" method="post">

  <input type="hidden" name="idprod" value="<?= $dados['idprod'] ?>"> 
<label for="nome">nome</label>
<input type="text" name="nome" value="<?= $dados['nome'] ?>" class="form-control <?=$erros['nome']?'is-invalid':'' ?>" placeholder="Digite  nome">

<div class="invalid-feedback">
    <?= $erros['nome'] ?>
</div>

<br>


<label for="preco">preço</label>

<input type="text" name="preco" value="<?= $dados['preco'] ?>" class="form-control <?=$erros['preco']?'is-invalid':'' ?>" placeholder="Digite  preço">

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