<?
/**
 * The intention of the Paginated class is to manage the iteration of records
 * based on a specified page number usually addressed by a get parameter in the query string
 * and to use a layout interface to produce number pages based on the amount of elements
 */

using('pagination/PageLayout', EXT_CLASS);
using('pagination/TrailingLayout', EXT_CLASS);
using('pagination/NukedLayout', EXT_CLASS);

class Paginated
{

	var $rs;                  			//result set
	var $pageSize;                  //number of records to display
	var $pageNumber;                //the page to be displayed
	var $rowNumber;                 //the current row of data which must be less than the pageSize in keeping with the specified size
	var $offSet;
	var $layout;

	function Paginated($obj, $displayRows = 10, $pageNum = 1) {
		$this->setRs($obj);
		$this->setPageSize($displayRows);
		$this->assignPageNumber($pageNum);
		$this->setRowNumber(0);
		$this->setOffSet(($this->getPageNumber() - 1) * ($this->getPageSize()));
	}

	//implement getters and setters
	function setOffSet($offSet) {
		$this->offSet = $offSet;
	}

	function getOffSet() {
		return $this->offSet;
	}


	function getRs() {
		return $this->rs;
	}

	function setRs($obj) {
		$this->rs = $obj;
	}

	function getPageSize() {
		return $this->pageSize;
	}

	function setPageSize($pages) {
		$this->pageSize = $pages;
	}

	//accessor and mutator for page numbers
	function getPageNumber() {
		return $this->pageNumber;
	}

	function setPageNumber($number) {
		$this->pageNumber = $number;
	}

	//fetches the row number
	function getRowNumber() {
		return $this->rowNumber;
	}

	function setRowNumber($number) {
		$this->rowNumber = $number;
	}

	function fetchNumberPages() {
		if (!$this->getRs()) {
			return false;
		}
		
		$pages = ceil(count($this->getRs()) / (float)$this->getPageSize());
		return $pages;
	}

	//sets the current page being viewed to the value of the parameter
	function assignPageNumber($page) {
		if(($page <= 0) || ($page > $this->fetchNumberPages()) || ($page == "")) {
			$this->setPageNumber(1);
		}
		else {
			$this->setPageNumber($page);
		}
		//upon assigning the current page, move the cursor in the result set to (page number minus one) multiply by the page size
		//example  (2 - 1) * 10
	}

	function fetchPagedRow() {
		if((!$this->getRs()) || ($this->getRowNumber() >= $this->getPageSize())) {
			return false;
		}

		$this->setRowNumber($this->getRowNumber() + 1);
		$index = $this->getOffSet();
		$this->setOffSet($this->getOffSet() + 1);
		return $this->rs[$index];
	}

	function isFirstPage() {
		return ($this->getPageNumber() <= 1);
	}

	function isLastPage() {
		return ($this->getPageNumber() >= $this->fetchNumberPages());
	}

	/**
	 * <description>
	 * @return PageLayout <description>
	 */
	function getLayout() {
		return $this->layout;
	}

	/**
	 * <description>
	 * @param PageLayout <description>
	 */
	function setLayout($layout) {
		$this->layout = $layout;
	}

	//returns a string with the base navigation for the page
	//if queryVars are to be added then the first parameter should be preceeded by a ampersand
	function fetchPagedNavigation() {
		$layout = $this->getLayout();
		$num_args = func_num_args();
		$lst_args = func_get_args();
		$queryVars = '';
		foreach ($lst_args as $kele => $element)
		{
      $queryVars .= '&amp;'.$element;
    }
    $object = $layout->fetchPagedLinks($this, $queryVars);
    return $object;
	}//end writeNavigation
}//end Paginated
?>