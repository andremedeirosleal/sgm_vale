<?php
header('Content-Type:text/html;charset=utf-8');					//Configuração de idioma

session_start();

include($_SERVER['DOCUMENT_ROOT']."/sgm/materiais/cadastros/sidebar/sidebar.php");				//inclui menu do caller
include($_SERVER['DOCUMENT_ROOT']."/sgm/materiais/estoque/dados.php");	
include($_SERVER['DOCUMENT_ROOT']."/classes/conexao.php"); 		
$_SESSION['caller'] = "/sgm/materiais/requisicoes/index.php";

checalogin();

//Rotina que deleta a movimentação (exclui do limbo e inclui novamente o material baixado da origem)
if (isset($_REQUEST['deletar']) && strlen($_REQUEST['deletar'])>0 ){
	$permitido = checapermissao(10); //permissao de editar estoque de material
	if ($permitido){
		mysqli_select_db($con, "MATERIAIS");
		
		//Consulta e captura dados da movimentação
		$sql = "SELECT * FROM TBL_MOVIMENTACOES WHERE ID_MOVIMENTACAO = " .$_REQUEST['deletar'];	
		$query = mysqli_query($con, $sql);
		$row = mysqli_fetch_assoc($query);
		
		//Devolve o material baixado para a origem
		$sql = "INSERT INTO TBL_MOV_MATERIAL (ID_MATERIAL_POSICAO, ID_ENDERECO, NR_QTD, ID_USUARIO, DT_INFO) 
		VALUES(".$row['ID_MATERIAL_POSICAO'].", ".$row['ID_ENDERECO_ORIGEM'].", ".($row['NR_QTD']).", ".$_SESSION['ID_USUARIO'].",curdate())";
		$query = mysqli_query($con, $sql);
		
		//Deleta o registro da tabela temporária de movimentação
		$sql = "DELETE FROM TBL_MOVIMENTACOES WHERE ID_MOVIMENTACAO = " .$_REQUEST['deletar'];				
		$query = mysqli_query($con, $sql);
		if ($query) echo "<script>msgalert('MOVIMENTAÇÃO EXCLUÍDA COM SUCESSO.');</script>";
		else echo "<script>msgalert('Erro ao excluir movimentação. Procure o desenvolvedor TO.');</script>";		
	}else echo "<script>msgalert('Seu acesso não possui permissão para esta operação.<br>Procure um administrador de Estoque.');</script>";
		
}

?>


<script type="text/javascript">
</script>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<script language="javascript">
	var codigoselecionado = 0;
	var table;
	var linha;
	var material;
	var ajaxfile = '/classes/materiais/movimentacao_ajax.php?w=0';
	var material_selecionado = "";
	$(document).ready(function() {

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
				console.log(table_info_estoque.ajax.url(file_dados_estoque + "?w=" + material).load());
			}
		} );
		
		
		
		//carrega DataTable com as opções que escolhi
		table = $('#TableDados').DataTable( {												
			dom: 'WBrtlip', 
			"ajax": ajaxfile,
			displayLength: 10,
			paginate: true,
			colReorder: false,
			processing:true,
			filter: true,			
			"order":[[6, "desc"]],			
			columns: [				
				{ "title":"Código <br>material", "data": "ID_MATERIAL"},
				{ "title":"Descrição do Material", "data": "DS_MATERIAL"},
				{ "title":"Posição de Destino", "data": "DS_POSICAO_DESTINO"},
				{ "title":"Quantidade", "data": "NR_QTD"},
				{ "title":"Posição de Origem", "data": "DS_POSICAO_ORIGEM"},
				{ "title":"Usuário", "data": "NM_USUARIO"},
				{ "title":"ID movi", "data": "ID_MOVIMENTACAO"},
				{ "title":" ","data": "ID_MOVIMENTACAO", "render": function (data, type, row, meta) {return '<a href="mov_material.php?codedit='+data+'" title="Material recebido"><span class="glyphicon glyphicon-ok"/></a>';} },
				{ "title":" ","data": "ID_MOVIMENTACAO", "render": function (data, type, row, meta) {return '<a href="#" onclick="deletar('+data+')" title="Deletar movimentação"><span class="glyphicon glyphicon-remove"/></a>';} }
				
			],
			buttons: [
				{extend:'copyHtml5', text:'<span class="glyphicon glyphicon-paste"/>', titleAttr:'Copiar registros para Clipboard'},
				//{extend: 'collection',text: '<span class="glyphicon glyphicon-download-alt"/>',buttons: [ 'csv', 'excel', 'pdf' ], titleAttr:'Exportar registros para arquivo'},						
				{extend:'excel', text:'<span class="glyphicon glyphicon-download-alt"/>', title:'em_movimentacao', titleAttr:'Download dos registros em excel'},
				{extend:'print', text:'<span class="glyphicon glyphicon-print"/>', titleAttr:'Imprimir registros'},
				{extend:'colvis', text:'<span class="glyphicon glyphicon-list-alt"/>', titleAttr:'Escolher colunas a serem exibidas'}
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
				
		//assosia a barra de pesquisa com a minha personalizada
		oTable = $('#TableDados').DataTable();   	//pay attention to capital D, which is mandatory to retrieve "api" datatables' object, as @Lionel said
		$('#pesquisar').keyup(function(){
			oTable.search($(this).val()).draw() ;
		})
			
	} );
	
	function deletar(data){
		var confirma = confirm("Deseja realmente desfazer esta movimentação (" + data + ")?");
		if (confirma) location = "em_movimentacao.php?deletar=" + data;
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
			
	window.onload = function() {
		//AJUSTE DO TAMANHO DAS COLUNAS
		$('thead > tr> th:nth-child(1)').css({ 'min-width': '50px', 'max-width': '50px' });
	}
	</script>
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
	.glyphicon-ok{
		color: green;
	}
</style>
<body >	
	
	
	<div class='conteudo' id="conteudo">		
		<div class="grande-tab">	
			<ul class="nav nav-tabs" style="margin-left:5px; margin-right:5px">
				<li id="tab_1" class="active"><a class="selected" href="/sgm/materiais/estoque/em_movimentacao.php">Em movimentação</a></li>
				<li id="tab_2" ><a href="/sgm/materiais/estoque/movimentado.php">Histórico de movimentação</a></li>
			</ul>
			<!-- CABEÇALHO -->		
				<!--Modal OPÇÕES-->
				<div class="modal alert" id="modalopcoes" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="false" data-backdrop="false">
					<div class="modal-dialog" style="">
						<div class="modal-content">
							<div class="modal-header">
								<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">x</span><span class="sr-only">Close</span></button>
								<h3 class="modal-title" id="lineModalLabel">Opções</h3>
							</div>
							<div class="modal-body">
								<button class="btn btn-default" data-dismiss="modal" onclick="editar()">Editar</button>						
								<button class="btn btn-default" data-dismiss="modal" onclick="excluir()">Excluir</button>	
							</div>
						</div>
					</div>
				</div>


			<!-- CABEÇALHO -->	
			<div align="center" style="padding-left:6px; padding-right:6px">
				<div align="center" class="panel panel-default" style="box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.5), 0 6px 10px 0 rgba(0, 0, 0, 0.15); margin-top:5px; text-align:center">
					
					<div align="center" class="panel-heading" style="text-align:center; background-color:#e6e6e6; height:50px" >
						<table border="0" class="" style=" background-color:#e6e6e6; padding:0px; margin:0px; color:Gray; padding:0px; margin:0px">
							<tr >																		
								<td align="left" >					
									<div class="form-group has-feedback" align="left" style="margin:0px; padding:0px;" >					
										<input type="text" id="pesquisar" name="pesquisar" class="form-control has-feedback" placeholder="Pesquisar texto" style="width:250px;"  >					
										<i style="color:gray" class="glyphicon text-default glyphicon-search form-control-feedback"></i>					
									</div>															
								</td>	
								<td align="center" >					
									<div align="left" style="padding-left:15px"><strong style="font-size:16px; font-weight:boldered;">Materiais em movimentação<strong>	</div>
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
									<table id="TableDados" name="TableDados" align="center" border="0" class="display cell-border order-column hover compact" >
										<thead>						  								
										</thead>
										<tbody data-toggle="modal" data-target="#modaldados">
										</tbody>
										<tfoot>
											<th/>
											<th/>
											<th/>
											<th/>
											<th/>
											<th/>
											<th/>
										</tfoot>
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