<?php
class Messages extends Globals
{
    /**
     * @var MySqlConnection $Connection
     */
    private $Connection = null;
    public function __construct(){
        $this->Connection = new MySQLConnection(MYSQL_DATABASE);
        $this->Connection->OpenConnection();
    }
    public function getMessage(Message $messageInfo){
        $Result = json_decode($this->Connection->ExecuteQuery_Json("CALL GET_MESSAGE(<CODE>, <TYPE>)", array("<CODE>" => $messageInfo->Code, "<TYPE>" => $messageInfo->Type)));
        /**
         * @var Message $Result
         */
        $Result = $Result[0];
        return $this->Message_Json($Result->Title, $Result->Message, $Result->Type, $Result->Icon);
    }
    public function createMessage(Message $message){ 

    }
}
?>