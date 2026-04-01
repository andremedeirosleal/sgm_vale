<?php 
header('Content-Type:text/html;charset=utf-8');											//Configuração de idioma

session_start();

include($_SERVER['DOCUMENT_ROOT']."/sgm/materiais/sidebar/sidebar.php");				//inclui menu do caller
$_SESSION['caller'] = "/sgm/materiais/requisicoes/index.php";
checalogin();

//reset da sessão de solicitacao - usado quando o usuário clica no botão "Nova solicitação"
if (isset($_REQUEST['p']) && $_REQUEST['p'] == 1){
	$_SESSION['solicitacao'] = "";
}


?>

<html>
<head>
	<meta charset="utf-8">
	<script type="text/javascript" src="solicitar.js"></script>
	<script type="text/javascript" src="../../api/js/Extensions.js?v=<?php echo rand(); ?>"></script>
	<script type="text/javascript" src="../../api/js/Sistema.js?v=<?php echo rand(); ?>"></script>
		
	<style type="text/css">				
		.form-control {
			height: 27px;
			font-size:12px;
		}
		.field_name{
			color:gray;
		}
		.titulo{
			font-size:16px;
			font-weight:bold;
		}	
		.table{	margin:0px; }
		.table tr:first-child td{border-top: none;}
	
		input:focus, textarea:focus, select:focus{
			background:#FFFFEE;		
		}
		td{height:30px;}
		
		.campolargo{
			max-width: 200 !important;
			overflow: hidden !important;
			text-overflow: ellipsis !important;
			white-space: nowrap !important;
		}
		.dt-button{width:200px !important;}
		.btn-default{position:static !important;}
		textarea{margin-bottom:3px}
	</style>
	
<script language="javascript">
	//define o menu ativo		
	$("#mnmateriais").addClass("active");
		
	var table_elementospep;
	var table_plantas;
	var table_requisicoes_solicitacoes;
	var table_materiais;
	
	function nova_solicitacao(){
		var confirma = confirm("Deseja criar uma nova solicitação?\n\nRecomendável para organizar os itens solicitados.")
		if (confirma){
			window.location="solicitar.php?p=1";
			//reseta a table de 
			//table_requisicoes_solicitacoes.ajax.url("/classes/materiais/requisicoes_solicitacoes_ajax.php?w=").load();
			//total_unitario("");
		}
	}
	
	$(document).ready(function() {	
		ajaxRequestJSON(null, "posicoesObter", resp => {
			if(resp){
				$("#ID_MATERIAL_POSICAO").append(resp.map(el => (`<option value="${el.ID_POSICAO}">${el.DS_POSICAO}</option>`)));
			}
		});
		//carrega itens do solicitacao 
		table_requisicoes_solicitacoes = $('#table_requisicoes_solicitacoes').DataTable( {			
			"ajax":'/classes/materiais/requisicoes_solicitacoes_ajax.php',
			dom: 'Brti',
			paginate: true,
			filter: true,	
			colReorder: true,			
			columns: [				
				{ "title":"Descrição","data": "DS_REQUISICAO", "className":"campolargo" },
				{ "title":"Qtd","data": "NR_QUANTIDADE" },
				{ "title":"Valor unitário","data": "NR_VALOR_UNITARIO" }				
			],
			buttons: [
				{text: '<span class="fa fa-plus fa-lg"/> Nova solicitação', titleAttr:'Nova solicitação', action: function ( e, dt, node, config ) {nova_solicitacao();}},				
			],
		});
		
		//carrega Elementos PEP 
		table_elementospep = $('#table_elementospep').DataTable( {			
			"ajax":'/classes/projetos/elementos_pep_ajax.php',
			dom: 'rtlip',
			displayLength: 5,					
			paginate: true,
			filter: true,	
			colReorder: true,			
			columns: [
				{ "title":"Código", "data": "ID_ELEMENTO_PEP"},
				{ "title":"Descrição do projeto","data": "DS_PROJETO" },
				{ "title":"Código projeto","data": "CD_PROJETO" },
				{ "title":"Descrição","data": "DS_ELEMENTO" },
				{ "title":"Elemento PEP","data": "CD_ELEMENTO" }											
			]
		});
		
		//carrega Plantas
		table_plantas = $('#table_plantas').DataTable( {			
			"ajax":'/classes/locacao/plantas_ajax.php',
			dom: 'rtlip',
			displayLength: 5,					
			paginate: true,
			filter: true,	
			colReorder: true,			
			columns: [
				{ "title":"Código", "data": "ID_PLANTA"},
				{ "title":"Centro","data": "CD_CENTRO" },
				{ "title":"Denominação centro","data": "DS_DENOMINACAO_CENTRO" },
				{ "title":"Locais","data": "DS_LOCAIS" },
				{ "title":"Siglas","data": "DS_SIGLAS" }
				
			]
		});
		
		
		//carrega ZIP/VALE
		table_zip = $('#table_zip').DataTable( {			
			"ajax":'/classes/materiais/zip_ajax.php',
			dom: 'rtlip',
			displayLength: 5,					
			paginate: true,
			filter: true,	
			colReorder: true,			
			columns: [
				{ "title":"Código", "data": "ID_ZIP"},
				{ "title":"Código SAP/EPO-ZIP","data": "CD_SAP_EPOZIP" },
				{ "title":"Código Antigo","data": "CD_ANTIGO" },
				{ "title":"NCM","data": "CD_NCM" },
				{ "title":"Descrição","data": "DS_ZIP" }					
			]		
		});
		
		
		//carrega materiais
		table_materiais = $('#table_materiais').DataTable( {			
			"ajax":'/classes/materiais/materiais_ajax.php?a=1',
			dom: 'rti',
			paginate: true,
			filter: true,	
			colReorder: true,			
			columns: [
				{ "title":"Código", "data": "ID_MATERIAL"},
				{ "title":"Descrição","data": "DS_MATERIAL" },
				{ "title":"Código Vale","data": "CD_VALE_MATERIAL" },
				{ "title":"Preço","data": "NR_PRECO" },
				{ "title":"Fabricante","data": "DS_FABRICANTE" }					
			],
		});
		
		
		$('#busca_elemento').keyup(function(){
			table_elementospep.search($(this).val()).draw() ;
		})
		
		$('#busca_planta').keyup(function(){
			table_plantas.search($(this).val()).draw() ;
		})
		
		$('#busca_zip').keyup(function(){
			table_zip.search($(this).val()).draw() ;
		})
		
		$('#busca_materiais').keyup(function(){
			table_materiais.search($(this).val()).draw() ;
		})
		
		//evento onclick tabela zip
		$('#table_zip tbody').on( 'click', 'tr', function () {
			if ( $(this).hasClass('selected') ) {
				//	$(this).removeClass('selected');
				}
			else {
				table_zip.$('tr.selected').removeClass('selected');
				$(this).addClass('selected');
				var linha = table_zip.row( this ).index();								
				$('#CD_VALE_ZIP').html('');
				document.getElementById("CD_VALE_ZIP").value = table_zip.cell(linha, 1).data();								
				hidemodal("#modalzip");				
			}
		} );
		
		
		//evento onclick tabela elementos pep
		$('#table_elementospep tbody').on( 'click', 'tr', function () {
			if ( $(this).hasClass('selected') ) {
				//	$(this).removeClass('selected');
				}
			else {
				table_elementospep.$('tr.selected').removeClass('selected');
				$(this).addClass('selected');
				var linha = table_elementospep.row( this ).index();								
				$('#ID_ELEMENTO_PEP').html('');
				$('#ID_ELEMENTO_PEP').append($('<option>').text(table_elementospep.cell(linha, 4).data()).attr('value', table_elementospep.cell(linha, 0).data()));
				
				hidemodal("#modalelementospep");				
			}
		} );
		
		
		//evento onclick tabela plantas
		$('#table_plantas tbody').on( 'click', 'tr', function () {
			if ( $(this).hasClass('selected') ) {
				//	$(this).removeClass('selected');
				}
			else {
				table_plantas.$('tr.selected').removeClass('selected');
				$(this).addClass('selected');
				var linha = table_plantas.row( this ).index();								
				$('#ID_PLANTA').html('');
				$('#ID_PLANTA').append($('<option>').text(table_plantas.cell(linha, 1).data()).attr('value', table_plantas.cell(linha, 0).data()));
				
				hidemodal("#modalplantas");				
			}
		} );
		
		
		//evento onclick da tabela materiais		
		$('#table_materiais tbody').on( 'click', 'tr', function () {
			if ( $(this).hasClass('selected') ) {
				//	$(this).removeClass('selected');
				}
			else {
				table_materiais.$('tr.selected').removeClass('selected');
				$(this).addClass('selected');
				var linha = table_materiais.row( this ).index();								
				$('#ID_MATERIAL').html('');
				$('#ID_MATERIAL').append($('<option>').text(table_materiais.cell(linha, 1).data()).attr('value', table_materiais.cell(linha, 0).data()));
				$('#ID_MATERIAL').append($('<option>').text("Não encontrei").attr('value', "x"));
				
				document.getElementById("trdesc").style.visibility = "hidden";				
				hidemodal("#modalmateriais");				
			}
		} );
		
	});
	
	window.onload = function() {
		//checa se a sessão de solicitacao existe
		<?php 
			if (isset($_SESSION['solicitacao']) && strlen($_SESSION['solicitacao']) >0){
				$solicitacao = $_SESSION['solicitacao'];}
			else $solicitacao = "";
		?>//---------------------------------
		
		var ID_SOLICITACAO = "<?php echo $solicitacao ;?>";
		table_requisicoes_solicitacoes.ajax.url("/classes/materiais/requisicoes_solicitacoes_ajax.php?w=" + ID_SOLICITACAO).load();
		total_unitario(ID_SOLICITACAO);
		
		//carrega select de aplicacao de material
		setaplicacaomaterial();
	}
	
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
	<!--Modal MATERIAIS-->
	<div class="modal fade alert"  id="modalmateriais" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
		<div class="modal-dialog" Style="width:1000px">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="lineModalLabel">Pesquisar materiais</h5>
					<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">x</span><span class="sr-only">Close</span></button>
					
				</div>
				<div class="modal-body">				
					<div class="form-group" align="center">							
						<input type="text" class="form-control" Style="width:461px" id="busca_materiais" placeholder="Digite o nome que deseja pesquisar"   >
					</div>			
					
					<table width="950px" class="cell-border order-column hover compact" id="table_materiais">
						<thead>
						</thead>
						<tbody>
						</tbody>						
					</table>
				</div>
			</div>
		</div>
	</div>
	
	<!--Modal ZIP-->
	<div class="modal fade alert"  id="modalzip" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
		<div class="modal-dialog" Style="width:1000px">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="lineModalLabel">Pesquisar por código ZIP</h5>
					<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">x</span><span class="sr-only">Close</span></button>
					
				</div>
				<div class="modal-body">				
					<div class="form-group" align="center">							
						<input type="text" class="form-control" Style="width:461px" id="busca_zip" placeholder="Digite o nome que deseja pesquisar"   >
					</div>			
					
					<table width="950px" class="cell-border order-column hover compact" id="table_zip">
						<thead>
						</thead>
						<tbody>
						</tbody>						
					</table>
				</div>
			</div>
		</div>
	</div>

	<!--Modal ELEMENTOS PEP-->
	<div class="modal fade alert"  id="modalelementospep" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
		<div class="modal-dialog" Style="width:1000px">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="lineModalLabel">Pesquisar por elementos pep</h5>
					<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">x</span><span class="sr-only">Close</span></button>
					
				</div>
				<div class="modal-body">				
					<div class="form-group" align="center">							
						<input type="text" class="form-control" Style="width:461px" id="busca_elemento" placeholder="Digite o nome que deseja pesquisar"  autofocus >
					</div>			
					
					<table width="950px" class="cell-border order-column hover compact" id="table_elementospep">
						<thead>
						</thead>
						<tbody>
						</tbody>						
					</table>
				</div>
			</div>
		</div>
	</div>

	<!--Modal PLANTAS-->
	<div class="modal fade alert"  id="modalplantas" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
		<div class="modal-dialog" Style="width:1000px">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="lineModalLabel">Pesquisar por planta</h5>
					<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">x</span><span class="sr-only">Close</span></button>
					
				</div>
				<div class="modal-body">				
					<div class="form-group" align="center">							
						<input type="text" class="form-control" Style="width:461px" id="busca_planta" placeholder="Digite o nome que deseja pesquisar"  autofocus >
					</div>			
					
					<table width="950px" class="cell-border order-column hover compact" id="table_plantas">
						<thead>
						</thead>
						<tbody>
						</tbody>						
					</table>
				</div>
			</div>
		</div>
	</div>

	
	
	<table border="0" width="100%">
		<tr >
			<td width="55%" >
	
				<!--TABELADADOS-->
				<div align="center">
					<div align="center" class="panel panel-default" style="width:99%; box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.5), 0 6px 10px 0 rgba(0, 0, 0, 0.15); margin-top:0px; text-align:center">
						<div align="center" class="panel-heading" style="width:100%; text-align:center">
							<div class="panel-body">

								<form id="formdados">
									<p align="center"><i class="fa fa-plus fa-lg "></i> <span class="titulo">Solicitação de material </span></p>	
									<hr>
									
									<table width="100%" border="0" align="left">						
										<tr>
											<td width="160px" class="field_name" ><div align="right" class="field_name"><strong>Tipo de requisicao*&nbsp</strong></div></td>
											<td colspan="2">
												<select class="form-control"  name="ds_tipo_requisicao" id="ds_tipo_requisicao" onchange="setcentrocusto(this.value)">
													<option value=""/>
													<option value="Custeio">Custeio</option>
													<option value="Investimento">Investimento</option>
												</select>
											</td>																										
										</tr>	
										<tr id="trtipo">
											<td class="field_name" ><div align="right" class="field_name"><strong>Centro de custo*&nbsp</strong></div></td>
											<td colspan="2"><select class="form-control"  name="ID_TIPO_REQUISICAO" id="ID_TIPO_REQUISICAO" onchange="setrequisitante(this.value)"/></td>																										
										</tr>	
										<tr>
											<td class="field_name" ><div align="right" class="field_name"><strong>Ano Exercício* &nbsp</strong></div></td>
											<td colspan="2"><input class="form-control" type="number" min="<?php echo date('Y');?>" value="<?php echo date('Y');?>" name="ANO_EXERCICIO" id="ANO_EXERCICIO"/></td>	
										</tr>
										<tr>
											<td class="field_name" ><div align="right" class="field_name"><strong>Requisitante* &nbsp</strong></div></td>
											<td colspan="2">
												<select class="form-control"  name="ID_REQUISITANTE" id="ID_REQUISITANTE">
													<option value="<?php echo $_SESSION['ID_USUARIO'];?>"><?php echo $_SESSION['NM_USUARIO'];?></option>
												</select>
											</td>
										</tr>						
										<tr>
											<td class="field_name" ><div align="right" class="field_name"><strong>Solicitante* &nbsp</strong></div></td>
											<td colspan="2">
												<select readonly class="form-control"  name="ID_SOLICITANTE" id="ID_SOLICITANTE">
													<option value="<?php echo $_SESSION['ID_USUARIO'];?>"><?php echo $_SESSION['NM_USUARIO'];?></option>
												</select>
											</td>
										</tr>
										<tr id="traplicacao">
											<td class="field_name" ><div align="right" class="field_name"><strong>Aplicação do material*&nbsp</strong></div></td>
											<td colspan="2"><select class="form-control"  name="ID_APLICACAO_MATERIAL" id="ID_APLICACAO_MATERIAL" /></td>										
										</tr>
										<tr id="trpep">
											<td class="field_name" ><div align="right" class="field_name"><strong>Elemento PEP* &nbsp</strong></div></td>
											<td><select class="form-control"  name="ID_ELEMENTO_PEP" id="ID_ELEMENTO_PEP"/></td>

											<td width="35px">
												<div align="right"><button type="button" align="right" class="btn btn-default" style="margin:0px; margin-left:0px; align:right" Title="Pesquisar por elemento PEP" data-toggle="modal"  data-target="#modalelementospep" ><span class="glyphicon glyphicon-search"></span></button></div>
											</td>
										</tr>	

										<tr>
											<td class="field_name" ><div align="right" class="field_name"><strong>Planta* &nbsp</strong></div></td>
											<td><select class="form-control"  name="ID_PLANTA" id="ID_PLANTA"/></td>																			
											<td>
												<div align="right"><button type="button" align="right" class="btn btn-default" style="margin:0px; margin-left:0px; align:right" Title="Pesquisar por planta" data-toggle="modal"  data-target="#modalplantas" ><span class="glyphicon glyphicon-search"></span></button></div>
											</td>
										</tr>
										<tr>
											<td class="field_name" ><div align="right" class="field_name"><strong>Código Zip/Vale* &nbsp</strong></div></td>
											<td><input class="form-control" name="CD_VALE_ZIP" ID="CD_VALE_ZIP"/></td>	
											<td>
												<button type="button" align="left" class="btn btn-default" style="margin:0px; margin-left:0px; align:right" Title="Pesquisar por código ZIP" data-toggle="modal"  data-target="#modalzip" ><span class="glyphicon glyphicon-search"></span></button>																							
											</td>
										</tr>
										<tr id="trmat">
											<td class="field_name" ><div align="right" class="field_name"><strong>Material* &nbsp</strong></div></td>
											<td>
												<select class="form-control"  name="ID_MATERIAL" id="ID_MATERIAL" onchange="habilita_desc()">
													<option VALUE=""></option>
													<option VALUE="x">Não encontrei</option>
												</select>											
											</td>																			
											<td>
												<div align="right"><button type="button" align="right" class="btn btn-default" style="margin:0px; margin-left:0px; align:right" Title="Pesquisar por material" data-toggle="modal"  data-target="#modalmateriais" ><span class="glyphicon glyphicon-search"></span></button></div>
											</td>
										</tr>
										<tr>
											<td class="field_name" ><div align="right" class="field_name"><strong>Material Posição* &nbsp</strong></div></td>
											<td colspan="2">
												<select class="form-control"  name="ID_MATERIAL_POSICAO" id="ID_MATERIAL_POSICAO">
													<option VALUE=""></option>
												</select>											
											</td>	
										</tr>
										<tr>
											<td class="field_name" ><div align="right" class="field_name"><strong>Destinação: &nbsp</strong></div></td>
											<td colspan="2"><textarea maxlength="400" placeholder="Locais de instalação para o material" class="form-control" name="DS_DESTINACAO" rows="2" style="resize:none" id="DS_DESTINACAO"></textarea></td>
										</tr>
										<tr id="trdesc">
											<td class="field_name" ><div align="right" class="field_name"><strong>Descrição detalhada* &nbsp</strong></div></td>
											<td colspan="2"><textarea maxlength="400" placeholder="Descrição detalhada do material, dimensões, fabricante, part number, aplicação do equipamento, modelo do equipamento, etc" class="form-control" name="DS_REQUISICAO" rows="2" style="resize:none" id="DS_REQUISICAO"></textarea></td>
										</tr>

									</table>
									<br>
									<table width="99%" border="0" align="center">
										<tr>										
											<td class="field_name" width="120px">
												<div align="right" class="field_name"><strong>Quantidade* &nbsp</strong>
											</div></td>
											<td>
												<input class="form-control" type="text" maxlength="10" name="NR_QUANTIDADE" id="NR_QUANTIDADE" onKeyPress="return isNumberKey(event)" onkeyup="totalx()"/>
											</td>
											<td class="field_name" width="120px">
												<div align="right" class="field_name"><strong>Preço unitário* &nbsp</strong></div>
											</td>
											<td>
												<input class="form-control" type="text" maxlength="15" name="NR_VALOR_UNITARIO" id="NR_VALOR_UNITARIO" onKeyPress="return isNumberKey2(event)" onkeyup="totalx()"/>
											</td>
											<input type="hidden" name="acao" id="acao" value="incluir">
																		
											<td class="field_name" width="60px">
												<div align="right" class="field_name"><strong>Total &nbsp</strong></div>
											</td>
											<td>
												<input class="form-control" type="text" readonly maxlength="50" name="total" id="total" />
											</td>										
										</tr>
									</table>
									<br>
									<input type="hidden" id="codedit" value=""/>
									<input name="salvar" align="middle" class="btn btn-primary btnvale"  style="width:200px;height:30px;" type="button" id="salvar" value="Salvar" onClick="ValidaForm('incluir')" />
									<input name="cancelar" align="middle" class="btn btn-primary btnvale"  style="width:200px;height:30px;" id="cancelar" value="Cancelar" onClick="return redirecionar()"/>					
								</form>	
							</div>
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
								<tbody>
								</tbody>	
								<tfoot>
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
	<br>
	<br>
</div>
</body>
</html>