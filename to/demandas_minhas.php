<?php
header('Content-Type:text/html;charset=utf-8');					//Configuração de idioma

session_start();

include($_SERVER['DOCUMENT_ROOT']."/sgm/to/sidebar/sidebar.php");	
include($_SERVER['DOCUMENT_ROOT']."/sgm/to/controles/dados.php");	

checalogin();
?>
<!DOCTYPE html>
<html lang="en">
<style>

</style>
<body >	
	<div class='conteudo' id="conteudo">
		
		<!--TABS-->
		<ul class="nav nav-tabs">
			<li id=""class="active" ><a style="background-color:#F8F9FA;" href="#">Minhas demandas</a></li>
			<li id="" ><a href="demandas_status.php">Ver por status</a></li>							
			<li id="" ><a href="demandas_todas.php">Ver todas</a></li>							
		</ul>
				
		
		
		<div class="grande-tab" >
			<br><br>
			<!--TABS-->
			<ul class="nav nav-tabs" style="margin-left:5px; margin-right:5px">
				<li id="tab_1" ><a href="/sgm/to/incluir.php">Nova demanda</a></li>
				<li id="tab_2" ><a href="/sgm/to/demandas_cadastrei.php">Demandas que cadastrei</a></li>
				<li id="tab_3" class="active"><a href="#">Minhas demandas</a></li>			
			</ul>

						
			<!-- CABEÇALHO -->		
			<div align="center" >
				<div align="center" class="panel panel-default" style="margin-left:5px; margin-right:5px">
					<div class="panel-body">
						<table id="table_minhas" name="table_minhas" width="100%"align="center" border="0" class="display cell-border order-column hover compact nowrap" >
							<thead>	
							</thead>									
							<tfoot>										
								<th></th>
								<th></th>
								<th></th>
								<th></th>																					
								<th></th>																					
							</tfoot>
							<tbody>	
							</tbody>
						</table>
					</div>
				</div>
			</div>			
		</div>		
	</div>
	
	<script language="javascript">				
		var table_minhas;				
		var file_minhas = '/sgm/to/ajax/demandas_minhas_ajax.php';	
		
		
		
		window.onload = function() {
			//AJUSTE DO TAMANHO DAS COLUNAS
			$('thead > tr> th:nth-child(1)').css({ 'min-width': '50px', 'max-width': '50px' });
			
			setTimeout(func, 500);
			function func() {				
				if (table_minhas.cell(0, 0).data().length > 0)
					document.getElementById('total_minhas').innerHTML = '('+ table_minhas.data().count() +')';
				else
					document.getElementById('total_minhas').innerHTML = '(0)';
			}
		}
		
		//atualiza a table 
		var tabatual = "";				
		function select_tab(tab){	
			table_minhas.ajax.url(file_minhas).load();
			show_loading('700');	
		}
	
		function limpafiltros(){						
			//limpa textos dos selects
			var sl = "";
			for (x=1; x< 5; x++){
				sl = "#slfilter" + x;
				$(sl).val("");	
			}			
			table_minhas.ajax.url(file_minhas).load();	
			table_minhas.search('').columns('').search('').draw();
		}			
		
		//calcula tamanho da table em relação ao height do screen (atual 45%) - regra de 3
		var screenh = screen.height * 40 / 100;			
		
		$(document).ready(function() {			
			//carrega DataTable com as opções 
			table_minhas = $('#table_minhas').DataTable( {												
				
				dom: 'flBrtip',
				"ajax":file_minhas,
				displayLength: 25,
				scrollY:screenh,
				scrollX:true,
				paginate: true,
				colReorder: true,
				filter: true,	
				processing:true,				
				"order":[[1, "desc"]],
				columns: [
					{ "title":"Código","data": "ID_DEMANDA" },
					{ "title":"Data solicitação","data": "DT_SOLICITACAO" },
					{ "title":"Demanda","data": "DS_DEMANDA" },	
					{ "title":"Criticidade","data": "DS_CRITICIDADE" },
					{ "title":"Status","data": "DS_STATUS" }
						
				],
				buttons: [
					{text: '<i class="fa fa-filter"></i>', titleAttr:'Aplica/remove filtros', action: function ( e, dt, node, config ) {limpafiltros();}},
					{extend:'copyHtml5', text:'<i class="fa fa-copy"></i>', titleAttr:'Copiar registros para Clipboard'},
					{extend:'excel', text:'<i class="fa fa-download"></i>', titleAttr:'Download dos registros em excel'},
					{extend:'print', text:'<i class="fa fa-print "></i>', titleAttr:'Imprimir registros'}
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
				//"language": {"processing": "<img src='/sgm/images/loader.gif'/ >" }
				
			});
			
			$('#table_minhas tbody').on( 'click', 'tr', function () {				
				linha = table_minhas.row( this ).index();						
				dados_linha('minhas', linha);
				$("#modaldados").modal("show");
			} );	
			
			
			//redimensiona a Datatable apos transicao			
			$("#conteudo").parent().bind( 'transitionend', function() {							
				table_minhas.columns.adjust().responsive.recalc();
			});
			
		});	
		
		
	</script>
</body>
</html>