<?php
header('Content-Type:text/html;charset=utf-8');					//Configuração de idioma

session_start();
include($_SERVER['DOCUMENT_ROOT']."/sgm/menu.php");	
include($_SERVER['DOCUMENT_ROOT']."/classes/conexao.php");


?>
<!DOCTYPE html>
<html> 
	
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
		
		hr{
			margin:0px !important;			
		}
		.jumbotron{
			padding-top:5px;
			box-shadow: 2px 2px 2px 0 rgba(0, 0, 0, 0.3);
		}
		td{padding:10px;vertical-align:top}
		.btn{
			margin:10px; 
			min-width:100px;
			box-shadow: 2px 2px 2px 0 rgba(0, 0, 0, 0.3);
		}
	</style>
	
	<body>
		<div class='container' id="conteudo">
			<div class="jumbotron jumbotron-fluid" style="height:110px">
				<center><h2>SGM<br>Sistema de Gestão da Manutenção</h2></center>
			</div>
			
			<br>
			<h3>Principais sistemas</h3>
				<table border=0 width="100%">
					<tr>
						<td align="center">
							<h4>Serviços</h4>
							Lançamento de atividades diárias e controle de pendências das sedes. Simplifica o acompanhamento das execuções e histórico das demandas.<br>
							<button class="btn btn-success" onclick="location='caderno/index.php'">Caderno Digital</button>							
						</td>
						<td align="center">
							<h4>CME</h4>
							Consulta e acompanhamento de materiais da gerência. Simplifica o controle de entradas e saídas. Integrado ao Caderno Digital, permite contato direto do executante com o PCM de materiais.<br>
							<button class="btn btn-primary" onclick="location='materiais/estoque/index.php'">Estoque</button>						
													
						</td>
						<td align="center">
							<h4>Requisição de materiais</h4>
							Solicitação e acompanhamento de materiais solicitados. Simplifica contato entre PCM e solicitante.<br>
							<button class="btn btn-warning" onclick="location='materiais/requisicoes/consultar.php'">Consultar</button>							
						</td>
						<td align="center">
							<h4>SGA</h4>
							Sistema de gestão de anomalias.<br><br>
							<button class="btn btn-danger" onclick="location='anomalias/index.php'">Consultar</button>							
						</td>
					</tr>
				</table>
			
			
			
		</div>
	
		<script language="javascript">
			
			
			//GRAFICO1 - Minhas requisições (Previsão x Chegaram)	
			<?php			
				//CAPTURA QTD DE PROMESSAS POR MES
				mysqli_select_db($con, "MATERIAIS");
				$sql = "SELECT MONTH (DT_PROMESSA) mes, COUNT(ID_REQUISICAO)  total
				FROM TBL_REQUISICOES WHERE ID_SOLICITANTE = ".$_SESSION['ID_USUARIO']." AND YEAR(DT_PROMESSA) = YEAR(CURDATE()) GROUP BY MONTH(DT_PROMESSA) ORDER BY mes asc";	
				$query_promessa = mysqli_query($con, $sql) or die(mysql_error());	
					
				//CAPTURA QTD DE RECEBIDOS POR MES
				$sql = "SELECT MONTH (DT_ENTREGA_AXO) mes, COUNT(ID_REQUISICAO)  total
				FROM TBL_REQUISICOES WHERE ID_SOLICITANTE = ".$_SESSION['ID_USUARIO']." AND YEAR(DT_ENTREGA_AXO) = YEAR(CURDATE()) GROUP BY MONTH(DT_ENTREGA_AXO) ORDER BY mes asc";	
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
				  label: "Chegaram",
				  lineTension: 0.3,
				  backgroundColor: "rgba(0,179,0,0.7)",
				  borderColor: "rgba(0,179,0,0.4)",
				  
				  
				 
				  data: [<?php echo $dados_grafico1_entr; ?>],
				},
				{
				  label: "Previstos",
				  lineTension: 0.3,
				  backgroundColor: "#ffc107",
				  borderColor: "#ffc107",
				  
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
			
			
			
			//GRÁFICO2 -  MINHAS REQUISIÇÕES POR STATUS	------------------------------
			<?php			
				$sql = "select ID_STATUS, count(ID_STATUS)total,
				(SELECT TBL_STATUS.DS_STATUS FROM TBL_STATUS WHERE ID_STATUS = TBL_STATUS.ID_STATUS)DS_STATUS
				from TBL_REQUISICOES WHERE ID_SOLICITANTE = ".$_SESSION['ID_USUARIO']." GROUP BY ID_STATUS";
				$lb_grafico2 = "";
				$dados_grafico2 = "";
				$bkgrd_grafico2 = "";				
				$query = mysqli_query($con, $sql) or die(mysql_error());	
				$total = mysqli_num_rows($query);
				if($total>0){		
					while($row = mysqli_fetch_array($query)) {   					
						$lb_grafico2 .= '"'. $row['DS_STATUS'].'",';
						$dados_grafico2 .= $row['total'].',';	
						
						if ($row['ID_STATUS'] == 1){ $bkgrd_grafico2 .= '"#28a745",' ;	}//ENTREGUE
						if ($row['ID_STATUS'] == 6){ $bkgrd_grafico2 .= '"#007bff",' ;	}//NO PRAZO
						if ($row['ID_STATUS'] == 8){ $bkgrd_grafico2 .= '"#ffc107",' ;	}//VERIFICAR
						if ($row['ID_STATUS'] == 9){ $bkgrd_grafico2 .= '"#dc3545",' ;	}//REJEITADA
						if ($row['ID_STATUS'] == 11){ $bkgrd_grafico2 .= '"#FFFF99",';	}//AGUARDANDO SOLICITANTE
						if ($row['ID_STATUS'] == 12){ $bkgrd_grafico2 .= '"#cccccc",' ;	}//SOLICITAÇÃO NOVA
						
					}				
					$lb_grafico2 = substr($lb_grafico2, 0, strlen($lb_grafico2) - 1) . '';  			  //remove a última virgula e completa sessão "data"
					$dados_grafico2 = substr($dados_grafico2, 0, strlen($dados_grafico2) - 1) . ''; 	  //remove a última virgula e completa sessão "data"	
					$bkgrd_grafico2 = substr($bkgrd_grafico2, 0, strlen($bkgrd_grafico2) - 1) . '';     //remove a última virgula e completa sessão "data"
				}
			?>		
			var myPieChart = new Chart(document.getElementById("grafico2"), {
				 type: 'pie',
				 data: {
					labels: [<?php echo $lb_grafico2;?>],
					datasets: [{
					  data: [<?php echo $dados_grafico2;?>],
					  backgroundColor: [<?php echo $bkgrd_grafico2;?>],
					}],
				 },
			});
			//FIM GRÁFICO2 ------------------------------------------------------
			
			
			//GRÁFICO3 - MINHAS DEMANDAS (EM ANDAMENTO, PAUSADAS E NÃO INICIADAS) X CONCLUIDAS
			<?php			
				//EM ANDAMENTO, PAUSADAS E NÃO INICIADAS
				$sql = "SELECT TBL_EXECUTANTES_DEMANDAS.ID_EXECUTANTE, COUNT(TBL_EXECUTANTES_DEMANDAS.ID_DEMANDA)  total, TBL_DEMANDAS.ID_STATUS, USUARIOS.TBL_USUARIOS.NM_USUARIO FROM TBL_EXECUTANTES_DEMANDAS  
				left join TBL_DEMANDAS ON TBL_EXECUTANTES_DEMANDAS.ID_DEMANDA = TBL_DEMANDAS.ID_DEMANDA	left join USUARIOS.TBL_USUARIOS on TBL_EXECUTANTES_DEMANDAS.ID_EXECUTANTE = USUARIOS.TBL_USUARIOS.ID_USUARIO
				where (ID_STATUS =1 OR ID_STATUS = 4 OR ID_STATUS = 5) AND ID_EXECUTANTE = ".$_SESSION['ID_USUARIO']." GROUP BY ID_EXECUTANTE ORDER BY total DESC";	
				mysqli_select_db($con, "DEMANDAS");
				$query = mysqli_query($con, $sql) or die(mysql_error());	
				$total = mysqli_num_rows($query);
				$lb_grafico3A = "";
				$dados_grafico3A = "";
				if($total>0){		
					while($row = mysqli_fetch_array($query)) {   						
						//pega apenas o primerio nome
						$pos = strpos($row['NM_USUARIO']," ");
						if ($pos > 0){
							$nome = substr($row['NM_USUARIO'],0, $pos);
						}else{
							$nome = $row['NM_USUARIO'];
						}					
						$lb_grafico3A .= '"'. $nome.'",';
						$dados_grafico3A .= $row['total'].',';	
					}				
					$lb_grafico3A = substr($lb_grafico3A, 0, strlen($lb_grafico3A) - 1) . '';  //remove a última virgula e completa sessão "data"
					$dados_grafico3A = substr($dados_grafico3A, 0, strlen($dados_grafico3A) - 1) . ''; 	  //remove a última virgula e completa sessão "data"				
				}
				
				//CONCLUIDAS
				$sql = "SELECT TBL_EXECUTANTES_DEMANDAS.ID_EXECUTANTE, COUNT(TBL_EXECUTANTES_DEMANDAS.ID_DEMANDA)  total, TBL_DEMANDAS.ID_STATUS, USUARIOS.TBL_USUARIOS.NM_USUARIO FROM TBL_EXECUTANTES_DEMANDAS  
				left join TBL_DEMANDAS ON TBL_EXECUTANTES_DEMANDAS.ID_DEMANDA = TBL_DEMANDAS.ID_DEMANDA	left join USUARIOS.TBL_USUARIOS on TBL_EXECUTANTES_DEMANDAS.ID_EXECUTANTE = USUARIOS.TBL_USUARIOS.ID_USUARIO
				where ID_STATUS =2 AND ID_EXECUTANTE = ".$_SESSION['ID_USUARIO']." GROUP BY ID_EXECUTANTE ORDER BY total DESC";	
				mysqli_select_db($con, "DEMANDAS");
				$query = mysqli_query($con, $sql) or die(mysql_error());	
				$total = mysqli_num_rows($query);
				$lb_grafico3B = "";
				$dados_grafico3B = "";
				if($total>0){		
					while($row = mysqli_fetch_array($query)) {   						
						//pega apenas o primerio nome
						$pos = strpos($row['NM_USUARIO']," ");
						if ($pos > 0){
							$nome = substr($row['NM_USUARIO'],0, $pos);
						}else{
							$nome = $row['NM_USUARIO'];
						}					
						$lb_grafico3B .= '"'. $nome.'",';
						$dados_grafico3B .= $row['total'].',';	
					}				
					$lb_grafico3B = substr($lb_grafico3B, 0, strlen($lb_grafico3B) - 1) . '';  //remove a última virgula e completa sessão "data"
					$dados_grafico3B = substr($dados_grafico3B, 0, strlen($dados_grafico3B) - 1) . ''; 	  //remove a última virgula e completa sessão "data"				
				}
				
				//AGUARDANDO OM
				$sql = "SELECT TBL_EXECUTANTES_DEMANDAS.ID_EXECUTANTE, COUNT(TBL_EXECUTANTES_DEMANDAS.ID_DEMANDA)  total, TBL_DEMANDAS.ID_STATUS, USUARIOS.TBL_USUARIOS.NM_USUARIO FROM TBL_EXECUTANTES_DEMANDAS  
				left join TBL_DEMANDAS ON TBL_EXECUTANTES_DEMANDAS.ID_DEMANDA = TBL_DEMANDAS.ID_DEMANDA	left join USUARIOS.TBL_USUARIOS on TBL_EXECUTANTES_DEMANDAS.ID_EXECUTANTE = USUARIOS.TBL_USUARIOS.ID_USUARIO
				where ID_STATUS =6 AND ID_EXECUTANTE = ".$_SESSION['ID_USUARIO']." GROUP BY ID_EXECUTANTE ORDER BY total DESC";	
				mysqli_select_db($con, "DEMANDAS");
				$query = mysqli_query($con, $sql) or die(mysql_error());	
				$total = mysqli_num_rows($query);
				$lb_grafico3C = "";
				$dados_grafico3C = "";
				if($total>0){		
					while($row = mysqli_fetch_array($query)) {   						
						//pega apenas o primerio nome
						$pos = strpos($row['NM_USUARIO']," ");
						if ($pos > 0){
							$nome = substr($row['NM_USUARIO'],0, $pos);
						}else{
							$nome = $row['NM_USUARIO'];
						}					
						$lb_grafico3C .= '"'. $nome.'",';
						$dados_grafico3C .= $row['total'].',';	
					}				
					$lb_grafico3C = substr($lb_grafico3C, 0, strlen($lb_grafico3C) - 1) . '';  //remove a última virgula e completa sessão "data"
					$dados_grafico3C = substr($dados_grafico3C, 0, strlen($dados_grafico3C) - 1) . ''; 	  //remove a última virgula e completa sessão "data"				
				}	
			?>		
			var myLineChart = new Chart(document.getElementById("grafico3"), {
			  type: 'horizontalBar',
			  data: {
				labels: [<?php echo $lb_grafico3A;?>],
				datasets: [
				{
				  label: "Andamento, pausadas e não iniciadas",
				  backgroundColor: "rgba(2,117,216,0.7)",
				  borderColor: "rgba(2,117,216,1)",
				  data: [<?php echo $dados_grafico3A;?>],
				},
				
				{
				  label: "Demandas que concluí",
				  backgroundColor: "rgba(0,179,0,0.7)",
				  borderColor: "rgba(0,179,0,0.4)",
				  data: [<?php echo $dados_grafico3B;?>],
				},
				
				{
				  label: "Aguardando OM",
				  backgroundColor: "#ffc107",
				  borderColor: "#ffc107",
				  data: [<?php echo $dados_grafico3C;?>],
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
					  display: false
					}
				  }],
				},
				legend: {
				  display: false
				}
			  }
			});
			
			
			
			//GRAFICO4 - MINHAS DEMANDAS POR STATUS		
			<?php			
				$sql = "select TBL_EXECUTANTES_DEMANDAS.ID_EXECUTANTE, TBL_EXECUTANTES_DEMANDAS.ID_DEMANDA, TBL_DEMANDAS.ID_STATUS, TBL_STATUS.DS_STATUS, COUNT(TBL_DEMANDAS.ID_STATUS) total
				from TBL_EXECUTANTES_DEMANDAS left join TBL_DEMANDAS ON TBL_EXECUTANTES_DEMANDAS.ID_DEMANDA = TBL_DEMANDAS.ID_DEMANDA left join TBL_STATUS on TBL_DEMANDAS.ID_STATUS = TBL_STATUS.ID_STATUS
				WHERE TBL_EXECUTANTES_DEMANDAS.ID_EXECUTANTE = ".$_SESSION['ID_USUARIO']." GROUP BY TBL_DEMANDAS.ID_STATUS";
				$lb_grafico4 = "";
				$dados_grafico4 = "";
				$bkgrd_grafico4 = "";
				$query = mysqli_query($con, $sql) or die(mysql_error());	
				$total = mysqli_num_rows($query);
				if($total>0){		
					while($row = mysqli_fetch_array($query)) {   					
						$lb_grafico4 .= '"'. $row['DS_STATUS'].'",';
						$dados_grafico4 .= $row['total'].',';							
						if ($row['ID_STATUS'] == 1){ $bkgrd_grafico4 .= '"#007bff",';	}//Em andamento 
						if ($row['ID_STATUS'] == 2){ $bkgrd_grafico4 .= '"#28a745",' ;	}//concluidas
						if ($row['ID_STATUS'] == 3){ $bkgrd_grafico4 .= '"#dc3545",' ;	}//recusadas
						if ($row['ID_STATUS'] == 4){ $bkgrd_grafico4 .= '"#FFFF99",' ;	}//pausadas
						if ($row['ID_STATUS'] == 5){ $bkgrd_grafico4 .= '"#cccccc",' ;	}//nao iniciadas
						if ($row['ID_STATUS'] == 6){ $bkgrd_grafico4 .= '"#ffc107",' ;	}//aguardando om						
					}				
					$lb_grafico4 = substr($lb_grafico4, 0, strlen($lb_grafico4) - 1) . '';  			  //remove a última virgula e completa sessão "data"
					$dados_grafico4 = substr($dados_grafico4, 0, strlen($dados_grafico4) - 1) . ''; 	  //remove a última virgula e completa sessão "data"	
					$bkgrd_grafico4 = substr($bkgrd_grafico4, 0, strlen($bkgrd_grafico4) - 1) . '';     //remove a última virgula e completa sessão "data"
				}
			?>
			var myPieChart = new Chart(document.getElementById("grafico4"), {
				 type: 'doughnut',
				 data: {
					labels: [<?php echo $lb_grafico4; ?>],
					datasets: [{
					  data: [<?php echo $dados_grafico4; ?>],
					  //backgroundColor: ['#007bff', '#dc3545', '#ffc107', '#28a745', '#9aa8bf', '#c0f7cd', '#ffc107', '#28a745'],
					  backgroundColor: [<?php echo $bkgrd_grafico4; ?>],
					}],
				 },
			});
			
		</script>
	</body>
</html>