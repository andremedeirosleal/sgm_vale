<?php
header('Content-Type:text/html;charset=utf-8');					//Configuração de idioma

session_start();
include($_SERVER['DOCUMENT_ROOT']."/sgm/menu.php");
include($_SERVER['DOCUMENT_ROOT']."/sgm/anomalias/controles/dados_anomalia.php");	

//captura a supervisao do usuario se nenhum parametro foi passado ainda
$_SESSION['ID_SUPERVISAO_ANOMALIAS'] = $_SESSION['ID_SUPERVISAO'];

mysqli_select_db($con, "ANOMALIAS");

//filtros iniciais
$o = 4;		//filtro inicial = Mês atual
$s = $_SESSION['ID_SUPERVISAO'];	

//filtro de supervisao
if (isset($_REQUEST['o']) && strlen($_REQUEST['o']>0)){
	$o = $_REQUEST['o'];	
}
//filtro supervisao
if (isset($_REQUEST['s'])){
	$s = $_REQUEST['s'];	
}

$filtro = "?&o=" .$o;	 
$filtro .= "&s=" .$s; 


if (isset($_REQUEST['acao']) && strlen($_REQUEST['acao'])>0){
	$permissao = checapermissao(21); //Administrador de Anomalias	
	if ($permissao){		
		$id = $_REQUEST['codedit'];
		$acao = $_REQUEST['acao'];
				
		if ($acao == "excluir"){
			$sql = "UPDATE TBL_ANOMALIAS SET BT_EXCLUIDO = 1 WHERE ID_ANOMALIA = $id;";
			$query = mysqli_query($con, $sql);
			if ($query)echo "<script>alert('REGISTRO EXCLUÍDO COM SUCESSO!'); location='index.php'</script>";
			else echo "<script>alert('Erro ao excluir registro. Procure o administrador do sistema.');</script>";		
		}
	}else echo "<script>alert('SEU ACESSO NÃO POSSUI PERMISSÃO PARA ESSA OPERAÇÃO.');</script>";
}


?>
<!DOCTYPE html>
<html lang="en">
<body >

	<script language="javascript">	
		var table_dados;		
		var fileajax = '/classes/anomalias/anomalias_ajax.php';	
		var temp_fileajax = fileajax;
		var datas;	
		var ANOMALIA_SELECIONADA = "";			
		$(document).ready(function() {							
			//calcula tamanho da table em relação ao height do screen 
			//var screenh = screen.height - 442;	
			var screenh = screen.height * 40 / 100;	
			
			temp_fileajax = fileajax + "<?php echo $filtro?>";
			
			//TABELA ANOMALIAS			
			table_dados = $('#table_dados').DataTable({						
				dom: 'flBrtip',
				"ajax": temp_fileajax,
				displayLength: 50,	
				scrollY:screenh,				
				scrollX:true,
				paginate: true,				
				filter: true,					
				"order": [0],										
				columns: [
					{ "title":"Código","data": "ID_ANOMALIA" },
					{ "title":"Data da<br> inspeção ","data": "DT_INSPECAO" },
					{ "title":"Cadastrado por","data": "NM_USUARIO" },
					{ "title":"Sede","data": "NM_SIGLA_SUPERVISAO" },
					{ "title":"Sistema","data": "DS_SISTEMA" },
					{ "title":"Grupo","data": "DS_GRUPO"},
					{ "title":"Local","data": "DS_LOCAL" },
					{ "title":"Local de instalação","data": "DS_LOCAL_INSTALACAO" },
					{ "title":"Descrição do <br> local de instalação","data": "DS_COMPL_LOCAL_INSTALACAO" },
					{ "title":"Item","data": "DS_ITEM_ANOMALIA" },
					{ "title":"Solução","data": "DS_SOLUCAO" },
					{ "title":"Descrição da atividade","data": "DS_ATIVIDADE" },
					{ "title":"Descrição Detalhada","data": "DS_COMPLEMENTAR_ATIVIDADE" },
					{ "title":"Tipo","data": "TP_ANOMALIA" },
					{ "title":"Status do tipo","data": "DS_STATUS_TP" },
					{ "title":"Grau de Urgência","data": "NR_GRAU_URGENCIA"},
					{ "title":"Resp. pela execução","data": "NM_RESP_EXECUCAO" },
					{ "title":"Anomalia Padronizada","data": "DS_ANOMALIA_PADRONIZADA" },
					{ "title":"Trecho","data": "DS_TRECHO" },
					{ "title":"KM","data": "NR_KM" },
					{ "title":"Desligar LTR?","data": "DS_DESLIGAR_LTR" },
					{ "title":"Poste inicial ","data": "DS_POSTE_INICIAL" },
					{ "title":"Poste final ","data": "DS_POSTE_FINAL" },
					{ "title":"Acesso Sky?","data": "DS_ACESSO_SKY" },
					{ "title":"Tecnicos","data": "NR_QTD_TECNICOS" },
					{ "title":"Eletricistas","data": "NR_QTD_ELETRICISTAS" },
					{ "title":"Duração","data": "HR_DURACAO" },
					{ "title":"Impactante?","data": "DS_IMPACTANTE" },
					{ "title":"Materiais?","data": "BL_MATERIAIS" },
					{ "title":"OM","data": "NR_OM" },
					{ "title":"PRO","data": "DS_PRO" },
					{ "title":"Item PRO","data": "DS_ITEM_PRO" },
					{ "title":"Anexo","data": "DS_ANEXO_PRO" }
				],								
				buttons: [
					{text: '<i class="fa fa-filter"></i> Remove filtros', titleAttr:'Remove filtros', action: function ( e, dt, node, config ) {limpafiltros();}},					
					{extend:'print', text:'<i class="fa fa-print "></i> Imprimir', titleAttr:'Imprimir registros'},
					{extend:'excel', text:'<i class="fa fa-download"></i> Excel',title: 'Anomalias', titleAttr:'Download dos registros em excel'},	
					{text: '<span class="glyphicon glyphicon-search"></span> Ver Materiais', titleAttr:'Relatorio de materiais', action: function ( e, dt, node, config ) {relatorio_materiais();}},					
					{text: '<span class="glyphicon glyphicon-plus"></span> Incluir Anomalia', titleAttr:'Incluir Anomalia', action: function ( e, dt, node, config ) {incluir();}},					
				],
				"createdRow": function( row, data, dataIndex){
					if( data['DS_TIPO_SERVICO'] ==  "Passagem de Serviço" && data['BT_PASSAGEM_CONCLUIDA'] == '0'){
						$(row).addClass('passagem_servico');
					}					
				},
				initComplete: function (){						
					var x = 0;
					this.api().columns().every( function () {
						var column = this;
						var select = $('<select class="form-control slfilter" id="slfilter'+x+'"><option value=""></option></select>')
							.appendTo( $(column.footer()).empty())
							.on( 'change', function () {
								var val = $.fn.dataTable.util.escapeRegex($(this).val());			 
								column.search( val ? '^'+val+'$' : '', true, false ).draw();
							} );
			 
						column.data().unique().sort().each( function ( d, j ) {
							select.append( '<option value="'+d+'">'+d+'</option>' )
						} );
						
						x++;
					});
					//document.getElementById('slfilter0').style.visibility = "hidden";
				},
				"language": {"processing": "<img src='/sgm/images/loader.gif'/ >" }
			});		
		
			
			//evento on click da table
			$('#table_dados tbody').on( 'click', 'tr', function () {
				if ( $(this).hasClass('selected') ) {
					//	$(this).removeClass('selected');
				}
				else {
					novo = false;	//sinaliza que não é um registro novo
					table_dados.$('tr.selected').removeClass('selected');
					$(this).addClass('selected');
					linha = table_dados.row( this ).index();
					houvemudança = false;	//reset da variavel					
					dados_linha(linha);		
				}
			} );				
		});		
		
		
		function limpafiltros(tabela){						
			//limpa textos dos selects
			var sl = "";
			for (x=1; x< 16; x++){
				sl = "#slfilter" + x;
				$(sl).val("");	
			}		
			
			table_dados.search('').columns('').search('').draw();				
			table_dados.ajax.url(temp_fileajax).load(); 
		}			
		
		var novo = false;	//sinaliza que não é um registro novo
		function incluir(){
			novo = true;	//sinaliza que é um registro novo
			limpa_campos();
			$("#modaldados").modal("show");	
			$('.nav-tabs a[href="#menu0"]').tab('show');
			document.getElementById('btn_excluir').style.display = 'none';
			document.getElementById('tab_materiais').style.visibility = 'hidden';
		}
		
		function filtrar(){
			var opcao = document.getElementById("sl_filtros").value;
			var sup = document.getElementById("sl_supervisoes").value; 	
			var str = "";
			
			//FILTRO POR SUPERVISAO
			str +="?s=" + sup;
			
			//OPÇÕES DE FILTRO						
			if (opcao == 2) str += "&o=2";					//serviços de hoje
			if (opcao == 3) str += "&o=3";					//serviços de ontem
			if (opcao == 4) str += "&o=4";					//Mes atual
			if (opcao == 5) str += "&o=5";					//Mes passado
			if (opcao == 6) str += "&o=6";					//Todos do ano			
			if (opcao == 7) str += "&o=7";					//Todos do ano passado		
			if (opcao == 8) str += "&o=8";					//Deletados			
			if (opcao == 9) {								//Entre Datas
				$("#modaldatas").modal("show");	
				return;
			}		
			
			location = "index.php"+str;						
		}
		
		function filtra_datas(){
			var str = "";
			var sup = document.getElementById("sl_supervisoes").value; 	
			var dataini = formatadata(document.getElementById("dataini").value);
			var datafim = formatadata(document.getElementById("datafim").value);
				
			//data ini e data fim
			if (dataini.length <10 || datafim.length < 10){
				msgalert("Preencha DATA INÍCIO e DATA FIM corretamente.");
				return;
			}
			temp_fileajax = fileajax + "?di=" + dataini + "&df=" + datafim;
			str = temp_fileajax + "&s=" + sup;
			table_dados.ajax.url(str).load();
			$("#modaldatas").modal("hide");
		}
		
		
		$(function() {
			$( "#dataini" ).datepicker({format: "dd/mm/yyyy"}).datepicker("setDate",'now');
			$( "#datafim" ).datepicker({format: "dd/mm/yyyy"}).datepicker("setDate",'now');
			
			$('#dataini').datepicker().on('changeDate', function (ev) {
				$('.datepicker').hide();
			});
			$('#datafim').datepicker().on('changeDate', function (ev) {
				$('.datepicker').hide();
			});	
		});
		

		window.onload = function() {
			setTimeout(function(){	
				document.getElementById("sl_filtros").value = "<?php echo $o;?>";
				document.getElementById("sl_supervisoes").value = "<?php echo $s;?>";
				//temp_fileajax = fileajax + '?o=2';
				//table_dados.ajax.url(temp_fileajax).load();		
			},500);	
		}
		
		//Carrega supervisões da GESEG
		set_supervisao();
		function set_supervisao(){			
			$('#sl_supervisoes').html('');
			$.getJSON("/classes/locacao/supervisoes_ajax.php?w=1", function(result){
				$('#sl_supervisoes').append($('<option>').text("Todas").attr('value', 0));	
				for(i = 0; i< result.data.length; i++){   
					$('#sl_supervisoes').append($('<option>').text(result.data[i].NM_SUPERVISAO).attr('value', result.data[i].ID_SUPERVISAO));					
				}
				//document.getElementById("sl_supervisoes").value = "<?php echo $_SESSION['ID_SUPERVISAO']; ?>";
			});
		}
		
		//carrega os materiais e abre o modal
		function relatorio_materiais(){
			table_relatorio_materiais.ajax.url(file_relatorio_materiais).load();
			$('#modal_relatoriomateriais').modal('show');
		}

	</script>

	<style>
		.tbl_principal{
			margin:10px;
		}
		.cl1{
		  max-width: 100 !important;		  
		}
		.cl2{
		  max-width: 200 !important;		  
		}
		.cl3{
		  max-width: 400 !important;		  
		}
		table{cursor:auto !important}
		#table_dados{cursor:pointer !important; }
		#table_dados td{font-size:12px}
		#table_dados_length{
			margin-right: 20px;
			margin-top: 3px;			
		}
		.menu_caderno{
			margin:10px;			
			height:40px;			
		}
		.passagem_servico{			
			background-color:yellow !important;
		}		
		.navbar{margin-bottom:0px !important}
		
		select .form-control{
			background-color:red !important;
		}
		.div_btns{margin-left:10px !important;}		
	</style>
	
	<!--Modal datas-->
	<div class="modal alert" id="modaldatas" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true" >
		<div class="modal-dialog" style="width:600px">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="lineModalLabel">Filtros</h5>
					<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">x</span><span class="sr-only">Close</span></button>					
				</div>
				<div class="modal-body">
					<form id="formdatas" name="formdatas" method="post" action="consultar.php">
						<div align="center">
						<table class="" border="0" width="300px">
							<tr>
								<td width="" colspan="2">
									<div class="form-group">
										<label for="exampleInputEmail1">Data início</label>
										<input type="text" class="form-control" maxlength="10" name="dataini" id="dataini" placeholder="__/__/____" onKeyPress="return DataBarras('dataini', event)" >
									</div>
								</td>
							</tr>
							<tr>
								<td width="" colspan="2">
									<div class="form-group">
										<label for="datafim">Data fim  </label>					
										<input type="text" class="form-control" maxlength="10" name="datafim" id="datafim" placeholder="__/__/____" onKeyPress="return DataBarras('datafim', event)" >
									</div>	
								</td>
							</tr>															
						</table>
						</div>		
						<button type="button" id="btnvale"  style="width:150px" title="Filtrar pelas datas selecionadas" class="btn btnvale center-block" onclick="filtra_datas()">Filtrar</button>																		
					</form>							
				</div>
			</div>
		</div>
	</div>
	
	
	<div class='conteudo' id="conteudo">	
		<div class="menu_caderno">
		
			<table border=0 align="left" width="100%">
				<tr>
					<td width=30>
						<img src="/images/anomaly.png" width=70 height=70/>
					</td>
					<td width=300><div align="left"  style="padding-bottom:10px; margin-left:10px"><h3><i>Cadastro de Anomalias</i></h3></div></td>					
					<td width=100>
						
					</td>
					
					<td/>
					<td width=65>
						Filtrar por 
					</td>
					<td width=200>						
						<select id="sl_filtros" class="form-control" style="width:200px; margin-left:3px; margin-right:10px" onchange="filtrar()">
							<option value=2>Hoje</option>
							<option value=3>Ontem</option>
							<option value=4>Mês</option>
							<option value=5>Mês passado</option>
							<option value=6>Todos do ano</option>							
							<option value=7>Ano passado</option>							
							<option value=9>Entre Datas</option>
							<option value=8>Deletados</option>						
						</select>	
					</td>
					<td align="right" width="100px">
						Supervisão
					</td>
					<td align="right" width=160>
						<select id="sl_supervisoes" class="form-control" style="width:190px; margin-left:3px !important" onchange="filtrar()" />							
					</td>
				</tr>
			</table>
		</div>
		
		<div class="tbl_principal">								
			<table width="100%" align="center" class="cell-border hover compact nowrap" id="table_dados" cellspacing="0" >
				<thead>                
				</thead>
				<tbody data-toggle="modal" data-target="#modaldados">					
				</tbody>
				<tfoot>	
					<th></th>
					<th></th>
					<th></th>
					<th></th>
					<th></th>
					<th></th>
					<th></th>
					<th></th>
					<th></th>
					<th></th>
					<th></th>
					<th></th>
					<th></th>
					<th></th>
					<th></th>
					<th></th>
					<th></th>
					<th></th>
					<th></th>
					<th></th>
					<th></th>
					<th></th>
					<th></th>
					<th></th>
					<th></th>
					<th></th>
					<th></th>
					<th></th>
					<th></th>
					<th></th>
					<th></th>
				</tfoot>
			</table>					
		</div>		
	</div>
	<br><br>
	
	<script>
		//MODAL DRAG IN DROP
		$(".modal-header").on("mousedown", function(mousedownEvt) {
			var $draggable = $(this);
			var x = mousedownEvt.pageX - $draggable.offset().left,
				y = mousedownEvt.pageY - $draggable.offset().top;
			$("body").on("mousemove.draggable", function(mousemoveEvt) {
				$draggable.closest(".modal-dialog").offset({
					"left": mousemoveEvt.pageX - x,
					"top": mousemoveEvt.pageY - y
				});
			});
			$("body").one("mouseup", function() {
				$("body").off("mousemove.draggable");
			});
			$draggable.closest(".modal").one("bs.modal.hide", function() {
				$("body").off("mousemove.draggable");
			});
		});
	</script>
</body>
</html>