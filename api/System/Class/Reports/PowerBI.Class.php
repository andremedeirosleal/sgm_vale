<?php
class PowerBI{
    /**
     * Contém informações de conexão do SATH
     * @var SqlServerConnection
     */
    private $Connection = null;
    /** 
     * @var PBI_Parameters
    */
    public $Parameters = null;
    /**
     * Contém todas as funções necessárias para funcionamento do sistema Preditivas
     * @return void
     */
    public function __construct(){
        set_time_limit(600);
        $this->Connection = new SqlServerConnection(SQL_SATH_SERVER, SQL_SATH_INFO);
        $this->Connection->OpenConnection();
    }
    public function Load(){
        if($this->Parameters->PROCEDURE_NAME)
            $this->Connection->isProcedure = true;
        $Object = ($this->Parameters->PROCEDURE_NAME ?? $this->Parameters->VIEW_NAME);
        $Query = $this->Connection->isProcedure ? "EXEC ": "SELECT * FROM ";
        $Query .= "[{$this->Parameters->SCHEMA}].[{$Object}]";
        if(is_array( $this->Parameters->OBJECT_VALUES) && $this->Connection->isProcedure){
            for($i = 0; $i < count($this->Parameters->OBJECT_VALUES); $i++)
                $Query .= " ? ,";
            $Query = substr($Query, 0, -1);
            return $this->Connection->ExecuteQuery_Json($Query, $this->Parameters->OBJECT_VALUES);
        }        
        return $this->Connection->ExecuteQuery_Json($Query);
    }
}
?>