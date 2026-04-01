<?php
class FileSystem{
    /**
     * Caminho do arquivo
     * @var string
     */
    private $Path = "";
    /**
     * Pasta do arquivo
     * @var string
     */
    private $Folder = "";
    /**
     * Nome do arquivo
     * @var string
     */
    private $FileName = "";
    /**
     * Tamanho do arquivo
     * @var int
     */
    private $FileSize = 0;
    /**
     * Conteúdo do arquivo
     * @var string
     */
    public $Content = "";
    /**
     * Extensão do arquivo
     * @var string
     */
    private $Extension = "";
    /**
     * Modos de leitura
     * ****
     * r   - Somente leitura
     * ****
     * r + - Leitura e escrita
     * ****
     * W   - Escrita
     * ****
     * w + - Leitura e escrita, caso o arquivo não exista, tenta criá-lo
     * ****
     * x   - Cria e abre apenas para escrever, se o arquivo existir retorna um Exception
     * ****
     * x + - Crie e abra para leitura e escrita; caso contrário, terá o mesmo comportamento de 'x'
     * @var string
     */
    private $Mode = "r";
    /**
     * Exibe mensagens do processo
     * @var bool
     */
    public $Debug = true;
    /**
     * Arquivo a ser manibulado no formato resource
     * @var resource
     */
    public $File = null;
    /**
     * Cria um objeto do tipo File
     * @param string $Path Caminho
     * @param int $Mode
     * Modos de leitura
     * ****
     * r  - Somente leitura
     * ****
     * r+ - Leitura e escrita
     * ****
     * W  - Escrita
     * ****
     * w+ - Leitura e escrita, caso o arquivo não exista, tenta criá-lo
     * ****
     * x  - Cria e abre apenas para escrever, se o arquivo existir retorna um Exception
     * ****
     * x+ - Crie e abra para leitura e escrita; caso contrário, terá o mesmo comportamento de 'x'
     * @return object
     */
    public function FILE(string $Path, string $Mode){
        try{
            $TMPPath = explode("/",$Path);
            $this->FileName = end($TMPPath);
            if(file_exists($Path))
            $this->FileSize = filesize($Path);
            $Info = pathinfo($Path);
            $this->Folder = $Info["dirname"];
            $this->Path = $Path;
            $this->Mode = $Mode;
            $TMPExtension = explode(".",$this->FileName);
            $this->Extension = strtolower(end($TMPExtension));
            if($this->Debug){
                print_r("Path: ".$this->Path."<br>");
                print_r("File Name: ".$this->FileName."<br>");
                print_r("File Length: ".$this->FileSize."<br>");
            }
        }
        catch(\Exception $ex){
            print_r($ex->getMessage());
        }
    }
    /**
     * Abre um arquivo específicado através de um objeto FILE
     * @return bool
     */
    public function FILE_OPEN(){
        if(strlen($this->Path)){
            $this->File = fopen($this->Path, $this->Mode);
            switch($this->Mode){
                case "r":
                case "r+":
                case "w+":
                case "x+":
                    if(is_readable($this->Path)){
                        return $this->File;
                    }
                    else{
                        throw new Exception("Can't read file. Maybe you don't have permission to access this file.");
                        return false;
                    }
                break;
                default:
                    if(is_writable($this->Path)){
                        return $this->File;
                    }
                    else{
                        throw new Exception("Can't write file on this path. Maybe you don't have permission to edit this file.");
                    }
                break;
            }
        }
        else{
            throw new Exception("No file selected.");
            return false;
        }
    }
    /**
     * Edita o arquivo específicado.
     * @return void
     */
    public function FILE_WRITE(){
        if(strlen($this->Content)){
            if($this->File){
                fwrite($this->File,$this->Content);
            }
            else{
                throw new Exception("File is not openned.");
            }
        }
        else throw new Exception("Content cannot be empty.");
    }
    /**
     * Lê o arquivo específicado.
     * @return void
     */
    public function FILE_READ(){
        if(file_exists($this->Path)){
            if($this->File)
                return file_get_contents($this->Path);
            else
                throw new Exception("File must be openned.");
        }
        else throw new Exception("File does not exists.");
    }
    /**
     * Remove o arquivo indicado se existir.
     * @return void
     */
    public function FILE_REMOVE(){
        if(file_exists($this->Path)){
            unlink($this->Path);
        }
    }
    /**
     * Fecha o arquivo específicado.
     * @return void
     */
    public function CLOSE_FILE(){
        return fclose($this->File);
    }
}
?>