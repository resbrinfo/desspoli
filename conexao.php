<?php
	$servidor = "ip-45-79-54-170.cloudezapp.io";
	$usuario = "dess";
	$senha = "iQHCQ*9z8kI5";
	$dbname = "dess";

	//Criar a conexao
	$conn = mysqli_connect($servidor, $usuario, $senha, $dbname);

	if(!$conn){
		die("Falha na conexao: " . mysqli_connect_error());
	}else{
		//echo "Conexao realizada com sucesso";
	}

?>
