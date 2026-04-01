<?php
header('Content-Type:text/html;charset=utf-8');					//Configuração de idioma

session_start();
include($_SERVER['DOCUMENT_ROOT']."/sgm/menu.php");
include($_SERVER['DOCUMENT_ROOT']."/sgm/caderno/controles/dados_caderno.php");	

//captura a supervisao do usuario se nenhum parametro foi passado ainda
$_SESSION['ID_SUPERVISAO_CADERNO'] = $_SESSION['ID_SUPERVISAO'];

//checa se usuário é PCM
$permitido = checapermissao(18); 
if (!$permitido) echo "<script>alert('Acesso restrito a PCM´s da Eletroeletrônica.'); location='/sgm/caderno/'</script>";

mysqli_select_db($con, "CADERNO_DIGITAL");
?>
<!DOCTYPE html>
<html lang="en">
<body >
	<script language="javascript">	
		var table_dados;		
		var fileajax = '/classes/caderno/executantes_servicos_ajax.php?ap=1';	
		var datas;				
		$(document).ready(function() {							
			//calcula tamanho da table em relação ao height do screen 
			var screenh = screen.height - 411;	
			
			//TABELA SERVIÇOS EM ANDAMENTO
			table_dados = $('#table_dados').DataTable({						
				dom: 'Brtip',
				"ajax":fileajax,				
				scrollY:screenh ,				
				//scrollX:true,
				paginate: false,
				colReorder: true,
				filter: false,	
				filter: true,
				"order": [1],
				"columnDefs": [					
					{"targets": [ 0 ],"visible": false, "searchable": false}
				],
				
				processing:true,										
				columns: [
					{ "title":"Código","data": "ID_SERVICO" },
					{ "title":"OM","data": "DS_OM" },
					{ "title":"Operação","data": "OPERACAO"},
					{ "title":"Unidade","data": "UN", "defaultContent": "H" },
					{ "title":"Centro de<br>trabalho","data": "DS_CENTRO_TRABALHO"},
					{ "title":"Centro","data": "CE", "defaultContent": "4069" },
					{ "title":"Nº Pessoal SAP","data": "NR_SAP"},
					{ "title":"Data Início","data": "DT_SERVICO" },	
					{ "title":"Hora Início","data": "HR_INICIO" },
					{ "title":"Data Fim","data": "DT_SERVICO" },	
					{ "title":"Hora Fim","data": "HR_FIM" },					
					{ "title":"Confirmação<br>final","data": "NP", "defaultContent": "" },
					{ "title":"Há trabalho<br>Restante","data": "NP", "defaultContent": "Não" },
					{ "title":"Observação","data": "NP", "defaultContent": "" },
					{ "title":"Executado","data": "NP", "defaultContent": "" },					
				],								
				buttons: [									
					{extend:'print', text:'<i class="fa fa-print "></i>', titleAttr:'Imprimir registros'},
					{extend:'excel', text:'<i class="fa fa-download"></i>',title: 'Caderno', titleAttr:'Download dos registros em excel'},					
				],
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
		
		function marcar(){			
			var totalrows = table_dados.data().count();
			var linha = 0;
			var codigo = "";
			var str = "?acao=marcar";
						
			if (totalrows == 0) {
				msgalert("Não há registros para marcar.Efetue filtros para pesquisar.");
				return;				
			}
			
			var confirma = confirm("Deseja realmente marcar todos os registros da lista como 'APROPRIADOS'?");
			if (!confirma) return;			
			
			//varre todas as linhas da tabela exibida
			for (x=0; x< totalrows; x++){
				linha = table_dados.row( x ).index();
				codigo = table_dados.cell(linha, 0).data(); 
				str += "&v"+x+"="+codigo;
			}		
						
			if (window.XMLHttpRequest) {
				// code for IE7+, Firefox, Chrome, Opera, Safari
				xmlhttp = new XMLHttpRequest();
			} else {
				// code for IE6, IE5
				xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
			}
			xmlhttp.onreadystatechange = function() {
				if (this.readyState == 4 && this.status == 200) {
					var str = this.response
										
					if (str.indexOf('sucesso') > -1){
						table_dados.ajax.url(fileajax).load();	
						msgalert("OS REGISTROS SELECIONADOS FORAM MARCADOS COMO 'APROPRIADOS'.")
					}				
					
					if (str.indexOf('erro') > -1){
						msgalert("Erro ao marcar registros como apropriados.");
						//msgalert(str);
					}
				}
			};
			str = "/sgm/caderno/controles/controles_ajax.php" + str;			
			xmlhttp.open("GET",str,true);
			xmlhttp.send();	
		}
		
		function filtrar(){
			var opcao = document.getElementById("sl_filtros").value;
			var sup = document.getElementById("sl_supervisoes").value; 	
			var str = fileajax;
			
			//FILTRO POR SUPERVISAO
			str +="&s=" + sup;
			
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
			str = fileajax + "&di=" + dataini + "&df=" + datafim;				
			table_dados.ajax.url(str).load();				
		}
		
			
		$(function() {
			$( "#dataini" ).datepicker({format: "dd/mm/yyyy"}).datepicker("setDate",'now');;			
			$( "#datafim" ).datepicker({format: "dd/mm/yyyy"}).datepicker("setDate",'now');;	
			
			$('#dataini').datepicker().on('changeDate', function (ev) {
				$('.datepicker').hide();
			});
			$('#datafim').datepicker().on('changeDate', function (ev) {
				$('.datepicker').hide();
			});	
		});
		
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
		
		function confirmacao_final(){
			var table = document.getElementById("table_dados");
			for (var i = 1, row; row = table.rows[i]; i++) {		//varre as linhas
			   
				var OM1 = row.cells[0].innerHTML; 					//lê a coluna com OM				
				var ProxRow = table.rows[i+1];						//lê a próxima coluna
				var OM2 = ProxRow.cells[0].innerHTML;
								
				if(OM1 == OM2) row.cells[10].innerHTML = "Não";		//CASO HAJA OUTRA LINHA COM A MESMA OM 
				else row.cells[10].innerHTML = "Sim";				//SE NÃO HOUVER OUTRA LINHA COM A MESMA OM
			}	
		}
		window.onload = function() {
			setTimeout(function(){	
				confirmacao_final();
			},500);						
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
		#table_dados{cursor:pointer !important;}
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
	
	<div class='conteudo' id="conteudo">	
		<div class="menu_caderno">
		
			<table border=0 align="left" width="100%">
				<tr>
					<td width=30>
						<img src="/images/sap.png" width=50 height=50/>
					</td>
					<td width=300><div align="left"  style="padding-bottom:10px; margin-left:10px"><h3><i>OM´s a apropriar</i></h3></div></td>					
					<td width=100>
						<button class="btn btnvale" style=" margin: 3px; width: 250px; margin-left:30px" onclick="marcar()" ><i class="fa fa-check"></i> Marcar todos como apropriado</button>
					</td>
					<td width=100></td>
					<td/>
					<td width=65>
						Filtrar por 
					</td>
					<td width=200>						
						<select id="sl_filtros" class="form-control" style="width:200px; margin-left:3px; margin-right:10px" onchange="filtrar()">
							<option value=0>Todos do ano</option>
							<option value=1>Passagens de serviço abertas</option>
							<option value=2>Hoje</option>
							<option value=3>Ontem</option>
							<option value=4>Mês</option>
							<option value=5>Mês passado</option>
							<option value=6>Datas</option>
							<option value=7>Deletados</option>
							<option value=8>Sem OM</option>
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
			<table align="center" width="100%" class="cell-border hover compact nowrap" id="table_dados" cellspacing="0" >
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
				</tfoot>
			</table>					
		</div>		
	</div>
	
	<div class="div_btns">
		<?php include($_SERVER['DOCUMENT_ROOT']."/sgm/caderno/tabs.php"); ?>
		<script>$("#btn_apropriar").addClass('btn-warning active');</script>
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