<?php
class Token{
    public $Token = null;
    private $Blocks = 4;
    private $BlockSize = 8;
    private $Alphanumeric = "abcdefghijklmnopqrstuvwxz0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";
    public function __construct($prefix = null){
        return $this->NewToken($prefix);
    }
    /*public function NewToken($prefix = null){
        if(empty($prefix) || is_null($prefix)){
            $this->Token = str_replace(".","",uniqid(rand(), true));
            return $this->Token;
        }
        else{
            $this->Token = str_replace(".","",uniqid($prefix, true));
            return $this->Token;
        }
    }*/
    public function NewToken(){
        $this->Token = "";
        for($i = 0; $i < $this->Blocks; $i++){
            for($j = 0; $j < $this->BlockSize; $j++){
                $this->Token .= $this->Alphanumeric[rand(0, 70)];
            }
            $this->Token .= "-";
        }
        $this->Token = substr($this->Token, 0, strlen($this->Token) -1);
        return $this->Token;
    }
}
?>