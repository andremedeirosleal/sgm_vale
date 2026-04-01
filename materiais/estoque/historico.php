<?php
header('Content-Type:text/html;charset=utf-8');					//Configuração de idioma
session_start();
include($_SERVER['DOCUMENT_ROOT']."/sgm/materiais/cadastros/sidebar/sidebar.php");				//inclui menu do caller
$_SESSION['caller'] = "/sgm/materiais/requisicoes/index.php";
checalogin();
?>


<script type="text/javascript">
	setPosicao();

	function setPosicao(){			
		$('#ID_POSICAO').html('');
		$.getJSON("/classes/locacao/posicoes_ajax.php", function(result){
			$('#ID_POSICAO').append($('<option>').text("Selecione uma posição").attr('value', ""));
			$('#ID_POSICAO').append($('<option>').text("Todas").attr('value', 0));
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
	var ajaxfile = '/classes/materiais/historico_ajax.php';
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
					
					// alert(table.cell(linha, 0).data());		
					// material_selecionado = table.cell(linha, 0).data(); 
					// table_info_estoque.ajax.url (file_dados_estoque+"?w="+material_selecionado).load();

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
				{ "title":"Codigo <br>Material", "data": "ID_MATERIAL"},
				{ "title":"Material", "data": "DS_MATERIAL"},
				{ "title":"Quantidade", "data": "NR_QTD"},
				{ "title":"Posição", "data": "DS_POSICAO"},
				{ "title":"Endereço", "data": "DS_ENDERECO"},
				{ "title":"Data Informada","data": "DT_INFO" },
				{ "title":"Data do Sistema","data": "DT_MOV" },
				{ "title":"Usuário","data": "NM_USUARIO" }
			],
			buttons: [
				//{extend:'copyHtml5', text:'<span class="glyphicon glyphicon-paste"/>', titleAttr:'Copiar registros para Clipboard'},
				//{extend: 'collection',text: '<span class="glyphicon glyphicon-download-alt"/>',buttons: [ 'csv', 'excel', 'pdf' ], titleAttr:'Exportar registros para arquivo'},						
				{extend:'excel', text:'<span class="glyphicon glyphicon-download-alt"/> Excel', title:'historico', titleAttr:'Download dos registros em excel'},
				{extend:'print', text:'<span class="glyphicon glyphicon-print"/> Imprimir', titleAttr:'Imprimir registros'},
				//{extend:'colvis', text:'<span class="glyphicon glyphicon-list-alt"/>', titleAttr:'Escolher colunas a serem exibidas'}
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
		<div class="grande-tab">	

			<!-- CABEÇALHO -->		
			<div >
				<div class="panel panel-default">
					<div class="panel-body">

					<form name="formdados" method="post" >

						<div class="row panel-heading">
							<h3>Histórico de movimentação</h3>
						</div>
						<br>
						<div class="row">	
							<div class="col-md-12">
								<select id="ID_POSICAO" name="ID_POSICAO" onchange="setEstoque(this.value)">									
								</select>
							</div>
						</div>			
						<br>						
					</div>
					</form>

					<?php
						echo'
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
									
									<div align="center" class="panel-heading" style="text-align:center; background-color:#e6e6e6; height:50px" >
										<table width="100%" border="0" class="" style=" background-color:#e6e6e6; padding:0px; margin:0px; color:Gray; padding:0px; margin:0px">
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
													<div align="left" style="padding-left:15px"><strong style="font-size:16px; font-weight:boldered;">Materiais cadastrados<strong>	</div>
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
													<table width="100%" id="TableDados" name="TableDados" align="center" border="0" class="display cell-border order-column hover compact" >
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
															<th/>
														</tfoot>
													</table>
												</form>
											</div>
										</div>
									</div>
								</div>
							</div>
						'; ?>
					</div>
				</div>
			</div>
		</div>		
		

</body>
</html>