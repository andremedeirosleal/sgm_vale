<?php	
	include($_SERVER['DOCUMENT_ROOT']."/sgm/menu.php");	
	include($_SERVER['DOCUMENT_ROOT']."/classes/rodape.php");

	session_start();
	$_SESSION['caller'] = "/sgm/";
?>
<!DOCTYPE html>
<html lang="en">
<head>

	
</head>	
<script type="text/javascript">
    $(document).ready(function () {
        $('#sidebarCollapse').on('click', function () {
            //exibe/esconde sidebar
			$('#sidebar').toggleClass('active');
			
			//aciona o conteúdo para expandir/contrair
			$('#conteudo').toggleClass('conteudo');			
			
			
			//colapse todos os submenus 
			for (x=1; x< 10; x++){
				var submenu = 'sub-menu' + x;
				document.getElementById(submenu).className = 'sub-menu collapse';	
			}			
        });
			window.onload = function() {
				//encolhe o sidebar
				$('#sidebar').toggleClass('active');
				$('#conteudo').toggleClass('conteudo');
			};	

		//expande o sidebar sempre que se expande um colapse do sidebar
		$('.menu-list ul li a').on('click', function () {     			
			//checa se sidebar ja esta expandido e aciona conteudo
			if (document.getElementById('sidebar').className == 'nav-side-menu active'){
				document.getElementById('sidebar').className = 'nav-side-menu';			
				document.getElementById('conteudo').className = 'conteudo';			
			}			
        });				
    });
</script>

<style>

	/*cores
	verde escuro:#007E7A
	verde claro:#009D98
	dourado:#ECB11F
	verde linha: rgba(0,107,104,1)
	*/
	
	
	a{outline: none !important;}
	
	.nav-side-menu {
	  overflow: auto;
	  font-family: verdana;
	  font-size: 12px;
	  font-weight: 200;
	  background-color: #007E7A;
	  position: fixed;
	  top: 54px;
	  width: 300px;
	  height: 100%;
	  color: #e1ffff;
	  box-shadow: 2px 2px 2px 0 rgba(0, 0, 0, 0.7);
	  border-radius:5px;	  
	}
	.nav-side-menu .brand {
	  background-color: #007E7A;
	  line-height: 30px;
	  display: block;
	  text-align: center;
	  font-size: 14px;
	  color:white;
	  font-weight:bold;
	  border-bottom: 1px solid rgba(0,107,104,1);
	  cursor:pointer;
	}
	.nav-side-menu .toggle-btn {
	  display: none;
	}
	.nav-side-menu ul,
	.nav-side-menu li {
	  list-style: none;
	  padding: 0px;
	  margin: 0px;
	  line-height: 35px;
	  
	}
	.nav-side-menu ul :not(collapsed) .arrow:before,
	.nav-side-menu li :not(collapsed) .arrow:before {
	  font-family: FontAwesome;
	  content: "\f078";
	  display: inline-block;
	  padding-left: 10px;
	  padding-right: 10px;
	  vertical-align: middle;
	  float: right;
	}
	.nav-side-menu ul .active,
	.nav-side-menu li .active {
	  border-left: 3px solid gray;
	  background-color: #007E7A;
	  
	}
	
	.sub-menu{
		 border-bottom: 1px solid rgba(0,107,104,1);
	}
	
	.nav-side-menu ul .sub-menu li.active,
	.nav-side-menu li .sub-menu li.active {
	  color: #d19b3d;	 
	}
	.nav-side-menu ul .sub-menu li.active a,
	.nav-side-menu li .sub-menu li.active a {
	  color: #d19b3d;
	}
	.nav-side-menu ul .sub-menu li,
	.nav-side-menu li .sub-menu li {
	  background-color: #007E7A;
	  border: none;
	  line-height: 28px;	 
	  margin-left: 0px;
	  border-left: 3px solid rgba(0,107,104,1);
	}
	.nav-side-menu ul .sub-menu li:hover,
	.nav-side-menu li .sub-menu li:hover {
	  background-color: #009D98;	 
	}
	.nav-side-menu ul .sub-menu li:before,
	.nav-side-menu li .sub-menu li:before {
	  font-family: FontAwesome;
	  content: "\f105";
	  display: inline-block;
	  padding-left: 10px;
	  padding-right: 10px;
	  vertical-align: middle;
	}
	.nav-side-menu li {
	  padding-left: 0px;
	  border-left: 3px solid rgba(0,107,104,1);
	  border-bottom: 1px solid rgba(0,107,104,1);
	}
	.nav-side-menu li a {
	  text-decoration: none;
	  color: #e1ffff;
	}
	.nav-side-menu li a i {
	  padding-left: 10px;
	  width: 20px;
	  padding-right: 20px;
	}
	.nav-side-menu li:hover {
	  border-left: 3px solid #007E7A;
	  background-color: #009D98;
	 /* -webkit-transition: all 1s ease;
	  -moz-transition: all 1s ease;
	  -o-transition: all 1s ease;
	  -ms-transition: all 1s ease;
	  transition: all 1s ease;*/
	}
	@media (max-width: 767px) {
	  .nav-side-menu {
		position: relative;
		width: 100%;
		margin-bottom: 10px;
	  }
	  .nav-side-menu .toggle-btn {
		display: block;
		cursor: pointer;
		position: absolute;
		right: 10px;
		top: 10px;
		z-index: 10 !important;
		padding: 3px;
		background-color: #ffffff;
		color: #000;
		width: 40px;
		text-align: center;
	  }
	  .brand {
		text-align: left !important;
		font-size: 22px;
		padding-left: 20px;
		line-height: 50px !important;
	  }
	}
	@media (min-width: 767px) {
	  .nav-side-menu .menu-list .menu-content {
		display: block;
	  }
	}
	body {
	  margin: 0px;
	  padding: 0px;
	}
	
	.close{
		padding-right:10px !important;
		padding-bottom:5px !important;
		font-size:16px !important;
	}
	
	.divisor{
		padding:0px !important;
		margin-bottom:5px;
		margin-top:0px !important;
		border-top: 1px solid rgba(0,107,104,1);
		align:center !important;
	}
</style>


<body>	
	<!--
	
	<div class='conteudo' id="conteudo">		
		
		DENTRO DESTA DIV VAI QUALQUER CONTEÚDO DA PÁGINA
		COPIAR ESSA DIV PARA AS OUTRAS PAGINAS
		
		teste
	</div>
	
	-->
	
	
	
	<div class="nav-side-menu" id="sidebar">
		<div class="brand">
			<div class="sidebar-header"  id="sidebarCollapse"  title="Esconder/Exibir sidebar">
                <h5><b>Controle de Materiais Eletro<b> <b class="close"   >X</b> </h5>
                <strong style="font-size:14px">CME</strong>				
			</div>
		</div>
		  
		<div class="menu-list">	  
			<ul id="menu-content" class="menu-content collapse out">
				
				<li   title="Atalhos para sistemas">
					<a href="#" data-toggle="collapse" data-target="#sub-menu1" class="collapsed">
						<i class="fa fa-plus fa-lg"></i>
						<span class="tohide">Cadastros<span class="arrow"></span></span>
					</a>
				</li>
				<ul class="sub-menu collapse" id="sub-menu1">
					<li><a class="atalhos" href="/sgm/materiais/cadastros/cad_material.php">Material</a></li>	
					<li><a class="atalhos" href="/sgm/materiais/cadastros/cad_posicao.php">Posição</a></li>
					<li><a class="atalhos" href="/sgm/materiais/cadastros/cad_endereco.php">Endereços</a></li>		
				</ul>
				
				
				<li   title="Atalhos para requisições">
					<a href="#" data-toggle="collapse" data-target="#sub-menu2" class="collapsed">
						<i class="fa fa-database fa-lg"></i>
						<span class="tohide">Estoque<span class="arrow"></span></span>
					</a>
				</li>
				<ul class="sub-menu collapse" id="sub-menu2">
					<li><a class="atalhos" href="/sgm/materiais/estoque/index.php">Consultar</a></li>	
					<li><a class="atalhos" href="/sgm/materiais/estoque/mov_material.php">Movimentar</a></li>
					<li><a class="atalhos" href="/sgm/materiais/estoque/em_movimentacao.php">Em Movimentação</a></li>		
					<li><a class="atalhos" href="/sgm/materiais/estoque/historico.php">Relatório de movimentação</a></li>		
				</ul>
				
				
				<li   title="Atalhos para kaizens">
					<a href="#" data-toggle="collapse" data-target="#sub-menu3" class="collapsed">
						<i class="fa fa-credit-card fa-lg"></i>
						<span class="tohide">Reparo<span class="arrow"></span></span>
					</a>
				</li>
				<ul class="sub-menu collapse" id="sub-menu3">
					<li><a class="atalhos" href="/sgm/materiais/bordo/aguardando_entrada.php">Aguardando entrada</a></li>
					<li><a class="atalhos" href="/sgm/materiais/bordo/aguardando_reparo.php">Aguardando reparo</a></li>							
					<li><a class="atalhos" href="/sgm/materiais/bordo/reparado.php">Reparado</a></li>
					<li><a class="atalhos" href="/sgm/materiais/bordo/sem_reparo.php">Sem reparo</a></li>		
					<li><a class="atalhos" href="/sgm/materiais/bordo/">Gráficos</a></li>							
				</ul>
				
				
				<li title="Atalhos para sistemas">
					<a href="#" data-toggle="collapse" data-target="#sub-menu4" class="collapsed">
						<i class="fa fa-link fa-lg"></i>
						<span class="tohide">Atalhos <span class="arrow"></span></span>
					</a>
				</li>
				<ul class="sub-menu collapse" id="sub-menu4">
					<li><a class="atalhos" href="/index.php">Portal TOVM </a></li>
					<li><a class="atalhos" href="/sgm/demandas/index.php">Controle de demandas</a></li>		
					<li><a class="atalhos" href="/sgm/materiais/requisicoes/consultar.php">Requisição de materiais</a></li>		
					<li><a class="atalhos" href="/kaizens/">Central de Kaizens</a></li>
					<li><a class="atalhos" href="/acoes/">Central de Ações</a></li>
					<li><a class="atalhos" href="/sgm/">SGM</a></li>
				</ul>
				
			</ul>						
		</div>				
	</div>
	<style>
		
		
		
		/*conteudo da pagina*/
		
		#conteudo{
			padding-left:95px;
			padding-right:15px !important;
			transition: all 0.5s;			
		}
		.conteudo{
			padding-left:260px !important;
			transition: all 0.5s;
		}				
		
		#sidebar {
			min-width: 250px;
			max-width: 250px;
			transition: all 0.5s;
		}

		#sidebar.active {
			min-width: 80px;
			max-width: 80px;
			text-align: center;
		}

		#sidebar.active .sidebar-header h5, #sidebar.active .CTAs, #sidebar.active .menu-list ul li a .tohide {
			display: none;
		}

		#sidebar.active .sidebar-header strong {
			display: block;
		}

		#sidebar.active a[aria-expanded="false"]::before, #sidebar.active a[aria-expanded="true"]::before {
			top: auto;
			bottom: 5px;
			right: 50%;
			-webkit-transform: translateX(50%);
			-ms-transform: translateX(50%);
			transform: translateX(50%);
		}

		#sidebar .sidebar-header strong {
			display: none;
			font-size: 1.8em;
		}
	
	
	
	</style>
	
	
	
	
</body>