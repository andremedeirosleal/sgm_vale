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
				<div class="modal-header">
					<h5 class="modal-title" id="lineModalLabel">Dados</h5>
					<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">x</span><span class="sr-only">Close</span></button>					
				</div>
				<div  class="modal-body">
					<div align="center">
										  
						<ul class="nav nav-tabs">
							<li ><a class="selected" data-toggle="tab" href="#menu0" id="tab1">Detalhes da pendência</a></li>		
						</ul>
						<div class="grande-tab dados" >
							<div class="tab-content">
								<div id="menu0" class="tab-pane fade" onkeyup=" alteracao()">									
									<div class="inner_table">
										<br>
										<table id="td_dados" align="center" width="100%" border="0">
											<tr>													
												<td>
													<label class="labelcampos" for="DT_PENDENCIA">Data de lançamento</label>
													<input type="date" class="form-control" id="DT_PENDENCIA" placeholder="__/__/____" maxlength=10 />									
												</td>
												<td colspan=2>
													<label class="labelcampos" for="ID_SUPERVISAO">Supervisão</label>														
													<select class="form-control" id="ID_SUPERVISAO" onchange="alteracao()"/>													
												</td>
												<td >
													<label class="labelcampos" for="ID_LOCAL">Local</label>														
													<select class="form-control" id="ID_LOCAL" onclick="$('#modallocais').modal('show'); alteracao();"/>													
												</td>
											</tr>			
											<tr>																			
												<td id="td_id_linha">									
													<label class="labelcampos" for="ID_LINHA">linha</label>	
													<select class="form-control" id="ID_LINHA" onchange="alteracao()"/>
												</td>
												<td colspan=3 id="td_id_ativo" >									
													<label class="labelcampos" for="ID_ATIVO" >Ativo</label>	
													<select class="form-control" id="ID_ATIVO" onclick="$('#modalativos').modal('show');" onchange="alteracao()"/>
												</td>	
											</tr>
											<tr>
												<td colspan=2 id="td_sistema">
													<label class="labelcampos" for="ID_SISTEMA">Sistema</label>
													<select class="form-control" id="ID_SISTEMA" onchange="set_sub_sistemas(this.value); alteracao()"/>									
												</td>								
												<td  id="td_sub_sistema">									
													<label class="labelcampos" for="ID_SUB_SISTEMA">Sub-sistema</label>	
													<select class="form-control" id="ID_SUB_SISTEMA" onchange="alteracao()"/>
												</td>	
												<td>
													<label class="labelcampos" for="DT_CONCLUSAO">Data conclusão</label>
													<input type="date" class="form-control" id="DT_CONCLUSAO" placeholder="__/__/____" maxlength=10 />									
												</td>												
											</tr>
											
											<tr>
												<td colspan="4">
													<label class="labelcampos" for="DS_PENDENCIA">Descrição da pendência</label>	
													<textarea class="form-control" rows="3" id="DS_PENDENCIA" ></textarea>									
												</td>																													
											</tr>	
											<tr>
												<td colspan=2>									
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
											</tr>	
										</table>	
									</div>
									
									<table border=0 align='center' id="tb_btns">
										<tr>
											<td><button align="middle" class="btn btn-default btnvale" onclick="salvar()">Salvar</button></td>
											<td><button align="middle" class="btn btn-default btnvale btn-danger" onclick="excluir()">Excluir</button></td>
											<td><button align="middle" class="btn btn-default btnvale" data-dismiss="modal">Fechar</button></td>										
										</tr>
									</table>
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
		
		//sinaliza se houve alteração no registro
		var houvemudança = false;		
		function alteracao(){
			houvemudança = true;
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
		
		//Carrega supervisões da GESEG
		set_supervisao();
		function set_supervisao(){			
			$('#ID_SUPERVISAO').html('');
			$.getJSON("/classes/locacao/supervisoes_ajax.php?w=1", function(result){
				for(i = 0; i< result.data.length; i++){   
					$('#ID_SUPERVISAO').append($('<option>').text(result.data[i].NM_SUPERVISAO).attr('value', result.data[i].ID_SUPERVISAO));					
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
					houvemudança = false;					
				}
			}
		}
		
		$(document).ready(function() {						
			//prepara a tab menu0 para ser exibida
			$('.nav-tabs a[href="#menu0"]').tab('show');						
			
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
					{ "title":"Descrição","data": "DS_ATIVO" }			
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
			
			
			//BUSCA ATIVOS
			$('#busca_ativo').keyup(function(){
				table_ativos.search($(this).val()).draw() ;
			})
			
			//BUSCA LOCAIS
			$('#busca_local').keyup(function(){
				table_locais.search($(this).val()).draw() ;
			})
			
			//EVENTO ON CLICK TABELA ATIVOS
			$('#table_ativos tbody').on( 'click', 'tr', function () {
				if ( $(this).hasClass('selected') ) {
					//$(this).removeClass('selected');
				}else {								
					var linha = table_ativos.row( this ).index();		
					$('#ID_ATIVO').html('');					
					$('#ID_ATIVO').append($('<option>').text(table_ativos.cell(linha, 1).data()).attr('value', table_ativos.cell(linha, 0).data()));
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
				}
			});
		});
		
		
		function dados_linha(linha){		
			SERVICO_SELECIONADO = table_dados.cell(linha, 0).data(); 	
			var aux = "";
			limpa_campos();
			
			$.getJSON("/classes/caderno/pendencias_ajax.php?w=" + SERVICO_SELECIONADO , function(result){		
				document.getElementById("DT_PENDENCIA").value = result.data[0].DT_PENDENCIA;								
				$('#ID_LOCAL').append($('<option>').text(result.data[0].DS_LOCAL).attr('value', result.data[0].ID_LOCAL)); 				
				$('#ID_ATIVO').append($('<option>').text(result.data[0].DS_ATIVO).attr('value', result.data[0].ID_ATIVO));				
				document.getElementById("DS_PENDENCIA").value = result.data[0].DS_PENDENCIA;
				document.getElementById("NM_USUARIO").innerHTML = primeiro_nome(result.data[0].NM_USUARIO);
				document.getElementById("CD_MATRICULA").innerHTML = result.data[0].CD_MATRICULA;
				document.getElementById("NM_SUPERVISAO").innerHTML = result.data[0].NM_SUPERVISAO;
				document.getElementById("DT_CONCLUSAO").value = result.data[0].DT_CONCLUSAO;
				
				set_sub_sistemas(result.data[0].ID_SISTEMA);				
				
				//aguarda o carregamento dos selects acima antes de setar o campo
				setTimeout(function(){	
					document.getElementById("ID_LINHA").value = result.data[0].ID_LINHA;
					document.getElementById("ID_SISTEMA").value = result.data[0].ID_SISTEMA;
					document.getElementById("ID_SUB_SISTEMA").value = result.data[0].ID_SUB_SISTEMA;
					document.getElementById("ID_SUPERVISAO").value = result.data[0].ID_SUPERVISAO;
					
				},500);	
			});				
		}
			
		//função de editar
		var ultimoID = "";
		function salvar(){		
			var str = valida_campos();
			if (str.length < 5) return;
			
			//checa se é edição ou inserção
			if (novo == true){
				str += "&ID_USUARIO_LANCOU=<?php echo $_SESSION['ID_USUARIO'];?>";							
				str += "&acao=incluir";
			} else str += "&acao=editar";
			
			str += "&campoid=ID_PENDENCIA&tabela=TBL_PENDENCIAS";
						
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
						table_dados.ajax.url(fileajax).load();
						houvemudança = false;	//reset da variavel
						
						//checa se é novo ou editar						
						if(novo == true) {
							ultimoID = str.substr(7, str.length - 7);	//se for insert captura o id;	
						}		
						msgalert("DADOS SALVOS COM SUCESSO!");					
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
				}
			};
			xmlhttp.open("GET",encodeURI("/sgm/caderno/controles/controles_ajax.php?"+str),true);
			xmlhttp.send();			
		}
		
		function valida_campos(){			
			var DT_PENDENCIA = document.getElementById('DT_PENDENCIA').value;		
			var DS_PENDENCIA = document.getElementById('DS_PENDENCIA').value;
			var ID_LOCAL = document.getElementById('ID_LOCAL').value;
			var ID_LINHA = document.getElementById('ID_LINHA').value;
			var ID_ATIVO = document.getElementById('ID_ATIVO').value;			
			var ID_SUB_SISTEMA = document.getElementById('ID_SUB_SISTEMA').value;
			var ID_SUPERVISAO = document.getElementById('ID_SUPERVISAO').value;
			var DT_CONCLUSAO = document.getElementById('DT_CONCLUSAO').value;
			
			if (DT_PENDENCIA.length < 10){				
				alert("Preencha o campo 'DATA DA PENDÊNCIA' corretamente.");
				document.getElementById("DT_PENDENCIA").focus();
				return "0";
			}			
			
			if (ID_SUPERVISAO.length < 1){
				alert("Selecione uma supervisão.");
				document.getElementById("ID_SUPERVISAO").focus();
				return "0";
			}	
			
			if (ID_LOCAL.length < 1){
				alert("Selecione um local.");
				document.getElementById("ID_LOCAL").focus();
				return "0";
			}
			
			if (ID_LINHA.length < 1){
				alert("Selecione uma linha.");
				document.getElementById("ID_LINHA").focus();
				return "0";
			}
			
			if (ID_ATIVO.length < 1){
				alert("Selecione um ativo.");
				document.getElementById("ID_LINHA").focus();
				return "0";
			}		
						
			if (ID_SISTEMA.length < 1) {
				alert('Selecione um SISTEMA.');				
				document.getElementById("ID_SISTEMA").focus();
				return "0";
			}
			if (ID_SUB_SISTEMA.length < 1) {
				alert('Selecione um SUB SISTEMA.');				
				document.getElementById("ID_SUB_SISTEMA").focus();
				return "0";
			}
			
			var str = "";
			if (novo == false) str =  "ID_PENDENCIA=" + SERVICO_SELECIONADO;
			str += "&DT_PENDENCIA=" + formatadata(DT_PENDENCIA);				
			str += "&DS_PENDENCIA=" + settextOUT(DS_PENDENCIA);
			str += "&ID_LOCAL=" + ID_LOCAL;
			str += "&ID_LINHA=" + ID_LINHA;
			str += "&ID_ATIVO=" + ID_ATIVO;
			str += "&ID_SUB_SISTEMA=" + ID_SUB_SISTEMA;	
			if (DT_CONCLUSAO.length > 0)str += "&DT_CONCLUSAO=" + formatadata(DT_CONCLUSAO);	
			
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
							table_dados.ajax.url(fileajax).load();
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
				xmlhttp.open("GET",encodeURI("/sgm/caderno/controles/controles_ajax.php?acao=excluir&campoid=ID_PENDENCIA&tabela=TBL_PENDENCIAS&codigo=" +SERVICO_SELECIONADO),true);
				xmlhttp.send();	
			}
		}	
			
		function limpa_campos(){			
			document.getElementById("DT_PENDENCIA").value = "";								
			$('#ID_LOCAL').html('');				
			$('#ID_ATIVO').html('');				
			document.getElementById("DS_PENDENCIA").value = "";
			document.getElementById("NM_USUARIO").innerHTML = "";
			document.getElementById("CD_MATRICULA").innerHTML = "";
			document.getElementById("NM_SUPERVISAO").innerHTML = "";
			document.getElementById("ID_LINHA").value = "";
			document.getElementById("ID_SISTEMA").value = "";
			document.getElementById("ID_SUB_SISTEMA").value = "";
			document.getElementById("ID_SUPERVISAO").value = "";
			document.getElementById("DT_CONCLUSAO").value = "";
		}
		
		function primeiro_nome(str){
			var pos = str.indexOf(" ");
			if (pos > -1){
				str = str.substr(0, pos);				
			}			
			return str;
		}
		
		$(function() {
			$("#DT_PENDENCIA").datepicker({format: "dd/mm/yyyy"});	
			$('#DT_PENDENCIA').datepicker().on('changeDate', function (ev) {
				$('.datepicker').hide();
			});
			
			$("#DT_CONCLUSAO").datepicker({format: "dd/mm/yyyy"});	
			$('#DT_CONCLUSAO').datepicker().on('changeDate', function (ev) {
				$('.datepicker').hide();
			});
		});
	</script>
</body>
</html>