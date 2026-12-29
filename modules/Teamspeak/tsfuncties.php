<?
$imgpath = 'modules/Teamspeak/images/icones';

//Player Status edit by donald
function pl_status($pl_status) {
  global $imgpath;
  
  return '<img src="'.$imgpath.'/bullet_'. $pl_status .'.gif" alt="'.$pl_status.'" title="'.$pl_status.'"/>&nbsp;';
}
 
//Player Flags edit by Donald
function pl_flags($pl_flags, $ch_flags) {
  global $imgpath;
  
  if($ch_flags == 1) {
    $pl_flags += 100;
  }
  
  switch ($pl_flags) {
    case 4:
        return '<img src="'.$imgpath.'/r.gif" alt="R" title="R"/>';
      break;
      
    case 5:
      return '<img src="'.$imgpath.'/rca.gif" alt="R CA" title="R CA"/>';
      break;
      
    case 13:
      return '<img src="'.$imgpath.'/rsa.gif" alt="R SA" title="R SA"/>';
      break;
      
    case 100:
        return '<img src="'.$imgpath.'/uca.gif" alt="U CA" title="U CA"/>';
      break;
      
    case 104:
      return '<img src="'.$imgpath.'/rca.gif" alt="R CA" title="R CA"/>';
      break;
      
    case 105:
      return '<img src="'.$imgpath.'/rca.gif" alt="R CA" title="R CA"/>';
      break;
    
    case 113:
      return '<img src="'.$imgpath.'/rsaca.gif" alt="R SA CA" title="R SA CA"/>';
      break;
      
    default:
      return '<img src="'.$imgpath.'/u.gif" alt="U" title="U"/>';
      break;
  }
}
 
//Channel Flags
function ch_flags($nr)
{
 $ch_flags[0] = "&nbsp;(R)";
 $ch_flags[1] = "&nbsp;(U)";
 $ch_flags[2] = "&nbsp;(RM)";
 $ch_flags[3] = "&nbsp;(UM)";
 $ch_flags[4] = "&nbsp;(RP)";
 $ch_flags[5] = "&nbsp;(UP)";
 $ch_flags[6] = "&nbsp;(RMP)";
 $ch_flags[7] = "&nbsp;(UMP)";
 $ch_flags[8] = "&nbsp;(RS)";
 $ch_flags[9] = "&nbsp;(US)";
 $ch_flags[10] = "&nbsp;(RMS)";
 $ch_flags[11] = "&nbsp;(UMS)";
 $ch_flags[12] = "&nbsp;(RPS)";
 $ch_flags[13] = "&nbsp;(UPS)";
 $ch_flags[14] = "&nbsp;(RMPS)";
 $ch_flags[15] = "&nbsp;(UMPS)";
 $ch_flags[16] = "&nbsp;(RD)";
 $ch_flags[18] = "&nbsp;(RMD)";
 $ch_flags[20] = "&nbsp;(RPD)";
 $ch_flags[22] = "&nbsp;(RMPD)";
 $ch_flags[24] = "&nbsp;(RSD)";
 $ch_flags[26] = "&nbsp;(RMSD)";
 $ch_flags[28] = "&nbsp;(RPSD)";
 $ch_flags[30] = "&nbsp;(RMPSD)";

 return $ch_flags[$nr];
}

?>
