
<?php 
header('Content-Type: application/json; charset=utf-8');
include($_SERVER['DOCUMENT_ROOT']."/classes/conexao.php"); 
mysqli_select_db($con, "TO");

//$total = mysqli_num_rows($query);

//TOTAL DE DEMANDA EM ANDAMENTO
if (isset($_REQUEST['a']) && strlen($_REQUEST['a'])==1){	
	$sql = "select count(ID_DEMANDA)total from TBL_DEMANDAS where ID_STATUS = 1";
	$query = mysqli_query($con, $sql) or die(mysql_error());	
	$row = mysqli_fetch_array($query);
	echo $row['total'];
}

//TOTAL DE DEMANDA AGUARDANDO
if (isset($_REQUEST['b']) && strlen($_REQUEST['b'])==1){	
	$sql = "select count(ID_DEMANDA)total from TBL_DEMANDAS where ID_STATUS = 4";
	$query = mysqli_query($con, $sql) or die(mysql_error());
	$row = mysqli_fetch_array($query);
	echo $row['total'];
}

//TOTAL DE DEMANDA CONCLUIDAS
if (isset($_REQUEST['c']) && strlen($_REQUEST['c'])==1){		
	$sql = "select count(ID_DEMANDA)total from TBL_DEMANDAS where ID_STATUS = 2";
	$query = mysqli_query($con, $sql) or die(mysql_error());
	$row = mysqli_fetch_array($query);
	echo $row['total'];
}

//TOTAL DE DEMANDA RECUSADAS
if (isset($_REQUEST['d']) && strlen($_REQUEST['d'])==1){	
	$sql = "select count(ID_DEMANDA)total from TBL_DEMANDAS where ID_STATUS = 3";
	$query = mysqli_query($con, $sql) or die(mysql_error());
	$row = mysqli_fetch_array($query);
	echo $row['total'];
}	

//TOTAL DE DEMANDAS POR MES
if (isset($_REQUEST['e']) && strlen($_REQUEST['e'])==1){	
	$sql = "
	SELECT MONTH (DT_SOLICITACAO) mes, COUNT(ID_DEMANDA)  total
	FROM TBL_DEMANDAS  	 
	GROUP BY MONTH(DT_SOLICITACAO)
	ORDER BY mes asc";	
	$query = mysqli_query($con, $sql) or die(mysql_error());	
	$total = mysqli_num_rows($query);
	
	if($total>0){
		$meses = array('-',0,0,0,0,0,0,0,0,0,0,0,0);		
		while($row = mysqli_fetch_array($query)) {   			
			$meses[$row['mes']] = $row['total'];
		}
		
		$dados = '{"data":[';
		for($x=1; $x<13; $x++){
			$dados .= '"'.$meses[$x].'",';
		}
		$dados = substr($dados, 0, strlen($dados) - 1) . '';  //remove a última virgula e completa sessão "data"
		$dados .=']}';
		echo $dados;
		
	}else{
		echo '{"data":[{"1":"0","2":"0","3":"0","4":"0","5":"0","6":"0","7":"0","8":"0","9":"0","10":"0","11":"0","12":"0"}]}';
	}		
}

//TOTAL DE DEMANDAS POR EMPREGADO (ANDAMENTO, PAUSADA, NÃO INICIADA)
if (isset($_REQUEST['f']) && strlen($_REQUEST['f'])==1){	
	$sql = "SELECT 
	TBL_EXECUTANTES_DEMANDAS.ID_EXECUTANTE, 
	COUNT(TBL_EXECUTANTES_DEMANDAS.ID_DEMANDA)  total,
	TBL_DEMANDAS.ID_STATUS,
	USUARIOS.TBL_USUARIOS.NM_USUARIO
	FROM TBL_EXECUTANTES_DEMANDAS  
	left join TBL_DEMANDAS ON TBL_EXECUTANTES_DEMANDAS.ID_DEMANDA = TBL_DEMANDAS.ID_DEMANDA
	left join USUARIOS.TBL_USUARIOS on TBL_EXECUTANTES_DEMANDAS.ID_EXECUTANTE = USUARIOS.TBL_USUARIOS.ID_USUARIO
	where ID_STATUS =1 OR ID_STATUS = 4 OR ID_STATUS = 5
	GROUP BY ID_EXECUTANTE
	ORDER BY total DESC";	
	$query = mysqli_query($con, $sql) or die(mysql_error());	
	$total = mysqli_num_rows($query);
	
	if($total>0){
		$meses = array('-',0,0,0,0,0,0,0,0,0,0,0,0);		
		
		$dados = '{"data":[';
		while($row = mysqli_fetch_array($query)) {   			
			$dados .= '{';	
			$dados .= '"NOME":"'.$row['NM_USUARIO'].'"';
			$dados .= '"total":"'. $row['total'].'"';			
			$dados .= '},';	
		}				
		$dados = substr($dados, 0, strlen($dados) - 1) . '';  //remove a última virgula e completa sessão "data"
		$dados .=']}';
		echo $dados;
		
	}else{
		echo '{"data":[{"Nenhum":"0"}]}';
	}		
}

?>
