<?php	
	include($_SERVER['DOCUMENT_ROOT']."/sgm/menu.php");	
	include($_SERVER['DOCUMENT_ROOT']."/classes/rodape.php");

	if (isset($_GET['y']) && strlen($_GET['y'])>0){	
		$y =  $_GET['y'];
	}else{
		$y = date(Y);
	}
	session_start();
	$_SESSION['caller'] = "/sgm/horaextra";
	mysqli_select_db($con, 'horas_extras');

	function getFullHour($hora) {
	    $seconds = intval($hora); //Converte para inteiro

	    $negative = $seconds < 0; //Verifica se é um valor negativo

	    if ($negative) {
	        $seconds = -$seconds; //Converte o negativo para positivo para poder fazer os calculos
	    }

	    $hours = floor($seconds / 3600);
	    $mins = floor(($seconds - ($hours * 3600)) / 60);
	    $secs = floor($seconds % 60);

	    $sign = $negative ? '-' : ''; //Adiciona o sinal de negativo se necessário

	    return $sign . sprintf('%02d:%02d:%02d', $hours, $mins, $secs);
	}
	function getMonth ($mes){
		switch (date($mes)) {
	        case "01":    $mes = Janeiro;     break;
	        case "02":    $mes = Fevereiro;   break;
	        case "03":    $mes = Março;       break;
	        case "04":    $mes = Abril;       break;
	        case "05":    $mes = Maio;        break;
	        case "06":    $mes = Junho;       break;
	        case "07":    $mes = Julho;       break;
	        case "08":    $mes = Agosto;      break;
	        case "09":    $mes = Setembro;    break;
	        case "10":    $mes = Outubro;     break;
	        case "11":    $mes = Novembro;    break;
	        case "12":    $mes = Dezembro;    break; 
	 }
	 return $mes;
	}
	function getDay ($dia){
		switch (date($dia)) {
	        case "01":    $dia = Domingo;     break;
	        case "02":    $dia = Segunda;   break;
	        case "03":    $dia = Terça;       break;
	        case "04":    $dia = Quarta;       break;
	        case "05":    $dia = Quinta;        break;
	        case "06":    $dia = Sexta;       break;
	        case "07":    $dia = Sábado;       break;
	 }
	 return $dia;
	}
?>
<style type="text/css">
	th{
		text-align: center;
		background-color: #E5E6E7;
	}
	td, tr, th, a{
		text-transform: capitalize;
	}
</style>
<body>	
<div class="container">
	<div class='row' id="conteudo">
		<ul class="nav nav-tabs">
			<li id="" class="active"><a href="visao_ano.php">Visão de ano</a></li>
			<li id="" class=""><a href="visao_mes.php">Visão por mês</a></li>						
			<li id="" class=""><a href="visao_supervisao.php">Visão por supervisão</a></li>	
		</ul>
	</div>
		<br><br>
	<form name="filtroData" action="visao_ano.php">
	<div class="row">
		<div class="col-md-6">
				<label for="y">Ano</label>
				<select id="y" name="y">
					<option selected disabled><?=($y)?></option>
					<option value="2018">2018</option>
					<option value="2019">2019</option>
				</select>
		</div>
	</div>
	<div class="row">
		<div class="col-md-1">
			<input type=submit value="Filtrar">
		</div>
	</div>
	</form>
	<br><br>
	<div class ="row">
		<div class="col-md-9">	
		<div align="center" class="panel-heading" style="text-align:center">
			<i class="fa fa-area-chart"></i> <b>Hora extra por mês - Eletroeletrônica</b>
		</div>
			<!-- GRAFICO3-->
			<canvas id="grafico1" height="150px"></canvas>
		</div>
		<div class="col-md-3">
			<table class="table table-bordered">
				<tr>
					<th>Mês</th>
					<th>Meta</th>
					<th>Realizado</th>
				</tr>
				<?php 
					$sql_meta_HE = "select MONTH(ANO_MES) ANO_MES, SUM(time_to_sec(NR_META_HE)) NR_META_HE from tbl_metas_he WHERE YEAR(ANO_MES) = ".$y." GROUP BY MONTH(ANO_MES)";	
					$query = mysqli_query($con, $sql_meta_HE) or die(mysqli_error($con));
					
					$sql2 = "SELECT MONTH(DT_HE_INICIO) DT_HE_INICIO, SUM(time_to_sec(NR_TEMPO_HE_PAGA+NR_TEMPO_HE_FOLGAVEL)) TEMPO_HE FROM tbl_hora_extra WHERE YEAR(DT_HE_INICIO) = ".$y." GROUP BY MONTH(DT_HE_INICIO)";
					$query2 = mysqli_query($con, $sql2) or die(mysqli_error($con));
						while($row = mysqli_fetch_array($query)) {
						$row2=mysqli_fetch_array($query2); 
						echo "<tr>";  			
						echo "<td>".getMonth($row['ANO_MES']). "</td>";
						echo "<td>".getFullHour($row['NR_META_HE']) . "</td>";
						echo "<td>".getFullHour($row2['TEMPO_HE']) . "</td></tr>";
					}
				?>
			</table>
		</div>
	</div>
	
	<br><br>

	<div class="row">
		<div class="col-md-6">
			<table class="table table-bordered">
				<tr>
					<th colspan="2">Top 10+ Supervisões</th>
				</tr>
				<tr>
					<th>Supervisão</th>
					<th>Total de horas</th>
				</tr>
				<?php 
					$sql_meta_HE = "SELECT SUM(time_to_sec(NR_TEMPO_HE_PAGA+NR_TEMPO_HE_FOLGAVEL)) TEMPO, S.NM_SUPERVISAO
						FROM tbl_hora_extra AS HE 
						INNER JOIN LOCACAO.TBL_SUPERVISOES AS S ON HE.ID_SUPERVISAO = S.ID_SUPERVISAO
						WHERE YEAR(DT_HE_INICIO) = ".$y."
						GROUP BY S.NM_SUPERVISAO ORDER BY TEMPO DESC LIMIT 10";	
					$query = mysqli_query($con, $sql_meta_HE) or die(mysqli_error($con));
						while($row = mysqli_fetch_array($query)) {
						echo "<tr>";  			
						echo "<td>".($row['NM_SUPERVISAO']) . "</td>";
						echo "<td>".getFullHour($row['TEMPO']) . "</td></tr>";
					}
				?>
			</table>
		</div>
		<div class="col-md-6">	
		<div align="center" class="panel-heading" style="text-align:center">
			<i class="fa fa-area-chart"></i> <b>Top 10+ Supervisões</b>
		</div>
			<!-- GRAFICO3-->
			<canvas id="grafico2" height="200px"></canvas>
		</div>
	</div>

	<br><br>

	<div class="row">
		<div class="col-md-6">	
		<div align="center" class="panel-heading" style="text-align:center">
			<i class="fa fa-area-chart"></i> <b>Top 10+ Empregados</b>
		</div>
			<!-- GRAFICO3-->
			<canvas id="grafico3" height="200px"></canvas>
		</div>
		<div class="col-md-6">
			<table class="table table-bordered">
				<tr>
					<th colspan="3">Top 10+ Empregados</th>
				</tr>
				<tr>
					<th>Funcionário</th>
					<th>Supervisão</th>
					<th>Total de horas</th>
				</tr>
				<?php 
					$sql_meta_HE = "SELECT SUM(time_to_sec(NR_TEMPO_HE_PAGA+NR_TEMPO_HE_FOLGAVEL)) TEMPO, LOWER(U.NM_USUARIO) NM_USUARIO, S.NM_SUPERVISAO
						FROM tbl_hora_extra AS HE 
						INNER JOIN USUARIOS.TBL_USUARIOS AS U ON HE.ID_USUARIO = U.ID_USUARIO
						INNER JOIN LOCACAO.TBL_SUPERVISOES AS S ON HE.ID_SUPERVISAO = S.ID_SUPERVISAO
						WHERE YEAR(DT_HE_INICIO) = ".$y."
						GROUP BY HE.ID_USUARIO ORDER BY TEMPO DESC LIMIT 10";	
					$query = mysqli_query($con, $sql_meta_HE) or die(mysqli_error($con));
						while($row = mysqli_fetch_array($query)) {
						echo "<tr>";  			
						echo "<td>".($row['NM_USUARIO']). "</td>";
						echo "<td>".($row['NM_SUPERVISAO']) . "</td>";
						echo "<td>".getFullHour($row['TEMPO']) . "</td></tr>";
					}
				?>
			</table>
		</div>
	</div>

	<br><br>

	<div class="row">
		<div class="col-md-6">
			<table class="table table-bordered">
				<tr>
					<th colspan="2" >Top 10+ Locais</th>
				</tr>
				<tr>
					<th>Local</th>
					<th>Total de horas</th>
				</tr>
				<?php 
					$sql_meta_HE = "SELECT SUM(time_to_sec(NR_TEMPO_HE_PAGA+NR_TEMPO_HE_FOLGAVEL)) TEMPO, L.NM_LOCAL
						FROM tbl_hora_extra AS HE 
						INNER JOIN tbl_local AS L ON HE.ID_LOCAL = L.ID_LOCAL
						WHERE YEAR(DT_HE_INICIO) = ".$y."
						GROUP BY L.NM_LOCAL ORDER BY TEMPO DESC LIMIT 10";	
					$query = mysqli_query($con, $sql_meta_HE) or die(mysqli_error($con));
						while($row = mysqli_fetch_array($query)) {
						echo "<tr>";  			
						echo "<td>".($row['NM_LOCAL']). "</td>";
						echo "<td>".getFullHour($row['TEMPO']) . "</td></tr>";
					}
				?>
			</table>
		</div>
		<div class="col-md-6">	
		<div align="center" class="panel-heading" style="text-align:center">
			<i class="fa fa-area-chart"></i> <b>Top 10+ Locais</b>
		</div>
			<!-- GRAFICO3-->
			<canvas id="grafico4" height="200px"></canvas>
		</div>
	</div>

	<br><br>

	<div class="row">
		<div class="col-md-6">	
		<div align="center" class="panel-heading" style="text-align:center">
			<i class="fa fa-area-chart"></i> <b>Hora extra por mês - Eletroeletrônica</b>
		</div>
			<!-- GRAFICO3-->
			<canvas id="grafico5" height="200px"></canvas>
		</div>
		<div class="col-md-6">
			<table class="table table-bordered">
				<tr>
					<th colspan="2" >Top 10+ Causas</th>
				</tr>
				<tr>
					<th>Causa</th>
					<th>Supervisão</th>
				</tr>
				<?php 
					$sql_meta_HE = "SELECT SUM(time_to_sec(NR_TEMPO_HE_PAGA+NR_TEMPO_HE_FOLGAVEL)) TEMPO, TM.NM_TIPO
						FROM tbl_hora_extra AS HE 
						INNER JOIN tbl_tipo_motivo AS TM ON HE.ID_TP_MOTIVO = TM.ID_TIPO
						WHERE YEAR(DT_HE_INICIO) = ".$y."
						GROUP BY TM.NM_TIPO ORDER BY TEMPO DESC LIMIT 10";	
					$query = mysqli_query($con, $sql_meta_HE) or die(mysqli_error($con));
						while($row = mysqli_fetch_array($query)) {
						echo "<tr>";  			
						echo "<td>".($row['NM_TIPO']). "</td>";
						echo "<td>".getFullHour($row['TEMPO']) . "</td></tr>";
					}
				?>
			</table>
		</div>
	</div>

	<br><br>

	<div class="row">	
		<div class="col-md-3">
			<table class="table table-bordered">
				<tr>
					<th>Dia da Semana</th>
					<th>Tempo</th>
				</tr>
				<?php 
					$sql_hr_dia = "SELECT DAYOFWEEK(DT_HE_INICIO) DIA, SUM(TIME_TO_SEC(NR_TEMPO_HE_FOLGAVEL+NR_TEMPO_HE_PAGA)) TEMPO FROM tbl_hora_extra WHERE YEAR(DT_HE_INICIO) = ".$y." group by DAYNAME(DT_HE_INICIO) ORDER BY DAYOFWEEK(DT_HE_INICIO)";	
					$query = mysqli_query($con, $sql_hr_dia) or die(mysqli_error($con));	
					$total = mysqli_num_rows($query);
						while($row = mysqli_fetch_array($query)) {
						$row2=mysqli_fetch_array($query2); 
						echo "<tr>";  			
						echo "<td>".getDay($row['DIA']). "</td>";
						echo "<td>".getFullHour($row['TEMPO']) . "</td></tr>";
					}
				?>
			</table>

		</div>
		<div class="col-md-9">
		<div align="center" class="panel-heading" style="text-align:center">
			<i class="fa fa-area-chart"></i> <b>Hora extra por dia da semana</b>
		</div>
			<!-- GRAFICO3-->
			<canvas id="grafico6" height="90px"></canvas>
		</div>
	</div>

	<br><br>
<script type="text/javascript">
{	<?php
		$sql_gr11 = "select MONTH(ANO_MES) ANO_MES, SUM(time_to_sec(NR_META_HE))/60/60 NR_META_HE from tbl_metas_he WHERE YEAR(ANO_MES) = ".$y." GROUP BY MONTH(ANO_MES)";	
		$query = mysqli_query($con, $sql_gr11) or die(mysqli_error($con));	
		$total = mysqli_num_rows($query);

		if($total>0){
			$meses = array('-',0,0,0,0,0,0,0,0,0,0,0,0);		
			while($row = mysqli_fetch_array($query)) {   			
				$mes[$row['ANO_MES']] = $row['NR_META_HE'];
			}
			
			$dados_grafico1 = '';
			// for($x=1; $x<13; $x++){
				$dados_grafico1 .= $mes['1'].',';
				$dados_grafico1 .= $mes['2'].',';
				$dados_grafico1 .= $mes['3'].',';
				$dados_grafico1 .= $mes['4'].',';
				$dados_grafico1 .= $mes['5'].',';
				$dados_grafico1 .= $mes['6'].',';
				$dados_grafico1 .= $mes['7'].',';
				$dados_grafico1 .= $mes['8'].',';
				$dados_grafico1 .= $mes['9'].',';
				$dados_grafico1 .= $mes['10'].',';
				$dados_grafico1 .= $mes['11'].',';
				$dados_grafico1 .= $mes['12'].',';
			// }
			$dados_grafico1 = substr($dados_grafico1, 0, strlen($dados_grafico1) - 1) . '';  //remove a última virgula e completa sessão "data"
		}else{
			$dados_grafico1 = '0,0,0,0,0,0,0,0,0,0,0,0';
		}

			$sql_gr12 = "SELECT MONTH(DT_HE_INICIO) DT_HE_INICIO, SUM(time_to_sec(NR_TEMPO_HE_PAGA+NR_TEMPO_HE_FOLGAVEL))/60/60 TEMPO_HE FROM tbl_hora_extra WHERE YEAR(DT_HE_INICIO) = ".$y." GROUP BY MONTH(DT_HE_INICIO)";	
			$query = mysqli_query($con, $sql_gr12) or die(mysql_error());	
			$total = mysqli_num_rows($query);
			
			if($total>0){
				$meses = array('-',0,0,0,0,0,0,0,0,0,0,0,0);		
				while($row = mysqli_fetch_array($query)) {   			
					$mes[$row['DT_HE_INICIO']] = $row['TEMPO_HE'];
				}
				
				$dados_grafico12 = '';
				// for($x=1; $x<13; $x++){
					$dados_grafico12 .= $mes['1'].',';
					$dados_grafico12 .= $mes['2'].',';
					$dados_grafico12 .= $mes['3'].',';
					$dados_grafico12 .= $mes['4'].',';
					$dados_grafico12 .= $mes['5'].',';
					$dados_grafico12 .= $mes['6'].',';
					$dados_grafico12 .= $mes['7'].',';
					$dados_grafico12 .= $mes['8'].',';
					$dados_grafico12 .= $mes['9'].',';
					$dados_grafico12 .= $mes['10'].',';
					$dados_grafico12 .= $mes['11'].',';
					$dados_grafico12 .= $mes['12'].',';
				// }
				$dados_grafico12 = substr($dados_grafico12, 0, strlen($dados_grafico12) - 1) . '';  //remove a última virgula e completa sessão "data"
				// echo $dados_grafico12;
			}else{
				$dados_grafico12 = '0,0,0,0,0,0,0,0,0,0,0,0';
			}	
		?>
		var myLineChart = new Chart(document.getElementById("grafico1"), {
		  type: 'line',
		  data: {
			labels: ["Jan", "Fev", "Mar", "Abr", "Mai", "Jun", "Jul", "Ago", "Set", "Out", "Nov", "Dez"],
			datasets: [{
			  label: "Meta",
			  lineTension: 0.3,
			  backgroundColor: "#BB133E",
			  borderColor: "#BB133E",
			  pointRadius: 5,
			  fill: false,
			  pointBackgroundColor: "#BB133E",
			  pointBorderColor: "#ECA0B3",
			  pointHoverRadius: 3,
			  pointHoverBackgroundColor: "#BB133E",
			  pointHitRadius: 20,
			  pointBorderWidth: 2,
			  data: [ <?= $dados_grafico1 ?>], 
			},
			{
			  label: "Realizado",
			  lineTension: 0.3,
			  backgroundColor: "#3D7EDB",
			  borderColor: "#3D7EDB",
			  pointRadius: 5,
			  pointBackgroundColor: "#3D7EDB",
			  pointBorderColor: "#B8CDE7",
			  pointHoverRadius: 3,
  			  fill: false,
			  pointHoverBackgroundColor: "#3D7EDB",
			  pointHitRadius: 20,
			  pointBorderWidth: 2,
			  data: [ <?= $dados_grafico12 ?> ],
			}
			]},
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
			  display: true
			}
		  }
		});	
}

{	<?php
		$sql_gr2 = "SELECT SUM(time_to_sec(NR_TEMPO_HE_PAGA+NR_TEMPO_HE_FOLGAVEL))/60/60 TEMPO, S.NM_SIGLA_SUPERVISAO
			FROM tbl_hora_extra AS HE 
			INNER JOIN LOCACAO.TBL_SUPERVISOES AS S ON HE.ID_SUPERVISAO = S.ID_SUPERVISAO
			WHERE YEAR(DT_HE_INICIO) = ".$y."
			GROUP BY S.NM_SIGLA_SUPERVISAO ORDER BY TEMPO DESC LIMIT 10";	
		$query = mysqli_query($con, $sql_gr2) or die(mysqli_error($con));	
		$total = mysqli_num_rows($query);

			$dados_grafico2 = '';
			$labels_grafico2 = '';
		if($total>0){
			while($row = mysqli_fetch_array($query)) {
				$dados_grafico2 .= $row['TEMPO'].',';
				$labels_grafico2 .= '"'.$row['NM_SIGLA_SUPERVISAO'].'",';
			}

			$dados_grafico2 = substr($dados_grafico2, 0, strlen($dados_grafico2) - 1) . '';  //remove a última virgula e completa sessão "data"
			$labels_grafico2 = substr($labels_grafico2, 0, strlen($labels_grafico2) - 1) . '';  //remove a última virgula e completa sessão "data"
		}else{
			$dados_grafico2 = '0,0,0,0,0,0,0,0,0,0,0,0';
		}
		?>
		var myLineChart = new Chart(document.getElementById("grafico2"), {
		  type: 'bar',
		  data: {
			labels: [<?=$labels_grafico2?>],
			datasets: [{
			  label: "Tempo",
			  lineTension: 0.3,
			  backgroundColor: "#007E7A",
			  pointRadius: 5,
			  fill: false,
			  pointHoverRadius: 5,
			  pointHitRadius: 20,
			  pointBorderWidth: 2,
			  data: [ <?= $dados_grafico2 ?>], 
			},
			]},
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
}

{	<?php
		$sql_gr3 = "SELECT SUM(time_to_sec(NR_TEMPO_HE_PAGA+NR_TEMPO_HE_FOLGAVEL))/60/60 TEMPO, (U.NM_USUARIO), S.NM_SUPERVISAO
			FROM tbl_hora_extra AS HE 
			INNER JOIN USUARIOS.TBL_USUARIOS AS U ON HE.ID_USUARIO = U.ID_USUARIO
			INNER JOIN LOCACAO.TBL_SUPERVISOES AS S ON HE.ID_SUPERVISAO = S.ID_SUPERVISAO
			WHERE YEAR(DT_HE_INICIO) = ".$y."
			GROUP BY HE.ID_USUARIO ORDER BY TEMPO DESC LIMIT 10";	
		$query = mysqli_query($con, $sql_gr3) or die(mysqli_error($con));	
		$total = mysqli_num_rows($query);

			$dados_grafico3 = '';
			$labels_grafico3 = '';
		if($total>0){
			while($row = mysqli_fetch_array($query)) {
				
				$pos = strpos($row['NM_USUARIO']," ");
				if ($pos > 0){
					$nome = substr($row['NM_USUARIO'],0, $pos);
				}else{
					$nome = $row['NM_USUARIO'];
				}

				$dados_grafico3 .= $row['TEMPO'].',';
				$labels_grafico3 .= '"'.$nome.'",';
			}

			$dados_grafico3 = substr($dados_grafico3, 0, strlen($dados_grafico3) - 1) . '';  //remove a última virgula e completa sessão "data"
			$labels_grafico3 = substr($labels_grafico3, 0, strlen($labels_grafico3) - 1) . '';  //remove a última virgula e completa sessão "data"
		}else{
			$dados_grafico3 = '0,0,0,0,0,0,0,0,0,0,0,0';
		}
		?>
		var myLineChart = new Chart(document.getElementById("grafico3"), {
		  type: 'bar',
		  data: {
			labels: [<?=$labels_grafico3?>],
			datasets: [{
			  label: "Tempo",
			  lineTension: 0.3,
			  backgroundColor: "#007E7A",
			  pointRadius: 5,
			  fill: false,
			  pointHoverRadius: 5,
			  pointHitRadius: 20,
			  pointBorderWidth: 2,
			  data: [ <?= $dados_grafico3 ?>], 
			},
			]},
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
}

{	<?php
		$sql_gr4 = "SELECT SUM(time_to_sec(NR_TEMPO_HE_PAGA+NR_TEMPO_HE_FOLGAVEL)/60/60) TEMPO, L.NM_LOCAL
					FROM tbl_hora_extra AS HE 
					INNER JOIN tbl_local AS L ON HE.ID_LOCAL = L.ID_LOCAL
					WHERE YEAR(DT_HE_INICIO) = ".$y."
					GROUP BY L.NM_LOCAL ORDER BY TEMPO DESC LIMIT 10";	
		$query = mysqli_query($con, $sql_gr4) or die(mysqli_error($con));	
		$total = mysqli_num_rows($query);

			$dados_grafico4 = '';
			$labels_grafico4 = '';
		if($total>0){
			while($row = mysqli_fetch_array($query)) {
				

				$dados_grafico4 .= $row['TEMPO'].',';
				$labels_grafico4 .= '"'.$row['NM_LOCAL'].'",';
			}

			$dados_grafico4 = substr($dados_grafico4, 0, strlen($dados_grafico4) - 1) . '';  //remove a última virgula e completa sessão "data"
			$labels_grafico4 = substr($labels_grafico4, 0, strlen($labels_grafico4) - 1) . '';  //remove a última virgula e completa sessão "data"
		}else{
			$dados_grafico4 = '0,0,0,0,0,0,0,0,0,0,0,0';
		}
		?>
		var myLineChart = new Chart(document.getElementById("grafico4"), {
		  type: 'bar',
		  data: {
			labels: [<?=$labels_grafico4?>],
			datasets: [{
			  label: "Tempo",
			  lineTension: 0.3,
			  backgroundColor: "#007E7A",
			  pointRadius: 5,
			  fill: false,
			  pointHoverRadius: 5,
			  pointHitRadius: 20,
			  pointBorderWidth: 2,
			  data: [ <?= $dados_grafico4 ?>], 
			},
			]},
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
}

{	<?php
		$sql_gr4 = "SELECT SUM(time_to_sec(NR_TEMPO_HE_PAGA+NR_TEMPO_HE_FOLGAVEL))/60/60 TEMPO, TM.NM_TIPO
						FROM tbl_hora_extra AS HE 
						INNER JOIN tbl_tipo_motivo AS TM ON HE.ID_TP_MOTIVO = TM.ID_TIPO
						WHERE YEAR(DT_HE_INICIO) = ".$y."
						GROUP BY TM.NM_TIPO ORDER BY TEMPO DESC LIMIT 10";	
		$query = mysqli_query($con, $sql_gr4) or die(mysqli_error($con));	
		$total = mysqli_num_rows($query);

			$dados_grafico4 = '';
			$labels_grafico4 = '';
		if($total>0){
			while($row = mysqli_fetch_array($query)) {
				

				$dados_grafico4 .= $row['TEMPO'].',';
				$labels_grafico4 .= '"'.$row['NM_TIPO'].'",';
			}

			$dados_grafico4 = substr($dados_grafico4, 0, strlen($dados_grafico4) - 1) . '';  //remove a última virgula e completa sessão "data"
			$labels_grafico4 = substr($labels_grafico4, 0, strlen($labels_grafico4) - 1) . '';  //remove a última virgula e completa sessão "data"
		}else{
			$dados_grafico4 = '0,0,0,0,0,0,0,0,0,0,0,0';
		}
		?>
		var myLineChart = new Chart(document.getElementById("grafico5"), {
		  type: 'bar',
		  data: {
			labels: [<?=$labels_grafico4?>],
			datasets: [{
			  label: "Tempo",
			  lineTension: 0.3,
			  backgroundColor: "#007E7A",
			  pointRadius: 5,
			  fill: false,
			  pointHoverRadius: 5,
			  pointHitRadius: 20,
			  pointBorderWidth: 2,
			  data: [ <?= $dados_grafico4 ?>], 
			},
			]},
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
}

{	<?php
		$sql_hr_dia = "SELECT DAYOFWEEK(DT_HE_INICIO) DIA, SUM(TIME_TO_SEC(NR_TEMPO_HE_FOLGAVEL+NR_TEMPO_HE_PAGA))/60/60 TEMPO FROM tbl_hora_extra WHERE YEAR(DT_HE_INICIO) = ".$y." group by DAYOFWEEK(DT_HE_INICIO) ORDER BY DAYOFWEEK(DT_HE_INICIO)";	
		$query = mysqli_query($con, $sql_hr_dia) or die(mysqli_error($con));	
		$total = mysqli_num_rows($query);

		if($total>0){
			while($row = mysqli_fetch_array($query)) {   			
				$diaDaSemana[$row['DIA']] = $row['TEMPO'];
			}
			$dados_grafico5 = '';
				$dados_grafico5 .= $diaDaSemana['1'].',';
				$dados_grafico5 .= $diaDaSemana['2'].',';
				$dados_grafico5 .= $diaDaSemana['3'].',';
				$dados_grafico5 .= $diaDaSemana['4'].',';
				$dados_grafico5 .= $diaDaSemana['5'].',';
				$dados_grafico5 .= $diaDaSemana['6'].',';
				$dados_grafico5 .= $diaDaSemana['7'].',';
			$dados_grafico5 = substr($dados_grafico5, 0, strlen($dados_grafico5) - 1) . '';  //remove a última virgula e completa sessão "data"
		}else{
			$dados_grafico5 = '0,0,0,0,0,0,0,0,0,0,0,0';
		}

		?>
		var myLineChart = new Chart(document.getElementById("grafico6"), {
		  type: 'bar',
		  data: {
			labels: ["Domingo", "Segunda", "Terça", "Quarta", "Quinta", "Sexta", "Sábado"],
			datasets: [{
			  label: "Tempo",
			  lineTension: 0.3,
			  backgroundColor: "#007E7A",
			  pointRadius: 5,
			  fill: false,
			  pointHoverRadius: 5,
			  pointHitRadius: 20,
			  pointBorderWidth: 2,
			  data: [ <?= $dados_grafico5 ?>], 
			},
			]},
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
}
</script>
</div>