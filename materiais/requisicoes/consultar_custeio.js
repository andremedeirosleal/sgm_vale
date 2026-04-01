//variaveis de uso global
var datafim = "";
var horaini = "";
var sl1 = "";			
var sl2 = "";
var sl3 = "";
var sl4 = "";
var sl5 = "";
var sl6 = "";
var sl7 = "";
var sl8 = "";
var sl9 = "";
var sl10 = "";

function select_tipo_requisicao(valor){
	//acrescenta '?' se não tiver		
	if (valor.length >0){		
		if (ajaxfile.indexOf('?') === -1){
			valor = "?t=" +valor;
		}else{
			valor = "&t="+valor;		
		}
	}else valor = "";
	
	valor = ajaxfile + valor;
	
	//alert(valor);
	table.ajax.url(valor).load();
}

function ajuda(){
	msgalert("Para esclarecer dúvidas consulte o fluxo através do botão 'FLUXO'.\n\nOu procure o requisitante através do email:\nantonio.serra@vale.com");
}

function showfields(){	
	table.columns([2,2,11,17,18,19,20,21,22,23,24,25,27]).visible(true);
	select_abas('todas');
	table.columns.adjust().responsive.recalc();
}

function select_abas(aba){
	
	if (aba == 'minhas'){
		document.getElementById("li_minhas").className = "active";
		document.getElementById("li_todas").className = "";
		document.getElementById("toolbar").value = "";
		ajaxfile = "consultar_ajax.php?q=1";
		
		table.ajax.url(ajaxfile).load();		
		table_solicitacoes.ajax.url("/classes/materiais/solicitacoes_ajax.php?q=1").load();		
	}
	
	if (aba == 'todas'){
		document.getElementById("li_minhas").className = "";
		document.getElementById("li_todas").className = "active";
		document.getElementById("toolbar").value = "";
		ajaxfile = "consultar_ajax.php";
		table.ajax.url(ajaxfile).load();
		table_solicitacoes.ajax.url("/classes/materiais/solicitacoes_ajax.php").load();	
	}
	
	//reseta a table requisicoes_solicitacoes
	table_requisicoes_solicitacoes.ajax.url("/classes/materiais/requisicoes_solicitacoes_ajax.php?w=").load();
	show_loading();	
}

function editar(){
	//chama a pagina de edição e atualiza a de consulta ao ser fechada a de edição
	//var hWndA = window.self;
	var hWndB = window.open("editar.php?codedit=" + table.cell(linhaselecionada, 0).data(), "_blank");
	//hWndB.onunload = function(){ hWndA.location.reload();
}

function editarCusteio(){
	//chama a pagina de edição e atualiza a de consulta ao ser fechada a de edição
	//var hWndA = window.self;
	var hWndB = window.open("editar_custeio.php?codedit=" + table.cell(linhaselecionada, 0).data(), "_blank");
	//hWndB.onunload = function(){ hWndA.location.reload();
}


//Carrega nos selects o último filtro selecionado
function loadsetfiltros(){
	document.getElementById("dataini").value = 				dataini ;
	document.getElementById("datafim").value =             	datafim ;
	document.getElementById("sl_1").value =             	sl1  ;
	document.getElementById("sl_2").value =             	sl2  ;
	document.getElementById("sl_3").value =             	sl3  ;
	document.getElementById("sl_4").value =             	sl4  ;
	document.getElementById("sl_5").value =             	sl5  ;	
	document.getElementById("sl_6").value =             	sl6  ;
	document.getElementById("sl_7").value =             	sl7  ;
	document.getElementById("sl_8").value =             	sl8  ;
	document.getElementById("sl_9").value =             	sl9  ;
	document.getElementById("sl_10").value =             	sl10 ;
}

function aplicafiltros(){
	var filtro = " 1 = 1";	
	var tipodata = $("input[type='radio'][name='radiodata']:checked").val();
	var str = "";
	
	switch(tipodata){
		case "criarc":
			str = "TBL_REQUISICOES.DT_CRIACAO_RC"
			break;
		case "inicial":
			str = "TBL_REQUISICOES.DT_INICIAL_PEDIDO"
			break;
		case "solirc":
			str = "TBL_REQUISICOES.DT_SOLICITACAO_RC"
			break;
		case "promessa":
			str = "TBL_REQUISICOES.DT_PROMESSA"
			break;
		case "recebimento":
			str = "TBL_REQUISICOES.DT_ENTREGA_AXO"
			break;
		case "entrega":
			str = "TBL_REQUISICOES.DT_ENTREGA_SEDE"
			break;
	}

	
	//atribui valores às variaveis globais
	dataini = document.getElementById("dataini").value; 				
	datafim = document.getElementById("datafim").value;   
		
	//data ini e data fim
	if (dataini.length > 0 && datafim.length >0){
		filtro += " AND " + str + " BETWEEN '" + formatadata(dataini) + "' AND '" + formatadata(datafim) + "'";
		document.getElementById("dataini").style.backgroundColor = "#FFFFEE";
		document.getElementById("datafim").style.backgroundColor = "#FFFFEE";
	}else{
		if (dataini.length >0){
			filtro += " AND " + str + " = '" + formatadata(dataini) + "'";
			document.getElementById("dataini").style.backgroundColor = "#FFFFEE";
		}
		if (datafim.length >0){
			filtro += " AND " + str + " = '" + formatadata(datafim) + "'";
			document.getElementById("datafim").style.backgroundColor = "#FFFFEE";
		}
		
	}
	
	/*	
	//sl_1
	if (sl1.length >0){					
		filtro += " AND " + campo1 + " = '" + sl1 + "'";
		document.getElementById("sl_1").style.backgroundColor = "#FFFFEE";
	}
	*/	
	
	
	table.ajax.url("consultar_ajax.php?w=" + filtro).load();	
	
}		
			
			
			
			
function preencheselects(){							
	var json = table.ajax.json();				
	
	//sl_1 - projetos									
	var arr1nm = [];		
	for(i = 0; i< json.projetos.length; i++){    
		if(arr1nm.indexOf(json.projetos[i].NOME) === -1){
			arr1nm.push(json.projetos[i].NOME); 									
		}        
	}
	arr1nm.sort();	
	$('#sl_1').html('');
	$('#sl_1').append($('<option>').text(" ").attr('value', ""));				
	for(i = 0; i< arr1nm.length; i++){    					    
		$('#sl_1').append($('<option>').text(arr1nm[i]).attr('value', arr1nm[i]));
	}	
	
	
	//sl_7 - código vale zip									
	var arr7nm = [];	
	for(i = 0; i< json.plantas.length; i++){    
		if(arr7nm.indexOf(json.plantas[i].NOME) === -1){
			arr7nm.push(json.plantas[i].NOME); 									
		}        
	}
	arr7nm.sort();	
	$('#sl_7').html('');
	$('#sl_7').append($('<option>').text(" ").attr('value', ""));				
	for(i = 0; i< arr7nm.length; i++){    
		$('#sl_7').append($('<option>').text(arr7nm[i]).attr('value', arr7nm[i]));
	}
	
	
	
	
	//sl_6 - código requisição	/ codigo vale zip / codigo pedido								
	var arr6nm = [];	
	var arr8nm = [];
	var arr9nm = [];
	for(i = 0; i< json.data.length; i++){    
		//código requisição
		if(arr6nm.indexOf(json.data[i][9]) === -1){
			arr6nm.push(json.data[i][9]); 									
		}    

		//código valezip
		if(arr8nm.indexOf(json.data[i][11]) === -1){
			arr8nm.push(json.data[i][11]); 									
		} 
		
		//código pedido
		if(arr9nm.indexOf(json.data[i][17]) === -1){
			arr9nm.push(json.data[i][17]); 									
		} 		
	}	
}	

function status(){	
	var verde = "/sgm/images/status/cheio_verde.png";
	var cinza = "/sgm/images/status/cheio_cinza.png";
	var vermelho = "/sgm/images/status/rejeitada.png";
	var amarelo = "/sgm/images/status/alerta.png";
	var data1 = "";
	var data2 = "";
	var data3 = "";
	var data4 = "";
	var data5 = "";
	var state = "";	
	
	document.getElementById("img1").src = "/sgm/images/status/direita_verde.png";
	data1 = table.cell(linhaselecionada, 14).data(); 		//data solicitação da requisição;	
	
	document.getElementById("dt_soli_rc").innerHTML = data1;		
	
	data2 = table.cell(linhaselecionada, 15).data();		//data aprovação da requisição;	
	if (data2.length > 0){
		document.getElementById("dt_cria_rc").innerHTML = data2;
		document.getElementById("img2").src = verde;
		document.getElementById("dias2").innerHTML = contadias(data2,data1) + " dias";
	}else{
		document.getElementById("dt_cria_rc").innerHTML = "";
		document.getElementById("img2").src = cinza;
		document.getElementById("dias2").innerHTML = contadias("", data1) + " dias";
	}
	
	
	data3 = table.cell(linhaselecionada, 22).data();		//data criação do pedido
	if (data3.length > 0){
		document.getElementById("dt_pedido").innerHTML = data3;
		document.getElementById("img3").src = verde;
		document.getElementById("dias3").innerHTML = contadias(data3,data2) + " dias";
	}else{
		document.getElementById("dt_pedido").innerHTML = "";
		document.getElementById("img3").src = cinza;
		if (data2.length >0 && state == "OK"){
			document.getElementById("dias3").innerHTML = contadias("", data2) + " dias";
		}else{
			document.getElementById("dias3").innerHTML = "";
		}
	}
	
	data4 = table.cell(linhaselecionada, 26).data();		//data entrega axo
	if (data4.length > 0){
		document.getElementById("dt_entrega_axo").innerHTML = data4;		
		document.getElementById("img4").src = verde;
		document.getElementById("dias4").innerHTML = contadias(data4,data3) + " dias";
	}else{
		document.getElementById("dt_entrega_axo").innerHTML = "";
		document.getElementById("img4").src = cinza;
		if (data3.length >0){
			document.getElementById("dias4").innerHTML = contadias("", data3) + " dias";
		}else{
			document.getElementById("dias4").innerHTML = "";
		}
	}
	
	
	data5 = table.cell(linhaselecionada, 27).data();		//data entrega sede
	if (data5.length > 0){
		document.getElementById("dt_entrega_sede").innerHTML = data5;
		document.getElementById("img5").src = "/sgm/images/status/esquerda_verde.png";
		document.getElementById("dias5").innerHTML = contadias(data5,data4) + " dias";
	}else{
		document.getElementById("dt_entrega_sede").innerHTML = "";
		document.getElementById("img5").src = "/sgm/images/status/esquerda_cinza.png";
		if (data4.length >0){
			document.getElementById("dias5").innerHTML = contadias("", data4) + " dias";
		}else{
			document.getElementById("dias5").innerHTML = "";
		}
	}
	
	//Contagem total de dias
	if (data5.length > 0){
		document.getElementById("dias1").innerHTML = "Total " + contadias(data5,data1) + " dias";
	}else{
		document.getElementById("dias1").innerHTML = "Total " + contadias("",data1) + " dias";	
	}
	
	//Preenchimento da tabela em modal com as informações da linha selecionada	
	document.getElementById("texto11").innerHTML = table.cell(linhaselecionada, 3).data();  //Descrição
	document.getElementById("texto3").innerHTML = table.cell(linhaselecionada, 7).data();   //Quantidade
	document.getElementById("texto4").innerHTML = table.cell(linhaselecionada, 8).data();   //valor unitário
	document.getElementById("texto5").innerHTML = table.cell(linhaselecionada, 9).data();   //Total	
	document.getElementById("texto1").innerHTML = table.cell(linhaselecionada, 12).data();	//Requisitante
	document.getElementById("texto2").innerHTML = table.cell(linhaselecionada, 13).data();	//Solicitante
	document.getElementById("texto10").innerHTML = table.cell(linhaselecionada, 16).data();	//Status 
	
	document.getElementById("texto6").innerHTML = table.cell(linhaselecionada, 20).data();   //Comprador
	document.getElementById("texto7").innerHTML = table.cell(linhaselecionada, 22).data();   //Data inicial pedido
	document.getElementById("texto8").innerHTML = table.cell(linhaselecionada, 21).data();   //Código pedido
	document.getElementById("texto9").innerHTML = table.cell(linhaselecionada, 23).data();   //Data promessa
	
	document.getElementById("texto12").innerHTML = table.cell(linhaselecionada, 24).data();  //Fornecedor
	document.getElementById("texto13").innerHTML = table.cell(linhaselecionada, 25).data();  //Telefones
	document.getElementById("texto14").innerHTML = table.cell(linhaselecionada, 28).data();	 //Observações
	
	document.getElementById("texto15").innerHTML = table.cell(linhaselecionada, 2).data();  //ID material
	document.getElementById("texto16").innerHTML = table.cell(linhaselecionada, 4).data();  //Equipamento
	document.getElementById("texto17").innerHTML = table.cell(linhaselecionada, 5).data();	 //Sub sistema
	document.getElementById("texto18").innerHTML = table.cell(linhaselecionada, 6).data();	 //Sistema
	//document.getElementById("texto19").innerHTML = table.cell(linhaselecionada, 33).data();	 //Fabricante
	document.getElementById("texto20").innerHTML = table.cell(linhaselecionada, 31).data();	 //Destinação
	
	
	//Status do campo Verificar RC
	state = table.cell(linhaselecionada, 11).data();
	var estilo = "border:4px solid red;";
	
	document.getElementById("divobs").style = "";
	if (state == "Rejeitada") {
		document.getElementById("img2").src = vermelho;		
		document.getElementById("divobs").style = estilo;
	}                                                                               
	if (state == "Aguardando solicitante") {                                        
		document.getElementById("img2").src = amarelo;                              
		document.getElementById("divobs").style = estilo;
	}
	
	//$("#modalstatus").modal("show");
}

function infostatus(str){
	if (str.indexOf("rejeitada") >0) msgalert("Status da requisição: Rejeitada.\nVerifique o campo 'OBSERVAÇÕES' para mais detalhes.\n\nProcure o requisitante ou clique em 'Ajuda' no menu principal para maiores informações");
	if (str.indexOf("alerta") >0) msgalert("Status da requisição: Aguardando solicitante.\nVerifique o campo 'OBSERVAÇÕES' para mais detalhes.\n\nProcure o requisitante ou clique em 'Ajuda' no menu principal para maiores informações.");	
}

function contadias(data1, data2){	
	var oneDay = 24*60*60*1000; // hours*minutes*seconds*milliseconds
	
	if (data1.length < 1){
		data1 = new Date(Date.now()).toLocaleString();	//data de hoje
	}
	
	var dia = data1.substr(0, 2);
	var mes = data1.substr(3, 2);			
	var ano = data1.substr(6, 4);	
	var firstDate = new Date(ano,mes, dia);
	
	dia = data2.substr(0, 2);
	mes = data2.substr(3, 2);
	ano = data2.substr(6, 4);
	var secondDate = new Date(ano,mes,dia);
	var diffDays = Math.round(Math.abs((firstDate.getTime() - secondDate.getTime())/(oneDay)));
	return (diffDays);
}
	
function excluir(){		
	var confirma ="";
	var codigo = table.cell(linhaselecionada, 1).data();
	
	//Confirma antes de chamar exclusao   		
	confirma = confirm("DESEJA REALMENTE EXCLUIR O REGISTRO "+ codigo+"?");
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
				var str = this.response;
				
				if(str.indexOf('sucesso') > -1){
					limpafiltros();
					msgalert("Registro excluído com sucesso."); 					
					return true;
				}
				
				if (str.indexOf('erro') > -1){
					msgalert("Erro ao tentar excluir o registro. \nClique em ajuda no menu principal para mais informações.\n\n" +str);
					return true;
				}
				
				if (str.indexOf('acesso') > -1){
					msgalert("Seu acesso não possui permissão para excluir registros.\nClique em ajuda no menu principal para mais informações.");
					return true;
				}
				
				msgalert(str);
			}
		}
		xmlhttp.open("GET","controles_ajax.php?acao=excluir&codigo="+codigo,true);
		xmlhttp.send();			
	}				
}

function deletarow(){
	//$('#button').click( function () {
	//	table.row('.selected').remove().draw( false );
	//} );
}


function chamafiltros(){				
	$("#modalfiltros").modal("show");
}

function limpafiltros(){
	document.getElementById("dataini").value = "" ;
	document.getElementById("dataini").style.backgroundColor = "#FFFFFF" ;
	document.getElementById("datafim").value = "" ;
	document.getElementById("datafim").style.backgroundColor = "#FFFFFF" ;	
	
	//limpa textos dos selects
	var sl = "";
	for (x=1; x< 27; x++){
		sl = "#slfilter" + x;
		$(sl).val("");	
	}

	table.ajax.url("consultar_ajax.php").load();	
	table.search('').columns('').search('').draw();
	
}

function DataBarras(id, evt){		
	var x = document.getElementById(id).value;		
	var charCode = (evt.which) ? evt.which : event.keyCode	   		
	
	//Só aceita se for número, senão descarta
	if (charCode > 31 && (charCode < 48 || charCode > 57))
		return false;		
	else{
		//Acrescenta barras
		if (x.length == 2 || x.length == 5){
			document.getElementById(id).value = x.concat("/");}
		return true;
	}
}

function formatahora(id, evt){		
	var x = document.getElementById(id).value;		
	var charCode = (evt.which) ? evt.which : event.keyCode	   		
	
	//Só aceita se for número, senão descarta
	if (charCode > 31 && (charCode < 48 || charCode > 57))
		return false;		
	else{
		//Acrescenta barras
		if (x.length == 2){
			document.getElementById(id).value = x.concat(":");}
		return true;
	}
}

function formatadata(data){		
	var dia = data.substr(0, 2);
	var mes = data.substr(3, 2);			
	var ano = data.substr(6, 4);
	return (ano + '-' + mes + '-' + dia);
}
