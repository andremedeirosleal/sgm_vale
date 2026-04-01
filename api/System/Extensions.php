<?php
/**
 * Converte um array em um objeto
 * @param array $array Vetor a ser convertido
 * @return object
 */
function arrayToObject(array $array){
    if(isNullOrEmpty($array)) return null;
    return (object)$array;
}
/**
 * Verifica se uma determinada variável é nula ou vazia
 * @param mixed $value Valor a ser verificado
 * @return bool
 */
function isNullOrEmpty($value){
    if(is_numeric($value)) return false;
    if(is_object($value)) return isObjectEmpty($value);
    if(is_array($value)) return isArrayEmpty($value);
    return $value == "" || $value == null || empty($value) ? true : false;
}
/**
 * Verifica se um objeto está vazio
 * @param object $object Objeto a ser verificado
 * @return boolean
 */
function isObjectEmpty(object $object){
    $isEmpty = [];
    foreach($object as $Variable => $Value){
        if(isNullOrEmpty($Value)) $isEmpty[] = true;
        else $isEmpty[] = false;
    }
    if(count(array_unique($isEmpty)) === 1 && array_unique($isEmpty)[0]) return true;
    return false;
}
/**
 * Verifica se um objeto está vazio
 * @param array $array Objeto a ser verificado
 * @return boolean
 */
function isArrayEmpty(array $array){
    $isEmpty = [];
    foreach($array as $Variable => $Value){
        if(isNullOrEmpty($Value)) $isEmpty[] = true;
        else $isEmpty[] = false;
    }
    if(count(array_unique($isEmpty)) === 1 && array_unique($isEmpty)[0]) return true;
    return false;
}
/**
 * Verifica se um determinado valor está presente em uma chave específica de um array associativo
 * @param mixed $needle Valor procurado
 * @param string $needle_field Chave do array
 * @param array $haystack Vetor onde serrá procurado
 * @return boolean
 */
function in_array_field($needle, $needle_field, $haystack){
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
function array_push_field($needle, $needle_field, &$haystack, $reference = null, $reference_field = null){
    if ($reference != null && $reference_field == null) {
        throw new Exception("Referencie field cannot be empty when reference is not null.");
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
function ext_in_array(array $needle, array $haystack){
    $inArray = [];
    foreach($needle as $Element => $Value){
        if(in_array($Value, $haystack)) $inArray[] = true;
        else $inArray[] = false;
    }
    if(count(array_unique($inArray)) === 1 && array_unique($inArray)[0]) return true;
}
/**
 * Formata uma string de acordo com os argumentos fornecidos. (Equivalente ao string.format do C#)
 * @return string 
 */
function string_format(){
    $args = func_get_args();
    if (count($args) == 0) {
        return;
    }
    if(count($args) == 0) return $args[0];
    $format = array_shift($args);

    preg_match_all('/(?=\{)\{(\d+)\}(?!\})/', $format, $matches, PREG_OFFSET_CAPTURE);
    $offset = 0;
    foreach ($matches[1] as $data) {
        $i = $data[0];
        $format = substr_replace($format, @$args[$i], $offset + $data[1] - 1, 2 + strlen($i));
        $offset += strlen(@$args[$i]) - 2 - strlen($i);
    }
    return $format;
}
?>