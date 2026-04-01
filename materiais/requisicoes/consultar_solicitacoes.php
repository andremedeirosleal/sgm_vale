<?php	
	include($_SERVER['DOCUMENT_ROOT']."/sgm/materiais/sidebar/sidebar.php");	
	
	$_SESSION['caller'] = "/sgm/materiais/requisicoes/index.php";
	checalogin();
	
	//checa se usuário é administrador ou não
	$administrador = checapermissao(8);
	$filtro = "";
	$minhas = "";	
	$todas = "";
	if (!$administrador){
		$filtro = "?q=1";
		$minhas = "active";
	}else{
		$todas = "active";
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
		
		.campolargo{
			max-width: 300 !important;
			overflow: hidden !important;
			text-overflow: ellipsis !important;
			white-space: nowrap !important;
		}
		
		table.fixedHeader-floating{position:fixed !important;background-color:white}table.fixedHeader-floating.no-footer{border-bottom-width:0}table.fixedHeader-locked{position:absolute !important;background-color:white}@media print{table.fixedHeader-floating{display:none}}

		.dataTables_filter input{
			width:100px !important;	
		}
		
		#table_solicitacoes_length{
			margin-right:10px !important;
		}
		
		select{
			border-radius:5px !important;
		}
	</style>
	<head>
		<script type="text/javascript" src="consultar.js"></script> 
				
		<script language="javascript">
			
			//define o menu ativo		
			$("#mnmateriais").addClass("active");
			
			//CARREGA A LIB DE DATATABLE
			var table;	
			var linhaselecionada;
			var linha_solicitacao;
			var linha_requisicao;
			var table_requisicoes_solicitacoes;
			var table_solicitacoes;

			
			//calcula tamanho da table em relação ao height do screen (atual 45%) - regra de 3
			var screenh = screen.height * 40 / 100;			
			
			$(document).ready(function() {			
				//carrega DataTable com as opções 
				table = $('#TableDados').DataTable( {												
					
					dom: 'flrtip',
					"ajax":'consultar_ajax.php?w=1',
					displayLength: 25,
					scrollY:screenh,
					scrollX:true,
					paginate: true,
					colReorder: true,
					filter: true,	
					processing:true,
					
					"order":[[1, "desc"]],
					columns: [
						{ "title":" ","data": "ID_REQUISICAO", "render": function ( data, type, row, meta ) { return '<a href="#" data-toggle="modal" data-target="#modalstatus" title="Ver opções do registro"><span class="glyphicon glyphicon-edit"/></a>';} },
						{ "title":"Código <br>solicitação", "data": "ID_REQUISICAO"},
						{ "title":"Projeto","data": "CD_PROJETO" },
						{ "title":"Descrição do projeto","data": "DS_PROJETO", "className":"campolargo"},
						{ "title":"Elemento <br>PEP","data": "CD_ELEMENTO" },
						
						{ "title":"Descrição da requisição","data": "DS_REQUISICAO", "className":"campolargo"},
						{ "title":"Qtd","data": "NR_QUANTIDADE" },
						{ "title":"Valor <br>unitário","data": "NR_VALOR_UNITARIO" },
						{ "title":"Total","data": "TOTAL_VALOR" },
						{ "title":"Valor unit. <br>final","data": "NR_VALOR_UNITARIO_FINAL" },
						{ "title":"Total <br>final","data": "TOTAL_VALOR_FINAL" },
						
						{ "title":"Requisitante","data": "NM_REQUISITANTE" },
						{ "title":"Solicitante","data": "NM_SOLICITANTE" },
						{ "title":"Data <br>solicitação RC","data": "DT_SOLICITACAO_RC" },
						{ "title":"Data <br>criacao RC","data": "DT_CRIACAO_RC" },
						{ "title":"Status","data": "DS_STATUS_VERIFICAR_RC", "className":"campolargo" },
						{ "title":"Número <br>requisição","data": "CD_REQUISICAO" },
						{ "title":"Centro","data": "CD_CENTRO" },
						{ "title":"Código Vale/ZIP","data": "CD_VALE_ZIP" },
						
						{ "title":"Comprador","data": "DS_COMPRADOR", "className":"campolargo" },
						{ "title":"Número <br>pedido","data": "CD_PEDIDO" },
						{ "title":"Data inicial <br>pedido","data": "DT_INICIAL_PEDIDO" },
						{ "title":"Data <br>promessa","data": "DT_PROMESSA" },
						{ "title":"Fornecedor","data": "DS_FORNECEDOR", "className":"campolargo" },
						{ "title":"Telefones","data": "DS_TELEFONES", "className":"campolargo" },
						{ "title":"Data <br>recebimento","data": "DT_ENTREGA_AXO" },
						{ "title":"Data <br>entrega","data": "DT_ENTREGA_SEDE" },
						{ "title":"Observações","data": "DS_OBSERVACAO", "className":"campolargo" }						
					],
					"language": {"processing": "<img src='/sgm/images/loader.gif'/ >" }
					
				});
				
				
				//carrega itens de solicitações 
				table_requisicoes_solicitacoes = $('#table_requisicoes_solicitacoes').DataTable( {			
					"ajax":'/classes/materiais/requisicoes_solicitacoes_ajax.php',
					dom: 'rti',
					paginate: true,
					filter: true,	
					colReorder: true,			
					columns: [				
						{ "title":"Código","data": "ID_REQUISICAO" },
						{ "title":"Descrição","data": "DS_REQUISICAO", "className":"campolargo" },
						{ "title":"Qtd","data": "NR_QUANTIDADE" },
						{ "title":"Valor unitário","data": "NR_VALOR_UNITARIO" }				
					],
				});
				
				
				//carrega solicitações
				table_solicitacoes = $('#table_solicitacoes').DataTable( {			
					"ajax":'/classes/materiais/solicitacoes_ajax.php<?php echo $filtro;?>',
					dom: 'flBrtip',
					paginate: true,
					scrollY:screenh,
					scrollX:true,
					filter: true,	
					colReorder: true,
					fixedHeader:{
						header:true,
						footer:true
					},
					"columnDefs": [ 						
						{"targets": [0],"visible": false},											
					],					
					columns: [				
						{ "title":"Código","data": "ID_SOLICITACAO" },
						{ "title":"Data<br>Solicitação","data": "DT_SOLICITACAO" },			
						{ "title":"Solicitante","data": "NM_SOLICITANTE" },			
						{ "title":"Matrícula","data": "CD_MATRICULA" }			
					],					
					buttons: [
						{text: '<span class="glyphicon glyphicon-filter"/>', titleAttr:'Remover filtros', action: function ( e, dt, node, config ) {limpafiltros_solicitacoes();}},						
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
				});
				
				
				
				
				
				//evento onclick da table
				$('#table_solicitacoes tbody').on( 'click', 'tr', function () {
					if ( $(this).hasClass('selected') ) {
					//	$(this).removeClass('selected');
					}
					else {
						table_solicitacoes.$('tr.selected').removeClass('selected');
						$(this).addClass('selected');
						linha_solicitacao = table_solicitacoes.row( this ).index();	
						
						//carrega itens da solicitacao
						var ID_SOLICITACAO = table_solicitacoes.cell(linha_solicitacao, 0).data(); 
						table_requisicoes_solicitacoes.ajax.url("/classes/materiais/requisicoes_solicitacoes_ajax.php?w=" + ID_SOLICITACAO).load();
						total_unitario(ID_SOLICITACAO);
						
						//carrega informações necessárias para exibir status*/
						linhaselecionada = table.row( this ).index();
						status();						
					}
				});	

				
				//evento onclick da table
				$('#table_requisicoes_solicitacoes tbody').on( 'click', 'tr', function () {
					if ( $(this).hasClass('selected') ) {
					//	$(this).removeClass('selected');
					}
					else {
						table_requisicoes_solicitacoes.$('tr.selected').removeClass('selected');
						$(this).addClass('selected');
												
						//atualiza tableDados para poder chamar o modal Status
						linha_requisicao = table_requisicoes_solicitacoes.row( this ).index();
						var ID_REQUISICAO = table_requisicoes_solicitacoes.cell(linha_requisicao, 0).data();						
						table.ajax.url("consultar_ajax.php?w=" + ID_REQUISICAO).load();
						
						//chama modal status
						setTimeout(function(){					
							linhaselecionada = 0;
							status();
							$("#modalstatus").modal("show");
						},500);				
						
					}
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
					table_solicitacoes.columns.adjust().responsive.recalc();
				});
				
			});
			
			
			function limpafiltros_solicitacoes(){							
				//limpa textos dos selects
				var sl = "";
				for (x=1; x< 27; x++){
					sl = "#slfilter" + x;
					$(sl).val("");	
				}

				table_requisicoes_solicitacoes.ajax.url("/classes/materiais/requisicoes_solicitacoes_ajax.php?w=").load();
				table_solicitacoes.search('').columns('').search('').draw();
				table_solicitacoes.$('tr.selected').removeClass('selected');
				//desseleciona table
				
			}
			
			window.onload = function() {				
				//encolhe o sidebar
				$('#sidebar').toggleClass('active');
				$('#conteudo').toggleClass('conteudo');
				
				table_requisicoes_solicitacoes.ajax.url("/classes/materiais/requisicoes_solicitacoes_ajax.php?w=").load();
				total_unitario("");
			};			
			
			function total_unitario(ID_SOLICITACAO){			
				if (ID_SOLICITACAO.length == ""){
					document.getElementById('total_unitario').innerHTML = "R$ 0,00";
				}else{
					$('#total_unitario').html('');	
					$.getJSON("/classes/materiais/requisicoes_solicitacoes_ajax.php?w=" + ID_SOLICITACAO, function(result){
						//alert (result.soma[0].total_unitario);
						document.getElementById('total_unitario').innerHTML = result.soma[0].total_unitario;			
					});
				}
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
										<td width="248px"><div class="titulo" align="center">Aprovação da requisição	 </div></td>
										<td width="248px"><div class="titulo" align="center">Criação do pedido		 </div></td>
										<td width="248px"><div class="titulo" align="center">Entrega do pedido	     </div></td>
										<td width="248px"><div class="titulo" align="center">Distribuição do pedido   </div></td>
									</tr>                                     
									<tr>                                      
										<td width="248px"><div class="titulo" align="center"><p id="dt_soli_rc">data1</p>		</div></td>
										<td width="248px"><div class="titulo" align="center"><p id="dt_cria_rc">data2</p>	 	</div></td>
										<td width="248px"><div class="titulo" align="center"><p id="dt_pedido">data3</p>		</div></td>
										<td width="248px"><div class="titulo" align="center"><p id="dt_entrega">data4</p>	    </div></td>
										<td width="248px"><div class="titulo" align="center"><p id="dt_distribuicao">data5</p></div></td>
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
								</table>
								<br>	
								<button align="middle" class="btn btn-default btnvale" data-dismiss="modal" onclick="editar()">Editar</button>						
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
					<li id="tab_2" title="Consultar requisiçoes de Custeio"><a href="consultar_custeio.php">Custeio</a></li>
					<li id="tab_2" title="Consultar requisiçoes TTM"><a href="consultar_ttm.php">TTM</a></li>
					<li id="tab_2" title="Consultar requisiçoes por solicitações"class="active"><a class="selected" href="consultar_solicitacoes.php">Solicitações</a></li>								
				</ul>
			
				<!-- CABEÇALHO -->		
				<div align="center" >
					<div align="center" class="panel panel-default" style="margin-left:5px; margin-right:5px">
						<div class="panel-body">
							
							
							<table border="0" width="100%">
								<tr>
									<td width="40%">
										<!--SOLICITACOES-->
										<div align="center">
											<div align="center" class="panel panel-default" style="width:90%;  box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.5), 0 6px 10px 0 rgba(0, 0, 0, 0.15); margin-top:0px; text-align:center">
												<div align="center" class="panel-heading" style="width:100%; text-align:center">
													<span class="titulo"> Lista de solicitações</span>
												</div>
												<div class="panel-body">
													<table width="98%" class="cell-border order-column hover compact" id="table_solicitacoes">
														<thead>
														</thead>
														<tbody>
														</tbody>	
														<tfoot>
															<th/>
															<th/>									
															<th/>									
															<th/>									
														</tfoot>
													</table>													
												</div>
											</div>
										</div>
									</td>
									<td>
										<!--CARRINHO DE COMPRAS-->
										<div align="center">
											<div align="center" class="panel panel-default" style="width:90%;  box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.5), 0 6px 10px 0 rgba(0, 0, 0, 0.15); margin-top:0px; text-align:center">
												<div align="center" class="panel-heading" style="width:100%; text-align:center">
													<i class="fa fa-shopping-cart fa-lg "></i> <span class="titulo"> Carrinho de itens da solicitacao</span>
												</div>
												<div class="panel-body">
													<table width="98%" class="cell-border order-column hover compact" id="table_requisicoes_solicitacoes">
														<thead>
														</thead>
														<tbody >
														</tbody>	
														<tfoot>
															<th/>
															<th/>															
															<th><div align="right">Total </div></th>
															<th id="total_unitario"></th>									
														</tfoot>
													</table>
													
												</div>
											</div>
										</div>	
										
									</td>
									
								</tr>
							</table>
							
						</div>
					</div>
				</div>					
				
			</div>			
			
			<!--TABLE INVISIVEL CONTENDO TODOS OS DADOS. EXIBE APENAS UMA LINHA. USADA PARA CARREGAR STATUS-->
			<div style="display:none">
				<table id="TableDados" width="99%" name="TableDados" align="center" border="0" class="display cell-border order-column hover compact nowrap" >
				<thead>	
				</thead>									
				
				<tbody id="dados" name="dados" data-toggle="modal" data-target="#modalstatus">	
				</tbody>
			</div>
			
			<br><br>
			<br>
		</div>
	</body>
	
	</div>
</html>