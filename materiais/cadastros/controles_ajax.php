<?php
	
	header('Content-Type: application/json; charset=utf-8');
	include($_SERVER['DOCUMENT_ROOT']."/classes/conexao.php"); 	
	include($_SERVER['DOCUMENT_ROOT']."/classes/funcoes.php"); 
	
	noerrors();
	session_start();
	
	//SESSÃO MODIFICÁVEL - CADA TABELA CONTROLÁVEL PRECISA SER PERSONALIZADA AQUI
	mysqli_select_db($con, "MATERIAIS");		//banco a se conectar
	$tabela = "TBL_MATERIAS";			//tabela a ser trabalhada
	$permissao = 10;						//código referente à permissão 
	$campoid = "ID_MATERIAL";			//Campo utilizado na busca pelo registro, para exclusão e edição
	
	function validadados($acao, $con, $tabela, $campoid, $permissao){
		//acação de incolusão
		if ($acao == "incluir"){
		
			if (isset($_REQUEST['ID_POSICAO']) && strlen($_REQUEST['ID_POSICAO'])<1){ echo "ID_POSICAO"; return false;}
			if (isset($_REQUEST['ID_MATERIAL']) && strlen($_REQUEST['ID_MATERIAL'])<1){ echo "ID_MATERIAL"; return false;}
			if (isset($_REQUEST['TP_MOV']) && strlen($_REQUEST['TP_MOV'])<1){ echo "TP_MOV"; return false;}
			if (isset($_REQUEST['NR_QTD']) && strlen($_REQUEST['NR_QTD'])<1){ echo "NR_QTD"; return false;}
			if (isset($_REQUEST['ID_USUARIO']) && strlen($_REQUEST['ID_USUARIO'])<1){ echo "ID_USUARIO"; return false;}
			if (isset($_REQUEST['DT_INFO']) && strlen($_REQUEST['DT_INFO'])<1){ echo "DT_INFO"; return false;}
			if (isset($_REQUEST['MOVIMENTACAO']) && strlen($_REQUEST['MOVIMENTACAO'])<1){ echo "MOVIMENTACAO"; return false;}
			if (isset($_REQUEST['ID_POSICAO_2']) && strlen($_REQUEST['ID_POSICAO_2'])<1){ echo "ID_POSICAO_2"; return false;}
			 			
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
			echo 'sucesso';
		}	
	}
		
	function excluir($con, $tabela, $campoid, $codigo, $permissao){						
		$permitido = checapermissao($permissao);
		
		if ($permitido){
			if ($codigo < 1) return "erro: código inválido";
				
			$sql = "DELETE FROM $tabela WHERE $campoid = $codigo ";			
					
			if (mysqli_query($con, $sql)){
				echo "sucesso   $sql";
			}else die('erro\n'.mysqli_error()."\n");
			
			mysqli_close($con);						
		}else {
			echo "acesso";
		}		
	}
	
	function editar($con, $tabela, $campoid, $permissao){	
		
		$permitido = checapermissao($permissao);
		
		if ($permitido){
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
				//manda email				
				//checa se a alteração foi feita pelo requisitante ou pelo solicitante
				$resultado = checapermissao(8);						
				//Editor não é administrador, logo é solicitante - informa ao requisitante que a alteração solicitada foi efetuada					
				if (!$resultado && !isset($_SESSION['email_enviado'])){
					$resultado = mandaemail(3, $_REQUEST['ID_REQUISITANTE'], $_REQUEST['ID_SOLICITANTE'], $_REQUEST['ID_REQUISICAO']);
					$_SESSION['email_enviado'] = true;
				}
				
				//Editor é administrador - informa ao solicitante 
				if ($resultado ){	
					//Checa se status é "Aguardando solicitante"
					if (isset($_REQUEST['ID_STATUS_VERIFICAR_RC']) && $_REQUEST['ID_STATUS_VERIFICAR_RC']==11){
						$resultado = mandaemail(2, $_REQUEST['ID_REQUISITANTE'], $_REQUEST['ID_SOLICITANTE'], $_REQUEST['ID_REQUISICAO']);						
					}else{
						$resultado = mandaemail(4, $_REQUEST['ID_REQUISITANTE'], $_REQUEST['ID_SOLICITANTE'], $_REQUEST['ID_REQUISICAO']);
					}														
				}					
				
				//atualiza status									
				echo ('sucesso');				
			}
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