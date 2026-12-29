<?php
class NukedLayout extends PageLayout 
{
  
  function NukedLayout()
  {
    //
  }
  
	function fetchPagedLinks($parent, $queryVars) {
	
		$currentPage = $parent->getPageNumber();
		$totalPages = $parent->fetchNumberPages();
		$str = '';
		
    $previousPage = (!$parent->isFirstPage()) ? $currentPage - 1 : 1;
    $nextPage = (!$parent->isLastPage()) ? $currentPage + 1 : $totalPages;

		if($totalPages >= 1) {
		
			$str .= '<span style="font-weight: bold;">Page:</span>';
			
      if (!$parent->isFirstPage())
			{
        $str .= ' <span><a href="?Paginated[page]='.$previousPage.''.$queryVars.'"> &#x3C; </a></span>';
      }
      
      for($i = 1; $i <= $totalPages; $i++) 
      {
		    //breakeable
        if($i < 1) { continue; }
        if($i > $totalPages) { break; }
        //
        
        if ($currentPage == $i)
		    {
          $str .= ' <span style="font-weight: bold;"> ['.$i.']</span>';
        }
        else
        {
          $str .= ' <span><a href="?Paginated[page]='.$i.''.$queryVars.'"> '.$i.'</a></span>';
        }
        $str .= ($i != $totalPages) ? '<span> </span>' : '';
				
			}
			
			if (!$parent->isLastPage())
			{
        $str .= ' <span><a href="?Paginated[page]='.$nextPage.''.$queryVars.'"> &#x3E; </a></span>';
      }
			
			
		}

		return $str;
	}
}
?>