<?php
class Materiais{
    /**
     * @var MySqlConnection
     */
    public $Connection = null;
    /**
     * @var Status
     */
    public $Status = null;
    /**
     * @var Solicitacoes
     */
    public $Solicitacoes = null;
    /**
     * @var Zip
     */
    public $Zip = null;
    /**
     * @var Material
     */
    public $Material = null;
    public function __construct(){
        $this->Connection = new MySqlConnection("MATERIAIS");
        $this->Connection->OpenConnection();
    }
    public function statusObter(){
        $Query = "CALL SP_STATUS_OBTER(<ID_STATUS>);";
        $this->Connection->AddWithValue($Query, "<ID_STATUS>", $this->Status->ID_STATUS);
        return $this->Connection->ExecuteQuery_Json($Query);
    }
    public function solicitacoesObter(){
        $Query = "CALL SP_MATERIAIS_SOLICITACOES_OBTER(<ID_SOLICITACAO>, <ID_SOLICITANTE>);";
        $this->Connection->AddWithValue($Query, "<ID_SOLICITACAO>", $this->Solicitacoes->ID_SOLICITACAO);
        $this->Connection->AddWithValue($Query, "<ID_SOLICITANTE>", $this->Solicitacoes->ID_SOLICITANTE);
        return $this->Connection->ExecuteQuery_Json($Query);
    }
    public function req_Solic_Obter(){
        $start = microtime(true);
        $Query = "CALL SP_MATERIAIS_REQUISICOES_SOLICITACOES_OBTER(<ID_SOLICITACAO>);";
        $this->Connection->AddWithValue($Query, "<ID_SOLICITACAO>", $this->Solicitacoes->ID_SOLICITACAO);
        
        $this->Connection->ExecuteQuery($Query);
        $Resultado = $this->Connection->Fetch_Array();
        $Total_Registros = $this->Connection->NextResult();
        $Total_Registros = $this->Connection->Fetch_Assoc();
        $Total = $Total_Registros[0]["NR_QUANTIDADE"];
        $runTime = microtime(true) - $start;
        return json_encode(array("TOTAL"=>$Total, "ELAPSED"=>$runTime, "RECORDS"=>$Resultado));
    }
    public function zipObter(){
        $Query = "CALL SP_ZIP_OBTER(<ID_ZIP>);";
        $this->Connection->AddWithValue($Query, "<ID_ZIP>", $this->Zip->ID_ZIP);
        return $this->Connection->ExecuteQuery_Json($Query);
    }
    public function estoqueObter(){
        $Query = "CALL SP_MATERIAIS_ESTOQUE(<MATERIAL_ID>);";
        $this->Connection->AddWithValue($Query, "<MATERIAL_ID>", $this->Material->ID_MATERIAL);
        return $this->Connection->ExecuteQuery_Json($Query);
    }
    public function estoquePosicaoObter(){
        $Query = "CALL SP_MATERIAIS_ESTOQUE_POSICAO(<POSICAO_ID>);";
        $this->Connection->AddWithValue($Query, "<POSICAO_ID>", $this->Material->ID_POSICAO);
        return $this->Connection->ExecuteQuery_Json($Query);
    }
    public function materiaisPosicoesObter(){
        $Query = "CALL SP_MATERIAIS_POSICOES(<POSICAO_ID>);";
        $this->Connection->AddWithValue($Query, "<POSICAO_ID>", $this->Material->ID_POSICAO);
        return $this->Connection->ExecuteQuery_Json($Query);
    }
    public function materiaisObter(){
        return $this->Connection->ExecuteQuery_Json("CALL SP_MATERIAIS_OBTER();");
    }
    public function movimentacaoSalvar(){
        $start = microtime(true);
        for($i = 0; $i < count($this->Material->ID_MATERIAL); $i++){
            $Query = "CALL SP_MATERIAIS_MOVIMENTACOES_SALVAR(<ID_MOVIMENTACAO>, <ID_MATERIAL>, <ID_POSICAO>, <ID_ENDERECO>, <NR_QTD>, <ID_USUARIO>, <DT_INFO>, <ID_POSICAO_2>, <DS_MOTIVO>, <IS_MOVIMENTACAO>);";
            $this->Connection->AddWithValue($Query, "<ID_MOVIMENTACAO>", $this->Material->ID_MOVIMENTACAO);
            $this->Connection->AddWithValue($Query, "<ID_MATERIAL>", $this->Material->ID_MATERIAL[$i]);
            $this->Connection->AddWithValue($Query, "<ID_POSICAO>", $this->Material->ID_POSICAO);
            $this->Connection->AddWithValue($Query, "<ID_ENDERECO>", $this->Material->ID_ENDERECO);
            $this->Connection->AddWithValue($Query, "<NR_QTD>", $this->Material->NR_QTD[$i]);
            $this->Connection->AddWithValue($Query, "<ID_USUARIO>", $this->Material->ID_USUARIO);
            $this->Connection->AddWithValue($Query, "<ID_POSICAO_2>", $this->Material->ID_POSICAO_2);
            $this->Connection->AddWithValue($Query, "<DS_MOTIVO>", $this->Material->DS_MOTIVO[$i]);
            $this->Connection->AddWithValue($Query, "<IS_MOVIMENTACAO>", $this->Material->IS_MOVIMENTACAO);
            
            $this->Connection->ExecuteQuery($Query);
        }
        if($this->Connection->error)
            return Globals::Message_Json("Erro!",
                                            "Houve um erro na comunicação com servidor.<BR>
                                            Contate um administrador.<BR><BR>
                                            Código do erro: {$this->Connection->errno}.<BR><BR>
                                            Mensagem do erro: {$this->Connection->error}",1);

        $Resultado = $this->Connection->Fetch_Array();
        $runTime = microtime(true) - $start;
        return Globals::Message_Json("Sucesso!","Mensagem: ".$Resultado[0]->RESPOSTA."<BR>
                                                 Último ID Inserido: ".$Resultado[0]->ID_INSERIDO, 2);
    }
}
?>