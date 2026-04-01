<?php
header('Content-Type:text/html;charset=utf-8');								//Configuração de idioma
session_start();
include($_SERVER['DOCUMENT_ROOT']."/sgm/menu.php");
include($_SERVER['DOCUMENT_ROOT']."/classes/conexao.php");
mysqli_select_db($con, 'MATERIAIS');

$permissao = checapermissao(8);	
if ($permissao){	
	if (isset($_REQUEST['acao']) && strlen($_REQUEST['acao'])>0){
		$id = $_REQUEST['id_posicao_material'];
		$mat = $_REQUEST['id_material'];
		$pos = $_REQUEST['id_posicao'];
		$min = $_REQUEST['qt_min'];
		$max = $_REQUEST['qt_max'];	
		$acao = $_REQUEST['acao'];
		
		if ($acao == "editar"){
			$sql = "UPDATE TBL_MATERIAIS_POSICOES set ID_MATERIAL = $mat, ID_POSICAO = $pos, QT_MINIMA = $min, QT_MAXIMA = $max WHERE ID_MATERIAL_POSICAO = $id";
			$query = mysqli_query($con, $sql);
			if ($query)echo "<script>alert('DADOS SALVOS COM SUCESSO!'); location='index.php'</script>";
			else echo "<script>alert('Erro ao salvar registro. Procure o administrador do sistema.');</script>";		
		}
		
		if ($acao == "incluir"){
			$sql = "INSERT INTO TBL_MATERIAIS_POSICOES (ID_MATERIAL, ID_POSICAO, QT_MINIMA, QT_MAXIMA ) VALUES ($mat, $pos, $min, $max);";
			$query = mysqli_query($con, $sql);
			if ($query)echo "<script>alert('REGISTRO INCLUÍDO COM SUCESSO!'); location='index.php'</script>";
			else echo "<script>alert('Erro ao salvar registro. Procure o administrador do sistema.');</script>";		
		}		
		
		if ($acao == "excluir"){
			$sql = "DELETE FROM TBL_MATERIAIS_POSICOES WHERE ID_MATERIAL_POSICAO = $id;";
			$query = mysqli_query($con, $sql);
			if ($query)echo "<script>alert('REGISTRO EXCLUÍDO  COM SUCESSO!'); location='index.php'</script>";
			else echo "<script>alert('Erro ao salvar registro. Procure o administrador do sistema.');</script>";		
		}
	}
}else echo "<script>alert('SEU ACESSO NÃO POSSUI PERMISSÃO PARA ESSA OPERAÇÃO.');</script>";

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
	var ajaxfile = '/classes/materiais/materiais_posicoes_ajax.php';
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
				{ "title":"Código", "data": "ID_MATERIAL_POSICAO"},
				{ "title":"Id Material","data": "ID_MATERIAL" },
				{ "title":"Descrição do Material","data": "DS_MATERIAL" },
				{ "title":"Id Posição","data": "ID_POSICAO" },
				{ "title":"Descrição da Posição","data": "DS_POSICAO" },
				{ "title":"Qtd Min","data": "QT_MINIMA" },
				{ "title":"Qtd Max","data": "QT_MAXIMA" }								
			],
			buttons: [
				//{extend:'copyHtml5', text:'<span class="glyphicon glyphicon-paste"/>', titleAttr:'Copiar registros para Clipboard'},
				//{extend: 'collection',text: '<span class="glyphicon glyphicon-download-alt"/>',buttons: [ 'csv', 'excel', 'pdf' ], titleAttr:'Exportar registros para arquivo'},						
				{extend:'excel', text:'<span class="glyphicon glyphicon-download-alt"/>', title:'Registros', titleAttr:'Download dos registros em excel'},
				{extend:'print', text:'<span class="glyphicon glyphicon-print"/>', titleAttr:'Imprimir registros'},
				//{extend:'colvis', text:'<span class="glyphicon glyphicon-list-alt"/>', titleAttr:'Escolher colunas a serem exibidas'}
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
		$('#busca_materiais').keyup(function(){
			table_materiais.search($(this).val()).draw() ;
		})
		$('#busca_posicoes').keyup(function(){
			table_posicoes.search($(this).val()).draw() ;
		})
		
		//carrega materiais
		table_materiais = $('#table_materiais').DataTable( {			
			"ajax":'/classes/materiais/materiais_ajax.php?a=1',
			dom: 'rti',
			paginate: true,
			filter: true,	
			colReorder: true,			
			columns: [
				{ "title":"Código", "data": "ID_MATERIAL"},
				{ "title":"Descrição","data": "DS_MATERIAL" },
				{ "title":"Código Vale","data": "CD_VALE_MATERIAL" },
				{ "title":"Preço","data": "NR_PRECO" },
				{ "title":"Fabricante","data": "DS_FABRICANTE" }					
			],
		});
		
		//carrega posicoes
		table_posicoes = $('#table_posicoes').DataTable( {			
			"ajax":'/classes/locacao/posicoes_ajax.php',
			dom: 'rti',
			paginate: true,
			filter: true,	
			colReorder: true,			
			columns: [
				{ "title":"Código", "data": "ID_POSICAO"},
				{ "title":"Descrição","data": "DS_POSICAO" }				
			],
		});
		
		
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

		
		//evento onclick da tabela materiais		
		$('#table_materiais tbody').on( 'click', 'tr', function () {
			if ( $(this).hasClass('selected') ) {
				//	$(this).removeClass('selected');
			}else {
				table_materiais.$('tr.selected').removeClass('selected');
				$(this).addClass('selected');
				var linhaselecionada = table_materiais.row( this ).index();								
				$('#id_material').html('');
				$('#id_material').append($('<option>').text(table_materiais.cell(linhaselecionada, 1).data()).attr('value', table_materiais.cell(linhaselecionada, 0).data()));
				$("#modalmateriais").modal("hide");				
			}
		});
		
		//evento onclick da tabela materiais		
		$('#table_posicoes tbody').on( 'click', 'tr', function () {
			if ( $(this).hasClass('selected') ) {
				//	$(this).removeClass('selected');
			}else {
				table_posicoes.$('tr.selected').removeClass('selected');
				$(this).addClass('selected');
				var linhaselecionada = table_posicoes.row( this ).index();								
				$('#id_posicao').html('');
				$('#id_posicao').append($('<option>').text(table_posicoes.cell(linhaselecionada, 1).data()).attr('value', table_posicoes.cell(linhaselecionada, 0).data()));
				$("#modalposicoes").modal("hide");						
			}
		});
			
	} );
	
	function editar(){				
		var max, min;
		document.getElementById("id_posicao_material").style.visibility="visible";
		document.getElementById("btn_excluir").style.visibility="visible";
		document.getElementById("id_posicao_material").value = table.cell(linhaselecionada,0 ).data(); 				
		$('#id_material').append($('<option>').text(table.cell(linhaselecionada,2 ).data()).attr('value', table.cell(linhaselecionada,1 ).data()));
		$('#id_posicao').append($('<option>').text(table.cell(linhaselecionada,4 ).data()).attr('value', table.cell(linhaselecionada,3 ).data()));
		
		min = table.cell(linhaselecionada,5 ).data();
		max = table.cell(linhaselecionada,6).data();
		if (min.length <1) min = 0;
		if (max.length <1) max = 0;
		document.getElementById("qt_max").value = max;
		document.getElementById("qt_min").value = min;
		document.getElementById("acao").value = "editar";
		$("#modaldados").modal("show");
	}
	
	function incluir(){		
		document.getElementById("id_posicao_material").style.visibility="hidden";
		document.getElementById("btn_excluir").style.visibility="hidden";
		document.getElementById("id_posicao_material").value =""; 	
		document.getElementById("acao").value ="incluir"; 	
		
		$('#id_material').html('');
		$('#id_posicao').html('');		
		document.getElementById("qt_min").value = 0;
		document.getElementById("qt_max").value = 0;
		$("#modaldados").modal("show");
	}
	
	function salvar(){				
		var mat = document.getElementById("id_material").value ; 	
		var pos = document.getElementById("id_posicao").value ; 
		var min = document.getElementById("qt_min").value ; 
		var max = document.getElementById("qt_max").value ; 
		
		if (min.length <1 || max.length<1 || mat.length<1 || pos.length<1){
			msgalert("Nenhum campo pode ficar em branco.");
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
		
	</style>
</head>
<body> 	

<div class='conteudo' id="conteudo">
	<!--Modal MATERIAIS-->
	<div class="modal fade alert"  id="modalmateriais" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
		<div class="modal-dialog" Style="width:1000px">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="lineModalLabel">Pesquisar materiais</h5>
					<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">x</span><span class="sr-only">Close</span></button>
					
				</div>
				<div class="modal-body">				
					<center class="form-group" align="center">							
						<input type="text" class="form-control" Style="width:461px" id="busca_materiais" placeholder="Digite o nome que deseja pesquisar"   >
						
					</center>			
					
					<table width="950px" class="cell-border order-column hover compact" id="table_materiais">
						<thead>
						</thead>
						<tbody>
						</tbody>						
					</table>
				</div>
			</div>
		</div>
	</div>
	
	
	<!--Modal POSICOES-->
	<div class="modal fade alert"  id="modalposicoes" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
		<div class="modal-dialog" Style="width:1000px">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="lineModalLabel">Pesquisar materiais</h5>
					<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">x</span><span class="sr-only">Close</span></button>
					
				</div>
				<div class="modal-body">				
					<center class="form-group" align="center">							
						<input type="text" class="form-control" Style="width:461px" id="busca_posicoes" placeholder="Digite o nome que deseja pesquisar"   >
						
					</center>			
					
					<table width="950px" class="cell-border order-column hover compact" id="table_posicoes">
						<thead>
						</thead>
						<tbody>
						</tbody>						
					</table>
				</div>
			</div>
		</div>
	</div>
	
	
	<!--Modal DADOS-->
	<div class="modal alert" id="modaldados" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="false" data-backdrop="false">
		<div class="modal-dialog" style="">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="lineModalLabel">Pasição de Material</h5>
					<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">x</span><span class="sr-only">Close</span></button>
					
				</div>
				<div class="modal-body">	
					
					<form name="formdados" id="formdados" method="post" action="index.php" enctype="multipart/form-data">						
						
						<table width="100%" border="0" align="center">
							<tr>
								<td width=""><div align="right" class="field_name"><strong>Código </div></td>
								<td colspan=2><input class="form-control" style="width:150px;"  readonly  name="id_posicao_material" id="id_posicao_material"></select></td>
								<td/>
								<td/>
							</tr>
							<tr>
								<td width="10px"><div align="right" class="field_name"><strong>Material </div></td>
								<td colspan=2><select onclick="$('#modalmateriais').modal('show')" class="form-control"  name="id_material" id="id_material"></select></td>
								<td width="30px">
									<div align="right"><button type="button" align="right" class="btn btn-default" style="margin:0px; margin-left:0px; align:right" Title="Pesquisar por material" data-toggle="modal"  data-target="#modalmateriais" ><span class="glyphicon glyphicon-search"></span></button></div>
								</td>
							</tr>
							<tr>
								<td width="10px"><div align="right" class="field_name"><strong>Posição </div></td>
								<td colspan=2><select onclick="$('#modalposicoes').modal('show')" class="form-control"  name="id_posicao" id="id_posicao"></select></td>
								<td width="30px">
									<div align="right"><button type="button" align="right" class="btn btn-default" style="margin:0px; margin-left:0px; align:right" Title="Pesquisar por posição" data-toggle="modal"  data-target="#modalposicoes" ><span class="glyphicon glyphicon-search"></span></button></div>
								</td>
							</tr>										
						</table>
						<table width="100%" border="0" align="center">
							<tr>
								<td width=""><div align="right" class="field_name"><strong>Qtd Mínima </div></td>
								<td><input class="form-control" style="width:100px" name="qt_min" id="qt_min" onKeyPress="return isNumberKey(event)"/></td>
								<td width=""><div align="right" class="field_name"><strong>Qtd Máxima </div></td>
								<td><input class="form-control" style="width:100px" name="qt_max" id="qt_max" onKeyPress="return isNumberKey(event)"/></td>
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
							<div align="left" style="padding-left:15px"><strong style="font-size:16px; font-weight:boldered;">Posições de Materiais<strong>	</div>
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