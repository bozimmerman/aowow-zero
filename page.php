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
 * Free-form web documents (table `aowow_pages`).
 *
 * URL: ?page=<slug>  or  ?page=<id>
 *
 * Numeric ids are supported because comment redirects go through
 * urlfromtype() in comment.php, which only has the numeric typeid.
 *
 * Document bodies are authored HTML and are printed unescaped, exactly like
 * the game data descriptions elsewhere on the site. Titles are escaped in the
 * template.
 */

require_once('includes/allcomments.php');

$smarty->config_load($conf_file, 'page');

$key = trim($podrazdel);
$is_id = ($key !== '' && ctype_digit($key));

// Cache keys end up in a filename, so keep them filesystem safe
// (slugs are restricted to [a-z0-9-] by convention anyway).
$cache_id = preg_replace('/[^a-zA-Z0-9_-]/', '_', $key);

$doc = ($key !== '') ? load_cache(20, $cache_id) : false;

if (!$doc && $key !== '') {
    // БД
    global $DB;

    $doc_cols = array('id', 'slug', 'title_loc0', 'title_loc8', 'text_loc0', 'text_loc8', 'time', 'updated');

    $row = $DB->selectRow('
		SELECT ?#
		FROM ?_aowow_pages
		WHERE ' . ($is_id ? 'id=?d' : 'slug=?') . '
		LIMIT 1
	', $doc_cols, $key);

    if ($row) {
        $locale = intval($_SESSION['locale']);

        $doc = array(
            'id'      => intval($row['id']),
            'slug'    => $row['slug'],
            'title'   => ($locale && $row['title_loc8'] !== '') ? $row['title_loc8'] : $row['title_loc0'],
            'text'    => ($locale && $row['text_loc8'] !== '') ? $row['text_loc8'] : $row['text_loc0'],
            'time'    => $row['time'],
            'updated' => $row['updated'] ? $row['updated'] : $row['time'],
        );

        save_cache(20, $cache_id, $doc);
    }
}

global $page;
$page = array(
    'Mapper' => false,
    'Book' => false,
    'Title' => ($doc ? $doc['title'] : $smarty->get_config_vars('Page_not_found')) . ' - ' . $smarty->get_config_vars('Pages'),
    'tab' => 3,
    'type' => 9,
    'typeid' => $doc ? $doc['id'] : 0,
    'path' => '[]'
);
$smarty->assign('page', $page);

// Комментарии
$smarty->assign('comments', $doc ? getcomments($page['type'], $page['typeid']) : array());

// Количество MySQL запросов
$smarty->assign('mysql', $DB->getStatistics());

$smarty->assign('doc', $doc);
$smarty->display('page.tpl');
