<?php
header('Content-Type:text/html;charset=utf-8');					//Configuração de idioma

session_start();

include($_SERVER['DOCUMENT_ROOT']."/sgm/demandas/sidebar/sidebar.php");	
//include($_SERVER['DOCUMENT_ROOT']."/sgm/menu.php");
//include($_SERVER['DOCUMENT_ROOT']."/sgm/demandas/controles/dados.php");

mysqli_select_db($con, "DEMANDAS");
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

</style>
<head>
	
</head>
	<!-- charts-->	
	<script src="/lib/vendor/chart.js/Chart.min.js"></script>
<body >	
	
	<div class='conteudo' id="conteudo">
	
		<table class="table" border="0">
			<tr>
				<td width="70%" height="30px">
					<div align="center" class="chart">
						<div align="center" class="panel panel-default " style="">
							<div align="center" class="panel-heading" style="text-align:center">
								Demandas por empregado (andamento, pausadas, não inicidadas)
							</div>
							<a href="/sgm/demandas/demandas_executantes.php">
								<div class="panel-body">			
									<!-- GRAFICO1-->
									<canvas id="grafico1" height="72px"></canvas>
								</div>
							</a>
						</div>
					</div>
				</td>
				<td >
					<div align="center" class="chart">
						<div align="center" class="panel panel-default " style="">
							<div align="center" class="panel-heading" style="text-align:center">
								Demandas por status
							</div>
							<a href="/sgm/demandas/demandas_status.php">
								<div class="panel-body">			
									<!-- GRAFICO2-->							
									<canvas id="grafico2" height="157px"></canvas>
								</div>
							</a>
						</div>
					</div>
				</td >
				
			<tr>
		</table>
						
		<table class="table" border="0">
			<tr>				
				<td width="100%">
					<div align="center" class="chart">
						<div align="center" class="panel panel-default " style="">
							<div align="center" class="panel-heading" style="text-align:center">
								<i class="fa fa-chart-pie"></i> Demandas criadas x demandas concluídas - por mês
							</div>
							<a href="/sgm/demandas/demandas_todas.php">
								<div class="panel-body">			
									<!-- GRAFICO3--><!-- GRAFICO DE DEMANDAS POR MES-->								
									<canvas id="grafico3" height="50"></canvas>
								</div>
							</a>
						</div>
					</div>
				</td>				
			<tr>
		</table>

		<table class="table" border="0">
			<tr>				
				<td width="100%">
					<div align="center" class="chart">
						<div align="center" class="panel panel-default " style="">
							<div align="center" class="panel-heading" style="text-align:center">
								<i class="fa fa-chart-pie"></i> Demandas no prazo x atrasadas
							</div>
							<a href="/sgm/demandas/demandas_todas.php">
								<div class="panel-body">			
									<!-- GRAFICO3--><!--DEMANDAS NO PRAZO X ATRASADAS-->								
									<canvas id="grafico4" height="50"></canvas>
								</div>
							</a>
						</div>
					</div>
				</td>				
			<tr>
		</table>
				
					
					
	
	</div>
	
	
	<script language="javascript">		
		// -- GRÁFICO1 - DEMANDAS POR EXECUTANTE (EM ANDAMENTO, PAUSADAS E NÃO INICIADAS)
		<?php			
			$sql = "SELECT TBL_EXECUTANTES_DEMANDAS.ID_EXECUTANTE, 
			COUNT(TBL_EXECUTANTES_DEMANDAS.ID_DEMANDA)  total,
			TBL_DEMANDAS.ID_STATUS, USUARIOS.TBL_USUARIOS.NM_USUARIO FROM TBL_EXECUTANTES_DEMANDAS  
			left join TBL_DEMANDAS ON TBL_EXECUTANTES_DEMANDAS.ID_DEMANDA = TBL_DEMANDAS.ID_DEMANDA
			left join USUARIOS.TBL_USUARIOS on TBL_EXECUTANTES_DEMANDAS.ID_EXECUTANTE = USUARIOS.TBL_USUARIOS.ID_USUARIO
			where ID_STATUS =1 OR ID_STATUS = 4 OR ID_STATUS = 5 GROUP BY ID_EXECUTANTE ORDER BY total DESC";	
			$query = mysqli_query($con, $sql) or die(mysql_error());	
			$total = mysqli_num_rows($query);
			$labels_graf_empregado = "";
			$dados_grafico1 = "";
			if($total>0){		
				while($row = mysqli_fetch_array($query)) {   						
					//pega apenas o primerio nome
					$pos = strpos($row['NM_USUARIO']," ");
					if ($pos > 0){
						$nome = substr($row['NM_USUARIO'],0, $pos);
					}else{
						$nome = $row['NM_USUARIO'];
					}					
					$labels_graf_empregado .= '"'. $nome.'",';
					$dados_grafico1 .= $row['total'].',';	
				}				
				$labels_graf_empregado = substr($labels_graf_empregado, 0, strlen($labels_graf_empregado) - 1) . '';  //remove a última virgula e completa sessão "data"
				$dados_grafico1 = substr($dados_grafico1, 0, strlen($dados_grafico1) - 1) . ''; 	  //remove a última virgula e completa sessão "data"				
			}
		?>		
		var myLineChart = new Chart(document.getElementById("grafico1"), {
		  type: 'bar',
		  data: {
			labels: [<?php echo $labels_graf_empregado;?>],
			datasets: [{
			  label: "Demandas",
			  backgroundColor: "rgba(0,179,0,0.4)",
			  borderColor: "rgba(0,179,0,0.4)",
			  data: [<?php echo $dados_grafico1;?>],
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
				  maxTicksLimit: 6,
				  autoSkip:false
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
		
		
		
		//GRAFICO2 - DEMANDAS POR STATUS		
		<?php			
			$sql = "select ID_STATUS, count(ID_STATUS)total,
			(SELECT TBL_STATUS.DS_STATUS FROM TBL_STATUS WHERE ID_STATUS = TBL_DEMANDAS.ID_STATUS)DS_STATUS
			from TBL_DEMANDAS GROUP BY ID_STATUS ORDER BY total ASC";
			$lb_grafico2 = "";
			$dados_grafico2 = "";
			$bkgrd_grafico2 = "";

			$query = mysqli_query($con, $sql) or die(mysql_error());	
			$total = mysqli_num_rows($query);
			if($total>0){		
				while($row = mysqli_fetch_array($query)) {   					
					$lb_grafico2 .= '"'. $row['DS_STATUS'].'",';
					$dados_grafico2 .= $row['total'].',';	
					
					if ($row['ID_STATUS'] == 1){ $bkgrd_grafico2 .= '"#007bff",';	}//Em andamento 
					if ($row['ID_STATUS'] == 2){ $bkgrd_grafico2 .= '"#28a745",' ;	}//concluidas
					if ($row['ID_STATUS'] == 3){ $bkgrd_grafico2 .= '"#dc3545",' ;	}//recusadas
					if ($row['ID_STATUS'] == 4){ $bkgrd_grafico2 .= '"#FFFF99",' ;	}//pausadas
					if ($row['ID_STATUS'] == 5){ $bkgrd_grafico2 .= '"#cccccc",' ;	}//nao iniciadas
					if ($row['ID_STATUS'] == 6){ $bkgrd_grafico2 .= '"#ffc107",' ;	}//aguardando om
					
				}				
				$lb_grafico2 = substr($lb_grafico2, 0, strlen($lb_grafico2) - 1) . '';  			  //remove a última virgula e completa sessão "data"
				$dados_grafico2 = substr($dados_grafico2, 0, strlen($dados_grafico2) - 1) . ''; 	  //remove a última virgula e completa sessão "data"	
				$bkgrd_grafico2 = substr($bkgrd_grafico2, 0, strlen($bkgrd_grafico2) - 1) . '';     //remove a última virgula e completa sessão "data"
			}
		?>
		var myPieChart = new Chart(document.getElementById("grafico2"), {
			 type: 'doughnut',
			 data: {
				labels: [<?php echo $lb_grafico2; ?>],
				datasets: [{
				  data: [<?php echo $dados_grafico2; ?>],
				  //backgroundColor: ['#007bff', '#dc3545', '#ffc107', '#28a745', '#9aa8bf', '#c0f7cd', '#ffc107', '#28a745'],
				  backgroundColor: [<?php echo $bkgrd_grafico2; ?>],
				}],
			 },
		});
				
		
		
		//GRAFICO3 - TOTAL DE DEMANDAS ABERTAS POR MES x DEMANDAS FECHADAS	
		<?php					
			//DEMANDAS ABERTAS POR MES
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
				$dados_grafico3A = "";
				for($x=1; $x<13; $x++){
					$dados_grafico3A .= $meses[$x].',';
				}
				$dados_grafico3A = substr($dados_grafico3A, 0, strlen($dados_grafico3A) - 1) . '';  //remove a última virgula e completa sessão "data"				
			}else{
				$dados_grafico3A = '0,0,0,0,0,0,0,0,0,0,0,0';
			}	

			//DEMANDAS FECHADAS POR MES
			$sql = "SELECT MONTH (DT_CONCLUSAO) mes, COUNT(ID_DEMANDA)  total
			FROM TBL_DEMANDAS WHERE DT_CONCLUSAO is not null and DT_CONCLUSAO <> '' AND DT_CONCLUSAO <> '0000-00-00'		
			GROUP BY mes ORDER BY mes asc";	
			$query = mysqli_query($con, $sql) or die(mysql_error());	
			$total = mysqli_num_rows($query);			
			if($total>0){
				$meses = array('-',0,0,0,0,0,0,0,0,0,0,0,0);		
				while($row = mysqli_fetch_array($query)) {   			
					$meses[$row['mes']] = $row['total'];
				}				
				$dados_grafico3B = "";
				for($x=1; $x<13; $x++){
					$dados_grafico3B .= $meses[$x].',';
				}
				$dados_grafico3B = substr($dados_grafico3B, 0, strlen($dados_grafico3B) - 1) . '';  //remove a última virgula e completa sessão "data"				
			}else{
				$dados_grafico3B = '0,0,0,0,0,0,0,0,0,0,0,0';
			}		
		?>		
		var myLineChart = new Chart(document.getElementById("grafico3"), {
		  type: 'bar',
		  data: {
			labels: ["Jan", "Fev", "Mar", "Abr", "Mai", "Jun", "Jul", "Ago", "Sete", "Out", "Nov", "Dez"],
			datasets: [{
			  label: "Abertas",
			  lineTension: 0.3,
			  backgroundColor: "rgba(2,117,216,0.4)",
			  borderColor: "rgba(2,117,216,1)",
			  pointRadius: 5,
			  pointBackgroundColor: "rgba(2,117,216,0.5)",
			  pointBorderColor: "rgba(255,255,255,0.8)",
			  pointHoverRadius: 5,
			  pointHoverBackgroundColor: "rgba(2,117,216,1)",
			  pointHitRadius: 20,
			  pointBorderWidth: 2,
			  data: [<?php echo $dados_grafico3A;?>],
			},
			{
			  label: "Concluídas",
			  lineTension: 0.3,
			  backgroundColor: "rgba(0,179,0,0.6)",
			  borderColor: "rgba(0,179,0,0.8)",			  
			  pointRadius: 5,
			  pointBackgroundColor: "rgba(0,179,0,0.5)",
			  pointBorderColor: "rgba(255,255,255,0.8)",
			  pointHoverRadius: 5,
			  pointHoverBackgroundColor: "rgba(0,179,0,0.5)",
			  pointHitRadius: 20,
			  pointBorderWidth: 2,
			  data: [<?php echo $dados_grafico3B;?>],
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
			  display: false
			}
		  }
		});					
		
		//GRAFICO4 - DEMANDAS NO PRAZO X ATRASADAS	
		<?php					
			//DEMANDAS NO PRAZO
			$sql = "SELECT MONTH (DT_FIM_PREVISAO) mes, COUNT(ID_DEMANDA)  total FROM TBL_DEMANDAS  	 
			WHERE DT_FIM_PREVISAO IS NOT NULL AND DT_FIM_PREVISAO <> '' AND ID_STATUS <> 2 AND ID_STATUS <> 3 AND ID_STATUS <> 7 AND DT_FIM_PREVISAO >= CURDATE()
			GROUP BY MONTH(DT_FIM_PREVISAO) ORDER BY mes asc";	
			$query = mysqli_query($con, $sql) or die(mysql_error());	
			$total = mysqli_num_rows($query);			
			if($total>0){
				$meses = array('-',0,0,0,0,0,0,0,0,0,0,0,0);		
				while($row = mysqli_fetch_array($query)) {   			
					$meses[$row['mes']] = $row['total'];
				}				
				$dados_grafico4A = "";
				for($x=1; $x<13; $x++){
					$dados_grafico4A .= $meses[$x].',';
				}
				$dados_grafico4A = substr($dados_grafico4A, 0, strlen($dados_grafico4A) - 1) . '';  //remove a última virgula e completa sessão "data"				
			}else{
				$dados_grafico4A = '0,0,0,0,0,0,0,0,0,0,0,0';
			}	
			
			//DEMANDAS ATRASADAS
			$sql = "SELECT MONTH (DT_FIM_PREVISAO) mes, COUNT(ID_DEMANDA)  total FROM TBL_DEMANDAS WHERE DT_FIM_PREVISAO IS NOT NULL AND DT_FIM_PREVISAO <> '' AND 
			ID_STATUS <> 2 AND ID_STATUS <> 3 AND ID_STATUS <> 7 AND DT_FIM_PREVISAO < CURDATE() GROUP BY MONTH(DT_FIM_PREVISAO) ORDER BY mes asc";	
			$query = mysqli_query($con, $sql) or die(mysql_error());	
			$total = mysqli_num_rows($query);			
			if($total>0){
				$meses = array('-',0,0,0,0,0,0,0,0,0,0,0,0);		
				while($row = mysqli_fetch_array($query)) {   			
					$meses[$row['mes']] = $row['total'];
				}				
				$dados_grafico4B = "";
				for($x=1; $x<13; $x++){
					$dados_grafico4B .= $meses[$x].',';
				}
				$dados_grafico4B = substr($dados_grafico4B, 0, strlen($dados_grafico4B) - 1) . '';  //remove a última virgula e completa sessão "data"				
			}else{
				$dados_grafico4B = '0,0,0,0,0,0,0,0,0,0,0,0';
			}
				
		?>		
		var myLineChart = new Chart(document.getElementById("grafico4"), {
		  type: 'bar',
		  data: {
			labels: ["Jan", "Fev", "Mar", "Abr", "Mai", "Jun", "Jul", "Ago", "Sete", "Out", "Nov", "Dez"],
			datasets: [{
			  label: "No prazo",			  
			  backgroundColor: "rgba(2,117,216,0.4)",
			  borderColor: "rgba(2,117,216,1)",			  
			  data: [<?php echo $dados_grafico4A;?>],
			},
			{
			  label: "Atrasadas",			  
			  backgroundColor: "rgba(255,1,1,0.4)",
			  borderColor: "rgba(255,1,1,1)",			  
			  data: [<?php echo $dados_grafico4B;?>],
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
			  display: false
			}
		  }
		});	
		
		
		
	</script>
</body>
</html>