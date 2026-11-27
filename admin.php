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
 * Administration of free-form web documents (table `aowow_pages`).
 *
 * URL: ?admin              document list
 *      ?admin=new          empty editor
 *      ?admin=edit&id=N    editor for document N
 *      ?admin=save         (POST) insert or update
 *      ?admin=delete       (POST) delete
 *
 * index.php already refuses to route here unless $_SESSION['roles'] == 2
 * (gmlevel > 0, see CheckPwd() in kernel.php). The check below also keeps
 * direct requests to admin.php out.
 */

if (!isset($_SESSION['roles']) || intval($_SESSION['roles']) !== 2) {
    // "./" so a direct request for admin.php does not redirect to itself
    header('Location: ./?account=signin');
    exit;
}

$smarty->config_load($conf_file, 'admin');

// БД
global $DB;

$action = isset($_REQUEST['admin']) ? $_REQUEST['admin'] : '';
$errors = array();

// Values shown in the editor; filled from POST when a save failed,
// otherwise from the database.
$doc = array(
    'id' => 0,
    'slug' => '',
    'title_loc0' => '',
    'title_loc8' => '',
    'text_loc0' => '',
    'text_loc8' => '',
    'author' => isset($_SESSION['username']) ? $_SESSION['username'] : ''
);

// CSRF token, used by the editor form and by the delete buttons
if (empty($_SESSION['admin_csrf']))
    $_SESSION['admin_csrf'] = bin2hex(random_bytes(16));

/**
 * @return boolean
 */
function admin_csrf_ok() {
    return isset($_POST['csrf'])
            && !empty($_SESSION['admin_csrf'])
            && hash_equals($_SESSION['admin_csrf'], $_POST['csrf']);
}

// Сохранение документа
if ($action === 'save' and $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!admin_csrf_ok())
        $errors[] = $smarty->get_config_vars('Invalid_request');

    $doc['id'] = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $doc['slug'] = strtolower(trim(isset($_POST['slug']) ? $_POST['slug'] : ''));
    $doc['title_loc0'] = trim(isset($_POST['title_loc0']) ? $_POST['title_loc0'] : '');
    $doc['title_loc8'] = trim(isset($_POST['title_loc8']) ? $_POST['title_loc8'] : '');
    $doc['text_loc0'] = isset($_POST['text_loc0']) ? $_POST['text_loc0'] : '';
    $doc['text_loc8'] = isset($_POST['text_loc8']) ? $_POST['text_loc8'] : '';
    $doc['author'] = trim(isset($_POST['author']) ? $_POST['author'] : '');

    if (!preg_match('/^[a-z0-9][a-z0-9_-]{0,63}$/', $doc['slug']))
        $errors[] = $smarty->get_config_vars('Slug_invalid');

    if ($doc['title_loc0'] === '')
        $errors[] = $smarty->get_config_vars('Title_required');

    // Слаг должен быть уникальным
    if ($DB->selectCell('SELECT id FROM ?_aowow_pages WHERE slug=? AND id<>?d LIMIT 1', $doc['slug'], $doc['id']))
        $errors[] = $smarty->get_config_vars('Slug_taken');

    if (!$errors) {
        if ($doc['id'] > 0) {
            $old = $DB->selectRow('SELECT slug FROM ?_aowow_pages WHERE id=?d LIMIT 1', $doc['id']);
            if (!$old) {
                $errors[] = $smarty->get_config_vars('Page_not_found');
            } else {
                $DB->query('
					UPDATE ?_aowow_pages
					SET slug=?, title_loc0=?, title_loc8=?, text_loc0=?, text_loc8=?, author=?, updated=NOW()
					WHERE id=?d
					LIMIT 1
				', $doc['slug'], $doc['title_loc0'], $doc['title_loc8'], $doc['text_loc0'], $doc['text_loc8'], $doc['author'], $doc['id']
                );

                // The slug is part of the cache key
                if ($old['slug'] !== $doc['slug'])
                    delete_cache(20, $old['slug']);
            }
        } else {
            $DB->query('
				INSERT INTO ?_aowow_pages (slug, title_loc0, title_loc8, text_loc0, text_loc8, author, updated)
				VALUES (?, ?, ?, ?, ?, ?, NOW())
			', $doc['slug'], $doc['title_loc0'], $doc['title_loc8'], $doc['text_loc0'], $doc['text_loc8'], $doc['author']
            );

            $doc['id'] = intval($DB->selectCell('SELECT id FROM ?_aowow_pages WHERE slug=? LIMIT 1', $doc['slug']));
        }
    }

    if (!$errors) {
        delete_cache(20, $doc['slug']);
        delete_cache(21, 'x');

        header('Location: ?admin=edit&id=' . $doc['id'] . '&saved=1');
        exit;
    }
}

// Удаление документа
if ($action === 'delete' and $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!admin_csrf_ok()) {
        $errors[] = $smarty->get_config_vars('Invalid_request');
    } else {
        $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
        $old = $DB->selectRow('SELECT slug FROM ?_aowow_pages WHERE id=?d LIMIT 1', $id);
        if ($old) {
            $DB->query('DELETE FROM ?_aowow_pages WHERE id=?d LIMIT 1', $id);
            delete_cache(20, $old['slug']);
            delete_cache(21, 'x');
        }
        header('Location: ?admin');
        exit;
    }
}

// Show database values only when this is not a failed save
if ($action === 'edit') {
    $row = $DB->selectRow('
		SELECT id, slug, title_loc0, title_loc8, text_loc0, text_loc8, author
		FROM ?_aowow_pages
		WHERE id=?d
		LIMIT 1
	', intval(isset($_GET['id']) ? $_GET['id'] : 0));

    if ($row)
        $doc = $row;
    else
        $errors[] = $smarty->get_config_vars('Page_not_found');
}

$mode = ($action === 'edit' or $action === 'new' or ($action === 'save' and $errors)) ? 'edit' : 'list';

global $page;
$page = array(
    'Mapper' => false,
    'Book' => false,
    'Title' => $smarty->get_config_vars('Documents') . ' - ' . $smarty->get_config_vars('Admin'),
    'tab' => 0,
    'type' => 0,
    'typeid' => 0,
    'path' => '[]'
);
$smarty->assign('page', $page);

$smarty->assign('mode', $mode);
$smarty->assign('errors', $errors);
$smarty->assign('csrf', $_SESSION['admin_csrf']);
$smarty->assign('saved', isset($_GET['saved']));
$smarty->assign('doc', $doc);

if ($mode === 'list') {
    $smarty->assign('docs', $DB->select('
		SELECT id, slug, title_loc0, title_loc8, author, time, updated
		FROM ?_aowow_pages
		ORDER BY slug ASC
	'));
}

// Количество MySQL запросов
$smarty->assign('mysql', $DB->getStatistics());

$smarty->display($mode === 'edit' ? 'admin_edit.tpl' : 'admin.tpl');
