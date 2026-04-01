<?php	
	include($_SERVER['DOCUMENT_ROOT']."/sgm/menu.php");	
	include($_SERVER['DOCUMENT_ROOT']."/classes/rodape.php");

	if (isset($_GET['m']) && strlen($_GET['m'])>0 && isset($_GET['y']) && strlen($_GET['y'])>0){	
		$m =  $_GET['m'];
		$y =  $_GET['y'];
	}else{
		$m = date(m);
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

	if($m == date(m)){
		$d = (date(j)-1);
		$diasMes = cal_days_in_month(CAL_GREGORIAN, $m, $y);
	}	else {
		$d = cal_days_in_month(CAL_GREGORIAN, $m, $y);
		$diasMes = cal_days_in_month(CAL_GREGORIAN, $m, $y);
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
			<li id="" class=""><a href="visao_ano.php">Visão de ano</a></li>
			<li id="" class="active"><a href="visao_mes.php">Visão por mês</a></li>						
			<li id="" class=""><a href="visao_supervisao.php">Visão por supervisão</a></li>	
		</ul>
	</div>
	<br><br>
	<form name="filtroData" action="visao_mes.php">
	<div class="row">
		<div class="col-md-6">
				<label for="m">Mês</label>
				<select id="m" name="m">
					<option selected disabled ><?=getMonth($m)?></option>
					<option value="01">Janeiro</option>
					<option value="02">Fevereiro</option>
					<option value="03">Março</option>
					<option value="04">Abril</option> 
					<option value="05">Maio</option>
					<option value="06">Junho</option>
					<option value="07">Julho</option>
					<option value="08">Agosto</option>
					<option value="09">Setembro</option>
					<option value="10">Outubro</option>
					<option value="11">Novembro</option>
					<option value="12">Dezembro</option>
				</select>
		</div>
		<div class="col-md-6">
				<label for="y">Ano</label>
				<select id="y" name="y">
					<option selected disabled value="<?=$y?>"><?=($y)?></option>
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
	
	<div class="row">
		<div class="col-md-6">

			<table class="table table-bordered">
				<tr>
					<th colspan="7">Horas do Mês - <?=getMonth($m)?></th>
				</tr>
				<tr>
					<th>Supervisão</th>
					<th>Meta</th>
					<th>Folgado</th>
					<th>A Folgar</th>
					<th>Realizado</th>
					<th>Ritmo</th>
				</tr>
				<?php 
					$sql_meta_HE = "SELECT NR_META_HE, 
					(SELECT SUM(TIME_TO_SEC(NR_TEMPO_HE_FOLGAVEL))*-1 FROM tbl_hora_extra WHERE tbl_metas_he.ID_SUPERVISAO = tbl_hora_extra.ID_SUPERVISAO AND NR_TEMPO_HE_FOLGAVEL < 0 and MONTH(DT_HE_INICIO) = ".$m." AND YEAR(DT_HE_INICIO) = ".$y.") FOLGADO,
					(SELECT SUM(TIME_TO_SEC(NR_TEMPO_HE_FOLGAVEL)) FROM tbl_hora_extra WHERE tbl_metas_he.ID_SUPERVISAO = tbl_hora_extra.ID_SUPERVISAO and MONTH(DT_HE_INICIO) = ".$m." AND YEAR(DT_HE_INICIO) = ".$y.") AFOLGAR,
					(SELECT SUM(TIME_TO_SEC(NR_TEMPO_HE_FOLGAVEL+NR_TEMPO_HE_PAGA)) FROM tbl_hora_extra WHERE tbl_metas_he.ID_SUPERVISAO = tbl_hora_extra.ID_SUPERVISAO and MONTH(DT_HE_INICIO) = ".$m." AND YEAR(DT_HE_INICIO) = ".$y.") REALIZADA,
					(SELECT NM_SUPERVISAO FROM LOCACAO.TBL_SUPERVISOES WHERE tbl_metas_he.ID_SUPERVISAO = LOCACAO.TBL_SUPERVISOES.ID_SUPERVISAO) NM_SUPERVISAO
					FROM tbl_metas_he where MONTH(ANO_MES) = ".$m." AND YEAR(ANO_MES) = ".$y." ";
					$query = mysqli_query($con, $sql_meta_HE) or die(mysqli_error($con));
						while($row = mysqli_fetch_array($query)) {
						$row2=mysqli_fetch_array($query2); 
						echo "<tr>";  			
						echo "<td>".($row['NM_SUPERVISAO']). "</td>";
						echo "<td>".($row['NR_META_HE']) . "</td>";
						echo "<td>".getFullHour($row['FOLGADO']) . "</td>";
						echo "<td>".getFullHour($row['AFOLGAR']) . "</td>";
						echo "<td>".getFullHour($row['REALIZADA']) . "</td>";

						$realizado = ($row['REALIZADA'] / $d)*$diasMes;

						if ($row['NR_META_HE'] > getFullHour($realizado)) {
							echo "<td><font color='#69BE28'>".getFullHour($realizado) . "</font></td></tr>";
						} else {
							echo "<td><font color='#DA4167'>".getFullHour($realizado) . "</font></td></tr>";

						}
					}
				?>
			</table>
		</div>
		<div class="col-md-6">	
		<div align="center" class="panel-heading" style="text-align:center">
			<i class="fa fa-area-chart"></i> <b>Hora extra por mês - <?=getMonth($m)?></b>
		</div>
			<!-- GRAFICO3-->
			<canvas id="grafico2" height="200px"></canvas>
		</div>
	</div>
	
	<br><br>
	
	<div class="row">
		
		<div class="col-md-9">
		<div align="center" class="panel-heading" style="text-align:center">
			<i class="fa fa-area-chart"></i> <b>Hora extra por dia da semana - <?=getMonth($m)?></b>
		</div>
			<!-- GRAFICO3-->
			<canvas id="grafico1" height="90px"></canvas>
		</div>
		<div class="col-md-3">
			<table class="table table-bordered">
				<tr>
					<th>Dia da Semana</th>
					<th>Tempo</th>
				</tr>
				<?php 
					$sql_hr_dia = "SELECT DAYOFWEEK(DT_HE_INICIO) DIA, SUM(TIME_TO_SEC(NR_TEMPO_HE_FOLGAVEL+NR_TEMPO_HE_PAGA)) TEMPO FROM tbl_hora_extra WHERE MONTH(DT_HE_INICIO) = ".$m."  AND YEAR(DT_HE_INICIO) = ".$y." group by DAYNAME(DT_HE_INICIO) ORDER BY DAYOFWEEK(DT_HE_INICIO)";	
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
	</div>
	
	<br><br>
	
	<div class="row">
		<div class="col-md-3">
			<table class="table table-bordered">
				<tr>
					<th>Local</th>
					<th>Tempo</th>
				</tr>
				<?php 
					$sql_hr_dia = "SELECT L.ID_LOCAL, SUM(time_to_sec(NR_TEMPO_HE_PAGA+NR_TEMPO_HE_FOLGAVEL)) TEMPO_HE, L.NM_LOCAL 
						FROM tbl_hora_extra AS HE
						INNER JOIN tbl_local AS L ON HE.ID_LOCAL = L.ID_LOCAL
						WHERE MONTH(DT_HE_INICIO) = ".$m." AND YEAR(DT_HE_INICIO) = ".$y." GROUP BY L.ID_LOCAL ORDER BY TEMPO_HE DESC LIMIT 10";	
					$query = mysqli_query($con, $sql_hr_dia) or die(mysqli_error($con));	
					$total = mysqli_num_rows($query);
						while($row = mysqli_fetch_array($query)) {
						$row2=mysqli_fetch_array($query2); 
						echo "<tr>";  			
						echo "<td>".($row['NM_LOCAL']). "</td>";
						echo "<td>".getFullHour($row['TEMPO_HE']) . "</td></tr>";
					}
				?>
			</table>

		</div>
		<div class="col-md-9">
		<div align="center" class="panel-heading" style="text-align:center">
			<i class="fa fa-area-chart"></i> <b>Hora extra por local - <?=getMonth($m)?></b>
		</div>
			<!-- GRAFICO3-->
			<canvas id="grafico3" height="120px"></canvas>
		</div>
	</div>
	
	<br><br>

	<div class="row">
		<div class="col-md-6">
			<table class="table table-bordered">
				<tr>
					<th colspan="2">Top 10+ Causas - <?=getMonth($m)?></th>
				</tr>
				<tr>
					<th>Causa</th>
					<th>Tempo</th>
				</tr>
				<?php 
					$sql_hr_dia = "SELECT SUM(time_to_sec(NR_TEMPO_HE_PAGA+NR_TEMPO_HE_FOLGAVEL)) TEMPO_HE, TM.NM_TIPO
						FROM tbl_hora_extra AS HE
						INNER JOIN tbl_tipo_motivo AS TM ON HE.ID_TP_MOTIVO = TM.ID_TIPO
						WHERE MONTH(DT_HE_INICIO) = ".$m." AND YEAR(DT_HE_INICIO) = ".$y." GROUP BY HE.ID_TP_MOTIVO ORDER BY TEMPO_HE DESC LIMIT 10";	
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
		<div class="col-md-6">
			<table class="table table-bordered">
				<tr>
					<th colspan="3">Top 10+ Empregados - <?=getMonth($m)?></th>
				</tr>
				<tr>
					<th>Empregado</th>
					<th>Supervisão</th>
					<th>Tempo</th>
				</tr>
				<?php 
					$sql_hr_dia = "SELECT SUM(time_to_sec(NR_TEMPO_HE_PAGA+NR_TEMPO_HE_FOLGAVEL)) TEMPO_HE, LOWER(U.NM_USUARIO) NM_USUARIO, S.NM_SUPERVISAO
						FROM tbl_hora_extra AS HE
						INNER JOIN USUARIOS.TBL_USUARIOS AS U ON U.ID_USUARIO = HE.ID_USUARIO
						INNER JOIN LOCACAO.TBL_SUPERVISOES AS S ON S.ID_SUPERVISAO = HE.ID_SUPERVISAO
						WHERE MONTH(DT_HE_INICIO) = ".$m." AND YEAR(DT_HE_INICIO) = ".$y." GROUP BY U.NM_USUARIO ORDER BY TEMPO_HE DESC LIMIT 10";	
					$query = mysqli_query($con, $sql_hr_dia) or die(mysqli_error($con));	
					$total = mysqli_num_rows($query);
						while($row = mysqli_fetch_array($query)) {
						$row2=mysqli_fetch_array($query2); 
						echo "<tr>";  			
						echo "<td>".($row['NM_USUARIO']). "</td>";
						echo "<td>".($row['NM_SUPERVISAO']). "</td>";
						echo "<td>".getFullHour($row['TEMPO_HE']) . "</td></tr>";
					}
				?>
			</table>
		</div>
	</div>
	
	<br><br>
<script type="text/javascript">
	<?php
		$sql_meta_HE = "SELECT MONTH(ANO_MES) ANO_MES, ID_SUPERVISAO, (time_to_sec(NR_META_HE)/60)/60 NR_META_HE FROM tbl_metas_he WHERE MONTH (ANO_MES) = ".$m." AND YEAR(ANO_MES) = ".$y."";	
		$query = mysqli_query($con, $sql_meta_HE) or die(mysqli_error($con));	
		$total = mysqli_num_rows($query);

		if($total>0){
			while($row = mysqli_fetch_array($query)) {   			
				$supervisao[$row['ID_SUPERVISAO']] = $row['NR_META_HE'];
			}
			
			$dados_grafico1 = '';
				$dados_grafico1 .= $supervisao['3'].',';
				$dados_grafico1 .= $supervisao['5'].',';
				$dados_grafico1 .= $supervisao['6'].',';
				$dados_grafico1 .= $supervisao['7'].',';
				$dados_grafico1 .= $supervisao['8'].',';
				$dados_grafico1 .= $supervisao['9'].',';
				$dados_grafico1 .= $supervisao['10'].',';
				$dados_grafico1 .= $supervisao['11'].',';
				$dados_grafico1 .= $supervisao['1'].',';
				$dados_grafico1 .= $supervisao['2'].',';
				$dados_grafico1 .= $supervisao['30'].',';
				$dados_grafico1 .= $supervisao['12'].',';
			$dados_grafico1 = substr($dados_grafico1, 0, strlen($dados_grafico1) - 1) . '';  //remove a última virgula e completa sessão "data"
		}else{
			$dados_grafico1 = '0,0,0,0,0,0,0,0,0,0,0,0';
		}

			$sql2 = "SELECT ID_SUPERVISAO, SUM(time_to_sec(NR_TEMPO_HE_PAGA+NR_TEMPO_HE_FOLGAVEL))/60/60 TEMPO_HE FROM tbl_hora_extra WHERE MONTH(DT_HE_INICIO) = ".$m."  AND YEAR(DT_HE_INICIO) = ".$y." GROUP BY ID_SUPERVISAO";	
			$query = mysqli_query($con, $sql2) or die(mysql_error());	
			$total = mysqli_num_rows($query);
			
			if($total>0){
				while($row = mysqli_fetch_array($query)) {   			
					$supervisao[$row['ID_SUPERVISAO']] = $row['TEMPO_HE'];
				}		
				$dados_grafico12 = '';
					$dados_grafico12 .= $supervisao['3'].',';
					$dados_grafico12 .= $supervisao['5'].',';
					$dados_grafico12 .= $supervisao['6'].',';
					$dados_grafico12 .= $supervisao['7'].',';
					$dados_grafico12 .= $supervisao['8'].',';
					$dados_grafico12 .= $supervisao['9'].',';
					$dados_grafico12 .= $supervisao['10'].',';
					$dados_grafico12 .= $supervisao['11'].',';
					$dados_grafico12 .= $supervisao['1'].',';
					$dados_grafico12 .= $supervisao['2'].',';
					$dados_grafico12 .= $supervisao['30'].',';
					$dados_grafico12 .= $supervisao['12'].',';
				$dados_grafico12 = substr($dados_grafico12, 0, strlen($dados_grafico12) - 1) . '';  //remove a última virgula e completa sessão "data"
				// echo $dados_grafico12;
			}else{
				$dados_grafico12 = '0,0,0,0,0,0,0,0,0,0,0,0';
			}	
		?>
		var myLineChart = new Chart(document.getElementById("grafico2"), {
		  type: 'line',
		  data: {
			labels: ["VT", "CL", "CP", "GV", "MR", "DD", "SB", "FU", "Bordo", "TO", "Conf", "PCM"],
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
		$sql_hr_dia = "SELECT DAYOFWEEK(DT_HE_INICIO) DIA, SUM(TIME_TO_SEC(NR_TEMPO_HE_FOLGAVEL+NR_TEMPO_HE_PAGA))/60/60 TEMPO FROM tbl_hora_extra WHERE MONTH(DT_HE_INICIO) = ".$m." AND YEAR(DT_HE_INICIO) = ".$y." group by DAYOFWEEK(DT_HE_INICIO) ORDER BY DAYOFWEEK(DT_HE_INICIO)";	
		$query = mysqli_query($con, $sql_hr_dia) or die(mysqli_error($con));	
		$total = mysqli_num_rows($query);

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
		var myLineChart = new Chart(document.getElementById("grafico1"), {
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
		
	<?php
		$sql_hr_local = "SELECT SUM(time_to_sec(NR_TEMPO_HE_PAGA+NR_TEMPO_HE_FOLGAVEL))/60/60 TEMPO_HE, L.NM_LOCAL 
		FROM tbl_hora_extra AS HE
		INNER JOIN tbl_local AS L ON HE.ID_LOCAL = L.ID_LOCAL
		WHERE MONTH(DT_HE_INICIO) = ".$m."  AND YEAR(DT_HE_INICIO) = ".$y." GROUP BY L.ID_LOCAL ORDER BY TEMPO_HE DESC LIMIT 10";	
		$query = mysqli_query($con, $sql_hr_local) or die(mysqli_error($con));	
		$total = mysqli_num_rows($query);

			$dados_grafico1 = '';
			$labels = '';
		if($total>0){
			while($row = mysqli_fetch_array($query)) {
				$dados_grafico1 .= $row['TEMPO_HE'].',';
				$labels .= '"'.$row['NM_LOCAL'].'",';
			}

			$dados_grafico1 = substr($dados_grafico1, 0, strlen($dados_grafico1) - 1) . '';  //remove a última virgula e completa sessão "data"
			$labels = substr($labels, 0, strlen($labels) - 1) . '';  //remove a última virgula e completa sessão "data"
		}else{
			$dados_grafico1 = '0,0,0,0,0,0,0,0,0,0,0,0';
		}
		?>
		console.log(<?=$labels?>);
		var myLineChart = new Chart(document.getElementById("grafico3"), {
		  type: 'bar',
		  data: {
			labels: [<?=$labels?>],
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
</script>
</div>
