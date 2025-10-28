
<?php

function novaconexao($banco="desafio"){

    $host="127.0.0.1:3306";
    $usuario="root";
    $senha="";

    $conexao=mysqli_connect($host,$usuario,$senha,$banco);

    if($conexao->connect_error){
        die("Error".$conexao->connect_error);  
    }

    return $conexao;
}


?>