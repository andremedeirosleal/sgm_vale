<?php
header('Content-Type:text/html;charset=utf-8');					//Configuração de idioma
session_start();
include($_SERVER['DOCUMENT_ROOT']."/sgm/materiais/cadastros/sidebar/sidebar.php");				//inclui menu do caller
$_SESSION['caller'] = "/sgm/materiais/requisicoes/index.php";

checalogin();

$permissao = checapermissao(11);	
if (!$permissao){	
	//checa se usuário é o mesmo que cadastrou
	echo '<script type="text/javascript">alert("Seu acesso não possui permissão para essa ação.")</script>';	
	echo '<script type="text/javascript">window.location="'  .$_SESSION['caller']. '"</script>';

}

$tipo = "endereco";

?>
<!DOCTYPE html>
<html lang="en">
<style>
	.btnvale{
		z-index = 10;
		width:100px;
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
	.checkbox input{
		height: 15px !important;
		display: inline;
	}
	label {
		margin: 0;
		width: auto !important;
	}
</style>
<body >	
	
	
	<div class='conteudo' id="conteudo">		
		<div class="grande-tab">
			<ul class="nav nav-tabs" style="margin-left:5px; margin-right:5px">
				<li id="tab_1"><a href="/sgm/materiais/cadastros/cad_material.php">Material</a></li>
				<li id="tab_2"><a href="/sgm/materiais/cadastros/cad_posicao.php">Posição</a></li>			
				<li id="tab_2" class="active"><a class="selected" href="/sgm/materiais/cadastros/cad_endereco.php">Endereço</a></li>			
			</ul>
			<!-- CABEÇALHO -->		
				<div >
					<div class="panel-body">
						<form name="formdados" method="post" action="salva_material.php" enctype="multipart/form-data">
							<div class="row panel-heading">
								<h3>Cadastro de posição</h3>
							</div><br>

							<div class="row">
								<div class="col-md-3">
									<label for="ID_SUPERVISAO">Supervisão</label>
									<select id="ID_SUPERVISAO" name="ID_SUPERVISAO" onchange="setPosicao(this.value)">
										<option selected disabled>Supervisão</option>
									</select>
								</div>
								<div class="col-md-3">
									<label for="ID_POSICAO">Posição</label>
									<select id="ID_POSICAO" name="ID_POSICAO">
										<option selected disabled>Posição</option>
									</select>
								</div>
								<div class="col-md-6">
									<label class="labelcampos" for="DS_ENDERECO">Descrição do Endereco</label>
									<input  type="text" id="DS_ENDERECO" name="DS_ENDERECO">
								</div>
							</div>
							<br>
							<br>
												
							<div class="row">
								<input type="hidden" name="tipo" value="<?=$tipo?>">
								<div class="col-md-12" align="center">
									<button title="Salvar nova solicitação de demanda" class="btn btnvale" onclick="validaform()">Salvar</button>	
									<button title="Cancela a nova solicitação" class="btn btnvale"   onclick="cancelar()">Cancelar</button>
								</div>
							</div>
						</form>
					</div>
				</div>
		</div>
	</div>		
		
	<script language="javascript">				
		//armazena o id do último insert


	setSupervisao();
	function setSupervisao(){		
		$('#ID_SUPERVISAO').html('');
		var str = 1;
		$.getJSON("/classes/locacao/supervisoes_ajax.php?w="+str, function(result){
			for(i = 0; i< result.data.length; i++){ 
				$('#ID_SUPERVISAO').append($('<option>').text(result.data[i].NM_SUPERVISAO).attr('value', result.data[i].ID_SUPERVISAO));					
			}
		});
	}

	function setPosicao(str){			
		$('#ID_POSICAO').html('');
		$.getJSON("/classes/locacao/posicoes_ajax.php?w="+str, function(result){
			for(i = 0; i< result.data.length; i++){   
				$('#ID_POSICAO').append($('<option>').text(result.data[i].DS_POSICAO).attr('value', result.data[i].ID_SUPERVISAO));
			}
		});
	}
	</script>
</body>
</html>