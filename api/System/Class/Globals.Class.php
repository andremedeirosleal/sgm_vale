<?php
class Globals {
    /**
     * Retorna um JSON pronto para ser usado pelo plugin SweetAlert do JS
     * @param string $Title Título da mensagem
     * @param string $Content Conteúdo da mensagem
     * @param int $Tipo Tipo da mensagem :
     * ************
     * 0-> Warning (default)
     * ************
     * 1-> Error
     * ************
     * 2-> Success
     * ************
     * 3-> Info
     * @param string $CustomIcon Icone customizado a ser exibido na mensagem
     */
    public static function Message_Json(string $Title, string $Content, int $Type = 0, string $CustomIcon = ""){
        switch ($Type) {
            case 0:
                $icon = "warning";
                break;
            case 1:
                $icon = "error";
                break;
            case 2:
                $icon = "success";
                break;
            case 3:
                $icon = "info";
                break;
            default:
                $icon = "warning";
                break;
        }
        return json_encode(array("title" => $Title, "text" => $Content, "icon" => $icon, "imageUrl" => $CustomIcon));
    }
    /**
     * Verifica se uma determinada variável é nula ou vazia
     * @param mixed $value Valor a ser verificado
     * @return bool
     */
    public function isNullOrEmpty($value){
        if(is_object($value)) return $this->isObjectEmpty($value);
        return $value == "" || $value == null || empty($value) ? true : false;
    }
    /**
     * Verifica se um determinado valor está presente em uma chave específica de um array associativo
     * @param mixed $needle Valor procurado
     * @param string $needle_field Chave do array
     * @param array $haystack Vetor onde serrá procurado
     * @return boolean
     */
    public function in_array_field($needle, $needle_field, $haystack){
        $count = count($haystack);
        for ($i = 0; $i < $count; $i++) {
            if ($haystack[$i][$needle_field] == $needle) {
                return true;
            }
        }
        return false;
    }
    /**
     * Acrescenta um valor a uma chave específica de um array associativo
     * @param mixed $needle Valor a ser adicionado
     * @param string $needle_field Chave do array
     * @param array $haystack Vetor
     * @param mixed $reference Valor de referência
     * @param string $reference_field Chave do vetor de referência
     * @return void
     */
    public function array_push_field($needle, $needle_field, &$haystack, $reference = null, $reference_field = null){
        if ($reference != null && $reference_field == null) {
            throw new Exception("Referencie field cannot be empty.");
        }
        $count = count($haystack);
        $itens = array();
        for ($i = 0; $i < $count; $i++) {
            if ($reference != null) {
                if ($haystack[$i][$reference_field] == $reference) {
                    if (is_array($haystack[$i][$needle_field])) {
                        $itens = $haystack[$i][$needle_field];
                        $itens[] = $needle;
                    } else {
                        $itens[] = $haystack[$i][$needle_field];
                        $itens[] = $needle;
                    }
                    $haystack[$i][$needle_field] = $itens;
                }
            } else {
                if (is_array($haystack[$i][$needle_field])) {
                    $itens = $haystack[$i][$needle_field];
                    $itens[] = $needle;
                } else {
                    $itens[] = $haystack[$i][$needle_field];
                    $itens[] = $needle;
                }
                $haystack[$i][$needle_field] = $itens;
            }
        }
    }
    public static function getCurrentUri(){
        $Uri = $_SERVER['REQUEST_URI'];
        $Uri = explode("/", $Uri);
        $Uri = array_filter($Uri);
        return $Uri;
    }
    /**
     * Verifica se o objeto está vazio
     * @param object $object Objeto a ser verificado
     */
    public function isObjectEmpty(object $object){
        $isEmpty = [];
        foreach($object as $Variable => $Value){
            if($this->isNullOrEmpty($Value)) $isEmpty[] = true;
            else $isEmpty[] = false;
        }
        if(count(array_unique($isEmpty)) === 1 && array_unique($isEmpty)[0]) return true;
        return false;
    }
    /**
     * Converte um array em um objeto
     * @param array $array Vetor a ser convertido
     * @return object
     */
    public function arrayToObject(array $array){
        if($this->isNullOrEmpty($array)) return null;
        return (object)$array;
    }
    public static function MapToObject(array $array){
        return self::arrayToObject($array);
    }
}
?>