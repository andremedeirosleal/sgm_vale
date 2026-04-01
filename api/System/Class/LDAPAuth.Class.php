<?php
class LDAPAuth extends Globals{
    private $User = null;
    private $Password = null;
    private $Server = null;
    private $Domain = null;

    /**
     * @var ldap_connect
     */
    private $LDAPConnection = null;
    /**
     * Contém os dados recebidos
     * @var array
     */
    public $Dados = array();

    private $LDAPBind = null;

    private $LDAPTree = "";
    private $Filters = "(&(objectClass=user) (objectCategory=person) (cn=*) (samaccountname=#LOGIN#))";
    private $Attributes = array("sn","name","mail","samaccountname","cn");

    public function __construct(string $user, string $password, string $server = LDAP_SERVER){

        $tree = explode(".", $server);

        $tree[0] = str_replace("ldap://","",$tree[0]);
        $tree[0] = str_replace("ldaps://","",$tree[0]);

        $this->Domain = $tree[0];
        
        foreach($tree as $node){
            $this->LDAPTree .= "DC=$node,";
        }

        $this->LDAPTree = substr($this->LDAPTree, 0, -1);
        
        $this->User = $user;
        $this->Password = $password;
        $this->Server = $server;
    }
    public function OpenConnection(){
        $this->LDAPConnection = ldap_connect($this->Server) or die(Exceptions::Error_Log(ldap_error($this->LDAPConnection), ldap_errno($this->LDAPConnection)));
        return ($this->LDAPConnection)? true : false;
    }
    public function isConnected(){
        return ($this->LDAPConnection)? true : false;
    }
    public function Authenticate(){
        if ($this->LDAPConnection) {
            // binding to ldap server
            $this->LDAPBind = ldap_bind($this->LDAPConnection, $this->Domain."\\".$this->User, $this->Password);
        
            // verify binding
            if ($this->LDAPBind) return true;
            else return false;
        }
        return false;
    }
    public function getUserInfo(){
        if($this->Authenticate()){
            ldap_set_option($this->LDAPConnection, LDAP_OPT_REFERRALS, 0);
            ldap_set_option($this->LDAPConnection, LDAP_OPT_PROTOCOL_VERSION, 3);
            ldap_set_option($this->LDAPConnection, LDAP_OPT_SIZELIMIT, 33);

            $this->LDAPBind = ldap_bind($this->LDAPConnection, $this->Domain."\\".$this->User, $this->Password);
            $this->Filters = str_replace("#LOGIN#",$this->User, $this->Filters);
            $result = ldap_search($this->LDAPConnection, $this->LDAPTree, $this->Filters, $this->Attributes);
            $data = ldap_get_entries($this->LDAPConnection, $result);
            return array("UserName"=>$data[0]["cn"][0],"Login"=>$data[0]["samaccountname"][0],"Email"=>(isset($data[0]["mail"]))?$data[0]["mail"][0]:null);
            
        }
        return array("UserName"=>"","Login"=>"","Email"=>"");
    }
    public function __destruct(){
    }
}
?>