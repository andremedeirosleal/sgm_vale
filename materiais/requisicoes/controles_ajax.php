<?php
	
	//header('Content-Type: application/json; charset=utf-8');
	header('Content-Type:text/html;charset=utf-8');	
	
	include($_SERVER['DOCUMENT_ROOT']."/classes/conexao.php"); 			
	include($_SERVER['DOCUMENT_ROOT']."/classes/funcoes.php"); 
	include($_SERVER['DOCUMENT_ROOT']."/sgm/materiais/requisicoes/mail.php");
	
	noerrors();
	session_start();
	
	//SESSÃO MODIFICÁVEL - CADA TABELA CONTROLÁVEL PRECISA SER PERSONALIZADA AQUI
	mysqli_select_db($con, "MATERIAIS");	//banco a se conectar
	$tabela = "TBL_REQUISICOES";			//tabela a ser trabalhada
	$permissao = 8;							//código referente à permissão 
	$campoid = "ID_REQUISICAO";				//Campo utilizado na busca pelo registro, para exclusão e edição
	$campofile = "";						//nome do campo tipo file. color "" em caso de não existir
	
	function validadados($acao, $con, $tabela, $campoid, $campofile){
		if (!isset($_REQUEST['ID_TIPO_REQUISICAO']) || strlen($_REQUEST['ID_TIPO_REQUISICAO'])<1){echo "campo#TIPO REQUISICAO"; 	return false; }			
		if (!isset($_REQUEST['ID_REQUISITANTE']) || strlen($_REQUEST['ID_REQUISITANTE'])<1){ echo "campo#REQUISITANTE"; return false;}
		if (!isset($_REQUEST['ID_SOLICITANTE']) || strlen($_REQUEST['ID_SOLICITANTE'])<1){ echo "campo#SOLICITANTE"; return false;}
		if (isset($_REQUEST['ID_ELEMENTO_PEP']) && strlen($_REQUEST['ID_ELEMENTO_PEP'])<1){ echo "campo#ELEMENTO_PEP"; return false;}
		if (isset($_REQUEST['ID_PLANTA']) && strlen($_REQUEST['ID_PLANTA'])<1){ echo "campo#PLANTA"; return false;}
		if (!isset($_REQUEST['CD_VALE_ZIP']) && strlen($_REQUEST['CD_VALE_ZIP'])<1){ echo "campo#CÓDIGO VALE/ZIP"; return false;}
		if ($_REQUEST['ID_TIPO_REQUISICAO'] == 7) if (!isset($_REQUEST['DS_REQUISICAO']) || strlen($_REQUEST['DS_REQUISICAO'])<1){ echo "campo#DS_REQUISICAO"; return false;}
		if (!isset($_REQUEST['NR_QUANTIDADE']) || strlen($_REQUEST['NR_QUANTIDADE'] )<1){ echo "campo#QUANTIDADE"; return false;}
		if (!isset($_REQUEST['NR_VALOR_UNITARIO']) || strlen($_REQUEST['NR_VALOR_UNITARIO'])<1){ echo "campo#VALOR UNITARIO"; return false;}
		if (isset($_REQUEST['DT_SOLICITACAO_RC']) && $_REQUEST['DT_SOLICITACAO_RC'] != date("Y-m-d")) { echo "campo#DATA"; return false;}
		if (isset($_REQUEST['ID_APLICACAO_MATERIAL']) && strlen($_REQUEST['ID_APLICACAO_MATERIAL'])<1){ echo "campo#APLICACAO DO MATERIAL"; return false;}
		if (isset($_REQUEST['ID_SUPERVISAO']) && strlen($_REQUEST['ID_SUPERVISAO'])<1){ echo "campo#SUPERVISAO"; return false;}
		if (isset($_REQUEST['ANO_EXERCICIO']) && strlen($_REQUEST['ANO_EXERCICIO'])<1){ echo "campo#ANO_EXERCICIO"; return false;}
		
		//se inclusao
		if ($acao == "incluir"){
			//inclui registro 
			$resultado = incluir($con, $tabela, $campoid, $campofile);
		}	
		
		//se editar
		if ($acao == "editar"){
			//edita registro
			$resultado = editar($con, $tabela, $campoid, $campofile);	
		}
	}	
	//FIM DA SESSÃO MODIFICÁVEL -----------------------------------------------------------------------
	
		
		
		
	//FUNÇÕES ESTRUTURADAS PARA USO GENERALIZADO - NÃO MODIFICAR	
    function settext($str){
        $str = str_replace("\r\n", " ", $str);
        $str = str_replace("\r", " ", $str);
        $str = str_replace("\n", " ", $str);
        $str = str_replace("'", "", $str);
        $str = str_replace('"', "", $str);
        $str = str_replace("•", "", $str);
        $str = trim(preg_replace("/(\s*[\r\n]+\s*|\s+)/", ' ', $str));
        return $str;
    }
	
	function incluir($con, $tabela, $campoid, $campofile){	
		$sql = "INSERT INTO $tabela(";		
		
		//imprime todas as variaveis recebidas
		foreach ($_REQUEST as $key => $value){
			if ($key != 'acao' && $key != $campoid && $key != "ID_MATERIAL_POSICAO")
			$sql .= "{$key},";
		}							
		
		//inclui campo nome do campo file
		if (strlen($campofile)>0){$sql .= $campofile ." ";}
		
		//remove a última ","
		$sql = substr($sql, 0, strlen($sql) - 1);													
		$sql .= ")VALUES (";		
		
		//imprime todos os valores das variaveis recebidas
		foreach ($_REQUEST as $key => $value){
			if ($key != 'acao' && $key != $campoid && $key != "ID_MATERIAL_POSICAO")
			$sql .= "'". settext($value). "',";
		}		
		
		//inclui valor do campo file
		if (strlen($campofile)>0){
			//CARREGA A FOTO EM FORMATO PARA SALVAR
			$imagem = $_FILES[$campofile]['tmp_name'];	
			$tamanho = $_FILES[$campofile]['size']; 
			$loadfoto = "";
						
			if ( $tamanho >0 ){ 
				if ($tamanho < 250000 || $tamanho == "0"){
					$fp = fopen($imagem, "rb");
					$loadfoto = fread($fp, $tamanho);
					$loadfoto = addslashes($loadfoto);
					$sql .= "'".$loadfoto."',";
					fclose($fp);				
				}else{
					echo '<script type="text/javascript">msgalert("' . "O Tamanho máximo de imagem permitido é 250 KByte." . '")</script>';			
					echo '<script type="text/javascript">window.location="usuarios_cadastrar.php";</script>';						
					return;
				}								
			}else $sql .= "'',";
		}		
		
		//remove a última ","	
		$sql = substr($sql, 0, strlen($sql) - 1);													
		$sql .= ")";
		$result = mysqli_query($con, $sql);			
		//verifica se salvou com sucesso
		if (!$result){echo 'erro';}
		else{//SUCESSO 		
						
			//ARMAZENA O ID DA INSERÇÃO NA TBL_REQUISICOES
			$cod_include_req = mysqli_insert_id($con);	
			
			//Verifico se é uma requisição INVESTIMENTO (código 7), senão é custeio			
			if ($_REQUEST['ID_TIPO_REQUISICAO'] == 7){
				//manda e-mail se ainda não foi enviado nenhum.
				if (!isset($_SESSION['email_enviado'])){
					mandaemail(1, $_REQUEST['ID_REQUISITANTE'], $_REQUEST['ID_SOLICITANTE'], $cod_include_req, "" );	
					
					//sinaliza que um e-mail ja foi enviado - para evitar vários emails por vários itens da mesma requisicao
					$_SESSION['email_enviado'] = true;
				}
			
			}else{ //CUSTEIO
				//verifico se é TTM ou requisição normal. TTM são as requisições em que o usuário preencheu o campo DS_REQUISICAO no lugar de escolher material na lista
				if (isset($_REQUEST['DS_REQUISICAO'])){	//É TTM
					
					//consulta o responsável TTM do TIPO de requisição 					
					$sql = "SELECT ID_RESPONSAVEL FROM TBL_TIPOS_TTM WHERE ID_TIPO_REQUISICAO = " .$_REQUEST['ID_TIPO_REQUISICAO'];
					$result = mysqli_query($con, $sql);
					$row = mysqli_fetch_assoc($result);
					$texto = "Uma requisição de material demanda atenção da equipe de TTM.<br>
							  Favor verificar através do link: <a href='http://tovm/sgm/materiais/requisicoes/editar.php?mail=sim&codedit=".$cod_include_req."'>
							  http://tovm/sgm/materiais/requisicoes/</a><br><br><b>Material requisitado:</b><br>".$_REQUEST['DS_REQUISICAO'].'<br>
							  <br><b>Quantidade:</b> '.$_REQUEST['NR_QUANTIDADE'].'<br><b>Preço unitário:</b> R$'.$_REQUEST['NR_VALOR_UNITARIO'].'<br>';
					
					//manda email independente de já ter enviado antes
					mandaemail(5, $row['ID_RESPONSAVEL'], $_REQUEST['ID_SOLICITANTE'], $cod_include_req , $texto );											
				}else{ //É requisição normal
					//manda e-mail se ainda não foi enviado nenhum.
					if (!isset($_SESSION['email_enviado'])){
						mandaemail(1, $_REQUEST['ID_REQUISITANTE'], $_REQUEST['ID_SOLICITANTE'], $cod_include_req, "" );	
						
						//sinaliza que um e-mail ja foi enviado - para evitar vários emails por vários itens da mesma requisicao
						$_SESSION['email_enviado'] = true;
					}
				}
			}
			
			//inclui item à solicitacao;
			inclui_solicitacao($con, $cod_include_req);		
		}
	}
	
	
	//função que inclui itens à solicitacao
	function inclui_solicitacao($con, $cod_item){		
				
		//checa se já há uma solicitacao na sessão senão cria
		if (isset($_SESSION['solicitacao']) && strlen($_SESSION['solicitacao']) >0){
			//ja tem solicitacao
		}else{
			//cria sessão do solicitacao
			mysqli_query($con, "INSERT INTO TBL_SOLICITACOES (DT_SOLICITACAO, ID_SOLICITANTE) VALUES(curdate(), ".$_SESSION['ID_USUARIO'].")");
			$_SESSION['solicitacao'] = mysqli_insert_id($con);							
		}	
		
		//inclui item à solicitacao
		$sql = "INSERT INTO TBL_REQUISICOES_SOLICITACOES (ID_REQUISICAO, ID_SOLICITACAO) 
		VALUES('".$cod_item."','".$_SESSION['solicitacao']."');";
		$result = mysqli_query($con, $sql);
		
		//verifica se salvou com sucesso
		if (!$result){
			echo 'erro' .$sql;}
		else{
			echo ('sucesso'.$_SESSION['solicitacao']);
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
	
	function editar($con, $tabela, $campoid, $campofile){	
		$sql = "UPDATE $tabela SET ";		
		
		//imprime todas as variaveis recebidas
		foreach ($_REQUEST as $key => $value){
			if ($key != 'acao' && $key != $campoid && $key != 'editado' && $key != "ID_MATERIAL_POSICAO"){ 
				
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
		
		if (strlen($campofile)>0){
			//CARREGA A FOTO EM FORMATO PARA SALVAR
			$imagem = $_FILES[$campofile]['tmp_name'];	
			$tamanho = $_FILES[$campofile]['size']; 
			$loadfoto = "";
						
			if ( $tamanho >0 ){ 
				if ($tamanho < 250000 || $tamanho == "0"){
					$fp = fopen($imagem, "rb");
					$loadfoto = fread($fp, $tamanho);
					$loadfoto = addslashes($loadfoto);
					$sql .= $campofile ."='". $loadfoto."',";
					fclose($fp);				
				}else{
					echo '<script type="text/javascript">msgalert("' . "O Tamanho máximo de imagem permitido é 250 KByte." . '")</script>';			
					echo '<script type="text/javascript">window.location="usuarios_editar?codedit="'.$valorid.';</script>';	
					return;
				}								
			}
		}
		
		//remove a última ","
		$sql = substr($sql, 0, strlen($sql) - 1);															
		$sql .= " WHERE $campoid = $valorid";		
			
		$result = mysqli_query($con, $sql);			
		//verifica se salvou com sucesso
		if (!$result){ return ('erro');	}
		else{
			//manda email				
			//checa se a alteração foi feita pelo requisitante ou pelo solicitante
			$resultado = checapermissao(8);						
			//Editor não é administrador, logo é solicitante - informa ao requisitante que a alteração solicitada foi efetuada					
			if (!$resultado && !isset($_SESSION['email_enviado'])){
				$resultado = mandaemail(3, $_REQUEST['ID_REQUISITANTE'], $_REQUEST['ID_SOLICITANTE'], $_REQUEST['ID_REQUISICAO'], $_REQUEST['editado']);
				$_SESSION['email_enviado'] = true;
			}
			
			//Editor é administrador - informa ao solicitante 
			if ($resultado ){	
				//Checa se status é "Aguardando solicitante"
				if (isset($_REQUEST['ID_STATUS']) && $_REQUEST['ID_STATUS']==11){
					$resultado = mandaemail(2, $_REQUEST['ID_REQUISITANTE'], $_REQUEST['ID_SOLICITANTE'], $_REQUEST['ID_REQUISICAO'],$_REQUEST['editado']);						
				}else{
					$resultado = mandaemail(4, $_REQUEST['ID_REQUISITANTE'], $_REQUEST['ID_SOLICITANTE'], $_REQUEST['ID_REQUISICAO'],$_REQUEST['editado']);
				}														
			}					
			
			//atualiza status									
			echo ('sucesso');
			atualiza_status($con);
		}			
	}
	
	function atualiza_status($con){
		$sql = "		
		-- NOVA SOLICITACAO
		UPDATE TBL_REQUISICOES SET ID_STATUS = 1
		WHERE 
		ID_STATUS <> 8 AND
		(DT_CRIACAO_RC IS NULL OR DT_CRIACAO_RC = '') AND
		(ID_STATUS IS NULL OR ID_STATUS = '');

		-- RC NO PRAZO
		update TBL_REQUISICOES 
		set ID_STATUS = 3
		where 
		ID_STATUS <> 8 AND		
		(CD_PEDIDO IS NULL OR CD_PEDIDO = '') AND
		DT_CRIACAO_RC >= (curdate() -15) ;

		-- RC ATRASADA
		update TBL_REQUISICOES 
		set ID_STATUS = 4
		where 		
		ID_STATUS <> 8 AND
		(CD_PEDIDO IS NULL OR CD_PEDIDO = '') AND
		DT_CRIACAO_RC < (curdate() -15) ;

		-- PEDIDO NO PRAZO
		update TBL_REQUISICOES 
		set ID_STATUS = 5
		where 		
		ID_STATUS <> 8 AND
		DT_PROMESSA IS NOT NULL AND DT_PROMESSA <> '' AND
		(DT_ENTREGA_AXO IS NULL OR DT_ENTREGA_AXO = '') AND
		DT_PROMESSA >= (curdate()) ;

		-- PEDIDO ATRASADO
		update TBL_REQUISICOES 
		set ID_STATUS = 6
		where 	
		ID_STATUS <> 8 AND	
		DT_PROMESSA IS NOT NULL AND DT_PROMESSA <> '' AND
		(DT_ENTREGA_AXO IS NULL OR DT_ENTREGA_AXO = '') AND
		DT_PROMESSA < (curdate()) ;

		-- ENTREGA NO AXO
		update TBL_REQUISICOES 
		set ID_STATUS = 7
		where 		
		ID_STATUS <> 8 AND
		DT_ENTREGA_AXO IS NOT NULL AND DT_ENTREGA_AXO <> '';
		
		-- ENTREGUE NA SEDE
		update TBL_REQUISICOES 
		set ID_STATUS = 10
		where 		
		ID_STATUS <> 8 AND
		DT_ENTREGA_SEDE IS NOT NULL AND 
		DT_ENTREGA_SEDE <> '';	
		";
		
	
		$result = mysqli_multi_query($con, $sql);
		if (!$result){ 
			echo ('erro');	
		}
		else{			
			echo ('sucesso');
		}
	}
	
	
	if (isset($_REQUEST['acao']) && $_REQUEST['acao'] == "incluir"){
		validadados("incluir", $con, $tabela, $campoid, $campofile);}
		
	if (isset($_REQUEST['acao']) && $_REQUEST['acao'] == "editar"){				
		validadados("editar", $con, $tabela, $campoid, $campofile);}
	
	if (isset($_REQUEST['acao']) && $_REQUEST['acao'] == "excluir"){				
		if (isset($_REQUEST['codigo']) && strlen($_REQUEST['codigo']) >0){			
			excluir($con, $tabela, $campoid, $_REQUEST['codigo'], $permissao);
		}
	}

?>