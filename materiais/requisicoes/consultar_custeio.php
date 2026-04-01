<?php	
	include($_SERVER['DOCUMENT_ROOT']."/sgm/menu.php");	
	include($_SERVER['DOCUMENT_ROOT']."/classes/rodape.php");

	session_start();	
	$_SESSION['caller'] = "/sgm/materiais/requisicoes/index.php";
	checalogin();
	
	//checa se usuário é administrador ou não
	$administrador = checapermissao(8);
	$filtro = "?t=Custeio";
	$minhas = "";	
	$todas = "";
	if (!$administrador){
		$filtro = "?t=Custeio";
		$minhas = "active";
	}else{
		$todas = "active";
		$filtro = "?t=Custeio";
	}	

	//filtro por Status da requisiçao
	if (isset($_REQUEST['o']) && strlen($_REQUEST['o']>0)){
		$o = $_REQUEST['o'];	
		$filtro .= '&o='.$o;
	}else{
		$o = '1';
		$filtro .= '&o=1';
	}

?>
<!DOCTYPE html>
<html lang="en">
	<style>
		.btnvale, #btnvale{
			width:100px;
		}
		
		.totaldias{
			position:relative;
			top:85px;
			z-index:9000;
			color:#73C501;
		}

		.ptexto{		
			position:relative;	
			top:-25px;	
			font-weight:bold;
			color:gray;
		}
		
		/*efeito de fade do modal status*/
		#cf2 img{	
			-webkit-transition: opacity 0.5s ease-in-out;
			-moz-transition: opacity 0.5s ease-in-out;
			-o-transition: opacity 0.5s ease-in-out;
			transition: opacity 0.5s ease-in-out;
		}			
		#cf2 img.transparent{
			opacity:0;
		}	
		
		td, tr, th{
			max-width: 30ch;
			overflow: hidden;
			text-overflow: ellipsis;
			text-transform: capitalize !important;
		}
		
		
	</style>
	<head>
		<script type="text/javascript" src="consultar_custeio.js"></script> 
				
		<script language="javascript">
			
			//define o menu ativo		
			$("#mnmateriais").addClass("active");
			
			//CARREGA A LIB DE DATATABLE
			var table;	
			var linhaselecionada;
			var ajaxfile = 'consultar_ajax.php'
			
			//calcula tamanho da table em relação ao height do screen (atual 45%) - regra de 3
			var screenh = screen.height * 40 / 100;			
			
			$(document).ready(function() {			
				//carrega DataTable com as opções 
				table = $('#TableDados').DataTable( {												
					
					dom: '<"toolbar">flBrtip',
					"ajax": ajaxfile+"<?php echo $filtro;?>",
					displayLength: 25,
					scrollY:screenh,
					scrollX:true,
					paginate: true,
					colReorder: true,
					filter: true,	
					processing:true,
					"columnDefs": [ 
						{"targets": 0,"orderable": false},
						{"targets": [0,2,11,17,18,19,20,21,22,23,24,25,27],"visible": true},
						
					],
					"order":[[1, "desc"]],
					columns: [
						{ "title":" ","data": "ID_REQUISICAO", "render": function ( data, type, row, meta ) { return '<a href="#" data-toggle="modal" data-target="#modalstatus" title="Ver opções do registro"><span class="glyphicon glyphicon-edit"/></a>';} },
						{ "title":"Código <br>solicitação", "data": "ID_REQUISICAO"},									//1
						{ "title":"Material","data": "DS_MATERIAL" },													//2
						{ "title":"Descrição","data": "DS_REQUISICAO" },						         		       	//3
						{ "title":"Equipamento","data": "DS_EQUIPAMENTO", "className":"campolargo"},     			    //4
						{ "title":"Subsistema","data": "DS_SUB_SISTEMA", "className":"campolargo"},     				//5
						{ "title":"Sistema","data": "DS_SISTEMA" },                            							//6
						{ "title":"Quantidade","data": "NR_QUANTIDADE" },                               				//7
						{ "title":"Valor Unitário","data": "NR_VALOR_UNITARIO" },                                       //8
						{ "title":"Valor total","data": "TOTAL_VALOR" },                     							//9
						{ "title":"Valor Unitário <br>final","data": "NR_VALOR_UNITARIO_FINAL" },            	        //10
						{ "title":"Total <br>final","data": "TOTAL_VALOR_FINAL" },						            	//11
						{ "title":"Requisitante","data": "NM_REQUISITANTE" },                                       	//12
						{ "title":"Solicitante","data": "NM_SOLICITANTE" },                                       		//13
						{ "title":"Data <br>solicitação RC","data": "DT_SOLICITACAO_RC" },  				          	//14
						{ "title":"Data <br>criacao RC","data": "DT_CRIACAO_RC" },                                  	//15
						{ "title":"Status","data": "DS_STATUS_VERIFICAR_RC", "className":"campolargo" },            	//16
						{ "title":"Número <br>requisição","data": "CD_REQUISICAO" },                                	//17
						{ "title":"Centro","data": "CD_CENTRO" },                                                   	//18
						{ "title":"Código Vale/ZIP","data": "CD_VALE_ZIP" },						                	//19
						{ "title":"Comprador","data": "DS_COMPRADOR", "className":"campolargo" },                   	//20
						{ "title":"Número <br>pedido","data": "CD_PEDIDO" },                                        	//21
						{ "title":"Data inicial <br>pedido","data": "DT_INICIAL_PEDIDO" },                          	//22
						{ "title":"Data <br>promessa","data": "DT_PROMESSA" },                                      	//23
						{ "title":"Fornecedor","data": "DS_FORNECEDOR", "className":"campolargo" },                 	//24
						{ "title":"Telefones","data": "DS_TELEFONES", "className":"campolargo" },                   	//25
						{ "title":"Data<br>entrega axo","data": "DT_ENTREGA_AXO" },                                 	//26
						{ "title":"Data<br>entrega sede","data": "DT_ENTREGA_SEDE" },                               	//27
						{ "title":"Observações","data": "DS_OBSERVACAO", "className":"campolargo" },					//28		
						{ "title":"Nº Linha SAP RC","data": "NR_LINHA_SAP_REQUISICAO"},                             	//29
						{ "title":"Nº Linha SAP <br>Pedido","data": "NR_LINHA_SAP_PEDIDO"},                          	//30
						{ "title":"Destinação","data": "DS_DESTINACAO"}                          						//31
						
					],                                                                                              
					buttons: [                                                                                      
						{text: '<span class="glyphicon glyphicon-filter"/>', titleAttr:'Remover filtros', action: function ( e, dt, node, config ) {limpafiltros();}},
						{text: '<span class="glyphicon glyphicon-calendar"/>', titleAttr:'Remover filtros', action: function ( e, dt, node, config ) {chamafiltros();}},
						{extend:'copyHtml5', text:'<span class="glyphicon glyphicon-paste"/>', titleAttr:'Copiar registros para Clipboard'},												
						{extend:'excel', text:'<span class="glyphicon glyphicon-download-alt"/>', title: 'Requisicoes', titleAttr:'Download dos registros em excel'},
						{extend:'print', text:'<span class="glyphicon glyphicon-print"/>', titleAttr:'Imprimir registros'},
						{text: '<span class="glyphicon glyphicon-eye-open"/>', titleAttr:'Exibir todas as colunas e registros', action: function ( e, dt, node, config ) {showfields();}},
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
				
				//evento onclick da table
				$('#TableDados tbody').on( 'click', 'tr', function () {
					if ( $(this).hasClass('selected') ) {
					//	$(this).removeClass('selected');
					}
					else {
						table.$('tr.selected').removeClass('selected');
						$(this).addClass('selected');
						linhaselecionada = table.row( this ).index();						
						status();
					}
				});		
				
				
				//redimensiona a Datatable apos transicao			
				$("#conteudo").parent().bind( 'transitionend', function() {							
					table.columns.adjust().responsive.recalc();
				});
				
				//Select personalizada dentro do DataTable
				// $("div.toolbar").html('<b>Exibir </b><select id="toolbar" onchange="select_tipo_requisicao(this.value)"><option value="Investimento">Investimento</option><option value="Custeio">Custeio</option><option value="TTM">TTM</option><option selected value="">Todos</option></select>');
				
			});
			
			
			window.onload = function() {
				//AJUSTE DO TAMANHO DAS COLUNAS				
				/*$('thead > tr> th:nth-child(2)').css({ 'min-width': '100px', 'max-width': '100px' });
				$('thead > tr> th:nth-child(4)').css({ 'min-width': '200px', 'max-width': '200px' });
				$('thead > tr> th:nth-child(6)').css({ 'min-width': '200px', 'max-width': '200px' });
				$('thead > tr> th:nth-child(16)').css({ 'min-width': '100px', 'max-width': '100px' });
				$('thead > tr> th:nth-child(17)').css({ 'min-width': '100px', 'max-width': '100px' });
				$('thead > tr> th:nth-child(18)').css({ 'min-width': '200px', 'max-width': '200px' });
				$('thead > tr> th:nth-child(22)').css({ 'min-width': '200px', 'max-width': '200px' });
				$('thead > tr> th:nth-child(23)').css({ 'min-width': '200px', 'max-width': '200px' });
				$('thead > tr> th:nth-child(26)').css({ 'min-width': '500px', 'max-width': '600px' });	*/
				
				setTimeout(function(){	
					document.getElementById("sl_filtros").value = "<?php echo $o;?>";
				},500);

				//encolhe o sidebar
				$('#sidebar').toggleClass('active');
				$('#conteudo').toggleClass('conteudo');
			};			
			
			function filtrar(){
			var opcao = document.getElementById("sl_filtros").value;
			var str = "";
			
			//OPÇÕES DE FILTRO
			if (opcao == 1) str = "?o=1";
			if (opcao == 2) str = "?o=2";
			if (opcao == 3) str = "?o=3";
			if (opcao == 4) str = "?o=4";			
			if (opcao == 5) str = "?o=5";
			if (opcao == 6) str = "?o=6";			
			if (opcao == 7) str = "?o=7";			
			if (opcao == 8) str = "?o=8";			
			if (opcao == 9) str = "?o=9";			
			if (opcao == 10) str = "?o=10";
			if (opcao == 11) str = "?o=11";


			
			location = "/sgm/materiais/requisicoes/consultar_custeio.php"+str;
		}
			
		</script>

	</head>
	
	<body>		
			
		<div class='conteudo' id="conteudo">	
		
			<!--Modal AJUDA-->
			<div class="modal alert" id="modalajuda" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="false" data-backdrop="true">
				<div class="modal-dialog" style="width:1300px; z-index:9999">
					<div class="modal-content">
						<div class="modal-header">
							<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">x</span><span class="sr-only">Close</span></button>
							<h5 class="modal-title" id="lineModalLabel">Ajuda</h5>
						</div>
						<div  class="modal-body">
							<div align="center">
								<img src="/sgm/images/status/ajuda.png"/>
							</div>
						</div>
					</div>
				</div>
			</div>
			
			
			<!--Modal OPÇÕES-->
			<div class="modal alert" id="modalopcoes" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="false" data-backdrop="false">
				<div class="modal-dialog" style="">
					<div class="modal-content">
						<div class="modal-header">
							<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">x</span><span class="sr-only">Close</span></button>
							<h5 class="modal-title" id="lineModalLabel">Opções</h5>
						</div>
						<div class="modal-body">
							<button class="btn btn-default" data-dismiss="modal" onclick="status()" data-toggle="modal" data-target="#modalstatus">Status</button>	
						</div>
					</div>
				</div>
			</div>
		
			<!--Modal FILTROS-->
			<div class="modal alert" id="modalfiltros" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true" >
				<div class="modal-dialog" style="width:1000px">
					<div class="modal-content">
						<div class="modal-header">
							<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">x</span><span class="sr-only">Close</span></button>
							<h5 class="modal-title" id="lineModalLabel">Filtros</h5>
						</div>
						<div class="modal-body">
							<form id="formdatas" name="formdatas" method="post" action="consultar.php">
								<div align="center">
								<table class="" border="0" width="952">
									<tr>
										<td width="" colspan="2">
											<div class="form-group">
												<label for="exampleInputEmail1">Data início</label>
												<input type="text" class="form-control" maxlength="10" name="dataini" id="dataini" placeholder="__/__/____" style="text-transform:uppercase" autofocus onKeyPress="return DataBarras('dataini', event)" >
											</div>
										</td>
										<td width="" colspan="2">
											<div class="form-group">
												<label for="datafim">Data fim  </label>					
												<input type="text" class="form-control" maxlength="10" name="datafim" id="datafim" placeholder="__/__/____" style="text-transform:uppercase"  onKeyPress="return DataBarras('datafim', event)" >
											</div>	
										</td>
									</tr>
									<tr>
										<td colspan="4">
											<div class="form-group">
												<label for="datafim">Opções de data:</label>&nbsp&nbsp					
												<input type="radio" checked name="radiodata" id="radiodata" value="solirc">&nbspSolicitação RC&nbsp&nbsp&nbsp&nbsp&nbsp   
												<input type="radio" name="radiodata" id="radiodata" value="criarc">&nbspCriação RC&nbsp&nbsp&nbsp&nbsp&nbsp       
												<input type="radio" name="radiodata" id="radiodata" value="inicial">&nbspInicial Pedido&nbsp&nbsp&nbsp&nbsp&nbsp																				 
												<input type="radio" name="radiodata" id="radiodata" value="promessa">&nbspPromessa&nbsp&nbsp &nbsp&nbsp&nbsp     
												<input type="radio" name="radiodata" id="radiodata" value="recebimento">&nbspRecebimento&nbsp&nbsp&nbsp&nbsp&nbsp
												<input type="radio" name="radiodata" id="radiodata" value="entrega">&nbspEntrega&nbsp&nbsp&nbsp&nbsp&nbsp        
											</div>	
										</td>
									</tr>									
								</table>
								</div>
								<div align="left" data-dismiss="modal"><a href="#" onclick="limpafiltros()"><img style="width:20px; height:20px" src="/images/delete.png"/>Limpar filtros </a></div>
								<hr>
								<button type="button" id="btnvale"  style="width:150px" title="Filtrar pelas datas selecionadas" class="btn btnvale center-block" onclick="aplicafiltros()">Filtrar</button>																		
							</form>							
						</div>
					</div>
				</div>
			</div>
			
			
			<!--Modal STATUS-->
			<div class="modal alert" id="modalstatus" name="modalstatus" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="false" data-backdrop="false" >
				<div class="modal-dialog" style="width:1300px">
					<div class="modal-content" >
						<div class="modal-header">
							<h5 class="modal-title" id="lineModalLabel">SGM</h5>
							<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">x</span><span class="sr-only">Close</span></button>					
							<div class="totaldias" align="right"><b><p id="dias1"></p></div>
						</div>
						
						
						<div class="modal-body">
							<div align="center">
								<table class="" border="0" style="margin-top:5px">
									<tr style="padding:0px; margin:0px; min-height:0px; height:20px;">
										<td width="248px"><div class="titulo" align="center">Solicitação da RC		 </div></td>
										<td width="248px"><div class="titulo" align="center">Criação da RC	 </div></td>
										<td width="248px"><div class="titulo" align="center">Criação do pedido		 </div></td>
										<td width="248px"><div class="titulo" align="center">Entrega do pedido	     </div></td>
										<td width="248px"><div class="titulo" align="center">Distribuição do pedido   </div></td>
									</tr>                                     
									<tr>                                      
										<td width="248px"><div class="titulo" align="center"><p id="dt_soli_rc">data1</p>		</div></td>
										<td width="248px"><div class="titulo" align="center"><p id="dt_cria_rc">data2</p>	 	</div></td>
										<td width="248px"><div class="titulo" align="center"><p id="dt_pedido">data3</p>		</div></td>
										<td width="248px"><div class="titulo" align="center"><p id="dt_entrega_axo">data4</p>	    </div></td>
										<td width="248px"><div class="titulo" align="center"><p id="dt_entrega_sede">data5</p></div></td>
									</tr>
									<tr class="fundocheck">
										<td><div align="center"><img class="check" id="img1" src="/sgm/images/status/direita_verde.png"></img></div></td>
										<td><div align="center"><img class="check" id="img2" src="/sgm/images/status/cheio_cinza.png"></img></div></td>
										<td><div align="center"><img class="check" id="img3" src="/sgm/images/status/cheio_cinza.png"></img></div></td>
										<td><div align="center"><img class="check" id="img4" src="/sgm/images/status/cheio_cinza.png"></img></td></div>
										<td><div align="center"><img class="check" id="img5" src="/sgm/images/status/esquerda_cinza.png"></img></td></div>
									</tr>
								</table>	
								<table class="" border="0" width="1240">
									<tr>
										<td width="50"></td>
										<td width="112"></td>
										<td width="112">
											<div align="center" class="divtexto"> 
												<p class="ptexto" id="dias2"></p>
											</div>
										</td>
										<td width="112"></td>
										<td width="112">
											<div align="center" class="divtexto">
												<p class="ptexto" id="dias3"></p>
											</div>
										</td>
										<td width="112"></td>
										<td width="112">
											<div align="center" class="divtexto">
												<p class="ptexto" id="dias4"></p>
											</div>
										</td>
										<td width="112"></td>
										<td width="112">
											<div align="center" class="divtexto">
												<p class="ptexto" id="dias5"></p>
											</div>
										</td>
										<td width="112"></td>
										<td width="50"></td>								
									</tr>
								</table>
								
								<table class="table table-bordered" border="0" width="1240">
									<tr>
										<td><div align="left"><b>Requisitante: 				<br></b><span id="texto1"/></td>
										<td><div align="left"><b>Solicitante: 				<br></b><span id="texto2"/></td>
										<td><div align="left"><b>Qtd: 				<br></b><span id="texto3"/></td>
										<td><div align="left"><b>valor unitário:  			<br></b><span id="texto4"/></td>
										<td><div align="left"><b>Total:  					<br></b><span id="texto5"/></td>									
									</tr>
									<tr>
										<td><div align="left"><b>Comprador: 				<br></b><span id="texto6"/></td>
										<td><div align="left"><b>Data inicial pedido: 		<br></b><span id="texto7"/></td>									
										<td><div align="left"><b>Número pedido: 			<br></b><span id="texto8"/></td>
										<td><div align="left"><b>Data promessa: 			<br></b><span id="texto9"/></td>
										<td><div align="left"><b>Status: 					<br></b><span id="texto10"/></td>
									</tr>
									<tr>
										<td><div align="left"><b>Descrição: 				<br></b><span id="texto11"/></td>
										<td><div align="left"><b>Fornecedor: 				<br></b><span id="texto12"/></td>
										<td><div align="left"><b>Telefones: 				<br></b><span id="texto13"/></td>
										<td colspan="2"><div id="divobs" align="left"><b>Observações: 	<br></b><span id="texto14"/></td>																	
									</tr>
									<tr>
										<td><div align="left"><b>ID Material: 				<br></b><span id="texto15"/></td>
										<td><div align="left"><b>Equipamento: 				<br></b><span id="texto16"/></td>
										<td><div align="left"><b>Sub sistema: 				<br></b><span id="texto17"/></td>
										<td><div align="left"><b>Sistema: 					<br></b><span id="texto18"/></td>																	
										<td><div align="left"><b>Fabricante: 				<br></b><span id="texto19"/></td>																	
									</tr>
									<tr>
										<td colspan=5>
											<div align="left"><b>Destinação: 				<br></b><span id="texto20"/></td>
										</td>
									</tr>
								</table>
								<br>	
								<button align="middle" class="btn btn-default btnvale" data-dismiss="modal" onclick="editarCusteio()">Editar</button>						
								<!--button align="middle" class="btn btn-default btnvale" data-dismiss="modal" onclick="excluir()">Excluir</button-->
								<button align="middle" class="btn btn-default btnvale" onclick="ajuda()">Ajuda</button>	
								<button align="middle" class="btn btn-default btnvale" data-toggle="modal" data-target="#modalajuda">Fluxo</button>
								<button align="middle" class="btn btn-default btnvale" data-dismiss="modal">Fechar</button>							
							</div>						
						</div>
					</div>
				</div>
			</div>
			
			<!--
			<div id="loading" class='top' align="center">
				<img id="loading" class="top" src='/sgm/images/loader.gif'/>
			</div -->		
			
			
			<!--TABS-->
			<ul class="nav nav-tabs">
				<li id="li_minhas" class="<?php echo $minhas; ?>"><a onclick="select_abas('minhas')"href="#">Minhas solicitações</a></li>
				<li id="li_todas" class="<?php echo $todas; ?>"><a onclick="select_abas('todas')" href="#">Todas</a></li>						
			</ul>
			
			
			<div class="grande-tab" >
				<br>
				<!--TABS-->
				<ul class="nav nav-tabs" style="margin-left:5px; margin-right:5px">
					<li id="tab_1" title="Consultar requisições de Investimento"><a href="consultar.php">Investimento</a></li>
					<li id="tab_2" title="Consultar requisiçoes de Custeio" class="active"><a class="selected"  href="consultar_custeio.php">Custeio</a></li>
					<li id="tab_2" title="Consultar requisiçoes TTM"><a  href="consultar_ttm.php">TTM</a></li>
					<li id="tab_2" title="Consultar requisiçoes por solicitações"><a  href="consultar_solicitacoes.php">Solicitações</a></li>
					<li>
						<select id="sl_filtros" class="form-control" style="width:200px; margin-left:3px; margin-right:10px" onchange="filtrar()">
							<option value="11">Todos os status</option>
							<option value="1">Solicitação nova</option>
							<option value="2">Aguardando solicitante</option>
							<option value="3">RC no prazo</option>
							<option value="4">RC atrasada</option>
							<option value="5">Pedido no prazo</option>
							<option value="6">Pedido atrasado</option>
							<option value="7">Entrega no Axo</option>
							<option value="8">Cancelado</option>
							<option value="9">Aguardando TTM</option>
							<option value="10">Entregue na sede</option>
						</select>
					</li>
				</ul>									
				
				<!-- CABEÇALHO -->		
				<div align="center" >
					<div align="center" class="panel panel-default" style="margin-left:5px; margin-right:5px">
						<div class="panel-body">
							
							<table id="TableDados" width="99%" name="TableDados" align="center" border="0" class="display cell-border order-column hover compact nowrap" >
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
								<tbody id="dados" name="dados" data-toggle="modal" data-target="#modalstatus">	
								</tbody>
							</table>
									
								
						</div>
					</div>
				</div>	
			
			</div>
			<br>
			<br>
		</div>
	</body>
	
	</div>
</html>