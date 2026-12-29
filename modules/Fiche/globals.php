<?php
global $nuked, $language, $tableOfFilter, $tableOfOrder, $tableOfContent, $arrayOfFlags, $arrayOfAssists, $drawFilter;

$tableOfFilter  = array(
                        0 => 'pseudo',
                        1 => 'kill',
                        2 => 'assists',
                        3 => 'dead',
                        4 => 'ratio',
                        5 => 'war_win',
                        6 => 'war_lost',
                        7 => 'war_ratio',
                        8 => 'percent_ratio',
                        9 => 'percent_war',
                        10 => 'flags',
                        11 => 'count_war',
                        12 => 'war_draw',
                        13 => 'point',
                        14 => 'count_mvp',
                        15 => 'count_lvp',
                  );
                  
$tableOfOrder   = array(
                        0 => 'DESC',
                        1 => 'ASC',
                  );

$tableOfContent = array (
                          0 => array(
                                      'name'    => _NICK,
                                      'align'   => 'left',
                                      'filter'  => 'pseudo',
                                      'order'   => '',
                                      'display' => '',
                                      'prefix'  => '',
                                      'suffix'  => '',
                                      'range'   => 0,
                                    ),
                          1 => array(
                                      'name'    => _SHORTKILL,
                                      'align'   => 'center',
                                      'filter'  => 'kill',
                                      'order'   => '',
                                      'display' => '',
                                      'prefix'  => '',
                                      'suffix'  => '',
                                      'range'   => 3,
                                    ),
                          2 => array(
                                      'name'    => _SHORTDEAD,
                                      'align'   => 'center',
                                      'filter'  => 'dead',
                                      'order'   => '',
                                      'display' => '',
                                      'prefix'  => '',
                                      'suffix'  => '',
                                      'range'   => 4,
                                    ),
                          3 => array(
                                      'name'    => _RATIO,
                                      'align'   => 'center',
                                      'filter'  => 'ratio',
                                      'order'   => '',
                                      'display' => '',
                                      'prefix'  => '',
                                      'suffix'  => '',
                                      'range'   => 5,
                                    ),
                          4 => array(
                                      'name'    => _PERCENTRATIO,
                                      'align'   => 'center',
                                      'filter'  => 'percent_ratio',
                                      'order'   => '',
                                      'display' => '',
                                      'prefix'  => '',
                                      'suffix'  => '',
                                      'range'   => 6,
                                            ),
                          5 => array(
                                      'name'    => _WARWIN,
                                      'align'   => 'center',
                                      'filter'  => 'war_win',
                                      'order'   => '',
                                      'display' => '',
                                      'prefix'  => '',
                                      'suffix'  => '',
                                      'range'   => 7,
                                    ),
                          6 => array(
                                      'name'    => _WARLOST,
                                      'align'   => 'center',
                                      'filter'  => 'war_lost',
                                      'order'   => '',
                                      'display' => '',
                                      'prefix'  => '',
                                      'suffix'  => '',
                                      'range'   => 8,
                                    ),
                          7 => array(
                                      'name'    => _WARRATIO,
                                      'align'   => 'center',
                                      'filter'  => 'war_ratio',
                                      'order'   => '',
                                      'display' => '',
                                      'prefix'  => '',
                                      'suffix'  => '',
                                      'range'   => 10,
                                    ),
                          8 => array(
                                      'name'    => _PERCENTWARS,
                                      'align'   => 'center',
                                      'filter'  => 'percent_war',
                                      'order'   => '',
                                      'display' => '',
                                      'prefix'  => '',
                                      'suffix'  => '',
                                      'range'   => 11,
                                    ),
                          9 => array(
                                      'name'    => _SHORTWAR,
                                      'align'   => 'center',
                                      'filter'  => 'count_war',
                                      'order'   => '',
                                      'display' => '',
                                      'prefix'  => '',
                                      'suffix'  => '',
                                      'range'   => 12,
                                    ),
                          10 => array(
                                      'name'    => _WARDRAW,
                                      'align'   => 'center',
                                      'filter'  => 'war_draw',
                                      'order'   => '',
                                      'display' => '',
                                      'prefix'  => '',
                                      'suffix'  => '',
                                      'range'   => 9,
                                    ),
                          11 => array(
                                      'name'    => _POINTS,
                                      'align'   => 'center',
                                      'filter'  => 'point',
                                      'order'   => '',
                                      'display' => '',
                                      'prefix'  => '',
                                      'suffix'  => '',
                                      'range'   => 15,
                                    ),
                          12 => array(
                                      'name'    => _MVP,
                                      'align'   => 'center',
                                      'filter'  => 'count_mvp',
                                      'order'   => '',
                                      'display' => '',
                                      'prefix'  => '',
                                      'suffix'  => '',
                                      'range'   => 13,
                                    ),
                          13 => array(
                                      'name'    => _LVP,
                                      'align'   => 'center',
                                      'filter'  => 'count_lvp',
                                      'order'   => '',
                                      'display' => '',
                                      'prefix'  => '',
                                      'suffix'  => '',
                                      'range'   => 14,
                                    ),
                    );
                    
$arrayOfFlags = array(
                        'name'    => _FLAGS2,
                        'align'   => 'center',
                        'filter'  => 'flags',
                        'order'   => '',
                        'display' => '',
                        'prefix'  => '',
                        'suffix'  => '',
                        'range'   => 1,
                      );
$arrayOfAssists = array(
                        'name'    => _ASSISTS,
                        'align'   => 'center',
                        'filter'  => 'assists',
                        'order'   => '',
                        'display' => '',
                        'prefix'  => '',
                        'suffix'  => '',
                        'range'   => 2,
                        );
                        
$drawFilter = 'ratio';

  /**
   * Add by Donald Sort function for arrayOfContent
   */ 
  function sortContent($a, $b) {
    if ($a['range'] == $b['range']) {
        return 0;
    }
    return ($a['range'] < $b['range']) ? -1 : 1;
  }
?>
