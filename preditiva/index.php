<?php 
	header('Content-Type:text/html;charset=utf-8');					//Configuração de idioma

	session_start();

	include($_SERVER['DOCUMENT_ROOT']."/sgm/menu.php");	
	$_SESSION['caller'] = "/sgm/preditiva/index.php";	
	checalogin();
	
	//faz conexão com banco SQL Server
    class Conexao {
        private static $connection;
       
        private function __construct(){}
        public static function getConnection() {
       
            $pdoConfig  = "sqlsrv:Server=172.26.102.26;Database=MovimentacaoMCH_DEV";
                
            try {
                if(!isset($connection)){
                    $connection =  new PDO($pdoConfig, 'MovimentacaoMCH', 'MovimentacaoMCH');
                    $connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                }
                return $connection;
            } catch (PDOException $e) {
                $mensagem .= "Erro: " . $e->getMessage();
                throw new Exception($mensagem);
            }
        }
    }
    try{
        $Conexao = Conexao::getConnection();
    }catch(Exception $e){
        echo $e->getMessage();
        exit;
    }
	
	//Grava em uma variavel de sessao os ids dos eventos da maquina chave (usado para próximo e para anterior)
    if (!isset($_SESSION['idsEventos'])) {
        $stmt = $Conexao->query("SELECT ID_EVENTO FROM TBL_EVENTOS "); //Limitar a consulta por periodo ou por maquina de chave (WHERE CD_ATIVO_SAP/DT_HR_EVENTO)
        $_SESSION['idsEventos'] = $stmt->fetchAll();
        $_SESSION['numRegistros'] = $stmt->rowCount();
        $_SESSION['ponteiroEvento'] = 0;
    }else {
        
		//faz leitura da variavel ev e movimenta o ponteiro
		if (isset($_GET['ev']) && strlen($_GET['ev']) > 0){ 
            $_SESSION['ponteiroEvento'] = $_GET['ev'];
        } 
        if($_SESSION['ponteiroEvento'] < 0){
            $_SESSION['ponteiroEvento'] = $_SESSION['numRegistros']-1;
        }
        elseif($_SESSION['ponteiroEvento'] >= $_SESSION['numRegistros']) {
            $_SESSION['ponteiroEvento'] = 0;
        }
    }
	
	
    //Query que carrega os dados gerais do evento
    $evento = $Conexao->query("SELECT * FROM TBL_EVENTOS WHERE ID_EVENTO = ".$_SESSION['idsEventos'][$_SESSION['ponteiroEvento']]["ID_EVENTO"])->fetchAll();

    //$evento = $Conexao->query("SELECT * FROM TBL_EVENTOS WHERE ID_EVENTO = ".$idsEventos[$iteradorEvento][0])->fetchAll();

    /*Traz todos sintomas ordenados do maior para o menor*/
    $query = $Conexao->query("SELECT * FROM TBL_SINTOMAS ORDER BY 1 DESC");
    $sintomas = $query->fetchAll();

    /*Traz todos pontos do grafico daquele evento*/
    $stringQuery = "SELECT * FROM TBL_GRAFICOS_EVENTOS WHERE ID_EVENTO = ".$evento[0]["ID_EVENTO"];
    $query = $Conexao->query($stringQuery);
    $grafEvent   = $query->fetchAll();
    /*$linhaCrua = $grafEvent[0]["BLOB_GRAFICO"];                   //Linha completa
    $linhaFormatada = str_replace('', '', $linhaCrua);  //Tira caracteres especiais  
    $linhaSingular = explode ('', $linhaFormatada);           //Quebra a linha
    $linhaFinal = str_replace(',', '.', $linhaSingular);            //Muda os pontos pra virgula
    Resumido na linha abaixo
    */
    $linhaFinal = str_replace(',', '.', explode ('', str_replace('', '', $grafEvent[0]["BLOB_GRAFICO"])));
    
    //Verificaçao dos valores
    /*for ($i=1; $i < sizeof($linhaFinal); $i++) { 
        echo $linhaFinal[$i]." - ".($i-1)."<br>";
    }*/

    /*Traz o valor agregado dos IDs*/
    $stringQuery = "SELECT ID_SINTOMA_AGR FROM dbo.TBL_GRAFICOS_EVENTOS
                                INNER JOIN dbo.TBL_SINTOMAS_EVENTOS_MAN ON dbo.TBL_SINTOMAS_EVENTOS_MAN.ID_EVENTO = dbo.TBL_GRAFICOS_EVENTOS.ID_EVENTO
                               -- INNER JOIN dbo.TBL_SINTOMAS as s ON s.ID_SINTOMA = dbo.TBL_SINTOMAS_EVENTOS_MAN.ID_SINTOMA
                              WHERE ID_GRAFICOS_EVENTOS = ".$grafEvent[0]["ID_GRAFICOS_EVENTOS"];
    $query = $Conexao->query($stringQuery);
    $sintomaEventoManual = $query->fetchAll();

    /*Traz todos sintomas daquele evento*/
    $stringQuery = "SELECT s.ID_SINTOMA FROM dbo.TBL_GRAFICOS_EVENTOS
                                INNER JOIN dbo.TBL_SINTOMAS_EVENTOS_AUTO ON dbo.TBL_SINTOMAS_EVENTOS_AUTO.ID_EVENTO = dbo.TBL_GRAFICOS_EVENTOS.ID_EVENTO
                                INNER JOIN dbo.TBL_SINTOMAS as s ON s.ID_SINTOMA = dbo.TBL_SINTOMAS_EVENTOS_AUTO.ID_SINTOMA
                              WHERE ID_GRAFICOS_EVENTOS = ".$grafEvent[0]["ID_GRAFICOS_EVENTOS"];
    $query = $Conexao->query($stringQuery);
    $sintomaEventoAutomatico = $query->fetchAll();
?>

<!DOCTYPE HTML>
    <html>
        <head>
            <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
            <meta name="viewport" content="width=device-width, initial-scale=1">
            <title>Máquinas de chave</title>

            <style type="text/css">
            #container {
                max-width: 800px;
                min-width: 380px;
                height: 400px;
                margin: 1em auto;
            }

            #container2 {
                min-width: 310px;
                max-width: 800px;
                height: 400px;
                margin: 0 auto
            }
            </style>
        </head>
        <body>
    <script src="code/highcharts.js"></script>
    <script src="code/modules/annotations.js"></script>
    <script src="code/modules/exporting.js"></script>
    <script src="code/modules/export-data.js"></script>
    <script src="/../lib/js/jquery-3.2.1.min.js"></script>

        <table border="2" align="center">
            <thead>
                <tr>
                    <th align="center" colspan="2">
                        <!-- Cabecalho -->
                        <?php 
                            echo "<button onclick='setID_SUPERVISAO(".($_SESSION['ponteiroEvento']-1).")'>Anterior</button>";
                            echo "&nbsp&nbsp".$evento[0]["CD_ATIVO_SAP"]." - ".$evento[0]["ID_EVENTO"]."&nbsp&nbsp/&nbsp&nbsp".$evento[0]["DT_HR_EVENTO"]."&nbsp&nbsp";
                            echo "<button onclick='setID_SUPERVISAO(".($_SESSION['ponteiroEvento']+1).")'>Proximo</button>";
                         ?>
                </th>
                </tr>
            </thead>
            <tbody>
                <div id="main">
                    <tr>
                        <td id="checkbox" style="height: 400px; min-width: 380px">
                            <!-- Formulario -->
                            <form>
                                <table>
                                    <thead>
                                        <tr>
                                            <th></th>
                                            <th>Manual</th>
                                            <th>Automatico</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                            /*Sintomas daquela movimentacao*/
                                            if(($sintomaEventoManual[0][0] != NULL) /*&& ($sintomaEventoAutomatico[0][0] != NULL)*/){
                                                $restoSintomaMan = $sintomaEventoManual[0][0];
                                                $restoSintomaAuto = $sintomaEventoAutomatico[0][0];
                                                for($i=0; $i < sizeof($sintomas); $i++){
                                                    $flagManual = '';
                                                    $flagAutomatico = '';
                                                    $potenciaID = pow(2,$sintomas[$i]["ID_SINTOMA"]);       //Maluquice do Pedro Mariani

                                                    if($restoSintomaMan >= $potenciaID) {
                                                        $restoSintomaMan = $restoSintomaMan - $potenciaID;
                                                        $flagManual = 'checked';
                                                    
                                                    }
                                                    if($restoSintomaAuto >= $potenciaID){
                                                        $restoSintomaAuto = $restoSintomaAuto - $potenciaID;
                                                        $flagAutomatico = 'checked';
                                                    }

                                                    echo "<tr><td>".$sintomas[$i]["DS_SINTOMA_PROBLEMA"]."</td>";
                                                    echo "<td align='center'><input type='checkbox' id='".$sintomas[$i]["ID_SINTOMA"]."' value='sintomaMan".$sintomas[$i]["ID_SINTOMA"]."' ".$flagManual."></td>";
                                                    echo "<td align='center'><input type='checkbox' id='".$sintomas[$i]["ID_SINTOMA"]."' value='sintomaAut".$sintomas[$i]["ID_SINTOMA"]."' disabled ".$flagAutomatico."></td></tr>";
                                                }
                                            }
                                        ?>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="2">
                                                <?php
                                                    echo "<button onclick='salvarEvento('".$evento[0]["ID_EVENTO"]."'')>Salvar</button>";
                                                ?>
                                            </td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </form>
                            <!-- Fim do formulario -->
                        </td>
                        <td>
                            <!--Primeiro grafico-->
                            <div id="container" style="height: 400px; min-width: 800px"></div>
                        </td>
                    </tr>
                    <tr>
                        <td valign="middle" id="info" style="height: 400px; min-width: 380px">
                            <?php
                                /*Exibe os dados da movimentacao*/
                                echo "POS_COM: ".$evento[0]["DS_POS_COM"]."<br>";
                                echo "POS_IND: ".$evento[0]["DS_POS_IND"]."<br>";
                                echo "Fase 1: ".number_format($evento[0]["FL_FASE1_S"], 4, ',','')."<br>";
                                echo "Fase 2: ".number_format($evento[0]["FL_FASE2_S"], 4, ',','')."<br>";
                                echo "Fase 3: ".number_format($evento[0]["FL_FASE3_S"], 4, ',','')."<br>";
                                echo "Fase 3 Max: ".number_format($evento[0]["FL_FASE3_MAXIMO"], 4, ',','')."<br>";
                                echo "Max. Fase 3 MD2: ".number_format($evento[0]["FL_MAX3_MD2"], 4, ',','')."<br>";
                                echo "Valor Maximo: ".number_format($evento[0]["FL_VALOR_MAXIMO"], 4, ',','')."<br>";
                                echo "Evento: ".number_format($evento[0]["FL_EVENTO_S"], 4, ',','')."<br>";
                                echo "Media Frequencia: ";
                                if($evento[0]["FL_MEDIA_FREQ"] > 63 || $evento[0]["FL_MEDIA_FREQ"] < 58)
                                    echo "<b>".number_format($evento[0]["FL_MEDIA_FREQ"], 4, ',','')."</b><br>";
                                else
                                    echo number_format($evento[0]["FL_MEDIA_FREQ"], 4, ',','')."<br>";
                                echo "Coeficiente de Variancia: ".number_format($evento[0]["FL_COEF_VAR_AM"], 4, ',','')."<br>";
                            ?>
                        </td>
                        <td>
                            <!--Segundo grafico-->
                            <div id="container2" style="height: 400px; min-width: 800px"></div>
                        </td>
                    </tr>
                </div>
            </tbody>
        </table>

    <!-- Propriedades do gráfico -->
    <script type="text/javascript">

        /*Dados do grafico de movimentacao*/
        var elevationData = [
            <?php 
                $deltaT=[]; /*Variavel para o grafico de frequencia*/

                /*Os valores estao separados por ; e o tamanho em string de X e Y é variado, por isso é necessario ter-se conhecimento da posiçao dos ;
                    Exemplo de linha: 0.662321;0.0000;12.214529
                O valor entre os ; é ignorado
                */
                for ($i=1; $i < sizeof($linhaFinal); $i++) { /*para cada linha com os valores (X,Y)*/
                    $primeiroPontoVirgula =  strpos($linhaFinal[$i],";");   /*Pega a posicao do primeiro ; para obter o valor de X*/
                    $segundoPontoVirgula =  strrpos($linhaFinal[$i],";") + 1; /*Pega a posicao do segundo ; para obter o valor de Y*/
                    $tamString = strlen($linhaFinal[$i]); /*tamanhho da linha*/
                    if($i==1){ /*Se for o primeiro valor ele grava*/
                        $deltaT[0] = substr($linhaFinal[2], 0, $primeiroPontoVirgula); 
                    }else if ($i+1 != sizeof($linhaFinal)){ /*Para os proximo ele calcula a diferenca*/
                        $deltaT[$i-1] = substr($linhaFinal[$i+1], 0, $primeiroPontoVirgula) - substr($linhaFinal[$i], 0, $primeiroPontoVirgula);  
                    }
                    echo "[".substr($linhaFinal[$i], 0, $primeiroPontoVirgula) . ", " . substr($linhaFinal[$i], $segundoPontoVirgula, $tamString-25) ."],"; /*Preenche X,Y do grafico*/
                }
                echo "[]";
            ?>
        ];

        /*Dados do grafico de frequencia*/
        var dataSegundoGraf = [
            <?php 
                /*Preenche o array com os dados calculados anteriormente*/
                for ($i=0; $i < sizeof($deltaT); $i++) {
                   echo $deltaT[$i];
                   if($i != sizeof($deltaT)-1)
                        echo ",";
                }
            ?>
        ];

        //Grafico de movimentacao
        Highcharts.chart('container', {

            chart: {
                type: 'line',
                zoomType: 'x',
                panning: true,
                panKey: 'shift',
                scrollablePlotArea: {
                    minWidth: 600
                }
            },

            title: {
                text: ''
            },

            subtitle: {
                text: ''
            },

            xAxis: {
                labels: {
                    format: '{value} s'
                },
                minRange: 1,
                title: {
                    text: ''
                }
            },

            yAxis: {
                startOnTick: true,
                endOnTick: true,
                maxPadding: 0.35,
                title: {
                    text: null
                },
                labels: {
                    format: '{value} Arms'
                }
            },

            tooltip: {
                headerFormat: 'X {point.x}<br>',
                pointFormat: 'Y {point.y}',
                shared: true
            },

            legend: {
                enabled: false
            },

            series: [{
                data: elevationData,
                lineColor: Highcharts.getOptions().colors[1],
                color: Highcharts.getOptions().colors[2],
                fillOpacity: 0.5,
                name: '',
                marker: {
                    enabled: false
                },
                threshold: null
            }]

        });

        /*Grafico de frequencia*/
        Highcharts.chart('container2', {

            chart: {
                zoomType: 'x',
                scrollablePlotArea: {
                    minWidth: 800
                }
            },

            title: {
                text: ''
            },

            subtitle: {
                text: ''
            },

            yAxis: {
                title: {
                    text: ''
                }
            },
            legend: {
                layout: 'vertical',
                align: 'right',
                verticalAlign: 'middle'
            },

            plotOptions: {
                series: {
                    label: {
                        connectorAllowed: false
                    },
                    pointStart: 0
                }
            },

            /*Dados do grafico*/
            series: [{
                name: 'Diferenca',
                data: dataSegundoGraf
            }],

            responsive: {
                rules: [{
                    condition: {
                        maxWidth: 800
                    },
                    chartOptions: {
                        legend: {
                            layout: 'horizontal',
                            align: 'center',
                            verticalAlign: 'bottom'
                        }
                    }
                }]
            },

        });

        /*GET para pegar o anterior e o proximo*/
        function setID_SUPERVISAO(id){
			window.location = "testepedro.php?ev="+id;
		   //$.get("testepedro.php", {ev: id});
        }

        /*tentativa mal feita de salvar o form*/
        function salvarEvento(id,){
            $.get("salvaEvento.php", 
                {ev: id,
                 sint: [document.getElementById("sintomaMan1").value, document.getElementById("sintomaMan2").value, document.getElementById("sintomaMan3").value, document.getElementById("sintomaMan4").value, 
                    document.getElementById("sintomaMan5").value, document.getElementById("sintomaMan6").value, document.getElementById("sintomaMan7").value, document.getElementById("sintomaMan8").value, 
                    document.getElementById("sintomaMan9").value, document.getElementById("sintomaMan10").value, document.getElementById("sintomaMan11").value] 
                }
            )
        }

    </script>
</body>