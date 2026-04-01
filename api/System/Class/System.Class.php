<?php
class System{
    /**
     * @var SqlServerConnection $Connection
     */
    private $Connection = null;
    /**
     * @var Configs
     */
    public $Configs = null;
    /**
     * @var Database
     */
    public $Database = null;
    /**
     * @var Table[]
     */
    public $Tables = null;
    /**
     * @var Page
     */
    public $Page = null;
    private $Schema = "System";
    public function __construct(){
        $this->Connection = new SqlServerConnection(SQL_SATH_SERVER, SQL_SATH_INFO);
        $this->Connection->OpenConnection();
        $this->Connection->isProcedure = true;
    }
    #region CONFIGS
    public function getConfigs(){
        return $this->Connection->ExecuteQuery_Json("EXEC [{$this->Schema}].[SP_CFG_LIST_CONFIGS]");
    }
    public function getConfigsValues(){
        $Query = "EXEC [{$this->Schema}].[SP_CFG_CONFIGS_VALUES] @CONFIG_ID = <CONFIG_ID>";
        $this->Connection->AddWithValue($Query, "<CONFIG_ID>", $this->Configs->CONFIG_ID, SQL_NUMERIC_VALUE);
        return $this->Connection->ExecuteQuery_Json($Query);
    }
    public function addConfig(){
        if(!in_array($this->Configs->CONFIG_VALUE, $this->Configs->POSSIBLE_VALUES))
            return Globals::Message_Json("Erro!", "Valor padrão não presente na lista de valores possíveis.",1);
        $Query = "EXEC [{$this->Schema}].[SP_CFG_ADD_CONFIG] 
            @CFG_NAME               = <CFG_NAME>,
            @CFG_VALUE              = <CFG_VALUE>,
            @CFG_POSSIBLE_VALUES    = <CFG_POSSIBLE_VALUES>";
        $this->Connection->AddWithValue($Query, "<CFG_NAME>", $this->Configs->CONFIG_NAME);
        $this->Connection->AddWithValue($Query, "<CFG_VALUE>", $this->Configs->CONFIG_VALUE);
        $this->Connection->AddWithValue($Query, "CFG_POSSIBLE_VALUES", $this->Configs->POSSIBLE_VALUES? implode(',', $this->Configs->POSSIBLE_VALUES) : null);
        $Query = $this->Connection->ExecuteQuery($Query);
        if(isNullOrEmpty($this->Connection->errno))
            return Globals::Message_Json("Sucesso!","Registro salvo com sucesso!", 2);
        else
            return Globals::Message_Json("Erro!",
                                            "Houve um erro na comunicação com servidor.<BR>
                                            Contate um administrador.<BR><BR>
                                            Código do erro: {$this->Connection->errno}.<BR><BR>
                                            Mensagem do erro: {$this->Connection->error}",1);
    }
    #endregion
    public function dbRename(){
        $Query = "  USE master;  
                    GO  
                    ALTER DATABASE {$this->Database->OldName} SET SINGLE_USER WITH ROLLBACK IMMEDIATE
                    GO
                    ALTER DATABASE {$this->Database->OldName} MODIFY NAME = {$this->Database->Name} 
                    GO  
                    ALTER DATABASE {$this->Database->Name} SET MULTI_USER
                    GO";
        $Query = $this->Connection->ExecuteQuery($Query);
        if(isNullOrEmpty($this->Connection->errno))
            return Globals::Message_Json("Sucesso!","Atualizado com sucesso!", 2);
        else
            return Globals::Message_Json("Erro!",
                                            "Houve um erro na comunicação com servidor.<BR>
                                            Contate um administrador.<BR><BR>
                                            Código do erro: {$this->Connection->errno}.<BR><BR>
                                            Mensagem do erro: {$this->Connection->error}",1);
    }
    public function tblRename(){
        $Query = "";
        foreach ($this->Tables as $Table) {
            $Query .= "EXEC sp_rename '{$Table->OldName}', '{$Table->Name}'\r\n";
        }
        $Query = $this->Connection->ExecuteQuery($Query);
        if(isNullOrEmpty($this->Connection->errno))
            return Globals::Message_Json("Sucesso!","Atualizado com sucesso!", 2);
        else
            return Globals::Message_Json("Erro!",
                                            "Houve um erro na comunicação com servidor.<BR>
                                            Contate um administrador.<BR><BR>
                                            Código do erro: {$this->Connection->errno}.<BR><BR>
                                            Mensagem do erro: {$this->Connection->error}",1);
    }
    public function listDatabases(){
        return $this->Connection->ExecuteQuery_Json("EXEC [{$this->Schema}].[SP_DATABASE_LIST]");
    }
    public function listSchemas(){
        $Query = "EXEC [{$this->Schema}].[SP_SCHEMA_LIST] @DATABASE_NAME = <DATABASE_NAME>";
        $this->Connection->AddWithValue($Query, "<DATABASE_NAME>", $this->Database->Name);
        return $this->Connection->ExecuteQuery_Json($Query);
    }
    public function listSchemaTables(){
        $Query = "EXEC [{$this->Schema}].[SP_SCHEMA_TABLE_LIST] @SCHEMA_NAME = <SCHEMA_NAME>";
        $this->Connection->AddWithValue($Query, "<SCHEMA_NAME>", $this->Database->Schema);
        return $this->Connection->ExecuteQuery_Json($Query);
    }
    private function dbObjTransfer(){
        if(!is_array($this->Database->Objects) || empty($this->Database->Objects))
            return Globals::Message_Json("Erro!", "Lista de objetos a ser transferido não pode ser vazia.",1);
        $Query = "";
       foreach($this->Database->Objects as $Object){
           $Query = "ALTER SCHEMA {$this->Database->Name}.{$this->Database->Schema} TRANSFER {$this->Database->OldName}.{$this->Database->OldSchema}.{$Object}\r\n";
       } 
       $Query = $this->Connection->ExecuteQuery($Query);
       if(isNullOrEmpty($this->Connection->errno)) return true;
       return false;
    }
    private function getSchemaObj(Database $dbInfo){
        $Query = "EXEC [{$this->Schema}].[SP_SCHEMA_OBJECTS_LIST] 
        @DATABASE_NAME  = <DATABASE_NAME>,
        @SCHEMA_NAME    = <SCHEMA_NAME>";
        $this->Connection->AddWithValue($Query, "<DATABASE_NAME>", $dbInfo->Name);
        $this->Connection->AddWithValue($Query, "<SCHEMA_NAME>", $dbInfo->Schema);
        $this->Connection->ExecuteQuery($Query);
        return array_values($this->Connection->Fetch_Array());
    }
    public function renameSchema(){
        $OldSchema = new Database();
        $OldSchema->Name = $this->Database->OldName;
        $OldSchema->Schema = $this->Database->OldSchema;
        
        $Query = "CREATE SCHEMA {$this->Database->Name} AUTHORIZATION dbo";
        $this->Connection->ExecuteQuery($Query);
        $this->Database->Objects = $this->getSchemaObj($OldSchema);
        $Transfer = $this->dbObjTransfer();
        if($Transfer === true){
            $Query = "DROP SCHEMA {$this->Database->OldName}.{$this->Database->OldSchema}";
            $this->Connection->ExecuteQuery($Query);
        }
        else if(gettype($Transfer) == 'string') return $Transfer;
        if(isNullOrEmpty($this->Connection->errno))
            return Globals::Message_Json("Sucesso!","Atualizado com sucesso!", 2);
        else
            return Globals::Message_Json("Erro!",
                                            "Houve um erro na comunicação com servidor.<BR>
                                            Contate um administrador.<BR><BR>
                                            Código do erro: {$this->Connection->errno}.<BR><BR>
                                            Mensagem do erro: {$this->Connection->error}",1);
    }
    public function getPages(){
        return $this->Connection->ExecuteQuery_Json("EXEC [{$this->Schema}].[SP_PAGES_GET]");
    }
    public function addPage(){
        $Query = "EXEC [{$this->Schema}].[SP_PAGES_CREATE]
        @PAGE_ID            = <PG_ID>,
        @PAGE_NAME          = <PG_NAME>,
        @PAGE_DESCRIPTION   = <PG_DESC>,
        @PAGE_ALIAS         = <PG_ALIAS>,
        @PAGE_FILE          = <PG_FILE>,
        @PAGE_COMPONENT     = <PG_COMPONENT>,
        @PAGE_RESTRICT      = <PG_RESTRICT>";

        $this->Connection->AddWithValue($Query, "<PG_ID>", $this->Page->Id, SQL_NUMERIC_VALUE);
        $this->Connection->AddWithValue($Query, "<PG_NAME>", $this->Page->Name);
        $this->Connection->AddWithValue($Query, "<PG_DESC>", $this->Page->Description);
        $this->Connection->AddWithValue($Query, "<PG_ALIAS>", $this->Page->Alias);
        $this->Connection->AddWithValue($Query, "<PG_FILE>", $this->Page->File);
        $this->Connection->AddWithValue($Query, "<PG_COMPONENT>", $this->Page->Component);
        $this->Connection->AddWithValue($Query, "<PG_RESTRICT>", $this->Page->Restrict);

        
        $Query = $this->Connection->ExecuteQuery($Query);
        if(isNullOrEmpty($this->Connection->errno))
            return Globals::Message_Json("Sucesso!","Atualizado com sucesso!", 2);
        else
            return Globals::Message_Json("Erro!",
                                            "Houve um erro na comunicação com servidor.<BR>
                                            Contate um administrador.<BR><BR>
                                            Código do erro: {$this->Connection->errno}.<BR><BR>
                                            Mensagem do erro: {$this->Connection->error}",1);
    }

    public function getStatus(){
        return $this->Connection->ExecuteQuery_Json("EXEC [{$this->Schema}].[SP_SYS_MAINTENCE_CHECK]");
    }
}
