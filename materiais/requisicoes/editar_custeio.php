<?php 
header('Content-Type:text/html;charset=utf-8');											//Configuração de idioma

session_start();

include($_SERVER['DOCUMENT_ROOT']."/sgm/materiais/sidebar/sidebar.php");			    //inclui menu do caller
$_SESSION['caller'] = "/sgm/materiais/requisicoes/index.php";
//checa código
if (!isset($_REQUEST['codedit']) || strlen($_REQUEST['codedit']) <1){
	echo '<script type="text/javascript">msgalert("Código inválido.")</script>';	
	echo '<script type="text/javascript">window.location="'  .$_SESSION['caller']. '"</script>';
}

//salva novo caller para o caso de pagina ter sido chamada por email
if (isset($_REQUEST['mail']) && strlen($_REQUEST['mail']) >0){
	$_SESSION['mail'] = "http://tovm/sgm/materiais/requisicoes/editar_custeio.php?mail=sim&codedit=".$_REQUEST['codedit'];
	$mail = "sim";
}else $mail = "";

checalogin();

//carrega dados
mysqli_select_db($con, 'MATERIAIS');
$sql = "SELECT ID_REQUISICAO, ID_PROJETO, ID_ELEMENTO_PEP, ID_REQUISITANTE, ID_SOLICITANTE, ID_STATUS, CD_REQUISICAO, ID_PLANTA, 
CD_VALE_ZIP, DS_REQUISICAO, NR_QUANTIDADE, DS_COMPRADOR, CD_PEDIDO, DS_FORNECEDOR, DS_TELEFONES, DS_DESTINACAO,
DS_OBSERVACAO, ID_TIPO_REQUISICAO, NR_LINHA_SAP_REQUISICAO, NR_LINHA_SAP_PEDIDO, ID_MATERIAL, ID_APLICACAO_MATERIAL, ID_MATERIAL_POSICAO,

(SELECT TBL_TIPOS_REQUISICOES.ID_REQUISITANTE FROM TBL_TIPOS_REQUISICOES WHERE TBL_TIPOS_REQUISICOES.ID_TIPO_REQUISICAO = TBL_REQUISICOES.ID_TIPO_REQUISICAO) ID_REQUISITANTE,
(SELECT TBL_TIPOS_REQUISICOES.CD_CENTRO_CUSTO FROM TBL_TIPOS_REQUISICOES WHERE TBL_TIPOS_REQUISICOES.ID_TIPO_REQUISICAO = TBL_REQUISICOES.ID_TIPO_REQUISICAO) CD_CENTRO_CUSTO,
(SELECT TBL_TIPOS_REQUISICOES.DS_RESPONSAVEL FROM TBL_TIPOS_REQUISICOES WHERE TBL_TIPOS_REQUISICOES.ID_TIPO_REQUISICAO = TBL_REQUISICOES.ID_TIPO_REQUISICAO) DS_RESPONSAVEL,
(SELECT TBL_TIPOS_REQUISICOES.DS_TIPO_REQUISICAO FROM TBL_TIPOS_REQUISICOES WHERE TBL_TIPOS_REQUISICOES.ID_TIPO_REQUISICAO = TBL_REQUISICOES.ID_TIPO_REQUISICAO) DS_TIPO_REQUISICAO,
(SELECT TBL_MATERIAIS.DS_MATERIAL FROM TBL_MATERIAIS WHERE TBL_MATERIAIS.ID_MATERIAL = TBL_REQUISICOES.ID_MATERIAL) DS_MATERIAL,

REPLACE(REPLACE(REPLACE(CONCAT('R$ ', FORMAT((NR_VALOR_UNITARIO),2)),'.','|'),',','.'),'|',',') AS NR_VALOR_UNITARIO,
REPLACE(REPLACE(REPLACE(CONCAT('R$ ', FORMAT((NR_VALOR_UNITARIO_FINAL),2)),'.','|'),',','.'),'|',',') AS NR_VALOR_UNITARIO_FINAL,
REPLACE(REPLACE(REPLACE(CONCAT('R$ ', FORMAT((NR_QUANTIDADE*NR_VALOR_UNITARIO),2)),'.','|'),',','.'),'|',',') AS TOTAL_VALOR,
REPLACE(REPLACE(REPLACE(CONCAT('R$ ', FORMAT((NR_QUANTIDADE*NR_VALOR_UNITARIO_FINAL),2)),'.','|'),',','.'),'|',',') AS TOTAL_VALOR_FINAL,

IF(DT_SOLICITACAO_RC, DATE_FORMAT(DT_SOLICITACAO_RC,'%d/%m/%Y'),NULL) AS DT_SOLICITACAO_RC,
IF(DT_CRIACAO_RC, DATE_FORMAT(DT_CRIACAO_RC,'%d/%m/%Y'),NULL) AS DT_CRIACAO_RC,
IF(DT_PROMESSA, DATE_FORMAT(DT_PROMESSA,'%d/%m/%Y'),NULL) AS DT_PROMESSA,
IF(DT_INICIAL_PEDIDO, DATE_FORMAT(DT_INICIAL_PEDIDO,'%d/%m/%Y'),NULL) AS DT_INICIAL_PEDIDO,
IF(DT_ENTREGA_AXO, DATE_FORMAT(DT_ENTREGA_AXO,'%d/%m/%Y'),NULL) AS DT_ENTREGA_AXO,
IF(DT_ENTREGA_SEDE, DATE_FORMAT(DT_ENTREGA_SEDE,'%d/%m/%Y'),NULL) AS DT_ENTREGA_SEDE,

(SELECT PROJETOS.TBL_PROJETOS.DS_PROJETO FROM PROJETOS.TBL_PROJETOS WHERE MATERIAIS.TBL_REQUISICOES.ID_PROJETO = PROJETOS.TBL_PROJETOS.ID_PROJETO) DS_PROJETO,
(SELECT PROJETOS.TBL_PROJETOS.CD_PROJETO FROM PROJETOS.TBL_PROJETOS WHERE MATERIAIS.TBL_REQUISICOES.ID_PROJETO = PROJETOS.TBL_PROJETOS.ID_PROJETO) CD_PROJETO,
(SELECT PROJETOS.TBL_ELEMENTOS_PEP.CD_ELEMENTO FROM PROJETOS.TBL_ELEMENTOS_PEP WHERE MATERIAIS.TBL_REQUISICOES.ID_ELEMENTO_PEP = PROJETOS.TBL_ELEMENTOS_PEP.ID_ELEMENTO_PEP) CD_ELEMENTO,
(SELECT PROJETOS.TBL_ELEMENTOS_PEP.DS_ELEMENTO FROM PROJETOS.TBL_ELEMENTOS_PEP WHERE MATERIAIS.TBL_REQUISICOES.ID_ELEMENTO_PEP = PROJETOS.TBL_ELEMENTOS_PEP.ID_ELEMENTO_PEP) DS_ELEMENTO,
(SELECT USUARIOS.TBL_USUARIOS.NM_USUARIO FROM USUARIOS.TBL_USUARIOS WHERE MATERIAIS.TBL_REQUISICOES.ID_REQUISITANTE = USUARIOS.TBL_USUARIOS.ID_USUARIO) NM_REQUISITANTE,
(SELECT USUARIOS.TBL_USUARIOS.CD_MATRICULA FROM USUARIOS.TBL_USUARIOS WHERE MATERIAIS.TBL_REQUISICOES.ID_REQUISITANTE = USUARIOS.TBL_USUARIOS.ID_USUARIO) CD_MAT_REQ,
(SELECT USUARIOS.TBL_USUARIOS.NM_USUARIO FROM USUARIOS.TBL_USUARIOS WHERE MATERIAIS.TBL_REQUISICOES.ID_SOLICITANTE = USUARIOS.TBL_USUARIOS.ID_USUARIO) NM_SOLICITANTE,
(SELECT USUARIOS.TBL_USUARIOS.CD_MATRICULA FROM USUARIOS.TBL_USUARIOS WHERE MATERIAIS.TBL_REQUISICOES.ID_SOLICITANTE = USUARIOS.TBL_USUARIOS.ID_USUARIO) CD_MAT_SOLI,
(SELECT TBL_STATUS.DS_STATUS FROM TBL_STATUS WHERE TBL_REQUISICOES.ID_STATUS = TBL_STATUS.ID_STATUS) DS_STATUS_VERIFICAR_RC,
(SELECT LOCACAO.TBL_PLANTAS.CD_CENTRO FROM LOCACAO.TBL_PLANTAS WHERE MATERIAIS.TBL_REQUISICOES.ID_PLANTA = LOCACAO.TBL_PLANTAS.ID_PLANTA) CD_CENTRO

FROM TBL_REQUISICOES WHERE ID_REQUISICAO = ".$_REQUEST['codedit'];

$query = mysqli_query($con, $sql) or die(mysqli_error($con));
$row = mysqli_fetch_assoc($query);
$dado = mysqli_num_rows($query);

//confere se encontrou dados
if ($dado < 1){
	echo '<script type="text/javascript">msgalert("Código não encontrado.")</script>';	
	echo '<script type="text/javascript">window.location="'  .$_SESSION['caller']. '"</script>';
}
	
//Checa permissao e se o usuario logado é o mesmo a ser editado
$permissao = checapermissao(8);	
if ($permissao == false){	
	//checa se usuário é o mesmo que cadastrou
	$permissao = checausuario($row['ID_SOLICITANTE']);	
	if (!$permissao){
		echo '<script type="text/javascript">msgalert("Seu acesso não possui permissão para essa ação.")</script>';	
		echo '<script type="text/javascript">window.location="'  .$_SESSION['caller']. '"</script>';
	}
	
	//checa se status é aguardando solicitante
	if ($row['ID_STATUS'] != 11){
		
		//checa se houve alguma alteração no campo DT_CRIACAO_RC. Se houve não permite editar mais
		if (strlen($row['DT_CRIACAO_RC'])>0){
			echo '<script type="text/javascript">msgalert("Esse registro não pode mais ser alterado.\nEntre em contato com o REQUISITANTE, em caso de dúvidas.")</script>';	
			echo '<script type="text/javascript">window.location="'  .$_SESSION['caller']. '"</script>';			
		}
	}		
}else{
	//Permissão de administrador, usado para liberar demais campos de alteração
	$administrador = true;
	$mail = "";
}
?>

<html>
<head>


	<meta charset="utf8">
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
		td, th{height:30px;}
		th{text-align: center;}
		.field_adm{
			padding-top:5px;
		}
		
		#tableadm td{
			padding-right:2px !important;
			padding-left:2px !important;
		}
		
		
	</style>
	
<script language="javascript">
	//define o menu ativo		
	$("#mnmateriais").addClass("active");
	
	var table_elementospep;
	var table_plantas;
	
	var checa_edicao = false;		//sinaliza que finalizou o load da pagina e já pode checar se tem edicao.
	var arr_editado = [""];
	var str_editado = "";
	
	$(document).ready(function() {		
		ajaxRequestJSON(null, "posicoesObter", resp => {
			if(resp){
				$("#ID_MATERIAL_POSICAO").append(resp.map(el => (`<option value="${el.ID_POSICAO}">${el.DS_POSICAO}</option>`)));
				$("#ID_MATERIAL_POSICAO").val("<?php echo $row['ID_MATERIAL_POSICAO'];?>");
			}
		});
		//funcao para capturar itens editados no formulario
		$("input, select, textarea").change(function(){
			if (checa_edicao){
				var idlb = "lb_" + this.id;
				var titulo = "";
				var valor = this.value;
				
				
				//captura o titulo do campo editado
				titulo = document.getElementById(idlb).innerHTML;
				titulo = titulo.replace("<strong>","");
				titulo = titulo.replace("</strong>","");
				titulo = titulo.replace(";","");
				titulo = titulo.replace("nbsp","");
				titulo = titulo.replace("&","");
				titulo = titulo + ": ";
				
				arr_editado.push(titulo + valor);
				str_editado = "";
				for (x=0; x< arr_editado.length; x++){
					str_editado = str_editado + arr_editado[x] + "<br>";
				}				
			}
		});
		
		//link que chama modal de observação
		$("#linkobs").click(function(){
			$("#modalobs").modal('show');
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
					
		//Insere datepicker nos campos de data
		$('#DT_CRIACAO_RC').datepicker({
			format: "dd/mm/yyyy",
			language: "pt-BR",
			autoclose: true
		});			
		$('#DT_CRIACAO_RC').datepicker().on('changeDate', function (ev) {
			$('.datepicker').hide();
		});
		
		//Insere datepicker nos campos de data
		$('#DT_ENTREGA_SEDE').datepicker({
			format: "dd/mm/yyyy",
			language: "pt-BR",
			autoclose: true
		});			
		$('#DT_ENTREGA_SEDE').datepicker().on('changeDate', function (ev) {
			$('.datepicker').hide();
		});
		
		//Insere datepicker nos campos de data
		$('#DT_INICIAL_PEDIDO').datepicker({
			format: "dd/mm/yyyy",
			language: "pt-BR",
			autoclose: true
		});			
		$('#DT_INICIAL_PEDIDO').datepicker().on('changeDate', function (ev) {
			$('.datepicker').hide();
		});
		
		//Insere datepicker nos campos de data
		$('#DT_PROMESSA').datepicker({
			format: "dd/mm/yyyy",
			language: "pt-BR",
			autoclose: true
		});			
		$('#DT_PROMESSA').datepicker().on('changeDate', function (ev) {
			$('.datepicker').hide();
		});
		
		//Insere datepicker nos campos de data
		$('#DT_ENTREGA_AXO').datepicker({
			format: "dd/mm/yyyy",
			language: "pt-BR",
			autoclose: true
		});			
		$('#DT_ENTREGA_AXO').datepicker().on('changeDate', function (ev) {
			$('.datepicker').hide();
		});
		
		$('#busca_zip').keyup(function(){
			table_zip.search($(this).val()).draw() ;
		})
		
		$('#busca_elemento').keyup(function(){
			table_elementospep.search($(this).val()).draw() ;
		})
		
		$('#busca_planta').keyup(function(){
			table_plantas.search($(this).val()).draw() ;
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
		});
		
		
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
		});
		
	});
	
	window.onload = function() {		
		
		setTimeout(function(){						
				
			$('#ds_tipo_requisicao').append($('<option>').text("<?php echo $row['DS_TIPO_REQUISICAO'];?>").attr('value', "<?php echo $row['DS_TIPO_REQUISICAO'];?>"));									
			$('#ID_TIPO_REQUISICAO').append($('<option>').text("<?php echo $row['DS_TIPO_REQUISICAO'];?>").attr('value', "<?php echo $row['ID_TIPO_REQUISICAO'];?>"));									
			$('#ID_REQUISITANTE').append($('<option>').text("<?php echo $row['NM_REQUISITANTE'];?>").attr('value', "<?php echo $row['ID_REQUISITANTE'];?>"));
			$('#ID_SOLICITANTE').append($('<option>').text("<?php echo $row['NM_SOLICITANTE'];?>").attr('value', "<?php echo $row['ID_SOLICITANTE'];?>"));
			$('#ID_ELEMENTO_PEP').append($('<option>').text("<?php echo $row['CD_ELEMENTO'];?>").attr('value', "<?php echo $row['ID_ELEMENTO_PEP'];?>"));
			$('#ID_PLANTA').append($('<option>').text("<?php echo $row['CD_CENTRO'];?>").attr('value', "<?php echo $row['ID_PLANTA'];?>"));
			$('#ID_MATERIAL').append($('<option>').text("<?php echo $row['DS_MATERIAL'];?>").attr('value', "<?php echo $row['ID_MATERIAL'];?>"));
						
			document.getElementById("ds_tipo_requisicao").value = "<?php echo $row['DS_TIPO_REQUISICAO'];?>";
			document.getElementById("DS_REQUISICAO").value = settextIN("<?php echo $row['DS_REQUISICAO'];?>");			
			document.getElementById("DS_DESTINACAO").value = settextIN("<?php echo $row['DS_DESTINACAO'];?>");			
			document.getElementById("NR_QUANTIDADE").value = "<?php echo $row['NR_QUANTIDADE'];?>";
			
			var str = "<?php echo $row['NR_VALOR_UNITARIO'];?>";
			document.getElementById("NR_VALOR_UNITARIO").value = str.replace("R$ ", "");
			var str2 = "<?php echo $row['NR_VALOR_UNITARIO_FINAL'];?>";			
			document.getElementById("NR_VALOR_UNITARIO_FINAL").value = str2.replace("R$ ", "");
			document.getElementById("DS_OBSERVACAO").value = settextIN("<?php echo $row['DS_OBSERVACAO'];?>");
			document.getElementById("obs").value = settextIN("<?php echo $row['DS_OBSERVACAO'];?>");			
			document.getElementById("DS_COMPRADOR").value = settextIN("<?php echo $row['DS_COMPRADOR'];?>");
			document.getElementById("DS_FORNECEDOR").value = settextIN("<?php echo $row['DS_FORNECEDOR'];?>");
			document.getElementById("DS_TELEFONES").value = settextIN("<?php echo $row['DS_TELEFONES'];?>");
			document.getElementById("DT_CRIACAO_RC").value = "<?php echo $row['DT_CRIACAO_RC'];?>";
			document.getElementById("ID_STATUS").value = "<?php echo $row['ID_STATUS'];?>";
			document.getElementById("CD_REQUISICAO").value = 	"<?php echo $row['CD_REQUISICAO'];?>";
			document.getElementById("CD_PEDIDO").value = 		"<?php echo $row['CD_PEDIDO'];?>";
			document.getElementById("DT_INICIAL_PEDIDO").value = "<?php echo $row['DT_INICIAL_PEDIDO'];?>";
			document.getElementById("DT_PROMESSA").value = "<?php echo $row['DT_PROMESSA'];?>";
			document.getElementById("CD_VALE_ZIP").value = "<?php echo $row['CD_VALE_ZIP'];?>";
			document.getElementById("DT_ENTREGA_AXO").value = "<?php echo $row['DT_ENTREGA_AXO'];?>";
			document.getElementById("DT_ENTREGA_SEDE").value = "<?php echo $row['DT_ENTREGA_SEDE'];?>";
			document.getElementById("NR_LINHA_SAP_PEDIDO").value = "<?php echo $row['NR_LINHA_SAP_PEDIDO'];?>";
			document.getElementById("NR_LINHA_SAP_REQUISICAO").value = "<?php echo $row['NR_LINHA_SAP_REQUISICAO'];?>";
			document.getElementById("total").value = "<?php echo $row['TOTAL_VALOR'];?>";
			document.getElementById("total_final").value = "<?php echo $row['TOTAL_VALOR_FINAL'];?>";
								
			//preenche centro de custo
			setcentrocusto();						
			
			//preenche select de aplicacao de material
			setaplicacaomaterial();
			
			setTimeout(function(){									
				document.getElementById("ID_TIPO_REQUISICAO").value = "<?php echo $row['ID_TIPO_REQUISICAO'];?>";
				document.getElementById("ID_APLICACAO_MATERIAL").value = "<?php echo $row['ID_APLICACAO_MATERIAL'];?>";
				
				//Se houver ID_MATERIAL então o campo DS_REQUISICAO = DS_MATERIAL
				var idmaterial = "<?php echo $row['ID_MATERIAL'];?>";
				if (idmaterial.length >0){
					document.getElementById("ID_MATERIAL").value = idmaterial;					
				}else{
					document.getElementById("ID_MATERIAL").value = "x";
					document.getElementById("trdesc").style.visibility = "visible";
				}
				
			},500);							
			
			//chama modal de obs em caso de pagina ter sido chamada por email
			var email = "<?php echo $mail;?>";				
			if (email.length > 0){
				loadobs();
			}
			
			//habilita a checagem de edição 
			checa_edicao = true;
		},500);			
	};

	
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
					<center class="form-group" align="center">							
						<input type="text" class="form-control" Style="width:461px" id="busca_materiais" placeholder="Digite o nome que deseja pesquisar"   >
						
					</center>			
					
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
	
	<!--Modal OBSERVAÇÕES-->
	<div class="modal fade alert"  id="modalobs" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
		<div class="modal-dialog" Style="width:600px">
			<div class="modal-content">
				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">x</span><span class="sr-only">Close</span></button>
					<h5 class="modal-title" id="lineModalLabel">Observações do requisitante</h5>
				</div>
				<div class="modal-body">				
					<textarea class="form-control" readonly maxlength="400" rows="8"  id="obs"></textarea>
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
						<input type="text" class="form-control" Style="width:461px" id="busca_elemento" placeholder="Digite o nome que deseja pesquisar"   >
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
						<input type="text" class="form-control" Style="width:461px" id="busca_planta" placeholder="Digite o nome que deseja pesquisar">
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

	<!--Modal TABELADADOS-->
	<div align="center">
		<div align="center" class="panel panel-default" style="width:700px; box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.5), 0 6px 10px 0 rgba(0, 0, 0, 0.15); margin-top:30px; text-align:center">
			<div align="center" class="panel-heading" style="width:700px; text-align:center">
				

				<div class="panel-body">
					<form id="formdados">

						<p align="center"><span class="titulo">Edição de requisição </span></p>	
						
						<table width="600px" align="center">						
							<tr>
								<td width="160px"class="field_name" ><div align="right" class="field_name"><strong>Tipo de requisicao*&nbsp</strong></div></td>
								<td colspan="2">
									<select class="form-control"  id="ds_tipo_requisicao" onchange="setcentrocusto(this.value)">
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
								<td colspan="2"><select readonly class="form-control"  name="ID_REQUISITANTE" id="ID_REQUISITANTE" /></td>
							</tr>						
							<tr>
								<td class="field_name" ><div align="right" class="field_name"><strong>Solicitante* &nbsp</strong></div></td>
								<td colspan="2">
									<select readonly class="form-control"  name="ID_SOLICITANTE" id="ID_SOLICITANTE">									
									</select>
								</td>
							</tr>						
							<tr id="trpep">
								<td class="field_name" ><div align="right" class="field_name"><strong>Elemento PEP* &nbsp</strong></div></td>
								<td><select class="form-control"  name="ID_ELEMENTO_PEP" id="ID_ELEMENTO_PEP"/></td>																			
								<td width="30px">
									<div align="right"><button type="button" align="right" class="btn btn-default" style="margin:0px; margin-left:0px; align:right" Title="Pesquisar por elemento PEP" data-toggle="modal"  data-target="#modalelementospep" ><span class="glyphicon glyphicon-search"></span></button></div>
								</td>
							</tr>		  
							<tr>
								<td class="field_name" ><div align="right" class="field_name"><strong>Planta* &nbsp</strong></div></td>
								<td><select class="form-control"  name="ID_PLANTA" id="ID_PLANTA"/></td>																			
								<td width="30px">
									<div align="right"><button type="button" align="right" class="btn btn-default" style="margin:0px; margin-left:0px; align:right" Title="Pesquisar por planta" data-toggle="modal"  data-target="#modalplantas" ><span class="glyphicon glyphicon-search"></span></button></div>
								</td>
							</tr>
							<tr>
								<td class="field_name" ><div align="right" class="field_name"><strong>Código Zip/Vale* &nbsp</strong></div></td>
								<td><input class="form-control" name="CD_VALE_ZIP" ID="CD_VALE_ZIP"/></td>	
								<td width="30px">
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
								<td width="30px">
									<div align="right"><button type="button" align="right" class="btn btn-default" style="margin:0px; margin-left:0px; align:right" Title="Pesquisar por material" data-toggle="modal"  data-target="#modalmateriais" ><span class="glyphicon glyphicon-search"></span></button></div>
								</td>
							</tr>
							<tr>
								<td class="field_name">
									<div align="right" class="field_name"><strong>Material Posição* &nbsp</strong></div>
								</td>
								<td colspan="2">
									<select class="form-control" name="ID_MATERIAL_POSICAO" id="ID_MATERIAL_POSICAO">
										<option VALUE=""></option>
									</select>
								</td>
							</tr>			
							<tr> 
								<?php if (isset($row['ID_MATERIAL'])){
									mysqli_select_db($con, "MATERIAIS");
									$sql = "SELECT SUM(MM.NR_QTD) AS ESTOQUE, P.DS_POSICAO FROM TBL_MATERIAIS AS M
										INNER JOIN TBL_MATERIAIS_POSICOES AS MP ON M.ID_MATERIAL = MP.ID_MATERIAL
										INNER JOIN LOCACAO.TBL_POSICOES AS P ON MP.ID_POSICAO = P.ID_POSICAO
										INNER JOIN TBL_MOV_MATERIAL AS MM ON MP.ID_MATERIAL_POSICAO = MM.ID_MATERIAL_POSICAO
										
										WHERE M.ID_MATERIAL = " . $row['ID_MATERIAL'] . " GROUP BY P.ID_POSICAO ";
									// echo $sql;
									$query = mysqli_query($con, $sql) or die(mysqli_error($con));
									$total = mysqli_num_rows($query);
									echo "<table width='400px' align='center' class='table-striped table-bordered'>
										<tr><th colspan=4>Disponibilidade<th></tr>
										<tr><th>Posição</th><th>Quantidade</th></tr>
										";
									while ($estoque = mysqli_fetch_array($query)) {
										echo("<tr><td>".$estoque['DS_POSICAO']."</td><th>".$estoque['ESTOQUE']."</th></tr>");
										# code...
									}
									echo "</table>";
								} ?>
							</tr>
							
							<tr>
								<td class="field_name" ><div align="left" class="field_name"><strong>Destinação &nbsp</strong></div></td>
								<td colspan=2>
									<textarea maxlength="400" disabled class="form-control" name="DS_DESTINACAO" rows="5" style="resize:none" id="DS_DESTINACAO"></textarea>	
								</td>
							</tr>
						</table>
						<table  width="600px" align="center">
							<tr id="trdesc">
								<td class="field_name" ><div align="right" class="field_name"><strong>Descrição* &nbsp</strong></div></td>
								<td colspan="2"><textarea maxlength="400" class="form-control" name="DS_REQUISICAO" rows="5" style="resize:none" id="DS_REQUISICAO"></textarea></td>
							</tr>
							<tr id="traplicacao">
								<td class="field_name" ><div align="right" class="field_name"><strong>Aplicação do material*&nbsp</strong></div></td>
								<td colspan="2"><select class="form-control"  name="ID_APLICACAO_MATERIAL" id="ID_APLICACAO_MATERIAL" /></td>																										
							</tr>
						</table>
						<br>
						<table width="600px" align="center">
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
						<hr>	

						
						<!--campo exibido apenas em caso de chamada por e-mail-->
						<?php if(!$administrador){
							echo '<div align="center">
									<a id="linkobs" href="#" onclick="loadobs()" ><span class="glyphicon glyphicon-search"></span>&nbspVer observações do requisitante </a>
								  </div><br>';
						}?>
						
						
						<!--campos exibidos apenas para o administrador-->
						<table id="tableadm" width="600px" border="0" align="center" <?php if(!$administrador){echo "style='display:none'";}?>>
							<tr>
								<td colspan="2">
									<p align="center" ><b>Edição de administrador</b></p>
								</td>
							</tr>						
							<tr>
								<td width="300px">
									<div align="left" class="field_name field_adm" id="lb_NR_VALOR_UNITARIO_FINAL"><strong>Preço unitário final &nbsp</strong></div>
									<input class="form-control" type="text" maxlength="15" name="NR_VALOR_UNITARIO_FINAL" id="NR_VALOR_UNITARIO_FINAL" onKeyPress="return isNumberKey2(event)" onkeyup="totalx_final()"/>
								</td>
								<td width="300px">
									<div align="left" class="field_name field_adm" id="lb_total_final" ><strong>Total final &nbsp</strong></div>
									<input class="form-control" type="text" readonly maxlength="50" id="total_final" />
								</td>
							</tr>							
							<tr>
								<td width="300px">
									<div align="left" class="field_name field_adm" id="lb_DS_OBSERVACAO"><strong>Observações &nbsp</strong></div>
									<textarea class="form-control" maxlength="400" name="DS_OBSERVACAO" rows="4"  id="DS_OBSERVACAO"></textarea>
								</td>
								<td width="300px">
									<div align="left" class="field_name field_adm" id="lb_DS_COMPRADOR"><strong>Comprador &nbsp</strong></div>
									<textarea class="form-control" maxlength="400" name="DS_COMPRADOR" rows="4" id="DS_COMPRADOR"></textarea>
								</td>
							</tr>
							<tr>
								<td>
									<div align="left" class="field_name field_adm" id="lb_DS_FORNECEDOR"><strong>Fornecedor &nbsp</strong></div>
									<textarea class="form-control" maxlength="400" name="DS_FORNECEDOR" rows="4"  id="DS_FORNECEDOR"></textarea>
								</td>
								<td>
									<div align="left" class="field_name field_adm" id="lb_DS_TELEFONES"><strong>Telefones &nbsp</strong></div>
									<textarea class="form-control" maxlength="400" name="DS_TELEFONES" rows="4" id="DS_TELEFONES"></textarea>
								</td>
							</tr>
							<tr>
								<td>
									<label class="field_name field_adm" id="lb_DT_CRIACAO_RC">Data criação RC</label>
									<input type="text" class="form-control" maxlength="10" name="DT_CRIACAO_RC" id="DT_CRIACAO_RC" placeholder="__/__/____" style="text-transform:uppercase" onKeyPress="return DataBarras(this, event)" >							
								</td>							
								<td>
									<label class="field_name field_adm" id="lb_ID_STATUS">Status Verificar RC</label>
										<select class="form-control"  name="ID_STATUS" id="ID_STATUS" />
										<option value=""></option>
										<option value="2">Aguardando solicitante</option>
										<option value="8">Cancelado</option>																		
									</td>
								</td>						
							</tr>
							<tr>
								<td>
									
									<table border="0">
										<tr>
											<td>
												<label class="field_name field_adm" id="lb_CD_REQUISICAO">Código requisição</label>
												<input class="form-control" name="CD_REQUISICAO" ID="CD_REQUISICAO"/>
											</td>
											<td width="35%">
												<label class="field_name field_adm" id="lb_NR_LINHA_SAP_REQUISICAO">Nº linha SAP</label>
												<input class="form-control" name="NR_LINHA_SAP_REQUISICAO" ID="NR_LINHA_SAP_REQUISICAO"/ onKeyPress="return isNumberKey(event)">
											</td>
										</tr>
									</table>
									
								</td>
								<td>
									
									<table border="0">
										<tr>
											<td>
												<label class="field_name field_adm" id="lb_CD_PEDIDO">Código pedido</label>
												<input class="form-control" name="CD_PEDIDO" ID="CD_PEDIDO"/>
											</td>
											<td width="35%">
												<label class="field_name field_adm" id="lb_NR_LINHA_SAP_PEDIDO" >Nº linha SAP</label>
												<input class="form-control" name="NR_LINHA_SAP_PEDIDO" ID="NR_LINHA_SAP_PEDIDO"/ onKeyPress="return isNumberKey(event)">
											</td>
										</tr>
									</table>
									
								</td>
							</tr>
							<tr>
								<td>
									<label class="field_name field_adm" id="lb_DT_INICIAL_PEDIDO">Data inicial pedido</label>
									<input type="text" class="form-control" maxlength="10" name="DT_INICIAL_PEDIDO" id="DT_INICIAL_PEDIDO" placeholder="__/__/____" style="text-transform:uppercase"  onKeyPress="return DataBarras(this, event)" >							
								</td>
								<td>
									<label class="field_name field_adm" id="lb_DT_PROMESSA">Data promessa</label>
									<input type="text" class="form-control" maxlength="10" name="DT_PROMESSA" id="DT_PROMESSA" placeholder="__/__/____" style="text-transform:uppercase"  onKeyPress="return DataBarras(this, event)" >							
								</td>
							</tr>	
							<tr>						
								<td>
									<label class="field_name field_adm" id="lb_DT_ENTREGA_AXO">Data recebimento AXO</label>
									<input type="text" class="form-control" maxlength="10" name="DT_ENTREGA_AXO" id="DT_ENTREGA_AXO" placeholder="__/__/____" style="text-transform:uppercase"  onKeyPress="return DataBarras(this, event)" >							
								</td>
								<td>
									<label class="field_name field_adm" id="lb_DT_ENTREGA_SEDE">Data recebimento SEDE</label>
									<input type="text" class="form-control" maxlength="10" name="DT_ENTREGA_SEDE" id="DT_ENTREGA_SEDE" placeholder="__/__/____" style="text-transform:uppercase"  onKeyPress="return DataBarras(this, event)" >							
								</td>
							</tr>
						</table>	
						<br>
						<input type="hidden" id="codedit" value="<?php echo $_REQUEST['codedit'];?>"/>										
						<input name="salvar" align="middle" class="btn btn-primary btnvale"  style="width:200px;height:30px;" type="button" id="salvar" value="Salvar" onClick="ValidaForm('editar')" />
						<input name="cancelar" align="middle" class="btn btn-primary btnvale"  style="width:200px;height:30px;" id="cancelar" value="Cancelar" onClick="return redirecionar()"/>					
					</form>	
				</div>
			</div>
		</div>		
	</div>
</div>
<br>
<br>
</body>
</html>