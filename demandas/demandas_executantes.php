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
	.backg{
		
	}
</style>


<body >
	
	<div class='conteudo' id="conteudo">
		
		
		
		<!--TABS-->
		<ul class="nav nav-tabs" >
			<li id="" ><a href="demandas_minhas.php">Minhas demandas</a></li>
			<li id="" ><a href="demandas_status.php">Ver por status</a></li>							
			<li id="" class="active"><a class="selected" style="background-color:#F8F9FA;"  href="#">Ver por executantes</a></li>							
			<li id="" ><a href="demandas_todas.php">Ver todas</a></li>							
		</ul>		
		<div class="grande-tab" >
			<br><br>			
			<ul class="nav nav-tabs" style="margin-left:5px; margin-right:5px">
				<li id="tab_1" class="active" onclick="select_tab(this.id)"><a class="backg selected" href="#">Com executantes</a></li>
				<li id="tab_2" onclick="select_tab(this.id)"><a class="backg" href="#">Sem executantes</a></li>								
			</ul>
			<!-- CABEÇALHO -->		
			<div align="center" >
				<div align="center" class="panel panel-default" style="margin-left:5px; margin-right:5px">
					<div class="panel-body backg" >
						<table align="center" class="cell-border hover compact" id="table_dados" width="99%" cellspacing="0" >
							<thead>                
							</thead>
							<tfoot>
								<th/>
								<th/>
								<th/>
								<th/>							
								<th/>							
								<th/>							
								<th/>							
								<th/>							
								<th/>							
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
		var table_dados;		
		var file = '/classes/demandas/demandas_com_executantes_ajax.php';
		var tabatual = "tab_1";				
		
		function info_table(){
			msgalert("A aba 'VER POR EXECUTANTES' exibe todas as demandas agrupadas por executantes, sem filtro de status.");
		}
		
		function select_tab(tab){			
			document.getElementById('tab_1').className = "";
			document.getElementById('tab_2').className = "";					
			document.getElementById(tab).className = "active";
		
			if (tab == 'tab_1') {
				file = 	'/classes/demandas/demandas_com_executantes_ajax.php';
				table_dados.columns([1,2]).visible(true);
			}
			if (tab == 'tab_2'){
				file = '/classes/demandas/demandas_sem_executantes_ajax.php';
				table_dados.columns([1,2]).visible(false);
			}
						
			tabatual = tab;		//armazena a tab atual par possiveis reloads
			table_dados.ajax.url(file).load();
			
			//show_loading('700');	
		}
					
		$(document).ready(function() {					
			
			//TABELA DEMANDAS EM ANDAMENTO
			table_dados = $('#table_dados').DataTable( {												
				dom: 'flBrtip', 
				"ajax":file,
				displayLength: 10,
				paginate: true,
				colReorder: false,
				processing:true,
				filter: true,
				"columnDefs": [ 
						{"targets": 0,"orderable": false},
						{"targets": [0],"visible": false},
						
					],
				"order":[[0, "desc"]],						
				columns: [						
					{ "title":"Código","data": "ID_DEMANDA" },
					{ "title":"Matrícula","data": "CD_MATRICULA" },	
					{ "title":"Executante","data": "NM_EXECUTANTE" ,"className":"campolargo"},										
					{ "title":"Demanda","data": "DS_DEMANDA", "className":"campolargo" },
					{ "title":"Previsão <br>início","data": "DT_INI_PREVISAO" },
					{ "title":"Previsão <br>fim","data": "DT_FIM_PREVISAO" },					
					{ "title":"Criticidade","data": "DS_CRITICIDADE","className":"campolargo" },
					{ "title":"Status","data": "DS_STATUS" ,"className":"campolargo"},					
					{ "title":"Data <br>solicitação","data": "DT_SOLICITACAO" }
				],								
				buttons: [
					{text: '<i class="fa fa-filter"></i>', titleAttr:'Aplica/remove filtros', action: function ( e, dt, node, config ) {limpafiltros('andamento');}},
					{extend:'copyHtml5', text:'<i class="fa fa-copy"></i>', titleAttr:'Copiar registros para Clipboard'},
					{extend:'excel', text:'<i class="fa fa-download"></i>', titleAttr:'Download dos registros em excel'},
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
				//"language": {"emptyTable": "<img src='/images/loader.gif'/ >" }
			});		
			
			
			//evento on click da table
			$('#table_dados tbody').on( 'click', 'tr', function () {
				if ( $(this).hasClass('selected') ) {
					//	$(this).removeClass('selected');
				}
				else {
					table_dados.$('tr.selected').removeClass('selected');
					$(this).addClass('selected');
					linha = table_dados.row( this ).index();						
					dados_linha('status', linha);
					//$("#modaldados").modal("show");
				}
			} );
			
						
			
			//redimensiona a Datatable apos transicao
			//$("#conteudo").parent().one("webkitTransitionEnd otransitionend oTransitionEnd msTransitionEnd transitionend", function() {
			$("#conteudo").parent().bind( 'transitionend', function() {							
				table_dados.columns.adjust().responsive.recalc();
			});
			
		});
		
		window.onload = function() {
			//AJUSTE DO TAMANHO DAS COLUNAS
			//$('thead > tr> th:nth-child(1)').css({ 'min-width': '50px', 'max-width': '50px' });			
			table_dados.columns.adjust().responsive.recalc();
		}
	
	
		function limpafiltros(tabela){						
			//limpa textos dos selects
			var sl = "";
			for (x=1; x< 5; x++){
				sl = "#slfilter" + x;
				$(sl).val("");	
			}		
			
			table_dados.search('').columns('').search('').draw();				
			select_tab(tabatual);
		}				
	</script>
</body>
</html>