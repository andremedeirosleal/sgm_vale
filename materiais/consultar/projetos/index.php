<?php
header('Content-Type:text/html;charset=utf-8');								//Configuração de idioma
session_start();
include($_SERVER['DOCUMENT_ROOT']."/sgm/menu.php");
include($_SERVER['DOCUMENT_ROOT']."/classes/conexao.php");
mysqli_select_db($con, 'PROJETOS');

if (isset($_REQUEST['acao']) && strlen($_REQUEST['acao'])>0){
	
	$permissao = checapermissao(8);	
	if ($permissao){		
		$id = $_REQUEST['id_registro'];
		$cd = $_REQUEST['cd_projeto'];
		$ds = $_REQUEST['ds_projeto'];
		$res = $_REQUEST['responsavel'];
		$acao = $_REQUEST['acao'];
			
		if ($acao == "editar"){
			$sql = "UPDATE TBL_PROJETOS set CD_PROJETO = '$cd', DS_PROJETO = '$ds', ID_RESPONSAVEL = '$res' WHERE ID_PROJETO = $id";
			$query = mysqli_query($con, $sql);
			if ($query)echo "<script>alert('DADOS SALVOS COM SUCESSO!'); location='index.php'</script>";
			else echo "<script>alert('Erro ao salvar registro. Procure o administrador do sistema.');</script>";		
		}
		
		if ($acao == "incluir"){
			$sql = "INSERT INTO TBL_PROJETOS (DS_PROJETO, CD_PROJETO, ID_RESPONSAVEL) VALUES ('$ds', '$cd', '$res');";
			$query = mysqli_query($con, $sql);
			if ($query)echo "<script>alert('REGISTRO INCLUÍDO COM SUCESSO!'); location='index.php'</script>";
			else echo "<script>alert('Erro ao salvar registro. Procure o administrador do sistema.');</script>";		
		}		
		
		if ($acao == "excluir"){
			$sql = "DELETE FROM TBL_PROJETOS WHERE ID_PROJETO= $id;";
			$query = mysqli_query($con, $sql);
			if ($query)echo "<script>alert('REGISTRO EXCLUÍDO  COM SUCESSO!'); location='index.php'</script>";
			else echo "<script>alert('Erro ao salvar registro. Procure o administrador do sistema.');</script>";		
		}
	}else echo "<script>alert('SEU ACESSO NÃO POSSUI PERMISSÃO PARA ESSA OPERAÇÃO.');</script>";
} 

?>

<!DOCTYPE">
<html>
<head>
	<meta charset="utf-8">
	<script language="javascript">
	var linhaselecionada;
	var table;
	var table_materiais;
	var table_posicoes;
	var ajaxfile = '/classes/projetos/projetos_ajax.php';	
	var id_registro;
	var cd_projeto; 
	var ds_projeto; 
	var responsavel;	
	
	$(document).ready(function() {
		//define o menu ativo		
		$("#mnmateriais").addClass("active");
		
		//carrega DataTable com as opções que escolhi
		table = $('#TableDados').DataTable( {												
			dom: 'WBrtlip', 
			"ajax": ajaxfile,
			displayLength: 10,
			paginate: true,
			colReorder: false,
			processing:true,
			filter: true,
			//"columnDefs": [ {"targets": 0,"orderable": false} ],
			"order":[[0, "desc"]],			
			columns: [
				{ "title":"Código", "data": "ID_PROJETO"},
				{ "title":"Descrição", "data": "CD_PROJETO"},
				{ "title":"Número do<br> Projeto", "data": "DS_PROJETO"},				
				{ "title":"Responsável","data": "ID_RESPONSAVEL" }								
			],
			buttons: [
				{extend:'excel', text:'<span class="glyphicon glyphicon-download-alt">Excel</span>', title:'Registros', titleAttr:'Download dos registros em excel'},
				{extend:'print', text:'<span class="glyphicon glyphicon-print">Imprimir</span>', titleAttr:'Imprimir registros'},
				{text: '<span class="glyphicon glyphicon-plus">Incluir</span>', titleAttr:'Incluir registro', action: function ( e, dt, node, config ) {incluir();}},
			],			
			initComplete: function () {						
				var x = 0;
				this.api().columns().every( function () {
					var column = this;
					var select = $('<select class="form-control slfilter" id="slfilter'+x+'"><option value=""></option></select>')
						.appendTo( $(column.footer()).empty() )
						.on( 'change', function () {
							var val = $.fn.dataTable.util.escapeRegex($(this).val());			 
							column.search( val ? '^'+val+'$' : '', true, false ).draw();
						} );
			 
					column.data().unique().sort().each( function ( d, j ) {
						select.append( '<option value="'+d+'">'+d+'</option>' )
					} );
					
					x++;
				} );
				//document.getElementById('slfilter0').style.visibility = "hidden";
			},
			"language": {"processing": "<img src='/sgm/images/loader.gif'/ >" }
		});

						
		//assosia a barra de pesquisa com a minha personalizada
		$('#pesquisar').keyup(function(){
			table.search($(this).val()).draw() ;
		})
				
		//evento onclick da table		
		$('#TableDados tbody').on( 'click', 'tr', function () {
			if ( $(this).hasClass('selected') ) {
			//	$(this).removeClass('selected');
			}else {
				table.$('tr.selected').removeClass('selected');
				$(this).addClass('selected');
				linhaselecionada = table.row( this ).index();						
				editar();
			}
		});				
	});
	
	
	function editar(){				
		id_registro = table.cell(linhaselecionada, 0).data();		
		cd_projeto = table.cell(linhaselecionada, 1).data();		
		ds_projeto = table.cell(linhaselecionada, 2).data();
		responsavel = table.cell(linhaselecionada, 3).data();
		
		document.getElementById("id_registro").value = id_registro;
		document.getElementById("ds_projeto").value = ds_projeto;
		document.getElementById("cd_projeto").value = cd_projeto;
		document.getElementById("responsavel").value = responsavel;
		document.getElementById("tr_codigo").style.visibility="visible";		
		document.getElementById("btn_excluir").style.visibility="visible";		
			
		document.getElementById("acao").value = "editar";
		$("#modaldados").modal("show");
	}
	
	function incluir(){		
		document.getElementById("id_registro").value = "";
		document.getElementById("ds_projeto").value = "";
		document.getElementById("cd_projeto").value = "";
		document.getElementById("responsavel").value = "";	
		document.getElementById("tr_codigo").style.visibility="hidden";
		document.getElementById("btn_excluir").style.visibility="hidden";
		document.getElementById("acao").value = "incluir";		
		$("#modaldados").modal("show");
	}
	
	function salvar(){	
		ds_projeto = document.getElementById("ds_projeto").value ;
		cd_projeto = document.getElementById("cd_projeto").value ;
		
		if (ds_projeto.length < 3){			
			alert("Preencha corretamente o campo 'DESCRIÇÃO'.");
			return false;
		}
		
		if (cd_projeto.length < 3){			
			alert("Preencha corretamente o campo 'NÚMERO PROJETO'.");
			return false;
		}		
			
		var confirma = confirm('Deseja salvar as alterações?');
		if (!confirma) return false;		
		
		document.getElementById("formdados").submit();
	}
	
	function excluir(){
		var confirma = confirm("Deseja realmente EXCLUIR o registro?");
		if (!confirma) return;
		
		document.getElementById("acao").value ="excluir";
		document.getElementById("formdados").submit();
	}
	
	function limpafiltros(){			
		//limpa textos dos selects
		var sl = "";
		for (x=1; x< 27; x++){
			sl = "#slfilter" + x;
			$(sl).val("");	
		}
		
		table.ajax.url(ajaxfile).load();	
		table.search('').columns('').search('').draw();
	}	
	
	function linhaselecionada(codigo){		
		codigoselecionado = codigo;
	}	
			
	window.onload = function() {
		//AJUSTE DO TAMANHO DAS COLUNAS
		$('thead > tr> th:nth-child(1)').css({ 'min-width': '50px', 'max-width': '50px' });
	}
	
	function isNumberKey(evt){
		var charCode = (evt.which) ? evt.which : event.keyCode		
			
		//só permite numeros
		if (charCode > 31 && (charCode < 48 || charCode > 57))
			return false;	    
		return true;
	}
	</script>
	<style>
		#modalmateriais, #modalposicoes{z-index:9999 !important;}
		#modaldados{z-index:1000 !important}	
		select{height:27px !important; margin:2px;}
		.btn-default{margin:4px !important}
		.btnvale{min-width:150px}
		.form-control{padding-top:0px; padding-bottom:0px}
		#tbl_modal td{
			padding:2px;
		}	
	</style>
</head>
<body> 	

<div class='conteudo' id="conteudo">
	<!--Modal DADOS-->
	<div class="modal alert" id="modaldados" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="false" data-backdrop="false">
		<div class="modal-dialog" style="">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="lineModalLabel">Projeto</h5>
					<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">x</span><span class="sr-only">Close</span></button>
				</div>
				<div class="modal-body">	
					
					<form name="formdados" id="formdados" method="post" action="index.php" enctype="multipart/form-data">						
						<table id="tbl_modal" width="100%" border="0" align="center">
							<tr id="tr_codigo">
								<td><div align="right" class="field_name"><strong>Código </div></td>
								<td colspan=3><input class="form-control" style="width:150px;"  readonly  name="id_registro" id="id_registro"/></td>
							</tr>
							<tr>
								<td><div align="right" class="field_name"><strong>Descrição* </div></td>
								<td colspan=3><input type="text" class="form-control"  name="ds_projeto" id="ds_projeto"/></td>								
							</tr>
							<tr>
								<td><div align="right" class="field_name"><strong>Número do Projeto* </div></td>
								<td><input type="text" class="form-control"  name="cd_projeto" id="cd_projeto"/></td>	
								<td><div align="right" class="field_name"><strong>Responsável </div></td>
								<td><input type="text" class="form-control"  name="responsavel" id="responsavel"/></td>								
							</tr>										
						</table>
						<input type="hidden" name="acao" id="acao" value=""/>	
					</form>						
					<center>
						<button class="btn btnvale"  onclick="salvar()">Salvar</button>						
						<button id="btn_excluir" class="btn btnvale"  onclick="excluir()">Excluir registro</button>
						<button class="btn btnvale"  onclick="$('#modaldados').modal('hide')">Fechar</button>
					</center>
				</div>
			</div>
		</div>
	</div>


	<!-- CABEÇALHO -->	
	<div align="center" style="padding-left:6px; padding-right:6px">
		<div align="center" class="panel panel-default" style="box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.5), 0 6px 10px 0 rgba(0, 0, 0, 0.15); margin-top:5px; text-align:center">
			
			<div align="center" class="panel-heading" style="text-align:center; background-color:#e6e6e6; height:50px" >
				<table border="0" class="" style=" background-color:#e6e6e6; padding:0px; margin:0px; color:Gray; padding:0px; margin:0px">
					<tr >																		
						<td align="left" width="50">
							<button class="btn btn-default" onclick="limpafiltros()" title="Aplica/remove filtros" ><span class="glyphicon glyphicon-filter"></span></button>
						</td>
						<td align="left" >					
							<div class="form-group has-feedback" align="left" style="margin:0px; padding:0px;" >					
								<input type="text" id="pesquisar" name="pesquisar" class="form-control has-feedback" placeholder="Pesquisar texto" style="width:250px;"  >					
								<i style="color:gray" class="glyphicon text-default glyphicon-search form-control-feedback"></i>					
							</div>															
						</td>	
						<td align="center" >					
							<div align="left" style="padding-left:15px"><strong style="font-size:16px; font-weight:boldered;">Projetos<strong>	</div>
						</td>
						<td>
							<div id="filtros">
							</div>
						</td>
					</tr>						
				</table>	
			</div>
			<div class="panel-body">	
				<!-- TABELA -->		
				<div class="panel-body text-center" style="margin:0px; padding:0px">		
					<div class="table-responsive" >						
						<form method="post" action="cons_kaizens.php" id="form_tab" name="form_tab">
							<table id="TableDados" name="TableDados" align="center" border="0" class="display cell-border order-column hover compact" >
								<thead>						  								
								</thead>
								<tbody>											
								</tbody>
								<tfoot>
									<th/>
									<th/>																			
									<th/>																			
									<th/>
								</tfoot>
							</table>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
</body>
</html>