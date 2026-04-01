<?php
	
	header('Content-Type: application/json; charset=utf-8');
	include($_SERVER['DOCUMENT_ROOT']."/classes/conexao.php"); 	
	include($_SERVER['DOCUMENT_ROOT']."/classes/funcoes.php"); 
	
	noerrors();
	session_start();
	
	//SESSÃO MODIFICÁVEL - CADA TABELA CONTROLÁVEL PRECISA SER PERSONALIZADA AQUI
	mysqli_select_db($con, "DEMANDAS");	//banco a se conectar
	$tabela = "TBL_DEMANDAS";			//tabela a ser trabalhada
	$permissao = 9;						//código referente à permissão 
	$campoid = "ID_DEMANDA";			//Campo utilizado na busca pelo registro, para exclusão e edição
	
	function validadados($acao, $con, $tabela, $campoid, $permissao){
		//ação de inclusão
		if ($acao == "incluir"){
		
			if (isset($_REQUEST['DS_DEMANDA']) && strlen($_REQUEST['DS_DEMANDA'])<1){ echo "DS_DEMANDA"; return false;}
			if (isset($_REQUEST['ID_CRITICIDADE']) && strlen($_REQUEST['ID_CRITICIDADE'])<1){ echo "ID_CRITICIDADE"; return false;}
			 			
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
		return strtr($str, array("\r\n" => '<br>', "\r" => '<br>', "\n" => '<br>', "'"=> "", '"'=> ""));
	}
	
	//Incluir
	function incluir($con, $tabela){	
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
			echo 'sucesso'. mysqli_insert_id($con);
		}	
	}
		
	function excluir($con, $tabela, $campoid, $codigo, $permissao){						
		$permitido = checapermissao($permissao);
		
		if ($permitido){
			if ($codigo < 1) return "erro: código inválido";
				
			$sql = "DELETE FROM $tabela WHERE $campoid = $codigo ";			
					
			if (mysqli_query($con, $sql)){
				echo 'sucesso';
			}else echo('erro');
			
			mysqli_close($con);						
		}else {
			echo "acesso";
		}		
	}
	
	function editar($con, $tabela, $campoid, $permissao){	
		$permitido = false;
		$permitido = checapermissao($permissao);
		
		//checa se usuário é executante da demanda
		if (!$permitido){
			mysqli_select_db($con, 'DEMANDAS');
			$sql = "SELECT ID_EXECUTANTE FROM TBL_EXECUTANTES_DEMANDAS WHERE ID_EXECUTANTE= ". $_SESSION['ID_USUARIO'];
			$query = mysqli_query($con,$sql);
			$row = mysqli_fetch_array($query);
			$total = mysqli_num_rows($query);
			if ($total>0) $permitido = true;				
		}		
		
		if ($permitido){
			$continuar = false;
			//verifica se status é 1,2 ou 4 (em andamento, concluida ou pausada)
			if (isset($_REQUEST['ID_STATUS'])){
				$idstatus = $_REQUEST['ID_STATUS'];
				if ($idstatus == 1 || $idstatus == 2 || $idstatus == 4){
					//verifica se existe executante cadastrado para a demanda
					$sql = "SELECT * FROM TBL_EXECUTANTES_DEMANDAS WHERE ID_DEMANDA= ". $_REQUEST['ID_DEMANDA'];
					$query = mysqli_query($con,$sql);
					$row = mysqli_fetch_array($query);
					$total = mysqli_num_rows($query);
					 
					if ($total >0) $continuar = true; 
				}else $continuar = true;
			}else{$continuar = true;}
			 
			
			if ($continuar){
				$sql = "UPDATE $tabela SET ";		
				
				//imprime todas as variaveis recebidas
				foreach ($_REQUEST as $key => $value){
					if ($key != 'acao' && $key != $campoid){ 
						
						if ($value != "NULL"){
							$sql .= "{$key}='" . ($value) ."',";}
						else{
							$sql .= "{$key}=" . ($value) .",";
						}
					}else{
						if ($key == $campoid){
						$valorid = $value;}
					}
				}							
				
				//remove a última ","
				$sql = substr($sql, 0, strlen($sql) - 1);															
				$sql .= " WHERE $campoid = $valorid";		
					
				$result = mysqli_query($con, $sql);			
				//verifica se salvou com sucesso
				if (!$result){ echo ('erro');	}
				else{																
					echo ('sucesso');				
				}
			}else echo 'executante';
		}else echo 'acesso';		
	}
	
	
	
	if (isset($_REQUEST['acao']) && $_REQUEST['acao'] == "incluir"){
		validadados("incluir", $con, $tabela);}
		
	if (isset($_REQUEST['acao']) && $_REQUEST['acao'] == "editar"){
		validadados("editar", $con, $tabela, $campoid, $permissao);} 
	
	if (isset($_REQUEST['acao']) && $_REQUEST['acao'] == "excluir"){				
		if (isset($_REQUEST['codigo']) && strlen($_REQUEST['codigo']) >0){			
			excluir($con, $tabela, $campoid, $_REQUEST['codigo'], $permissao);
		}
	}
?>