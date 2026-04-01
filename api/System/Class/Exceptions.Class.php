<?php
class Exceptions{
    private $ErrorMessage = "";
    private $Error_Code = 0;
    public function __construct(string $Error, int $Error_Code = 0){
        $this->ErrorMessage = $Error;
        $this->Error_Code = $Error_Code;
    }
    public function getMessage(){
        return $this->ErrorMessage;
    }
    public function getCode(){
        return $this->Error_Code;
    }
    public static function Error_Log(string $Error, int $Error_Code = 0, MethodBase $m = null){
        // $Connection = new SqlServerConnection(SQL_SYS_PREDITIVA, SQL_SYS_PREDITIVA_INFO);
        // $Connection->OpenConnection();

        $DateHour = date("Y-m-d__H-i-s");
        $Date_Hour = date("d/m/Y H:i:s");
        $Header = "Ip Address: \t" . $_SERVER['REMOTE_ADDR'] . "\r\n";
        if($m != null)
            $Header .= "Origin: {$m->Module}\r\n";
        $Header .= "Browser: \t" . $_SERVER['HTTP_USER_AGENT'] . "\r\n";
        $Header .= "Datetime: \t" . $Date_Hour . "\r\n";
        if($Error_Code != 0)
            $Header .= "Error code: \t". $Error_Code ."\r\n";
        $Content = "Error: \t\t" . $Error . "\r\n";
        $EndContent = $Header . $Content;
        try{
            if(!is_dir(ERROR_PATH))
                mkdir(ERROR_PATH);
            $File = ERROR_PATH . "Log__$DateHour.log";
            $fp = fopen($File, "wb");
            fwrite($fp, $EndContent);
            if($fp){
                $Query = "EXEC SP_LOG_CREATOR @LOG_TYPE = 'System',
                @LOG_FILE_LOCATION = '".str_replace("\\", "\\\\", realpath($File))."',
                @LOG_LOG_INFO = '$Header'";
                // $Connection->ExecuteQuery($Query);
            }
            fclose($fp);
        }
        catch(\Exception $ex){
            $Header .= "PHP Exception: \t".$ex->getMessage(). "\r\n";
            $Header .= "PHP Code: \t".$ex->getCode(). "\r\n";
            $Header .= "PHP File: \t".$ex->getFile(). "\r\n";
            $Header .= "PHP Trace: \t".$ex->getTraceAsString(). "\r\n";
            $EndContent = $Header . $Content."\r\n************************* ATENÇÃO *******************************\r\nTroque as aspas por aspas simples para testar a SQL";
            $EndContent = str_replace("'", "\"", $EndContent);
            // $Connection->ExecuteQuery("EXEC SP_LOG_CREATOR @LOG_TYPE = 'File System',
            //                                                      @LOG_FILE_LOCATION = NULL,
            //                                                      @LOG_LOG_INFO = '$EndContent'");
        }
    }
}
?>