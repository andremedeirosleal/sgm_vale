<?php
	
	header('Content-Type: application/json; charset=utf-8');
	include($_SERVER['DOCUMENT_ROOT']."/classes/conexao.php"); 	
	include($_SERVER['DOCUMENT_ROOT']."/classes/funcoes.php"); 
	
	noerrors();
	session_start();
	
	//SESSÃO MODIFICÁVEL - CADA TABELA CONTROLÁVEL PRECISA SER PERSONALIZADA AQUI
	mysqli_select_db($con, "CADERNO_DIGITAL");		//banco a se conectar
	$tabela = "TBL_EXECUTANTES_SERVICOS";			//tabela a ser trabalhada
	$permissao = 17;								//código referente à permissão 
	$campoid = "ID";								//Campo utilizado na busca pelo registro, para exclusão e edição
	
	function validadados($acao, $con, $tabela, $permissao){		
		if ($acao == "incluir"){			
			incluir($con, $tabela, $permissao);
		}
	}	
	//FIM DA SESSÃO MODIFICÁVEL -----------------------------------------------------------------------
	
		
		
		
	//FUNÇÕES ESTRUTURADAS PARA USO GENERALIZADO - NÃO MODIFICAR	
	function settext($str){
		return strtr($str, array("\r\n" => '<br>', "\r" => '<br>', "\n" => '<br>', "'"=> "", '"'=> ""));
	}
	
	//Incluir
	function incluir($con, $tabela, $permissao){	
		$permitido = false;
		$permitido = checapermissao($permissao);
		$valorid = $_REQUEST['ID_SERVICO'];
		
		//checa se usuário é executante da demanda
		if (!$permitido){
			mysqli_select_db($con, 'CADERNO_DIGITAL');
			$sql = "SELECT ID_USUARIO_LANCOU FROM TBL_SERVICOS WHERE ID_SERVICO = $valorid";
			$query = mysqli_query($con,$sql);
			$row = mysqli_fetch_array($query);			
			if ($_SESSION['ID_USUARIO'] == $row['ID_USUARIO_LANCOU']) $permitido = true;				
		}	
		
		if ($permitido){
			$sql = "INSERT INTO $tabela(";		
			
			//imprime todas as variaveis recebidas
			foreach ($_REQUEST as $key => $value){
				if ($key != 'acao')
				$sql .= "{$key},";
			}							
			
			//remove a última ","
			$sql = substr($sql, 0, strlen($sql) - 1);													
			$sql .= ")VALUES (";		
			
			//imprime todos os valores das variaveis recebidas
			foreach ($_REQUEST as $key => $value){
				if ($key != 'acao')
				$sql .= "'". settext($value). "',";
			}		
			
			//remove a última ","	
			$sql = substr($sql, 0, strlen($sql) - 1);													
			$sql .= ")";
			
			
			$result = mysqli_query($con, $sql);	
			
			//verifica se salvou com sucesso
			if (!$result){
				die('erro \n'.$sql);		
			}else{
				echo 'sucesso';
			}	
		}else echo 'acesso';
	}
	
	function excluir($con, $tabela, $campoid, $codigo, $permissao){						
		$permitido = false;
		$permitido = checapermissao($permissao);		
		
		//checa se usuário é executante da demanda
		if (!$permitido){
			mysqli_select_db($con, 'CADERNO_DIGITAL');
			$sql = "SELECT TBL_EXECUTANTES_SERVICOS.ID_SERVICO, TBL_SERVICOS.ID_USUARIO_LANCOU
			FROM TBL_EXECUTANTES_SERVICOS left join TBL_SERVICOS ON TBL_EXECUTANTES_SERVICOS.ID_SERVICO = TBL_SERVICOS.ID_SERVICO
			WHERE TBL_EXECUTANTES_SERVICOS.ID = $codigo";
			$query = mysqli_query($con,$sql);
			$row = mysqli_fetch_array($query);						
			if ($_SESSION['ID_USUARIO'] == $row['ID_USUARIO_LANCOU']) $permitido = true;				
		}	
		
		if ($permitido){
			if ($codigo < 1) return "erro: código inválido";
				
			$sql = "DELETE FROM TBL_EXECUTANTES_SERVICOS WHERE ID = $codigo ";			
					
			if (mysqli_query($con, $sql)){
				echo "sucesso";
			}else die('erro\n'.mysqli_error()."\n");
			
			mysqli_close($con);						
		}else {	echo "acesso";	}		
	}
		
	if (isset($_REQUEST['acao']) && $_REQUEST['acao'] == "incluir"){
		validadados("incluir", $con, $tabela, $permissao);}
		
	if (isset($_REQUEST['acao']) && $_REQUEST['acao'] == "excluir"){				
		if (isset($_REQUEST['codigo']) && strlen($_REQUEST['codigo']) >0){			
			excluir($con, $tabela, $campoid, $_REQUEST['codigo'], $permissao);
		}
	}
?>