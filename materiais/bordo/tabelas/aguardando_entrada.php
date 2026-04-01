<?php
header('Content-Type:text/html;charset=utf-8');					//Configuração de idioma

session_start();
include($_SERVER['DOCUMENT_ROOT']."/sgm/materiais/cadastros/sidebar/sidebar.php");				//sidebar
include($_SERVER['DOCUMENT_ROOT']."/sgm/materiais/estoque/dados.php");	
$_SESSION['caller'] = "/sgm/materiais/requisicoes/index.php";


checalogin();
//carrega a gerência do usuário


?>


<script type="text/javascript">
	setPosicao();

	function setPosicao(){			
		$('#ID_POSICAO').html('');
		$.getJSON("/classes/locacao/posicoes_ajax.php", function(result){
			for(i = 0; i< result.data.length; i++){   
				$('#ID_POSICAO').append($('<option>').text(result.data[i].DS_POSICAO).attr('value', result.data[i].ID_POSICAO));					
			}
		});
	}
	function setEstoque(w){	
			table.ajax.url (ajaxfile+"?w="+w).load();
		}
</script>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<script language="javascript">
	var codigoselecionado = 0;
	var table;
	var linha;
	var material;
	var ajaxfile = '/classes/bordo/aguardando_ajax.php';
	var material_selecionado = "";
	$(document).ready(function() {

		//evento on click da table
			$('#TableDados tbody').on( 'click', 'tr', function () {
				if ( $(this).hasClass('selected') ) {
					//	$(this).removeClass('selected');
				}
				else {
					table.$('tr.selected').removeClass('selected');
					$(this).addClass('selected');
					linha = table.row( this ).index();						
					material = table.cell(linha, 0).data();
					table_info_estoque.ajax.url(file_dados_estoque + "?w=" + material).load();
					console.log(table_info_estoque.ajax.url(file_dados_estoque + "?w=" + material).load());

				}
			} );
		
		//carrega DataTable com as opções que escolhi
		table = $('#TableDados').DataTable( {												
			dom: 'WBrtlip', 
			"ajax": ajaxfile,
			displayLength: 10,
			paginate: true,
			colReorder: false,
			processing:true,
			filter: true,
			"columnDefs": [ {"targets": 0,"orderable": false} ],
			"order":[[1, "desc"]],			
			columns: [
				{ "title":"Código", "data": "ID_MATERIAL"},
				{ "title":"Material", "data": "DS_MATERIAL"},
				{ "title":"Quantidade", "data": "QUANTIDADE"},
				{ "title":"Data de envio", "data": "DT_INFO"},
				{ "title":"Enviado por", "data": "DS_POSICAO"},
				{ "title":"Enviado por", "data": "NM_USUARIO"},
				{ "title":" ","data": "ID_MATERIAL", "render": function (data, type, row, meta) {return '<a href="/sgm/materiais/estoque/em_movimentacao.php" title="Em movimentação"><span class="glyphicon glyphicon-ok"/></a>';} }			],
			buttons: [
				{extend:'copyHtml5', text:'<span class="glyphicon glyphicon-paste"/>', titleAttr:'Copiar registros para Clipboard'},
				//{extend: 'collection',text: '<span class="glyphicon glyphicon-download-alt"/>',buttons: [ 'csv', 'excel', 'pdf' ], titleAttr:'Exportar registros para arquivo'},						
				{extend:'excel', text:'<span class="glyphicon glyphicon-download-alt"/>', title:'aguardando_entrada', titleAttr:'Download dos registros em excel'},
				{extend:'print', text:'<span class="glyphicon glyphicon-print"/>', titleAttr:'Imprimir registros'},
				{extend:'colvis', text:'<span class="glyphicon glyphicon-list-alt"/>', titleAttr:'Escolher colunas a serem exibidas'}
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
		oTable = $('#TableDados').DataTable();   //pay attention to capital D, which is mandatory to retrieve "api" datatables' object, as @Lionel said
		$('#pesquisar').keyup(function(){
			oTable.search($(this).val()).draw() ;
		})
			
	} );
	
	
	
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
	</script>
	<link href="/classes/style.css" rel="stylesheet" type="text/css">        
</head>
<style>
	.btnvale{
		z-index = 10;
		width:100px;
	}
	.thumb-image1{
		width: 100%;
	}
	.destino{
		margin-left:10px;
		margin-right:10px;		
		height:55px;
		border: 1px solid #cccccc;
		border-radius:5px;
	}
	
	table.table-bordered > tbody > tr > td{
		border:none !important;
	}
	
	.hide{
		visibility:hidden;		
	}
	.checkbox input, input[type="checkbox"]{
		height: 15px !important;
		width: 15px !important;
		display: inline;
	}
	label {
		margin: 0;
		width: auto !important;
	}
</style>
<body >	
	
	
	<div class='conteudo' id="conteudo">		

			<!-- CABEÇALHO -->		
						<!--Modal OPÇÕES-->
							<div class="modal alert" id="modalopcoes" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="false" data-backdrop="false">
								<div class="modal-dialog" style="">
									<div class="modal-content">
										<div class="modal-header">
											<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">x</span><span class="sr-only">Close</span></button>
											<h3 class="modal-title" id="lineModalLabel">Opções</h3>
										</div>
										<div class="modal-body">
											<button class="btn btn-default" data-dismiss="modal" onclick="editar()">Editar</button>						
											<button class="btn btn-default" data-dismiss="modal" onclick="excluir()">Excluir</button>	
										</div>
									</div>
								</div>
							</div>


							<!-- CABEÇALHO -->	
							<div align="center" style="padding-left:6px; padding-right:6px">
								<div align="center" class="panel panel-default" style="box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.5), 0 6px 10px 0 rgba(0, 0, 0, 0.15); margin-top:5px; text-align:center">

								<ul class="nav nav-tabs" style="margin-left:5px; margin-right:5px">
									<li id="tab_1" class="active"><a class="selected" href="/sgm/materiais/bordo/tabelas/aguardando_entrada.php">Aguardando entrada para reparo</a></li>
									<li id="tab_2"><a href="/sgm/materiais/bordo/tabelas/aguardando_reparo.php">Em processo de reparo</a></li>
									<li id="tab_3"><a href="/sgm/materiais/bordo/tabelas/reparado.php">Reparado</a></li>
									<li id="tab_4"><a href="/sgm/materiais/bordo/tabelas/sem_reparo.php">Sem reparo</a></li>
								</ul>

									<div align="center" class="panel-heading" style="text-align:center; background-color:#e6e6e6; height:50px" >
										<table border="0" class="" style=" background-color:#e6e6e6; padding:0px; margin:0px; color:Gray; padding:0px; margin:0px">
											<tr >																		
												<td align="left" >					
													<div class="form-group has-feedback" align="left" style="margin:0px; padding:0px;" >					
														<input type="text" id="pesquisar" name="pesquisar" class="form-control has-feedback" placeholder="Pesquisar texto" style="width:250px;"  >					
														<i style="color:gray" class="glyphicon text-default glyphicon-search form-control-feedback"></i>					
													</div>															
												</td>	
												<td align="center" >					
													<div align="left" style="padding-left:15px"><strong style="font-size:16px; font-weight:boldered;">Materiais aguardando entrada para reparo<strong>	</div>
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
														<tbody data-toggle="modal" data-target="#modaldados">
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

</body>
</html>