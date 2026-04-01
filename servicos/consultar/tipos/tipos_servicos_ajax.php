
<?php 
header('Content-Type: application/json; charset=utf-8');
include($_SERVER['DOCUMENT_ROOT']."/classes/conexao.php"); 

if (isset($_GET['w']) && strlen($_GET['w'])>0){	
	$w = " WHERE ID_TIPO_SERVICO =" .$_GET['w'];
}else{
	$w = "";
}

//QUERY DADOS		
mysqli_select_db($con, "SERVICOS");
$sql = "SELECT TBL_TIPOS_SERVICOS.*, 
(SELECT LOCACAO.TBL_SUPERVISOES.NM_SUPERVISAO FROM LOCACAO.TBL_SUPERVISOES WHERE TBL_TIPOS_SERVICOS.ID_SUPERVISAO = LOCACAO.TBL_SUPERVISOES.ID_SUPERVISAO) NM_SUPERVISAO
FROM TBL_TIPOS_SERVICOS
" .$w. " ORDER BY DS_TIPO_SERVICO";
$query = mysqli_query($con, $sql) or die(mysql_error());
$total = mysqli_num_rows($query);

//Preenche o array com nome dos campos
$fields = array();
$x = 0;
while ($fieldinfo=mysqli_fetch_field($query)){
	$fields[$x] = $fieldinfo->name;
    //echo "\n".$fields[$x];
	$x++;   
}

//Guarda os dados com nome dos campos
$dados =  '{"data":[';
while($row = mysqli_fetch_array($query)) {   
	$dados .= '{';	
		
	for ($x=0; $x< sizeof($fields); $x++){			
		$nome = $fields[$x];
		$valor = $row[$x];
		$dados .= '"'.$nome.'":"'.$valor.'",';		
	}			
	$dados = substr($dados, 0, strlen($dados) - 1) . '';  //remove a última virgula e completa sessão "data"
	$dados .= '},';	
}
$dados = substr($dados, 0, strlen($dados) - 1) . ']';  //remove a última virgula e completa sessão "data"

//Fechamento do arquivo e impressão
$dados .='}';
echo $dados;
mysqli_close($con);
?>
