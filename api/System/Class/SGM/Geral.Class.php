<?php
class Geral{
    /**
     * @var MySqlConnection
     */
    public $Connection = null;
    /**
     * @var Sistema
     */
    public $Sistema = null;
    /**
     * @var Equipamento
     */
    public $Equipamento = null;
    /**
     * @var SubSistema
     */
    public $SubSistema = null;
    /**
     * @var Ativo
     */
    public $Ativo = null;
    public function __construct(){
        $this->Connection = new MySqlConnection("GERAL");
        $this->Connection->OpenConnection();
    }
    #region Sistemas
    public function sistemasObter(){
        $Query = "CALL SP_SISTEMAS_OBTER(<ID_SISTEMA>);";
        $this->Connection->AddWithValue($Query, "<ID_SISTEMA>", $this->Sistema->ID_SISTEMA);
        return $this->Connection->ExecuteQuery_Json($Query);
    }
    public function sistemasSalvar(){
        $Query = "CALL SP_SISTEMAS_SALVAR(<ID_SISTEMA>, <DS_SISTEMA>, <ID_SUPERVISAO>);";
        $this->Connection->AddWithValue($Query, "<ID_SISTEMA>", $this->Sistema->ID_SISTEMA);
        $this->Connection->AddWithValue($Query, "<DS_SISTEMA>", $this->Sistema->DS_SISTEMA);
        $this->Connection->AddWithValue($Query, "<ID_SUPERVISAO>", $this->Sistema->ID_SUPERVISAO);
        $this->Connection->ExecuteQuery($Query);

        if(!$this->Connection->error && !$this->Connection->errno)
            return Globals::Message_Json("Sucesso!","Sistema salvo com sucesso!", 2);
        else
            return Globals::Message_Json("Erro!",
                                            "Houve um erro na comunicação com servidor.<BR>
                                            Contate um administrador.<BR><BR>
                                            Código do erro: {$this->Connection->errno}.<BR><BR>
                                            Mensagem do erro: {$this->Connection->error}",1);
    }
    public function sistemasExcluir(){
        $Query = "CALL SP_SISTEMAS_EXCLUIR(<ID_SISTEMA>);";
        $this->Connection->AddWithValue($Query, "<ID_SISTEMA>", $this->Sistema->ID_SISTEMA);
        $this->Connection->ExecuteQuery($Query);

        if(!$this->Connection->error && !$this->Connection->errno)
            return Globals::Message_Json("Sucesso!","Sistema excluído com sucesso!", 2);
        else
            return Globals::Message_Json("Erro!",
                                            "Houve um erro na comunicação com servidor.<BR>
                                            Contate um administrador.<BR><BR>
                                            Código do erro: {$this->Connection->errno}.<BR><BR>
                                            Mensagem do erro: {$this->Connection->error}",1);
    }
    #endregion

    #region SubSistemas
    public function subSistemasObter(){
        $Query = "CALL SP_SUB_SISTEMAS_OBTER(<ID_SUB_SISTEMA>, <ID_SISTEMA>);";
        $this->Connection->AddWithValue($Query, "<ID_SUB_SISTEMA>", $this->SubSistema->ID_SUB_SISTEMA);
        $this->Connection->AddWithValue($Query, "<ID_SISTEMA>", $this->SubSistema->ID_SISTEMA);
        return $this->Connection->ExecuteQuery_Json($Query);
    }
    public function subSistemasSalvar(){
        $Query = "CALL SP_SUB_SISTEMAS_SALVAR(<ID_SUB_SISTEMA>, <DS_SUB_SISTEMA>, <ID_SISTEMA>);";
        $this->Connection->AddWithValue($Query, "<ID_SUB_SISTEMA>", $this->SubSistema->ID_SUB_SISTEMA);
        $this->Connection->AddWithValue($Query, "<DS_SUB_SISTEMA>", $this->SubSistema->DS_SUB_SISTEMA);
        $this->Connection->AddWithValue($Query, "<ID_SISTEMA>", $this->SubSistema->ID_SISTEMA);
        $this->Connection->ExecuteQuery($Query);

        if(!$this->Connection->error && !$this->Connection->errno)
            return Globals::Message_Json("Sucesso!","Subsistema salvo com sucesso!", 2);
        else
            return Globals::Message_Json("Erro!",
                                            "Houve um erro na comunicação com servidor.<BR>
                                            Contate um administrador.<BR><BR>
                                            Código do erro: {$this->Connection->errno}.<BR><BR>
                                            Mensagem do erro: {$this->Connection->error}",1);
    }
    public function subSistemasExcluir(){
        $Query = "CALL SP_SUB_SISTEMAS_EXCLUIR(<ID_SUB_SISTEMA>);";
        $this->Connection->AddWithValue($Query, "<ID_SUB_SISTEMA>", $this->SubSistema->ID_SUB_SISTEMA);
        $this->Connection->ExecuteQuery($Query);

        if(!$this->Connection->error && !$this->Connection->errno)
            return Globals::Message_Json("Sucesso!","Subsistema excluído com sucesso!", 2);
        else
            return Globals::Message_Json("Erro!",
                                            "Houve um erro na comunicação com servidor.<BR>
                                            Contate um administrador.<BR><BR>
                                            Código do erro: {$this->Connection->errno}.<BR><BR>
                                            Mensagem do erro: {$this->Connection->error}",1);
    }
    #endregion

    #region Equipamentos
    public function equipamentosObter(){
        $Query = "CALL SP_EQUIPAMENTOS_OBTER(<ID_EQUIPAMENTO>);";
        $this->Connection->AddWithValue($Query, "<ID_EQUIPAMENTO>", $this->Equipamento->ID_EQUIPAMENTO);
        return $this->Connection->ExecuteQuery_Json($Query);
    }
    public function equipamentosSalvar(){
        $Query = "CALL SP_EQUIPAMENTOS_SALVAR(<ID_EQUIPAMENTO>, <DS_EQUIPAMENTO>, <ID_SUPERVISAO>, <ID_SUB_SISTEMA>);";
        $this->Connection->AddWithValue($Query, "<ID_EQUIPAMENTO>", $this->Equipamento->ID_EQUIPAMENTO);
        $this->Connection->AddWithValue($Query, "<DS_EQUIPAMENTO>", $this->Equipamento->DS_EQUIPAMENTO);
        $this->Connection->AddWithValue($Query, "<ID_SUPERVISAO>", $this->Equipamento->ID_SUPERVISAO);
        $this->Connection->AddWithValue($Query, "<ID_SUB_SISTEMA>", $this->Equipamento->ID_SUB_SISTEMA);
        $this->Connection->ExecuteQuery($Query);

        if(!$this->Connection->error && !$this->Connection->errno)
            return Globals::Message_Json("Sucesso!","Equipamento salvo com sucesso!", 2);
        else
            return Globals::Message_Json("Erro!",
                                            "Houve um erro na comunicação com servidor.<BR>
                                            Contate um administrador.<BR><BR>
                                            Código do erro: {$this->Connection->errno}.<BR><BR>
                                            Mensagem do erro: {$this->Connection->error}",1);
    }
    public function equipamentosExcluir(){
        $Query = "CALL SP_EQUIPAMENTOS_EXCLUIR(<ID_EQUIPAMENTO>);";
        $this->Connection->AddWithValue($Query, "<ID_EQUIPAMENTO>", $this->Equipamento->ID_EQUIPAMENTO);
        $this->Connection->ExecuteQuery($Query);

        if(!$this->Connection->error && !$this->Connection->errno)
            return Globals::Message_Json("Sucesso!","Equipamento excluído com sucesso!", 2);
        else
            return Globals::Message_Json("Erro!",
                                            "Houve um erro na comunicação com servidor.<BR>
                                            Contate um administrador.<BR><BR>
                                            Código do erro: {$this->Connection->errno}.<BR><BR>
                                            Mensagem do erro: {$this->Connection->error}",1);
    }
    #endregion

    #region Ativos
    public function ativosObter(){
        $Query = "CALL SP_ATIVOS_OBTER(<ID_ATIVO>, <ID_SISTEMA>, <ID_SUPERVISAO>, <DS_ATIVO_SAP>);";
        $this->Connection->AddWithValue($Query, "<ID_ATIVO>", $this->Ativo->ID_ATIVO);
        $this->Connection->AddWithValue($Query, "<ID_SISTEMA>", $this->Ativo->ID_SISTEMA);
        $this->Connection->AddWithValue($Query, "<ID_SUPERVISAO>", $this->Ativo->ID_SUPERVISAO);
        $this->Connection->AddWithValue($Query, "<DS_ATIVO_SAP>", $this->Ativo->DS_ATIVO_SAP);
        return $this->Connection->ExecuteQuery_Json($Query);
    }
    #endregion
}
?>