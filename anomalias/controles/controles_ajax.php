<?php
	
	header('Content-Type: application/json; charset=utf-8');
	include($_SERVER['DOCUMENT_ROOT']."/classes/conexao.php"); 	
	include($_SERVER['DOCUMENT_ROOT']."/classes/funcoes.php"); 
	
	noerrors();
	session_start();
	
	//para o caso de esgotamento da sessao (não usar checa login, porque nao redireciona)
	if (!isset($_SESSION['ID_USUARIO'])) echo "acesso";
	
	//SESSÃO MODIFICÁVEL - CADA TABELA CONTROLÁVEL PRECISA SER PERSONALIZADA AQUI
	mysqli_select_db($con, "ANOMALIAS");	//banco a se conectar
	
	$tabela = "TBL_ANOMALIAS";					//tabela a ser trabalhada
	//$tabela = $_REQUEST["tabela"];
	$permissao = 21;							//código referente à permissão 
	//$campoid = "ID_ANOMALIA";					//Campo utilizado na busca pelo registro, para exclusão e edição
	$campoid = $_REQUEST["campoid"];
	
	function validadados($acao, $con, $tabela, $campoid, $permissao){
		//ação de inclusão
		if ($acao == "incluir"){				
			incluir($con, $tabela);
		}
		
		//se editar
		if ($acao == "editar"){
			//edita registro
			$resultado = editar($con, $tabela, $campoid, $permissao);	
		}			
	}	
	//FIM DA SESSÃO MODIFICÁVEL -----------------------------------------------------------------------
	
		
		
		
	//FUNÇÕES ESTRUTURADAS PARA USO GENERALIZADO - NÃO MODIFICAR	
	function settext($str){
		return trim(strtr($str, array("\r\n" => '<br>', "\r" => '<br>', "\n" => '<br>', "'"=> "", '"'=> "")));
	}
	
	//Incluir
	function incluir($con, $tabela){	
		$sql = "INSERT INTO $tabela(";		
		
		//imprime todas as variaveis recebidas
		foreach ($_REQUEST as $key => $value){
			if ($key != 'acao' && $key != 'campoid' && $key != 'tabela')
			$sql .= "{$key},";
		}							
		
		//remove a última ","
		$sql = substr($sql, 0, strlen($sql) - 1);													
		$sql .= ")VALUES (";		
		
		//imprime todos os valores das variaveis recebidas
		foreach ($_REQUEST as $key => $value){
			if ($key != 'acao' && $key != 'campoid'  && $key != 'tabela')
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
			echo 'sucesso'. mysqli_insert_id($con);
			
		}	
	}
		
	function excluir($con, $tabela, $campoid, $codigo, $permissao){						
		$permitido = checapermissao($permissao);
		
		// //checa se usuario é o mesmo que lançou o serviço
		// if(!$permitido){
		// 	$sql = "SELECT ID_USUARIO_LANCOU FROM $tabela WHERE $campoid = $codigo";
		// 	$query = mysqli_query($con, $sql);
		// 	$row = mysqli_fetch_assoc($query);
		// 	if ($row['ID_USUARIO_LANCOU'] == $_SESSION['ID_USUARIO']){
		// 		$permitido = true;
		// 	}
		// }
		
		if ($permitido){
			if ($codigo < 1) return "erro: código inválido";
				
			$sql = "UPDATE $tabela SET BT_EXCLUIDO = 1 WHERE $campoid = $codigo ";			
					
			if (mysqli_query($con, $sql)){
				echo 'sucesso ultimoID:'. mysqli_insert_id($con);
			}else echo('erro');
			
			mysqli_close($con);						
		}else {
			echo "acesso";
		}		
	}
	
	function editar($con, $tabela, $campoid, $permissao){	
		$permitido = false;
		$permitido = checapermissao($permissao);
		$valorid = $_REQUEST[$campoid];
		
		// //checa se usuário é executante da demanda
		// if (!$permitido){
		// 	mysqli_select_db($con, 'ANOMALIAS');
		// 	$sql = "SELECT ID_USUARIO_LANCOU FROM $tabela WHERE $campoid = $valorid";
		// 	$query = mysqli_query($con,$sql);
		// 	$row = mysqli_fetch_array($query);
		// 	if ($_SESSION['ID_USUARIO'] == $row['ID_USUARIO_LANCOU']) $permitido = true;					
		// }		
		
		if ($permitido){			
			$sql = "UPDATE $tabela SET ";		
				
			//imprime todas as variaveis recebidas
			foreach ($_REQUEST as $key => $value){
				if ($key != 'acao' && $key != 'campoid'  && $key != 'tabela'){ 					
					if ($value != "NULL"){
						$sql .= "{$key}='" . trim($value) ."',";}
					else{
						$sql .= "{$key}=" . trim($value) .",";
					}
				}
			}							
			
			//remove a última ","
			$sql = substr($sql, 0, strlen($sql) - 1);															
			$sql .= " WHERE $campoid = $valorid";					
				
			$result = mysqli_query($con, $sql);			
			//verifica se salvou com sucesso
			if (!$result){ echo ('erro'.$sql);	}
			else{																
				echo ('sucesso');				
			}			
		}else echo 'acesso';		
	}
	
	if (isset($_REQUEST['acao']) && $_REQUEST['acao'] == "incluir"){
		validadados("incluir", $con, $tabela, $campoid, $permissao);}
		
	if (isset($_REQUEST['acao']) && $_REQUEST['acao'] == "editar"){
		validadados("editar", $con, $tabela, $campoid, $permissao);}
	
	if (isset($_REQUEST['acao']) && $_REQUEST['acao'] == "excluir"){				
		if (isset($_REQUEST['codigo']) && strlen($_REQUEST['codigo']) >0){			
			excluir($con, $tabela, $campoid, $_REQUEST['codigo'], $permissao);
		}
	}
	
?>