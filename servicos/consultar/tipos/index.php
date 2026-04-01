<?php
header('Content-Type:text/html;charset=utf-8');					//Configuração de idioma

session_start();

include($_SESSION['menu']);										//inclui menu do caller

mysqli_select_db($con, 'SERVICOS');


checalogin();

?>

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
	<meta charset="utf-8">
	<script language="javascript">
	var codigoselecionado = 0;
	var table;
	var ajax = '/classes/servicos/tipos_servicos_ajax.php';	
	
	$(document).ready(function() {
		//define o menu ativo		
		$("#mnservicos").addClass("active");
		
		//carrega DataTable com as opções que escolhi
		table = $('#TableDados').DataTable( {												
			dom: 'WBrtlip', 
			"ajax": ajax,
			displayLength: 10,
			paginate: true,
			colReorder: false,
			processing:true,
			filter: true,
			"columnDefs": [ {"targets": 0,"orderable": false} ],
			"order":[[1, "desc"]],			
			columns: [
				{ "title":"Código", "data": "ID_TIPO_SERVICO"},
				{ "title":"Descrição","data": "DS_TIPO_SERVICO" },
				{ "title":"Supervisão","data": "NM_SUPERVISAO" }					
			],
			buttons: [
				{extend:'copyHtml5', text:'<span class="glyphicon glyphicon-paste"/>', titleAttr:'Copiar registros para Clipboard'},
				//{extend: 'collection',text: '<span class="glyphicon glyphicon-download-alt"/>',buttons: [ 'csv', 'excel', 'pdf' ], titleAttr:'Exportar registros para arquivo'},						
				{extend:'excel', text:'<span class="glyphicon glyphicon-download-alt"/>', title:'tipos', titleAttr:'Download dos registros em excel'},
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
		oTable = $('#TableDados').DataTable();   //pay attention to capital D, which is mandatory to retrieve "api" datatables' object, as @Lionel said
		$('#pesquisar').keyup(function(){
			oTable.search($(this).val()).draw() ;
		})
			
	} );
	
	
	function Deletar(codigo,nome){   			
   		var excluir ="";
		var continua = 0;			
		
   		//Confirma antes de chamar exclusao
   		if (codigo.length > 0) {
			excluir = confirm("DESEJA REALMENTE EXCLUIR ESSE REGISTRO?");
			if (excluir == true){				
				continua = 1;}
			else{
				continua = 0;}	
		}		
		
		if (continua == 1){
			if (codigo.length > 0) {		
				window.location ="Cons_Users.php?acao=deletar&coddel=" +codigo + "&nomedel=" + nome;
			}
		}			
	}
	
	function limpafiltros(){			
		//limpa textos dos selects
		var sl = "";
		for (x=1; x< 27; x++){
			sl = "#slfilter" + x;
			$(sl).val("");	
		}
		
		table.ajax.url(ajax).load();	
		table.search('').columns('').search('').draw();
	}
	
	
	
	function linhaselecionada(codigo){		
		codigoselecionado = codigo;
	}	
	
	function excluir(){		
		var confirma ="";
		
   		//Confirma antes de chamar exclusao   		
		confirma = confirm("DESEJA REALMENTE EXCLUIR O REGISTRO "+ codigoselecionado+"?");
		if (confirma == true){							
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
					if (str.indexOf("sucesso")){
						table.ajax.url(ajax).load();							
					}
					msgalert(str);					
				}
			};
			xmlhttp.open("GET","/classes/usuarios/usuarios_excluir.php?w="+codigoselecionado,true);
			xmlhttp.send();			
		}
		
	}
	
	window.onload = function() {
		//AJUSTE DO TAMANHO DAS COLUNAS
		$('thead > tr> th:nth-child(1)').css({ 'min-width': '50px', 'max-width': '50px' });
	}
	</script>
</head>
<body> 	
	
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
						<td align="left" width="50">
							<button class="btn btn-default" onclick="limpafiltros()" title="Aplica/remove filtros" ><span class="glyphicon glyphicon-filter"></span></button>
						</td>
						<td align="left" >					
							<div class="form-group has-feedback" align="left" style="margin:0px; padding:0px;" >					
								<input type="text" id="pesquisar" name="pesquisar" class="form-control has-feedback" placeholder="Pesquisar texto" style="width:250px;"  >					
								<i style="color:gray" class="glyphicon text-default glyphicon-search form-control-feedback"></i>					
							</div>															
						</td>	
						<td align="center" >					
							<div align="left" style="padding-left:15px"><strong style="font-size:16px; font-weight:boldered;">Tipos de serviços cadastrados<strong>	</div>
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
								<tbody>											
								</tbody>
								<tfoot>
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
</body>
</html>