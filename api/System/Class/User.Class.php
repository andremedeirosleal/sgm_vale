<?php
class User extends Globals{
    /**
     * @var SqlServerConnection
     */
    private $Connection = null;
    /**
     * Contém os dados recebidos
     * @var UserInfo
     */
    public $UInfo = null;
    /**
     * @var LDAPAuth
     */
    private $LDAPConnection = null;
    private $Schema = "System";
    public function __construct(){
        $this->Connection = new SqlServerConnection(SQL_SATH_SERVER, SQL_SATH_INFO);
        $this->Connection->OpenConnection();

    }
    private function LDAPOpenConnection(){
        $this->LDAPConnection = new LDAPAuth($this->UInfo->User, $this->UInfo->Password);
        $this->LDAPConnection->OpenConnection();
    }
    public function Login(){
        $this->LDAPOpenConnection();
        if($this->LDAPConnection->isConnected() && $this->LDAPConnection->Authenticate()){
            $UserInfo = $this->LDAPConnection->getUserInfo();
            $UserInfo["Email"] = $this->Connection->toSQLString($UserInfo["Email"]);
            $Query = "EXEC {$this->Schema}.SP_USER_CREATE @USER_NAME  = '{$UserInfo["UserName"]}',
                                          @USER_LOGIN = '{$UserInfo["Login"]}',
                                          @USER_PASS  = '{$this->UInfo->Password}',
                                          @USER_EMAIL = {$UserInfo["Email"]}";
            $this->Connection->ExecuteQuery($Query);
            if(!$this->Connection->error){
                $Query = $this->Connection->ExecuteQuery("EXEC {$this->Schema}.SP_USER_GET @USER_LOGIN = '{$UserInfo["Login"]}'");
                $Result = $this->Connection->Fetch_Array();
                Sessions::addSession($Result[0]);
                return json_encode($Result[0]);
            }
            else
                return $this->Message_Json("Erro!",
                                                "Houve um erro na comunicação com servidor.<BR>
                                                Contate um administrador.<BR><BR>
                                                Código do erro: {$this->Connection->errno}.<BR><BR>
                                                Mensagem do erro: {$this->Connection->error}",1);
        }
        else {
            $Query = "EXEC {$this->Schema}.SP_USER_LOGIN @USER_LOGIN = '{$this->UInfo->User}',
                                         @USER_PASS  = '{$this->UInfo->Password}'";
            $this->Connection->ExecuteQuery($Query);
            if(!$this->Connection->error && $this->Connection->HasRows()){
                $Query = $this->Connection->ExecuteQuery("EXEC {$this->Schema}.SP_USER_GET @USER_LOGIN = '{$this->UInfo->User}'");
                $Result = $this->Connection->Fetch_Array();
                Sessions::addSession($Result[0]);
                return json_encode($Result[0]);
            }
            return $this->Message_Json("Falha na autenticação","Problema na autenticação: verifique usuário e/ou senha. Em caso de erros, comunicar um administrador",1);
        }
    }
    public function HasPermission(string $PAGE_NAME, string $PHP_FUNCTION){
        if(!Sessions::hasSession()) return false;

        $Query = "EXEC {$this->Schema}.SP_USR_HAS_PERMISSION 
        @USER_ID = <USER_ID>,
        @PAGE_NAME = <PAGE_NAME>,
        @PHP_FUNCTION = <PHP_FUNCTION>";

        $this->Connection->AddWithValue($Query, "<USER_ID>", $_SESSION['USER_ID'], 'numeric');
        $this->Connection->AddWithValue($Query, "<PAGE_NAME>", $PAGE_NAME);
        $this->Connection->AddWithValue($Query, "<PHP_FUNCTION>", $PHP_FUNCTION);

        $this->Connection->ExecuteQuery($Query);
        return $this->Connection->HasRows();
    }
    public function Logout(){
        return json_encode(array("End"=> Sessions::endSession(), "EndTime"=> date("Y-m-d H:i")));
    }
    public function SessionInfo(){
        return Sessions::getSession();
    }
    public function __destruct(){
        $this->Connection->CloseConnection();
    }
}
?>