<?php
class Locacao{
    /**
     * @var MySqlConnection
     */
    public $Connection = null;
    /**
     * @var Supervisao
     */
    public $Supervisao = null;
    /**
     * @var Posicao
     */
    public $Posicao = null;

    public function __construct(){
        $this->Connection = new MySqlConnection("LOCACAO");
        $this->Connection->OpenConnection();
    }
    public function supervisaoObter(){
        $Query = "CALL SP_SUPERVISOES_OBTER(<ID_SUPERVISAO>);";
        $this->Connection->AddWithValue($Query, "<ID_SUPERVISAO>", $this->Supervisao->ID_SUPERVISAO);
        return $this->Connection->ExecuteQuery_Json($Query);
    }

    public function posicoesObter(){
        $Query = "CALL SP_POSICOES_OBTER(<ID_POSICAO>);";
        $this->Connection->AddWithValue($Query, "<ID_POSICAO>", $this->Posicao->ID_POSICAO);
        return $this->Connection->ExecuteQuery_Json($Query);
    }
}