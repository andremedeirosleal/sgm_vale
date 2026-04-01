<?php
class WebService{
    private $Command = null;
    /**
     * @var Callback $Callback
     */
    private $Callback = null;
    /**
     * @var SqlServerConnection $Connection
     */
    // private $Connection = null;
    /**
     * @var MySqlConnection $Connection
     */
    private $Connection = null;
    public function __construct(string $Command)
    {
        $this->Command = $Command;
        // $this->Connection = new SqlServerConnection(SQL_SATH_SERVER, SQL_SATH_INFO);
        // $this->Connection->OpenConnection();
        $this->Connection = new MySqlConnection("GERAL",MYSQL_LOCAL_HOST, MYSQL_LOCAL_USER, MYSQL_LOCAL_PASS, MYSQL_LOCAL_PORT);
        $this->Connection->OpenConnection();
    }
    public function Request(){
        $Resp = null;
        $Query = "SELECT * FROM TBL_API_COMANDOS WHERE CMD_DESCRIPTION='{$this->Command}'";
        $Query = $this->Connection->ExecuteQuery($Query);
        $Object = $this->Connection->Fetch_Object();
        foreach($Object as $Temp){
            $Class = new $Temp->CMD_PHP_CLASS();
            $Paramns = null;
            if($Temp->CMD_ADDITIONAL_COMMANDS != NULL)
                eval($Temp->CMD_ADDITIONAL_COMMANDS);
            $Function = array($Class, $Temp->CMD_PHP_FUNCTION);
            eval($Temp->CMD_PARAMNS);
            //Mapear Post
            if (isset($_POST) && count($_POST) > 0 && $Temp->CMD_PHP_OBJECT != null) 
                $Class->{$Temp->CMD_LOCAL_VAR_NAME} = $this->Map($_POST, new $Temp->CMD_PHP_OBJECT());
            else if(isset($_GET) && count($_GET) > 0 && $Temp->CMD_PHP_OBJECT != null)
                $Class->{$Temp->CMD_LOCAL_VAR_NAME} = $this->Map($_GET, new $Temp->CMD_PHP_OBJECT());
            else if($Temp->CMD_PHP_OBJECT != null && $Temp->CMD_LOCAL_VAR_NAME != null)
                $Class->{$Temp->CMD_LOCAL_VAR_NAME} = new $Temp->CMD_PHP_OBJECT();
            $this->Callback = new Callback($Function, array($Paramns));
            $Resp = $this->Callback->run();
        }
        return $Resp;
    }
    private function Map(array $object, $Class){
        $Properties = get_object_vars($Class);
        foreach($object as $ObjKey => $ObjValue){
            foreach($Properties as $Key => $Type){
                if(class_exists($Type)) $this->Map((array)$Key, new $Type());
                if(strtolower($ObjKey) == strtolower($Key))
                    $Class->{$Key} = $ObjValue;
            }
        }
        return $Class;
    }
    public function __destruct(){
        $this->Connection->CloseConnection();
    }
}
?>