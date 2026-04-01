<?php
header('Content-Type:text/html;charset=utf-8');					//Configuração de idioma
header('Access-Control-Allow-Origin: "*"'); 
session_start();
include($_SERVER['DOCUMENT_ROOT']."/sgm/menu.php");
include($_SERVER['DOCUMENT_ROOT']."/sgm/caderno/controles/dados_caderno.php");	


//captura a supervisao do usuario se nenhum parametro foi passado ainda
$_SESSION['ID_SUPERVISAO_CADERNO'] = $_SESSION['ID_SUPERVISAO'];

mysqli_select_db($con, "CADERNO_DIGITAL");
?>
<!DOCTYPE html>
<html lang="en">
<body >
	<script language="javascript">	
		var table_dados;		
		var fileajax = 'http://172.31.33.1:88/mobloc/model/json/get_previsao_chegada.php';	
		var datas;				
		$(document).ready(function() {							
			
			var xmlhttp = new XMLHttpRequest();
			xmlhttp.onreadystatechange = function() {
			  if (this.readyState == 4 && this.status == 200) {
				var myObj = JSON.parse(this.responseText);
				document.getElementById("demo").innerHTML = myObj.name;
			  }
			};
			xmlhttp.open("GET", "http://172.31.33.1:88/mobloc/model/json/get_previsao_chegada.php", true);
			xmlhttp.send(); 
			
			
			//TABELA SERVIÇOS EM ANDAMENTO
			/*table_dados = $('#table_dados').DataTable({						
				dom: 'flBrtip',
				"ajax":fileajax + '?o=2',
				displayLength: 25,	
				scrollY:screenh ,				
				scrollX:true,
				paginate: true,
				colReorder: true,
				filter: true,	
				filter: true,
				"order": [0],
				
				type: 'GET',
				crossDomain: true,
				dataType: 'jsonp',
				//success: function() { alert("Success"); },
				//error: function() { alert('Failed!'); },
				//beforeSend: setHeade,
				
				processing:true,										
				columns: [
					{ "title":"Loco","data": "locomotiva" },									
					{ "title":"Frota","data": "frota" },
				],								
				buttons: [
					{text: '<i class="fa fa-filter"></i>', titleAttr:'Remove filtros', action: function ( e, dt, node, config ) {limpafiltros();}},					
					{extend:'print', text:'<i class="fa fa-print "></i>', titleAttr:'Imprimir registros'},
					{extend:'excel', text:'<i class="fa fa-download"></i>',title: 'Caderno', titleAttr:'Download dos registros em excel'},					
				],
				"createdRow": function( row, data, dataIndex){
					if( data['DS_TIPO_SERVICO'] ==  "Passagem de Serviço" && data['BT_PASSAGEM_CONCLUIDA'] == '0'){
						$(row).addClass('passagem_servico');
					}					
				},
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
			*/
			
			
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
			table_dados.ajax.url(fileajax).load(); 
		}	
		
		
		
		var novo = false;	//sinaliza que não é um registro novo
		function novo_servico(){
			novo = true;	//sinaliza que é um registro novo
			limpa_campos();			
			$("#modaldados").modal("show");	
			$('.nav-tabs a[href="#menu0"]').tab('show');
			document.getElementById('btn_ps').style.display = 'none';
			document.getElementById('btn_excluir').style.display = 'none';
			document.getElementById('tab_executantes').style.visibility = 'hidden';
			document.getElementById('tr_usuario_lancou').style.visibility = 'hidden';
		}
		
		function filtrar(){
			var opcao = document.getElementById("sl_filtros").value;
			var sup = document.getElementById("sl_supervisoes").value; 	
			var str = fileajax;
			
			//FILTRO POR SUPERVISAO
			str +="?s=" + sup;
			
			//OPÇÕES DE FILTRO
			if (opcao == 0) ;								//Tudo do ano
			if (opcao == 1) str += "&o=1";					//passagems de serviço em aberto
			if (opcao == 2) str += "&o=2";					//serviços de hoje
			if (opcao == 3) str += "&o=3";					//serviços de ontem
			if (opcao == 4) str += "&o=4";					//Mes atual
			if (opcao == 5) str += "&o=5";					//Mes passado
			if (opcao == 6) {								//passagems de serviço em aberto
				$("#modaldatas").modal("show");	
				return;
			}									
			if (opcao == 7) str += "&o=7";					//Deletados			
			if (opcao == 8) str += "&o=8";					//Sem OM	
			
			table_dados.ajax.url(str).load(); 
		}
		
		function filtra_datas(){						
			var str = "";	
			var dataini = formatadata(document.getElementById("dataini").value); 				
			var datafim = formatadata(document.getElementById("datafim").value);   
				
			//data ini e data fim
			if (dataini.length <10 || datafim.length < 10){	
				msgalert("Preencha DATA INÍCIO e DATA FIM corretamente.");
				return;
			}						
			str = fileajax + "?di=" + dataini + "&df=" + datafim;				
			table_dados.ajax.url(str).load();				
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
		
		//window.onload = function() {
			//table_dados.columns.adjust().draw();
			
			//table_dados.columns.adjust().responsive.recalc();
			
		//}
		
		//Carrega supervisões da GESEG
		set_supervisao();
		function set_supervisao(){			
			$('#sl_supervisoes').html('');
			$.getJSON("/classes/locacao/supervisoes_ajax.php?w=1", function(result){
				$('#sl_supervisoes').append($('<option>').text("Todas").attr('value', 0));	
				for(i = 0; i< result.data.length; i++){   
					$('#sl_supervisoes').append($('<option>').text(result.data[i].NM_SUPERVISAO).attr('value', result.data[i].ID_SUPERVISAO));					
				}
				document.getElementById("sl_supervisoes").value = "<?php echo $_SESSION['ID_SUPERVISAO']; ?>";
			});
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
										<input type="date" class="form-control" maxlength="10" name="dataini" id="dataini" placeholder="__/__/____" onKeyPress="return DataBarras('dataini', event)" >
									</div>
								</td>
							</tr>
							<tr>
								<td width="" colspan="2">
									<div class="form-group">
										<label for="datafim">Data fim  </label>					
										<input type="date" class="form-control" maxlength="10" name="datafim" id="datafim" placeholder="__/__/____" onKeyPress="return DataBarras('datafim', event)" >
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
	
	<div id="demo"></div>
	
	<div class='conteudo' id="conteudo">	
		<div class="menu_caderno">
		
			<table border=0 align="left" width="100%">
				<tr>
					<td width=30>
						<img src="/images/caderno.png" width=50 height=50/>
					</td>
					<td width=200><div align="left"  style="padding-bottom:10px; margin-left:10px"><h3><i>Caderno Digital</i></h3></div></td>					
					<td width=100>
						<button class="btn btnvale" style="width:100px; margin: 3px; margin-left:30px" onclick="novo_servico()" ><i class="fa fa-plus-circle"></i> Novo</button>
					</td>
					<td width=100>
						<button class="btn btnvale" style="width:150px; margin: 3px; margin-left:30px" onclick="location='controles/importar_om.php'" ><i class="fa fa-upload"></i> Importar OM´s</button>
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
							<option value=0>Todos do ano</option>							
							<option value=6>Entre Datas</option>
							<option value=7>Deletados</option>
							<option value=8>Sem OM</option>
							<option value=1>Passagens de serviço abertas</option>
						</select>	
					</td>
					<td align="right" width=20>
						Supervisão
					</td>
					<td align="right" width=150>
						<select id="sl_supervisoes" class="form-control" style="width:190px; margin-left:3px" onchange="filtrar()" />							
					</td>
					
				</tr>
			</table>
		</div>
		
		<div class="tbl_principal">								
			<table align="center" class="cell-border hover compact nowrap" id="table_dados" cellspacing="0" >
				<thead>                
				</thead>
				<tbody data-toggle="modal" data-target="#modaldados">					
				</tbody>
				<tfoot>	
					<th></th>
					<th></th>
																		
				</tfoot>
			</table>					
		</div>		
	</div>
	<div class="div_btns">
		<?php include($_SERVER['DOCUMENT_ROOT']."/sgm/caderno/tabs.php"); ?>
		<script>$("#btn_caderno_digital").addClass('btn-warning active');</script>
	</div>
	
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