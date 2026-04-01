<?php
header('Content-Type:text/html;charset=utf-8');					//Configuração de idioma

session_start();

include($_SERVER['DOCUMENT_ROOT']."/sgm/demandas/sidebar/sidebar.php");	
include($_SERVER['DOCUMENT_ROOT']."/sgm/demandas/controles/dados.php");	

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
			<li id=""class="active" ><a class="selected" style="background-color:#F8F9FA;" href="#">Minhas demandas</a></li>
			<li id="" ><a href="demandas_status.php">Ver por status</a></li>							
			<li id="" ><a href="demandas_executantes.php">Ver por executantes</a></li>				
			<li id="" ><a href="demandas_todas.php">Ver todas</a></li>							
		</ul>
		
		
		<div class="grande-tab" >
			<br><br>
			<!--TABS-->
			<ul class="nav nav-tabs" style="margin-left:5px; margin-right:5px">
				<li id="tab_1" ><a href="/sgm/demandas/incluir.php">Nova demanda</a></li>
				<li id="tab_2" ><a href="/sgm/demandas/demandas_cadastrei.php">Demandas que cadastrei</a></li>
				<li id="tab_3" class="active"><a class="selected" href="#">Minhas demandas</a></li>			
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
								<th></th>																					
								<th></th>																					
							</tfoot>
							<tbody data-toggle="modal" data-target="#modaldados">	
							</tbody>
						</table>
					</div>
				</div>
			</div>			
		</div>		
	</div>
	
	<script language="javascript">				
		var table_minhas;				
		var file_minhas = '/classes/demandas/demandas_minhas_ajax.php';	
		
		function info_table(){
			msgalert("A aba 'MINHAS DEMANDAS' exibe suas demandas ativas. \n\nExibe todas EXCETO as com status igual 'CONCLUÍDAS', 'RECUSADAS' e 'EXCLUÍDAS'.");
		}
		
		window.onload = function() {
			//AJUSTE DO TAMANHO DAS COLUNAS
			//$('thead > tr> th:nth-child(1)').css({ 'min-width': '50px', 'max-width': '50px' });
			table_dados.columns.adjust().responsive.recalc();
			/*setTimeout(func, 500);
			function func() {				
				if (table_minhas.cell(0, 0).data().length > 0)
					document.getElementById('total_minhas').innerHTML = '('+ table_minhas.data().count() +')';
				else
					document.getElementById('total_minhas').innerHTML = '(0)';
			}*/
		}
		
		//atualiza a table 
		var tabatual = "x";				
		function select_tab(tab){	
			table_minhas.ajax.url(file_minhas).load();
			//show_loading('700');	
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
				"order":[[0, "desc"]],
				columns: [
					{ "title":"Código","data": "ID_DEMANDA" },
					{ "title":"Data <br>solicitação","data": "DT_SOLICITACAO" },
					{ "title":"Demanda","data": "DS_DEMANDA", "className":"campolargo" },	
					{ "title":"Criticidade","data": "DS_CRITICIDADE", "className":"campolargo" },
					{ "title":"Status","data": "DS_STATUS","className":"campolargo" },
					{ "title":"Previsão <br>início","data": "DT_INI_PREVISAO" },
					{ "title":"Previsão <br>fim","data": "DT_FIM_PREVISAO" }
						
				],
				buttons: [
					{text: '<i class="fa fa-filter"></i>', titleAttr:'Aplica/remove filtros', action: function ( e, dt, node, config ) {limpafiltros();}},
					{extend:'copyHtml5', text:'<i class="fa fa-copy"></i>', titleAttr:'Copiar registros para Clipboard'},
					{extend:'excel', text:'<i class="fa fa-download"></i>', title: 'download', titleAttr:'Download dos registros em excel'},
					{extend:'print', text:'<i class="fa fa-print "></i>', titleAttr:'Imprimir registros'},
					{text: '<i class="fa fa-info fa-lg"></i>', titleAttr:'Ajuda sobre a tabela de demandas', action: function ( e, dt, node, config ) {info_table();}}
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
			
			
			//evento on click da table
			$('#table_minhas tbody').on( 'click', 'tr', function () {
				if ( $(this).hasClass('selected') ) {
					//	$(this).removeClass('selected');
				}
				else {
					table_minhas.$('tr.selected').removeClass('selected');
					$(this).addClass('selected');
					linha = table_minhas.row( this ).index();						
					dados_linha('minhas', linha);
					//$("#modaldados").modal("show");
				}
			} );
			
			
			
			
			//redimensiona a Datatable apos transicao			
			$("#conteudo").parent().bind( 'transitionend', function() {							
				table_minhas.columns.adjust().responsive.recalc();
			});
			
		});	
		
		
	</script>
</body>
</html>