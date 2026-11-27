<?php
/**
 * TEMPORARY diagnostic page -- delete after use.
 * Reports what the *serving* process believes about the current session,
 * where it looks for templates, and whether the compiled header carries the Admin link.
 */
error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED);
ini_set('display_errors', 1);

include('includes/kernel.php');
session_start();

header('Content-Type: text/plain; charset=utf-8');

$smarty_dirs = array();
$s = new Smarty_UDWBase('wowhead');
$smarty_dirs = array(
    'template_dir' => $s->template_dir,
    'compile_dir'  => $s->compile_dir,
    'cache_dir'    => $s->cache_dir,
);

function out($k, $v) { printf("%-22s %s\n", $k . ':', is_bool($v) ? ($v ? 'true' : 'false') : (string)$v); }

out('PHP user', function_exists('posix_getpwuid') ? posix_getpwuid(posix_geteuid())['name'] : get_current_user());
out('cwd', getcwd());
out('__DIR__', __DIR__);
out('QUERY_STRING', $_SERVER['QUERY_STRING']);
out('SERVER_NAME', isset($_SERVER['SERVER_NAME']) ? $_SERVER['SERVER_NAME'] : '');
out('DOCUMENT_ROOT', isset($_SERVER['DOCUMENT_ROOT']) ? $_SERVER['DOCUMENT_ROOT'] : '');
out('SCRIPT_FILENAME', isset($_SERVER['SCRIPT_FILENAME']) ? $_SERVER['SCRIPT_FILENAME'] : '');
out('SESSION id', session_id());
out('SESSION name', isset($_SESSION['username']) ? $_SESSION['username'] : '(none)');
out('SESSION shapass', isset($_SESSION['shapass']) ? substr($_SESSION['shapass'], 0, 8) . '... (' . strlen($_SESSION['shapass']) . ' chars)' : '(none)');
out('SESSION roles', isset($_SESSION['roles']) ? var_export($_SESSION['roles'], true) : '(unset)');
out('remember_me cookie', isset($_COOKIE['remember_me']) ? 'present' : 'no');

if (isset($_SESSION['username']) && isset($_SESSION['shapass'])) {
    $u = CheckPwd($_SESSION['username'], $_SESSION['shapass']);
    if (is_array($u)) {
        out('CheckPwd', 'OK');
        out('  id', $u['id']);
        out('  name', $u['name']);
        out('  roles', var_export($u['roles'], true) . '  (template shows Admin link when == 2)');
    } else {
        out('CheckPwd', 'FAILED (returned ' . var_export($u, true) . ') -- session password no longer matches the realm DB');
    }
    $row = $rDB->selectRow('SELECT id, username, gmlevel FROM ?_account WHERE username=? LIMIT 1', $_SESSION['username']);
    if ($row) {
        out('DB row', 'id=' . $row['id'] . ' username=' . $row['username'] . ' gmlevel=' . $row['gmlevel']);
    } else {
        out('DB row', '(no row for that username)');
    }
} else {
    out('session', 'not signed in -- the Admin link only renders for a signed-in gmlevel>0 account');
}

echo "\n-- template files --\n";
foreach ($smarty_dirs as $k => $v) out($k, $v);

$tpl = rtrim($smarty_dirs['template_dir'], '/') . '/header.tpl';
out('header.tpl path', $tpl);
out('header.tpl exists', file_exists($tpl));
if (file_exists($tpl)) {
    out('header.tpl mtime', date('Y-m-d H:i:s', filemtime($tpl)));
    out('header.tpl has Admin', strpos(file_get_contents($tpl), '?admin') !== false);
}

$compiled = glob(rtrim($smarty_dirs['compile_dir'], '/') . '/*header.tpl.php');
out('compiled header files', count($compiled) ? count($compiled) : 0);
foreach ($compiled as $f) {
    out('  file', basename($f));
    out('  mtime', date('Y-m-d H:i:s', filemtime($f)));
    out('  has Admin branch', strpos(file_get_contents($f), '?admin') !== false);
}
if (!count($compiled)) {
    out('note', 'no compiled header yet -- Smarty will build it on the next page view; if it cannot write to compile_dir you get a blank/error page');
}
