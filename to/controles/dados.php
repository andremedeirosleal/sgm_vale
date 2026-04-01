
<!DOCTYPE html>
<html lang="en">
<style>	
	textarea{
		font-weight:normal;
	}
	.btnvale{
		width:100px;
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
							<li><a data-toggle="tab" href="#menu0" id="tab1">Demanda</a></li>
							<li><a data-toggle="tab" href="#menu1" id="tab2">Execução</a></li>
							<li><a data-toggle="tab" href="#menu2" id="tab3">Executantes</a></li>
						</ul>

						<div class="tab-content">
							<div id="menu0" class="tab-pane fade">									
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
								<button align="middle" class="btn btn-default btnvale" data-dismiss="modal">Fechar</button>	
							</div>
							
							<div id="menu1" class="tab-pane fade">
							    
								<table align="left" class=" table " border="0">
									<tr>										
										<td>
											<label  class="labelcampos "  for="DT_CONCLUSAO">Previsão de início</label>
											<input type="text" class="form-control data" maxlength="10" name="DT_INI_PREVISAO" id="DT_INI_PREVISAO" placeholder="__/__/____"  onKeyPress="return DataBarras('dataini', event)" >																			
										</td>
										<td>
											<label  class="labelcampos " for="DT_CONCLUSAO">Previsão de término</label>
											<input type="text" class="form-control data" maxlength="10" name="DT_FIM_PREVISAO" id="DT_FIM_PREVISAO" placeholder="__/__/____"  onKeyPress="return DataBarras('dataini', event)" >																			
										</td>
									</tr>									
								</table>
								
								<label class="labelcampos" style="margin:0px; margin-top:15px;" for="DS_ACOMPANHAMENTO">Acompanhamento da demanda</label>	
								<textarea class="form-control" id="DS_ACOMPANHAMENTO" name="DS_ACOMPANHAMENTO" rows="5" ></textarea>
								
								<br>					
								<table align="left" class=" table " border="0">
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
											<label  class="labelcampos " for=" DT_CONCLUSAO">Data conclusão</label>
											<input type="text" class="form-control data" maxlength="10" name="DT_CONCLUSAO" id="DT_CONCLUSAO" placeholder="__/__/____"  onKeyPress="return DataBarras('dataini', event)" >																			
										</td>
									</tr>
									<tr>
										<td colspan="3">
											<label  class="labelcampos" for="DS_CONCLUSAO">Descrição da conclusão</label>
											<textarea class="form-control" id="DS_CONCLUSAO" name="DS_CONCLUSAO" rows="3" ></textarea>
								
										</td>																
									</tr>
								</table>
								<button align="middle" class="btn btn-default btnvale" data-dismiss="modal" onclick="editar()">Salvar</button>						
								<button align="middle" class="btn btn-default btnvale" data-dismiss="modal">Fechar</button>	
							</div>
							
							<div id="menu2" class="tab-pane fade">
								<div align="center" class="table-responsive">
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
								<br><br>
								<button align="middle" class="btn btn-default btnvale"  data-toggle="modal" data-target="#modalexecutantes">Adicionar</button>	
								<button align="middle" class="btn btn-default btnvale" data-dismiss="modal">Fechar</button>	
									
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
		var file_executantes_demanda = '/sgm/to/ajax/demandas_executantes_ajax.php';
		var file_executantes = '/sgm/to/ajax/executantes_ajax.php';
		var DEMANDA_SELECIONADA = "";	
		var EXECUTANTE_SELECIONADO = "";
		
		
		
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
					{ "title":" ","data": "ID", "render": function ( data, type, row, meta ) { return '<a href="#" title="Remover executante" onclick="removeexecutante('+data+')"><span style="color:red" class="fa fa-fw fa-times"/></a>';} },					
					{ "title":"Matrícula","data": "CD_MATRICULA" },
					{ "title":"Data solicitação","data": "NM_EXECUTANTE" },					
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
					{ "title":"Data solicitação","data": "NM_EXECUTANTE" }						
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
			
			$.getJSON("/sgm/to/ajax/demandas_todas_ajax.php?w=" + DEMANDA_SELECIONADA , function(result){						
				document.getElementById("DT_CONCLUSAO").value = result.data[0].DT_CONCLUSAO;
				document.getElementById("DT_SOLICITACAO").innerHTML = result.data[0].DT_SOLICITACAO;
				document.getElementById("NM_GERENCIA").innerHTML = result.data[0].NM_GERENCIA;	
				document.getElementById("NM_SUPERVISAO").innerHTML = result.data[0].NM_SUPERVISAO;
				document.getElementById("NM_SOLICITANTE").innerHTML = result.data[0].NM_SOLICITANTE;
				document.getElementById("CD_MATRICULA").innerHTML = result.data[0].CD_MATRICULA;
				document.getElementById("DS_EMAIL").innerHTML = result.data[0].DS_EMAIL;					
				document.getElementById("DT_INI_PREVISAO").value = result.data[0].DT_INI_PREVISAO;
				document.getElementById("DT_FIM_PREVISAO").value = result.data[0].DT_FIM_PREVISAO;				
				document.getElementById("DS_ACOMPANHAMENTO").value = settextIN(result.data[0].DS_ACOMPANHAMENTO);					
				document.getElementById("ID_CRITICIDADE").value = result.data[0].ID_CRITICIDADE;
				document.getElementById("ID_STATUS").value = result.data[0].ID_STATUS;				
				document.getElementById("DS_CONCLUSAO").value = settextIN(result.data[0].DS_CONCLUSAO);
				document.getElementById("DS_DEMANDA").innerHTML = settextIN(result.data[0].DS_DEMANDA);	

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
					}				
					
					if (str.indexOf('erro') > -1){
						msgalert("Erro ao tentar incluir executante.");							
					}
					
					if (str.indexOf('acesso') > -1){
						msgalert("Seu acesso não possui permissão para incluir executantes.");							
					}
				}
			};
			str = "/sgm/to/controles/controles_executantes_ajax.php?acao=incluir" + str			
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
						//checa se o usuario removeu o proprio nome						
						if (EXECUTANTE_SELECIONADO != "<?php echo $_SESSION['CD_MATRICULA']; ?>"){
							table_executantes_demanda.ajax.url(file_executantes_demanda + "?w=" + DEMANDA_SELECIONADA).load();		
						}else{
							window.location="<?php echo basename($_SERVER['PHP_SELF']);?>";
						}
					}
					
									
					if (str.indexOf('erro') > -1){
						msgalert("Erro ao tentar excluir executante.\n"+str);							
					}
					
					if (str.indexOf('acesso') > -1){
						msgalert("Seu acesso não possui permissão para excluir executantes.");							
					}
				}
			};
			str = "/sgm/to/controles/controles_executantes_ajax.php?acao=excluir&codigo=" + str					
			xmlhttp.open("GET",str,true);
			xmlhttp.send();					
		}
		
		//preenche status;
		function setstatus(){
			$.getJSON("/sgm/to/ajax/status_ajax.php" , function(result){						
				for(i = 0; i< result.data.length; i++){   
					$('#ID_STATUS').append($('<option>').text(result.data[i].DS_STATUS).attr('value', result.data[i].ID_STATUS));					
				}
			});
		}
		
		//preenche criticidade;
		function setcriticidade(){
			$.getJSON("/sgm/to/ajax/criticidade_ajax.php" , function(result){						
				for(i = 0; i< result.data.length; i++){   
					$('#ID_CRITICIDADE').append($('<option>').text(result.data[i].DS_CRITICIDADE).attr('value', result.data[i].ID_CRITICIDADE));					
				}
			});
		}
		
		
		//função de editar
		function editar(){		
			var str = "";
			str =  "ID_DEMANDA=" + DEMANDA_SELECIONADA;	
			str += "&DT_CONCLUSAO=" + formatadata(document.getElementById('DT_CONCLUSAO').value);				
			str += "&DT_INI_PREVISAO=" + formatadata(document.getElementById('DT_INI_PREVISAO').value);				
			str += "&DT_FIM_PREVISAO=" + formatadata(document.getElementById('DT_FIM_PREVISAO').value);							
			str += "&DS_ACOMPANHAMENTO=" + settextOUT(document.getElementById('DS_ACOMPANHAMENTO').value);
			str += "&ID_CRITICIDADE=" + settextOUT(document.getElementById('ID_CRITICIDADE').value);
			str += "&ID_STATUS=" + settextOUT(document.getElementById('ID_STATUS').value);
			str += "&DS_CONCLUSAO=" + settextOUT(document.getElementById('DS_CONCLUSAO').value);								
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
						msgalert("Seu acesso não possui permissão para editar registros." );							
					}
					
					//msgalert(str);
				}
			};
			xmlhttp.open("GET",encodeURI("/sgm/to/controles/controles_ajax.php?"+str),true);
			xmlhttp.send();			
		}
		
		
		//substitui <br> por caracter de retorno de carro (break line)
		function settextIN(dado){
			do {
				dado = dado.replace("<br>", "\r");	
			}while (dado.indexOf("<br>") > -1);
			
			if (dado.length < 1){
				return '';
			}else return dado;
		}

		//substitui caracteres de retorno de carro (break line) por <br> e elimina ' e "
		function settextOUT(dado){		
			//dado = dado.replace("\r\n", "<br>");
			dado = dado.replace(/\r/g, "<br>");
			dado = dado.replace(/\n/g, "<br>");
			dado = dado.replace(/\'/g, "");
			dado = dado.replace(/\"/g, "");
			dado = dado.replace(/\#/g, " ");
			dado = dado.replace(/\\/g, " ");
			dado = dado.replace(/\//g, " ");
			dado = dado.replace(/\&/g, " e ");
			return dado;	
		}


		function checavazio(dado){
			
			if (dado.length > 0) {
				return dado;
			}else{ 
				return "NULL";
			}
		}
		
		function formatadata(data){
			if (data.length >0){
				var dia = data.substr(0, 2);
				var mes = data.substr(3, 2);			
				var ano = data.substr(6, 4);
				strdate = ano + "-" +  mes + "-" + dia; 
				return strdate;
			}else return "NULL";
		}
		
		
		
	</script>
</body>
</html>