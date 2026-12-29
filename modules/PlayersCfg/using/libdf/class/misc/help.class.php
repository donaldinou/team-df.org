<?php
 using('misc/StringBuilder', EXT_CLASS);
 
 class Help 
 {
 	var $title;
	var $content;
	
	var $buffer;
	
	function Help() 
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
					$this->buffer->append('<div id="help_link">');
		 				$this->buffer->append('<a 
							href="javascript:void(0);" 
							onclick="toggleHelp();" 
							title="Cliquer pour maximiser/minimiser">
								<img src="webroot/img/aide.png" alt="'._HELP_ALT_IMG.'" title="" />
						</a>');
						$this->buffer->append('&nbsp;');
		 			$this->buffer->append('</div>');
					
					$this->buffer->append('<div id="help" style="overflow: visible; display: none;">');
		 				$this->buffer->append('<table id="help_table" class="designed_table" cellpadding="1" cellspacing="0">
		 				<tbody>
		 					<tr>
		 						<th colspan="2" align="left">');
									$this->buffer->append($this->title);
								$this->buffer->append('</th>
		 					</tr>
		 					<tr>
		 						<td class="indended">');
		 							$this->buffer->append($this->content);
								$this->buffer->append('</td>
		 					</tr>
		 				</tbody>
		 				</table>
		 			</div>');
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