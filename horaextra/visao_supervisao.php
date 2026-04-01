<?php	
	include($_SERVER['DOCUMENT_ROOT']."/sgm/menu.php");	
	include($_SERVER['DOCUMENT_ROOT']."/classes/rodape.php");

	if (isset($_GET['s']) && strlen($_GET['s'])>0){	
		$s =  $_GET['s'];
	}else{
		$s = $_SESSION['ID_SUPERVISAO'];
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

	function getSupervisao ($s){
		switch ($s) {
	        case "3":    $s = Vitória;     break;
	        case "5":    $s = Colatina;   break;
	        case "6":    $s = 'Conselheiro Pena';       break;
	        case "7":    $s = "Governador Valadares";       break;
	        case "8":    $s = "Mário Carvalho";        break;
	        case "9":    $s = Drummond;       break;
	        case "10":    $s = "Santa Bárbara";       break;
	        case "11":    $s = Funil;       break;
	        case "1":    $s = Bordo;       break;
	        case "2":    $s = "Tecnologia Operacional";       break;
	        case "30":    $s = Confiabilidade;       break;
	        case "12":    $s = "PCM Eletro";       break;
	 	}
		 return $s; 	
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
	<div class='conteudo' id="conteudo">
		<ul class="nav nav-tabs">
			<li id="" class=""><a href="visao_ano.php">Visão de ano</a></li>
			<li id="" class=""><a href="visao_mes.php">Visão por mês</a></li>						
			<li id="" class="active"><a href="visao_supervisao.php">Visão por supervisão</a></li>	
		</ul>
	</div>
	
	<br><br>
	<form name="filtroData" action="visao_supervisao.php">
	<div class="row">
		<div class="col-md-6">
				<label for="s">Supervisão</label>
				<select id="s" name="s">
					<option selected disabled><?=getSupervisao($s)?></option>
					<option value="3">Vitória</option>
					<option value="5">Colatina</option>
					<option value="6">Conselheiro Pena</option>
					<option value="7">Governador Valadares</option> 
					<option value="8">Mário Carvalho</option>
					<option value="9">Drummond</option>
					<option value="10">Santa Bárbara</option>
					<option value="11">Funil</option>
					<option value="1">Bordo</option>
					<option value="2">Tecnologia Operacional</option>
					<option value="30">Confiabilidade</option>
					<option value="12">PCM Eletro</option>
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
		<div class="col-md-7">	
		<div align="center" class="panel-heading" style="text-align:center">
			<i class="fa fa-area-chart"></i> <b>Hora extra por funcionário - <?= getSupervisao($s)?></b>
		</div>
			<!-- GRAFICO3-->
			<canvas id="grafico1" height="150px"></canvas>
		</div>
		<div class="col-md-5">
			<table class="table">
				<tr>
					<th colspan="2">Funcionários com mais HE - <?= getSupervisao($s)?></th>
				</tr>
				<tr>
					<th>Nome</th>
					<th>Total Realizado</th>
				</tr>
				<?php 
					$sql_funcionarios = "SELECT SUM(time_to_sec(NR_TEMPO_HE_PAGA+NR_TEMPO_HE_FOLGAVEL)) TEMPO_HE, LOWER(U.NM_USUARIO) NM_USUARIO, S.NM_SUPERVISAO
						FROM tbl_hora_extra AS HE
						INNER JOIN USUARIOS.TBL_USUARIOS AS U ON U.ID_USUARIO = HE.ID_USUARIO
						INNER JOIN LOCACAO.TBL_SUPERVISOES AS S ON S.ID_SUPERVISAO = HE.ID_SUPERVISAO
						WHERE HE.ID_SUPERVISAO = ".$s." GROUP BY U.NM_USUARIO ORDER BY TEMPO_HE DESC LIMIT 10";
					$query = mysqli_query($con, $sql_funcionarios) or die(mysqli_error($con));
						while($row = mysqli_fetch_array($query)) {
						echo "<tr>";  			
						echo "<td>".($row['NM_USUARIO']). "</td>";
						echo "<td>".getFullHour($row['TEMPO_HE']) . "</td></tr>";
					}
				?>
			</table>
		</div>
	</div>

	<br><br>

	<div class="row">
		<div class="col-md-4">
			<table class="table table-bordered">
				<tr>
					<th>Mês</th>
					<th>Meta</th>
					<th>Realizado</th>
				</tr>
				<?php 
					$sql_meta_HE = "select MONTH(ANO_MES) ANO_MES, SUM(time_to_sec(NR_META_HE)) NR_META_HE from tbl_metas_he WHERE ID_SUPERVISAO = ".$s." GROUP BY MONTH(ANO_MES)";	
					$query = mysqli_query($con, $sql_meta_HE) or die(mysqli_error($con));
					$sql_realizado_HE = "SELECT MONTH(DT_HE_INICIO) DT_HE_INICIO, SUM(time_to_sec(NR_TEMPO_HE_PAGA+NR_TEMPO_HE_FOLGAVEL)) TEMPO_HE FROM tbl_hora_extra WHERE ID_SUPERVISAO = ".$s." GROUP BY MONTH(DT_HE_INICIO)";
					$query2 = mysqli_query($con, $sql_realizado_HE) or die(mysqli_error($con));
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
		<div class="col-md-8">	
		<div align="center" class="panel-heading" style="text-align:center">
			<i class="fa fa-area-chart"></i> <b>Hora extra no ano - <?= getSupervisao($s)?></b>
		</div>
			<!-- GRAFICO3-->
			<canvas id="grafico2" height="180px"></canvas>
		</div>
	</div>
	<br><br>
	<div class="row">
		<div class="col-md-8">	
		<div align="center" class="panel-heading" style="text-align:center">
			<i class="fa fa-area-chart"></i> <b>Hora extra por local - <?= getSupervisao($s)?></b>
		</div>
			<!-- GRAFICO3-->
			<canvas id="grafico3" height="120px"></canvas>
		</div>
		<div class="col-md-4">
			<table class="table table-bordered">
				<tr>
					<th>Local</th>
					<th>Tempo</th>
				</tr>
				<?php 
					$sql_meta_HE = "SELECT SUM(time_to_sec(NR_TEMPO_HE_PAGA+NR_TEMPO_HE_FOLGAVEL)) TEMPO_HE, L.NM_LOCAL 
						FROM tbl_hora_extra AS HE
						INNER JOIN tbl_local AS L ON HE.ID_LOCAL = L.ID_LOCAL
						WHERE HE.ID_SUPERVISAO = ".$s."
						GROUP BY L.ID_LOCAL ORDER BY TEMPO_HE DESC LIMIT 10";	
					$query = mysqli_query($con, $sql_meta_HE) or die(mysqli_error($con));
						while($row = mysqli_fetch_array($query)) {
						echo "<tr>";  			
						echo "<td>".$row['NM_LOCAL']. "</td>";
						echo "<td>".getFullHour($row['TEMPO_HE']) . "</td></tr>";
					}
				?>
			</table>
		</div>
	</div>	
	<br><br>
	<div class="row">
		<div class="col-md-4">
			<table class="table table-bordered">
				<tr>
					<th>Local</th>
					<th>Tempo</th>
				</tr>
				<?php 
					$sql_meta_HE = "SELECT DAYOFWEEK(DT_HE_INICIO) DIA, SUM(TIME_TO_SEC(NR_TEMPO_HE_FOLGAVEL+NR_TEMPO_HE_PAGA)) TEMPO FROM tbl_hora_extra WHERE ID_SUPERVISAO = ".$s." group by DAYOFWEEK(DT_HE_INICIO) ORDER BY DAYOFWEEK(DT_HE_INICIO)";	
					$query = mysqli_query($con, $sql_meta_HE) or die(mysqli_error($con));
						while($row = mysqli_fetch_array($query)) {
						echo "<tr>";  			
						echo "<td>".getDay($row['DIA']). "</td>";
						echo "<td>".getFullHour($row['TEMPO']) . "</td></tr>";
					}
				?>
			</table>
		</div>
		<div class="col-md-8">	
		<div align="center" class="panel-heading" style="text-align:center">
			<i class="fa fa-area-chart"></i> <b>Hora extra por dia da semana - <?= getSupervisao($s)?></b>
		</div>
			<!-- GRAFICO3-->
			<canvas id="grafico4" height="120px"></canvas>
		</div>
	</div>	
	<br><br>
	<div class="row">
		<div class="col-md-8">	
		<div align="center" class="panel-heading" style="text-align:center">
			<i class="fa fa-area-chart"></i> <b>Hora extra por local - <?= getSupervisao($s)?></b>
		</div>
			<!-- GRAFICO3-->
			<canvas id="grafico5" height="180px"></canvas>
		</div>
		<div class="col-md-4">
			<table class="table table-bordered">
				<tr>
					<th colspan="2">Top 10+ Causas - <?=getSupervisao($s)?></th>
				</tr>
				<tr>
					<th>Causa</th>
					<th>Tempo</th>
				</tr>
				<?php 
					$sql_hr_dia = "SELECT SUM(time_to_sec(NR_TEMPO_HE_PAGA+NR_TEMPO_HE_FOLGAVEL)) TEMPO_HE, TM.NM_TIPO
						FROM tbl_hora_extra AS HE
						INNER JOIN tbl_tipo_motivo AS TM ON HE.ID_TP_MOTIVO = TM.ID_TIPO
						WHERE ID_SUPERVISAO = ".$s." GROUP BY HE.ID_TP_MOTIVO ORDER BY TEMPO_HE DESC LIMIT 10";	
					$query = mysqli_query($con, $sql_hr_dia) or die(mysqli_error($con));	
					$total = mysqli_num_rows($query);
						while($row = mysqli_fetch_array($query)) {
						$row2=mysqli_fetch_array($query2); 
						echo "<tr>";  			
						echo "<td>".($row['NM_TIPO']). "</td>";
						echo "<td>".getFullHour($row['TEMPO_HE']) . "</td></tr>";
					}
				?>
			</table>
		</div>
	</div>	
	<br><br>
<script type="text/javascript">
	<?php
		$sql_meta_HE = "SELECT SUM(time_to_sec(NR_TEMPO_HE_PAGA+NR_TEMPO_HE_FOLGAVEL))/60/60 TEMPO_HE, U.NM_USUARIO, S.NM_SUPERVISAO
						FROM tbl_hora_extra AS HE
						INNER JOIN USUARIOS.TBL_USUARIOS AS U ON U.ID_USUARIO = HE.ID_USUARIO
						INNER JOIN LOCACAO.TBL_SUPERVISOES AS S ON S.ID_SUPERVISAO = HE.ID_SUPERVISAO
						WHERE HE.ID_SUPERVISAO = ".$s." GROUP BY U.NM_USUARIO ORDER BY TEMPO_HE DESC LIMIT 10";	
		$query = mysqli_query($con, $sql_meta_HE) or die(mysqli_error($con));	
		$total = mysqli_num_rows($query);

		$dados_grafico1 = '';
		if($total>0){
			while($row = mysqli_fetch_array($query)) { 
				$pos = strpos($row['NM_USUARIO']," ");
					if ($pos > 0){
						$nome = substr($row['NM_USUARIO'],0, $pos);
					}else{
						$nome = $row['NM_USUARIO'];
					}
					
				$lb_grafico1 .= '"'. $nome.'",';
				$dados_grafico1 .= $row['TEMPO_HE'].',';

			}
				
			// }
			$dados_grafico1 = substr($dados_grafico1, 0, strlen($dados_grafico1) - 1) . '';  //remove a última virgula e completa sessão "data"
		}else{
			$dados_grafico1 = '0,0,0,0,0,0,0,0,0,0,0,0';
		}
		?>
		var myLineChart = new Chart(document.getElementById("grafico1"), {
		  type: 'line',
		  data: {
			labels: [<?=$lb_grafico1?>],
			datasets: [{
			  label: "Tempo",
			  lineTension: 0.3,
			  backgroundColor: "#69BE28",
			  borderColor: "#69BE28",
			  pointRadius: 5,
			  fill: false,
			  pointBackgroundColor: "#69BE28",
			  pointBorderColor: "#C9E6B3",
			  pointHoverRadius: 5,
			  pointHoverBackgroundColor: "#69BE28",
			  pointHitRadius: 20,
			  pointBorderWidth: 2,
			  data: [ <?= $dados_grafico1 ?>], 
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

	<?php
		$sql_meta_HE = "select MONTH(ANO_MES) ANO_MES, SUM(time_to_sec(NR_META_HE))/60/60 NR_META_HE from tbl_metas_he WHERE ID_SUPERVISAO = ".$s." GROUP BY MONTH(ANO_MES)";	
		$query = mysqli_query($con, $sql_meta_HE) or die(mysqli_error($con));	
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

			$sql2 = "SELECT MONTH(DT_HE_INICIO) DT_HE_INICIO, SUM(time_to_sec(NR_TEMPO_HE_PAGA+NR_TEMPO_HE_FOLGAVEL))/60/60 TEMPO_HE FROM tbl_hora_extra WHERE ID_SUPERVISAO = ".$s." GROUP BY MONTH(DT_HE_INICIO)";	
			$query = mysqli_query($con, $sql2) or die(mysql_error());	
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
		var myLineChart = new Chart(document.getElementById("grafico2"), {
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
			  pointHoverRadius: 5,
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
			  pointHoverRadius: 5,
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

	<?php
		$sql_meta_HE = "SELECT SUM(time_to_sec(NR_TEMPO_HE_PAGA+NR_TEMPO_HE_FOLGAVEL))/60/60 TEMPO_HE, L.NM_LOCAL 
		FROM tbl_hora_extra AS HE
		INNER JOIN tbl_local AS L ON HE.ID_LOCAL = L.ID_LOCAL
		WHERE HE.ID_SUPERVISAO = ".$s."
		GROUP BY L.ID_LOCAL ORDER BY TEMPO_HE DESC LIMIT 10";	
		$query = mysqli_query($con, $sql_meta_HE) or die(mysqli_error($con));	
		$total = mysqli_num_rows($query);

		$dados_grafico1 = '';
		if($total>0){
			while($row = mysqli_fetch_array($query)) { 
				$lb_grafico3 .= '"'. $row['NM_LOCAL'].'",';
				$dados_grafico1 .= $row['TEMPO_HE'].',';
			}
				
			// }
			$dados_grafico1 = substr($dados_grafico1, 0, strlen($dados_grafico1) - 1) . '';  //remove a última virgula e completa sessão "data"
		}else{
			$dados_grafico1 = '0,0,0,0,0,0,0,0,0,0,0,0';
		}
		?>
		var myLineChart = new Chart(document.getElementById("grafico3"), {
		  type: 'bar',
		  data: {
			labels: [<?=$lb_grafico3?>],
			datasets: [{
			  label: "Tempo",
			  lineTension: 0.3,
			  backgroundColor: "#007E7A",
			  pointRadius: 5,
			  fill: false,
			  pointHoverRadius: 5,
			  pointHitRadius: 20,
			  pointBorderWidth: 2,
			  data: [ <?= $dados_grafico1 ?>], 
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
	
	<?php
		$sql = "SELECT DAYOFWEEK(DT_HE_INICIO) DIA, SUM(TIME_TO_SEC(NR_TEMPO_HE_FOLGAVEL+NR_TEMPO_HE_PAGA))/60/60 TEMPO FROM tbl_hora_extra WHERE ID_SUPERVISAO = ".$s." group by DAYOFWEEK(DT_HE_INICIO) ORDER BY DAYOFWEEK(DT_HE_INICIO)";		
		$query = mysqli_query($con, $sql) or die(mysqli_error($con));	
		$total = mysqli_num_rows($query);

		$dados_grafico1 = '';
		if($total>0){
			while($row = mysqli_fetch_array($query)) {   			
				$diaDaSemana[$row['DIA']] = $row['TEMPO'];
			}
			
			$dados_grafico1 = '';
			// for($x=1; $x<13; $x++){
				$dados_grafico1 .= $diaDaSemana['1'].',';
				$dados_grafico1 .= $diaDaSemana['2'].',';
				$dados_grafico1 .= $diaDaSemana['3'].',';
				$dados_grafico1 .= $diaDaSemana['4'].',';
				$dados_grafico1 .= $diaDaSemana['5'].',';
				$dados_grafico1 .= $diaDaSemana['6'].',';
				$dados_grafico1 .= $diaDaSemana['7'].',';
			// }
			$dados_grafico1 = substr($dados_grafico1, 0, strlen($dados_grafico1) - 1) . '';  //remove a última virgula e completa sessão "data"
		}else{
			$dados_grafico1 = '0,0,0,0,0,0,0,0,0,0,0,0';
		}
		?>
		var myLineChart = new Chart(document.getElementById("grafico4"), {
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
			  data: [ <?= $dados_grafico1 ?>], 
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

	<?php
		$sql = "SELECT SUM(time_to_sec(NR_TEMPO_HE_PAGA+NR_TEMPO_HE_FOLGAVEL))/60/60 TEMPO_HE, TM.NM_TIPO
				FROM tbl_hora_extra AS HE
				INNER JOIN tbl_tipo_motivo AS TM ON HE.ID_TP_MOTIVO = TM.ID_TIPO
				WHERE ID_SUPERVISAO = ".$s." GROUP BY HE.ID_TP_MOTIVO ORDER BY TEMPO_HE DESC LIMIT 10";		
		$query = mysqli_query($con, $sql) or die(mysqli_error($con));	
		$total = mysqli_num_rows($query);

		$dados_grafico1 = '';
		if($total>0){
		while($row = mysqli_fetch_array($query)) { 
			$lb_grafico5 .= '"'. $row['NM_TIPO'].'",';
			$dados_grafico1 .= $row['TEMPO_HE'].',';
		}
			// }
			$dados_grafico1 = substr($dados_grafico1, 0, strlen($dados_grafico1) - 1) . '';  //remove a última virgula e completa sessão "data"
		}else{
			$dados_grafico1 = '0,0,0,0,0,0,0,0,0,0,0,0';
		}
		?>
		var myLineChart = new Chart(document.getElementById("grafico5"), {
		  type: 'bar',
		  data: {
			labels: [<?=$lb_grafico5?>],
			datasets: [{
			  label: "Tempo",
			  lineTension: 0.3,
			  backgroundColor: "#007E7A",
			  pointRadius: 5,
			  fill: false,
			  pointHoverRadius: 5,
			  pointHitRadius: 20,
			  pointBorderWidth: 2,
			  data: [ <?= $dados_grafico1 ?>], 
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

</script>
</div>
