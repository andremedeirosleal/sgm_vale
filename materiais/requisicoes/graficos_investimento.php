<?php
header('Content-Type:text/html;charset=utf-8');					//Configuração de idioma

session_start();

include($_SERVER['DOCUMENT_ROOT']."/sgm/materiais/sidebar/sidebar.php");
include($_SERVER['DOCUMENT_ROOT']."/classes/conexao.php");

$_SESSION['caller'] = "/sgm/materiais/requisicoes/index.php";	

mysqli_select_db($con, "MATERIAIS");

//Verifica se houve filtro de ano
if (isset($_REQUEST['ano']) && strlen($_REQUEST['ano']) >0){
	$ano = $_REQUEST['ano'];
}else{
	$ano = date('Y');
}

?>
<!DOCTYPE html>
<html lang="en">
<style>
	.card-footer{
		padding:0px !important;
		padding-left:10px !important;
		padding-right:10px !important;		
	}

	.chart{
		padding:10px !important;		
	}
	.panel-heading{
		font-weight:bold
	}
	.panel-default{
		box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.5), 0 6px 10px 0 rgba(0, 0, 0, 0.15);
	}
	
	.table{
		margin:0px !important;
		padding-top:0px !important;
	}	
	.table tr:first-child td{border-top: none;}
	
	th{
		text-align:center;
		background-Color:#ffc107;
		color:white;
	}		
</style>
<head>
	
</head>
		
<body>	

	<div class='conteudo' id="conteudo">	
		
		
		
		<!--TABS-->
		<ul class="nav nav-tabs">
			<li id="" class="active"><a href="#">Investimento</a></li>
			<li id="" class=""><a href="graficos_custeio.php">Custeio</a></li>						
		</ul>
		<br>		
		<table class="table" border="0">
			<tr>
				<td width="70%" >
					<div align="center" class="chart">
						<div align="center" class="panel panel-default " style="">
							<div align="center" class="panel-heading" style="text-align:center">
								<i class="fa fa-area-chart"></i> Chegada materiais (Previstos para chegar x recebidos)
							</div>
							
							<div class="panel-body">			
								<!-- GRAFICO1-->
								<canvas id="grafico1" height="95"></canvas>
							</div>
						</div>
					</div>
				</td>
				<td>
					<div align="center" class="chart">
						<div align="center" class="panel panel-default " style="">
							<div align="center" class="panel-heading" style="text-align:center">
								<i class="fa fa-area-chart"></i> Evolução de pedidos
							</div>
							
							<div class="panel-body">			
								<!-- GRAFICO2-->
								<canvas id="grafico2" height="200px"></canvas>
							</div>
						</div>
					</div>
				</td>
			<tr>
		</table>
		
		<table class="table" border="0">
			<tr>
				<td width="50%" >
					<div align="center" class="chart">
						<div align="center" class="panel panel-default " style="">
							<div align="center" class="panel-heading" style="text-align:center">
								<i class="fa fa-area-chart"></i> Solicitações de materiais por mês
							</div>
							
							<div class="panel-body">	
								<!-- GRAFICO3-->
								<canvas id="grafico3" height="126px"></canvas>
							</div>
						</div>
					</div>
				</td>
				<td>
					<div align="center" class="chart">
						<div align="center" class="panel panel-default " style="">
							<div align="center" class="panel-heading" style="text-align:center">
								<i class="fa fa-area-chart"></i> Evolução RC investimento
							</div>
							
							<div class="panel-body">			
								<!-- GRAFICO DE DEMANDAS POR MES-->
								<canvas id="grafico4" height="126px" ></canvas>
							</div>
						</div>
					</div>
				</td>
			<tr>
		</table>
		
		<table class="table" border="0">
			<tr>
				<td width="30%" >
					<div align="center" class="chart">
						<div align="center" class="panel panel-default " style="">
							<div align="center" class="panel-heading" style="text-align:center">
								<i class="fa fa-area-chart"></i> Solicitações por sede
							</div>
							
							<div class="panel-body">			
								<!-- GRAFICO DE DEMANDAS POR MES-->
								<canvas id="grafico5" height="169px"></canvas>
							</div>
						</div>
					</div>
				</td>
				<td>
					<div align="center" class="chart">
						<div align="center" class="panel panel-default " style="">
							<div align="center" class="panel-heading" style="text-align:center">
								<i class="fa fa-area-chart"></i> Solicitações por solicitante 
							</div>
							
							<div class="panel-body">			
								<!-- GRAFICO DE DEMANDAS POR MES-->
								<canvas id="grafico6" height="80px"></canvas>
							</div>
						</div>
					</div>
				</td>
			<tr>
		</table>
		
		<table class="table" border="0">
			<tr>
				<td width="50%" >
					<div align="center" class="chart">
						<div align="center" class="panel panel-default " style="">
							<div align="center" class="panel-heading" style="text-align:center">
								<i class="fa fa-area-chart"></i> Recebidos x Entregues por sede
							</div>
							
							<div class="panel-body">			
								<!-- GRAFICO7-->
								<canvas id="grafico7" height="80px"></canvas>
							</div>
						</div>
					</div>
				</td>
				<td>
					<div align="center" class="chart">
						<div align="center" class="panel panel-default " style="">
							<div align="center" class="panel-heading" style="text-align:center">
								<i class="fa fa-area-chart"></i> Tempo médio de entrega materiais investimento
							</div>
							
							<div class="panel-body">			
								<!--GRAFICO8-->
								<?php
									//  TEMPO MÉDIO RC
									$sql = "select
									ID_REQUISICAO, DATEDIFF(DT_CRIACAO_RC, DT_SOLICITACAO_RC) difdias
									from TBL_REQUISICOES WHERE DT_CRIACAO_RC is not null and DT_CRIACAO_RC <> '' and DT_CRIACAO_RC >= DT_SOLICITACAO_RC
									AND ID_TIPO_REQUISICAO = 7";		
									$query = mysqli_query($con, $sql) or die(mysql_error());
									$total_registros = mysqli_num_rows($query);
									
									$somadias=0;
									while($row = mysqli_fetch_array($query)) { 
										$somadias = $somadias + $row['difdias'];
									}
									$media_rc = $somadias / $total_registros;
									
									
									//TEMPO MEDIO PEDIDO
									$sql = "select ID_REQUISICAO, DATEDIFF(DT_INICIAL_PEDIDO, DT_CRIACAO_RC) difdias
									from TBL_REQUISICOES WHERE CD_PEDIDO IS NOT NULL AND CD_PEDIDO <> '' AND
									DT_ENTREGA_AXO IS NOT NULL AND DT_ENTREGA_AXO <> '' AND 
									DT_INICIAL_PEDIDO IS NOT NULL AND DT_INICIAL_PEDIDO <> '' AND DT_ENTREGA_AXO >= DT_INICIAL_PEDIDO
									AND ID_TIPO_REQUISICAO = 7";
									$query = mysqli_query($con, $sql) or die(mysql_error());
									$total_registros = mysqli_num_rows($query);
									
									$somadias=0;
									while($row = mysqli_fetch_array($query)) { 
										$somadias = $somadias + $row['difdias'];
									}
									$media_ped = $somadias / $total_registros;
									
									
									//TEMPO MEDIO ENTREGA
									$sql = "select ID_REQUISICAO, DATEDIFF(DT_ENTREGA_AXO, DT_INICIAL_PEDIDO) difdias
									from TBL_REQUISICOES WHERE DT_ENTREGA_AXO IS NOT NULL AND DT_ENTREGA_AXO <> '' AND
									DT_INICIAL_PEDIDO IS NOT NULL AND DT_INICIAL_PEDIDO <> '' AND DT_ENTREGA_AXO >= DT_ENTREGA_AXO
									AND ID_TIPO_REQUISICAO = 7";
									$query = mysqli_query($con, $sql) or die(mysql_error());
									$total_registros = mysqli_num_rows($query);
									
									$somadias=0;
									while($row = mysqli_fetch_array($query)) { 
										$somadias = $somadias + $row['difdias'];
									}
									$media_ent = $somadias / $total_registros;
									
									
									//TEMPO MEDIO DISTRIBUIÇÃO
									$sql = "select ID_REQUISICAO, DATEDIFF(DT_ENTREGA_SEDE, DT_PROMESSA) difdias
									from TBL_REQUISICOES WHERE DT_ENTREGA_SEDE IS NOT NULL AND DT_ENTREGA_SEDE <> '' AND
									DT_PROMESSA IS NOT NULL AND DT_PROMESSA <> '' 
									AND ID_TIPO_REQUISICAO = 7";
									$query = mysqli_query($con, $sql) or die(mysql_error());
									$total_registros = mysqli_num_rows($query);
									
									$somadias=0;
									while($row = mysqli_fetch_array($query)) { 
										$somadias = $somadias + $row['difdias'];
									}
									$media_dist = $somadias / $total_registros;
									
									
									
									//TEMPO TOTAL 
									$sql = "select ID_REQUISICAO, DATEDIFF(DT_ENTREGA_AXO, DT_SOLICITACAO_RC) difdias
									from TBL_REQUISICOES WHERE DT_ENTREGA_AXO IS NOT NULL AND DT_ENTREGA_AXO <> '' AND 
									DT_ENTREGA_AXO >= DT_SOLICITACAO_RC
									AND ID_TIPO_REQUISICAO = 7";
									$query = mysqli_query($con, $sql) or die(mysql_error());
									$total_registros = mysqli_num_rows($query);
									
									$somadias=0;
									while($row = mysqli_fetch_array($query)) { 
										$somadias = $somadias + $row['difdias'];
									}
									$media_total = $somadias / $total_registros;
									
								?>
																						
								<table class="table table-bordered" border="1">
									<tr >
										<td>
											
										</td>
										<td>
											<b>RC</b>
										</td>
										<td>
											<b>Pedido</b>
										</td>
										<td>
											<b>Entrega</b>
										</td>
										<td>
											<b>Distribuição</b>
										</td>
										<td>
											<b>Total</b>
										</td>
									</tr>
									<tr>
										<td>
											<b>Tempo médio</b>
										</td>
										<td>
											<?php echo round($media_rc,3);?>
										</td>
										<td>
											<?php echo round($media_ped,3);?>
										</td>
										<td>
											<?php echo round($media_ent,3);?>
										</td>
										<td>
											<?php echo round($media_dist,3);?>
										</td>
										<td>
											<?php echo round($media_total,3);?>
										</td>
									</tr>
								</table>
							</div>
						</div>
					</div>
				</td>			
			<tr>
		</table>
		
		
		<table class="table" border="0">
			<tr>
				<td width="50%" >
					<div align="center" class="chart">
						<div align="center" class="panel panel-default " style="">
							<div align="center" class="panel-heading" style="text-align:center">
								<i class="fa fa-area-chart"></i> Quantidade pedidos recebidos no prazo - Mat. investimento
							</div>
							<!--GRÁFICO9-->
							<div class="panel-body">			
								<?php
									//TOTAL RECEBIDOS NO PRAZO - ANO CORRENTE
									$sql = "Select count(ID_REQUISICAO) total from TBL_REQUISICOES WHERE DT_PROMESSA IS NOT NULL AND DT_PROMESSA <> '' AND
									DT_ENTREGA_AXO IS NOT NULL AND DT_ENTREGA_AXO <> '' AND DT_ENTREGA_AXO <= DT_PROMESSA AND YEAR (DT_ENTREGA_AXO) = YEAR(CURDATE())
									AND ID_TIPO_REQUISICAO = 7";
									$query = mysqli_query($con, $sql) or die(mysql_error());								
									$row = mysqli_fetch_array($query); 
									$recebidos_noprazo = $row['total'];
									
									//TOTAL RECEBIDOS COM ATRASO
									$sql = "Select count(ID_REQUISICAO) total from TBL_REQUISICOES WHERE DT_PROMESSA IS NOT NULL AND DT_PROMESSA <> '' AND
									DT_ENTREGA_AXO IS NOT NULL  AND DT_ENTREGA_AXO <> '' AND DT_ENTREGA_AXO  > DT_PROMESSA
									AND ID_TIPO_REQUISICAO = 7";
									$query = mysqli_query($con, $sql) or die(mysql_error());								
									$row = mysqli_fetch_array($query);
									$recebidos_atrasados = $row['total'];									
									$total_recebidos = $recebidos_noprazo + $recebidos_atrasados;														
								?>
								<table class="table table-bordered" border="1">
									<tr>
										<td>
											
										</td>
										<td colspan="2" style="background-Color:rgba(2,117,216,0.5); color:white">
											<div align="center"><b>2017</b></div>
										</td>
										<td colspan="4" style="background-Color:rgba(2,117,216,0.5); color:white">
											<div align="center"><b>2018</b></div>
										</td>
									</tr>
									<tr style="background-Color:rgba(2,117,216,0.5); color:white">
										<td>
											<div align="center"><b>Recebidos</b></div>
										</td>
										<td>
											<div align="center"><b>Real</b></div>
										</td>
										<td>
											<div align="center"><b>%</b></div>
										</td>
										
										
										<td>
											<div align="center"><b>Real</b></div>
										</td>
										<td>
											<div align="center"><b>%</b></div>
										</td>
									</tr>
									<tr>							
										<td>
											No prazo
										</td>
										<td>
											236
										</td>
										<td>
											60,5%
										</td>
										
										
										<td>
											<?php echo $recebidos_noprazo;?>
										</td>
										<td>
											<?php echo round(($recebidos_noprazo * 100 / $total_recebidos),2) ."%";?>
										</td>
									</tr>
									<tr>
										<td>
											Atrasados
										</td>
										<td>
											138
										</td>
										<td>
											35,4%
										</td>
										
										
										<td>
											<?php echo $recebidos_atrasados;?>
										</td>
										<td>
											<?php echo round(($recebidos_atrasados * 100 / $total_recebidos),2) ."%";?>
										</td>
									</tr>
									<tr>								
										<td>
											P/2018
										</td>
										<td>
											16
										</td>
										<td>
											4,1%
										</td>
										
										
										<td>
											0
										</td>
										<td>
											0%
										</td>
									</tr>
									<tr>								
										<td>
											
										</td>
										<td>
											300
										</td>
										<td>
											100%
										</td>
										
										
										<td>
											<?php echo $total_recebidos;?>
										</td>
										<td>
											100%
										</td>
									</tr>
								</table>
								
								
							</div>
						</div>
					</div>
				</td>
				<td>
					
				</td>
			<tr>
		</table>
	
		<!-- GRAFICO10 DE DEMANDAS POR MES>
		<table class="table" border="0">
			<tr>
				<td width="100%" >
					<div align="center" class="chart">
						<div align="center" class="panel panel-default " style="">
							<div align="center" class="panel-heading" style="text-align:center">
								<i class="fa fa-area-chart"></i> Painel de investimento
							</div>
							
							<div class="panel-body" id="grafico10">							
								<!-- GRAFICO10 É GERADO PELO PHP E IMPRESSO POR INNERHTML>
							</div>
						</div>
					</div>
				</td>				
			<tr>
		</table-->
	
	</div>
	
	
	<script language="javascript">
		
		//GRAFICO1 - Chegada materiais (Previstos para chegar x recebidos)	
		<?php			
			//CAPTURA QTD DE PROMESSAS POR MES
			$sql = "SELECT MONTH (DT_PROMESSA) mes, COUNT(ID_REQUISICAO)  total
			FROM TBL_REQUISICOES WHERE ID_TIPO_REQUISICAO = 7 
			AND YEAR(DT_PROMESSA) = 2018 
			AND ID_STATUS <> 8
			GROUP BY MONTH(DT_PROMESSA) ORDER BY mes asc";	
			$query_promessa = mysqli_query($con, $sql) or die(mysql_error());	
				
			//CAPTURA QTD DE ENTREGAS POR MES
			$sql = "SELECT MONTH (DT_PROMESSA) mes, COUNT(ID_REQUISICAO)  total
			FROM TBL_REQUISICOES WHERE DT_ENTREGA_AXO IS NOT NULL AND DT_ENTREGA_AXO <> '' 
			AND YEAR(DT_PROMESSA) = 2018
			AND ID_TIPO_REQUISICAO = 7 
			AND ID_STATUS <> 8
			GROUP BY MONTH(DT_PROMESSA) ORDER BY mes asc";	
			$query_entrega = mysqli_query($con, $sql) or die(mysql_error());		

			$mes_promessa = array('-',0,0,0,0,0,0,0,0,0,0,0,0);					//array preenchido já com zeros (a posição zero não representa mes algum)
			while($row_promessa = mysqli_fetch_array($query_promessa)) {   		//varre a consulta sql e preenche a posição de mes.	
				$mes_promessa[$row_promessa['mes']] = $row_promessa['total'];	//preenche o array com dados a serem exibidos
			}
			$mes_entrega = array('-',0,0,0,0,0,0,0,0,0,0,0,0);					//array preenchido já com zeros (a posição zero não representa mes algum)
			while($row_entrega = mysqli_fetch_array($query_entrega)) {   		//varre a consulta sql e preenche a posição de mes.		
				$mes_entrega[$row_entrega['mes']] = $row_entrega['total'];      //preenche o array com dados a serem exibidos
			}
			//VARRE OS ARRAYS E PREENCHE OS DADOS
			$dados_grafico1_prom = "";
			$dados_grafico1_entr = "";
			for ($x=1; $x<13; $x++){
				$dados_grafico1_prom .= $mes_promessa[$x] .',';
				$dados_grafico1_entr .= $mes_entrega[$x] .',';	
			}
			$dados_grafico1_prom = substr($dados_grafico1_prom, 0, strlen($dados_grafico1_prom) - 1) . '';  //remove a última virgula 
			$dados_grafico1_entr = substr($dados_grafico1_entr, 0, strlen($dados_grafico1_entr) - 1) . '';  //remove a última virgula 	
		?>			
		var myLineChart = new Chart(document.getElementById("grafico1"), {
		  type: 'bar',
		  data: {
			labels: ["Janeiro", "Fevereiro", "Março", "Abril", "Maio", "Junho", "Julho", "Agosto", "Setembro", "Outubro", "Novembro", "Dezembro"],
			datasets: [
			{
			  label: "Recebidos",
			  lineTension: 0.3,
			  backgroundColor: "rgba(0,179,0,0.4)",
			  borderColor: "rgba(0,179,0,0.4)",
			  data: [<?php echo $dados_grafico1_entr; ?>],
			},
			{
			  label: "Previsto",
			  lineTension: 0.3,
			  backgroundColor: "rgba(0,179,0,0.8)",
			  borderColor: "rgba(0,179,0,0.8)",
			  data: [<?php echo $dados_grafico1_prom; ?>],
			}
			
			],
		  },
		  options: {
			scales: {
			  xAxes: [{
				time: {
				  unit: 'date'
				},
				gridLines: {
				  display: false
				},
				ticks: {
				  maxTicksLimit: 7
				}
			  }],
			  yAxes: [{
				ticks: {
				  min: 0,					  
				  maxTicksLimit: 5
				},
				gridLines: {
				  color: "rgba(0, 0, 0, .125)",
				}
			  }],
			},
			legend: {
			  display: true
			}
		  }
		});			
		//FIM GRÁFICO 1 ------------------------------------------------------	
		
		
		
		
		//GRÁFICO2 - EVOLUÇÃO PEDIDOS-----------------------------------------
		<?php			
			$sql = "select  
			(select count(ID_REQUISICAO) from TBL_REQUISICOES where ID_STATUS = 7 AND ID_TIPO_REQUISICAO = 7)total_axo,
			(select count(ID_REQUISICAO) from TBL_REQUISICOES where (CD_PEDIDO is not null and CD_PEDIDO <> '') AND ID_STATUS <> 1 AND ID_STATUS <> 8 AND ID_TIPO_REQUISICAO = 7)total_ped ,
			(select count(ID_REQUISICAO) from TBL_REQUISICOES where ID_STATUS <> 1 and ID_STATUS <> 8 AND ID_TIPO_REQUISICAO = 7)total_rc
			from TBL_REQUISICOES LIMIT 1 ";
			$query = mysqli_query($con, $sql) or die(mysql_error());	
			$total = mysqli_num_rows($query);
			if($total>0){		
				while($row = mysqli_fetch_array($query)) {   			
					//$lb_grafico2 .= '"RC","PEDIDO","ENTREGUE NO AXO","ENTREGUE NA SEDE"';
					//$dados_grafico2 .= $row['total_req'].','.$row['total_ped'].','.$row['total_rec'].','.$row['total_ent'];	
					$dados_g2_rc = $row['total_rc'];
					$dados_g2_ped = $row['total_ped'];
					$dados_g2_axo = $row['total_axo'];					
				}						
			}else{
				//$lb_grafico2 = '"RC","PEDIDO","ENTREGUE NO AXO","ENTREGUE NA SEDE"';
				$dados_grafico2 = '0,0,0';
			}
		?>		
		
		var myLineChart = new Chart(document.getElementById("grafico2"), {
		  type: 'horizontalBar',
		  data: {
			
			datasets: [{
			  label: "Tem RC",
			  backgroundColor: "#007bff",
			  borderColor: "#007bff",
			  data: [<?php echo $dados_g2_rc;?>],
			},
			{
			  label: "Tem pedido",
			  backgroundColor: "rgba(2,117,216,0.5)",
			  borderColor: "rgba(2,117,216,0.5)",
			  data: [<?php echo $dados_g2_ped;?>],
			},
			{
			  label: "Entregues no Axo",
			  backgroundColor: "rgba(0,179,0,0.8)",
			  borderColor: "rgba(0,179,0,0.8)",
			  data: [<?php echo $dados_g2_axo;?>],
			}			
			],
		  },
		  options: {
			scales: {
			  xAxes: [{
				time: {
				  unit: 'month'
				},
				gridLines: {
				  display: false
				},
				ticks: {
				  min: 0,	
				  maxTicksLimit: 6
				}
			  }],
			  yAxes: [{
				ticks: {
				  min: 0,				  
				  maxTicksLimit: 5
				},
				gridLines: {
				  display: true
				}
			  }],
			},
			legend: {
			  display: true
			  
			}
		  }
		});
		//FIM GRÁFICO 2 ------------------------------------------------------	
		
		
		
		
		//GRÁFICO 3 - Solicitações por mês -----------------------------------
		<?php
			$sql = "SELECT MONTH (DT_SOLICITACAO_RC) mes, COUNT(ID_REQUISICAO)  total
			FROM TBL_REQUISICOES WHERE ID_TIPO_REQUISICAO = 7 
			AND DT_SOLICITACAO_RC BETWEEN '2017-10-01' AND '2018-09-30'
			GROUP BY MONTH(DT_SOLICITACAO_RC)
			ORDER BY YEAR(DT_SOLICITACAO_RC), MONTH(DT_SOLICITACAO_RC)";	
			$query = mysqli_query($con, $sql) or die(mysql_error());	
			$total = mysqli_num_rows($query);
			
			if($total>0){
				$meses = array('-',0,0,0,0,0,0,0,0,0,0,0,0);		
				while($row = mysqli_fetch_array($query)) {   			
					$meses[$row['mes']] = $row['total'];
				}
				
				$dados_grafico3 = '';
				// for($x=1; $x<13; $x++){
					$dados_grafico3 .= $meses['10'].',';
					$dados_grafico3 .= $meses['11'].',';
					$dados_grafico3 .= $meses['12'].',';
					$dados_grafico3 .= $meses['1'].',';
					$dados_grafico3 .= $meses['2'].',';
					$dados_grafico3 .= $meses['3'].',';
					$dados_grafico3 .= $meses['4'].',';
					$dados_grafico3 .= $meses['5'].',';
					$dados_grafico3 .= $meses['6'].',';
					$dados_grafico3 .= $meses['7'].',';
					$dados_grafico3 .= $meses['8'].',';
					$dados_grafico3 .= $meses['9'].',';
				// }
				$dados_grafico3 = substr($dados_grafico3, 0, strlen($dados_grafico3) - 1) . '';  //remove a última virgula e completa sessão "data"
			}else{
				$dados_grafico3 = '0,0,0,0,0,0,0,0,0,0,0,0';
			}

			$sql2 = "SELECT MONTH (DT_SOLICITACAO_RC) mes, COUNT(ID_REQUISICAO)  total
			FROM TBL_REQUISICOES WHERE ID_TIPO_REQUISICAO = 7 
			AND DT_SOLICITACAO_RC BETWEEN '2018-10-01' AND '2019-09-30'
			GROUP BY MONTH(DT_SOLICITACAO_RC)
			ORDER BY YEAR(DT_SOLICITACAO_RC), MONTH(DT_SOLICITACAO_RC)";	
			$query = mysqli_query($con, $sql2) or die(mysql_error());	
			$total = mysqli_num_rows($query);
			
			if($total>0){
				$meses = array('-',0,0,0,0,0,0,0,0,0,0,0,0);		
				while($row = mysqli_fetch_array($query)) {   			
					$meses[$row['mes']] = $row['total'];
				}
				
				$dados_grafico32 = '';
				// for($x=1; $x<13; $x++){
					$dados_grafico32 .= $meses['10'].',';
					$dados_grafico32 .= $meses['11'].',';
					$dados_grafico32 .= $meses['12'].',';
					$dados_grafico32 .= $meses['1'].',';
					$dados_grafico32 .= $meses['2'].',';
					$dados_grafico32 .= $meses['3'].',';
					$dados_grafico32 .= $meses['4'].',';
					$dados_grafico32 .= $meses['5'].',';
					$dados_grafico32 .= $meses['6'].',';
					$dados_grafico32 .= $meses['7'].',';
					$dados_grafico32 .= $meses['8'].',';
					$dados_grafico32 .= $meses['9'].',';
				// }
				$dados_grafico32 = substr($dados_grafico32, 0, strlen($dados_grafico32) - 1) . '';  //remove a última virgula e completa sessão "data"
				// echo $dados_grafico32;
			}else{
				$dados_grafico32 = '0,0,0,0,0,0,0,0,0,0,0,0';
			}	
		?>
		var myLineChart = new Chart(document.getElementById("grafico3"), {
		  type: 'line',
		  data: {
			labels: ["Outubro", "Novembro", "Dezembro", "Janeiro", "Fevereiro", "Março", "Abril", "Maio", "Junho", "Julho", "Agosto", "Setembro"],
			datasets: [{
			  label: "Demandas 2018",
			  lineTension: 0.3,
			  backgroundColor: "rgba(2,117,216,0.2)",
			  borderColor: "rgba(2,117,216,1)",
			  pointRadius: 5,
			  fill: false,
			  pointBackgroundColor: "rgba(2,117,216,1)",
			  pointBorderColor: "rgba(255,255,255,0.8)",
			  pointHoverRadius: 5,
			  pointHoverBackgroundColor: "rgba(2,117,216,1)",
			  pointHitRadius: 20,
			  pointBorderWidth: 2,
			  data: [<?php echo $dados_grafico3; ?>, ], 
			},
			{
			  label: "Demandas 2019",
			  lineTension: 0.3,
			  backgroundColor: "#E37222",
			  borderColor: "#E37222",
			  pointRadius: 5,
			  pointBackgroundColor: "#E37222",
			  pointBorderColor: "#E37222",
			  pointHoverRadius: 5,
  			  fill: false,
			  pointHoverBackgroundColor: "#E37222",
			  pointHitRadius: 20,
			  pointBorderWidth: 2,
		 	  data: [<?php echo $dados_grafico32; ?>, ],
			}]},
		  options: {
			scales: {
			  xAxes: [{
				time: {
				  unit: 'date'
				},
				gridLines: {
				  display: false
				},
				ticks: {
				  maxTicksLimit: 7,
				  autoSkip:false
				}
			  }],
			  yAxes: [{
				ticks: {
				  min: 0,					  
				  maxTicksLimit: 5
				},
				gridLines: {
				  color: "rgba(0, 0, 0, .125)",
				}
			  }],
			},
			legend: {
			  display: false
			}
		  }
		});			
		//FIM GRÁFICO3 ------------------------------------------------------	
		
		
		
		
		
		//GRÁFICO4 -  EVOLUÇÃO RC INVESTIMENTO	------------------------------
		<?php			
			$sql = "select ID_STATUS, count(ID_REQUISICAO)total, 
			(SELECT TBL_STATUS.DS_STATUS FROM TBL_STATUS WHERE TBL_REQUISICOES.ID_STATUS = TBL_STATUS.ID_STATUS)DS_STATUS
			from TBL_REQUISICOES WHERE ID_STATUS <> 8 AND ID_TIPO_REQUISICAO = 7 GROUP BY ID_STATUS ORDER BY DS_STATUS";
			$lb_grafico4 = "";
			$dados_grafico4 = "";
			$bkgrd_grafico4 = "";

			$query = mysqli_query($con, $sql) or die(mysql_error());	
			$total = mysqli_num_rows($query);
			if($total>0){		
				while($row = mysqli_fetch_array($query)) {   					
					$lb_grafico4 .= '"'. $row['DS_STATUS'].'",';
					$dados_grafico4 .= $row['total'].',';						
					
					if ($row['ID_STATUS'] == 1){ $bkgrd_grafico4 .= '"gray",';	}				 //SOLICITAÇÃO NOVA
					if ($row['ID_STATUS'] == 2){ $bkgrd_grafico4 .= '"#FFFF99",';	}			 //AGUARDANDO SOLICITANTE
					if ($row['ID_STATUS'] == 3){ $bkgrd_grafico4 .= '"#cc00ff",' ;	}			 //RC NO PRAZO #007bff
					if ($row['ID_STATUS'] == 4){ $bkgrd_grafico4 .= '"rgba(220, 53,69, 1)",' ;	}//RC ATRASADA #dc3545
					if ($row['ID_STATUS'] == 5){ $bkgrd_grafico4 .= '"rgba(0, 123, 255, 1)",' ;	}//PEDIDO NO PRAZO		
					if ($row['ID_STATUS'] == 6){ $bkgrd_grafico4 .= '"#ff9933",' ;	}			 //PEDIDO ATRASADO
					if ($row['ID_STATUS'] == 7){ $bkgrd_grafico4 .= '"rgba(40, 167, 69, 1)",' ;	}//ENTREGUE NO 
					if ($row['ID_STATUS'] == 8){ $bkgrd_grafico4 .= '"rgba(40, 167, 69, 1)",' ;	}//CANCELADA								
					if ($row['ID_STATUS'] == 9){ $bkgrd_grafico4 .= '"#ffff00",' ;	}			 //AGUARDANDO TTM								
				}				
				$lb_grafico4 = substr($lb_grafico4, 0, strlen($lb_grafico4) - 1) . '';  		 //remove a última virgula e completa sessão "data"
				$dados_grafico4 = substr($dados_grafico4, 0, strlen($dados_grafico4) - 1) . '';  //remove a última virgula e completa sessão "data"	
				$bkgrd_grafico4 = substr($bkgrd_grafico4, 0, strlen($bkgrd_grafico4) - 1) . '';  //remove a última virgula e completa sessão "data"
			}
		?>		
		
		var myPieChart = new Chart(document.getElementById("grafico4"), {
			 type: 'doughnut',
			 data: {
				labels: [<?php echo $lb_grafico4;?>],
				datasets: [{
				  data: [<?php echo $dados_grafico4;?>],
				  backgroundColor: [<?php echo $bkgrd_grafico4;?>],
				}],
			 },
			 options: {
				legend: {display: true, position: 'left', fullWidth:false},
				
			 }
		});
		//FIM GRÁFICO4 ------------------------------------------------------
		
		
		
		
		
		//GRÁFICO5 SOLICITAÇÕES POR SEDE 	
		<?php
			$sql = "select 
				COUNT(ID_REQUISICAO) total,
				TBL_REQUISICOES.ID_SOLICITANTE,	
				USUARIOS.TBL_USUARIOS.ID_SUPERVISAO,
				LOCACAO.TBL_SUPERVISOES.NM_SUPERVISAO,
				LOCACAO.TBL_SUPERVISOES.NM_SIGLA_SUPERVISAO,	
				LOCACAO.TBL_SUPERVISOES.ID_SUPERVISAO		
				from TBL_REQUISICOES	
				LEFT JOIN USUARIOS.TBL_USUARIOS ON TBL_REQUISICOES.ID_SOLICITANTE = USUARIOS.TBL_USUARIOS.ID_USUARIO
				LEFT JOIN LOCACAO.TBL_SUPERVISOES ON USUARIOS.TBL_USUARIOS.ID_SUPERVISAO = LOCACAO.TBL_SUPERVISOES.ID_SUPERVISAO	
				WHERE ID_TIPO_REQUISICAO = 7
				group by LOCACAO.TBL_SUPERVISOES.ID_SUPERVISAO 
				ORDER BY total desc";
			$lb_grafbar_soli_sede = "";
			$dados_grafbar_soli_sede = "";

			$query = mysqli_query($con, $sql) or die(mysql_error());	
			$total = mysqli_num_rows($query);
			if($total>0){		
				while($row = mysqli_fetch_array($query)) {   					
					$lb_grafbar_soli_sede .= '"'. $row['NM_SIGLA_SUPERVISAO'].'",';
					$dados_grafbar_soli_sede .= $row['total'].',';					
				}				
				$lb_grafbar_soli_sede = substr($lb_grafbar_soli_sede, 0, strlen($lb_grafbar_soli_sede) - 1) . '';  			  //remove a última virgula e completa sessão "data"
				$dados_grafbar_soli_sede = substr($dados_grafbar_soli_sede, 0, strlen($dados_grafbar_soli_sede) - 1) . ''; 	  //remove a última virgula e completa sessão "data"		
			}
		?>
		var myLineChart = new Chart(document.getElementById("grafico5"), {
		  type: 'bar',
		  data: {
			labels: [<?php echo $lb_grafbar_soli_sede;?>],
			datasets: [{
			  label: "Total",
			  backgroundColor: "#ffc107",
			  borderColor: "#ffc107",
			  data: [<?php echo $dados_grafbar_soli_sede;?>],
			}],
		  },
		  options: {
			scales: {
			  xAxes: [{
				time: {
				  unit: 'month'
				},
				gridLines: {
				  display: false
				},
				ticks: {
				  min: 0,	
				  maxTicksLimit: 6
				}
			  }],
			  yAxes: [{
				ticks: {
				  min: 0,				  
				  maxTicksLimit: 5
				},
				gridLines: {
				  display: true
				}
			  }],
			},
			legend: {
			  display: false			  
			}
		  }
		});
		//FIM GRÁFICO5 ------------------------------------------------------
		
		
		
		
		
		//GRÁFICO6 SOLICITAÇÕES SOLICITANTE	
		<?php						
			$sql = "select 
				COUNT(ID_REQUISICAO) total,
				TBL_REQUISICOES.ID_SOLICITANTE,	
				USUARIOS.TBL_USUARIOS.ID_SUPERVISAO,
				USUARIOS.TBL_USUARIOS.NM_USUARIO NM_SOLICITANTE,
				LOCACAO.TBL_SUPERVISOES.NM_SUPERVISAO,
				LOCACAO.TBL_SUPERVISOES.NM_SIGLA_SUPERVISAO				
				from TBL_REQUISICOES	
				LEFT JOIN USUARIOS.TBL_USUARIOS ON TBL_REQUISICOES.ID_SOLICITANTE = USUARIOS.TBL_USUARIOS.ID_USUARIO
				LEFT JOIN LOCACAO.TBL_SUPERVISOES ON USUARIOS.TBL_USUARIOS.ID_SUPERVISAO = LOCACAO.TBL_SUPERVISOES.ID_SUPERVISAO	
				WHERE ID_TIPO_REQUISICAO = 7				
				group by TBL_REQUISICOES.ID_SOLICITANTE
				ORDER BY total desc";
			$lb_grafico6 = "";
			$dados_grafico6= "";

			$query = mysqli_query($con, $sql) or die(mysql_error());	
			$total = mysqli_num_rows($query);
			if($total>0){		
				while($row = mysqli_fetch_array($query)) {   					
					
					//pega apenas o primerio nome
					$pos = strpos($row['NM_SOLICITANTE']," ");
					if ($pos > 0){
						$nome = substr($row['NM_SOLICITANTE'],0, $pos);
					}else{
						$nome = $row['NM_SOLICITANTE'];
					}
					
					$lb_grafico6 .= '"'. $nome.'",';
					$dados_grafico6 .= $row['total'].',';					
				}				
				$lb_grafico6 = substr($lb_grafico6, 0, strlen($lb_grafico6) - 1) . '';  			  //remove a última virgula e completa sessão "data"
				$dados_grafico6 = substr($dados_grafico6, 0, strlen($dados_grafico6) - 1) . ''; 	  //remove a última virgula e completa sessão "data"		
			}
		?>
		var myLineChart = new Chart(document.getElementById("grafico6"), {
		  type: 'bar',
		  data: {
			labels: [<?php echo $lb_grafico6;?>],
			datasets: [{
			  label: "Total",
			  backgroundColor: "#ffc107",
			  borderColor: "#ffc107",
			  data: [<?php echo $dados_grafico6;?>],
			}],
		  },
		  options: {
			scales: {
			  xAxes: [{
				time: {
				  unit: 'month'
				},
				gridLines: {
				  display: false
				},
				ticks: {
				  min: 100,	
				  autoSkip:false
				  
				}
			  }],
			  yAxes: [{
				ticks: {
				  min: 0,				  
				  
				},
				gridLines: {
				  display: true
				}
			  }],
			},
			legend: {
			  display: false			  
			}
		  }
		});
		//FIM GRÁFICO6 ------------------------------------------------------
		
		
		
		
		//GRÁFICO7 RECEBIDOS X ENTREGUES POR SEDE	
		<?php				
			$sql = "select COUNT(ID_REQUISICAO) total,				
				USUARIOS.TBL_USUARIOS.ID_SUPERVISAO,
				LOCACAO.TBL_SUPERVISOES.NM_SUPERVISAO,
				LOCACAO.TBL_SUPERVISOES.NM_SIGLA_SUPERVISAO,	
				LOCACAO.TBL_SUPERVISOES.ID_SUPERVISAO		
				from TBL_REQUISICOES	
				LEFT JOIN USUARIOS.TBL_USUARIOS ON TBL_REQUISICOES.ID_SOLICITANTE = USUARIOS.TBL_USUARIOS.ID_USUARIO
				LEFT JOIN LOCACAO.TBL_SUPERVISOES ON USUARIOS.TBL_USUARIOS.ID_SUPERVISAO = LOCACAO.TBL_SUPERVISOES.ID_SUPERVISAO				
				where DT_ENTREGA_SEDE IS NOT NULL AND DT_ENTREGA_SEDE <> ''	
				AND ID_TIPO_REQUISICAO = 7
				group by LOCACAO.TBL_SUPERVISOES.NM_SIGLA_SUPERVISAO 
				ORDER BY LOCACAO.TBL_SUPERVISOES.NM_SIGLA_SUPERVISAO  ASC";		
			$query_entregue = mysqli_query($con, $sql) or die(mysql_error());	

			//RECEBIDOS
			$sql = "select 
				COUNT(ID_REQUISICAO) total,				
				USUARIOS.TBL_USUARIOS.ID_SUPERVISAO,
				LOCACAO.TBL_SUPERVISOES.NM_SUPERVISAO,
				LOCACAO.TBL_SUPERVISOES.NM_SIGLA_SUPERVISAO,	
				LOCACAO.TBL_SUPERVISOES.ID_SUPERVISAO		
				from TBL_REQUISICOES	
				LEFT JOIN USUARIOS.TBL_USUARIOS ON TBL_REQUISICOES.ID_SOLICITANTE = USUARIOS.TBL_USUARIOS.ID_USUARIO
				LEFT JOIN LOCACAO.TBL_SUPERVISOES ON USUARIOS.TBL_USUARIOS.ID_SUPERVISAO = LOCACAO.TBL_SUPERVISOES.ID_SUPERVISAO					
				where DT_ENTREGA_AXO IS NOT NULL AND DT_ENTREGA_AXO <> ''	
				AND ID_TIPO_REQUISICAO = 7
				group by LOCACAO.TBL_SUPERVISOES.NM_SIGLA_SUPERVISAO 
				ORDER BY LOCACAO.TBL_SUPERVISOES.NM_SIGLA_SUPERVISAO  ASC";			
			$query_recebidos = mysqli_query($con, $sql) or die(mysql_error());

			//cria label com nome das supervisoes das supervisões e mescla
			$lb_grafico7 = array("");
			while($row_entregues = mysqli_fetch_array($query_entregue)) {   					
				$key = array_search($row_entregues['NM_SIGLA_SUPERVISAO'], $lb_grafico7);
				if (!$key >0){
					array_push($lb_grafico7, $row_entregues['NM_SIGLA_SUPERVISAO']);
				}
			}		
			while($row_recebidos = mysqli_fetch_array($query_recebidos)) { 
				$key = array_search($row_recebidos['NM_SIGLA_SUPERVISAO'], $lb_grafico7);
				if (!$key >0){
					array_push($lb_grafico7, $row_recebidos['NM_SIGLA_SUPERVISAO']);
				}
			}

			//varre o array de labels e os das consultas para formar os dados
				
			$dados_grafico7_entregue= "";		
			$dados_grafico7_recebidos= "";
			for ($x=1; $x < sizeof($lb_grafico7); $x++){
				
				mysqli_data_seek($query_entregue,0);//retorna para row 0
				mysqli_data_seek($query_recebidos,0);//retorna para row 0
				while($row_entregues = mysqli_fetch_array($query_entregue)) {   
					if ($row_entregues['NM_SIGLA_SUPERVISAO'] === $lb_grafico7[$x]){
						$dados_grafico7_entregue .= $row_entregues['total'] .','; 
					}
				}
				while($row_recebidos = mysqli_fetch_array($query_recebidos)) { 
					if ($row_recebidos['NM_SIGLA_SUPERVISAO'] == $lb_grafico7[$x]) {
						$dados_grafico7_recebidos .= $row_recebidos['total'] .',';
					}
				}				
			}
			
			$lb_grafico7txt = "";
			for($x=1; $x< sizeof($lb_grafico7); $x++ ){
				$lb_grafico7txt .= '"'.$lb_grafico7[$x] .'",';
			}
			$lb_grafico7txt = substr($lb_grafico7txt, 0, strlen($lb_grafico7txt) - 1) .'';  	//remove a última virgula e completa sessão "data"
		?>
		var myLineChart = new Chart(document.getElementById("grafico7"), {
		  type: 'bar',
		  data: {
			labels: [<?php echo $lb_grafico7txt; ?>],
			datasets: [
			{
			  label: "Entregues",
			  backgroundColor: "rgba(0,179,0,0.8)",
			  borderColor: "#00b300",
			  data: [<?php echo $dados_grafico7_entregue;?>],
			},
			{
			  label: "Recebidos",
			  backgroundColor: "rgba(2,117,216,0.5)",
			  borderColor: "rgba(2,117,216,0.5)",
			  data: [<?php echo $dados_grafico7_recebidos;?>],
			}
			
			],
		  },
		  options: {
			scales: {
			  xAxes: [{
				time: {
				  unit: 'month'
				},
				gridLines: {
				  display: false
				},
				ticks: {
				  min: 0,	
				  
				}
			  }],
			  yAxes: [{
				ticks: {
				  min: 0,				  
				  
				},
				gridLines: {
				  display: true
				}
			  }],
			},
			legend: {
			  display: true			  
			}
		  }
		});
		//FIM GRÁFICO7 ------------------------------------------------------
		
		
		
		
		
		//GRÁFICO10 ----------------------------------------------------------
		//GRÁFICO10 total gasto por projeto 	
		<?php			
			$sql ="select ID_PROJETO, 
			(SELECT PROJETOS.TBL_PROJETOS.DS_PROJETO FROM PROJETOS.TBL_PROJETOS WHERE PROJETOS.TBL_PROJETOS.ID_PROJETO = TBL_REQUISICOES.ID_PROJETO)DS_PROJETO,
			(SELECT PROJETOS.TBL_PROJETOS.CD_PROJETO FROM PROJETOS.TBL_PROJETOS WHERE PROJETOS.TBL_PROJETOS.ID_PROJETO = TBL_REQUISICOES.ID_PROJETO)CD_PROJETO,
			(SELECT PROJETOS.TBL_PROJETOS.ID_RESPONSAVEL FROM PROJETOS.TBL_PROJETOS WHERE PROJETOS.TBL_PROJETOS.ID_PROJETO = TBL_REQUISICOES.ID_PROJETO)ID_RESPONSAVEL,
			REPLACE(REPLACE(REPLACE(CONCAT('R$ ', FORMAT((sum(NR_VALOR_UNITARIO)),2)),'.','|'),',','.'),'|',',') AS total,
			REPLACE(REPLACE(REPLACE(CONCAT('R$ ', FORMAT((sum(NR_VALOR_UNITARIO_FINAL)),2)),'.','|'),',','.'),'|',',') AS total_final
			from TBL_REQUISICOES WHERE ID_PROJETO is not null
			AND ID_TIPO_REQUISICAO = 7
			GROUP BY ID_PROJETO order by CD_PROJETO asc";			
			$query = mysqli_query($con, $sql) or die(mysql_error());	
			$total = mysqli_num_rows($query);
			if($total>0){		
				$table_grafico10 = "<table class='table' border='1'><tr><th>Projeto</th><th>Descrição do projeto</th><th>Dono</th><th>Total requisições</th><th>Total pedido</th>";
				while($row = mysqli_fetch_array($query)) {   					
					$table_grafico10 .= "<tr>"; 
					$table_grafico10 .= "<td>".$row['CD_PROJETO']."</td>"; 
					$table_grafico10 .= "<td>".$row['DS_PROJETO']."</td>"; 
					$table_grafico10 .= "<td>".$row['ID_RESPONSAVEL']."</td>"; 
					$table_grafico10 .= "<td>".$row['total']."</td>"; 
					$table_grafico10 .= "<td>".$row['total_final']."</td>"; 
					$table_grafico10 .= "</tr>"; 
				}				
				$table_grafico10 .=	"</table>";
			}			
		?>
		//document.getElementById("grafico10").innerHTML = "<?php echo $table_grafico10;?>";
		  		
		//FIM GRÁFICO10 ------------------------------------------------------
		
	
	</script>
	
	
		
	
	
</body>
</html>