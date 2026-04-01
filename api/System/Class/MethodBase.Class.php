<?php
class MethodBase{
    public $Attributes = null;
    public $Name = null;
    public $Module = null;
    public $ReflectedType = null;
    public static function GetCurrentMethod(){
        $caller = debug_backtrace(2);
        $caller = $caller[1];
        $methodBase = new MethodBase();
        $methodBase->ReflectedType = $caller['class'];
        $methodBase->Module = $caller['class']."::".$caller['function'];
        $methodBase->Name = $caller['function'];
        $methodBase->Attributes = get_object_vars((object)$caller['class']);
        return $methodBase;
    }
}
?>