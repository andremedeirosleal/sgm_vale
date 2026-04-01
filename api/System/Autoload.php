<?php
class Autoload{
    /**
     * Inicializa todo o sistema da API
     * @return void
     */
    public static function Init(){
        set_time_limit(0);
        self::InitDefines();
        self::InitIncludes();
        setlocale(LC_ALL, 'pt-BR', 'pt_BR.iso-8859-1', 'pt_BR.utf-8', 'portuguese');
        date_default_timezone_set("America/Sao_Paulo");
        //mb_internal_encoding("UTF-8");
    }
    /**
     * Inicializa as variáveis globais
     * @return void
     */
    private static function InitDefines(){
        //MySQL
        // define("MYSQL_HOST", "10.26.102.200");
        // define("MYSQL_USER", "sath");
        // define("MYSQL_PASS", "$@th");
        // define("MYSQL_PORT", 3306);
        // define("MYSQL_DATABASE", "GERAL");
        //Conexão MySQL Local
        define("MYSQL_LOCAL_HOST", "localhost");
        define("MYSQL_LOCAL_USER", "automacao");
        define("MYSQL_LOCAL_PASS", "@utomaca0");
        define("MYSQL_LOCAL_PORT", 3306);
        define("MYSQL_LOCAL_DATABASE", "GERAL");
        
        //Variables
        define("WEB_TITLE", "SGM");
        define("LDAP_SERVER","ldap://tovm.vale.br");
        //Paths
        define("CLASS_ROOT", dirname(__FILE__));
        define("ERROR_PATH", "Error/");
    }
    /**
     * Initialize include class files
     * @return void
     */
    private static function InitIncludes(){
        include_once ("Extensions.php");
        spl_autoload_extensions(".Class.php");
        if (function_exists("__autoload")) {
            spl_autoload_register("__autoload");
        }
        if (version_compare(PHP_VERSION, "5.3.0") >= 0) {
            return spl_autoload_register(array("Autoload","LoadFile"), true, true);
        } else {
            return spl_autoload_register(array("Autoload","LoadFile"));
        }
    }
    /**
     * Load class file by folder
     * @param string $ClassName Name of class
     * @return void
     */
    private static function LoadFile(string $ClassName){
        $extension = spl_autoload_extensions();
        $folder = self::LoadFolder($ClassName);
        if ($folder) {
            require_once($folder.$ClassName.$extension);
        }
    }
    /**
     * Load class file by folder and subfolders
     * @param string $ClassName Class name
     * @param string $sub Sub directory
     * @return void
     */
    private static function LoadFolder($ClassName, $sub = "/"){
        $extension = spl_autoload_extensions();
        $dir = dir(CLASS_ROOT.$sub);
        if (file_exists(CLASS_ROOT.$sub.$ClassName.$extension)) {
            return CLASS_ROOT.$sub;
        }
        while (false !== ($folder = $dir->read())) {
            if ($folder != "." && $folder != "..") {
                if (is_dir(CLASS_ROOT.$sub.$folder)) {
                    $subFolder = self::LoadFolder($ClassName, $sub.$folder."/");
                    if ($subFolder) {
                        return $subFolder;
                    }
                }
            }
        }
        $dir->close();
        return false;
    }
}
?>