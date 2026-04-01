function loadobs(){
	//document.getElementById("obs").value = document.getElementById("DS_OBSERVACAO").value;
	$("#modalobs").modal('show');
}

//carrega tipos requisicoes
function setcentrocusto(){			
	var opcao = $("#ds_tipo_requisicao option:selected").html();	
	
	if (opcao == "Custeio"){		
		$('#ID_TIPO_REQUISICAO').html('');
		$('#ID_TIPO_REQUISICAO').append($('<option>').text("").attr('value', ""));
		$.getJSON("/classes/projetos/tipos_requisicoes_ajax.php?x=" +opcao , function(result){
						
			for(i = 0; i< result.data.length; i++){   
				$('#ID_TIPO_REQUISICAO').append($('<option>').text(result.data[i].DS_RESPONSAVEL).attr('value', result.data[i].ID_TIPO_REQUISICAO));					
			}
		});
		
		document.getElementById("trpep").style.visibility = "hidden";
		document.getElementById("trtipo").style.visibility = "visible";		
		document.getElementById("trmat").style.visibility = "visible";
		document.getElementById("traplicacao").style.visibility = "visible";
		//document.getElementById("trdesc").style.visibility = "hidden";
		habilita_desc();
		
		$("#ID_ELEMENTO_PEP").html('');
	}
	
	if (opcao == "Investimento"){
		document.getElementById("trtipo").style.visibility = "hidden";
		document.getElementById("trpep").style.visibility = "visible";		
		document.getElementById("trmat").style.visibility = "hidden";
		document.getElementById("trdesc").style.visibility = "visible";
		document.getElementById("traplicacao").style.visibility = "hidden";
		
		$('#ID_TIPO_REQUISICAO').append($('<option>').text("Investimento").attr('value', 7));
		setrequisitante(7);		//seta o requisitante de investimento 
	}	
}

function habilita_desc(){
	var x = document.getElementById("ID_MATERIAL").value;	
	if (x == "x"){
		document.getElementById("trdesc").style.visibility = "visible";			
	}else
		document.getElementById("trdesc").style.visibility = "hidden";
		document.getElementById("trdesc").value = "";
}

//exibe o nome do requisitante de acordo com o id selecionado de tipo de requisicao
function setrequisitante(str){		
	// $('#ID_REQUISITANTE').html('');
	$('#ID_REQUISITANTE').find('option').not(':first').remove();
	$.getJSON("/classes/projetos/tipos_requisicoes_ajax.php?w=" + str , function(result){						
		$('#ID_REQUISITANTE').append($('<option>').text(result.data[0].NM_REQUISITANTE).attr('value', result.data[0].ID_REQUISITANTE).attr("selected", true));
		//document.getElementById("requisitante").value = result.data[0].NM_REQUISITANTE;			
	});
}

function setaplicacaomaterial(){		
	$('#ID_APLICACAO_MATERIAL').append($('<option>').text("").attr('value', ""));		
	$.getJSON("/classes/materiais/aplicacoes_materiais_ajax.php", function(result){						
		for(i = 0; i< result.data.length; i++){ 
			$('#ID_APLICACAO_MATERIAL').append($('<option>').text(result.data[i].DS_APLICACAO_MATERIAL).attr('value', result.data[i].ID_APLICACAO_MATERIAL));
		}		
	});
}

function setID_STATUS(){			
	$('#ID_STATUS').html('');	
	$.getJSON("/classes/materiais/status_ajax.php", function(result){
		$('#ID_STATUS').append($('<option>').text("").attr('value', ""));
		for(i = 0; i< result.data.length; i++){   
			$('#ID_STATUS').append($('<option>').text(result.data[i].DS_STATUS).attr('value', result.data[i].ID_STATUS));					
		}
	});
}
	

function redirecionar(){
	window.location="/sgm/materiais/requisicoes";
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

function datahoje(){
	var dia = "";
	var mes = "";
	var ano = "";
	var strtdate = "";
	
	now = new Date;
	dia = now.getDate();
	if (dia < 10) dia = "0" + dia;
	
	mes = now.getMonth() + 1;
	if (mes < 10) mes = "0" + mes;
				
	ano = now.getFullYear();
	
	strdate = ano + "-" +  mes + "-" + dia; 
	return strdate;
}

function isNumberKey(evt){
	var charCode = (evt.which) ? evt.which : event.keyCode
    
		
	//só permite numeros
	if (charCode > 31 && (charCode < 48 || charCode > 57))
        return false;	    
	return true;
}

function isNumberKey2(evt){
	var charCode = (evt.which) ? evt.which : event.keyCode
    	
	if (charCode == 44) return true;
	
	//só permite numeros
	if (charCode > 31 && (charCode < 48 || charCode > 57))
        return false;	    
	return true;
}

function ValidaForm(acao){		
	var str = "";		
	var opcao = $("#ds_tipo_requisicao option:selected").html();
	var valor = "";
	var dsrequisicao = document.getElementById('DS_REQUISICAO').value;
	var idtiporequisicao ="";	
	
	//opção investimento
	if (opcao == "Investimento"){ 
		idtiporequisicao = "7";
		str = "ID_TIPO_REQUISICAO=7";
		str += "&ID_ELEMENTO_PEP=" + document.getElementById('ID_ELEMENTO_PEP').value;
		str += "&DS_REQUISICAO=" + settextOUT(document.getElementById('DS_REQUISICAO').value);
	}
	
	//opção custeio
	if (opcao == "Custeio"){
		idtiporequisicao = document.getElementById("ID_TIPO_REQUISICAO").value;
		str = "ID_TIPO_REQUISICAO=" + idtiporequisicao;
		str += "&ID_APLICACAO_MATERIAL=" + settextOUT(document.getElementById('ID_APLICACAO_MATERIAL').value);
		
		//checa se id material é diferente de vazio e diferente de x ("Não encontrei")
		var idmaterial = document.getElementById('ID_MATERIAL').value;
		if (idmaterial.length < 1 ){
			msgalert("Preencha o campo 'MATERIAL' corretamente.");
			return false;
		}else{
			//verifica se campo id material está selecionado para "não encontrei"
			if (idmaterial != 'x'){
				str += "&ID_MATERIAL=" + document.getElementById('ID_MATERIAL').value;
			}else{
				//verifica se campo descrição está preenchido corretamente.				
				if (dsrequisicao.length < 5){
					msgalert("Preencha o campo 'DESCRIÇÃO' corretamente.");
					return false;					
				}else{	
					str += "&DS_REQUISICAO=" + settextOUT(document.getElementById('DS_REQUISICAO').value);
				}
			}			
		}		
	}
	
	str += "&ID_REQUISITANTE=" + document.getElementById('ID_REQUISITANTE').value;
	str += "&ID_SOLICITANTE=" + document.getElementById('ID_SOLICITANTE').value;
	str += "&ID_PLANTA=" + document.getElementById('ID_PLANTA').value;	
	str += "&NR_QUANTIDADE=" + document.getElementById('NR_QUANTIDADE').value;
	str += "&ANO_EXERCICIO=" + document.getElementById('ANO_EXERCICIO').value;
	str += "&CD_VALE_ZIP=" + settextOUT(checavazio(document.getElementById('CD_VALE_ZIP').value)); 
	str += "&ID_MATERIAL_POSICAO=" + document.getElementById('ID_MATERIAL_POSICAO').value;
	
	valor = document.getElementById('NR_VALOR_UNITARIO').value;	
	valor = valor.replace(".","");
	valor = valor.replace(",",".");	
	str += "&NR_VALOR_UNITARIO=" + 	valor;		
	
	str += "&acao="+ acao;	
	str += "&ID_REQUISICAO="  + document.getElementById('codedit').value;
	
	
	//inclui campos extras se acao é editar	
	if (acao == "editar"){
		str += "&DS_OBSERVACAO="  			+ settextOUT(checavazio(document.getElementById('DS_OBSERVACAO').value)); 
		str += "&DS_COMPRADOR="  			+ settextOUT(checavazio(document.getElementById('DS_COMPRADOR').value)); 
		str += "&DS_FORNECEDOR="  			+ settextOUT(checavazio(document.getElementById('DS_FORNECEDOR').value)); 
		str += "&DS_TELEFONES="  			+ settextOUT(checavazio(document.getElementById('DS_TELEFONES').value)); 
		str += "&DT_CRIACAO_RC="  			+ formatadata(document.getElementById('DT_CRIACAO_RC').value); 		 
		str += "&CD_REQUISICAO="  			+ settextOUT(checavazio(document.getElementById('CD_REQUISICAO').value)); 
		str += "&CD_PEDIDO="  				+ settextOUT(checavazio(document.getElementById('CD_PEDIDO').value)); 
		str += "&DT_INICIAL_PEDIDO="  		+ formatadata(document.getElementById('DT_INICIAL_PEDIDO').value); 
		str += "&DT_PROMESSA="  			+ formatadata(document.getElementById('DT_PROMESSA').value); 		
		str += "&DT_ENTREGA_AXO="  			+ formatadata(document.getElementById('DT_ENTREGA_AXO').value); 
		str += "&DT_ENTREGA_SEDE="  		+ formatadata(document.getElementById('DT_ENTREGA_SEDE').value); 
		str += "&NR_LINHA_SAP_REQUISICAO="  + settextOUT(checavazio(document.getElementById('NR_LINHA_SAP_REQUISICAO').value)); 
		str += "&NR_LINHA_SAP_PEDIDO="  	+ settextOUT(checavazio(document.getElementById('NR_LINHA_SAP_PEDIDO').value)); 
		str += "&ANO_EXERCICIO="  	+ settextOUT(checavazio(document.getElementById('ANO_EXERCICIO').value)); 
		str += "&editado=" + settextOUT(str_editado);
		
		valor = document.getElementById('NR_VALOR_UNITARIO_FINAL').value;	
		valor = valor.replace(".","");
		valor = valor.replace(",",".");	
		str += "&NR_VALOR_UNITARIO_FINAL=" + 	settextOUT(checavazio(valor));
		
		var idstatus = document.getElementById('ID_STATUS').value; 
		if (idstatus.length > 0){
			str += "&ID_STATUS="   + document.getElementById('ID_STATUS').value; 
		}
		
	}else{
		str += "&DS_DESTINACAO=" + settextOUT(document.getElementById('DS_DESTINACAO').value);	
		
		//checa se é uma solicitação para TTM verificar. Acontece quando é custeio e o material é descrito em DS_REQUISICAO e  não escolhido no ID_MATERIAL
		if (idtiporequisicao != "7" && dsrequisicao.length >0)
			str += "&ID_STATUS=9";		//AGUARDANDO TTM
		else
			str += "&ID_STATUS=1";		//NOVA SOLICITAÇÃO		
		
		str += "&DT_SOLICITACAO_RC=" + datahoje();
	}	
	
	envia_dados(str, acao);		
}


//função que envia dados para Controle_ajax.php após serem validados
function envia_dados(str, acao){
	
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
			var confirma = false;			
				
			if (str.indexOf('sucesso') > -1){				
				if (acao == "editar"){
					msgalert("DADOS SALVOS COM SUCESSO!");
					//window.location="solicitar.php";
				}else{
					confirma = confirm("DADOS SALVOS COM SUCESSO!\n\nDeseja manter os dados para novo registro?");
					
					if(!confirma){
						//limpa os dados do formulário
						document.getElementById("formdados").reset();
						$("#ID_ELEMENTO_PEP").html('');
						$("#ID_PLANTA").html('');
						$("#ID_REQUISITANTE").html('');
						$("#ID_MATERIAL").html('');
						document.getElementById("ds_tipo_requisicao").focus();
					}else{
						document.getElementById("DS_REQUISICAO").value = "";
						$("#ID_MATERIAL").html('');
						document.getElementById("DS_REQUISICAO").focus();
					}
					
					//atualiza tabela de pedidos					
					var ID_SOLICITACAO =  str.substr(str.indexOf('sucesso') + 7, str.length);					
					table_requisicoes_solicitacoes.ajax.url("/classes/materiais/requisicoes_solicitacoes_ajax.php?w=" + ID_SOLICITACAO).load();
					total_unitario(ID_SOLICITACAO);
					return true;
				}
			}
			
			if (str.indexOf('erro') > -1){
				msgalert("Erro ao tentar salvar o registro. \nClique em ajuda para mais informações.\n\n" + str );	
				return true;
			}
			
			if (str.indexOf('campo') > -1){
				//extrai o campo do texto de retorno
				var campo = str.indexOf("#");					
				campo = str.substr(campo +1, str.lenght);
				
				msgalert("Preencha corretamente os campos obrigatórios (" + campo + ").");
				document.getElementById(campo).focus();
				return true;
			}
			
			
		}
	};
	
	xmlhttp.open("GET",encodeURI("controles_ajax.php?"+str),true);
	xmlhttp.send();		
}




//substitui <br> por caracter de retorno de carro (break line)
function settextIN(dado){
	do {
		dado = dado.replace("<br>", "\r");	
	}while (dado.indexOf("<br>") > -1);
	
	return dado;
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
	
function hidemodal(str){
	//$(str).removeClass("in");
	// $(".modal-backdrop").remove();
	// $(str).hide();
	$(str).modal('hide');
}

function totalx(){				
	var qtd = document.getElementById("NR_QUANTIDADE").value;
	var preco = document.getElementById("NR_VALOR_UNITARIO").value;
	preco = preco.replace(",", ".");
	//preco = preco.replace(".","");
	
	var total = "R$ " + (qtd * preco);	
	document.getElementById('total').value = total.replace(".",",");	
}

function totalx_final(){				
	var qtd = document.getElementById("NR_QUANTIDADE").value;
	var preco = document.getElementById("NR_VALOR_UNITARIO_FINAL").value;
	preco = preco.replace(",", ".");
	//preco = preco.replace(".","");
	
	var total = "R$ " + (qtd * preco);
	document.getElementById('total_final').value = total.replace(".",",");	
}