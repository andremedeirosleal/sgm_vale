<?php
class Directories{
    /**
     * Directory to work with
     * @var object
     */
    private $DIR = null;
    /**
     * Name of directory
     * @var string
     */
    private $DIRNAME = null;
    /**
     * List of directory content.
     * @var array
     */
    private $DIRLIST = array();
    /**
     * Initialize directory class.
     * @return void
     */
    public function __construct($DirName){
        $this->DIRNAME = $DirName;
    }
    /**
     * Create a directory with informed mode.
     * @param int $Mode Permissions that user will have on directory after created.
     * @return object
     */
    public function CREATE_DIRECTORY(int $Mode){
        if(!is_dir($this->DIRNAME)){
            if($Mode != null)
                mkdir($this->DIRNAME,$Mode,true);
            else
                throw new Exception("You should informe the mode.");
        }
        else{
            throw new Exception("Directory already exists.");
        }
    }
    /**
     * Remove informed directory.
     * @return void
     */
    public function REMOVE_DIRECTORY(){
        if(is_dir($this->DIRNAME)){
            rmdir($this->DIRNAME);
        }
        else{
            throw new Exception("Directory does not exists.");
        }
    }
    /**
     * Open informed directory and get the content.
     * @return void
     */
    public function OPEN_DIRECTORY(){
        if(is_dir($this->DIRNAME)){
            $this->DIR = opendir($this->DIRNAME);
            while (($file = readdir($this->DIR)) !== false) {
                $this->DIRLIST[] = ["FileName"=>$file, filetype($this->DIRNAME.$file)];
            }
        }
        else{
            throw new Exception("Directory does not exists.");
        }
    }
    /**
     * Close informed directory.
     * @return void
     */
    public function CLOSE_DIRECTORY(){
        if($this->DIR)
            closedir($this->DIR);
    }
    /**
     * Simple directory content list.
     * @return array
     */
    public function LIST_DIRECTORY(array $filters = null){
        if($filters != null){
            $filter = implode(",",$filters);
            return glob("{$this->DIRNAME}*.{".$filter."}", GLOB_BRACE);
        }
        return scandir($this->DIRNAME);
    }
    /**
     * Detailed directory content list.
     * @return array
     */
    public function LIST_DIRECTORY_DETAILED(){
        return $this->DIRLIST;
    }
    public function __destruct(){
    }
}
?>