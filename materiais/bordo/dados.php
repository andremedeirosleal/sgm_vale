<!DOCTYPE html>
<html lang="en">
<style>	
	textarea{
		font-weight:normal;
	}
	.btnvale{
		width:100px;
		margin-bottom:10px;
	}
	
	.dados{
		background-color: white !important;
	}
	
	table.table-bordered > tbody > tr > td{
		border:none !important;
	}

</style>
	
    <!--Modal DADOS-->
	<div class="modal alert" id="modaldados" name="modaldados" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="false" data-backdrop="true" >
		<div class="modal-dialog modal-lg"  >
			<div class="modal-content" >
				<div class="modal-header">
					<h5 class="modal-title" id="lineModalLabel">Estoque	</h5>
					<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">x</span><span class="sr-only">Close</span></button>					
				</div>
				<div  class="modal-body">
					<div align="center">
						<div class="row">
							<div class="col-md-12">
									<div align="center" class="table-responsive">
										<br>
										<table align="center" class="hover compact" id="table_info_estoque" width="99%" cellspacing="0" >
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
											</tfoot>
											<tbody >									
											</tbody>
										</table>
									</div>
							</div>
						</div>
						<div class="row">

						</div>				
					</div>					
				</div>
			</div>
		</div>
	</div>

</body>

<script type="text/javascript">
	
	var table_info_estoque;
	var file_dados_estoque = '/classes/bordo/dados_reparo_ajax.php';	

	$(document).ready(function() {
			table_info_estoque = $('#table_info_estoque').DataTable( {												
			dom: 'WBrtlip', 
			"ajax":file_dados_estoque,
			displayLength: 5,
			paginate: true,
			colReorder: false,
			processing:true,
			filter: true,
			"order":[[1, "desc"]],						
			columns: [					
				{ "title":"Código do reparo","data": "ID_REPARO" },
				{ "title":"Número de série","data": "NR_SERIE" },
				{ "title":"Patrimônio","data": "NR_PATRIMONIO" },		
				{ "title":"Nota de Manutenção","data": "NR_NOTA_MANUTENCAO" },
				{ "title":"Usuario","data": "NM_USUARIO" },
				{ "title":"Descrição do reparo","data": "DS_REPARO" },
				{ "title":"Descrição do defeito","data": "DS_DEFEITO" }					
			],
			buttons: [
				{extend:'copyHtml5', text:'<span class="glyphicon glyphicon-paste"/>', titleAttr:'Copiar registros para Clipboard'},
				//{extend: 'collection',text: '<span class="glyphicon glyphicon-download-alt"/>',buttons: [ 'csv', 'excel', 'pdf' ], titleAttr:'Exportar registros para arquivo'},						
				{extend:'excel', text:'<span class="glyphicon glyphicon-download-alt"/>', titleAttr:'Download dos registros em excel'},
				{extend:'print', text:'<span class="glyphicon glyphicon-print"/>', titleAttr:'Imprimir registros'},
				// {extend:'colvis', text:'<span class="glyphicon glyphicon-list-alt"/>', titleAttr:'Escolher colunas a serem exibidas'}
			],	
			"language": {"processing": "<img src='/images/loader.gif'/ >" }
		});		
		});
</script>
</html>