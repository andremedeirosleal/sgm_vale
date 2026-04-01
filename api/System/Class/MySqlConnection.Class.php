<?php
class MySqlConnection extends Globals{
    /**
     * @var mysqli $Connection
     */
    private $Connection = null;
    /**
     * @var int $errno
     */
    public $errno = null;
    /**
     * @var string $error
     */
    public $error = null;
    private $Host = null;
    private $User = null;
    private $Pass = null;
    private $Port = 3306;
    /**
     * @var string $Database
     */
    public $Database = null;
    /**
     * @var array $Databases
     */
    public $Databases = null;
    /**
     * @var array $DateFormats
     */
    private $DateFormats = array("Date" => "Y-m-d", "Datetime" => "Y-m-d H:i");
    /**
     * @var mysqli_result $Query
     */
    public $Query = null;
    /**
     * @var int
     */
    private $NumRows = 0;
    /**
     * @var int
     */
    public $runTime = 0;
    /**
     * @var bool
     */
    public $isProcedure = false;
    /**
     * Initialize MySQL connection class
     * @param string $Database Database name
     * @param string $Host Server address
     * @param string $User Server user
     * @param string $Password Server password
     * @param int $Port Server port
     * @return void
     */
    public function __construct(string $Database, string $Host = MYSQL_LOCAL_HOST, string $User = MYSQL_LOCAL_USER, string $Pass = MYSQL_LOCAL_PASS, int $Port = MYSQL_LOCAL_PORT){
        if ($this->isNullOrEmpty($Database)) {
            Exceptions::Error_Log("Database isn't selected.");
            throw new Exception("Database isn't selected.");
        }
        $this->Host = $Host;
        $this->User = $User;
        $this->Pass = $Pass;
        $this->Port = $Port;
        $this->Database = $Database;
    }
    /**
     * Abre a conexão MySQL
     * @return void
     */
    public function OpenConnection(){
        if ($this->Database == null) {
            Exceptions::Error_Log("Database isn't selected.");
            throw new Exception("Database isn't selected.");
        }
        if ($this->Connection == null) {
            $this->Connection = new mysqli($this->Host, $this->User, $this->Pass, null, $this->Port);
        }
        if ($this->Connection->errno) {
            Exceptions::Error_Log($this->Connection->error, $this->Connection->errno);
            $this->errno = $this->Connection->errno;
            throw new Exception("O banco de dados está Offline. Aguarde enquanto os administradores restauram o banco de dados.");
        }
    }
    /**
     * Encerra a conexão MySQL
     * @return void
     */
    public function CloseConnection(){
        try {
            $this->Connection->close();
        } catch (\Exception $ex) {
            Exceptions::Error_Log($ex->getMessage(), $ex->getCode());
            mysqli_close($this->Connection);
        }
    }
    /**
     * Executa uma consulta no banco de dados
     * @param string $Query Consulta
     * @param array $params Parâmetros da consulta
     * @return mysqli_query
     */
    public function ExecuteQuery(string $Query, $params = array()){
        $m = MethodBase::GetCurrentMethod();
        $start = microtime(true);
        if (!$this->Connection) {
            $this->OpenConnection();
        }
        $this->Connection->set_charset("UTF8");
        $DB = $this->Connection->select_db($this->Database);
        if (!$DB) {
            Exceptions::Error_Log($this->Connection->error, $this->Connection->errno);
            $this->errno = $this->Connection->errno;
            // throw new Exception($this->Connection->error);
        }
        if (!empty($params)) {
            $this->Bind_Params($Query, $params);
        }
        $this->Connection->multi_query($Query);
        $this->Query = $this->Connection->store_result();
        if (!$this->Query) {
            Exceptions::Error_Log($this->Connection->error . "\r\nQuery: \r\n" . $Query, $this->Connection->errno);
            $this->errno = $this->Connection->errno;
            // throw new Exception($this->Connection->error);
        }
        if ($this->Connection->error) {
            Exceptions::Error_Log($this->Connection->error . "\r\nQuery: \r\n" . $Query, $this->Connection->errno);
            $this->errno = $this->Connection->errno;
            // throw new Exception($this->Connection->error);
        }
        $this->NumRows = $this->Query->num_rows;
        $this->runTime = microtime(true) - $start;
        return $this->Query;
    }
    /**
     * Converts Sql Result in an object
     * @return object
     */
    public function Fetch_Object(){
        $obj = array();
        while ($r = $this->Query->fetch_object()) {
            $obj[] = $r;
        }
        return $obj;
    }
    /**
     * Converts Sql Result in an array
     * @return array
     */
    public function Fetch_Array(){
        $Rows = array();
        while($r = $this->Query->fetch_array()){
            $Rows[] = $r;
        }
        return $Rows;
    }
    /**
     * Converts Sql Result in an array assoc
     * @return array
     */
    public function Fetch_Assoc(){
        $Rows = array();
        while($r = $this->Query->fetch_assoc()){
            $Rows[] = $r;
        }
        return $Rows;
    }
    /**
     * Executa uma consulta e retorna um objeto
     * @param string $Query Consulta
     * @param array $params Parâmetros da consulta
     * @return object
     */
    public function ExecuteQuery_Object(string $Query, $params = array()){
        $query = $this->ExecuteQuery($Query, $params);
        $obj = array();
        while ($r = $query->fetch_object()) {
            $obj[] = $r;
        }
        $query->close();
        $this->Connection->next_result();
        return $obj;
    }
    /**
     * Executa uma consulta e retorna um array associativo
     * @param string $Query Consulta
     * @param array $params Parâmetros da consulta
     * @return array
     */
    public function ExecuteQuery_Assoc(string $Query, $params = array()){
        $query = $this->ExecuteQuery($Query, $params);
        $Rows = array();
        while ($r = $query->fetch_assoc()) {
            $Rows[] = $r;
        }
        $query->close();
        $this->Connection->next_result();
        return $Rows;
    }
    /**
     * Executa uma consulta e retorna um array
     * @param string $Query Consulta
     * @param array $params Parâmetros da consulta
     * @return array
     */
    public function ExecuteQuery_Array(string $Query, $params = array()){
        $query = $this->ExecuteQuery($Query, $params);
        $Rows = array();
        while ($r = $query->fetch_array()) {
            $Rows[] = $r;
        }
        $query->close();
        $this->Connection->next_result();
        return $Rows;
    }
    /**
     * Executa uma consulta e retorna um objeto json
     * @param string $Query Consulta
     * @param array $params Parâmetros da consulta
     * @return string
     */
    public function ExecuteQuery_Json(string $Query, $params = array()){
        $Rows = $this->ExecuteQuery_Assoc($Query, $params);
        return json_encode($Rows, JSON_UNESCAPED_UNICODE);
    }
    /**
     * Converte o resultado da consulta em json
     * @param mysqli_query $result Resultado da consulta
     * @return string
     */
    public function Json_Encode_Result($result){
        $Rows = array();
        while ($r = $result->fetch_assoc()) {
            $Rows[] = $r;
        }
        $result->close();
        $this->Connection->next_result();
        return json_encode($Rows, JSON_UNESCAPED_UNICODE);
    }
    public function mysqli_field_name($result, $field_offset){
        $properties = mysqli_fetch_field_direct($result, $field_offset);
        return is_object($properties) ? $properties->name : null;
    }
    public function field_name($field_offset){
        $properties = mysqli_fetch_field_direct($this->Query, $field_offset);
        return is_object($properties) ? $properties->name : null;
    }
    public function mysqli_num_rows($result){
        if (is_object($result)) {
            return $result->num_rows;
        }
        return 0;
    }
    public function List_Databases(){
        if (!$this->Connection) {
            $this->OpenConnection();
        }
        $query = $this->Connection->query("SHOW DATABASES");
        $this->Databases = $query->fetch_assoc();
        return $this->Databases;
    }
    public function NumRows(){
        return $this->NumRows;
    }
    public function mysqli_result($res, $row, $field = 0){
        $res->data_seek($row);
        $datarow = $res->fetch_array();
        return $datarow[$field];
    }
    public function Result($row, $field = 0){
        $this->Query->data_seek($row);
        $datarow = $this->Query->fetch_array();
        return $datarow[$field];
    }
    public function toMySQL($value){
        if ($this->isNullOrEmpty($value)) {
            return "NULL";
        }
        $Temp = str_replace(",", ".", $value);
        if (is_numeric($Temp)) {
            return $Temp;
        }
        $String = str_replace('"', "\"", $value);
        $String = str_replace("'", "\'", $value);
        return "\"" . $String . "\"";
    }
    public function toMySQLDateTime(string $DateTime, string $Format = "Date"){
        if ($this->isNullOrEmpty($DateTime)) {
            return "NULL";
        }
        $DateTime = str_replace("/", "-", $DateTime);
        $DateTime = strtotime($DateTime);
        return "\'" . date($this->DateFormats[$Format], $DateTime) . "\'";
    }
    /**
     * Makes the next result of the specified statement active
     * @return true|null
     */
    public function NextResult(){
        $this->Query->free_result();
        if($this->Connection->more_results()){
            $next_result = $this->Connection->next_result();
            $this->Query = $this->Connection->store_result();
        }
        return $this->Query;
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
            $query = str_replace($param, $this->toMySQLDateTime($value), $query);
        if((is_null($value) or $value == "") && $this->isProcedure)
            $query = str_replace($param, "DEFAULT", $query);
        else if((is_null($value) or $value == "") && !$this->isProcedure)
            $query = str_replace($param, "NULL", $query);
        else
            $query = str_replace($param, $this->toMySQL($value, $type), $query);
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
}
