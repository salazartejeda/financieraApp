<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
define("MAJOR", 'CORDOBAS');
define("MINOR", 'PAISA');
class Amounttowords {

	public function Index(){}
	
	   var $pounds;
	   var $pence;
	   var $major;
	   var $minor;
	   var $words = '';
	   var $number;
	   var $magind;
	   var $units = array('','uno','dos','tres','cuatro','cinco','seis','siete','ocho','nueve');
	   var $teens = array('dies','once','doce','trece','catorce','quince','dieciseis','diecisiete','dieciocho','diecinueve');
	   var $tens = array('','dies','veinte','treinta','cuarenta','cincuenta','sesenta','setenta','ochenta','noventa');
	   var $mag = array('','mil','millón','billón','trillón');
	  
	  function toWords($amount, $major=MAJOR, $minor=MINOR) {
			 
             $this->major = $major;
             $this->minor = $minor;
             $this->number = number_format($amount,2);
             list($this->pounds,$this->pence) = explode('.',$this->number);
             $this->words = " $this->major ";//$this->pence$this->minor
             if ($this->pounds==0)
                 $this->words = "cero $this->words";
             else {
                 $groups = explode(',',$this->pounds);
                 $groups = array_reverse($groups);
				 for ($this->magind=0; $this->magind<count($groups); $this->magind++) {
                      if (($this->magind==1)&&(strpos($this->words,'ciento') === false)&&($groups[0]!='000'))
                           $this->words = ' y ' . $this->words;
                      $this->words = $this->_build($groups[$this->magind]).$this->words;
                 }
				 
             }
			 echo $this->words;
    }
    function _build($n) {
             $res = '';
             $na = str_pad("$n",3,"0",STR_PAD_LEFT);
             if ($na == '000') return '';
             //if ($na{0} != 0)
             //    $res = ' '.$this->units[$na{0}] . ' ciento';
             //if (($na{1}=='0')&&($na{2}=='0'))
             //     return $res . ' ' . $this->mag[$this->magind];
             //$res .= $res==''? '' : ' y';
             //$t = (int)$na{1}; $u = (int)$na{2};
             //switch ($t) {
             //        case 0: $res .= ' ' . $this->units[$u]; break;
             //        case 1: $res .= ' ' . $this->teens[$u]; break;
             //        default:$res .= ' ' . $this->tens[$t] . ' ' . $this->units[$u] ; break;
            // }
             $res .= ' ' . $this->mag[$this->magind];
             return $res;
    }
	
}

/* End of file Myhelpers.php */