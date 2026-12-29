<?
/**
 * The interface which specifies the behaviour all page layout classes must implement
 * PageLayout is a part of Paginated and can reference programmer defined layouts
 */

class PageLayout 
{
	function PageLayout()
	{
    trigger_error('Instatiation of public interface Interface not allowed', E_USER_NOTICE);
  }
	
  function fetchPagedLinks($parent, $queryVars)
  {
    trigger_error('Missing implementation of PageLayout::fetchPagedLinks', E_USER_NOTICE);
  }
}
?>
