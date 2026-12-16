<?php 
require_once('dB.php');

function assign_rand_value2($number)
{
// accepts 1 - 36
  switch($number)
  {
    case "1":
     $rand_value2 = "0";
    break;
    case "2":
     $rand_value2 = "1";
    break;
    case "3":
     $rand_value2 = "2";
    break;
    case "4":
     $rand_value2 = "3";
    break;
    case "5":
     $rand_value2 = "4";
    break;
    case "6":
     $rand_value2 = "5";
    break;
    case "7":
     $rand_value2 = "6";
    break;
    case "8":
     $rand_value2 = "7";
    break;
    case "9":
     $rand_value2 = "8";
    break;
    case "10":
     $rand_value2 = "9";
    break;
  }
return $rand_value2 ;
}

function get_rand_id2($length)
{
  if($length>0) 
  { 
  $rand_id2="";
   for($i=1; $i<=$length; $i++)
   {
   $number = mt_rand(1,10);
   $rand_id2 .= assign_rand_value2($number);
   }
  }
return $rand_id2;
} 
?>