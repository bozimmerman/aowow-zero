<?php

/*
 * UDWBase: WOWDB Web Interface
 *
 * © UDW 2009-2011
 *
 * Released under the terms and conditions of the
 * GNU General Public License (http://gnu.org).
 *
 */

/**
 * Index of free-form web documents (table `aowow_pages`).
 *
 * URL: ?pages
 */

$smarty->config_load($conf_file, 'page');

global $DB;

$docs = get_pages_list();

global $page;
$page = array(
    'Mapper' => false,
    'Book' => false,
    'Title' => $smarty->get_config_vars('Pages'),
    'tab' => 3,
    'type' => 0,
    'typeid' => 0,
    'path' => '[]'
);
$smarty->assign('page', $page);

$smarty->assign('docs', $docs);

// Количество MySQL запросов
$smarty->assign('mysql', $DB->getStatistics());

$smarty->display('pages.tpl');
