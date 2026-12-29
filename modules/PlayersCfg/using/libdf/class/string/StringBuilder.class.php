<?php

mb_internal_encoding("UTF-8");

/**
 * StringBuilder.class.php
 * 
 * Une simple classe qui permet une manipulation �tendue des String
 * Cette classe est basé sur la classe StringBuider de Java.
 * StringBuilder a été codé pour PHP5, adapté pour PHP4.
 * 
 * Cette classe n'est pas destiné à être hérité
 * 
 * Created on 9 August. 07
 * 
 * @author AL pour Jouve
 * @version 1.1
 * 
 * @final
 * @todo ->Faire un tableau pour gérer les pointeurs
 */
class StringBuilder {

	/**
	 * @desc Tableau contenant les strings
	 * @private
	 */
	var $buffer;
	
	/**
	 * @desc Constructeur de la classe
	 * @param String $string String a concaténer (Retourne false si n'est pas un string)
	 * @return void
	 * @since 1.0 - 9 août 07
	 * @access public
	 */
	function StringBuilder($str="") {
		if (!is_string($str)) {
			return false;
		}
		$this->buffer = $str;
	}
	
	/**
	 * @desc Concaténe le String passer en paramêtre avec celui en mémoire
	 * @param String $str Le string a concaténer (retourne false si n'est pas un string ou est vide)
	 * @return void
	 * @since 1.0 - 9 août 07
	 * @access public 
	 */
	function append($str) {
		if (!is_string($str) || $str == null) {
			return false;
		}
		$this->buffer .= $str;
	}
	
	/**
	 * @desc Permet de passer une ligne dans le buffer
	 * @param string $type[optional]	le type de ligne
	 * @return 
	 */
	function appendLine($type="LINUX")
	{
		if (!is_string($type) || $type == null)
		{
			return false;
		}
		switch ($type) {
			case 'LINUX':
				$this->buffer .= "\n";
			break;
			
			default:
				;
			break;
		}
	}
	
	/**
	 * @desc Retourne la capacité courante
	 * @return int La capacity pour l'objet StringBuilder
	 * @since 1.0 - 9 août 07
	 * @access public
	 * @deprecated 1.1 - 15 août 07 (PHP ne gère pas encore les points unicode) @see length 
	 */
	function capacity() {
		return mb_strlen(mb_convert_encoding($this->buffer, 'UTF-8', 'auto'));
	}
	
	/**
	 * @desc Retourne le caractère spécifié pour l'index demandé
	 * @param int $index La position du caractère a retourné (Si n'est pas un entier, retourne faux)
	 * @return Char Le caractère demandé
	 * @since 1.0 - 9 août 07
	 * @access public
	 */
	function charAt($index) {
		if (!is_int($index)) {
			return false;
		}
		return $this->buffer[$index];
	}
	
	/**
	 * @desc Retourne le point de code unicode pour l'index spécifié
	 * @param int $index L'index du caractère dans le String (Retourne faux si l'index n'estpas un entier)
	 * @return int Le point de code unicode
	 * @since 1.0 - 9 août 07
	 * @access public
	 * @deprecated 1.0 - 9 août 07 (PHP ne gère pas encore les points unicode) @see charAt
	 */
	function codePointAt($index) {
		if (!is_int($index)) {
			return false;
		}
		return mb_strcut(mb_convert_encoding($this->buffer, 'UTF-8', 'auto'), $index, 1);
	}
	
	/**
	 * @desc Retourne le point de code unicode avant l'index spécifié
	 * @param int $index L'index du caractère dans le String
	 * @return int Le point de code unicode
	 * @since 1.0 - 9 août 07
	 * @access public
	 * @deprecated 1.0 - 9 août 07 (PHP ne gère pas encore les points unicode)
	 */
	function codePointBefore($index) {
		if (!is_int($index)) {
			return false;
		}
		return mb_strcut(mb_convert_encoding($this->buffer, 'UTF-8', 'auto'), $index--, 1);
	}
	
	/**
	 * @desc Retourne le point de code unicode apr�s l'index spécifié
	 * @param int $index L'index du caractère dans le String
	 * @return int Le point de code unicode
	 * @since 1.0 - 9 août 07
	 * @access public
	 * @deprecated 1.0 - 9 août 07 (PHP ne gère pas encore les points unicode)
	 */
	function codePointAfter($index) {
		if (!is_int($index)) {
			return false;
		}
		return mb_strcut(mb_convert_encoding($this->buffer, 'UTF-8', 'auto'), $index++, 1);
	}
	
	/**
	 * @desc Retourne le nombre de points de code unicode entre les index spécifiés
	 * @param int $beginIndex L'index de d�part du caractère dans le String (Retourne faux si n'est pas un entier)
	 * @param int $endIndex L'index de fin du carac�re dans le String (Retourne faux si n'est pas un entier)
	 * @return int Le nombre de point de code unicode
	 * @since 1.0 - 9 août 07
	 * @access public
	 * @deprecated 1.0 - 9 août 07 (PHP ne gère pas encore les points unicode)
	 */
	function codePointCount ($beginIndex, $endIndex) {
		if (!is_int($beginIndex) || !is_int($endIndex)) {
			return false;
		}
		return mb_strlen(mb_strcut(mb_convert_encoding($this->buffer, 'UTF-8', 'auto'), $beginIndex, $endIndex-$beginIndex));
	}
	
	/**
	 * @desc Supprime le caractère entre les deux index (inclus) pour le String en mémoire
	 * @param int $start La position de d�but
	 * @param int $end La position de fin
	 * @return StringBuilder L'objet StringBuilder
	 * @since 1.0 - 9 août 07
	 * @access public
	 */
	function delete($start, $end) {
		$this->buffer = substr_replace($this->buffer, '', $start, $end-$start);
		return $this;
	}
	
	/**
	 * @desc Supprime le caractère pour une position spécifié dans la s�quence
	 * @param int $index La position du caractère � supprim�
	 * @return StringBuilder L'Objet StringBuilder
	 * @since 1.0 - 9 août 07
	 * @access public
	 */
	function deleteCharAt($index) {
		$this->buffer = substr_replace($this->buffer, '', $index, 1);
		return $this;
	}
	
	/**
	 * @desc Supprime un String dans la chaine de caractère mise en mémoire (Case sensitive)
	 * Seule la premi�re occurence sera supprim�
	 * @param String $str Le string a supprimer
	 * @return StringBuilder Le String Builder
	 * @since 1.1 - 14 août 07
	 * @access public
	 */
	function deleteString($str) {
		$start	= strpos($this->buffer, $str);
		$this->buffer = substr_replace($this->buffer, '', $start, strlen($str));
		return $this;
	}
	
	/**
	 * @desc Supprime un String dans la chaine de caractère mise en mémoire
	 * Seule la premi�re occurence sera supprim�
	 * @param String $str Le string a supprimer
	 * @return StringBuilder Le String Builder
	 * @since 1.1 - 15 août 07
	 * @access public
	 */
	function deleteiString($str) {
		$start	= stripos($this->buffer, $str);
		$this->buffer = substr_replace($this->buffer, '', $start, strlen($str));
		return $this;
	}
	
	/**
	 * @desc Retourne l'index de la premi�re occurrence de la sous-cha�ne spécifiée. (Case sensitive)
	 * @param String $str Le string ou le char rechercher
	 * @param int $offset L'index ou commencer la recherche
	 * @return int $fromIndex L'index de la premi�re occurence trouv�
	 * @since 1.0 - 10 août 07
	 * @access public
	 */
	function indexOf($str, $fromIndex=0) {
		return strpos($this->buffer, $str, $fromIndex);
	}
	
	/**
	 * @desc Retourne l'index de la premi�re occurrence de la sous-cha�ne spécifiée.
	 * @param String $str Le string ou le char rechercher
	 * @param int $offset L'index ou commencer la recherche
	 * @return int $fromIndex L'index de la premi�re occurence trouv�
	 * @since 1.0 - 10 août 07
	 * @access public
	 */
	function iIndexOf($str, $fromIndex=0) {
		return stripos($this->buffer, $str, $fromIndex);
	}
	
	/**
	 * @desc Insere un String dans la sequence de caractère en cours 
	 * @param int $offset La position a laquelle on veut ins�rer le String
	 * @param String $str Le string a ins�rer
	 * @return StringBuilder Le StringBuilder
	 * @since 1.0 - 10 août 07
	 * @access public
	 */
	function insert($offset, $str){
		$leftPart		= substr($this->buffer, 0, $offset);
		$rightPart		= substr($this->buffer, $offset, strlen($this->buffer));
		$this->buffer	= $leftPart.$str.$rightPart;
		
		return $this;
	}
	
	/**
	 * @desc Retourne l'index du dernier caractère trouv� pour la chaine (ou le caractère) recherch�e (Case sensitive)
	 * @param String $str La chaine recherch�e
	 * @param int $fromIndex L'index ou commencer la recherche
	 * @return int L'index a l'extreme droite de la chaine recherch�e
	 * @since 1.0 - 10 août 07
	 * @access public
	 */
	function lastIndexOf($str, $fromIndex) {
		$pos	= strpos($this->buffer, $str, $fromIndex);
		if ($pos === false) {
			return false;
		}
		$len	= strlen($str);
		
		return $pos + ($len--);
	}
	
	/**
	 * @desc Retourne l'index du dernier caractère trouv� pour la chaine (ou le caractère) recherch�e
	 * @param String $str La chaine recherch�e
	 * @param int $fromIndex L'index ou commencer la recherche
	 * @return int L'index a l'extreme droite de la chaine recherch�e
	 * @since 1.1 - 15 août 07
	 * @access public
	 */
	function lastiIndexOf($str, $fromIndex) {
		$pos	= stripos($this->buffer, $str, $fromIndex);
		if ($pos === false) {
			return false;
		}
		$len	= strlen($str);
		
		return $pos + ($len--);
	}
	
	/**
	 * @desc Retourne la longueur du string en mémoire
	 * @return int La longueur du string en mémoire
	 * @since 1.0 - 5 août 07
	 * @access public
	 */
	function length() {
		return strlen($this->buffer);
	}
	
	/**
	 * @desc Remplace la chaine de caractère situ� dans l'encadrement par celle pass�e en argument (Case sensitive)
	 * @param int $start L'index du d�but
	 * @param int $end L'index de fin
	 * @param String $str La chaine de caractère pour le remplacement
	 * @return StringBuilder Le StringBuilder
	 * @since 1.0 - 10 août 07
	 * @access public
	 */
	function replace($start, $end, $str) {
		$this->buffer = substr_replace($this->buffer, $str, $start, $start-$end);
		return $this;
	}
	
	/**
	 * @desc Remplace le caractère a la position demand� par un autre (Case sensitive)
	 * Si le caractère est un chaine de caractère seul le premier caractère sera compt�
	 * @param int $index La position du caractère � supprimer
	 * @param Char $chr Le caractère de remplacement (ou String)
	 * @return StringBuilder Le StringBuilder
	 * @since 1.1 - 15 août 07
	 * @access public
	 */
	function replaceCharAt($index, $chr) {
		$this->buffer = substr_replace($this->buffer, $chr, $index, 1);
		return $this;
	}
	
	/**
	 * @desc Inverse l'ordre de sequence de la chaine de caractère en mémoire
	 * @return StringBuilder Le StringBuilder invers�
	 * @since 1.0 - 10 août 07
	 * @access public
	 */
	function reverse() {
		$this->buffer = strrev($this->buffer);
		return $this;
	}
	
	/**
	 * @desc Remplace le caractère spécifié pour l'index par celui pass� en argument
	 * @param int $index L'index pour le caractère du String en mémoire
	 * @param Char $ch Le caractère a remplacer (Si est un string seul le premier caractère sera pris)
	 * @return void
	 * @since 1.0 - 10 août 07
	 * @access public
	 * @deprecated 1.1 - 15 août 07 @see replaceCharAt
	 */
	function setCharAt($index, $ch) {
		if (strlen($ch) != 1) {
			$ch = $ch[0];
		}
		$this->buffer = substr_replace($this->buffer, $ch, $index, 1);
		
		return $this;
	}
	
	/**
	 * @desc Modifie la taille (en char) de la chaine de caractère en mémoire
	 * Si la taille indiquée est sup�rieur a celle en mémoire alors la taille en mémoire sera conserv�e
	 * @param int $newLength La nouvelle taille � affecter
	 * @return void
	 * @since 1.0 - 10 août 07
	 * @access public
	 */
	function setLength($newLength) {
		if ($newLength < strlen($this->buffer)) {
			$this->buffer = substr($this->buffer, 0, $newLength);
		}
	}
	
	/**
	 * @desc Retourne la s�quence de caractère entre l'intervalle et construit un nouveau String builder avec
	 * @param int $start L'index du d�but
	 * @param int $end L'index de fin
	 * @return StringBuilder Le StringBuilder avec la chaine de caractère demand� en param�tre constructeur
	 * @since 1.0 - 10 août 07
	 * @access public
	 */
	function subSequence($start, $end) {
		return new StringBuilder(substr($this->buffer, $start, $end-$start));
	}
	
	/**
	 * @desc Retourne un String contenant la sequence entre les intervalle
	 * @param int $start L'index du d�but
	 * @param int $end L'index de fin
	 * @return String Le String demand�
	 * @since 1.0 - 10 août 07
	 * @access public
	 */
	function substring($start, $end=null) {
		if ($end === null) {
			$end = strlen($this->buffer);
		}
		return substr($this->buffer, $start, $end-$start);
	}
	
	/**
	 * @desc Convertit le StringBuilder en String
	 * @return String le String en mémoire
	 * @since 1.0 - 9 août 07
	 * @access public
	 */
	function toString() {
		return $this->buffer;
	}
	
	/**
	 * @desc Convertit le StringBuilder en Unicode
	 * @return String Le string en mémoire
	 * @since 1.1 - 15 août 07
	 * @access public
	 * @deprecated 1.1 - 15 août 07 - PHP gère mal l'unicode @see toString
	 */
	function toUnicodeString() {
		return mb_convert_encoding($this->buffer, 'UTF-8', 'auto');
	}
	
	/**
	 * @desc Retourne la position courante du pointeur
	 * @return int La position du pointeur
	 * @since 1.0 - 9 août 07
	 * @access public
	 */
	function getCurrentPos(){
		return key($this->buffer);
	}
	
	/**
	 * @desc Retourne le caractère correspondant a la position courante du pointer
	 * @return Char Le caractère point�
	 * @since 1.0 - 9 août 07
	 * @access public
	 */
	function getCurrentChar() {
		return current($this->buffer);
	}

	/**
	 * @desc Retourne le caractère pr�c�dant le caractère point� par le pointeur
	 * @return Char Le caractère suivant
	 * @since 1.0 - 9 août 07
	 * @access public
	 */
	function getNextChar() {
		return next($this->buffer);
	}
	
	/**
	 * @desc Retourne le caractère succ�dant le caractère point� par le pointeur
	 * @return Char Le caractère suivant
	 * @since 1.0 - 9 août 07
	 * @access public
	 */
	function getPrevChar() {
		return prev($this->buffer);
	}
	
	/**
	 * @desc Retourne le dernier caractère de la chaine de caractère en m�m�oire
	 * @return Char Le dernier caractère
	 * @since 1.0 - 9 août 07
	 * @access public
	 */
	function getEndChar() {
		$len = strlen($this->buffer);
		return substr($this->buffer, ($len--), 1);
	}
	
	/**
	 * @desc Retourne le premier caractère de la chaine de caractère en m�m�oire
	 * @return Char Le premier caractère
	 * @since 1.0 - 9 août 07
	 * @access public
	 */
	function getFirstChar() {
		return substr($this->buffer, 0, 1);
	}
	
	/**
	 * @desc Reinitialiser leStringBuilder pour lui affecter un nouveau String (= clean with $str)
	 * @param $String $str Le string de remplacement
	 * @return void
	 * @since 1.0 - 10 août 07
	 * @access public
	 */
	function clean($str){
		$this->buffer = $str;
	}

	/**
	 * @desc Remet le pointer a l'index 0
	 * @return void
	 * @since 1.0 - 10 août 07
	 * @access public
	 */
	function resetPointer(){
		reset($this->buffer);
	}
}
?>