<?php
class Uploads extends Directories{
    /**
     * @var string $FieldName
     * Field Name
     */
    private $FieldName = null;
    /**
     * @var bool $Multiple
     * Multiple files
     */
    private $Multiple = false;
    /**
     * @var int $MaxSize
     * Max size to upload
     */
    public $MaxSize = 5242880;
    /**
     * @var string $FileName
     * Name of file to upload
     */
    public $FileName = null;
    /**
     * @var string $TempFName
     * Temporary file name
     */
    public $TempFName = null;
    /**
     * @var int $FileSize
     * Size of file
     */
    public $FileSize = 0;
    /**
     * @var string $FileType
     * Type of file
     */
    public $FileType = null;
    /**
     * @var string $FileExt
     * Extension of file
     */
    public $FileExt = null;
    /**
     * @var array $Allowed_Extensions
     * Extensions allowed
     */
    public $Allowed_Extensions = null;
    /**
     * @var bool $Debug
     * Show messages
     */
    public $Debug = true;
    /**
     * @var bool $Display_Errors
     * Show only errors
     */
    public $Display_Errors = true;
    /**
     * @var array $Files
     * List all files that will be uploaded
     */
    public $Files = array();
    /**
     * @var bool $Replace
     * Replace if file already exists
     */
    public $Replace = true;
    private $Destiny = null;
    /**
     * Carrega as informações básicas do arquivo a ser carregado para servidor e verifica se o arquivo é válido.
     * @param string $Field Nome do input tipe 'file' do html
     * @return void
     */
    public function __construct(string $Field, string $Destiny){
        $this->FieldName = $Field;
        if(count($_FILES[$Field]['name']) == 1){
            $this->FileName = $_FILES[$Field]['name'][0];
            $this->TempFName = $_FILES[$Field]['tmp_name'][0];
            $this->FileSize = $_FILES[$Field]['size'][0];
            $this->FileType = $_FILES[$Field]['type'][0];
            $this->Destiny = $Destiny;
            $VExt = explode(".",$this->FileName);
            $Ext = end($VExt);
            $this->FileExt = strtolower($Ext);
            if(!$this->Replace){
                if(file_exists($Destiny.$this->FileName))
                    $this->FileName = $this->NEW_FILENAME($this->FileName,$this->FileExt);
                else
                    $this->FileName = $this->FileName;
            }
            else
                $this->FileName = $this->FileName;
            array_push($this->Files, $this->FileName);
        }
        else{
            for($i = 0; $i < count($_FILES[$Field]['name']); $i++){
                $this->FileName = $_FILES[$this->FieldName]['name'][$i];
                array_push($this->Files, $this->FileName);
            }
            $this->Multiple = true;
        }
    }
    /**
     * Faz o upload do arquivo selecionado para o caminho indicado no servidor.
     * @param string $Destiny Destino do arquivo no servidor
     * @return string
     */
    public function UPLOAD_FILE(string $Destiny){
        try{
            if($this->Multiple){
                for($i = 0; $i < count($_FILES[$this->FieldName]['name']); $i++){
                    $this->FileName = $_FILES[$this->FieldName]['name'][$i];
                    $VExt = explode(".",$this->FileName);
                    $Ext = end($VExt);
                    $this->FileExt = strtolower($Ext);
                    if(!$this->Replace){
                        if(file_exists($Destiny.$_FILES[$this->FieldName]['name'][$i])){
                            $this->FileName = $this->NEW_FILENAME($_FILES[$this->FieldName]['name'][$i],$this->FileExt);}
                        else
                            $this->FileName = $_FILES[$this->FieldName]['name'][$i];
                    }
                    else
                        $this->FileName = $_FILES[$this->FieldName]['name'][$i];
                    $this->TempFName = $_FILES[$this->FieldName]['tmp_name'][$i];
                    if($_FILES[$this->FieldName]['size'][$i] > $this->MaxSize){
                        if($this->Display_Errors)
                            throw new Exception("File size exceeded 5 MB.",1);
                        else if($this->Debug)
                            echo array("Message"=>"Tamanho do arquivo excede 5 MB.","Code"=>1);
                    }
                    if(!in_array($this->FileExt, $this->Allowed_Extensions)){
                        if($this->Display_Errors)
                            throw new Exception("File extension not allowed.",2);
                        else if($this->Debug){
                            return array("Message"=>"Extensão de arquivo não permitida.","Code"=>2);
                        }
                    }
                    if(!move_uploaded_file($this->TempFName,$Destiny.$this->FileName)){
                        if($this->Display_Errors)
                            throw new Exception("Upload fail.",3);
                        else if($this->Debug)
                            return array("Message"=>"Falha ao carregar o arquivo.","Code"=>3);
                    }
                }
            }
            else{
                if($this->FileSize > $this->MaxSize){
                    if($this->Display_Errors)
                        throw new Exception("File size exceeded 5 MB.",1);
                    else if($this->Debug)
                        return array("Message"=>"Tamanho do arquivo excede 5 MB.","Code"=>1);
                }
                if(!in_array($this->FileExt, $this->Allowed_Extensions)){
                    if($this->Display_Errors)
                        throw new Exception("File extension not allowed.",2);
                    else if($this->Debug){
                        return array("Message"=>"Extensão de arquivo não permitida.","Code"=>2);
                    }
                }
                if(move_uploaded_file($this->TempFName, $Destiny.$this->FileName)){
                    return array("Message"=>"Arquivo carregado com sucesso.","Code"=>0);
                }
                else{
                    if($this->Display_Errors)
                        throw new Exception("Upload fail.",3);
                    else if($this->Debug)
                        return array("Message"=>"Falha ao carregar o arquivo.","Code"=>3);
                }
            }
        }
        catch(\Exception $ex){
            throw new Exception($ex->getMessage());
        }
    }
    public function GET_FILE_NAME(){
        return $this->FileName;
    }
    public function NEW_FILENAME($FileName,$FileExt){
        $Dir = $this->LIST_DIRECTORY();
        while(in_array($FileName,$Dir)){
            $FileName = chr(rand(65,90)) . chr(rand(65,90)) . chr(rand(65,90)) . chr(rand(65,90)) . chr(rand(65,90)). chr(rand(65,90)). chr(rand(65,90)).".".$FileExt;
        }
        return $FileName;
    }
    public function compress($source, $destination, $quality) {
 
        $info = getimagesize($source);
     
        if ($info['mime'] == 'image/jpeg') 
            $image = imagecreatefromjpeg($source);
     
        elseif ($info['mime'] == 'image/gif') 
            $image = imagecreatefromgif($source);
     
        elseif ($info['mime'] == 'image/png') 
            $image = imagecreatefrompng($source);
     
        imagejpeg($image, $destination, $quality);
     
        return $destination;
    }
    public function __destruct(){
    }

}
?>