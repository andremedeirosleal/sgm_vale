
//variaveis de uso global
var dataini = "";
var datafim = "";
var horaini = "";
var horafim = "";			
var usuario = "";
var supervisao = "";
var tipo_servico="";
var ativo = "";
var sistema = "";
var local = "";
var turma = "";
var status = "";
var equipamento = "";
var tag = "";
var sn = "";
var prateleira = "";
var om = "";
var apropriado = "";
var registro = "";

function loadsetfiltros(){
	document.getElementById("Xdataini").value = 			dataini ;
	document.getElementById("Xdatafim").value =             datafim ;
	document.getElementById("tx_hrini").value =             horaini ;
	document.getElementById("tx_hrfim").value = 	        horafim ;		
	document.getElementById("sl_usuarios").value =          usuario ;
	document.getElementById("sl_supervisoes").value =       supervisao ;
	document.getElementById("sl_tipo_servico").value =      tipo_servico;
	document.getElementById("sl_ativo").value =             ativo ;
	document.getElementById("sl_sistema").value =           sistema ;
	document.getElementById("sl_local").value =             local ;
	document.getElementById("sl_turma").value =             turma ;
	document.getElementById("sl_status").value =            status ;
	document.getElementById("sl_equipamento").value =       equipamento ;
	document.getElementById("sl_tag").value =               tag ;
	document.getElementById("sl_sn").value =                sn ;
	document.getElementById("sl_prateleira").value =        prateleira ;
	document.getElementById("sl_om").value =                om ;
	document.getElementById("sl_apropriado").value =        apropriado ;
	document.getElementById("sl_registro").value = 	        registro ;
}


function aplicafiltros(){
	var filtro = " 1 = 1";
	dataini = document.getElementById("Xdataini").value;
	datafim = document.getElementById("Xdatafim").value;
	horaini = document.getElementById("tx_hrini").value;
	horafim = document.getElementById("tx_hrfim").value;				
	usuario = document.getElementById("sl_usuarios").value;
	supervisao = document.getElementById("sl_supervisoes").value;
	tipo_servico= document.getElementById("sl_tipo_servico").value;
	ativo = document.getElementById("sl_ativo").value;
	sistema = document.getElementById("sl_sistema").value;
	local = document.getElementById("sl_local").value;
	turma = document.getElementById("sl_turma").value;
	status = document.getElementById("sl_status").value;
	equipamento = document.getElementById("sl_equipamento").value;
	tag = document.getElementById("sl_tag").value;
	sn = document.getElementById("sl_sn").value;
	prateleira = document.getElementById("sl_prateleira").value;
	om = document.getElementById("sl_om").value;
	apropriado = document.getElementById("sl_apropriado").value;
	registro = document.getElementById("sl_registro").value;
	
	
	//data ini e data fim
	if (dataini.length > 0 && datafim.length >0){
		filtro += " AND DT_SERVICO BETWEEN '" + formatadata(dataini) + "' AND '" + formatadata(datafim) + "'";
		document.getElementById("Xdataini").style.backgroundColor = "#FFFFEE";
		document.getElementById("Xdatafim").style.backgroundColor = "#FFFFEE";
	}else{
		if (dataini.length >0){
			filtro += " AND DT_SERVICO = '" + formatadata(dataini) + "'";
			document.getElementById("Xdataini").style.backgroundColor = "#FFFFEE";
		}
		if (datafim.length >0){
			filtro += " AND DT_SERVICO = '" + formatadata(datafim) + "'";
			document.getElementById("Xdatafim").style.backgroundColor = "#FFFFEE";
		}
		
	}
	
	//HORA INI
	if (horaini.length >0){					
		filtro += " AND HR_INI like '%" + horaini + "%'";
		document.getElementById("tx_hrini").style.backgroundColor = "#FFFFEE";
	}
	
	//HORA FIM
	if (horafim.length >0){					
		filtro += " AND HR_FIM like '%" + horafim + "%'";
		document.getElementById("tx_hrfim").style.backgroundColor = "#FFFFEE";
	}
	
	//usuario
	if (usuario.length >0){					
		filtro += " AND ID_USUARIO = " + usuario;
		document.getElementById("sl_usuarios").style.backgroundColor = "#FFFFEE";
	}
	
	//supervisao
	if (supervisao.length >0){					
		filtro += " AND ID_SUPERVISAO = " + supervisao;
		document.getElementById("sl_supervisoes").style.backgroundColor = "#FFFFEE";
	}
	
	//tipo_servico
	if (tipo_servico.length >0){					
		filtro += " AND ID_TIPO_SERVICO = " + tipo_servico;
		document.getElementById("sl_tipo_servico").style.backgroundColor = "#FFFFEE";
	}
	
	//ativo
	if (ativo.length >0){					
		filtro += " AND ID_ATIVO = " + ativo;
		document.getElementById("sl_ativo").style.backgroundColor = "#FFFFEE";
	}
	
	//sistema
	if (sistema.length >0){					
		filtro += " AND ID_SISTEMA = " + sistema;
		document.getElementById("sl_sistema").style.backgroundColor = "#FFFFEE";
	}
	
	//local
	if (local.length >0){					
		filtro += " AND ID_LOCAL = " + local;
		document.getElementById("sl_local").style.backgroundColor = "#FFFFEE";
	}
	
	//turma
	if (turma.length >0){					
		filtro += " AND ID_TURMA = " + turma;
		document.getElementById("sl_turma").style.backgroundColor = "#FFFFEE";
	}
	
	//status
	if (status.length >0){					
		filtro += " AND ID_STATUS = " + status;
		document.getElementById("sl_status").style.backgroundColor = "#FFFFEE";
	}
	
	//equipamento
	if (equipamento.length >0){					
		filtro += " AND ID_EQUIPAMENTO = " + equipamento;
		document.getElementById("sl_equipamento").style.backgroundColor = "#FFFFEE";
	}
	
	//tag
	if (tag.length >0){					
		filtro += " AND DS_TAG = '" + tag +"'";
		document.getElementById("sl_tag").style.backgroundColor = "#FFFFEE";
	}
	
	//sn
	if (sn.length >0){					
		filtro += " AND DS_SN = '" + sn +"'";
		document.getElementById("sl_sn").style.backgroundColor = "#FFFFEE";
	}
	
	//prateleira
	if (prateleira.length >0){					
		filtro += " AND DS_PRATELEIRA = '" + prateleira +"'";
		document.getElementById("sl_prateleira").style.backgroundColor = "#FFFFEE";
	}
	
	//om
	if (om.length >0){					
		filtro += " AND DS_OM = '" + om +"'";
		document.getElementById("sl_om").style.backgroundColor = "#FFFFEE";
	}
	
	//apropriado
	if (apropriado.length >0){					
		filtro += " AND BL_APROPRIADO = " + apropriado;
		document.getElementById("sl_apropriado").style.backgroundColor = "#FFFFEE";
	}
	
	//registro
	if (registro.length >0){					
		filtro += " AND BL_ATIVO = " + registro;
		document.getElementById("sl_registro").style.backgroundColor = "#FFFFEE";
	}
	
	//alert (filtro);
	table.ajax.url("ajax_servicos.php?w=" + filtro).load();	
}		
			
			
			
			
function preencheselects(){							
	var json = table.ajax.json();				
	
	//usuarios									
	var arrusuarionome = [];
	var arrusuarioid = [];
	for(i = 0; i< json.usuario.length; i++){    
		if(arrusuarionome.indexOf(json.usuario[i].NOME) === -1){
			arrusuarionome.push(json.usuario[i].NOME); 
			arrusuarioid.push(json.usuario[i].ID);						
		}        
	}
	$('#sl_usuarios').html('');
	$('#sl_usuarios').append($('<option>').text(" ").attr('value', ""));				
	for(i = 0; i< arrusuarionome.length; i++){    					    
		$('#sl_usuarios').append($('<option>').text(arrusuarionome[i]).attr('value', arrusuarioid[i]));
	}				
	
	
	//supervisoes				
	var arrsupervisaonome = [];
	var arrsupervisaoid = [];
	for(i = 0; i< json.supervisao.length; i++){    
		if(arrsupervisaonome.indexOf(json.supervisao[i].NOME) === -1){
			arrsupervisaonome.push(json.supervisao[i].NOME);   
			arrsupervisaoid.push(json.supervisao[i].ID); 						
		}        
	}
	var str = "";
	$('#sl_supervisoes').html('');
	$('#sl_supervisoes').append($('<option>').text(" ").attr('value', ""));
	for(i = 0; i< arrsupervisaonome.length; i++){    					     
		if(str.indexOf(arrsupervisaonome[i]) <0){
			str += arrsupervisaonome[i] + " ";   
			$('#sl_supervisoes').append($('<option>').text(arrsupervisaonome[i]).attr('value', arrsupervisaoid[i]));
		}					
	}	
	
	
	//tipo Serviço				
	var arrtiposervicods = [];
	var arrtiposervicoid = [];
	for(i = 0; i< json.tipo_servico.length; i++){    
		if(arrtiposervicods.indexOf(json.tipo_servico[i]) === -1){
			arrtiposervicods.push(json.tipo_servico[i].DS);   
			arrtiposervicoid.push(json.tipo_servico[i].ID);						
		}        
	}
	var str = "";
	$('#sl_tipo_servico').html('');
	$('#sl_tipo_servico').append($('<option>').text(" ").attr('value', ""));
	for(i = 0; i< arrtiposervicods.length; i++){    					     
		if(str.indexOf(arrtiposervicods[i]) <0){
			str += arrtiposervicods[i] + " ";   
			$('#sl_tipo_servico').append($('<option>').text(arrtiposervicods[i]).attr('value', arrtiposervicoid[i]));
		}					
	}
	
	
	//Ativo				
	var arrativods = [];
	var arrativoid = [];
	for(i = 0; i< json.ativo.length; i++){    
		if(arrativods.indexOf(json.ativo[i]) === -1){
			arrativods.push(json.ativo[i].DS); 
			arrativoid.push(json.ativo[i].ID); 						
		}        
	}
	var str = "";
	$('#sl_ativo').html('');
	$('#sl_ativo').append($('<option>').text(" ").attr('value', ""));
	for(i = 0; i< arrativods.length; i++){    					     
		if(str.indexOf(arrativods[i]) <0){
			str += arrativods[i] + " ";   
			$('#sl_ativo').append($('<option>').text(arrativods[i]).attr('value', arrativoid[i]));
		}					
	}
	
	
	//Sistema				
	var arrsistemads = [];
	var arrsistemaid = [];
	for(i = 0; i< json.sistema.length; i++){    
		if(arrsistemads.indexOf(json.sistema[i]) === -1){
			arrsistemads.push(json.sistema[i].DS);  
			arrsistemaid.push(json.sistema[i].ID);
		}        
	}
	var str = "";
	$('#sl_sistema').html('');
	$('#sl_sistema').append($('<option>').text(" ").attr('value', ""));
	for(i = 0; i< arrsistemads.length; i++){    					     
		if(str.indexOf(arrsistemads[i]) <0){
			str += arrsistemads[i] + " ";   
			$('#sl_sistema').append($('<option>').text(arrsistemads[i]).attr('value', arrsistemaid[i]));
		}					
	}
	
	
	//local				
	var arrlocalds = [];
	var arrlocalid = [];
	for(i = 0; i< json.local.length; i++){    
		if(arrlocalds.indexOf(json.local[i]) === -1){
			arrlocalds.push(json.local[i].DS); 
			arrlocalid.push(json.local[i].ID);						
		}        
	}
	var str = "";
	$('#sl_local').html('');
	$('#sl_local').append($('<option>').text(" ").attr('value', ""));
	for(i = 0; i< arrlocalds.length; i++){    					     
		if(str.indexOf(arrlocalds[i]) <0){
			str += arrlocalds[i] + " ";   
			$('#sl_local').append($('<option>').text(arrlocalds[i]).attr('value', arrlocalid[i]));
		}					
	}
	
	
	//turma				
	var arrturmads = [];
	var arrturmaid = [];
	for(i = 0; i< json.turma.length; i++){    
		if(arrturmads.indexOf(json.turma[i]) === -1){
			arrturmads.push(json.turma[i].DS);   
			arrturmaid.push(json.turma[i].ID); 						
		}        
	}
	var str = "";
	$('#sl_turma').html('');
	$('#sl_turma').append($('<option>').text(" ").attr('value', ""));
	for(i = 0; i< arrturmads.length; i++){    					     
		if(str.indexOf(arrturmads[i]) <0){
			str += arrturmads[i] + " ";   
			$('#sl_turma').append($('<option>').text(arrturmads[i]).attr('value', arrturmaid[i]));
		}					
	}
	
	
	//status				
	var arrstatusds = [];
	var arrstatusid = [];
	for(i = 0; i< json.status.length; i++){    
		if(arrstatusds.indexOf(json.status[i]) === -1){
			arrstatusds.push(json.status[i].DS);   
			arrstatusid.push(json.status[i].ID);						
		}        
	}
	var str = "";
	$('#sl_status').html('');
	$('#sl_status').append($('<option>').text(" ").attr('value', ""));
	for(i = 0; i< arrstatusds.length; i++){    					     
		if(str.indexOf(arrstatusds[i]) <0){
			str += arrstatusds[i] + " ";   
			$('#sl_status').append($('<option>').text(arrstatusds[i]).attr('value', arrstatusid[i]));
		}					
	}
	
	
	//equipamento				
	var arrequipamentods = [];		
	var arrequipamentoid = [];					
	for(i = 0; i< json.equipamento.length; i++){    
		if(arrequipamentods.indexOf(json.equipamento[i]) === -1){
			arrequipamentods.push(json.equipamento[i].DS);     
			arrequipamentoid.push(json.equipamento[i].ID);  						
		}        
	}
	var str = "";
	$('#sl_equipamento').html('');
	$('#sl_equipamento').append($('<option>').text(" ").attr('value', ""));
	for(i = 0; i< arrequipamentods.length; i++){    					     
		if(str.indexOf(arrequipamentods[i]) <0){
			str += arrequipamentods[i] + " ";   
			$('#sl_equipamento').append($('<option>').text(arrequipamentods[i]).attr('value', arrequipamentoid[i]));
		}					
	}
	
	//tag				
	var arrtag = [];
	for(i = 0; i< json.tag.length; i++){    
		if(arrtag.indexOf(json.tag[i]) === -1){
			arrtag.push(json.tag[i]);        
		}        
	}
	var str = "";
	$('#sl_tag').html('');
	$('#sl_tag').append($('<option>').text(" ").attr('value', ""));
	for(i = 0; i< arrtag.length; i++){    					     
		if(str.indexOf(arrtag[i]) <0){
			str += arrtag[i] + " ";   
			$('#sl_tag').append($('<option>').text(arrtag[i]).attr('value', arrtag[i]));
		}					
	}
	
	
	//SN				
	var arrsn = [];
	for(i = 0; i< json.sn.length; i++){    
		if(arrsn.indexOf(json.sn[i]) === -1){
			arrsn.push(json.sn[i]);        
		}        
	}
	var str = "";
	$('#sl_sn').html('');
	$('#sl_sn').append($('<option>').text(" ").attr('value', ""));
	for(i = 0; i< arrsn.length; i++){    					     
		if(str.indexOf(arrsn[i]) <0){
			str += arrsn[i] + " ";   
			$('#sl_sn').append($('<option>').text(arrsn[i]).attr('value', arrsn[i]));
		}					
	}
	
	
	//tag				
	var arrprateleira = [];
	for(i = 0; i< json.prateleira.length; i++){    
		if(arrprateleira.indexOf(json.prateleira[i]) === -1){
			arrprateleira.push(json.prateleira[i]);        
		}        
	}
	var str = "";
	$('#sl_prateleira').html('');
	$('#sl_prateleira').append($('<option>').text(" ").attr('value', ""));
	for(i = 0; i< arrprateleira.length; i++){    					     
		if(str.indexOf(arrprateleira[i]) <0){
			str += arrprateleira[i] + " ";   
			$('#sl_prateleira').append($('<option>').text(arrprateleira[i]).attr('value', arrprateleira[i]));
		}					
	}
	
	
	//OM				
	var arrom = [];
	for(i = 0; i< json.om.length; i++){    
		if(arrom.indexOf(json.om[i]) === -1){
			arrom.push(json.om[i]);        
		}        
	}
	var str = "";
	$('#sl_om').html('');
	$('#sl_om').append($('<option>').text(" ").attr('value', ""));
	for(i = 0; i< arrom.length; i++){    					     
		if(str.indexOf(arrom[i]) <0){
			str += arrom[i] + " ";   
			$('#sl_om').append($('<option>').text(arrom[i]).attr('value', arrom[i]));
		}					
	}
	
	loadsetfiltros();
}

function deletarow(){
	//$('#button').click( function () {
		table.row('.selected').remove().draw( false );
	//} );
}

function limpafiltros(){
	document.getElementById("Xdataini").value = "" ;
	document.getElementById("Xdataini").style.backgroundColor = "#FFFFFF" ;
	document.getElementById("Xdatafim").value = "" ;
	document.getElementById("Xdatafim").style.backgroundColor = "#FFFFFF" ;
	document.getElementById("tx_hrini").value = "" ;
	document.getElementById("tx_hrini").style.backgroundColor = "#FFFFFF" ;
	document.getElementById("tx_hrfim").value = ""	;			
	document.getElementById("tx_hrfim").style.backgroundColor = "#FFFFFF" ;
	document.getElementById("sl_usuarios").value = ""	;
	document.getElementById("sl_usuarios").style.backgroundColor = "#FFFFFF" ;
	document.getElementById("sl_supervisoes").value = ""	;
	document.getElementById("sl_supervisoes").style.backgroundColor = "#FFFFFF" ;
	document.getElementById("sl_tipo_servico").value = ""	;
	document.getElementById("sl_tipo_servico").style.backgroundColor = "#FFFFFF" ;
	document.getElementById("sl_ativo").value = ""	;
	document.getElementById("sl_ativo").style.backgroundColor = "#FFFFFF" ;
	document.getElementById("sl_sistema").value = ""	;
	document.getElementById("sl_sistema").style.backgroundColor = "#FFFFFF" ;
	document.getElementById("sl_local").value = ""	;
	document.getElementById("sl_local").style.backgroundColor = "#FFFFFF" ;
	document.getElementById("sl_turma").value = ""	;
	document.getElementById("sl_turma").style.backgroundColor = "#FFFFFF" ;
	document.getElementById("sl_status").value = ""	;
	document.getElementById("sl_status").style.backgroundColor = "#FFFFFF" ;
	document.getElementById("sl_equipamento").value = ""	;
	document.getElementById("sl_equipamento").style.backgroundColor = "#FFFFFF" ;
	document.getElementById("sl_tag").value = ""	;
	document.getElementById("sl_tag").style.backgroundColor = "#FFFFFF" ;
	document.getElementById("sl_sn").value = ""	;
	document.getElementById("sl_sn").style.backgroundColor = "#FFFFFF" ;
	document.getElementById("sl_prateleira").value = ""	;
	document.getElementById("sl_prateleira").style.backgroundColor = "#FFFFFF" ;
	document.getElementById("sl_om").value = ""	;
	document.getElementById("sl_om").style.backgroundColor = "#FFFFFF" ;
	document.getElementById("sl_apropriado").value = ""	;
	document.getElementById("sl_apropriado").style.backgroundColor = "#FFFFFF" ;
	document.getElementById("sl_registro").value = ""	;
	document.getElementById("sl_registro").style.backgroundColor = "#FFFFFF" ;
	
	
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