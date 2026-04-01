<?php
class Callback{
    public $callback = array();
    public $params = array();
    public function __construct(array $callback, array $params){
        $this->callback = $callback;
        $this->params = $params;
    }
    public function run(){
        return call_user_func_array($this->callback, $this->params);
    }
}
?>