<?php
class TrailingLayout extends PageLayout 
{
  function TrailingLayout()
  {
    //
  }
  
	function fetchPagedLinks($parent, $queryVars) {
	
		$currentPage = $parent->getPageNumber();
		$totalPages = $parent->fetchNumberPages();
		$str = "";

		if($totalPages >= 1) {
		
			for($i = 1; $i <= $totalPages; $i++) {
		
				$str .= ' <a href="?Paginated[page]='.$i.''.$queryVars.'">Page '.$i.'</a>';
				$str .= $i != $totalPages ? ' | ' : '';
			}
		}

		return $str;
	}
}
?>