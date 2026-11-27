	<title>{if $page.Title}{$page.Title|escape:"html"} - {/if}{$app_name}</title>
	<meta http-equiv="Content-Type" content="text/html;charset=UTF-8">
	<link rel="SHORTCUT ICON" href="templates/wowhead/images/favicon.ico">

	<script src="templates/wowhead/js/locale_{$language}.js" type="text/javascript"></script>

	<link href="templates/wowhead/css/locale_{$language}.css" type="text/css" rel="stylesheet">
	<link href="templates/wowhead/css/global.css" type="text/css" rel="stylesheet">
{if $page.Mapper}
	<link href="templates/wowhead/css/Mapper.css" type="text/css" rel="stylesheet">
{/if}
{if $page.Book}<link rel="stylesheet" type="text/css" href="templates/wowhead/css/Book.css">{/if}

	<script src="templates/wowhead/js/global.js" type="text/javascript"></script>
	<script src="templates/wowhead/js/Markup.js" type="text/javascript"></script>
{if $page.Mapper}
	<script src="templates/wowhead/js/Mapper.js" type="text/javascript"></script>
{/if}
{if $page.Book}
	<script src="templates/wowhead/js/Book.js" type="text/javascript"></script>
{/if}
	<script type="text/javascript">
		var g_serverTime = new Date('{$smarty.now|date_format:"%Y/%m/%d %H:%M:%S"}');
		g_locale = {ldelim} id: {$locale}, name: '{$language}' {rdelim};
{if $user}
        g_user = {ldelim} id: {$user.id}, name: '{$user.name|escape:quotes}', roles: {$user.roles}, permissions: {$user.perms} {rdelim};
        g_characters = {$characters_json|default:'null'};
        if (g_characters && g_characters.length > 0) {ldelim}
                mn_characters.length = 0;
                for (var i = 0; i < g_characters.length; i++) {ldelim}
                        var ch = g_characters[i];
                        mn_characters.push([i + 1, ch.name + ' (' + ch.level + ')', '?character=' + ch.guid]);
                {rdelim}
                mn_characters.push([0, 'All Characters', '?characters']);
        {rdelim}
{else}
        {* Characters is hidden by the g_initHeader() loop when nobody is signed in, but the
           array must still be long enough to cover the tab ids checked by its switch -
           hence 4, not 2 (mn_path holds Database, Tools, Pages, Characters). *}
        mn_path.length = 4;
{/if}
{if $pages_json}
        var g_pages = {$pages_json};
        if (g_pages.length > 0) {ldelim}
                mn_pages.length = 0;
                mn_pages.push([, 'Browse']);
                for (var i = 0; i < g_pages.length; i++) {ldelim}
                        mn_pages.push([0, g_pages[i][0], g_pages[i][1]]);
                {rdelim}
                mn_pages.push([0, 'All Pages', '?pages']);
        {rdelim}
{/if}
{if isset($user) && $user.roles == 2}
        mn_pages.push([0, 'New page', '?admin=new']);
{/if}
	</script>
