<?php
header('Content-Type:text/html;charset=utf-8');					//Configuração de idioma
session_start();
include($_SERVER['DOCUMENT_ROOT'] . "/sgm/materiais/cadastros/sidebar/sidebar.php");				//inclui menu do caller
$_SESSION['caller'] = "/sgm/materiais/requisicoes/index.php";

checalogin();

$permissao = checapermissao(11);
if (!$permissao) {
	echo '<script type="text/javascript">alert("Seu acesso não possui permissão para essa ação.")</script>';
	echo '<script type="text/javascript">window.location="'  . $_SESSION['caller'] . '"</script>';
}

//carrega a gerência do usuário
mysqli_select_db($con, 'LOCACAO');
$sql = "SELECT ID_GERENCIA, NM_SUPERVISAO FROM TBL_SUPERVISOES WHERE ID_SUPERVISAO = " . $_SESSION['ID_SUPERVISAO'];
$query = mysqli_query($con, $sql);
$row = mysqli_fetch_array($query);
$gerencia = $row['ID_GERENCIA'];

$sql2 = 'SELECT * FROM TBL_POSICOES ORDER BY DS_POSICAO';
$TBL_POSICOES = array();
$resultado = mysqli_query($con, $sql2);
while ($Posicoes = mysqli_fetch_assoc($resultado)) {
	array_push($TBL_POSICOES, $Posicoes);
}

$tipo = "material";
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<link href="/classes/style.css" rel="stylesheet" type="text/css">
	<script type="text/javascript" src="../../api/js/Extensions.js?v=<?php echo rand(); ?>"></script>
	<script type="text/javascript" src="../../api/js/Sistema.js?v=<?php echo rand(); ?>"></script>
	<script type="text/javascript" src="../../api/js/babel6.min.js?v=<?php echo rand(); ?>"></script>
</head>


<script type="text/babel">
	setSistema();

	function setSistema() {
		$('#ID_SISTEMA').html('');
		$.getJSON("/classes/servicos/sistemas_ajax.php", function(result) {
			for (let i = 0; i < result.data.length; i++) {
				$('#ID_SISTEMA').append($('<option>').text(result.data[i][1]).attr('value', result.data[i][0]));
			}
		});
	}

	function setSubSistema(str) {
		$('#SUB_SISTEMA').html('');
		$.getJSON("/classes/servicos/sub_sistemas_ajax.php?w=" + str, function(result) {
			$('#SUB_SISTEMA').append($('<option>').text("Subsistema").attr('value', " "));
			for (let i = 0; i < result.data.length; i++) {
				$('#SUB_SISTEMA').append($('<option>').text(result.data[i][1]).attr('value', result.data[i][0]));
			}
		});
	}

	function setEquipamento(str) {
		if (str == " ") {
			$('#ID_EQUIPAMENTO').empty();
			$('#ID_EQUIPAMENTO').append($('<option>').text("Equipamento").attr('value', " "));
		} else {
			$('#ID_EQUIPAMENTO').html('');
			$.getJSON("/classes/servicos/equipamento_ajax.php?w=" + str, function(result) {
				$('#ID_EQUIPAMENTO').append($('<option>').text("Equipamento").attr('value', " "));
				for (let i = 0; i < result.data.length; i++) {
					$('#ID_EQUIPAMENTO').append($('<option>').text(result.data[i][1]).attr('value', result.data[i][0]));
				}
			});
		}
	}
	$(document).ready(function() {
		$("#TP_FOTO_MATERIAL").on('change', function() {
			if (typeof(FileReader) != "undefined") {
				var tamanhoArquivo = parseInt(document.getElementById("TP_FOTO_MATERIAL").files[0].size);
				if (tamanhoArquivo > 250000) {
					alert("O tamanho máximo permitido é 250 KB.");
				} else {

					var image_holder_antes = $("#foto");
					image_holder_antes.empty();

					var reader = new FileReader();
					reader.onload = function(e) {
						$("<img />", {
							"src": e.target.result,
							"class": "thumb-image1"
						}).appendTo(image_holder_antes);
					}
					image_holder_antes.show();
					reader.readAsDataURL($(this)[0].files[0]);
				}
			} else {
				alert("Este navegador nao suporta FileReader.");
			}
		});
	});

	function validaform() {
		var ID_SISTEMA = document.getElementById('ID_SISTEMA').value;
		var SUB_SISTEMA = document.getElementById('SUB_SISTEMA').value;
		var ID_EQUIPAMENTO = document.getElementById('ID_EQUIPAMENTO').value;
		var ID_CLASSIFICACAO = document.getElementById('ID_CLASSIFICACAO').value;
		var DS_MATERIAL = document.getElementById('DS_MATERIAL').value;

		if (ID_SISTEMA == 0) {
			document.getElementById('ID_SISTEMA').focus();
			msgalert("Selecione o SISTEMA do Material.");
			return false;
		}

		if (SUB_SISTEMA == 0) {
			document.getElementById('SUB_SISTEMA').focus();
			msgalert("Selecione o SUB-SISTEMA do Material.");
			return false;
		}

		if (ID_EQUIPAMENTO == 0) {
			document.getElementById('ID_EQUIPAMENTO').focus();
			msgalert("Selecione o EQUIPAMENTO do Material.");
			return false;
		}

		if (ID_CLASSIFICACAO == 0) {
			document.getElementById('ID_CLASSIFICACAO').focus();
			msgalert("Selecione CLASSIFICAÇÃO do Material.");
			return false;
		}

		if (DS_MATERIAL < 5) {
			document.getElementById('DS_MATERIAL').focus();
			msgalert("Informe o nome do material.");
			return false;
		} else {
			return document.forms["formdados"].submit();;
		}
	}

	function abrirModalCad(tipo) {
		$("#modalCad").modal('show');
		var frm_div_sistema = $("#frm_div_sistema");
		var frm_div_sub_sistema = $("#frm_div_sub_sistema");
		var frm_div_supervisao = $("#frm_div_supervisao");
		var form = $("#frmCadItem");

		frm_div_sistema.hide();
		frm_div_sub_sistema.hide();
		frm_div_supervisao.hide();
		switch (tipo) {
			case "Sistema":
				form.attr("action", "javascript:sistemaSalvar();");
				$("#tituloCad").html("Sistema");
				$("#inputCad").attr("name", "DS_SISTEMA");
				frm_div_sistema.hide();
				frm_div_sub_sistema.hide();
				frm_div_supervisao.hide();
				$("#selectCad1").removeAttr("onChange");
				sistemaObter();
				break;
			case "SubSistema":
				form.attr("action", "javascript:subSistemaSalvar();");
				$("#tituloCad").html("Subsistema");
				$("#inputCad").attr("name", "DS_SUB_SISTEMA");
				frm_div_sistema.show();
				frm_div_sub_sistema.hide();
				frm_div_supervisao.hide();
				$("#selectCad1").removeAttr("onChange");
				subSistemaObter();
				break;
			case "Equipamento":
				form.attr("action", "javascript:equipamentoSalvar();");
				frm_div_sistema.show();
				frm_div_sub_sistema.show();
				frm_div_supervisao.show();
				$("#tituloCad").html("Equipamento");
				$("#inputCad").attr("name", "DS_EQUIPAMENTO");
				equipamentoObter();
				break;
		}
	}

	//#region Sistema
	function sistemaObter() {
		var tabela = $("#tbl_cad_novo");
		ajaxRequestJSON(null, "sistemasObter", function(resp) {
			if (resp) {
				dtTable({
					table: tabela,
					columns: [{
						title: 'ID',
						data: 'ID_SISTEMA'
					}, {
						title: 'SISTEMA',
						data: 'DS_SISTEMA'
					}, {
						title: 'AÇÕES',
						data: 'ACAO'
					}],
					content: resp.map(elem => ({
						...elem,
						ACAO: `<button type="button" class="btn btn-danger btn-sm" title="Remover" align="center" onClick="sistemaRemover(${elem.ID_SISTEMA});"><i class="fa fa-trash fa-lg"></i></button>`
					}))
				});
			}
		});
	}
	function sistemaSalvar() {
		var form = $("#frmCadItem");
		ajaxRequestJSON(form.serialize(), "sistemasSalvar", function(resp) {
			if (resp) {
				form.trigger("reset");
				sistemaObter();
				alert(resp.text);
				setSistema();
			}
		});
	}
	function sistemaRemover(ID_SISTEMA) {
		var r = confirm("Tem certeza que desejas excluir este sistema?");
		if(r === true){
			ajaxRequestJSON({ ID_SISTEMA }, "sistemasExcluir", function(resp) {
				if (resp) {
					sistemaObter();
					alert(resp.text);
					setSistema();
				}
			});
		}
	}
	//#endregion

	//#region  SubSistema
	function subSistemaObter(ID_SISTEMA) {
		var tabela = $("#tbl_cad_novo");
		ajaxRequestJSON({ ID_SISTEMA }, "subSistemasObter", function(resp) {
			if (resp) {
				dtTable({
					table: tabela,
					columns: [{
						title: 'ID',
						data: 'ID_SUB_SISTEMA'
					}, {
						title: 'SUB SISTEMA',
						data: 'DS_SUB_SISTEMA'
					}, {
						title: 'SISTEMA',
						data: 'DS_SISTEMA'
					}, {
						title: 'AÇÕES',
						data: 'ACAO'
					}],
					content: resp.map(elem => ({
						...elem,
						ACAO: `<button type="button" class="btn btn-danger btn-sm" title="Remover" align="center" onClick="subSistemaRemover(${elem.ID_SUB_SISTEMA});"><i class="fa fa-trash fa-lg"></i></button>`
					}))
				});
				$("#selectCad2").empty();
				$("#selectCad2").append("<option></option>");
				$("#selectCad2").append(resp.map(val => ("<option value=\"" + val.ID_SUB_SISTEMA + "\">" + val.DS_SUB_SISTEMA + "</option>")));
				// ajaxRequestJSON(null, "sistemasObter", function(resp) {
				// 	if (resp) {
				// 		$("#selectCad1").empty();
				// 		$("#selectCad1").append("<option></option>");
				// 		$("#selectCad1").append(resp.map(val => ("<option value=\"" + val.ID_SISTEMA + "\">" + val.DS_SISTEMA + "</option>")));
				// 	}
				// });
			}
		});
	}
	function subSistemaSalvar() {
		var form = $("#frmCadItem");
		ajaxRequestJSON(form.serialize(), "subSistemasSalvar", function(resp) {
			if (resp) {
				form.trigger("reset");
				subSistemaObter();
				alert(resp.text);
			}
		});
	}
	function subSistemaRemover(ID_SUB_SISTEMA) {
		var r = confirm("Tem certeza que desejas excluir este subsistema?");
		if(r === true){
			ajaxRequestJSON({ ID_SUB_SISTEMA }, "subSistemasExcluir", function(resp) {
				if (resp) {
					subSistemaObter();
					alert(resp.text);
				}
			});
		}
	}
	//#endregion

	//#region Equipamento
	function equipamentoObter() {
		var tabela = $("#tbl_cad_novo");
		ajaxRequestJSON(null, "equipamentosObter", function(resp) {
			if (resp) {
				dtTable({
					table: tabela,
					columns: [{
						title: 'ID',
						data: 'ID_EQUIPAMENTO'
					}, {
						title: 'EQUIPAMENTO',
						data: 'DS_EQUIPAMENTO'
					}, {
						title: 'SUPERVISÃO',
						data: 'NM_SUPERVISAO'
					}, {
						title: 'SUB SISTEMA',
						data: 'DS_SUB_SISTEMA'
					}, {
						title: 'AÇÕES',
						data: 'ACAO'
					}],
					content: resp.map(elem => ({
						...elem,
						ACAO: `<button type="button" class="btn btn-danger btn-sm" title="Remover" align="center" onClick="equipamentoRemover(${elem.ID_EQUIPAMENTO});"><i class="fa fa-trash fa-lg"></i></button>`
					}))
				});
				ajaxRequestJSON(null, "sistemasObter", function(resp) {
					if (resp) {
						$("#selectCad1").empty();
						$("#selectCad1").append("<option></option>");
						$("#selectCad1").append(resp.map(val => ("<option value=\"" + val.ID_SISTEMA + "\">" + val.DS_SISTEMA + "</option>")));
						$("#selectCad1").attr("onChange", "subSistemaObter(this.value);");
					}
				});
				// ajaxRequestJSON(null, "subSistemasObter", function(resp) {
				// 	if (resp) {
				// 		$("#selectCad2").empty();
				// 		$("#selectCad2").append("<option></option>");
				// 		$("#selectCad2").append(resp.map(val => ("<option value=\"" + val.ID_SUB_SISTEMA + "\">" + val.DS_SUB_SISTEMA + "</option>")));
				// 	}
				// });
				ajaxRequestJSON(null, "supervisaoObter", function(resp) {
					if (resp) {
						$("#selectCad3").empty();
						$("#selectCad3").append("<option></option>");
						$("#selectCad3").append(resp.map(val => ("<option value=\"" + val.ID_SUPERVISAO + "\">" + val.NM_SUPERVISAO + "</option>")));
					}
				});
			}
		});
	}
	function equipamentoSalvar() {
		var form = $("#frmCadItem");
		ajaxRequestJSON(form.serialize(), "equipamentosSalvar", function(resp) {
			if (resp) {
				form.trigger("reset");
				equipamentoObter();
				alert(resp.text);
			}
		});
	}
	function equipamentoRemover(ID_EQUIPAMENTO) {
		var r = confirm("Tem certeza que desejas excluir este equipamento?");
		if(r === true){
			ajaxRequestJSON({ ID_EQUIPAMENTO }, "equipamentosExcluir", function(resp) {
				if (resp) {
					equipamentoObter();
					alert(resp.text);
				}
			});
		}
	}
	//#endregion
</script>
<style>
	.btnvale {
		z-index=10;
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
	input[type="checkbox"] {
		height: 15px !important;
		width: 15px !important;
		display: inline;
	}

	label {
		margin: 0;
		width: auto !important;
	}
</style>

<body>
	<!--Modal MAT-->
	<div class="modal fade alert" id="modalCad" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
		<div class="modal-dialog" Style="width:1000px">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="lineModalLabel">Cadastrar <span id="tituloCad"></span></h5>
					<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">x</span><span class="sr-only">Close</span></button>

				</div>
				<div class="modal-body">
					<form id="frmCadItem" action="javascript:void(0);">
						<div class="row">
							<div class="col-xs-8 col-sm-8 col-md-8 col-lg-8">
								<div class="form-group">
									<label for="inputCad">Nome:</label>
									<input type="text" style="width: 100%;" class="form-control" id="inputCad" placeholder="Nome" required />
								</div>
								<div class="form-group" id="frm_div_sistema">
									<label for="selectCad1">Sistema:</label>
									<select id="selectCad1" name="ID_SISTEMA" class="form-control" placeholder="Selecionar"></select>
								</div>
								<div class="form-group" id="frm_div_sub_sistema">
									<label for="selectCad2">SubSistema:</label>
									<select id="selectCad2" name="ID_SUB_SISTEMA" class="form-control" placeholder="Selecionar"></select>
								</div>
								<div class="form-group" id="frm_div_supervisao">
									<label for="selectCad3">Supervisão:</label>
									<select id="selectCad3" name="ID_SUPERVISAO" class="form-control" placeholder="Selecionar"></select>
								</div>
							</div>
							<div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
								</br>
								<button type="submit" class="btn btn-success"><i class="fa fa-save fa-lg"></i> Salvar</button>
								<button type="button" class="btn btn-warning" data-dismiss="modal"><i class="fa fa-close fa-lg"></i> Cancelar</button>
							</div>
						</div>
					</form>
					<table style="width: 100%;" class="cell-border order-column hover compact" id="tbl_cad_novo">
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
		<div class="grande-tab">
			<ul class="nav nav-tabs" style="margin-left:5px; margin-right:5px">
				<li id="tab_1" class="active"><a class="selected" href="/sgm/sgm/materiais/cadastros/cad_material.php">Material</a></li>
				<li id="tab_2"><a href="/sgm/materiais/cadastros/cad_posicao.php">Posição</a></li>
				<li id="tab_2"><a href="/sgm/materiais/cadastros/cad_endereco.php">Endereço</a></li>

			</ul>
			<!-- CABEÇALHO -->
			<div>
				<div class="panel panel-default">
					<div class="panel-body">

						<form name="formdados" method="post" action="salva_material.php" enctype="multipart/form-data">

							<div class="row panel-heading">
								<h3>Cadastro de material</h3>
							</div>
							<br>
							<div class="row">
								<div class="col-md-7"></div>
								<div class="col-md-5 pull-right">
									<button type="button" class="btn btn-success" title="Novo sistema" onClick="abrirModalCad('Sistema');"><i class="fa fa-plus fa-lg"></i> Novo Sistema</button>
									<button type="button" class="btn btn-warning" title="Novo Subsistema" onClick="abrirModalCad('SubSistema');"><i class="fa fa-plus fa-lg"></i> Novo Subsistema</button>
									<button type="button" class="btn btn-info" title="Novo equipamento" onClick="abrirModalCad('Equipamento');"><i class="fa fa-plus fa-lg"></i> Novo Equipamento</button>
								</div>
							</div>
							<br>
							<div class="row">
								<div class="col-md-3">
									<select id="ID_SISTEMA" name="ID_SISTEMA" onchange="setSubSistema(this.value)">
										<option selected value="0" disabled>Sistema</option>
									</select>
								</div>
								<div class="col-md-3">
									<select id="SUB_SISTEMA" name="SUB_SISTEMA" onchange="setEquipamento(this.value)">
										<option selected value="0" disabled>Subsistema</option>
									</select>
								</div>
								<div class="col-md-3">
									<select id="ID_EQUIPAMENTO" name="ID_EQUIPAMENTO">
										<option selected value="0" disabled>Equipamento</option>
									</select>
								</div>
								<div class="col-md-3">
									<select id="ID_CLASSIFICACAO" name="ID_CLASSIFICACAO">
										<option selected value="0" disabled>Classificação</option>
										<!-- <option value="1">IC</option>
										<option value="2">PM</option>
										<option value="3">SD</option> -->
										<option value="1">GO</option>
										<option value="2">CR</option>
										<option value="3">NM</option>
									</select>
								</div>
							</div>
							<br>
							<div class="row">
								<div class="col-md-6">
									<label class="labelcampos" for="DS_MATERIAL">Descrição do Material</label>
									<input type="text" id="DS_MATERIAL" name="DS_MATERIAL">
								</div>
								<div class="col-md-3">
									<label class="labelcampos" for="CD_VALE">Código Vale</label>
									<input type="number" id="CD_VALE" name="CD_VALE">
								</div>
								<div class="col-md-2">
									<label class="labelcampos" for="NR_PRECO">Preço</label>
									<input type="number" id="NR_PRECO" name="NR_PRECO">
								</div>
								<div class="col-md-1" class="checkbox" align="center">
									<label for="BT_ATIVO">Ativo?</label>
									<input type="checkbox" checked id="BT_ATIVO" name="BT_ATIVO">
								</div>
							</div>
							<br>
							<div class="row">
								<div class="col-md-6">
									<label class="labelcampos" for="DS_FABRICANTE">Fabricante</label>
									<input type="text" id="DS_FABRICANTE" name="DS_FABRICANTE">
								</div>
								<div class="col-md-6">
									<label class="labelcampos" for="DS_PARTNUMBER_FABRICANTE">Part Number Fabricante</label>
									<input type="text" id="DS_PARTNUMBER_FABRICANTE" name="DS_PARTNUMBER_FABRICANTE">
								</div>
							</div>
							<br>
							<div class="row">
								<div class="col-md-4">
									<div align="center" id="foto">
										<img src="/images/blank.png" />
									</div>
									<input id="TP_FOTO_MATERIAL" name="TP_FOTO_MATERIAL" type="file" accept="image/*" style="visibility: hidden; width:1px" />
									<div align="center"><label class="custom-file-input1" for="TP_FOTO_MATERIAL"></label></div>
								</div>
								<div class="col-md-8" class="checkbox" align="left">
									<?php foreach ($TBL_POSICOES as $Posicao) : ?>
										<input type="checkbox" id="ID_POSICAO<?= $Posicao['ID_POSICAO'] ?>" value="<?= $Posicao['ID_POSICAO'] ?>" name="ID_POSICAO[]" />
										<label for="ID_POSICAO<?= $Posicao['ID_POSICAO'] ?>"><?= $Posicao['DS_POSICAO'] ?></label><br>
									<?php endforeach ?>
								</div>
							</div>
							<br>
							<br>
							<div class="row">
								<input type="hidden" name="tipo" value="<?= $tipo ?>">
								<div class="col-md-12" align="center">
									<button title="Salvar nova solicitação de demanda" class="btn btnvale" onclick="return validaform()">Salvar</button>
									<button title="Cancela a nova solicitação" class="btn btnvale" onclick="cancelar()">Cancelar</button>
								</div>
							</div>
					</div>
					</form>
				</div>
			</div>
		</div>
	</div>
</body>

</html>