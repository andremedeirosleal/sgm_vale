<?php
// header('Content-Type:text/html;charset=utf-8');					//Configuração de idioma

session_start();
include($_SERVER['DOCUMENT_ROOT'] . "/sgm/materiais/cadastros/sidebar/sidebar.php");				//inclui menu do caller
$_SESSION['caller'] = "/sgm/materiais/requisicoes/index.php";


checalogin();

$permissao = checapermissao(10);
if (!$permissao) {
	echo '<script type="text/javascript">alert("Seu acesso não possui permissão para essa ação.")</script>';
	echo '<script type="text/javascript">window.location="'  . $_SESSION['caller'] . '"</script>';
}

$ID_SUPERVISAO = "";
$NM_SUPERVISAO = "";
$ID_POSICAO = "";
$DS_POSICAO = "";
$ID_MATERIAL = "";
$DS_MATERIAL = "";
$NR_QTD = "";
$DT_INFO = "";
?>
<script type="text/javascript">
	$(document).ready(function() {
		var tbl_mat_mov = $("#tbl_mat_mov");
		if ($.fn.DataTable.isDataTable(tbl_mat_mov)) {
			tbl_mat_mov.DataTable().clear().destroy();
		}
		// table.find("tbody").html(content);
		tbl_mat_mov.DataTable({
			searching: false
		});
		// $("#ID_MATERIAL").selectpicker();
		//DATATABLES
		table_materiais = $('#table_materiais').DataTable({
			"ajax": '/classes/materiais/mat_pos_ajax.php?w=0',
			dom: 'rtlip',
			displayLength: 5,
			paginate: true,
			filter: true,
			colReorder: true,
			"columnDefs": [{
				"width": "10px",
				"targets": 0
			}],
			columns: [{
					"title": "Id Material",
					"data": "ID_MATERIAL"
				},
				{
					"title": "Descrição",
					"data": "DS_MATERIAL"
				}
			]
		});

		//evento onclick tabela zip
		$('#table_materiais tbody').on('click', 'tr', function() {
			if ($(this).hasClass('selected')) {
				//	$(this).removeClass('selected');
			} else {
				table_materiais.$('tr.selected').removeClass('selected');
				$(this).addClass('selected');
				var linha = table_materiais.row(this).index();

				//insere no select o material selecionado
				// $('#ID_MATERIAL').html('');
				var option = "<option value=\"" + table_materiais.cell(linha, 0).data() + "\" selected>" + table_materiais.cell(linha, 1).data() + "</option>";
				// $('#ID_MATERIAL').append($('<option>').text(table_materiais.cell(linha, 1).data()).attr('value', table_materiais.cell(linha, 0).data()));
				// $('#ID_MATERIAL').append(option);
				// $('#ID_MATERIAL').selectpicker('refresh');
				//seta posição de acordo com o material selecionado
				setPosicao2(table_materiais.cell(linha, 0).data());

				const select = `<select name="ID_MATERIAL[]" class="form-control" readonly>${option}</select>`;
				const inputQnt = `<input type="number" id="NR_QTD" min="0" class="form-control" onkeypress="return event.charCode >= 48" name="NR_QTD[]" required>`;
				const textArea = `<textarea style="resize: none" name="MOTIVO_UTIL[]" maxlength="400"  class="form-control" rows="3"></textarea>`;
				const tipo = `
				<form>
					<label>Entrada:</label>
					<input type="radio" checked name="TP_MOV[]" class="cbToogle" data-toggle="toggle" id="id_entrada" onChange="checkBoxToogle(this.id, 'isMov${tbl_mat_mov.DataTable().rows().indexes().length}');"></br>
					<label>Saída:</label>
					<input type="radio" name="TP_MOV[]" class="cbToogle" data-toggle="toggle" id="id_saida" onChange="checkBoxToogle(this.id, 'isMov${tbl_mat_mov.DataTable().rows().indexes().length}');">
				</form>
				`;
				const isMov = `<input type="checkbox" disabled onclick="liberaCampos(this, 'ID_POSICAO_2');" name="MOVIMENTACAO[]" id="isMov${tbl_mat_mov.DataTable().rows().indexes().length}">`;
				const btnRemover = `<button type="button" class="btn btn-danger btn-sm" title="Remover" align="center" onClick="removeRow(this);"><i class="fa fa-trash fa-lg"></i></button>`;
				tbl_mat_mov.DataTable().row.add([select, inputQnt, textArea, tipo, isMov, btnRemover]).draw(false);
				$('.cbToogle').bootstrapToggle();

				//esconde o modal
				// $("#modalmat").modal("hide");				
			}
		});

		$('#busca_mat').keyup(function() {
			table_materiais.search($(this).val()).draw();
		})
	});
	
	function checkBoxToogle(id, cbIsMov){
		if(id == "id_saida"){
			document.getElementById(cbIsMov).disabled = false;
			document.getElementById('ID_POSICAO_2').disabled = true;
		}else if(id == "id_entrada"){
			document.getElementById(cbIsMov).checked = false;
			document.getElementById(cbIsMov).disabled = true;
			document.getElementById('ID_POSICAO_2').disabled = true;
		}
	}	
	function removeRow(button){
		var tbl_mat_mov = $("#tbl_mat_mov").DataTable();
		var row = $(button).closest('tr');
		tbl_mat_mov.row(row).remove().draw();
		// $(button).parent().parent().remove();
	}
	function setSupervisao() {
		$('#ID_SUPERVISAO').html('');
		var str = 1;
		$.getJSON("/classes/locacao/supervisoes_ajax.php?w=" + str, function(result) {
			for (i = 0; i < result.data.length; i++) {
				$('#ID_SUPERVISAO').append($('<option>').text(result.data[i].NM_SUPERVISAO).attr('value', result.data[i].ID_SUPERVISAO));
			}
		});
	}

	function setPosicao(str) {
		$('#ID_POSICAO').html('');
		$.getJSON("/classes/locacao/posicoes_ajax.php?w=" + str, function(result) {
			$('#ID_POSICAO').append($('<option>').text("").attr('value', ""));
			for (i = 0; i < result.data.length; i++) {
				$('#ID_POSICAO').append($('<option>').text(result.data[i].DS_POSICAO).attr('value', result.data[i].ID_POSICAO));
			}
		});
	}

	function setEnderecoMateriais(str) {
		setEndereco(str);
		setMaterial(str);
	}

	function setEndereco(str) {
		$('#ID_ENDERECO').html('');
		$.getJSON("/classes/locacao/enderecos_ajax.php?w=" + str, function(result) {
			for (i = 0; i < result.data.length; i++) {
				$('#ID_ENDERECO').append($('<option>').text(result.data[i][1]).attr('value', result.data[i][0]));
			}
		});
	}

	function setMaterial(str) {
		$('#ID_MATERIAL').html('');
		table_materiais.ajax.url("/classes/materiais/mat_pos_ajax.php?w=" + str).load();
		/*$('#ID_MATERIAL').html('');
		var id_material = '';
		$.getJSON("/classes/materiais/mat_pos_ajax.php?w="+str, function(result){
			for(i = 0; i< result.data.length; i++){   
				$('#ID_MATERIAL').append($('<option>').text(result.data[i].DS_MATERIAL).attr('value', result.data[i].ID_MATERIAL));
			}
		});
		*/
	}
	
	function setPosicao2(str) {
		$('#ID_POSICAO_2').html('');
		$.getJSON("/classes/materiais/mat_pos_filtro_ajax.php?w=" + str, function(result) {
			for (i = 0; i < result.data.length; i++) {
				$('#ID_POSICAO_2').append($('<option>').text(result.data[i].DS_POSICAO).attr('value', result.data[i].ID_POSICAO));
			}
			$("#ID_POSICAO_2_HIDDEN").val(result.data[0].ID_POSICAO);
		});
	}

	function liberaMovimentacao(el, MOVIMENTACAO) {
		document.getElementById('MOVIMENTACAO').disabled = !el.checked;
	}

	function bloqueiaMovimentacao(el, MOVIMENTACAO) {
		document.getElementById('MOVIMENTACAO').disabled = el.checked;
	}

	function liberaCampos(el, ID_POSICAO_2) {
		document.getElementById('ID_POSICAO_2').disabled = !el.checked;
	}

	function cancelar() {
		setTimeout("window.location='/sgm/materiais/estoque/mov_material.php'", 0);
	}

	function validaform() {
		var ID_SUPERVISAO = document.getElementById('ID_SUPERVISAO').value;
		var ID_POSICAO = document.getElementById('ID_POSICAO').value;
		var ID_ENDERECO = document.getElementById('ID_ENDERECO').value;
		var ID_MATERIAL = document.getElementById('ID_MATERIAL').value;

		var NR_QTD = document.getElementById('NR_QTD').value;
		var DT_MOV = document.getElementById('DT_MOV').value;

		if (ID_SUPERVISAO < 0) {
			document.getElementById('ID_SUPERVISAO').focus();
			msgalert("Selecione a SUPERVISÃO.");
			return false;
		}

		if (ID_POSICAO <= 0) {
			document.getElementById('ID_POSICAO').focus();
			msgalert("Selecione a POSIÇÃO.");
			return false;
		}

		if (ID_ENDERECO == 0) {
			document.getElementById('ID_ENDERECO').focus();
			msgalert("Selecione o ENDEREÇO.");
			return false;
		}

		if (ID_MATERIAL == 0) {
			document.getElementById('ID_MATERIAL').focus();
			msgalert("Selecione o material.");
			return false;
		}


		if (NR_QTD <= null) {
			document.getElementById('NR_QTD').focus();
			msgalert("Informe a quantidade de material.");
			return false;
		}
		if (DT_MOV <= 0) {
			document.getElementById('DT_MOV').focus();
			msgalert("Informe a DATA.");
			return false;
		} else {
			return document.forms["formdados"].submit();;
		}
	}

	function DataBarras(id, evt) {
		var x = document.getElementById(id).value;
		var charCode = (evt.which) ? evt.which : event.keyCode

		//Só aceita se for número, senão descarta
		if (charCode > 31 && (charCode < 48 || charCode > 57))
			return false;
		else {
			//Acrescenta barras
			if (x.length == 2 || x.length == 5) {
				document.getElementById(id).value = x.concat("/");
			}
			return true;
		}

	}
	function setPos2Hidden(value){
		$("#ID_POSICAO_2_HIDDEN").val(value);
	}
</script>
<?php
mysqli_select_db($con, 'MATERIAIS');
if (isset($_REQUEST['codedit'])) {
	$sql = "SELECT 
		MOV.ID_MATERIAL_POSICAO, MOV.NR_QTD,
		M.DS_MATERIAL,
		P.ID_POSICAO AS ID_POSICAO, P.DS_POSICAO, 
		S.ID_SUPERVISAO, S.NM_SUPERVISAO
		FROM TBL_MOVIMENTACOES AS MOV
		INNER JOIN TBL_MATERIAIS_POSICOES AS MP ON MOV.ID_MATERIAL_POSICAO = MP.ID_MATERIAL_POSICAO
		INNER JOIN TBL_MATERIAIS AS M ON MP.ID_MATERIAL = M.ID_MATERIAL
		INNER JOIN LOCACAO.TBL_POSICOES AS P ON MP.ID_POSICAO = P.ID_POSICAO
		INNER JOIN LOCACAO.TBL_SUPERVISOES AS S ON P.ID_SUPERVISAO = S.ID_SUPERVISAO

		WHERE MOV.ID_MOVIMENTACAO = " . ($_REQUEST['codedit']);
	$query = mysqli_query($con, $sql);
	$row = mysqli_fetch_array($query);
	$ID_SUPERVISAO = $row['ID_SUPERVISAO'];
	$NM_SUPERVISAO = $row['NM_SUPERVISAO'];
	$ID_POSICAO = $row['ID_POSICAO'];
	$DS_POSICAO = $row['DS_POSICAO'];
	$ID_MATERIAL = $row['ID_MATERIAL_POSICAO'];
	$DS_MATERIAL = $row['DS_MATERIAL'];
	$NR_QTD = $row['NR_QTD'];
	echo "<script> setEnderecoMateriais ($ID_POSICAO);</script>";
}

//Parametro passsado pelo salva_reparo.php (bordo)
if (isset($_REQUEST['m'])) {
	$sql = "SELECT M.ID_MATERIAL, M.DS_MATERIAL, MP.ID_POSICAO, P.DS_POSICAO, 
		P.ID_SUPERVISAO, S.NM_SUPERVISAO FROM TBL_MATERIAIS_POSICOES AS MP
		INNER JOIN LOCACAO.TBL_POSICOES AS P ON MP.ID_POSICAO = P.ID_POSICAO
		INNER JOIN LOCACAO.TBL_SUPERVISOES AS S ON P.ID_SUPERVISAO = S.ID_SUPERVISAO
		INNER JOIN TBL_MATERIAIS AS M ON MP.ID_MATERIAL = M.ID_MATERIAL
		WHERE ID_MATERIAL_POSICAO = " . $_REQUEST['m'];
	$query = mysqli_query($con, $sql);
	$row = mysqli_fetch_array($query);
	$ID_SUPERVISAO = $row['ID_SUPERVISAO'];
	$NM_SUPERVISAO = $row['NM_SUPERVISAO'];
	$ID_POSICAO = $row['ID_POSICAO'];
	$DS_POSICAO = $row['DS_POSICAO'];
	$ID_MATERIAL = $row['ID_MATERIAL'];
	$DS_MATERIAL = $row['DS_MATERIAL'];
	$NR_QTD = 1;
	echo "<script> setEnderecoMateriais ($ID_POSICAO);</script>";
} else {
	echo "<script> setSupervisao(); </script>";
}

/*//carrega a gerência do usuário
mysqli_select_db($con, 'LOCACAO');
$sql = "SELECT ID_GERENCIA, NM_SUPERVISAO FROM TBL_SUPERVISOES WHERE ID_SUPERVISAO = ". $_SESSION['ID_SUPERVISAO'];
$query = mysqli_query($con,$sql);
$row = mysqli_fetch_array($query);
$gerencia = $row['ID_GERENCIA'];

$sql2 = 'SELECT * FROM TBL_POSICOES ORDER BY DS_POSICAO';
$TBL_POSICOES = array();
$resultado = mysqli_query($con, $sql2);
while($Posicoes = mysqli_fetch_assoc($resultado)) {
    array_push($TBL_POSICOES, $Posicoes);
}
*/
?>


<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<link href="/classes/style.css" rel="stylesheet" type="text/css">
	<!-- Latest compiled and minified CSS -->
	<!-- <link href="../../../lib/bootstrap/bootstrap-toggle-master/css/bootstrap-toggle.min.css" rel="stylesheet"> -->
	<!-- <script src="../../../lib/bootstrap/bootstrap-toggle-master/js/bootstrap-toggle.min.js"></script> -->
	<!-- <link rel="stylesheet" href="../../../lib/bootstrap-select-1.13.14/dist/css/bootstrap-select.min.css"> -->

	<!-- Latest compiled and minified JavaScript -->
	<!-- <script src="../../../lib/bootstrap-select-1.13.14/dist/js/bootstrap-select.min.js"></script> -->

	<!-- (Optional) Latest compiled and minified JavaScript translation files -->
	<!-- <script src="../../../lib/bootstrap-select-1.13.14/dist/js/i18n/defaults-pt_BR.js"></script> -->
</head>
<style>
	.btnvale {
		z-index: 10;
		width: 100px;
	}

	.thumb-image1 {
		width: 100%;
	}

	.destino {
		margin-left: 10px;
		margin-right: 10px;
		height: 55px;
		border: 1px solid #cccccc;
		border-radius: 5px;
	}

	table.table-bordered>tbody>tr>td {
		border: none !important;
	}

	.hide {
		visibility: hidden;
	}

	.checkbox input,
	input[type="checkbox"],
	.radio input,
	input[type="radio"] {
		height: 15px !important;
		width: 15px !important;
		display: inline;
	}

	.grande-tab,
	.panel-default {
		text-align: left !important;
	}

	label {
		margin: 0;
	}
</style>

<body>
	<!--Modal MAT-->
	<div class="modal fade alert" id="modalmat" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
		<div class="modal-dialog" Style="width:1000px">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="lineModalLabel">Pesquisar material</h5>
					<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">x</span><span class="sr-only">Close</span></button>

				</div>
				<div class="modal-body">
					<div class="form-group" align="center">
						<input type="text" class="form-control" Style="width:461px" id="busca_mat" placeholder="Digite o nome que deseja pesquisar">
					</div>

					<table width="100%" class="cell-border order-column hover compact" id="table_materiais">
						<thead>
						</thead>
						<tbody>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>

	<div class='conteudo' id="conteudo">
		<!-- CABEÇALHO -->
		<div>
			<div class="panel panel-default">
				<div class="panel-body">

					<form name="formdados" method="post" action="salva_mov.php" enctype="multipart/form-data">
						<div class="row panel-heading">
							<h3>Atualização de estoque</h3>
						</div>
						<br>
						<div class="row">
							<div class="col-md-4">
								<label for="ID_SUPERVISAO">Supervisão</label>
								<select id="ID_SUPERVISAO" name="ID_SUPERVISAO" onchange="setPosicao(this.value)">
									<option value="<?= $ID_SUPERVISAO ?>" disabled selected><?= $NM_SUPERVISAO ?></option>
								</select>
							</div>
							<div class="col-md-4">
								<label for="ID_POSICAO">Posição</label>
								<select id="ID_POSICAO" name="ID_POSICAO" onchange="setEnderecoMateriais(this.value)">
									<option value="<?= $ID_POSICAO ?>" selected><?= $DS_POSICAO ?></option>
								</select>
							</div>
							<div class="col-md-4">
								<label for="ID_ENDERECO">Endereço</label>
								<select id="ID_ENDERECO" name="ID_ENDERECO">
								</select>
							</div>
						</div><br>
						<div class="row">
							<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
								<button type="button" class="btn btn-success pull-right" onclick="$('#modalmat').modal('show')"><i class="fa fa-plus fa-lg"></i> Adicionar Material</button>
								<table width="100%" class="cell-border order-column hover compact" id="tbl_mat_mov">
									<thead>
										<tr>
											<th>Material</th>
											<th>Quantidade</th>
											<th>Motivo Utilização</th>
											<th>Tipo</th>
											<th>É Movimentação?</th>
											<th>Ação</th>
										</tr>
									</thead>
									<tbody>
									</tbody>
								</table>
							</div>
						</div>
						<div class="row">
							<!-- <div class="col-md-6">
								<label for="ID_MATERIAL">Material</label>
								<select id="ID_MATERIAL" name="ID_MATERIAL[]" onclick="$('#modalmat').modal('show')" multiple="true">
									<option value="<?= $ID_MATERIAL ?>"> <?= $DS_MATERIAL ?> </option>
								</select>
							</div> -->
							<!-- <div class="col-md-3"><br>
								<input type="radio" <?php
													if (isset($_REQUEST['codedit']) || isset($_REQUEST['m'])) {
														echo "checked";
													}
													?> name="TP_MOV" value="+" id="entrada" onclick="bloqueiaMovimentacao(this, 'MOVIMENTACAO');">
								<label for="entrada">Entrada</label>
							</div>
							<div class="col-md-3"><br>
								<input type="radio" <?php if (isset($_REQUEST['codedit']) || isset($_REQUEST['m'])) {
														echo "disabled";
													} ?> name="TP_MOV" onclick="liberaMovimentacao(this, 'MOVIMENTACAO');" value="-" id="saida">
								<label for="saida">Saída</label>
							</div> -->
							<!-- <div class="col-md-4">
								<label for="NR_QTD">Quantidade</label>
								<input type="number" id="NR_QTD" min="0" value="<?= $NR_QTD ?>" onkeypress="return event.charCode >= 48" name="NR_QTD">
							</div> -->
							<div class="col-md-3">
								<label for="DT_MOV">Data da Atualização</label>
								<input type="text" maxlength="10" name="DT_MOV" id="DT_MOV" onKeyPress="return DataBarras('DT_MOV', event)" onChange="FormataData()">
							</div>
							<!-- <div class="col-md-3"><br>
								<input type="checkbox" disabled onclick="liberaCampos(this, 'ID_POSICAO_2');" name="MOVIMENTACAO" id="MOVIMENTACAO">
								<label for="MOVIMENTACAO">É uma movimentação?</label>
							</div> -->
						</div><br>
						<div class="row">
							<div class="col-md-6">
								<label for="ID_POSICAO_2">Posição de material de destino</label>
								<select id="ID_POSICAO_2" disabled name="ID_POSICAO_2" onchange="setPos2Hidden(this.value);">
								</select>
								<input type="hidden" name="ID_POSICAO_2" id="ID_POSICAO_2_HIDDEN" />
							</div>
						</div>
						<br>
						<?php
						if (isset($_REQUEST)) {
							echo '<input type="hidden" name="codedit" value="' . $_REQUEST["codedit"] . '">';
						}
						?>
						<div class="row">
							<div class="col-md-12" align="center">
								<button title="Salvar movimentação" class="btn btnvale" onclick="return validaform()">Salvar</button>
								<button title="Cancela movimentação" class="btn btnvale" onclick="cancelar()">Cancelar</button>
							</div>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
</body>

</html>