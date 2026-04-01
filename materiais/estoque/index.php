<?php
header('Content-Type:text/html;charset=utf-8');					//Configuração de idioma

session_start();
include($_SERVER['DOCUMENT_ROOT']."/sgm/materiais/cadastros/sidebar/sidebar.php");				//inclui menu do caller
include($_SERVER['DOCUMENT_ROOT']."/sgm/materiais/estoque/dados.php");	
$_SESSION['caller'] = "/sgm/materiais/requisicoes/index.php";


checalogin();
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">	
	<link href="/classes/style.css" rel="stylesheet" type="text/css">        
</head>
<style>
	.btnvale{
		z-index = 10;
		width:100px;
	}
	.thumb-image1{
		width: 100%;
	}
	.destino{
		margin-left:10px;
		margin-right:10px;		
		height:55px;
		border: 1px solid #cccccc;
		border-radius:5px;
	}
	
	table.table-bordered > tbody > tr > td{
		border:none !important;
	}
	
	.hide{
		visibility:hidden;		
	}
	.checkbox input, input[type="checkbox"]{
		height: 15px !important;
		width: 15px !important;
		display: inline;
	}
	label {
		margin: 0;
		width: auto !important;
	}
</style>

<script language="javascript">
	var codigoselecionado = 0;
	var table;
	var linha;
	var material;
	var ajaxfile = '/classes/materiais/estoque_ajax.php';
	var material_selecionado = "";
	var idPosicaoInicial;
	
	$(document).ready(function() {
		console.log("teste");
		setPosicao();

		//AJUSTE DO TAMANHO DAS COLUNAS
		$('thead > tr> th:nth-child(1)').css({ 'min-width': '50px', 'max-width': '50px' });
	});

	function loadDataTable(idPosicao){	
		//carrega DataTable com as opções que escolhi
		table = $('#TableDados').DataTable( {												
			dom: 'WBrtlip', 
			"ajax": ajaxfile+"?w="+idPosicao,
			displayLength: 10,
			paginate: true,
			colReorder: false,
			processing:true,
			filter: true,
			"columnDefs": [ {"targets": 0,"orderable": false} ],
			"order":[[1, "desc"]],			
			columns: [
				{ "title":"Código", "data": "ID_MATERIAL"},
				{ "title":"Classificação", "data": "DS_CLASSIFICACAO"},
				{ "title":"Sistema", "data": "DS_SISTEMA"},
				{ "title":"Subsistema", "data": "DS_SUB_SISTEMA"},
				{ "title":"Equipamento", "data": "DS_EQUIPAMENTO"},
				{ "title":"Material", "data": "DS_MATERIAL"},
				{ "title":"Quantidade Mínima", "data": "QT_MINIMA"},
				{ "title":"Quantidade Máxima","data": "QT_MAXIMA" },
				{ "title":"Quantidade em Estoque","data": "ESTOQUE" },
				{ "title":"Posição","data": "DS_POSICAO" }
			],
			buttons: [
				{extend:'copyHtml5', text:'<span class="glyphicon glyphicon-paste"/>', titleAttr:'Copiar registros para Clipboard'},
				//{extend: 'collection',text: '<span class="glyphicon glyphicon-download-alt"/>',buttons: [ 'csv', 'excel', 'pdf' ], titleAttr:'Exportar registros para arquivo'},						
				{extend:'excel', text:'<span class="glyphicon glyphicon-download-alt"/>', title:'materiais_estoque', titleAttr:'Download dos registros em excel'},
				{extend:'print', text:'<span class="glyphicon glyphicon-print"/>', titleAttr:'Imprimir registros'},
				{extend:'colvis', text:'<span class="glyphicon glyphicon-list-alt"/>', titleAttr:'Escolher colunas a serem exibidas'}
			],			
			initComplete: function () {						
				
			},
			"language": {"processing": "<img src='/sgm/images/loader.gif'/ >" }
		});

		//evento on click da table
		$('#TableDados tbody').on( 'click', 'tr', function () {
			if ( $(this).hasClass('selected') ) {
				//	$(this).removeClass('selected');
			}
			else {
				table.$('tr.selected').removeClass('selected');
				$(this).addClass('selected');
				linha = table.row( this ).index();						
				material = table.cell(linha, 0).data();
				table_info_estoque.ajax.url(file_dados_estoque + "?w=" + material).load();
			}
		});
				
		//assosia a barra de pesquisa com a minha personalizada
		oTable = $('#TableDados').DataTable();   //pay attention to capital D, which is mandatory to retrieve "api" datatables' object, as @Lionel said
		$('#pesquisar').keyup(function(){
			oTable.search($(this).val()).draw() ;
		});
	}
	
	
	function setPosicao(){			
		$('#ID_POSICAO').html('');		
		$.getJSON("/classes/locacao/posicoes_ajax.php", function(result){
			$('#ID_POSICAO').append($('<option>').text('Todas as posições').attr('value', ''));
			for(i = 1; i< result.data.length; i++){ 
				console.log(result.data[i].DS_POSICAO);
				idPosicaoInicial = result.data[i].ID_POSICAO; 
				$('#ID_POSICAO').append($('<option>').text(result.data[i].DS_POSICAO).attr('value', result.data[i].ID_POSICAO));					
			}
			loadDataTable(idPosicaoInicial);
			document.getElementById("ID_POSICAO").value = idPosicaoInicial;			
		});
	}
	
	function setEstoque(w){	
		table.ajax.url (ajaxfile+"?w="+w).load();
		console.log(ajaxfile+"?w="+w);
	}
	
	function limpafiltros(){			
		//limpa textos dos selects
		var sl = "";
		for (x=1; x< 27; x++){
			sl = "#slfilter" + x;
			$(sl).val("");	
		}
		
		table.ajax.url(ajaxfile).load();	
		table.search('').columns('').search('').draw();
	}
	
	function linhaselecionada(codigo){		
		codigoselecionado = codigo;
	}	
</script>


<body >		
	<div class='conteudo' id="conteudo">			
		<!-- CABEÇALHO -->	
		<div align="center" style="padding-left:6px; padding-right:6px">
			<div align="center" class="panel panel-default" style="box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.5), 0 6px 10px 0 rgba(0, 0, 0, 0.15); margin-top:5px; text-align:center">
								
				<form name="formdados" method="post" >
					<div class="row panel-heading">
						<h3>Estoque de materiais</h3>
					</div>
					<br>
					<div class="row">	
						<div class="container">
							<select id="ID_POSICAO" name="ID_POSICAO" onchange="setEstoque(this.value)"></select>
						</div>
					</div>			
					<br>						
				</form>
				
				<div align="center" class="panel-heading" style="text-align:center; background-color:#e6e6e6; height:50px" >
					<table border="0" class="" style=" background-color:#e6e6e6; padding:0px; margin:0px; color:Gray; padding:0px; margin:0px">
						<tr>
							<td align="left" >					
								<div class="form-group has-feedback" align="left" style="margin:0px; padding:0px;" >					
									<input type="text" id="pesquisar" name="pesquisar" class="form-control has-feedback" placeholder="Pesquisar texto" style="width:250px;"  >					
									<i style="color:gray" class="glyphicon text-default glyphicon-search form-control-feedback"></i>					
								</div>															
							</td>	
							<td align="center" >					
								<div align="left" style="padding-left:15px"><strong style="font-size:16px; font-weight:bold;">Materiais cadastrados<strong>	</div>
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
								<table width="100%" id="TableDados" name="TableDados" align="center" border="0" class="display cell-border order-column hover compact" >
									<thead>						  								
									</thead>
									<tbody data-toggle="modal" data-target="#modaldados">
									</tbody>									
								</table>
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>	
	</div>					
</body>
</html>						