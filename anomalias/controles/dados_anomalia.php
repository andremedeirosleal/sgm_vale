<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<link rel="stylesheet" href="../anomalias\css\anomalias.css">

	<style>
		input, select{margin:5px !important;}
	</style>

	<!--Modal ADICIONA MATERIAIS-->
	<div class="modal fade alert" style="z-index:9999" id="modalmaterial" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
		<div class="modal-dialog" Style="width:800px;">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="lineModalLabel">Adicionar material </h5>
					<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">x</span><span class="sr-only">Close</span></button>					
				</div>
				<div class="modal-body">	
					
					<form name="formdados" id="formdados" method="post" action="index.php" enctype="multipart/form-data">						
						
						<table width="100%" border="0" align="center">
							
							<tr>
								<td width="10px"><div align="right" class="field_name"><strong>Material </div></td>
								<td colspan=2><select onclick="$('#modalmateriais').modal('show')" class="form-control"  name="ID_MATERIAL" id="ID_MATERIAL"></select></td>
								<td width="30px">
									<div align="right"><button type="button" align="right" class="btn btn-default" style="margin:0px; margin-left:0px; align:right" Title="Pesquisar por material" data-toggle="modal"  data-target="#modalmateriais" ><span class="glyphicon glyphicon-search"></span></button></div>
								</td>
							</tr>
						</table>
						<table width="100%" border="0" align="center">
							<tr>
								<td width=""><div align="right" class="field_name"><strong>Quantidade</div></td>
								<td><input class="form-control" style="width:100px" name="QTD_MATERIAL" id="QTD_MATERIAL" onKeyPress="return isNumberKey(event)"/></td>
							</tr>
						</table>
							
						<input type="hidden" name="acao" id="acao" value=""/>	
					</form>						
					<div class="btn_form">
						<button class="btn btnvale"  onclick="incluirmaterial()">Salvar</button>						
						<button class="btn btnvale"  onclick="$('#modalmaterial').modal('hide')">Fechar</button>
					</div>				
				</div>
			</div>
		</div>
	</div> 

		<!--Modal MATERIAIS-->
		<div class="modal fade alert" style="z-index:9999" id="modalmateriais" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
		<div class="modal-dialog" Style="width:1000px;">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="lineModalLabel">Pesquisar material</h5>
					<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">x</span><span class="sr-only">Close</span></button>					
				</div>
				<div class="modal-body">				
					<div class="form-group" align="center">							
						<input type="text" class="form-control" Style="width:461px" id="busca_material" placeholder="Pesquisar por"  autofocus >
					</div>			
					<div align="center" class="table-responsive">						
						<table align="center" class="cell-border hover compact" id="table_materiais" width="99%" cellspacing="0" >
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

	<!--Modal TODOS MATERIAIS DE ANOMALIAS-->
	<div class="modal fade alert" style="z-index:9999" id="modal_relatoriomateriais" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
		<div class="modal-dialog" Style="width:1000px;">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="lineModalLabel">Pesquisar material</h5>
					<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">x</span><span class="sr-only">Close</span></button>					
				</div>
				<div class="modal-body">				
				<div align="center" class="table-responsive">
						<br>
						<table align="center" class="hover compact" id="table_relatorio_materiais" width="99%" cellspacing="0" >
							<thead>                
							</thead>
							<tfoot>											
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
		</div>
	</div> 

	<!--Modal ITENS-->
	<div class="modal fade alert" style="z-index:9999" id="modalitens" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
		<div class="modal-dialog" Style="width:500px;">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="lineModalLabel">Pesquisar Item</h5>
					<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">x</span><span class="sr-only">Close</span></button>					
				</div>
				<div class="modal-body">				
					<div class="form-group" align="center">							
						<input type="text" class="form-control" Style="width:461px" id="busca_item" placeholder="Pesquisar por"  autofocus >
					</div>			
					<div align="center" class="table-responsive">						
						<table align="center" class="cell-border hover compact" id="table_itens" width="99%" cellspacing="0" >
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
		<div class="modal-dialog" style="width:1300px; height:400px;"  >
			<div class="modal-content" >
				<div class="modal-header" style="cursor:grab;">
					<h5 class="modal-title" id="lineModalLabel">Dados</h5>
					<button type="button" class="close" data-dismiss="modal" onclick="limpa_campos()"><span aria-hidden="true">x</span><span class="sr-only">Close</span></button>					
				</div>
				<div  class="modal-body">
					<div align="center">
										  
						<ul class="nav nav-tabs">
							<li ><a class="selected" data-toggle="tab" href="#menu0" id="tab_anomalia">Anomalia</a></li>							
							<li><a data-toggle="tab" href="#menu2" id="tab_materiais" onclick="checa_changes();" >Materiais</a></li>
							<!--li ><a data-toggle="tab"  href="#menu1" id="tab2">Materiais</a></li-->
						</ul>
						<div class="grande-tab dados" >
							<div class="tab-content">
							<div id="menu0" class="tab-pane fade" onkeyup=" alteracao()">									
									<div class="inner_table"> <br>
										<form id="form_anomalia">
											<div class="row_form row_1">
												<div class="dt_inspecao">
													<label class="labelcampos" for="DT_INSPECAO">Data da inspeção </label>	
													<input type="text" class="form-control" id="DT_INSPECAO" placeholder="__/__/____" maxlength=10 />
												</div>									
												<div class="nr_om">
													<label class="labelcampos" for="NR_OM">Ordem de manutenção</label>	
													<input type="text" class="form-control" id="NR_OM" maxlength='12' onKeyPress="return isNumberKey(event)"/>	
												</div>
											</div>

											<div class="row_form">
												<label class="label_row" for="row_2">Dados de localização</label>
											</div>	
											<div class="row_form">
												<div class="col_form"> 
													<label class="labelcampos text-left" for="ID_SUPERVISAO">Sede</label>	
													<select class="form-control" id="ID_SUPERVISAO" onchange="set_sistemas(), alteracao()"/> 
													<select /> 
												</div>

												<div class="col_form">
													<label class="labelcampos text-left" for="ID_SISTEMA">Sistema</label>	
													<select class="form-control" id="ID_SISTEMA" onchange="set_grupos(), alteracao()"/> 
													<select /> 
												</div>
												<div class="col_form">
													<label class="labelcampos text-left" for="ID_GRUPO">Grupo</label>	
													<select class="form-control" id="ID_GRUPO" onchange="set_local()" onchange="alteracao()"/> 
													<select/> 
												</div>
												<div class="col_form">
													<label class="labelcampos text-left" for="ID_LOCAL">Local</label>	
													<select class="form-control" id="ID_LOCAL" onchange="set_local_instalacao()" onchange="alteracao()"/> 
													<select/> 
												</div>
												<div class="col_form">
													<label class="labelcampos text-left" for="DS_LOCAL_INSTALACAO">Local de instalação</label>	
													<select name="" id="DS_LOCAL_INSTALACAO" onchange="set_DS_COMPL_LOCAL_INSTALACAO()" ></select>
												</div>
												<div class="col_form">
													<label class="labelcampos text-left" for="DS_COMPL_LOCAL_INSTALACAO">Descrição local de instalação</label>	
													<select class="form-control" disabled id="DS_COMPL_LOCAL_INSTALACAO" onchange="alteracao()"/><select/>
												</div>
											</div>
											<div class="row_form row_atividade">
												<label class="label_row" for="row_3">Dados da atividade</label>
											</div>	
											<div class="row_form row_3 ">
												<div class="col_form text-left">
													<label class="labelcampos" for="ID_ITEM_ANOMALIA">Item</label>	
													<select class="form-control" id="ID_ITEM_ANOMALIA" onclick="$('#modalitens').modal('show'); alteracao();"/>	
													<select/>								
												</div>
												<div class="col_form text-left">
													<label class="labelcampos" for="ID_SOLUCAO">Solução</label>	
													<select class="form-control" id="ID_SOLUCAO" onchange="set_atividade()" onchange="alteracao()"/> 
													<select/>								
												</div>
												<div class="col_form text-left ">
													<label class="labelcampos" for="DS_ATIVIDADE">Descrição (40 caracteres)</label>	
													<input type="text" class="form-control" readonly maxlength=40 id="DS_ATIVIDADE"/>
												</div>
												<div class="col_form text-left ">
													<label class="labelcampos" for="DS_COMPLEMENTAR_ATIVIDADE">Descrição Detalhada</label>	
													<textarea class="form-control"  id="DS_COMPLEMENTAR_ATIVIDADE" ></textarea>									
												</div>
											</div>
											<div class="row_form row_4">
											<div class="col_form text-left">
													<label class="labelcampos" for="TP_ANOMALIA">Tipo</label>	
													<select id="TP_ANOMALIA">
														<option >CONFIABILIDADE</option>
														<option >SEDE</option>
													</select>
												</div>
												<div class="col_form text-left">
													<label class="labelcampos" for="DS_STATUS_TP">Status do tipo</label>	
													<select id="DS_STATUS_TP">
														<option >CONFIABILIDADE</option>
														<option >RISCO OPERACIONAL</option>
													</select>
												</div>
												<div class="col_form text-left">
													<label class="labelcampos" for="NR_GRAU_URGENCIA">Urgência</label>	
													<select id="NR_GRAU_URGENCIA">
														<option value="1">1</option>
														<option value="2">2</option>
														<option value="3">3</option>
													</select>
												</div>
												<div class="col_form text-left">
													<label class="labelcampos" for="NM_RESP_EXECUCAO">Resp. pela execução</label>	
													<select id="NM_RESP_EXECUCAO" onchange="set_anomalia_padronizada()" >
														<option value="ELETRO">ELETRO</option>
														<option value="ELETRO VP">ELETRO VP</option>
														<option value="VP">VP</option>
													</select>
												</div>
												<div class="col_form text-left">
													<label class="labelcampos" for="ID_ANOMALIA_PADRONIZADA">Anomalia Padronizada</label>	
													<select class="form-control" id="ID_ANOMALIA_PADRONIZADA" onchange="alteracao()"/> 
													<select/> 
												</div>
												<div class="col_form text-left">
													<label class="labelcampos" for="ID_PRO"> PRO</label>	
													<select class="form-control" id="ID_PRO" onchange="alteracao()"/> 
													<select/> 
												</div><div class="col_form text-left">
													<label class="labelcampos" for="ID_ITEM_PRO">ITEM PRO </label>	
													<select class="form-control" id="ID_ITEM_PRO" onchange="alteracao()"/> 
													<select/> 
												</div><div class="col_form text-left">
													<label class="labelcampos" for="ID_ANEXO_PRO">Anexo</label>	
													<select class="form-control" id="ID_ANEXO_PRO" onchange="alteracao()"/> 
													<select/> 
												</div>
											</div>
											<div class="ultma_row">
												<div class="col_form col_energia">
													<div class="row_form">
														<label class="label_row" for="row_3">Dados de energia</label>
													</div>	
													<div class="energia">
														<div class="row_form row_5">
															<div class="col_form text-left">
																<label class="labelcampos" for="DS_TRECHO">Trecho</label>	
																<select id="DS_TRECHO">
																	<option value=" "></option>
																	<option value="H001 A H013">H001 A H013</option>
																	<option value="H014 A H029">H014 A H029</option>
																	<option value="H030 A H044">H030 A H044</option>
																	<option value="H045 A H058">H045 A H058</option>
																	<option value="H059 A H073">H059 A H073</option>
																	<option value="H074 A H092">H074 A H092</option>
																	<option value="H084 A HP07">H084 A HP07</option>
																	<option value="H09I A H19I">H09I A H19I</option>
																	<option value="RAMAL PAB">RAMAL PAB</option>
																	<option value="RAMAL PPV">RAMAL PPV</option>
																	<option value="PTU">PTU</option>
																	<option value="PGC">PGC</option>
																</select>
															</div>
															<div class="col_form">
																<label class="labelcampos" for="NR_KM">KM</label>	
																<input type="text" class="form-control" id="NR_KM" onKeyPress="return isNumberKey(event)" />
															</div>
															<div id="BL_DESLIG_ELR">
																<label class="labelcampos" for="DS_DESLIGAR_LTR">Desligar LTR?</label>
																<div class="row_ltr">
																	<select id="DS_DESLIGAR_LTR">
																		<option value="sim">Sim</option>
																		<option value="Não">Não</option>
																	</select> 
																</div>
															</div>
														</div>
														<div class="row_form row_4">
															<div class="col_form text-left">
																<label class="labelcampos" for="ID_POSTE_INICIAL">Poste inicial</label>	
																<select class="form-control" id="ID_POSTE_INICIAL" onchange="alteracao()"/><select/>
															</div>
															<div class="col_form text-left">
																<label class="labelcampos" for="ID_POSTE_FINAL">Poste final</label>	
																<select class="form-control" id="ID_POSTE_FINAL" onchange="alteracao()"/><select/>
															</div>
															<div id="TP_TRANSPORTE">
																<label class="labelcampos" for="DS_ACESSO_SKY">Acesso Sky?</label>
																<div class="row_transporte">
																	<select id="DS_ACESSO_SKY">
																		<option value="sim">Sim</option>
																		<option value="Não">Não</option>
																	</select>
																</div>
															</div>
														</div>
													</div>
												</div>
												<div class="col_form col_planejamento">
													<div class="row_form">
														<label class="label_row" for="">Dados do planejamento</label>
													</div>	
													<div class="planejamento">
														<label id="label_planejamento">
															Mão de obra
														</label>
														<div class="row_planejamento">
															<div class="col_form">
																<label class="labelcampos" for="NR_QTD_TECNICOS">Tec</label>	
																<input type="text" placeholder="TEC"  id="NR_QTD_TECNICOS" onKeyPress="return isNumberKey(event)" />
															</div>
															<div class="col_form">
																<label class="labelcampos" for="NR_QTD_ELETRICISTAS">Ele</label>	
																<input type="text" placeholder="ELE" class="form-control" id="NR_QTD_ELETRICISTAS" onKeyPress="return isNumberKey(event)" />
															</div>
															<div class="col_form">
																<label class="labelcampos" for="HR_DURACAO">Duração</label>	
																<input type="text" class="form-control"id="HR_DURACAO" maxlength=5 onkeypress="return formata_hora('HR_DURACAO', event)" onchange="Verifica_Hora('HR_DURACAO')"/>
															</div>
															<div class="col_form">
																<label class="labelcampos" for="DS_IMPACTANTE">Impactante LDL?</label>
																	<div class="row_impactante">
																	<select id="DS_IMPACTANTE">
																		<option value="sim">Sim</option>
																		<option value="Não">Não</option>
																	</select>
																	</div>
																</div>
															</div>
														<div class="row_planejamento">
															<label class="BL_MATERIAIS">Material</label>
															<div class="row_material">
																<select id="BL_MATERIAIS">
																	<option value="sim">Sim</option>
																	<option value="Não">Não</option>
																</select>
															</div>
														</div>
													</div>
												</div>
											</div>
										</form>
									</div>
									<br>
									<div id="tb_btns">
										<div class="btn_form">
											<button ali class="btn btn-default btnvale" data-dismiss="modal" onclick="limpa_campos()">Fechar</button>
											<button class="btn btn-default btnvale" id="btn_excluir" onclick="excluir()">Excluir</button>
										</div>
										<div class="btn_form">
										<button class="btn btn-default btnvale" onclick="salvar()">Salvar</button>
										</div>
									</div>
								</div>
								
								<div id="menu2" class="tab-pane fade">
									<div align="center" class="table-responsive">
										<br>
										<table align="center" class="hover compact" id="table_materiais_anomalia" width="99%" cellspacing="0" >
											<thead>                
											</thead>
											<tfoot>											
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
									<div>
									<br>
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
		var table_materiais_anomalia;
		var table_materiais;		
		var file_relatorio_materiais = '/classes/anomalias/materiais_anomalia_ajax.php';
		var file_materiais_anomalia = '/classes/anomalias/materiais_anomalia_ajax.php';
		var file_materiais = '/classes/anomalias/materiais_ajax.php';	
		var file_itens = '/classes/anomalias/itens_anomalias_ajax.php';
		
		var MATERIAL_SELECIONADO = "";				
		var ANOALIA_SELECIONADA = "";

		//sinaliza se houve alteração no registro
		var houvemudança = false;		
		function alteracao(){
			houvemudança = true;
		}
		
		function valida_horas(){
			var HR = document.getElementById('HR_DURACAO');
			//total de hora inicio
			hrs = (HR.value.substring(0,2));
			min = (HR.value.substring(3,5));
			var THR = (Number(hrs) *100)+ Number(min);
		}

		setsupervisao();			
		//carrega as supervisoes
		function setsupervisao(){			
			var str = "";
			$('#ID_SUPERVISAO').html('');
			$.getJSON("/classes/anomalias/supervisoes_ajax.php", function(result){
				for(i = 0; i< result.data.length; i++){   
					$('#ID_SUPERVISAO').append($('<option>').text(result.data[i].NM_SIGLA_SUPERVISAO).attr('value', result.data[i].ID_SUPERVISAO));					
				}				
			});			
		}


		function set_sistemas(){
			var ID_SUPERVISAO = document.getElementById('ID_SUPERVISAO').value;		
			var str = "";
			$('#ID_SISTEMA').html('');
			$.getJSON("/classes/anomalias/sistemas_ajax.php?w="+ID_SUPERVISAO, function(result){
				$('#ID_SISTEMA').append($('<option>').text(" ").attr('value', " "));						
				for(i = 0; i< result.data.length; i++){   
					$('#ID_SISTEMA').append($('<option>').text(result.data[i].DS_SISTEMA).attr('value', result.data[i].ID_SISTEMA));					
				}				
			});		
		}

		function set_local(){
			var str = "";
			str += "&ID_SUPERVISAO="+ document.getElementById('ID_SUPERVISAO').value;
			str += "&ID_SISTEMA="+ document.getElementById('ID_SISTEMA').value;
			str += "&ID_GRUPO="+ document.getElementById('ID_GRUPO').value;

			$('#ID_LOCAL').html('');
			$.getJSON("/classes/anomalias/locais_ajax.php?"+str, function(result){
				$('#ID_LOCAL').append($('<option>').text(" ").attr('value', " "));
				for(i = 0; i< result.data.length; i++){
					$('#ID_LOCAL').append($('<option>').text(result.data[i].DS_LOCAL).attr('value', result.data[i].ID_LOCAL));					
				}				
			});		
		}

		function set_local_instalacao(){
			var str ="" ;
			str = "ID_LOCAL="+ document.getElementById('ID_LOCAL').value;
			str += "&ID_SISTEMA="+ document.getElementById('ID_SISTEMA').value;
			str += "&ID_SUPERVISAO="+ document.getElementById('ID_SUPERVISAO').value;
			str += "&ID_GRUPO="+ document.getElementById('ID_GRUPO').value;

			$('#DS_LOCAL_INSTALACAO').html('');
			$.getJSON("/classes/anomalias/local_instalacao_ajax.php?"+str, function(result){
				$('#DS_LOCAL_INSTALACAO').append($('<option>').text(" ").attr('value', " "));						
				for(i = 0; i< result.data.length; i++){   
					$('#DS_LOCAL_INSTALACAO').append($('<option>').text(result.data[i].DS_LOCAL_INSTALACAO).attr('value', result.data[i].DS_LOCAL_INSTALACAO));
				}				
			});		
		}
	
		function set_DS_COMPL_LOCAL_INSTALACAO(){
			DS_LOCAL_INSTALACAO = document.getElementById('DS_LOCAL_INSTALACAO').value;
			var str = "";
			$('#DS_COMPL_LOCAL_INSTALACAO').html('');
			$.getJSON("/classes/anomalias/compl_local_instalacao_ajax.php?w="+"'"+DS_LOCAL_INSTALACAO+"'", function(result){
				for(i = 0; i< result.data.length; i++){   
					$('#DS_COMPL_LOCAL_INSTALACAO').append($('<option>').text(result.data[i].DS_ATIVO).attr('value', result.data[i].DS_COMPL_LOCAL_INSTALACAO));
				}				
			});			
		}
		
		function set_grupos(){
			var str ="" ;
			str += "&ID_SISTEMA="+ document.getElementById('ID_SISTEMA').value;
			str += "&ID_SUPERVISAO="+ document.getElementById('ID_SUPERVISAO').value;

			$('#ID_GRUPO').html('');
			$.getJSON("/classes/anomalias/grupos_ajax.php?"+str, function(result){
				$('#ID_GRUPO').append($('<option>').text(" ").attr('value', " "));						
				for(i = 0; i< result.data.length; i++){   
					$('#ID_GRUPO').append($('<option>').text(result.data[i].DS_GRUPO).attr('value', result.data[i].ID_GRUPO));					
				}	
			});		
		}
		
		set_postes();
		function set_postes(){			
			var str = "";
			$('#ID_POSTE_INICIAL').html('');
			$('#ID_POSTE_FINAL').html('');
			$.getJSON("/classes/anomalias/postes_ajax.php", function(result){
				$('#ID_POSTE_INICIAL').append($('<option>').text(" ").attr('value', " "));						
				$('#ID_POSTE_FINAL').append($('<option>').text(" ").attr('value', " "));						
				for(i = 0; i< result.data.length; i++){   
					$('#ID_POSTE_INICIAL').append($('<option>').text(result.data[i].DS_POSTE).attr('value', result.data[i].ID_POSTE));
					$('#ID_POSTE_FINAL').append($('<option>').text(result.data[i].DS_POSTE).attr('value', result.data[i].ID_POSTE));
				}				
			});			
		}

		set_solucao();
		function set_solucao(){			
			var str = "";
			$('#ID_SOLUCAO').html('');
			$.getJSON("/classes/anomalias/solucoes_ajax.php", function(result){
				$('#ID_SOLUCAO').append($('<option>').text(" ").attr('value', " "));	
				for(i = 0; i< result.data.length; i++){   
					$('#ID_SOLUCAO').append($('<option>').text(result.data[i].DS_SOLUCAO).attr('value', result.data[i].ID_SOLUCAO));					
				}				
			});			
		}
				
		set_atividade();
		function set_atividade(){
			document.getElementById("DS_ATIVIDADE").value =
			$('#ID_SOLUCAO option:selected').text() +' '+ $('#ID_ITEM_ANOMALIA option:selected').text();
		}
		
		function set_anomalia_padronizada(){
			var NM_RESP_EXECUCAO = document.getElementById('NM_RESP_EXECUCAO').value;
			if(NM_RESP_EXECUCAO == "VP"){
				NM_RESP_EXECUCAO = "ELETRO VP";
			}
			var str = "";
			$('#ID_ANOMALIA_PADRONIZADA').html('');
			$.getJSON("/classes/anomalias/anomalia_pad_ajax.php?w="+"'"+NM_RESP_EXECUCAO+"'", function(result){
				$('#ID_ANOMALIA_PADRONIZADA').append($('<option>').text(" ").attr('value', " "));
				for(i = 0; i< result.data.length; i++){
					$('#ID_ANOMALIA_PADRONIZADA').append($('<option>').text(result.data[i].DS_ANOMALIA_PADRONIZADA).attr('value', result.data[i].ID_ANOMALIA_PADRONIZADA));
				}
			});
		}

		set_pro();
		function set_pro(){			
			$('#ID_PRO').html('');
			$.getJSON("/classes/anomalias/pros_anomalias_ajax.php", function(result){
				for(i = 0; i< result.data.length; i++){   
					$('#ID_PRO').append($('<option>').text(result.data[i].DS_PRO).attr('value', result.data[i].ID_PRO));					
				}				
			});			
		}

		set_item_pro();
		function set_item_pro(){			
			$('#ID_ITEM_PRO').html('');
			$.getJSON("/classes/anomalias/itens_pro_ajax.php", function(result){
				for(i = 0; i< result.data.length; i++){   
					$('#ID_ITEM_PRO').append($('<option>').text(result.data[i].DS_ITEM_PRO).attr('value', result.data[i].ID_ITEM_PRO));					
				}				
			});			
		}
		
		set_anexo_pro();
		function set_anexo_pro(){			
			$('#ID_ANEXO_PRO').html('');
			$.getJSON("/classes/anomalias/anexos_pro_ajax.php", function(result){
				for(i = 0; i< result.data.length; i++){   
					$('#ID_ANEXO_PRO').append($('<option>').text(result.data[i].DS_ANEXO_PRO).attr('value', result.data[i].ID_ANEXO_PRO));					
				}				
			});			
		}

		// LIMPA OS CAMPOS DO modalmaterial e exibe o modal.
		function incluir_material(){				
			$('#ID_MATERIAL').html('');
			document.getElementById("QTD_MATERIAL").value = 1;
			$("#modalmaterial").modal("show");
		}

		// limita um campo a caracteres numericos
		function isNumberKey(evt){
			var charCode = (evt.which) ? evt.which : event.keyCode
			
				
			//só permite numeros
			if (charCode > 31 && (charCode < 48 || charCode > 57))
				return false;	    
			return true;
		}

		
		function filtrasupervisao(sup){									
			if (sup.length >0)
				table_materiais.ajax.url(file_materiais + "?s="+sup).load();
			else	
				table_materiais.ajax.url(file_materiais).load();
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
			

			// modal MATERIAIS ANOMALIA
			table_materiais_anomalia = $('#table_materiais_anomalia').DataTable( {
				dom: 'WBrtlip', 
				"ajax":file_materiais_anomalia,
				displayLength: 10,
				paginate: true,
				colReorder: false,
				processing:true,
				filter: true,
				//"columnDefs": [ {"targets": 0,"orderable": false} ],
				"order":[[0, "desc"]],			
				columns: [
					{ "title":"Remover","data": "ID", "render": function ( data, type, row, meta ) { return '<a href="#" title="Remover material" onclick="removematerial('+data+')"><span style="color:red" class="fa fa-fw fa-times"/></a>';} },					
					{ "title":"Descrição do material", "data": "DS_MATERIAL" },
					{ "title":"Codigo VALE","data": "CD_VALE_MATERIAL" },	
					{ "title":"Descrição do fabricante","data": "DS_FABRICANTE" },	
					{ "title":"Quantidade","data": "NR_QTD", },							
				],
				buttons: [
					{extend:'excel', text:'<span class="glyphicon glyphicon-download-alt"></span> Excel', title:'Registros', titleAttr:'Download dos registros em excel'},
					{extend:'print', text:'<span class="glyphicon glyphicon-print"></span> Imprimir', titleAttr:'Imprimir registros'},
					{text: '<span class="glyphicon glyphicon-plus"></span> Incluir material', action: function ( e, dt, node, config ) {incluir_material();}},
				
				],			
			initComplete: function (){						
					var x = 0;
					this.api().columns().every( function () {
						var column = this;
						var select = $('<select class="form-control slfilter" id="slfilter'+x+'"><option value=""></option></select>')
							.on( 'change', function () {
								var val = $.fn.dataTable.util.escapeRegex($(this).val());			 
								column.search( val ? '^'+val+'$' : '', true, false ).draw();
							} );
			 
						column.data().unique().sort().each( function ( d, j ) {
							//select.append( '<option value="'+d+'">'+d+'</option>' )
						} )
						
						x++;
					});
					//document.getElementById('slfilter0').style.visibility = "hidden";
				},
				"language": {"processing": "<img src='/sgm/images/loader.gif'/ >" }
			});

			// Tabela RELATORIO DE MATERIAIS 
			table_relatorio_materiais = $('#table_relatorio_materiais').DataTable( {
				dom: 'WBrtlip', 
				"ajax":file_relatorio_materiais,
				displayLength: 10,
				paginate: true,
				colReorder: false,
				processing:true,
				filter: true,
				//"columnDefs": [ {"targets": 0,"orderable": false} ],
				"order":[[0, "desc"]],			
				columns: [
					{ "title":"Descrição do material", "data": "DS_MATERIAL" },
					{ "title":"Codigo VALE","data": "CD_VALE_MATERIAL" },	
					{ "title":"Descrição do fabricante","data": "DS_FABRICANTE" },	
					{ "title":"Quantidade","data": "NR_QTD", },		
					{ "title":"Anomalia","data": "ID_ANOMALIA", },							
				],
				buttons: [
					{extend:'excel', text:'<span class="glyphicon glyphicon-download-alt"/> Excel', title:'Registros', titleAttr:'Download dos registros em excel'},
					{extend:'print', text:'<span class="glyphicon glyphicon-print"/> Imprimir', titleAttr:'Imprimir registros'},
				],			
			initComplete: function (){						
					var x = 0;
					this.api().columns().every( function () {
						var column = this;
						var select = $('<select class="form-control slfilter" id="slfilter'+x+'"><option value=""></option></select>')
							.on( 'change', function () {
								var val = $.fn.dataTable.util.escapeRegex($(this).val());			 
								column.search( val ? '^'+val+'$' : '', true, false ).draw();
							} );
			 
						column.data().unique().sort().each( function ( d, j ) {
							//select.append( '<option value="'+d+'">'+d+'</option>' )
						} )
						
						x++;
					});
					//document.getElementById('slfilter0').style.visibility = "hidden";
				},
				"language": {"processing": "<img src='/sgm/images/loader.gif'/ >" }
			});

			//TABELA MATERIAIS
			table_materiais = $('#table_materiais').DataTable( {												
				dom: 'rtip', 
				"ajax":file_materiais,
				displayLength: 10,
				paginate: true,
				colReorder: false,
				processing:true,
				filter: true,
				"order":[[0, "desc"]],						
				columns: [
					{ "title":"Código", "data": "ID_MATERIAL"},
					{ "title":"Descrição do material","data": "DS_MATERIAL" },	
					{ "title":"Código VALE", "data": "CD_VALE_MATERIAL"},
					{ "title":"Descrição do fabricante","data": "DS_FABRICANTE" },	
				],
				"language": {"processing": "<img src='/images/loader.gif'/ >" }
			});


			//TABELA ITENS ANOMALIAS
			table_itens = $('#table_itens').DataTable( {												
				dom: 'rtip', 
				"ajax":file_itens,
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
					{ "title":"Código","data": "ID_ITEM_ANOMALIA" },
					{ "title":"Descrição","data": "DS_ITEM_ANOMALIA" },											
				],
				"language": {"processing": "<img src='/images/loader.gif'/ >" }
			});
			
			//BUSCA MATERIAL
			$('#busca_material').keyup(function(){
				table_materiais.search($(this).val()).draw() ;
			})
			
			
			//BUSCA ITEM
			$('#busca_item').keyup(function(){
				table_itens.search($(this).val()).draw() ;
			})
			
			
			//evento onclick da tabela materiais		
			$('#table_materiais tbody').on( 'click', 'tr', function () {
				if ( $(this).hasClass('selected') ) {
					//	$(this).removeClass('selected');
				}else {
					$(this).addClass('selected');
					var linha = table_materiais.row( this ).index();	
					MATERIAL_SELECIONADO = table_materiais.cell(linha, 0).data();
					$('#ID_MATERIAL').html('');
					$('#ID_MATERIAL').append($('<option>').text(table_materiais.cell(linha, 1).data()).attr('value', table_materiais.cell(linha, 0).data()));
					$("#modalmateriais").modal("hide");	
					$(this).removeClass('selected');
				}
			});

			
			//EVENTO ON CLICK TABELA ITENS ANOMALIAS
			$('#table_itens tbody').on( 'click', 'tr', function () {
				if ( $(this).hasClass('selected') ) {
					//$(this).removeClass('selected');
				}else {								
					var linha = this;		
					$('#ID_ITEM_ANOMALIA').html('');					
					$('#ID_ITEM_ANOMALIA').append($('<option>').text(table_itens.cell(linha, 1).data()).attr('value', table_itens.cell(linha, 0).data()));
					$("#modalitens").modal("hide");
					set_atividade();
				}
			});
			
			//EVENTO ON CLICK TABELA MATERIAIS ANOMALIA
			$('#table_materiais_anomalia tbody').on( 'click', 'tr', function () {
				if ( $(this).hasClass('selected') ) {
					//	$(this).removeClass('selected');
					}
				else {
					var linha = table_materiais_anomalia.row( this ).index();								
					MATERIAL_SELECIONADO = table_materiais_anomalia.cell(linha, 0).data();
				}
			});
		});
		
		// Captura dados para edição
		function dados_linha(linha){
			ANOMALIA_SELECIONADA = table_dados.cell(linha, 0).data(); 	
								
			limpa_campos();


			$.getJSON("/classes/anomalias/anomalias_ajax.php?w=" + ANOMALIA_SELECIONADA, function(result){	
				//converte a data recebida pro formato brasileiro 
				var data = result.data[0].DT_INSPECAO;
				var res = data.split("-");
				var novadata = res[2] + "/" + res[1] + "/" + res[0];
				
				document.getElementById("DT_INSPECAO").value = novadata;					
				document.getElementById('NM_RESP_EXECUCAO').value = result.data[0].NM_RESP_EXECUCAO;
				document.getElementById("NR_GRAU_URGENCIA").value = result.data[0].NR_GRAU_URGENCIA;				
				document.getElementById("ID_SOLUCAO").value = result.data[0].ID_SOLUCAO;
				document.getElementById("ID_SUPERVISAO").value = result.data[0].ID_SUPERVISAO;
				document.getElementById("DS_TRECHO").value = result.data[0].DS_TRECHO;
				document.getElementById("TP_ANOMALIA").value = result.data[0].TP_ANOMALIA;
				document.getElementById("DS_STATUS_TP").value = result.data[0].DS_STATUS_TP;
				document.getElementById("NR_KM").value = result.data[0].NR_KM;
				document.getElementById("ID_POSTE_INICIAL").value = result.data[0].ID_POSTE_INICIAL;
				document.getElementById("ID_POSTE_FINAL").value = result.data[0].ID_POSTE_FINAL;
				document.getElementById("DS_ACESSO_SKY").value = result.data[0].DS_ACESSO_SKY;
				document.getElementById("DS_ATIVIDADE").value = result.data[0].DS_ATIVIDADE;
				document.getElementById("HR_DURACAO").value = result.data[0].HR_DURACAO;
				document.getElementById("DS_COMPLEMENTAR_ATIVIDADE").value = result.data[0].DS_COMPLEMENTAR_ATIVIDADE;
				document.getElementById("NR_QTD_TECNICOS").value = result.data[0].NR_QTD_TECNICOS;
				document.getElementById("NR_QTD_ELETRICISTAS").value = result.data[0].NR_QTD_ELETRICISTAS;
				document.getElementById("DS_IMPACTANTE").value = result.data[0].DS_IMPACTANTE;
				document.getElementById("BL_MATERIAIS").value = result.data[0].BL_MATERIAIS;				
				document.getElementById("DS_DESLIGAR_LTR").value = result.data[0].DS_DESLIGAR_LTR;				
				document.getElementById("ID_PRO").value = result.data[0].ID_PRO;				
				document.getElementById("ID_ANEXO_PRO").value = result.data[0].ID_ANEXO_PRO;				
				document.getElementById("ID_ITEM_PRO").value = result.data[0].ID_ITEM_PRO;				
				document.getElementById("NR_OM").value = result.data[0].NR_OM;	
				document.getElementById("ID_ITEM_ANOMALIA").value = result.data[0].ID_ITEM_ANOMALIA;	
				document.getElementById("ID_LOCAL").value = result.data[0].ID_LOCAL;	
				document.getElementById("ID_GRUPO").value = result.data[0].ID_GRUPO;	
				document.getElementById("ID_SISTEMA").value = result.data[0].ID_SISTEMA;	
				document.getElementById("DS_LOCAL_INSTALACAO").value = result.data[0].DS_LOCAL_INSTALACAO;	

				//os campos abaixo não preenchem com o metodo usado acima.
				$('#ID_ITEM_ANOMALIA').append($('<option>').text(result.data[0].DS_ITEM_ANOMALIA).attr('value', result.data[0].ID_ITEM_ANOMALIA));
				$('#ID_LOCAL').append($('<option>').text(result.data[0].DS_LOCAL).attr('value', result.data[0].ID_LOCAL));
				$('#DS_LOCAL_INSTALACAO').append($('<option>').text(result.data[0].DS_LOCAL_INSTALACAO).attr('value', result.data[0].DS_LOCAL_INSTALACAO));
				$('#DS_COMPL_LOCAL_INSTALACAO').append($('<option>').text(result.data[0].DS_COMPL_LOCAL_INSTALACAO).attr('value', result.data[0].DS_COMPL_LOCAL_INSTALACAO));
				$('#ID_SISTEMA').append($('<option>').text(result.data[0].DS_SISTEMA).attr('value', result.data[0].ID_SISTEMA));
				$('#ID_GRUPO').append($('<option>').text(result.data[0].DS_GRUPO).attr('value', result.data[0].ID_GRUPO));
				$('#ID_ANOMALIA_PADRONIZADA').append($('<option>').text(result.data[0].DS_ANOMALIA_PADRONIZADA).attr('value', result.data[0].ID_ANOMALIA_PADRONIZADA));

				//carrega materiais da anomalia
				var str = file_materiais_anomalia + "?w=" + ANOMALIA_SELECIONADA;	
				table_materiais_anomalia.ajax.url(str).load();		

				document.getElementById('tab_materiais').style.visibility = 'visible';
				document.getElementById('btn_excluir').style.display = 'flex';
			});	
				
		}
		
		

		window.onload = function() {
			//AJUSTE DO TAMANHO DAS COLUNAS
			//$('thead > tr> th:nth-child(1)').css({ 'min-width': '50px', 'max-width': '50px' });			
		}

		function incluirmaterial(){				
			var str = "";			
			str = "&ID_ANOMALIA=" + ANOMALIA_SELECIONADA;
			str += "&ID_MATERIAL=" + MATERIAL_SELECIONADO;	
			str += "&NR_QTD=" + document.getElementById('QTD_MATERIAL').value;			
			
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
						table_materiais_anomalia.ajax.url(file_materiais_anomalia + "?w=" + ANOMALIA_SELECIONADA).load();	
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
			str = "/sgm/anomalias/controles/controles_materiais_ajax.php?acao=incluir" + str;			
			xmlhttp.open("GET",str,true);
			xmlhttp.send();	
			$("#modalmaterial").modal("hide");
		}

		function removematerial(str){								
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
						table_materiais_anomalia.ajax.url(file_materiais_anomalia + "?w=" + ANOMALIA_SELECIONADA).load();						
					}
									
					if (str.indexOf('erro') > -1){
						msgalert("Erro ao tentar excluir material.\n"+str);							
					}
					
					if (str.indexOf('acesso') > -1){
						msgalert("Apenas administradores e autor do registro podem remover materiais.");							
					}
				}
			};
			str = "/sgm/anomalias/controles/controles_materiais_ajax.php?acao=excluir&campoid=ID_ANOMALIA&codigo=" + str;			
			xmlhttp.open("GET",str,true);
			xmlhttp.send();		
		}

		//função de editar
		var ultimoID = "";
		function salvar(){ //salva anomalia
		
			var str = valida_campos();
			if (str.length < 5) return;
			
			//checa se é edição ou inserção
			if (novo == true){ //inclui anomalia
				str += "&ID_USUARIO_LANCOU=<?php echo $_SESSION['ID_USUARIO'];?>";
				str += "&ID_SUPERVISAO_USUARIO=<?php echo $_SESSION['ID_SUPERVISAO'];?>";
				str += "&acao=incluir";
			} 
			else str += "&acao=editar";
			
			str += "&campoid=ID_ANOMALIA&tabela=TBL_ANOMALIAS";
			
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
							document.getElementById('ID_ANOMALIA').value = " ";
							document.getElementById('HR_DURACAO').value = "";
							
							msgalert("DADOS SALVOS COM SUCESSO!");	
						}
					}
					
					if (str.indexOf('erro') > -1){
						msgalert("Erro ao tentar salvar o registro." );							
					}					
						
					if (str.indexOf('acesso') > -1){
						msgalert("Apenas administradores e autor do registro podem editar registros.");							
					}
					

					if (str.indexOf('login') > -1){
						alert("POR FAVOR EFETUE LOGIN.");
						location="/classes/login.php";
					}
				}
			};
			xmlhttp.open("GET",encodeURI("/sgm/anomalias/controles/controles_ajax.php?"+str),true);
			xmlhttp.send();	
			$("#modaldados").modal("hide");	
			limpa_campos;
			novo = false;
		}
		
		function valida_campos(){
			
			var DT_INSPECAO = document.getElementById("DT_INSPECAO").value;
			var NM_RESP_EXECUCAO = document.getElementById('NM_RESP_EXECUCAO').value;
			var NR_GRAU_URGENCIA = document.getElementById("NR_GRAU_URGENCIA").value;				
			var ID_ITEM_ANOMALIA = document.getElementById("ID_ITEM_ANOMALIA").value;	
			var ID_SOLUCAO = document.getElementById("ID_SOLUCAO").value;	
			var ID_LOCAL = document.getElementById("ID_LOCAL").value;	
			var ID_SISTEMA = document.getElementById("ID_SISTEMA").value;
			var ID_SUPERVISAO = document.getElementById("ID_SUPERVISAO").value;	
			var ID_GRUPO = document.getElementById("ID_GRUPO").value;
			var ID_ANOMALIA_PADRONIZADA = document.getElementById("ID_ANOMALIA_PADRONIZADA").value;
			var TP_ANOMALIA = document.getElementById("TP_ANOMALIA").value;
			var NR_KM = document.getElementById("NR_KM").value;
			var DS_TRECHO = document.getElementById("DS_TRECHO").value;
			var ID_POSTE_INICIAL =  document.getElementById("ID_POSTE_INICIAL").value;
			var ID_POSTE_FINAL =  document.getElementById("ID_POSTE_FINAL").value;
			var DS_DESLIGAR_LTR = document.getElementById("DS_DESLIGAR_LTR").value;
			var DS_ACESSO_SKY = document.getElementById("DS_ACESSO_SKY").value;
			var DS_ATIVIDADE = document.getElementById("DS_ATIVIDADE").value;
			var HR_DURACAO = document.getElementById("HR_DURACAO").value;
			var DS_COMPLEMENTAR_ATIVIDADE = document.getElementById("DS_COMPLEMENTAR_ATIVIDADE").value;
			var DS_LOCAL_INSTALACAO = document.getElementById("DS_LOCAL_INSTALACAO").value;
			var DS_COMPL_LOCAL_INSTALACAO = document.getElementById("DS_COMPL_LOCAL_INSTALACAO").value;
			var NR_QTD_TECNICOS = document.getElementById("NR_QTD_TECNICOS").value;
			var NR_QTD_ELETRICISTAS= document.getElementById("NR_QTD_ELETRICISTAS").value;
			var DS_IMPACTANTE = document.getElementById("DS_IMPACTANTE").value;
			var BL_MATERIAIS = document.getElementById("BL_MATERIAIS").value;
			var ID_PRO = document.getElementById("ID_PRO").value;
			var ID_ITEM_PRO = document.getElementById("ID_ITEM_PRO").value;
			var ID_ANEXO_PRO = document.getElementById("ID_ANEXO_PRO").value;
			var NR_OM = document.getElementById("NR_OM").value;
			var DS_STATUS_TP = document.getElementById("DS_STATUS_TP").value;

			//valida data
			if (DT_INSPECAO.length < 10){				
				alert("Preencha o campo 'DATA DO SERVIÇO' corretamente.");
				document.getElementById("DT_INSPECAO").focus();
				return "0";
			}
			
			//verifica sistema			
			if (ID_SUPERVISAO == " ") {
				alert('Selecione uma sede.');				
				document.getElementById("ID_SUPERVISAO").focus();
				return "0";
			}

			//verifica sistema			
			if (ID_SISTEMA == " ") {
				alert('Selecione um SISTEMA.');		
				document.getElementById("ID_SISTEMA").focus();
				return "0";
			}

			//valida GRUPO
			if (ID_GRUPO == " " ) {
				alert('Selecione o GRUPO.');	
				document.getElementById("ID_GRUPO").focus();
				return "0";
			}

			//verifica local
			if (ID_LOCAL == " ") {
				alert('Selecione um LOCAL.');				
				document.getElementById("ID_LOCAL").focus();
				return "0";
			}

			//valida LOCAL DE INSTALAÇÃO
			if (DS_LOCAL_INSTALACAO == " ") {
				alert('Selecione o LOCAL DE INSTALAÇÃO.');		
				document.getElementById("DS_LOCAL_INSTALACAO").focus();
				return "0";
			}

			// valida ITEM
			if (ID_ITEM_ANOMALIA.length < 1){
				alert('Preencha o campo ITEM.');
				document.getElementById('ID_ITEM_ANOMALIA').focus();
				return "0";
			}

			// valida SOLUÇÃO
			if (ID_SOLUCAO == " "){
				alert('Preencha o campo solução.');
				document.getElementById('ID_SOLUCAO').focus();
				return "0";
			}
			
			// valida DS_COMPLEMENTAR_ATIVIDADE
			if (DS_COMPLEMENTAR_ATIVIDADE.length < 5){
				alert('Preencha o campo DESCRIÇÃO DA ATIVIDADE com mais detalhes.');
				document.getElementById('DS_COMPLEMENTAR_ATIVIDADE').focus();
				return "0";
			}
			
			// valida tipo de anomalia
			if (TP_ANOMALIA.length < 1){
				alert('Preencha o campo tipo.');
				document.getElementById('TP_ANOMALIA').focus();
				return "0";
			}

			// CAMPO OBRIGATÓRIO SE O TIPO DE ANOMALIA FOR 'CONFIABILIDADE'
			if(TP_ANOMALIA == "CONFIABILIDADE"){
				// valida status do tipo de anomalia
				if (DS_STATUS_TP.length < 1){
					alert('Preencha o campo Status to tipo.');
					document.getElementById('DS_STATUS_TP').focus();
					return "0";
				}

				// valida Urgência
				if (NR_GRAU_URGENCIA.length < 1){
					alert('Preencha o campo Urgência.');
					document.getElementById('NR_GRAU_URGENCIA').focus();
					return "0";
				}
			}

			// valida Urgência
			if (NM_RESP_EXECUCAO.length < 1){
				alert('Preencha o campo Resp. pela execução.');
				document.getElementById('NM_RESP_EXECUCAO').focus();
				return "0";
			}

			// valida Resp. pela execução
			if (NM_RESP_EXECUCAO == " "){
				alert('Preencha o campo Resp. pela execução.');
				document.getElementById('NM_RESP_EXECUCAO').focus();
				return "0";
			}

			// valida ANOMALIA PADRONIZADA
			if (ID_ANOMALIA_PADRONIZADA == " "){
				alert('Preencha o campo Anomalia padronizada.');
				document.getElementById('ID_ANOMALIA_PADRONIZADA').focus();
				return "0";
			}

			// CAMPOS OBRIGATÓRIOS SE O TIPO DE ANOMALIA FOR 'CONFIABILIDADE'
			if(TP_ANOMALIA == "CONFIABILIDADE"){
				// valida PRO
				if (ID_PRO == " " || ID_PRO == "" ){
					alert('Preencha o campo PRO .');
					document.getElementById('ID_PRO').focus();
					return "0";
				}

				// valida ITEM PRO
				if (ID_ITEM_PRO == " " || ID_ITEM_PRO == "" ){
					alert('Preencha o campo ITEM PRO .');
					document.getElementById('ID_ITEM_PRO').focus();
					return "0";
				}

				// valida ANEXO PRO
				if (ID_ANEXO_PRO == " " || ID_ANEXO_PRO == "" ){
					alert('Preencha o campo ANEXO.');
					document.getElementById('ID_ANEXO_PRO').focus();
					return "0";
				}
			}
			
			// valida PRO
			if (ID_PRO == " " || ID_PRO == "" ){
				ID_PRO = 63;
			}

			// valida ITEM PRO
			if (ID_ITEM_PRO == " " || ID_ITEM_PRO == "" ){
				ID_ITEM_PRO = 1;
			}

			// valida ANEXO PRO
			if (ID_ANEXO_PRO == " " || ID_ANEXO_PRO == "" ){
				ID_ANEXO_PRO = 1;
			}

			// CAMPOS OBRIGATÓRIOS SE O SISTEMA FOR 'ENERGIA'
			if(ID_SISTEMA == 4){
				// valida Trecho
				if (DS_TRECHO == " "){
					alert('Preencha o campo Trecho.');
					document.getElementById('DS_TRECHO').focus();
					return "0";
				}

				// valida KM
				if (NR_KM.length <1){
					alert('Preencha o campo KM.');
					document.getElementById('NR_KM').focus();
					return "0";
				}

				// valida Desligar LTR?
				if (DS_DESLIGAR_LTR == " "){
					alert('Preencha o campo Desligar LTR.');
					document.getElementById('DS_DESLIGAR_LTR').focus();
					return "0";
				}

				// valida Poste inicial
				if (ID_POSTE_INICIAL == " "){
					alert('Preencha o campo Poste inicial');
					document.getElementById('ID_POSTE_INICIAL').focus();
					return "0";
				}

				// valida Poste final
				if (ID_POSTE_FINAL == " "){
					alert('Preencha o campo Poste final');
					document.getElementById('ID_POSTE_FINAL').focus();
					return "0";
				}

				// valida Poste final
				if (DS_ACESSO_SKY == " "){
					alert('Preencha o campo "Acesso Sky?"');
					document.getElementById('DS_ACESSO_SKY').focus();
					return "0";
				}

			}

			// valida tecnicos
			if (NR_QTD_TECNICOS == " "){
				alert('Preencha o campo Tec.');
				document.getElementById('NR_QTD_TECNICOS').focus();
				return "0";
			}

			// valida eletricistas
			if (NR_QTD_ELETRICISTAS == " "){
				alert('Preencha o campo Elc.');
				document.getElementById('NR_QTD_ELETRICISTAS').focus();
				return "0";
			}

			//valida  DURAÇÃO
			if (HR_DURACAO.length < 5){
				alert("Preencha o campo 'EM HORAS/MINUTOS' corretamente.");
				document.getElementById("HR_DURACAO").focus();
				return "0";
			}
			
			// valida impactante
			if (DS_IMPACTANTE == " "){
				alert('Preencha o campo "Impactante LDL?".');
				document.getElementById('DS_IMPACTANTE').focus();
				return "0";
			}
			// valida Material
			if (BL_MATERIAIS == " "){
				alert('Preencha o campo Materiais.');
				document.getElementById('BL_MATERIAIS').focus();
				return "0";
			}
			
			var str = "";
			if (novo == false) str =  "ID_ANOMALIA=" + ANOMALIA_SELECIONADA;				
			str += "&DT_INSPECAO=" + formatadata(DT_INSPECAO);				
			str += "&HR_DURACAO=" + settextOUT(HR_DURACAO);
			str += "&ID_GRUPO=" + ID_GRUPO;
			str += "&ID_SUPERVISAO=" + ID_SUPERVISAO;
			str += "&TP_ANOMALIA=" + TP_ANOMALIA;
			str += "&DS_STATUS_TP=" + DS_STATUS_TP;
			str += "&ID_ITEM_ANOMALIA=" + ID_ITEM_ANOMALIA;
			str += "&ID_SOLUCAO=" + ID_SOLUCAO;
			str += "&NR_GRAU_URGENCIA=" + NR_GRAU_URGENCIA;
			str += "&NM_RESP_EXECUCAO=" + NM_RESP_EXECUCAO;
			str += "&ID_SISTEMA=" + ID_SISTEMA;
			str += "&ID_ANOMALIA_PADRONIZADA=" + ID_ANOMALIA_PADRONIZADA;
			str += "&ID_POSTE_INICIAL=" + ID_POSTE_INICIAL;
			str += "&ID_POSTE_FINAL=" + ID_POSTE_FINAL;
			str += "&NR_KM=" + NR_KM;
			str += "&DS_DESLIGAR_LTR=" + DS_DESLIGAR_LTR;
			str += "&DS_ACESSO_SKY=" + DS_ACESSO_SKY;
			str += "&DS_ATIVIDADE=" + DS_ATIVIDADE;
			str += "&DS_COMPLEMENTAR_ATIVIDADE=" + DS_COMPLEMENTAR_ATIVIDADE;
			str += "&ID_LOCAL=" + ID_LOCAL;
			str += "&DS_LOCAL_INSTALACAO=" + DS_LOCAL_INSTALACAO;
			str += "&DS_COMPL_LOCAL_INSTALACAO=" + DS_COMPL_LOCAL_INSTALACAO;
			str += "&DS_TRECHO=" + DS_TRECHO;
			str += "&NR_QTD_TECNICOS=" + NR_QTD_TECNICOS;
			str += "&NR_QTD_ELETRICISTAS=" + NR_QTD_ELETRICISTAS;
			str += "&DS_IMPACTANTE=" + DS_IMPACTANTE;
			str += "&BL_MATERIAIS=" + BL_MATERIAIS;
			str += "&ID_PRO=" + ID_PRO;
			str += "&ID_ITEM_PRO=" + ID_ITEM_PRO;
			str += "&ID_ANEXO_PRO=" + ID_ANEXO_PRO;
			str += "&NR_OM=" + NR_OM;

			return str;
		}
		//Exclui o registro
		function excluir(){
			$("#modaldados").modal("hide");
			var confirma = confirm('DESEJA REALMENTE EXCLUIR A ANOMALIA "'+ANOMALIA_SELECIONADA+ '"?');
			
			if (confirma){					
				location="index.php?acao=excluir&codedit="+ANOMALIA_SELECIONADA; 
			}
		}
		
		function limpa_campos(){
			document.getElementById("DT_INSPECAO").value = hoje();
			document.getElementById('NM_RESP_EXECUCAO').value = " ";
			document.getElementById("NR_GRAU_URGENCIA").value = " ";			
			$("#ID_ITEM_ANOMALIA").empty();
			document.getElementById("ID_SOLUCAO").value = " ";
			document.getElementById("ID_SUPERVISAO").value = " ";
			$("#ID_LOCAL").empty();
			$("#ID_SISTEMA").empty();
			$("#ID_GRUPO").empty();
			$("#ID_ANOMALIA_PADRONIZADA").empty();
			document.getElementById("ID_POSTE_INICIAL").value = " ";
			document.getElementById("ID_POSTE_FINAL").value = " ";
			document.getElementById("NR_KM").value = "";
			document.getElementById("DS_DESLIGAR_LTR").value = " ";
			document.getElementById("DS_ACESSO_SKY").value = " ";
			document.getElementById("DS_ATIVIDADE").value = " ";
			document.getElementById("DS_COMPLEMENTAR_ATIVIDADE").value = " ";
			document.getElementById("TP_ANOMALIA").value = " ";
			document.getElementById("DS_STATUS_TP").value = " ";
			document.getElementById("HR_DURACAO").value = "";
			$("#DS_LOCAL_INSTALACAO").empty();
			document.getElementById("DS_TRECHO").value = " ";
			document.getElementById("DS_COMPL_LOCAL_INSTALACAO").value = " ";
			document.getElementById("NR_QTD_TECNICOS").value = " ";
			document.getElementById("NR_QTD_ELETRICISTAS").value = " ";
			document.getElementById("DS_IMPACTANTE").value = " ";
			document.getElementById("BL_MATERIAIS").value = " ";
			document.getElementById("ID_PRO").value = " ";
			document.getElementById("ID_ANEXO_PRO").value = " ";
			document.getElementById("ID_ITEM_PRO").value = " ";
			document.getElementById("NR_OM").value = " ";
		}	
		$(function() {
			$("#DT_INSPECAO").datepicker({format: "dd/mm/yyyy"}).datepicker("setDate",'now');
			$('#DT_INSPECAO').datepicker().on('changeDate', function (ev) {
				$('.datepicker').hide();
			});
		});
		
	</script>
</body>
</html>