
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
 
    <!--Modal DADOS-->
	<div class="modal alert" id="modaldados" name="modaldados" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="false" data-backdrop="true" >
		<div class="modal-dialog"  >
			<div class="modal-content" >
				<div class="modal-header">
					<h5 class="modal-title" id="lineModalLabel">Dados</h5>
					<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">x</span><span class="sr-only">Close</span></button>					
				</div>
				<div  class="modal-body">
					<div align="center">
										  
						<ul class="nav nav-tabs">
							<li ><a class="selected" data-toggle="tab" href="#menu0" id="tab1">Demanda</a></li>							
							<li><a data-toggle="tab" href="#menu2" id="tab3">Executantes</a></li>
							<li ><a data-toggle="tab"  href="#menu1" id="tab2">Execução</a></li>
						</ul>
						<div class="grande-tab dados" >
							<div class="tab-content">
								<div id="menu0" class="tab-pane fade">									
									<br>
									<table align="left" class=" table " border="0">
										<tr>
											<td colspan="3">
												<label class="labelcampos" for="DS_DEMANDA">Descrição da solicitação</label>	
												<P id="DS_DEMANDA" />									
											</td>																
										</tr>	
										
										<tr>
											<td width="150">
												<label class="labelcampos data" for="DT_SOLICITACAO">Data solicitação</label>	
												<P id="DT_SOLICITACAO"/>									
											</td>									
											<td  width="150">
												<label  class="labelcampos" for="NM_GERENCIA">Gerência</label>
												<P id="NM_GERENCIA"/>
											</td>
											<td  width="150">
												<label  class="labelcampos" for="NM_SUPERVISAO">Supervisão</label>		
												<P id="NM_SUPERVISAO"/>
											</td>
										</tr>
										
										<tr>
											<td colspan = "2">
												<label class="labelcampos" for="NM_SOLICITANTE">Solicitante</label>
												<P id="NM_SOLICITANTE"/>									
											</td>								
											<td >									
												<label class="labelcampos" for="CD_MATRICULA">Matrícula</label>	
												<P id="CD_MATRICULA"/>
											</td>
										</tr>
										
										<tr>
											<td colspan="3">
												<p><label class="labelcampos" for="">Email: </b><span style="font-weight:normal;marging-bottom:5px !important" id="DS_EMAIL"/></label></p>
											</td>								
										</tr>
																							
									</table>	
									<br>
									<button align="middle" class="btn btn-default btnvale" onclick="excluir()">Excluir</button>	
									<button align="middle" class="btn btn-default btnvale" data-dismiss="modal">Fechar</button>	
								</div>
								
								<div id="menu1" class="tab-pane fade" onkeyup=" alteracao()">
									<br>
									<table align="left" class=" table table-bordered " border="0" style="border:0px solid white !important">
										<tr>										
											<td>
												<label  class="labelcampos "  for="DT_CONCLUSAO">Previsão de início</label>
												<input type="text" class="form-control data" maxlength="10" name="DT_INI_PREVISAO" id="DT_INI_PREVISAO" placeholder="__/__/____"  onKeyPress="return DataBarras(this.id, event)" onChange="ValidaData(this.id)" >																			
											</td>
											<td>
												<label  class="labelcampos " for="DT_CONCLUSAO">Previsão de término</label>
												<input type="text" class="form-control data" maxlength="10" name="DT_FIM_PREVISAO" id="DT_FIM_PREVISAO" placeholder="__/__/____"  onKeyPress="return DataBarras(this.id, event)" onChange="ValidaData(this.id)" >																			
											</td>
											<td>
												<label  class="labelcampos " for="DS_OM">Ordem de manutenção</label>
												<input type="text" class="form-control" maxlength="50" name="DS_OM" id="DS_OM">																			
											</td>
										</tr>	
										<tr>
											<td colspan="3">
												<label class="labelcampos" for="DS_ACOMPANHAMENTO">Acompanhamento da demanda</label>&nbsp &nbsp máximo(<span id="contachar">5000</span>)	
												<textarea class="form-control" id="DS_ACOMPANHAMENTO" name="DS_ACOMPANHAMENTO" maxlength="5000" rows="5" onkeyup="contachar(this.value, '5000')" ></textarea>									
											</td>
										</tr>
									</table>
									
									
									<br>					
									<table align="left" class=" table table-bordered" border="0" style="border:0px solid white !important">
										<tr>
											<td>
												<label  class="labelcampos" for="ID_CRITICIDADE">Criticidade</label>
												<select class="form-control" id="ID_CRITICIDADE"/>
											</td>
											<td>
												<label  class="labelcampos" for="ID_STATUS">Status</label>
												<select class="form-control" id="ID_STATUS"/>
											</td>
											<td>
												<label  class="labelcampos " for="DT_CONCLUSAO">Data conclusão</label>
												<input type="text" class="form-control data" maxlength="10" name="DT_CONCLUSAO" id="DT_CONCLUSAO" placeholder="__/__/____"  onKeyPress="return DataBarras(this.id, event)" onChange="ValidaData(this.id)" >																			
											
											</td>
										</tr>
										<tr>
											<td colspan="3">
												<label  class="labelcampos" for="DS_CONCLUSAO">Descrição da conclusão</label>
												<textarea class="form-control" id="DS_CONCLUSAO" name="DS_CONCLUSAO" rows="3" ></textarea>									
											</td>																
										</tr>
									</table>
									<button align="middle" class="btn btn-default btnvale" onclick="editar()">Salvar</button>						
									<button align="middle" class="btn btn-default btnvale" data-dismiss="modal">Fechar</button>	
								</div>
								
								<div id="menu2" class="tab-pane fade">
									<div align="center" class="table-responsive">
										<br>
										<table align="center" class="hover compact" id="table_executantes_demanda" width="99%" cellspacing="0" >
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
									<button align="middle" class="btn btn-default btnvale"  data-toggle="modal" data-target="#modalexecutantes">Adicionar</button>									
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
		var table_executantes_demanda;
		var table_executantes;			
		var file_executantes_demanda = '/classes/demandas/demandas_executantes_ajax.php';
		var file_executantes = '/classes/demandas/executantes_ajax.php';
		var DEMANDA_SELECIONADA = "";	
		var EXECUTANTE_SELECIONADO = "";		
		
		//sinaliza se houve alteração no registro
		var houvemudança = false;		
		function alteracao(){
			houvemudança = true;
		}
		function checa_changes(){
			if (houvemudança){
				var confirma = confirm("Deseja salvar as alterações?");
				if (confirma){
					editar();					
				}else {
					houvemudança = false;					
				}
			}
		}
		
		$(document).ready(function() {					
			
			//configuração do datepicker
			$('.data').datepicker({
				format: "dd/mm/yyyy",
				language: "pt-BR",				
				todayHighlight: true
			});	
			$('.data').datepicker().on('changeDate', function (ev) {
				$('.datepicker').hide();
			}); 
			
			//prepara a tab menu0 para ser exibida
			$('.nav-tabs a[href="#menu0"]').tab('show');
						
			//CARREGA Status
			setstatus();
			
			//CARREGA CRITICIDADE
			setcriticidade();
			
			//TABELA EXECUTANTES DEMANDA
			table_executantes_demanda = $('#table_executantes_demanda').DataTable( {												
				dom: 'rtip', 
				"ajax":file_executantes_demanda,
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
				"ajax":file_executantes,
				displayLength: 10,
				paginate: true,
				colReorder: false,
				processing:true,
				filter: true,
				"order":[[1, "desc"]],						
				columns: [
					{ "title":"Código","data": "ID_EXECUTANTE" },
					{ "title":"Matrícula","data": "CD_MATRICULA" },
					{ "title":"Nome do Executante","data": "NM_EXECUTANTE" }						
				],
				"language": {"processing": "<img src='/images/loader.gif'/ >" }
			});
			
			
			$('#busca_executante').keyup(function(){
				table_executantes.search($(this).val()).draw() ;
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
			
			//EVENTO ON CLICK TABELA EXECUTANTES DEMANDA
			$('#table_executantes_demanda tbody').on( 'click', 'tr', function () {
				if ( $(this).hasClass('selected') ) {
					//	$(this).removeClass('selected');
					}
				else {				
					var linha = table_executantes_demanda.row( this ).index();								
					EXECUTANTE_SELECIONADO = table_executantes_demanda.cell(linha, 1).data();					
				}
			});
		});
		
		
		function dados_linha(tabela, linha){											
			if (tabela == 'minhas'){DEMANDA_SELECIONADA = table_minhas.cell(linha, 0).data(); }				
			if (tabela == 'status'){DEMANDA_SELECIONADA = table_dados.cell(linha, 0).data(); }	
			if (tabela == 'todas'){DEMANDA_SELECIONADA = table_dados.cell(linha, 0).data(); }				
			
			$.getJSON("/classes/demandas/demandas_todas_ajax.php?w=" + DEMANDA_SELECIONADA , function(result){						
				document.getElementById("DT_CONCLUSAO").value = result.data[0].DT_CONCLUSAO;
				document.getElementById("DT_SOLICITACAO").innerHTML = result.data[0].DT_SOLICITACAO;
				document.getElementById("NM_GERENCIA").innerHTML = result.data[0].NM_GERENCIA;	
				document.getElementById("NM_SUPERVISAO").innerHTML = result.data[0].NM_SUPERVISAO;
				document.getElementById("NM_SOLICITANTE").innerHTML = result.data[0].NM_SOLICITANTE;
				document.getElementById("CD_MATRICULA").innerHTML = result.data[0].CD_MATRICULA;
				document.getElementById("DS_EMAIL").innerHTML = result.data[0].DS_EMAIL;					
				document.getElementById("DT_INI_PREVISAO").value = result.data[0].DT_INI_PREVISAO;
				document.getElementById("DT_FIM_PREVISAO").value = result.data[0].DT_FIM_PREVISAO;	
				document.getElementById("DS_OM").value = result.data[0].DS_OM;					
				document.getElementById("DS_ACOMPANHAMENTO").value = settextIN(result.data[0].DS_ACOMPANHAMENTO);					
				document.getElementById("ID_CRITICIDADE").value = result.data[0].ID_CRITICIDADE;
				document.getElementById("ID_STATUS").value = result.data[0].ID_STATUS;				
				document.getElementById("DS_CONCLUSAO").value = settextIN(result.data[0].DS_CONCLUSAO);
				document.getElementById("DS_DEMANDA").innerHTML = result.data[0].DS_DEMANDA;	

				//carrega executantes da demanda
				var str = file_executantes_demanda + "?w=" + DEMANDA_SELECIONADA;				
				table_executantes_demanda.ajax.url(str).load();	
			});	
			
		}
		
		window.onload = function() {
			//AJUSTE DO TAMANHO DAS COLUNAS
			$('thead > tr> th:nth-child(1)').css({ 'min-width': '50px', 'max-width': '50px' });	
		}
			
		function incluirexecutante(){				
			var str = "";			
			str = "&ID_DEMANDA=" + DEMANDA_SELECIONADA;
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
						table_executantes_demanda.ajax.url(file_executantes_demanda + "?w=" + DEMANDA_SELECIONADA).load();	
						select_tab(tabatual);
					}				
					
					if (str.indexOf('erro') > -1){
						msgalert("Erro ao tentar incluir executante.");							
					}
					
					if (str.indexOf('acesso') > -1){
						msgalert("Seu acesso não possui permissão para incluir executantes." + str);							
					}
				}
			};
			str = "/sgm/demandas/controles/controles_executantes_ajax.php?acao=incluir" + str			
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
						table_executantes_demanda.ajax.url(file_executantes_demanda + "?w=" + DEMANDA_SELECIONADA).load();
						select_tab(tabatual);
					}
					
									
					if (str.indexOf('erro') > -1){
						msgalert("Erro ao tentar excluir executante.\n"+str);							
					}
					
					if (str.indexOf('acesso') > -1){
						msgalert("Seu acesso não possui permissão para excluir executantes.");							
					}
				}
			};
			str = "/sgm/demandas/controles/controles_executantes_ajax.php?acao=excluir&codigo=" + str					
			xmlhttp.open("GET",str,true);
			xmlhttp.send();					
		}
		
		//preenche status;
		function setstatus(){
			$.getJSON("/classes/demandas/status_ajax.php" , function(result){						
				for(i = 0; i< result.data.length; i++){   
					$('#ID_STATUS').append($('<option>').text(result.data[i].DS_STATUS).attr('value', result.data[i].ID_STATUS));					
				}
			});
		}
		
		//preenche criticidade;
		function setcriticidade(){
			$.getJSON("/classes/demandas/criticidade_ajax.php" , function(result){						
				for(i = 0; i< result.data.length; i++){   
					$('#ID_CRITICIDADE').append($('<option>').text(result.data[i].DS_CRITICIDADE).attr('value', result.data[i].ID_CRITICIDADE));					
				}
			});
		}
		
		
		//função de editar
		function editar(){		
			
			//VALIDAÇÃO DAS DATAS
			var DTINI = document.getElementById('DT_INI_PREVISAO').value;
			var DTFIM = document.getElementById('DT_FIM_PREVISAO').value;
			var DTCONCL =  document.getElementById('DT_CONCLUSAO').value;
			var IDSTATUS =  document.getElementById('ID_STATUS').value;
			var DSCONCL = document.getElementById('DS_CONCLUSAO').value;
			var OM = document.getElementById('DS_OM').value;
			
			
			//se status for concluído preenche datas de previsão se estiverem vazias
			if (DTCONCL.lengt > 0){
				if (DTINI.length < 1 || DTFIM.length <1){
					alert(1);
					document.getElementById("DT_INI_PREVISAO").value = DTCONCL;
					document.getElementById("DT_FIM_PREVISAO").value = DTCONCL;
				}				
			}
			
			//checa se uma das duas datas está preenchida e cobra que as duas estejam.
			if (DTFIM.length >0 || DTINI.length >0)
				if (DTFIM.length < 1 || DTINI.length < 1){
					msgalert('Preencha corretamente as datas de "PREVISÃO".');
					document.getElementById('DT_INI_PREVISAO').focus();
					return false;
				}
								
			//compara se data FIM PREVISAO E MENOR 		
			var compara = comparadatas(DTFIM, DTINI);
			if (compara == 'menor'){
				msgalert('"DATA FIM PREVISÃO" não pode ser menor que "DATA INÍCIO PREVISÃO".');
				document.getElementById('DT_FIM_PREVISAO').focus();
				return false;
			}
			
			//REQUISITOS PARA CONCLUIR A DEMANDA - 	
			if (IDSTATUS == 2){
				//Checa se data de conclusao esta preenchida 	
				if (DTCONCL.length < 1){
					msgalert('Preencha o campo "DATA DE CONCLUSÃO" para concluir a demanda.');
					document.getElementById('DT_CONCLUSAO').focus();
					return false;
				}
				
				/*//checa se descrição da conclusão está preenchido.
				if (DSCONCL.length < 20){
					msgalert('Preencha com mais detalhes o campo "DESCRIÇÃO DA CONCLUSÃO".');
					document.getElementById('DS_CONCLUSAO').focus();
					return false;
				}*/
			}else{
				//verifica se data conclusao esta preenchida mas STATUS nao e CONCLUIDA
				if (DTCONCL.length > 0){
					var confirma = false;
					confirma = confirm('"DATA CONCLUSÃO" está preenchida mas status está diferente de "CONCLUÍDA".\n\nDeseja concluir essa demanda?');
					if (confirma){
						document.getElementById("ID_STATUS").value = 2;
						document.getElementById("DT_CONCLUSAO").focus();
					}else{	
						document.getElementById("DT_CONCLUSAO").value = "";
						return false;
					}
				}
			}
			
			
			
			
			//verifica se status é diferente de "NÃO INICIADA"
			if (IDSTATUS != 5){
				//verifica se datas previsão estão preenchidas
				if (DTINI.length < 1 || DTFIM.length <1){
					msgalert("Preencha os campos 'DATAS DE PREVISÃO'.");
					document.getElementById('DT_INI_PREVISAO').focus();
					return false;
				}
			}
			
			//verifica se status é aguardando OM
			if (IDSTATUS == 6 && OM.length > 0 ){
				msgalert('Campo "ORDEM DE MANUTENÇÃO" tem que estar vazio para ser aceito o status "AGUARDANDO OM".');
				document.getElementById('DS_OM').focus();
				return false;
			}
			
			
			var str = "";
			str =  "ID_DEMANDA=" + DEMANDA_SELECIONADA;	
			str += "&DT_CONCLUSAO=" + formatadata(document.getElementById('DT_CONCLUSAO').value);				
			str += "&DT_INI_PREVISAO=" + formatadata(document.getElementById('DT_INI_PREVISAO').value);				
			str += "&DT_FIM_PREVISAO=" + formatadata(document.getElementById('DT_FIM_PREVISAO').value);							
			str += "&DS_ACOMPANHAMENTO=" + settextOUT(document.getElementById('DS_ACOMPANHAMENTO').value);
			str += "&ID_CRITICIDADE=" + settextOUT(document.getElementById('ID_CRITICIDADE').value);
			str += "&ID_STATUS=" + settextOUT(document.getElementById('ID_STATUS').value);
			str += "&DS_CONCLUSAO=" + settextOUT(document.getElementById('DS_CONCLUSAO').value);
			str += "&DS_OM=" + settextOUT(document.getElementById('DS_OM').value);
			
			str += "&acao=editar";				
			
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
						select_tab(tabatual);	
						$("#modaldados").modal("hide");
						//msgalert("DADOS SALVOS COM SUCESSO!");												
					}
					
					if (str.indexOf('erro') > -1){
						msgalert("Erro ao tentar salvar o registro." );							
					}
					
					if (str.indexOf('campo') > -1){
						//extrai o campo do texto de retorno
						var campo = str.indexOf("#");					
						campo = str.substr(campo +1, str.lenght);
						
						msgalert("Preencha corretamente os campos obrigatórios (" + campo + ").");
						document.getElementById(campo).focus();
						return true;
					}
					
					if (str.indexOf('acesso') > -1){
						msgalert("Seu acesso não possui permissão para editar registros.");							
					}
					
					if (str.indexOf('executante') > -1){
						msgalert("É preciso adicionar pelo menos um executante.");							
					}
					
				}
			};
			xmlhttp.open("GET",encodeURI("/sgm/demandas/controles/controles_ajax.php?"+str),true);
			xmlhttp.send();			
		}
		


		//Exclui o registro
		function excluir(){		
			$("#modaldados").modal("hide");
			var confirma = confirm('DESEJA REALMENTE EXCLUIR A DEMANDA?');
			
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
							select_tab(tabatual);	
							msgalert("DEMANDA EXCLUÍDA COM SUCESSO!");	
						}
						
						if (str.indexOf('erro') > -1){
							msgalert("Erro ao tentar excluir o registro." );							
						}
																
						if (str.indexOf('acesso') > -1){
							msgalert("Seu acesso não possui permissão para excluir registros.");							
						}
						
						
					}
				};
				xmlhttp.open("GET",encodeURI("/sgm/demandas/controles/controles_ajax.php?acao=excluir&codigo=" +DEMANDA_SELECIONADA),true);
				xmlhttp.send();	
			}
		}	
	</script>
</body>
</html>