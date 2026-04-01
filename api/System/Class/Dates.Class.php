<?php
class Dates extends Globals{
  /**
   * Formata uma data
   * @param string $Date Data a ser formatada
   * @param string $Format Formato desejado
   * @return string
   */
  public static function Date_Format(string $Date, string $Format){
    $u_agent = $_SERVER['HTTP_USER_AGENT'];
    if (strpos($u_agent, 'Trident/7.0; rv:11.0') || strpos($u_agent, 'Edge')) {
      $Chars = array(chr(226), chr(128), chr(142), chr(130), chr(172), chr(197), chr(189));
      $Date = str_replace($Chars, "", $Date);
    }
    if (!$this->isNullOrEmpty($Date)) {
      $Date = str_replace("/", "-", $Date);
      $Date = strtotime($Date);
      return date($Format, $Date);
    }
  }
  /**
   * Converte um timestamp para um formato de data em string
   * @param int $timestamp Timestamp a ser convertido
   * @param string $format Formato desejado
   * @return string|null
   */
  public static function TimeStamp_Format(int $timestamp, string $Format){
    if (!$this->isNullOrEmpty($timestamp)) return date($Format, $timestamp);
    return null;
  }
  /**
   * Converte uma data para um timestamp (Mais utilizado quando a data vem do IE ou do Edge)
   * @param string $Datetime Data a ser convertida
   * @return int
   */
  public static function toTimeStamp(string $Datetime){
    $u_agent = $_SERVER['HTTP_USER_AGENT'];
    if (strpos($u_agent, 'Trident/7.0; rv:11.0') || strpos($u_agent, 'Edge')) {
      $Chars = array(chr(226), chr(128), chr(142), chr(130), chr(172), chr(197), chr(189));
      $Date = str_replace($Chars, "", $Datetime);
    }
    $Datetime = str_replace("/", "-", $Datetime);
    return strtotime($Datetime);
  }
  /**
   * Valida uma data de acordo com um formato selecionado
   * @param string $date Data a ser verificada
   * @param string $format Formato a ser verificado
   * @return bool
   */
  public static function validateDate($date, $format = 'Ymd H:i:s'){
    $d = DateTime::createFromFormat($format, $date);
    return $d && $d->format($format) == $date;
  }
  /**
   * Converte uma data a um formato de data compatível com o Excel
   * @param string $date Data a ser convertida
   * @param string $type Tipo de retorno (int ou float)
   * @param string $format Formato da data a ser validado
   * @return int|float|boolean
   */
  public static function DateToExcel($date, $type, $format = 'Y-m-d H:i'){
    if (!$this->validateDate($date, $format))
      return false;
    switch ($type) {
      case "float":
      case 0:
        return floatval(strtotime($date) / 86400);
        break;
      case "int":
      case 1:
        return intval(strtotime($date) / 86400);
        break;
    }
  }
  /**
   * Converte uma data do excel para um timestamp
   * @param mixed $date Data do Excel
   * @param string $type Tipo de retorno (int ou float)
   * @return int|float|boolean
   */
  public static function ExcelToTimestamp($date, $type){
    if (!is_numeric($date))
      return false;
    switch ($type) {
      case "float":
      case 0:
        return floatval($date * 86400);
        break;
      case "int":
      case 1:
        return intval($date * 86400);
        break;
    }
  }
  /**
   * Retorna a diferença em dias entre 2 datas
   * @param string $Date1 Primeira data 
   * @param string $Date2 Segunda data
   */
  public static function DateDiffDays($Date1, $Date2){
    $diff = (strtotime($Date1) - strtotime($Date2));
    return round($diff / 86400);
  }
  /**
   * Retorna a quantidade de dias existentes naquele mês
   * @param int $Month Mês
   * @param int $Year Ano
   * @return int
   */
  public static function Days_In_Month($Month, $Year){
    return cal_days_in_month(CAL_GREGORIAN, $Month, $Year);
  }
}
