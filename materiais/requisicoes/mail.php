<html>
<head>
<title>Requisição de materiais</title>
</head>
<body>

<?php

//Estrutura para funcionamento: Receber variaveis: opcao, req, soli e codigo
function mandaemail($opcao, $req, $soli, $codigo, $texto){
	include($_SERVER['DOCUMENT_ROOT'].'/lib/phpmailer/class.phpmailer.php');
	include($_SERVER['DOCUMENT_ROOT'].'/classes/conexao.php'); 	
	
	//impede envio de mais de um e-mail da mesma requisicao
	session_start();
	if (isset($_SESSION['requisicao_email']) and strlen($_SESSION['requisicao_email'])> 0){
		//checa se a a requisicao atual é igual a já enviada;
		if ($_SESSION['requisicao_email'] == $codigo) return;
	} 
	$_SESSION['requisicao_email'] = $codigo;
	
	//Consulta ds_requisicao
	mysqli_select_db($con, 'MATERIAIS');
	$sql = "SELECT DS_REQUISICAO FROM TBL_REQUISICOES WHERE ID_REQUISICAO = $codigo";
	$query = mysqli_query($con, $sql);
	$row = mysqli_fetch_assoc($query);
	$ds_requisicao = $row['DS_REQUISICAO'];
	
	//configura timezone
	date_default_timezone_set('America/Toronto');	

	//configura idioma
	header('Content-Type:text/html;charset=utf-8');
	
	//Nome do sistema
	$sistema = "SGM Requisição de materiais";
	
	mysqli_select_db($con, 'USUARIOS');
	$query_user = 'select 
		(SELECT NM_USUARIO FROM TBL_USUARIOS WHERE ID_USUARIO = '.$req.')NM_REQUISITANTE,
		(SELECT CD_MATRICULA FROM TBL_USUARIOS WHERE ID_USUARIO = '.$req.')MAT_REQUISITANTE,
		(SELECT DS_EMAIL FROM TBL_USUARIOS WHERE ID_USUARIO = '.$req.')EMAIL_REQUISITANTE, 		
		(SELECT NM_USUARIO FROM TBL_USUARIOS WHERE ID_USUARIO = '.$soli.')NM_SOLICITANTE,
		(SELECT CD_MATRICULA FROM TBL_USUARIOS WHERE ID_USUARIO = '.$soli.')MAT_SOLICITANTE,
		(SELECT DS_EMAIL FROM TBL_USUARIOS WHERE ID_USUARIO = '.$soli.')EMAIL_SOLICITANTE
		FROM TBL_USUARIOS';		
	$user = mysqli_query($con, $query_user) or die(mysqli_error());
	$row_user = mysqli_fetch_assoc($user);
		
	//opcao1 = email de solicitação criada
	//opcao2 = email resposta ao solicitante (alteracoes necessarias que ele precisa fazer)
	//opcao3 = resposta do solicitante quanto as modificações que requisitante pediu no status 
	//opcao4 = email para solicitante, de acompanhamento de mudanças na requisição pelo requisitante	
	//opcao5 = email para responsável TTM
	
	//opcao1 = email de solicitação criada
	if($opcao==1){		
		$mensagem = 'Uma nova requisição foi solicitada no SGM.<br><br>
		Requisição: '.$codigo.' '.$ds_requisicao.'<br>
		Acesse pelo SGM: http://tovm/sgm/materiais/requisicoes/</a><br><br>
		<b>Solicitante</b><br>'
		.$row_user['MAT_SOLICITANTE']. ' - ' .$row_user['NM_SOLICITANTE'];
		$nome = $row_user['NM_REQUISITANTE'];		//destinatario
		$email = $row_user['EMAIL_REQUISITANTE'];	//destinatario			
	}
	
	//opcao2 = email resposta ao solicitante (alteracoes necessarias que ele precisa fazer)
	if($opcao==2){		
		$mensagem = 'O requisitante do material que você solicitou identificou algum problema.<br>
		Por favor acesse o registro através do link abaixo e analise o campo "OBSERVAÇÕES".<br><br>
		<b>Requisição:</b> '.$codigo.' '.$ds_requisicao.'<br><br>		
		<b>Alterações efetuadas:</b> '.$texto.'<br><br>
		Acesse pelo SGM: http://tovm/sgm/materiais/requisicoes/</a><br>		
		<b>Ou entre em contato direto com seu requisitante:</b> '
		.$row_user['MAT_REQUISITANTE']. ' - ' .$row_user['NM_REQUISITANTE'];
		$nome = $row_user['NM_SOLICITANTE'];		//destinatario
		$email = $row_user['EMAIL_SOLICITANTE'];	//destinatario	
	}
	
	//opcao3 = resposta do solicitante quanto as modificações que requisitante pediu no status 
	if($opcao==3){		
		$mensagem = 'O solicitante do material a seguir efetuou as alterações que você solicitou.<br>
		Verifique se está de acordo com as observações que você fez.<br><br>
		<b>Requisição:</b> '.$codigo.' '.$ds_requisicao.'<br>
		Acesse pelo SGM: http://tovm/sgm/materiais/requisicoes/</a><br><br>
		<b>Solicitante:</b><br>'
		.$row_user['MAT_SOLICITANTE']. ' - ' .$row_user['NM_SOLICITANTE'] .'<br><br>
		<b>Alterações efetuadas:</b> '.$texto;
		$nome = $row_user['NM_REQUISITANTE'];		//destinatario
		$email = $row_user['EMAIL_REQUISITANTE'];	//destinatario	
	}
	
	//opcao4 = email para solicitante, de acompanhamento de mudanças na requisição pelo requisitante
	if($opcao==4){		
		$mensagem = 'O requisitante atualizou uma de suas requisições.<br><br>
		<b>Requisição:</b> '.$codigo.' '.$ds_requisicao.'<br>
		Acesse pelo SGM: http://tovm/sgm/materiais/requisicoes/</a><br><br>
		<b>Requisitante:</b><br>'
		.$row_user['MAT_REQUISITANTE']. ' - ' .$row_user['NM_REQUISITANTE']. '<br><br><b>Alterações efetuadas:</b> '.$texto;
		$nome = $row_user['NM_SOLICITANTE'];		//destinatario
		$email = $row_user['EMAIL_SOLICITANTE'];	//destinatario	
	}
	
	//opcao5 = email para responsável TTM
	if($opcao==5){		
		$mensagem = $texto.
		'<br><br><b>Requisição:</b> '.$codigo.' '.$ds_requisicao.'<br>
		Acesse pelo SGM: http://tovm/sgm/materiais/requisicoes/</a><br><br>
		<b>Solicitante:</b> '.$row_user['MAT_SOLICITANTE']. ' - ' .$row_user['NM_SOLICITANTE'];		
		$nome = $row_user['NM_REQUISITANTE'];		//destinatario
		$email = $row_user['EMAIL_REQUISITANTE'];	//destinatario			
	}

	
	$mail = new PHPMailer();
	$body = utf8_decode('
	<html>
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
	</head>
	<body>
		Olá '.$nome.',
		<br><br>'
		.$mensagem.		
		'<br><br><br>
		Para dúvidas ou sugestões envie um e-mail para "Suporte.Tovm@Vale.com".
		<br><br>
		Att.<br>
		<strong>Tecnologia Operacional</strong>
	</body>
	</html>
	');
	echo $body;

	$mail->IsSMTP(); // telling the class to use SMTP
	$mail->Host       = "mail.yourdomain.com"; 	// SMTP server
	$mail->SMTPDebug  = 0;                     	// enables SMTP debug information (for testing)
	$mail->SMTPAuth   = true;                  	// enable SMTP authentication
	$mail->Host       = "172.26.102.30"; 		// sets the SMTP server
	$mail->Port       = 25;                    	// set the SMTP port for the GMAIL server
	$mail->Username   = "yourname@yourdomain"; 	// SMTP account username
	$mail->Password   = "yourpassword";        	// SMTP account password

	$mail->SetFrom('Suporte.Tovm@Vale.com', utf8_decode($sistema));
	$mail->AddReplyTo('Suporte.Tovm@Vale.com', utf8_decode($sistema));
	$mail->Subject    = utf8_decode("Requisição de materiais");
	$mail->AltBody    = "Caso tenha dificuldade em visualizar, envie um e-mail para 'Suporte.Tovm@Vale.com'."; // optional, comment out and test
	$mail->MsgHTML($body);
	$address = $email;
	$mail->AddAddress($address, "Usuário");
	$mail->AddAttachment(""); // attachment
	$mail->AddAttachment(""); // attachment
	
	if(!$mail->Send()) {
		return "erro ". $mail->ErrorInfo;			
	}else{
		return "sucesso";			
	}		
}
?>

</body>
</html>
