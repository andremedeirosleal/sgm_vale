<?php
session_start();
?>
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
	
	.inner_table{margin-right:5px; margin-left:5px; margin-bottom:5px}
	
	#td_dados td{padding:5px}
	#tb_btns td{margin:2px; padding:2px}
	
</style>
	
	<!--Modal EXECUTANTES-->
	<div class="modal fade alert" style="z-index:9999" id="modalexecutantes" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
		<div class="modal-dialog" Style="width:1000px;">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="lineModalLabel">Pesquisar executante</h5>
					<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">x</span><span class="sr-only">Close</span></button>					
				</div>
				<div class="modal-body">				
					<div class="form-group" align="center">							
						<input type="text" class="form-control" Style="width:461px" id="busca_executante" placeholder="Pesquisar por"  autofocus >
					</div>			
					<div align="center" class="table-responsive">
						<div align="center">		
							<strong>Supervisão &nbsp</strong>				
							<select class="form-control" style="width:200px" name="supervisao" id="supervisao" onchange="filtrasupervisao(this.value)">													
							</select>
						</div>
						<table align="center" class="cell-border hover compact" id="table_executantes" width="99%" cellspacing="0" >
							<thead>
							</thead>
							<tbody>
							</tbody>						
						</table>
					</div>
				</div>
			</div>
		</div>
	</div> 
	
	<!--Modal ATIVOS-->
	<div class="modal fade alert" style="z-index:9999" id="modalativos" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
		<div class="modal-dialog" Style="width:1000px;">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="lineModalLabel">Pesquisar ativo</h5>
					<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">x</span><span class="sr-only">Close</span></button>					
				</div>
				<div class="modal-body">				
					<div class="form-group" align="center">							
						<input type="text" class="form-control" Style="width:461px" id="busca_ativo" placeholder="Pesquisar por"  autofocus >
					</div>			
					<div align="center" class="table-responsive">						
						<table align="center" class="cell-border hover compact" id="table_ativos" width="99%" cellspacing="0" >
							<thead>
							</thead>
							<tbody>
							</tbody>						
						</table>
					</div>
				</div>
			</div>
		</div>
	</div> 
	
	<!--Modal LOCAIS-->
	<div class="modal fade alert" style="z-index:9999" id="modallocais" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
		<div class="modal-dialog" Style="width:1000px;">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="lineModalLabel">Pesquisar local</h5>
					<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">x</span><span class="sr-only">Close</span></button>					
				</div>
				<div class="modal-body">				
					<div class="form-group" align="center">							
						<input type="text" class="form-control" Style="width:461px" id="busca_local" placeholder="Pesquisar por"  autofocus >
					</div>			
					<div align="center" class="table-responsive">						
						<table align="center" class="cell-border hover compact" id="table_locais" width="99%" cellspacing="0" >
							<thead>
							</thead>
							<tbody>
							</tbody>						
						</table>
					</div>
				</div>
			</div>
		</div>
	</div> 
  
    <!--Modal DADOS-->
	<div class="modal alert" id="modaldados" name="modaldados" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="false" data-backdrop="false" >
		<div class="modal-dialog"  >
			<div class="modal-content" >
				<div class="modal-header" style="cursor:grab; ">
					<h5 class="modal-title" id="lineModalLabel">Dados</h5>
					<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">x</span><span class="sr-only">Close</span></button>					
				</div>
				<div  class="modal-body">
					<div align="center">
										  
						<ul class="nav nav-tabs">
							<li ><a class="selected" data-toggle="tab" href="#menu0" id="tab_servico">Serviço</a></li>							
							<li><a data-toggle="tab" href="#menu2" id="tab_executantes" onclick="checa_changes();" >Executantes</a></li>
							<!--li ><a data-toggle="tab"  href="#menu1" id="tab2">Materiais</a></li-->
						</ul>
						<div class="grande-tab dados" >
							<div class="tab-content">
								<div id="menu0" class="tab-pane fade" onkeyup=" alteracao()">									
									<div class="inner_table">
										<br>
										<table id="td_dados" align="left" width="100%" border="0">
											<tr>													
												<td colspan="">
													<label class="labelcampos" for="ID_TIPO_SERVICO">Tipo do serviço*</label>	
													<select class="form-control" id="ID_TIPO_SERVICO" onchange="alteracao(); excessoes();" />									
												</td>
												<td colspan="">
													<label class="labelcampos" for="DT_SERVICO">Data Serviço*</label>
													<input type="date" class="form-control" id="DT_SERVICO" placeholder="__/__/____" maxlength=10 />									
												</td>	
												<td id="td_hr_inicio">									
													<label class="labelcampos" for="HR_INICIO">Início*</label>	
													<input type="text" class="form-control"id="HR_INICIO" maxlength=5 onkeypress="return formata_hora('HR_INICIO', event)" onchange="Verifica_Hora('HR_INI')"/>
												</td>
												<td  id="td_hr_fim">									
													<label class="labelcampos" for="HR_FIM">Fim*</label>	
													<input type="text" class="form-control"id="HR_FIM" maxlength=5 onKeyPress="return formata_hora('HR_FIM', event)" onchange="Verifica_Hora('HR_FIM')"/>
												</td>
											</tr>											
											<tr>
												<td colspan="4" id="td_ds_servico">
													<label class="labelcampos" for="DS_SERVICO">Descrição do serviço*</label>	
													<textarea class="form-control" rows="2" id="DS_SERVICO" ></textarea>									
												</td>																													
											</tr>										
											
											<tr>
												<td id="td_id_local">
													<label class="labelcampos" for="ID_LOCAL">Local*</label>
													<select class="form-control" id="ID_LOCAL" onclick="$('#modallocais').modal('show'); alteracao();"/>									
												</td>								
												<td id="td_id_linha">									
													<label class="labelcampos" for="ID_LINHA">linha*</label>	
													<select class="form-control" id="ID_LINHA" onchange="alteracao()"/>
												</td>
												<td id="td_id_ativo" colspan=2>									
													<label class="labelcampos" for="ID_ATIVO" >Ativo*</label>	
													<select class="form-control" id="ID_ATIVO" onclick="$('#modalativos').modal('show');" onchange="alteracao(); set_sistema()"/>
												</td>												
											</tr>
											
											<tr>
												<td id="td_sistema">
													<label class="labelcampos" for="ID_SISTEMA">Sistema*</label>
													<select class="form-control" id="ID_SISTEMA" disabled onchange="set_sub_sistemas(this.value); alteracao()"/>									
												</td>								
												<td id="td_sub_sistema">									
													<label class="labelcampos" for="ID_SUB_SISTEMA">Sub-sistema*</label>	
													<select class="form-control" id="ID_SUB_SISTEMA" onchange="alteracao()"/>
												</td>
												<td id="td_om">
													<label class="labelcampos" for="DS_OM">OM</label>	
													<input type="text" class="form-control" id="DS_OM"/>
												</td>
												<td id="td_apropriado">		
													<label class="labelcampos" for="BT_APROPRIADO">Apropriado</label>	
													<select class="form-control" id="BT_APROPRIADO" onchange="alteracao()">
														<option value=0>Não</option>
														<option value=1>Sim</option>
													</select>
												</td>
											</tr>
											
											<tr id="tr_usuario_lancou">
												<td colspan=4>
													<a data-toggle="collapse" href="#collapseExample" aria-expanded="false" aria-controls="collapseExample">Detalhes </a>
													<div class="collapse" id="collapseExample">
														<table width="100%">
															<tr>
																<td>									
																	<label class="labelcampos" for="NM_USUARIO">Lançado por</label>	
																	<P id="NM_USUARIO"/>
																</td>												
																<td >									
																	<label class="labelcampos" for="CD_MATRICULA">Matrícula</label>	
																	<P id="CD_MATRICULA"/>
																</td>
																<td >									
																	<label class="labelcampos" for="NM_SUPERVISAO">Supervisão</label>	
																	<P id="NM_SUPERVISAO"/>
																</td>
																<td >									
																	<label class="labelcampos" for="DS_TURMA">Turma</label>	
																	<P id="DS_TURMA"/>
																</td>
															</tr>
														</table>
													</div>
												</td>
											</tr>	
										</table>	
									</div>
									<br>
									<table border=0 align='center' id="tb_btns">
										<tr>
											<td><button align="middle" class="btn btn-default btnvale" id="btn_ps" title="Baixar/reativar Passagem de Serviço" onclick="passagem_servico()">Baixar PS</button></td>
											<td><button align="middle" class="btn btn-default btnvale" onclick="salvar()">Salvar</button></td>
											<td><button align="middle" class="btn btn-default btnvale btn-danger" id="btn_excluir" onclick="excluir()">Excluir</button></td>
											<td><button align="middle" class="btn btn-default btnvale" data-dismiss="modal">Fechar</button></td>										
										</tr>
									</table>
								</div>
								
								<div id="menu1" class="tab-pane fade" onkeyup="alteracao()">
									<br>
									Em desenvolvimento<br><br>
									<!--button align="middle" class="btn btn-default btnvale" onclick="salvar()">Salvar</button-->						
									<button align="middle" class="btn btn-default btnvale" data-dismiss="modal">Fechar</button>	
								</div>
								
								<div id="menu2" class="tab-pane fade">
									<div align="center" class="table-responsive">
										<br>
										<table align="center" class="hover compact" id="table_executantes_servico" width="99%" cellspacing="0" >
											<thead>                
											</thead>
											<tfoot>											
												<th/>
												<th/>
												<th/>							
												<th/>							
											</tfoot>
											<tbody >									
											</tbody>
										</table>
									</div>
									<div>
									<br>
									<button align="middle" class="btn btn-default btnvale"  data-toggle="modal" data-target="#modalexecutantes"><i class="fa fa-plus-circle"></i> Adicionar</button>									
									<button align="middle" class="btn btn-default btnvale"  data-dismiss="modal" onclick="checa_changes()" >Fechar</button>										
									</div>
								</div>
								
							 </div>
						</div>					
					</div>					
				</div>
			</div>
		</div>
	</div>

	<script language="javascript">	
		var table_executantes_servico;
		var table_executantes;			
		var file_executantes_servico = '/classes/caderno/executantes_servicos_ajax.php';
		var file_executantes = '/classes/caderno/executantes_ajax.php';
		var file_ativos = '/classes/caderno/ativos_sm_ajax.php';
		var file_locais = '/classes/caderno/locais_ajax.php';
		
		var SERVICO_SELECIONADO = "";	
		var EXECUTANTE_SELECIONADO = "";				
		
		//sinaliza se houve alteração no registro
		var houvemudança = false;		
		function alteracao(){
			houvemudança = true;
		}
		
		function valida_horas(){			
			var H1 = document.getElementById('HR_INICIO');
			var H2 = document.getElementById('HR_FIM');
			//total de hora inicio
			hrs = (H1.value.substring(0,2));
			min = (H1.value.substring(3,5));
			var TH1 = (Number(hrs) *100)+ Number(min);
			
			//total de hora fim
			hrs = (H2.value.substring(0,2));
			min = (H2.value.substring(3,5));
			var TH2 = (Number(hrs) *100)+ Number(min);
			
			if (TH2 < TH1 || TH1 == TH2) return false;
			else return true;
		}
				
		setsupervisao();			
		//carrega as supervisoes
		function setsupervisao(){			
			var str = "";
			$('#supervisao').html('');
			$.getJSON("/classes/locacao/supervisoes_ajax.php?w=1", function(result){
				$('#supervisao').append($('<option>').text(" ").attr('value', " "));	
				$('#supervisao').append($('<option>').text("Todas").attr('value', ""));	
				for(i = 0; i< result.data.length; i++){   
					$('#supervisao').append($('<option>').text(result.data[i].NM_SUPERVISAO).attr('value', result.data[i].ID_SUPERVISAO));					
				}				
			});			
		}
		
		set_tipos_servicos();
		function set_tipos_servicos(){			
			var str = "";
			$('#ID_TIPO_SERVICO').html('');
			$.getJSON("/classes/caderno/tipos_servicos_ajax.php", function(result){
				$('#ID_TIPO_SERVICO').append($('<option>').text(" ").attr('value', " "));						
				for(i = 0; i< result.data.length; i++){   
					$('#ID_TIPO_SERVICO').append($('<option>').text(result.data[i].DS_TIPO_SERVICO).attr('value', result.data[i].ID_TIPO_SERVICO));					
				}				
			});			
		}
				
		set_linhas();
		function set_linhas(){			
			var str = "";
			$('#ID_LINHA').html('');
			$.getJSON("/classes/caderno/linhas_ajax.php", function(result){
				$('#ID_LINHA').append($('<option>').text(" ").attr('value', " "));						
				for(i = 0; i< result.data.length; i++){   
					$('#ID_LINHA').append($('<option>').text(result.data[i].DS_LINHA).attr('value', result.data[i].ID_LINHA));					
				}				
			});			
		}
		
		set_sistemas();
		function set_sistemas(){			
			var str = "";
			$('#ID_SISTEMA').html('');
			$.getJSON("/classes/caderno/sistemas_ajax.php", function(result){
				$('#ID_SISTEMA').append($('<option>').text(" ").attr('value', " "));						
				for(i = 0; i< result.data.length; i++){   
					$('#ID_SISTEMA').append($('<option>').text(result.data[i].DS_SISTEMA).attr('value', result.data[i].ID_SISTEMA));					
				}				
			});			
		}
		
		//set_sub_sistemas();
		function set_sub_sistemas(id){			
			var str = "";
			$('#ID_SUB_SISTEMA').html('');
			$.getJSON("/classes/caderno/sub_sistemas_ajax.php?w="+id, function(result){
				$('#ID_SUB_SISTEMA').append($('<option>').text(" ").attr('value', " "));						
				for(i = 0; i< result.data.length; i++){   
					$('#ID_SUB_SISTEMA').append($('<option>').text(result.data[i].DS_SUB_SISTEMA).attr('value', result.data[i].ID_SUB_SISTEMA));					
				}				
			});			
		}
		
		function filtrasupervisao(sup){									
			if (sup.length >0)
				table_executantes.ajax.url(file_executantes + "?s="+sup).load();
			else	
				table_executantes.ajax.url(file_executantes).load();
		}
		
		
		function checa_changes(){			
			if (houvemudança){				
				var confirma = confirm("Deseja salvar as alterações?");
				if (confirma){
					salvar();					
				}else {
					//houvemudança = false;					
				}
			}
		}
		
		$(document).ready(function() {						
			//prepara a tab menu0 para ser exibida
			$('.nav-tabs a[href="#menu0"]').tab('show');						
			
			//TABELA EXECUTANTES SERVIÇO
			table_executantes_servico = $('#table_executantes_servico').DataTable( {												
				dom: 'rtip', 
				"ajax":file_executantes_servico,
				displayLength: 5,
				paginate: true,
				colReorder: false,
				processing:true,
				filter: true,
				"order":[[1, "desc"]],						
				columns: [					
					{ "title":"Remover","data": "ID", "render": function ( data, type, row, meta ) { return '<a href="#" title="Remover executante" onclick="removeexecutante('+data+')"><span style="color:red" class="fa fa-fw fa-times"/></a>';} },					
					{ "title":"Matrícula","data": "CD_MATRICULA" },				
					{ "title":"Nome do executante","data": "NM_EXECUTANTE" },					
					{ "title":"Supervisão","data": "NM_SUPERVISAO" }			
				],							
				"language": {"processing": "<img src='/images/loader.gif'/ >" }
			});		
			
			//TABELA EXECUTANTES
			table_executantes = $('#table_executantes').DataTable( {												
				dom: 'rtip', 
				"ajax":file_executantes + '?s=' + "<?php echo $_SESSION['ID_SUPERVISAO'];?>",
				displayLength: 10,
				paginate: true,
				colReorder: false,
				processing:true,
				filter: true,
				"order":[[1, "desc"]],						
				columns: [
					{ "title":"Código","data": "ID_EXECUTANTE" },
					{ "title":"Matrícula","data": "CD_MATRICULA" },
					{ "title":"Nome do Executante","data": "NM_EXECUTANTE" },						
					{ "title":"Supervisão","data": "NM_SUPERVISAO" }						
				],
				"language": {"processing": "<img src='/images/loader.gif'/ >" }
			});
			
			//TABELA ATIVOS
			table_ativos = $('#table_ativos').DataTable({												
				dom: 'rtip', 
				"ajax":file_ativos,
				displayLength: 5,
				paginate: true,
				colReorder: false,
				processing:true,
				filter: true,
				"order":[[1, "desc"]],			
				"columnDefs": [					
					{"targets": [ 0 ],"visible": false, "searchable": false}
				],				
				columns: [					
					{ "title":"Código","data": "ID_ATIVO" },				
					{ "title":"Ativo","data": "DS_ATIVO" },									
				],							
				"language": {"processing": "<img src='/images/loader.gif'/ >" }
			});
			
			//TABELA LOCAIS
			table_locais = $('#table_locais').DataTable( {												
				dom: 'rtip', 
				"ajax":file_locais,
				displayLength: 10,
				paginate: true,
				colReorder: false,
				processing:true,
				filter: true,
				"order":[[1, "desc"]],	
				"columnDefs": [					
					{"targets": [ 0 ],"visible": false, "searchable": false}
				],				
				columns: [
					{ "title":"Código","data": "ID_LOCAL" },
					{ "title":"Descrição","data": "DS_LOCAL" },											
				],
				"language": {"processing": "<img src='/images/loader.gif'/ >" }
			});
			
			//BUSCA EXECUTANTE
			$('#busca_executante').keyup(function(){
				table_executantes.search($(this).val()).draw() ;
			})
			
			//BUSCA ATIVOS
			$('#busca_ativo').keyup(function(){
				table_ativos.search($(this).val()).draw() ;
			})
			
			//BUSCA LOCAIS
			$('#busca_local').keyup(function(){
				table_locais.search($(this).val()).draw() ;
			})
			
			//EVENTO ON CLICK TABELA EXECUTANTES
			$('#table_executantes tbody').on( 'click', 'tr', function () {
				if ( $(this).hasClass('selected') ) {
					//	$(this).removeClass('selected');
					}
				else {
					var linha = table_executantes.row( this ).index();								
					EXECUTANTE_SELECIONADO = table_executantes.cell(linha, 0).data();
					incluirexecutante();
					$("#modalexecutantes").modal("hide");				
				}
			});
			
			//EVENTO ON CLICK TABELA ATIVOS			
			$('#table_ativos tbody').on( 'click', 'tr', function () {
				if ( $(this).hasClass('selected') ) {
					//$(this).removeClass('selected');
				}else {								
					var linha = table_ativos.row( this ).index();		
					$('#ID_ATIVO').html('');					
					$('#ID_ATIVO').append($('<option>').text(table_ativos.cell(linha, 1).data()).attr('value', table_ativos.cell(linha, 0).data()));
					
					set_sistema(table_ativos.cell(linha, 1).data());
					$("#modalativos").modal("hide");				
				}
			});
			
			//EVENTO ON CLICK TABELA LOCAIS
			$('#table_locais tbody').on( 'click', 'tr', function () {
				if ( $(this).hasClass('selected') ) {
					//$(this).removeClass('selected');
				}else {								
					var linha = table_ativos.row( this ).index();		
					$('#ID_LOCAL').html('');					
					$('#ID_LOCAL').append($('<option>').text(table_locais.cell(linha, 1).data()).attr('value', table_locais.cell(linha, 0).data()));
					$("#modallocais").modal("hide");
					
					//busca ativos para o local selecionado
					busca_ativo(table_locais.cell(linha, 1).data());
				}
			});
			
			//EVENTO ON CLICK TABELA EXECUTANTES SERVIÇO
			$('#table_executantes_servico tbody').on( 'click', 'tr', function () {
				if ( $(this).hasClass('selected') ) {
					//	$(this).removeClass('selected');
				}else {				
					var linha = table_executantes_servico.row( this ).index();								
					EXECUTANTE_SELECIONADO = table_executantes_servico.cell(linha, 1).data();					
				}
			});
		});
		
		function dados_linha(linha){											
			SERVICO_SELECIONADO = table_dados.cell(linha, 0).data(); 				
			var aux = "";
			
			limpa_campos();
			
			$.getJSON("/classes/caderno/servicos_ajax.php?w=" + SERVICO_SELECIONADO , function(result){						
				document.getElementById("DS_SERVICO").value = result.data[0].DS_SERVICO;				
				document.getElementById('ID_TIPO_SERVICO').value = result.data[0].ID_TIPO_SERVICO;
				document.getElementById("DT_SERVICO").value = result.data[0].DT_SERVICO;				
				document.getElementById("HR_INICIO").value = result.data[0].HR_INICIO;
				document.getElementById("HR_FIM").value = result.data[0].HR_FIM;				
				document.getElementById("ID_LOCAL").value = result.data[0].ID_LOCAL;
				document.getElementById("ID_SISTEMA").value = result.data[0].ID_SISTEMA;
				document.getElementById("NM_USUARIO").innerHTML = primeiro_nome(result.data[0].NM_USUARIO);
				document.getElementById("CD_MATRICULA").innerHTML = result.data[0].CD_MATRICULA;
				document.getElementById("NM_SUPERVISAO").innerHTML = result.data[0].NM_SUPERVISAO;
				document.getElementById("DS_TURMA").innerHTML = result.data[0].DS_TURMA;
				document.getElementById("DS_OM").value = result.data[0].DS_OM;
				busca_ativo(result.data[0].DS_ATIVO);	//usado na pesquisa de ativo
				$('#ID_ATIVO').append($('<option>').text(result.data[0].DS_ATIVO).attr('value', result.data[0].ID_ATIVO)); 
				$('#ID_LOCAL').append($('<option>').text(result.data[0].DS_LOCAL).attr('value', result.data[0].ID_LOCAL)); 
				
				//btapropriado
				var ap = result.data[0].BT_APROPRIADO;
				if (ap.length > 1) document.getElementById("BT_APROPRIADO").value = 1;
				else document.getElementById("BT_APROPRIADO").value = 0;
				//document.getElementById("BT_APROPRIADO").value = result.data[0].BT_APROPRIADO;
				
				set_sub_sistemas(result.data[0].ID_SISTEMA);
				
				//aguarda o carregamento dos selects acima antes de setar o campo
				setTimeout(function(){	
					document.getElementById("ID_LINHA").value = result.data[0].ID_LINHA;
					document.getElementById("ID_SUB_SISTEMA").value = result.data[0].ID_SUB_SISTEMA;
				},500);	
				
				//carrega excessoes
				excessoes();
				
				//carrega executantes do serviço
				var str = file_executantes_servico + "?w=" + SERVICO_SELECIONADO;					
				table_executantes_servico.ajax.url(str).load();		

				//exibe/oculta btn_ps (passagem de serviço)
				if (result.data[0].ID_TIPO_SERVICO == 14 && result.data[0].BT_PASSAGEM_CONCLUIDA == 0) 
					document.getElementById('btn_ps').style.display = 'block';
				else document.getElementById('btn_ps').style.display = 'none';
				
				document.getElementById('btn_excluir').style.display = 'block';
				document.getElementById('tab_executantes').style.visibility = 'visible';
				document.getElementById('tr_usuario_lancou').style.visibility = 'visible';
				
			});				
		}
		
		function excessoes(){
			var id = document.getElementById("ID_TIPO_SERVICO").value;
			
			document.getElementById("td_ds_servico").style.visibility = "visible";
			document.getElementById("td_sistema").style.visibility = "visible";
			document.getElementById("td_sub_sistema").style.visibility = "visible";	
			document.getElementById("td_om").style.visibility = "visible";	
			document.getElementById("td_apropriado").style.visibility = "visible";	
			document.getElementById("td_hr_inicio").style.visibility = "visible";	
			document.getElementById("td_hr_fim").style.visibility = "visible";	
			document.getElementById("td_id_local").style.visibility = "visible";	
			document.getElementById("td_id_linha").style.visibility = "visible";	
			document.getElementById("td_id_ativo").style.visibility = "visible";	
			
			//checklist passageiro, Config. Diam. Rodas, Des/lig taco gerador, Download Fel, Download MML, IC, IV, Rot 
			if (id==2 || id==3 || id==6 || id==7 || id==8 || id==9 || id==10 || id==16){
				document.getElementById("td_ds_servico").style.visibility = "hidden";
				document.getElementById("td_sistema").style.visibility = "hidden";
				document.getElementById("td_sub_sistema").style.visibility = "hidden";
			}			
			if(id==2){document.getElementById("td_ds_servico").style.visibility = "visible";}
			
			//passagem de serviço
			if (id==14){				
				document.getElementById("td_sistema").style.visibility = "hidden";
				document.getElementById("td_sub_sistema").style.visibility = "hidden";
				document.getElementById("td_om").style.visibility = "hidden";
				document.getElementById("td_apropriado").style.visibility = "hidden";
				document.getElementById("td_hr_inicio").style.visibility = "hidden";
				document.getElementById("td_hr_fim").style.visibility = "hidden";				
			}
			
			//Treinamento, Periódico, Reunião, Serviço de apoio
			if (id==18 || id==19 || id==20 || id==21){
				document.getElementById("td_id_local").style.visibility = "hidden";
				document.getElementById("td_id_linha").style.visibility = "hidden";
				document.getElementById("td_id_ativo").style.visibility = "hidden";
				document.getElementById("td_om").style.visibility = "hidden";
				document.getElementById("td_apropriado").style.visibility = "hidden";
				document.getElementById("td_sistema").style.visibility = "hidden";
				document.getElementById("td_sub_sistema").style.visibility = "hidden";
			}
		}
		
		window.onload = function() {
			//AJUSTE DO TAMANHO DAS COLUNAS
			//$('thead > tr> th:nth-child(1)').css({ 'min-width': '50px', 'max-width': '50px' });			
		}
			
		function incluirexecutante(){				
			var str = "";			
			str = "&ID_SERVICO=" + SERVICO_SELECIONADO;
			str += "&ID_EXECUTANTE=" + EXECUTANTE_SELECIONADO;				
			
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
						table_executantes_servico.ajax.url(file_executantes_servico + "?w=" + SERVICO_SELECIONADO).load();	
					}				
					
					if (str.indexOf('erro') > -1){
						msgalert("Erro ao tentar incluir executante.");
						//msgalert(str);
					}
					
					if (str.indexOf('acesso') > -1){
						msgalert("Apenas administradores e autor do serviço podem incluir executantes.");							
					}
				}
			};
			str = "/sgm/caderno/controles/controles_executantes_ajax.php?acao=incluir" + str;			
			xmlhttp.open("GET",str,true);
			xmlhttp.send();					
		}
		
		function removeexecutante(str){								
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
						table_executantes_servico.ajax.url(file_executantes_servico + "?w=" + SERVICO_SELECIONADO).load();						
					}
					
									
					if (str.indexOf('erro') > -1){
						msgalert("Erro ao tentar excluir executante.\n"+str);							
					}
					
					if (str.indexOf('acesso') > -1){
						msgalert("Apenas administradores e autor do registro podem remover executantes.");							
					}
				}
			};
			str = "/sgm/caderno/controles/controles_executantes_ajax.php?acao=excluir&codigo=" + str;			
			xmlhttp.open("GET",str,true);
			xmlhttp.send();					
		}
	
		//função de editar
		var ultimoID = "";
		function salvar(){		
			var str = valida_campos();
			if (str.length < 5) return;
			
			//checa se é edição ou inserção
			if (novo == true){
				str += "&ID_USUARIO_LANCOU=<?php echo $_SESSION['ID_USUARIO'];?>";
				str += "&ID_SUPERVISAO=<?php echo $_SESSION['ID_SUPERVISAO'];?>";
				str += "&ID_TURMA=<?php echo $_SESSION['ID_TURMA'];?>";
				str += "&acao=incluir";
			} 
			else str += "&acao=editar";
			
			str += "&campoid=ID_SERVICO&tabela=TBL_SERVICOS";			
			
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
						//reload dados
						table_dados.ajax.url(temp_fileajax).load();
						houvemudança = false;	//reset da variavel
						
						//checa se é novo ou editar				
						if(novo == true) {
							ultimoID = str.substr(7, str.length - 7); //se for insert captura o id;		
							//limpacampos criticos
							document.getElementById('ID_ATIVO').value = " ";
							document.getElementById("DS_OM").value ="";
							document.getElementById('HR_INICIO').value = "";
							document.getElementById('HR_FIM').value = "";
							
							msgalert("DADOS SALVOS COM SUCESSO!");	
						}else{
							checa_pendencias(SERVICO_SELECIONADO);
						}
					}
					
					if (str.indexOf('erro') > -1){
						msgalert("Erro ao tentar salvar o registro." );							
					}					
						
					if (str.indexOf('acesso') > -1){
						msgalert("Apenas administradores e autor do registro podem editar registros.");							
					}
					
					if (str.indexOf('executante') > -1){
						msgalert("É preciso adicionar pelo menos um executante.");							
					}	

					if (str.indexOf('login') > -1){
						alert("POR FAVOR EFETUE LOGIN.");
						location="/classes/login.php";
					}
				}
			};
			xmlhttp.open("GET",encodeURI("/sgm/caderno/controles/controles_ajax.php?"+str),true);
			xmlhttp.send();			
		}
		
		function checa_pendencias(){				
			var id_local = document.getElementById('ID_LOCAL').value;
			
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
						var qtd = str.substr(7, str.length - 7); //captura a quantidades;		
						
						if (Number(qtd) > 0) {
							var confirma = confirm("Foram encontradas pendências para o local selecionado.\nDeseja visualizar?");
							if (confirma) location='pendencias.php?id_local=' + id_local;
						}else{
							msgalert("DADOS SALVOS COM SUCESSO.");
						}
					}
					
					if (str.indexOf('erro') > -1){
						msgalert("Erro ao checar pendências." );							
					}	
				}
			};
			var str = "/sgm/caderno/controles/controles_ajax.php?acao=checa_pendencias&id_local="+id_local;			
			xmlhttp.open("GET",encodeURI(str),true);
			xmlhttp.send();			
		}
		
		
		function valida_campos(){
			//VALIDAÇÃO DAS DATAS
			
			var ID_TIPO_SERVICO = document.getElementById('ID_TIPO_SERVICO').value;
			var DT_SERVICO = document.getElementById('DT_SERVICO').value;			
			var HR_INICIO =  document.getElementById('HR_INICIO').value;
			var HR_FIM =  document.getElementById('HR_FIM').value;			
			var DS_SERVICO = document.getElementById('DS_SERVICO').value;
			var ID_LOCAL = document.getElementById('ID_LOCAL').value;
			var ID_LINHA = document.getElementById('ID_LINHA').value;
			var ID_ATIVO = document.getElementById('ID_ATIVO').value;
			var DS_OM = document.getElementById('DS_OM').value;
			var ID_SUB_SISTEMA = document.getElementById('ID_SUB_SISTEMA').value;
			var BT_APROPRIADO = document.getElementById('BT_APROPRIADO').value;
			
			//valida TIPO SERVIÇO			
			if (ID_TIPO_SERVICO.length < 1){
				alert("Selecione um tipo de serviço.");
				document.getElementById("ID_TIPO_SERVICO").focus();
				return "0";
			}
			
			//valida data
			if (DT_SERVICO.length < 10){				
				alert("Preencha o campo 'DATA DO SERVIÇO' corretamente.");
				document.getElementById("DT_SERVICO").focus();
				return "0";
			}
			
			//valida hora INICIO
			if (document.getElementById("td_hr_inicio").style.visibility == "visible")
			if (HR_INICIO.length < 5){
				alert("Preencha o campo 'HORA INÍCIO' corretamente.");
				document.getElementById("HR_INICIO").focus();
				return "0";
			}
			
			//valida hora FIM
			if (document.getElementById("td_hr_fim").style.visibility == "visible")
			if (HR_FIM.length < 5){				
				alert("Preencha o campo 'HORA FIM' corretamente.");
				document.getElementById("HR_FIM").focus();
				return "0";
			}
			
			//verifica se hora fim é menor que hora inicio
			if (document.getElementById("td_hr_inicio").style.visibility == "visible"){
				var teste = valida_horas();
				if (!teste) {
					alert('Campo "HORA FIM" não pode ser menor nem igual a HORA INÍCIO.');				
					document.getElementById("HR_FIM").focus();
					return "0";
				}
			}
			
			if (document.getElementById("td_ds_servico").style.visibility == "visible")
			if (DS_SERVICO.length < 5){
				alert('Preencha o campo DESCRIÇÃO DA ATIVIDADE com mais detalhes.');
				document.getElementById('DS_SERVICO').focus();
				return "0";
			}
			
			//verifica local
			if (document.getElementById("td_id_local").style.visibility == "visible")
			if (ID_LOCAL.length <1) {
				alert('Selecione um LOCAL.');				
				document.getElementById("ID_LOCAL").focus();
				return "0";
			}
			
			//verifica linha
			if (document.getElementById("td_id_linha").style.visibility == "visible")
			if (ID_LINHA.length < 1) {
				alert('Selecione uma LINHA.');				
				document.getElementById("ID_LINHA").focus();
				return "0";
			}
			
			//verifica ativo
			if (document.getElementById("td_id_ativo").style.visibility == "visible")
			if (ID_ATIVO.length < 1) {
				alert('Selecione um ATIVO.');				
				document.getElementById("ID_LOCAL").focus();
				return "0";
			}
			
			//verifica sistema			
			if (document.getElementById("td_sistema").style.visibility == "visible")
			if (ID_SISTEMA.length < 1) {
				alert('Selecione um SISTEMA.');				
				document.getElementById("ID_SISTEMA").focus();
				return "0";
			}
			
			//verifica sub_sistema				
			if (document.getElementById("td_sub_sistema").style.visibility == "visible")
			if (ID_SUB_SISTEMA.length < 1) {
				alert('Selecione um SUB SISTEMA.');				
				document.getElementById("ID_SUB_SISTEMA").focus();
				return "0";
			}
			
						
			var str = "";
			if (novo == false) str =  "ID_SERVICO=" + SERVICO_SELECIONADO;				
			str += "&ID_TIPO_SERVICO=" + ID_TIPO_SERVICO;				
			str += "&DT_SERVICO=" + formatadata(DT_SERVICO);				
			
			if (document.getElementById("td_hr_inicio").style.visibility == "visible")
			str += "&HR_INICIO=" + settextOUT(HR_INICIO);
			
			if (document.getElementById("td_hr_fim").style.visibility == "visible")
			str += "&HR_FIM=" + settextOUT(HR_FIM);
		
			if (document.getElementById("td_ds_servico").style.visibility == "visible")
			str += "&DS_SERVICO=" + settextOUT(DS_SERVICO);
		
			if (document.getElementById("td_id_local").style.visibility == "visible")
			str += "&ID_LOCAL=" + ID_LOCAL;
		
			if (document.getElementById("td_id_linha").style.visibility == "visible")
			str += "&ID_LINHA=" + ID_LINHA;
		
			if (document.getElementById("td_id_ativo").style.visibility == "visible")
			str += "&ID_ATIVO=" + ID_ATIVO;
		
			if (document.getElementById("td_om").style.visibility == "visible")
			str += "&DS_OM=" + settextOUT(DS_OM);
		
			if (document.getElementById("td_sub_sistema").style.visibility == "visible")
			str += "&ID_SUB_SISTEMA=" + ID_SUB_SISTEMA;
			
			if (document.getElementById("td_apropriado").style.visibility == "visible")
			str += "&BT_APROPRIADO=" + BT_APROPRIADO;
			return str;
			
		}

		//Exclui o registro
		function excluir(){		
			$("#modaldados").modal("hide");
			var confirma = confirm('DESEJA REALMENTE EXCLUIR O SERVIÇO "'+SERVICO_SELECIONADO+ '"?');
			
			if (confirma){			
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
							//reload dados
							table_dados.ajax.url(temp_fileajax).load();
							msgalert("SERVIÇO EXCLUÍDO COM SUCESSO!");	
						}
						
						if (str.indexOf('erro') > -1){
							msgalert("Erro ao tentar excluir o registro." );							
						}
																
						if (str.indexOf('acesso') > -1){
							msgalert("Apenas administradores e autor do registro podem excluir registros.");							
						}						
					}
				};
				xmlhttp.open("GET",encodeURI("/sgm/caderno/controles/controles_ajax.php?acao=excluir&campoid=ID_SERVICO&tabela=TBL_SERVICOS&codigo=" +SERVICO_SELECIONADO),true);
				xmlhttp.send();	
			}
		}	
		
		function passagem_servico(){		
			var str;
			var confirma = confirm("Deseja realmente dar baixa nesta passagem de serviço?");
			if (!confirma) return;
			
			str = "?acao=passagem_servico";
			str += "&ID_SERVICO=" + SERVICO_SELECIONADO;
				
			if (window.XMLHttpRequest) {
				// code for IE7+, Firefox, Chrome, Opera, Safari
				xmlhttp = new XMLHttpRequest();
			} else {
				// code for IE6, IE5
				xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
			}
			xmlhttp.onreadystatechange = function() {
				if (this.readyState == 4 && this.status == 200) {
					var str = this.response;
					
					if (str.indexOf('sucesso') > -1){		
						//se for insert captura o id;						
						if(novo == true) ultimoID = str.substr(7, str.length - 7);
						
						//reload dados
						//var filtro = document.getElementById("sl_filtros").value;
						//table_dados.ajax.url(fileajax+"?o="+filtro).load();
						table_dados.ajax.url(temp_fileajax).load();						
						msgalert("PASSAGEM DE SERVIÇO BAIXADA!");							
					}
					
					if (str.indexOf('erro') > -1){
						msgalert("Erro ao tentar salvar o registro." );							
					}					
						
					if (str.indexOf('acesso') > -1){
						msgalert("Apenas administradores e autor do registro podem editar este registro.");							
					}							
				}
			};
			str = "/sgm/caderno/controles/controles_ajax.php"+str;			
			xmlhttp.open("GET",encodeURI(str),true);
			xmlhttp.send();			
		}
		
		function limpa_campos(){			
			document.getElementById('ID_TIPO_SERVICO').value = " ";
			document.getElementById('DT_SERVICO').value = hoje();			
			document.getElementById('HR_INICIO').value = "";
			document.getElementById('HR_FIM').value = "";
			document.getElementById('DS_SERVICO').value = "";
			document.getElementById('ID_LOCAL').value = " ";
			document.getElementById('ID_LINHA').value = " ";
			document.getElementById('ID_ATIVO').value = " ";
			document.getElementById('DS_OM').value = " ";
			document.getElementById('ID_SISTEMA').value = " ";
			document.getElementById('ID_SUB_SISTEMA').value = " ";			
			document.getElementById('BT_APROPRIADO').value = 0;		
			$("#ID_ATIVO").html('');
			$("#ID_SUB_SISTEMA").html('');			
			document.getElementById("td_ds_servico").style.visibility = "visible";
			document.getElementById("td_sistema").style.visibility = "visible";
			document.getElementById("td_sub_sistema").style.visibility = "visible";	
			document.getElementById("td_om").style.visibility = "visible";	
			document.getElementById("td_apropriado").style.visibility = "visible";	
			document.getElementById("td_hr_inicio").style.visibility = "visible";	
			document.getElementById("td_hr_fim").style.visibility = "visible";	
			document.getElementById("td_id_local").style.visibility = "visible";	
			document.getElementById("td_id_linha").style.visibility = "visible";	
			document.getElementById("td_id_ativo").style.visibility = "visible";			
		}
		
		function primeiro_nome(str){
			var pos = str.indexOf(" ");
			if (pos > -1){
				str = str.substr(0, pos);				
			}			
			return str;
		}
		
		$(function() {
			$("#DT_SERVICO").datepicker({format: "dd/mm/yyyy"}).datepicker("setDate",'now');	
			$('#DT_SERVICO').datepicker().on('changeDate', function (ev) {
				$('.datepicker').hide();
			});
		});
		
		function set_sistema(ativo){
			//separa sistema
			if (ativo != "OUTRO") var sistema = ativo.substr(13, 5);
			else sistema = ativo;			
			
			if (sistema == "SINAL") {document.getElementById("ID_SISTEMA").value = 1; set_sub_sistemas(1);}
			if (sistema == "AUTOM") {document.getElementById("ID_SISTEMA").value = 2; set_sub_sistemas(2);}
			if (sistema == "TELEC") {document.getElementById("ID_SISTEMA").value = 3; set_sub_sistemas(3);}
			if (sistema == "ENERG") {document.getElementById("ID_SISTEMA").value = 4; set_sub_sistemas(4);}
			if (sistema == "MISCE") {document.getElementById("ID_SISTEMA").value = 5; set_sub_sistemas(5);}
			if (sistema == "BORDO") {document.getElementById("ID_SISTEMA").value = 6; set_sub_sistemas(6);}
			if (sistema == "OUTRO") {document.getElementById("ID_SISTEMA").value = 7; set_sub_sistemas(7);}
			if (sistema == "APOIO") {document.getElementById("ID_SISTEMA").value = 8; set_sub_sistemas(8);}
		}
		
		function busca_ativo(local){
			document.getElementById("busca_ativo").value = local;
			table_ativos.search(local).draw();
		}
		
		
		
	</script>
</body>
</html>