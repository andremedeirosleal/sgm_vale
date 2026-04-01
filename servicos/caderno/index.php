<?php	
	include("../menu.php");	
	include("../../classes/rodape.php");
	include('../conexao/conexao.php');	
?>

<html lang="en">
	<head>
		<script type="text/javascript" src="servicos.js"></script> 
		<link rel="stylesheet" type="text/css" href="servicos.css">
		
		<script>
			//Muda o Title
			document.getElementById("title").innerHTML = "SGM - Serviços";
		
			//CARREGA A LIB DE DATATABLE
			var table;			
			$(document).ready(function() {
				//impede que o evento de sorting fique em todo o TH
				//$('th').on("click", function (event) {
				//if($(event.target).is("div"))
				//	event.stopImmediatePropagation();
				//});				
				
				//carrega DataTable com as opções que escolhi
				table = $('#TableDados').DataTable( {												
					"ajax":'ajax_servicos.php',
					displayLength: 10,
					paginate: true,
					filter: true,
					"order": [1],
					"columnDefs": [ { "orderable": false, "targets": 0 }  ],	
					"columnDefs": [ { "width": "50%", "targets": 6 }  ]
				});
				
				
				$('#TableDados tbody').on( 'click', 'tr', function () {
					if ( $(this).hasClass('selected') ) {
						$(this).removeClass('selected');
					}
					else {
						table.$('tr.selected').removeClass('selected');
						$(this).addClass('selected');
					}
				} );
			 
								
				//assosia a barra de pesquisa com a minha personalizada
				oTable = $('#TableDados').DataTable();   //pay attention to capital D, which is mandatory to retrieve "api" datatables' object, as @Lionel said
				$('#pesquisar').keyup(function(){
					oTable.search($(this).val()).draw() ;
				})
				
				//Insere datepicker nos campos de data
				$('#Xdataini').datepicker({
					format: "dd/mm/yyyy",
					language: "pt-BR",
					 autoclose: true,
				});
				
				//Insere datepicker nos campos de data
				$('#Xdatafim').datepicker({
					format: "dd/mm/yyyy",
					language: "pt-BR",
					autoclose: true
				});		
				$('#Xdataini').datepicker().on('changeDate', function (ev) {
					$('.datepicker').hide();
				});
				$('#Xdatafim').datepicker().on('changeDate', function (ev) {
					$('.datepicker').hide();
				});
				
				
			} );
			
			
			
		</script>
		<script language="javascript">
			
		</script>
	</head>
	<body>
	
		<!--Modal FILTROS-->
		<div class="modal alert" id="modalfiltros" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true" >
			<div class="modal-dialog" style="width:1000px">
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">x</span><span class="sr-only">Close</span></button>
						<h3 class="modal-title" id="lineModalLabel">FILTROS</h3>
					</div>
					<div class="modal-body">
						<form id="formdatas" name="formdatas" method="post" action="index.php">
							<div align="center">
							<table class="" border="0" width="952">
								<tr>
									<td width="238">
										<div class="form-group">
											<label for="exampleInputEmail1">Data do serviço - início</label>
											<input type="text" class="form-control" maxlength="10" name="Xdataini" id="Xdataini" placeholder="__/__/____" style="text-transform:uppercase" autofocus onKeyPress="return DataBarras('Xdataini', event)" >
										</div>
									</td>
									<td width="238">
										<div class="form-group">
											<label for="datafim">Data do serviço - Fim   </label>					
											<input type="text" class="form-control" maxlength="10" name="Xdatafim" id="Xdatafim" placeholder="__/__/____" style="text-transform:uppercase"  onKeyPress="return DataBarras('Xdatafim', event)" >
										</div>	
									</td>
									<td width="238">
										<div class = "form-group">
											<label for="tx_hrini">Hora início   </label>
											<input type="text" class="form-control" name="tx_hrini" id="tx_hrini" placeholder="__:__" style="text-transform:uppercase" maxlength="5" onKeyPress="return formatahora('tx_hrini', event)">
											</select>
										</div>
									</td>
									<td width="238">
										<div class = "form-group">
											<label for="tx_hrfim">Hora fim   </label>
											<input type="text" class="form-control" name="tx_hrfim" id="tx_hrfim" placeholder="__:__" style="text-transform:uppercase" maxlength="5" onKeyPress="return formatahora('tx_hrfim', event)">											
											</select>
										</div>
									</td>
								</tr>								
								<tr>
									<td>
										<div class = "form-group">
											<label for="sl_usuarios">Usuário que cadastrou   </label>
											<select id="sl_usuarios" name="sl_usuarios" class="form-control">
											</select>
										</div>
									</td>
									<td>
										<div class = "form-group">
											<label for="sl_supervisoes">Supervisão   </label>
											<select id="sl_supervisoes" name="sl_supervisoes" class="form-control">
											</select>
										</div>
									</td>								
									<td>
										<div class = "form-group">
											<label for="sl_tipo_servico">Tipo de serviço   </label>
											<select id="sl_tipo_servico" name="sl_tipo_servico" class="form-control">
											</select>
										</div>
									</td>
									<td>
										<div class = "form-group">
											<label for="sl_ativo">Ativo   </label>
											<select id="sl_ativo" name="sl_ativo" class="form-control">
											</select>
										</div>
									</td>
								</tr>
								<tr>
									<td>
										<div class = "form-group">
											<label for="sl_sistema">Sistema   </label>
											<select id="sl_sistema" name="sl_sistema" class="form-control">
											</select>
										</div>
									</td>
									<td>
										<div class = "form-group">
											<label for="sl_local">Local   </label>
											<select id="sl_local" name="sl_local" class="form-control">
											</select>
										</div>
									</td>
									<td>
										<div class = "form-group">
											<label for="sl_turma">Turma   </label>
											<select id="sl_turma" name="sl_turma" class="form-control">
											</select>
										</div>
									</td>
									<td>
										<div class = "form-group">
											<label for="sl_status">Status   </label>
											<select id="sl_status" name="sl_status" class="form-control">
											</select>
										</div>
									</td>
								</tr>
								<tr>
									<td>
										<div class = "form-group">
											<label for="sl_equipamento">Equipamento   </label>
											<select id="sl_equipamento" name="sl_equipamento" class="form-control">
											</select>
										</div>
									</td>
									<td>
										<div class = "form-group">
											<label for="sl_tag">TAG   </label>
											<select id="sl_tag" name="sl_tag" class="form-control">
											</select>
										</div>
									</td>
									<td>
										<div class = "form-group">
											<label for="sl_sn">Número de Série   </label>
											<select id="sl_sn" name="sl_sn" class="form-control">
											</select>
										</div>
									</td>
									<td>
										<div class = "form-group">
											<label for="sl_prateleira">Prateleira   </label>
											<select id="sl_prateleira" name="sl_prateleira" class="form-control">
											</select>
										</div>
									</td>
								</tr>
								<tr>									
									<td>
										<div class = "form-group">
											<label for="sl_om">Ordem de manutenção   </label>
											<select id="sl_om" name="sl_om" class="form-control">
											</select>
										</div>
									</td>
									<td>
										<div class = "form-group">
											<label for="sl_apropriado">Apropriado   </label>
											<select id="sl_apropriado" name="sl_apropriado" class="form-control">
												<option value=""></option>
												<option value="1">Sim</option>
												<option value="0">Não</option>
											</select>
										</div>
									</td>
									<td>
										<div class = "form-group">
											<div class = "form-group">
											<label for="sl_registro">Registro ativo   </label>
											<select id="sl_registro" name="sl_registro" class="form-control">
												<option value="">Todos</option>
												<option value="1">Ativo</option>
												<option value="0">Deletado</option>
											</select>
										</div>
										</div>
									</td>
									<td>
										<div class = "form-group">
											
										</div>
									</td>
								</tr>
							</table>
							</div>
							<div align="left"><a href="#" onclick="limpafiltros()"><img style="width:20px; height:20px" src="/images/delete.png"/>Limpar filtros </a></div>
							<hr>
							<button type="button" id="btnvale"  data-dismiss="modal" style="width:150px" title="Filtrar pelas datas selecionadas" class="btn btnvale center-block" onclick="aplicafiltros()">Filtrar</button>																		
						</form>							
					</div>
				</div>
			</div>
		</div>
	
	
		<!--Modal CADASTRO-->
		<div class="modal alert" id="modalcadastro" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true" >
			<div class="modal-dialog" style="width:1000px">
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">x</span><span class="sr-only">Close</span></button>
						<h3 class="modal-title" id="lineModalLabel">Cadastro de serviço</h3>
					</div>
					<div class="modal-body">
						<form id="formdatas" name="formdatas" method="post" action="index.php">
							<div align="center">
							<table class="" border="0" width="952">
								<tr>
									<td width="238">
										<div class="form-group">
											<label for="exampleInputEmail1">Data do serviço</label>
											<input type="text" class="form-control" maxlength="10" name="caddataini" id="caddataini" placeholder="__/__/____" style="text-transform:uppercase" autofocus onKeyPress="return DataBarras('Xdataini', event)" >
										</div>
									</td>									
									<td width="238">
										<div class = "form-group">
											<label for="tx_hrini">Hora início   </label>
											<input type="text" class="form-control" name="cadtx_hrini" id="cadtx_hrini" placeholder="__:__" style="text-transform:uppercase" maxlength="5" onKeyPress="return formatahora('tx_hrini', event)">
											</select>
										</div>
									</td>
									<td width="238">
										<div class = "form-group">
											<label for="tx_hrfim">Hora fim   </label>
											<input type="text" class="form-control" name="cadtx_hrfim" id="cadtx_hrfim" placeholder="__:__" style="text-transform:uppercase" maxlength="5" onKeyPress="return formatahora('tx_hrfim', event)">											
											</select>
										</div>
									</td>																	
									<td>
										<div class = "form-group">
											<label for="cadsl_supervisoes">Supervisão   </label>
											<select id="cadsl_supervisoes" name="cadsl_supervisoes" class="form-control">
											</select>
										</div>
									</td>
								</tr>								
								<tr>	
									<td>
										<div class = "form-group">
											<label for="cadsl_tipo_servico">Tipo de serviço   </label>
											<select id="cadsl_tipo_servico" name="cadsl_tipo_servico" class="form-control">
											</select>
										</div>
									</td>
									<td>
										<div class = "form-group">
											<label for="cadsl_ativo">Ativo   </label>
											<select id="cadsl_ativo" name="cadsl_ativo" class="form-control">
											</select>
										</div>
									</td>								
									<td>
										<div class = "form-group">
											<label for="cadsl_sistema">Sistema   </label>
											<select id="cadsl_sistema" name="cadsl_sistema" class="form-control">
											</select>
										</div>
									</td>
									<td>
										<div class = "form-group">
											<label for="cadsl_local">Local   </label>
											<select id="cadsl_local" name="cadsl_local" class="form-control">
											</select>
										</div>
									</td>	
								</tr>								
								<tr>	
									<td>
										<div class = "form-group">
											<label for="cadsl_status">Status   </label>
											<select id="cadsl_status" name="cadsl_status" class="form-control">
											</select>
										</div>
									</td>								
									<td>
										<div class = "form-group">
											<label for="cadsl_equipamento">Equipamento   </label>
											<select id="cadsl_equipamento" name="cadsl_equipamento" class="form-control">
											</select>
										</div>
									</td>
									<td>
										<div class = "form-group">
											<label for="cadsl_tag">TAG   </label>
											<input type="text" value="" id="cadtag" name="cadtag" class="form-control">											
										</div>
									</td>
									<td>
										<div class = "form-group">
											<label for="cadsl_sn">Número de Série   </label>
											<input type="text" value="" id="cadsn" name="cadsn" class="form-control">											
										</div>
									</td>
								</tr>								
								<tr>	
									<td>
										<div class = "form-group">
											<label for="cadsl_prateleira">Prateleira   </label>
											<select id="cadsl_prateleira" name="cadsl_prateleira" class="form-control">											
										</div>
									</td>																	
									<td>
										<div class = "form-group">
											<label for="cadom">Ordem de manutenção   </label>
											<input type="text" value="" id="cadom" name="cadom" class="form-control">											
										</div>
									</td>
									<td>
										<div class = "form-group">
											<label for="cadsl_apropriado">Apropriado   </label>
											<select id="cadsl_apropriado" name="cadsl_apropriado" class="form-control">												
												<option value="1">Sim</option>
												<option selected value="0">Não</option>
											</select>
										</div>
									</td>
									<td>
									</td>
								</tr>								
								<tr>	
									<td colspan="2">
										<div class = "form-group">
											<div class = "form-group">
											<label for="cadservico">Serviço executado  </label>
											<textarea class="form-control" name="cadservico" id="cadservico" rows="4" style="" ></textarea>
										</div>										
									</td>									
									<td colspan="2">
										<div class = "form-group" >
											<div class = "form-group">
											<label for="cadobs">Observações  </label>
											<textarea class="form-control" name="cadobs" id="cadobs" rows="4" style="" ></textarea>
										</div>										
									</td>									
								</tr>
							</table>
							</div>
							
							<hr>
							<button type="button" id="btnvale"  data-dismiss="modal" style="width:150px" title="Filtrar pelas datas selecionadas" class="btn btnvale center-block" onclick="aplicafiltros()">Filtrar</button>																		
						</form>							
					</div>
				</div>
			</div>
		</div>
	
	
	
	
	
	
		<button class="btn btn-default" onclick="" data-toggle="modal" data-target="#modalcadastro" title="Aplica/remove filtros" >Teste</button>

		<br>
		<!-- CABEÇALHO -->		
		<div align="center" style="padding-left:6px; padding-right:6px">
			<div align="center" class="panel panel-default" style="box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.5), 0 6px 10px 0 rgba(0, 0, 0, 0.15); margin-top:5px; text-align:center">
				
				<div align="center" class="panel-heading" style="text-align:center; background-color:#e6e6e6; height:50px" >
					<table border="0" class="" style=" background-color:#e6e6e6; padding:0px; margin:0px; color:Gray; padding:0px; margin:0px">
						<tr >					
							<td align="left" width="50">													
								<button type="button" name="exportButton" id="exportButton" class="btn btn-default" style="padding-top:-10px" onclick="DownloadRedir()" title="Baixar a planilha em formato XLS"><span class="glyphicon glyphicon-download-alt"></span></button>					
							</td>	
							<td align="left" width="50">
								<button class="btn btn-default" onclick="preencheselects()" data-toggle="modal" data-target="#modalfiltros" title="Aplica/remove filtros" ><span class="glyphicon glyphicon-filter"></span></button>
							</td>
							<td align="left" >					
								<div class="form-group has-feedback" align="left" style="margin:0px; padding:0px;" >					
									<input type="text" id="pesquisar" name="pesquisar" class="form-control has-feedback" placeholder="Pesquisar texto" style="width:250px;"  >					
									<i style="color:gray" class="glyphicon text-default glyphicon-search form-control-feedback"></i>					
								</div>															
							</td>	
							<td align="center" >					
								<div align="left" style="padding-left:15px"><strong style="font-size:16px; font-weight:boldered;">Serviços cadastrados<strong>	</div>
							</td>
							<td>
								<div id="filtros">
									
								
								</div>
							</td>
						</tr>						
					</table>	
				</div>
				<div class="panel-body">						
					<!-- TABELA -->		
					<div class="panel-body text-center" style="margin:0px; padding:0px">		
						<div class="table-responsive" >						
							<form method="post" action="cons_kaizens.php" id="form_tab" name="form_tab">
								<table id="TableDados" name="TableDados" align="center" border="0" class="order-column row-border" >
									<thead>						  
										<tr>											
											<th class="coluna"><div align="left"><strong>Código							</strong></div></th>
											<th class="coluna"><div align="center"><strong>Data lançamento				</strong></div></th>
											<th class="coluna"><div align="center"><strong>Data serviço					</strong></div></th>
											<th class="coluna"><div style="width:100px"align="left"><strong>Cadastrou	</strong></div></th>
											<th class="coluna"><div align="center"><strong>Matrícula					</strong></div></th>												
											<th class="coluna"><div align="left"><strong>Supervisão						</strong></div></th>
											<th class="coluna"><div align="left"><strong>Tipo serviço					</strong></div></th>
											<th class="coluna"><div align="left"><strong>Ativo							</strong></div></th>
											<th class="coluna"><div align="left"><strong>Sistema						</strong></div></th>
											<th class="coluna"><div align="left"><strong>Local							</strong></div></th>
											<th class="coluna"><div align="center"><strong>Turma						</strong></div></th>
											<th class="coluna"><div align="center"><strong>Status						</strong></div></th>
											<th class="coluna"><div align="left"><strong>Equipamento					</strong></div></th>
											<th class="coluna"><div align="left"><strong>TAG							</strong></div></th>
											<th class="coluna"><div align="left"><strong>Número de Série				</strong></div></th>
											<th class="coluna"><div align="center"><strong>Prateleira					</strong></div></th>
											<th class="coluna"><div align="center"><strong>Hora início					</strong></div></th>
											<th class="coluna"><div align="center"><strong>Hora fim						</strong></div></th>
											<th class="coluna"><div align="left"><strong>Ordem manutenção				</strong></div></th>
											<th class="coluna"><div style="width:400px" align="left"><strong>Observação	</strong></div></th>
											<th class="coluna"><div style="width:400px" align="left"><strong>Serviço	</strong></div></th>
											<th class="coluna"><div align="center"><strong>Apropriado					</strong></div></th>											
										</tr>
									</thead>
									<tbody id="dados" name="dados">										
																										
									</tbody>
								</table>
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>		
	</body>
</html>