<?php
define("SQL_NUMERIC_VALUE", 'numeric');
define("SQL_STRING_VALUE", 'string');
class SqlServerConnection{

    /**
     * @var sqlsrv_connect
     */
    private $Connection = null;
    /**
     * @var string
     */
    private $Server = null;
    /**
     * @var array
     */
    private $Info = null;
    /**
     * @var sqlsrv_query
     */
    public $Query = null;
    /**
     * @var string
     */
    public $SQL = "";
    /**
     * @var bool
     */
    public $Commit = false;
    /**
     * @var array
     */
    private $DateFormats = array("Date" => "Y-m-d", "Datetime" => "Y-m-d H:i:s");
    /**
     * @var int|null
     */
    private $Num_Rows = null;
    /**
     * @var bool|null
     */
    private $Has_Hows = null;
    /**
     * @var int
     */
    public $errno = null;
    /**
     * @var string
     */
    public $error = null;
    /**
     * @var bool
     */
    public $isProcedure = false;
    /**
     * @var MethodBase
     */
    public $MethodBase = null;
    public $runTime = 0;
    /**
     * Initialize the SQL Server Info
     * @param string $server Server address
     * @param array $info Connection info
     * @return void
     */
    public function __construct(string $server, array $info){
        $this->Server = $server;
        $this->Info = $info;
    }
    /**
     * Open Sql Sever Connection
     * @return void
     */
    public function OpenConnection(){
        $m = MethodBase::GetCurrentMethod();
        try {
            $this->Connection = sqlsrv_connect($this->Server, $this->Info);
            if ($this->Connection == false) $this->ErrorLog(false, $m);
        }
        catch(\Exception $ex){
            Exceptions::Error_Log($ex->getMessage(), $ex->getCode());
        }
    }
    /**
     * Closes Sql Server Connection
     * @return void
     */
    public function CloseConnection(){
        try{
            $this->FreeResult();
            sqlsrv_close($this->Connection);
        }
        catch(\Exception $ex){
            Exceptions::Error_Log($ex->getMessage(), $ex->getCode());
        }
    }
    /**
     * Executes a Sql Command and returns it
     * @param string $Query Sql commands to execute
     * @param array $parameters Sql parameters
     * @return resource|null
     */
    public function ExecuteQuery(string $Query, $parameters = array()){
        $m = MethodBase::GetCurrentMethod();
        try {
            $start = microtime(true);
            if (isNullOrEmpty($Query)) {
                Exceptions::Error_Log("Query can't be empty.");
                $this->runTime = microtime(true) - $start;
                throw new Exception("Query can't be empty", 1);
            }
            if (!$this->Connection) {
                $this->OpenConnection();
            }
            if ($this->Commit) {
                if (sqlsrv_begin_transaction($this->Connection) === false) {
                    $this->runTime = microtime(true) - $start;
                    $this->ErrorLog(false, $m);
                }
            }
            $this->SQL = $Query;
            $this->CheckQueryParams($Query, $parameters);
            $this->Query = sqlsrv_query($this->Connection, $Query, $parameters);
            if ($this->Commit) {
                if ($this->Query) {
                    sqlsrv_commit($this->Connection);
                } else {
                    sqlsrv_rollback($this->Connection);
                    $this->runTime = microtime(true) - $start;
                    $this->ErrorLog(false, $m);
                }
            }
            if ($this->Query === false) {
                $this->runTime = microtime(true) - $start;
                $this->ErrorLog(false, $m);
            }
            $this->Num_Rows = sqlsrv_num_rows($this->Query);
            $this->Has_Hows = sqlsrv_has_rows($this->Query);
            $this->runTime = microtime(true) - $start;
            return $this->Query;
        }
        catch(\Exception $ex){
            Exceptions::Error_Log($ex->getMessage(), $ex->getCode());
            if($this->error == null) $this->error = $ex->getMessage();
            if($this->errno == null) $this->errno = $ex->getCode();
            return null;
        }
    }
    /**
     * Executes and converts a Sql Result to JSON format
     * @param string $Query Sql commands to execute
     * @param array $parameters Sql parameters
     * @return string
     */
    public function ExecuteQuery_Json(string $Query, $parameters = array()){
        $result = $this->ExecuteQuery($Query, $parameters);
        return $this->Json_Encode_Result($result);
    }
    /**
     * Converts Sql Result in an object
     * @return object
     */
    public function Fetch_Object(){
        $Rows = array();
        while($r = sqlsrv_fetch_array($this->Query, SQLSRV_FETCH_ASSOC))
            $Rows[] = (object)$r;
        //sqlsrv_free_stmt($this->Query);
        return (object)$Rows;
    }
    /**
     * Converts Sql Result in an array
     * @return array
     */
    public function Fetch_Array(){
        $Rows = array();
        while($r = sqlsrv_fetch_array($this->Query, SQLSRV_FETCH_ASSOC)){
            $Rows[] = $r;
        }
        //sqlsrv_free_stmt($this->Query);
        return $Rows;
    }
    /**
     * Encodes Sql Result to JSON format
     * @param sqlsrv_query $result Sql Result
     * @return string
     */
    public function Json_Encode_Result($result){
        $start = microtime(true);
        $Rows = array();
        while($row = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC)) {
            $Rows[] = $row; 
        }
        $jsonTime = microtime(true) - $start;
        // $Rows[] = array("TIME" => $jsonTime);
        return json_encode($Rows, JSON_UNESCAPED_UNICODE);
    }
    /**
     * Encodes Sql Result to JSON format
     * @param sqlsrv_query $result Sql Result
     * @return string
     */
    public function Json_Encode(){
        $start = microtime(true);
        $Rows = array();
        while($row = sqlsrv_fetch_array($this->Query, SQLSRV_FETCH_ASSOC)) {
            $Rows[] = $row; 
        }
        $jsonTime = microtime(true) - $start;
        // $Rows[] = array("TIME" => $jsonTime);
        return json_encode($Rows, JSON_UNESCAPED_UNICODE);
    }
    /**
     * Check if result has rows
     * @return bool|null
     */
    public function HasRows(){
        return $this->Has_Hows;
    }
    /**
     * Returns the result of a specific row and field
     * @param int $type Type equivalents to SQLSRV_PHPTYPE_*
     * @param int $field Field index to get the result
     * @return mixed
     */
    public function Result(int $type, int $field = 0){
        if(isNullOrEmpty($type)) throw new Exception("Type can't be empty.", 1);
        $fetch = sqlsrv_fetch($this->Query);
        return sqlsrv_get_field($fetch, $field, $type);
    }
    public function getResult(int $row, int $field = 0){
        $result = $this->Fetch_Array();
        return $result[$row][$field];
    }
    /**
     * Makes the next result of the specified statement active
     * @return true|null
     */
    public function NextResult(){
        $m = MethodBase::GetCurrentMethod();
        try{
            $next_result = sqlsrv_next_result($this->Query);
            if($next_result) return $next_result;
            else if (!is_null($next_result)) $this->ErrorLog(false, $m);
            else return null;
        }
        catch(\Exception $ex){
            Exceptions::Error_Log($ex->getMessage(), $ex->getCode(), $m);
        }
    }
    /**
     * Return the num rows of a query result
     * @return int|null
     */
    public function NumRows(){
        return $this->Num_Rows;
    }
    /**
     * Free Sql Result
     * @return void
     */
    public function FreeResult(){
        try {
            if ($this->Query) {
                sqlsrv_free_stmt($this->Query);
            }
        }
        catch(\Exception $ex){
            Exceptions::Error_Log($ex->getMessage(), $ex->getCode());
        }
    }
    /**
     * Converte o valor informado para um formato que possa ser usado na SQL
     * @param mixed $value Valor a ser convertido
     * @param string $type Caso seja necessário forçar um tipo para o objeto
     * @return string|string[]
     */
    public function toSQLString($value, $type = 'string'){
        if (isNullOrEmpty($value)) {
            return "NULL";
        }
        $Temp = str_replace(",", ".", $value);
        if (is_numeric($Temp) && $type == 'numeric') {
            return $Temp;
        }
        $String = str_replace('"', "\"", $value);
        return "'" . $String . "'";
    }
    /**
     * Converts a date or datetime to Sql Format
     * @param string $DateTime Date/datetime to convert
     * @param string $Format Format to convert (Date or Datetime)
     * @return string
     */
    public function toSQLDateTime(string $DateTime, string $Format = "Date"){
        if (isNullOrEmpty($DateTime)) {
            return "NULL";
        }
        $DateTime = str_replace("/", "-", $DateTime);
        $DateTime = strtotime($DateTime);
        return "'" . date($this->DateFormats[$Format], $DateTime) . "'";
    }
    /**
     * Adiciona um parâmetro par chave-valor a uma consulta
     * @param string $query A consulta que será modificada
     * @param string $param Parâmetro a ser pesquisado e substituído
     * @param mixed $value Valor que será atribuído ao parâmetro
     * @param string $type Caso seja necessário forçar um tipo para o objeto
     * @return string|string[]
     */
    public function AddWithValue(string &$query, string $param, $value, $type = 'string'){
        if(Dates::validateDate($value, "d/m/Y") || Dates::validateDate($value, "d/m/Y H:i:s"))
            $query = str_replace($param, $this->toSQLDateTime($value), $query);
        if((is_null($value) or $value == "") && $this->isProcedure)
            $query = str_replace($param, "DEFAULT", $query);
        else if((is_null($value) or $value == "") && !$this->isProcedure)
            $query = str_replace($param, "NULL", $query);
        else
            $query = str_replace($param, $this->toSQLString($value, $type), $query);
        return $query;
    }
    /**
     * Adiciona os parâmetros informados a consulta. Caso a quantidade de parâmetros da consulta seja diferente da quantidade de parâmetros
     * informados ele subistituirá pelos valores DEFAULT. (Exceto em casos de parâmetros obrigatórios)
     * @param string $query A consulta que será modificada
     * @param array $params Parâmetros que serão adicionados a consulta (Par chave e valor)
     * @return string
     */
    public function Bind_Params(string &$query, array $params){
        if (!empty($params)) {
            foreach ($params as $param => $value) {
                $query = $this->AddWithValue($query, $param, $value);
            }
        }
        $from = "/<\w+>/";
        $query = preg_replace($from, "DEFAULT", $query);
        return $query;
    }
    public function CheckQueryParams(string &$query, array $params){
        if(substr_count($query,"?") != count($params)){
            foreach($params as $param){
                $from = "/".preg_quote("?", "/")."/";
                $query = preg_replace($from, $this->toSQLString($param), $query, 1);
            }
            $query = $this->isProcedure ? str_replace("?", "DEFAULT", $query): str_replace("?", "NULL", $query);
        }
    }
    /**
     * Generate the Log error file
     * @param bool $throwException If will throw a exception
     * @return void
     */
    public function ErrorLog(bool $throwException, MethodBase $m = null){
        $errors = sqlsrv_errors();
        $message = "\r\n\r\n";
        if($m != null){
            $message .= "Origin: {$m->Module}\r\n";
        }
        foreach($errors as $error){
            $message .= "Elapsed: {$this->runTime} s\r\n";
            $message .= "Message: ".$error['message']."\r\n";
            $message .= "Query: \r\n{$this->SQL}\r\n";
            $message .= "SQLSTATE: ".$error['SQLSTATE']."\r\n";
            $message .= "Code: ".$error['code']."\r\n";
            $this->errno = $error['code'];
            $this->error = $error['message'];
        }
        Exceptions::Error_Log($message);
        // $this->CloseConnection();
        if($throwException)
            throw new Exception($message, 1);
    }
}
?>