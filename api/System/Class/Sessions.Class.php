<?php
class Sessions{
    /**
     * Add session variables
     * @param array $variables Variables to initialize
     * @return void
     */
    public static function addSession(array $variables){
        if ($variables == null) return;
        foreach ($variables as $key => $value) {
            if ($variables[$key] instanceof Session) {
                /**
                 * @var Session $variable
                 */
                $variable = $variables[$key];
                $_SESSION[$variable->KeyName] = $variable->Value;
            }
            else{
                $_SESSION[$key] = $value;
            }
        }
    }
        
    /**
     * Get current session variables
     * @return object
     */
    public static function getSession(){
        return json_encode(array("Info"=>$_SESSION, "Id" => session_id()));
    }
    /**
     * Compare values with current session
     * @param array $variables Session variables to check
     * @return boolean
     */
    public static function checkSession(array $variables){
        if ($variables == null) return false;
        $check = array();
        foreach ($variables as $key => $value) {
            if ($variables[$key] instanceof Session) {
                /**
                 * @var Session $variable
                 */
                $variable = $variables[$key];
                if($_SESSION[$variable->KeyName] == $variable->Value)
                    array_push($check, true);
                else
                    array_push($check, false);
            }
            else{
                if($_SESSION[$key] == $value)
                    array_push($check, true);
                else
                    array_push($check, false);
            }
        }
        if(count(array_unique($check)) === 1 && array_unique($check)[0]) return true;
        return false;
    }
    /**
     * Destroys session
     * @return boolean
     */
    public static function endSession(){
        unset($_SESSION);
        session_destroy();
        return true;
    }
    public static function unsetVariables(array $variables){
        if ($variables == null) return;
        foreach ($variables as $key => $value) {
            if ($variables[$key] instanceof Session) {
                /**
                 * @var Session $variable
                 */
                $variable = $variables[$key];
                unset($_SESSION[$variable->KeyName]);
            }
            else{
                unset($_SESSION[$key]);
            }
        }
    }
    /**
     * Checks if session was initialized
     * @return boolean
     */
    public static function hasSession(){
        if(count($_SESSION) > 0) return true;
        else return false;
    }
}
?>