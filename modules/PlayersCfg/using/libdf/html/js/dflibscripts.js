function hideShow(id) {
  $('#'+id).slideToggle('slow');
}

function msgBox(text, type)
{
  switch (type)
  {
    case 'CONFIRM':
      alert(text);
      break;
    
    default: 
      alert('autre');
  }
}

/**
 * Identique a la fonction empty en php
 * @param {Object} chaine
 */
function empty(chaine) {
    if (chaine=="" || chaine==0 || chaine=="0" || chaine==null || chaine==false || chaine.valueOf==0)   
        return true;
    else
        return false;
}

/**
 * Supprime le caractère {string} avant et après str (par defaut string = '\s+')
 * @param {Object} str
 * @param {Object} string
 */
function trimChar(str, string) {
    if (empty(string)) {
        string="\\s+";
    }
    var regExpBeginning = new RegExp("^"+string+"");
    var regExpEnd       = new RegExp(""+string+"$");
    return str.replace(regExpBeginning, "").replace(regExpEnd, "");
}

/**
 * Vérifie que c'est bien un entier
 * @param {Object} chaine
 */
function isInt(chaine) { 
    RE = /^\d+$/; 
    // Si on ne trouve pas dans le champ l'expression reguliere recherchee 
    if (!RE.test(chaine)) { 
        return(false); 
    } else { 
        return(true); 
    } 

}

/**
 * Vérifie que c'est bien un entier
 * @param {Object} chaine
 */
function isFloat(chaine) { 
    RE = /^((\d+(\.\d*)?)|((\d*\.)?\d+))$/; 
    // Si on ne trouve pas dans le champ l'expression reguliere recherchee 
    if (!RE.test(chaine)) { 
        return(false); 
    } else { 
        return(true); 
    } 

}