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
	
	
		<div class="tbl_principal">		
			<!--TABS-->
			<ul class="nav nav-tabs">
				<li id="" ><a href="demandas_minhas.php">Minhas demandas</a></li>
				<li id="" ><a href="demandas_status.php">Ver por status</a></li>							
				<li id="" class="active"><a style="background-color:#F8F9FA;" href="demandas_todas.php">Ver todas</a></li>							
			</ul>
			<div class="grande-tab">
				<br><br>
				<!-- CABEÇALHO -->		
				<div align="center" style="margin:10px;" >					
						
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
	
	<script language="javascript">	
		var table_dados;		
		
		$(document).ready(function() {			
			var fileajax = '/to/ajax/demandas_todas_ajax.php';			
			
			$('#DT_CONCLUSAO').datepicker().on('changeDate', function (ev) {
				$('.datepicker').hide();
			});		
			
			$('#table_dados tbody').on( 'click', 'tr', function () {
				linha = table_dados.row( this ).index();						
				dados_linha('todas', linha);				
			} );
			
			//calcula tamanho da table em relação ao height do screen (atual 45%) - regra de 3
			var screenh = screen.height * 40 / 100;
			
			//TABELA DEMANDAS EM ANDAMENTO
			table_dados = $('#table_dados').DataTable( {												
				
				dom: 'flBrtip',
				"ajax":fileajax,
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
					{ "title":"Matrícula solicitante","data": "CD_MATRICULA" },
					{ "title":"Solicitante","data": "NM_SOLICITANTE" },
					{ "title":"Demanda","data": "DS_DEMANDA" },	
					{ "title":"Criticidade","data": "DS_CRITICIDADE" },
					{ "title":"Status","data": "DS_STATUS" },
					{ "title":"Descrição da conclusão","data": "DS_CONCLUSAO" },
					{ "title":"Data conclusão","data": "DT_CONCLUSAO" }			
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
				//"language": {"processing": "<img src='/images/loader.gif'/ >" }
			});		
			
			
			$('#table_dados tbody').on( 'click', 'tr', function () {
				linha = table_dados.row( this ).index();						
				dados_linha('todas', linha);				
			} );

			//redimensiona a Datatable apos transicao			
			$("#conteudo").parent().bind( 'transitionend', function() {							
				table_dados.columns.adjust().responsive.recalc();
			});
			
		});
		
		
		window.onload = function() {
			//AJUSTE DO TAMANHO DAS COLUNAS
			$('thead > tr> th:nth-child(1)').css({ 'min-width': '50px', 'max-width': '50px' });
			
			setTimeout(func, 500);
			function func() {
				document.getElementById('total_andamento').innerHTML = '('+ table_dados.data().count() +')';				
			}
		}
		
		//atualiza a table 
		var tabatual = "";				
		function select_tab(tab){	
			table_dados.ajax.url(fileajax).load();
			show_loading('700');	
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