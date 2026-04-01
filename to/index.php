<?php
header('Content-Type:text/html;charset=utf-8');					//Configuração de idioma

session_start();

include($_SERVER['DOCUMENT_ROOT']."/sgm/to/sidebar/sidebar.php");	
include($_SERVER['DOCUMENT_ROOT']."/sgm/to/controles/dados.php");

mysqli_select_db($con, "TO");

//TOTAL DE DEMANDAS POR EMPREGADO (ANDAMENTO, PAUSADA, NÃO INICIADA)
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

$labels_graf_empregado = "";
$dados_graf_empregado = "";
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
		$dados_graf_empregado .= $row['total'].',';	
	}				
	$labels_graf_empregado = substr($labels_graf_empregado, 0, strlen($labels_graf_empregado) - 1) . '';  //remove a última virgula e completa sessão "data"
	$dados_graf_empregado = substr($dados_graf_empregado, 0, strlen($dados_graf_empregado) - 1) . ''; 	  //remove a última virgula e completa sessão "data"
	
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
								<i class="fa fa-chart-line"></i> Demandas por empregado (andamento, pausadas, não inicidadas)
							</div>
							
							<div class="panel-body">			
								<!-- GRAFICO1-->
								<canvas id="grafico1" height="50px"></canvas>
							</div>
						</div>
					</div>
				</td>
				<td >
					<div align="center" class="chart">
						<div align="center" class="panel panel-default " style="">
							<div align="center" class="panel-heading" style="text-align:center">
								<i class="fa chart-pie"></i> Total demandas
							</div>
							
							<div class="panel-body">			
								<!-- GRAFICO2--><!-- PIZZA DEMANDAS -->								
								<canvas id="grafico2" height="127"></canvas>
							</div>
						</div>
					</div>
				</td >
				
			<tr>
		</table>
						
		<table class="table" border="0">
			<tr>				
				<td>
					<div align="center" class="chart">
						<div align="center" class="panel panel-default " style="">
							<div align="center" class="panel-heading" style="text-align:center">
								<i class="fa fa-chart-pie"></i> Demandas criadas por mês
							</div>
							
							<div class="panel-body">			
								<!-- GRAFICO3--><!-- GRAFICO DE DEMANDAS POR MES-->								
								<canvas id="grafico3" width="100%" height="30"></canvas>
							</div>
						</div>
					</div>
				</td>
				<td width="50%" >
					
				</td>
			<tr>
		</table>		
				
					
					
	
	</div>
	
	
	<script language="javascript">
		var aguardando = 0;
		var andamento = 0;
		var concluidas = 0;
		var recusadas = 0;	
		
		function total_andamento(){							
			if (window.XMLHttpRequest) {
				// code for IE7+, Firefox, Chrome, Opera, Safari
				xmlhttp = new XMLHttpRequest();
			} else {
				// code for IE6, IE5
				xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
			}
			xmlhttp.onreadystatechange = function() {
				if (this.readyState == 4 && this.status == 200) {
					andamento = this.response;	
					document.getElementById("total_andamento").innerHTML = andamento + " em andamento"
				}
			};
			xmlhttp.open("GET","/to/ajax/dashboard_ajax.php?a=1",true);
			xmlhttp.send();					
		}
		
		function total_aguardando(){							
			if (window.XMLHttpRequest) {
				// code for IE7+, Firefox, Chrome, Opera, Safari
				xmlhttp = new XMLHttpRequest();
			} else {
				// code for IE6, IE5
				xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
			}
			xmlhttp.onreadystatechange = function() {
				if (this.readyState == 4 && this.status == 200) {
					aguardando = this.response;	
					document.getElementById("total_aguardando").innerHTML = aguardando + " aguardando"
				}
			};
			xmlhttp.open("GET","/to/ajax/dashboard_ajax.php?b=1",true);
			xmlhttp.send();					
		}
		
		function total_concluidas(){							
			if (window.XMLHttpRequest) {
				// code for IE7+, Firefox, Chrome, Opera, Safari
				xmlhttp = new XMLHttpRequest();
			} else {
				// code for IE6, IE5
				xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
			}
			xmlhttp.onreadystatechange = function() {
				if (this.readyState == 4 && this.status == 200) {
					concluidas = this.response;	
					document.getElementById("total_concluidas").innerHTML = concluidas + " concluídas"
				}
			};
			xmlhttp.open("GET","/to/ajax/dashboard_ajax.php?c=1",true);
			xmlhttp.send();					
		}
		
		function total_recusadas(){							
			if (window.XMLHttpRequest) {
				// code for IE7+, Firefox, Chrome, Opera, Safari
				xmlhttp = new XMLHttpRequest();
			} else {
				// code for IE6, IE5
				xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
			}
			xmlhttp.onreadystatechange = function() {
				if (this.readyState == 4 && this.status == 200) {
					recusadas = this.response;						
					document.getElementById("total_recusadas").innerHTML = recusadas + " recusadas"
				}
			};
			xmlhttp.open("GET","/to/ajax/dashboard_ajax.php?d=1",true);
			xmlhttp.send();					
		}
			
		total_andamento();
		total_aguardando();
		total_concluidas();
		total_recusadas();		
				
		//SESSAO DOS GRAFICOS			
		// -- Pie Chart Example				
		setTimeout(func, 500);
		function func() {				
			
			var myPieChart = new Chart(document.getElementById("grafico2"), {
				 type: 'pie',
				 data: {
					labels: ["andamento", "recusadas", "aguardando", "concluidas"],
					datasets: [{
					  data: [andamento, recusadas, aguardando, concluidas],
					  backgroundColor: ['#007bff', '#dc3545', '#ffc107', '#28a745'],
					}],
				 },
			});
		}		
		
		
		// -- GRÁFICO1 - DEMANDAS POR EXECUTANTE (ANDAMENTO, PAUSADA, NÃO INICIADA)
		var ctx = document.getElementById("grafico1");
		var myLineChart = new Chart(ctx, {
		  type: 'bar',
		  data: {
			labels: [<?php echo $labels_graf_empregado;?>],
			datasets: [{
			  label: "Demandas",
			  backgroundColor: "rgba(0,179,0,0.4)",
			  borderColor: "rgba(0,179,0,0.4)",
			  data: [<?php echo $dados_graf_empregado;?>],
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
		
		
		//GRAFICO DE DEMANDAS POR MES			
		$.getJSON("/to/ajax/dashboard_ajax.php?e=1" , function(result){						
			var jan = result.data[0];	
			var fev = result.data[1];	
			var mar = result.data[2];	
			var abr = result.data[3];	
			var mai = result.data[4];	
			var jun = result.data[5];	
			var jul	= result.data[6];
			var ago = result.data[7];	
			var set = result.data[8];
			var out = result.data[9];
			var nov = result.data[10];
			var dez = result.data[11];				
			
			var myLineChart = new Chart(document.getElementById("grafico3"), {
			  type: 'line',
			  data: {
				labels: ["Janeiro", "Fevereiro", "Março", "Abril", "Maio", "Junho", "Julho", "Agosto", "Setembro", "Outubro", "Novembro", "Dezembro"],
				datasets: [{
				  label: "Demandas",
				  lineTension: 0.3,
				  backgroundColor: "rgba(2,117,216,0.2)",
				  borderColor: "rgba(2,117,216,1)",
				  pointRadius: 5,
				  pointBackgroundColor: "rgba(2,117,216,1)",
				  pointBorderColor: "rgba(255,255,255,0.8)",
				  pointHoverRadius: 5,
				  pointHoverBackgroundColor: "rgba(2,117,216,1)",
				  pointHitRadius: 20,
				  pointBorderWidth: 2,
				  data: [jan,fev,mar,abr,mai,jun,jul,ago,set,out,nov,dez],
				}],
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
		});	
		
	</script>
</body>
</html>