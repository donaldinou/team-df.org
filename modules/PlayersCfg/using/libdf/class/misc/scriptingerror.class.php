<?php
 using('string/StringBuilder', EXT_CLASS);
 
 class ScriptingError 
 {
 	var $title;
	var $content;
	
	var $buffer;
	
	function ScriptingError() 
	{
 		$this->title = '';
		$this->content = '';
		$this->buffer = new StringBuilder();
 	}
	
	function display()
	{
		//echo addHelper('help');
		$this->buffer->clean('');
		ob_start();
				$this->buffer->append('<noscript>');
				$this->buffer->append('<div class="scriptingerror">');
				$this->buffer->append('<table class="designed_table" cellspacing="0" cellpadding="1" align="center">');
				$this->buffer->append('<tbody>');
				$this->buffer->append('	<tr>');
				$this->buffer->append('		<th>');
				$this->buffer->append($this->title);
				$this->buffer->append('		</th>');
				$this->buffer->append('	</tr>');
				$this->buffer->append('	<tr class="tr_scriptingerror">');
				$this->buffer->append('		<td align="left">');
				$this->buffer->append($this->content);
				$this->buffer->append('		</td>');
				$this->buffer->append('	</tr>');
				$this->buffer->append('</tbody>');
				$this->buffer->append('</table>');
				$this->buffer->append('</div>');
				$this->buffer->append('</noscript>');
			echo $this->buffer->toString();
		ob_end_flush();
	}
	
	function getTitle()
	{
		return $this->title;
	}
	
	function getContent()
	{
		return $this->content;
	}
	
	function setTitle($value)
	{
		if (is_string($value) && !empty($value))
		{
			$this->title = $value;
		}
	}
	
	function setContent($value)
	{
		if (is_string($value) && !empty($value))
		{
			$this->content = $value;
		}
	}
 }
?>