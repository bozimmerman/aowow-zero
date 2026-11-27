{include file='header.tpl'}

	<div id="main">
		<div id="main-precontents"></div>
		<div id="main-contents" class="main-contents">

			<script type="text/javascript">
				{include file='bricks/allcomments.tpl'}
				{if $doc}
				var g_pageInfo = {ldelim}type: {$page.type}, typeId: {$page.typeid}, name: '{$doc.title|escape:"quotes"}'{rdelim};
				{/if}
				g_initPath({$page.path});
			</script>

			<div class="text">

				{if $doc}
				<h1>{$doc.title|escape:"html"}</h1>

				<div class="pad"></div>
				{$doc.text}
				<div class="pad"></div>

				<small class="q0">{#Last_updated#}: {$doc.updated} &nbsp;|&nbsp; <a href="?pages">{#Pages#}</a></small>
				{else}
				<h1>{#Page_not_found#}</h1>
				<p><a href="?pages">{#Pages#}</a></p>
				{/if}

			</div>

			<div id="tabs-generic"></div>
			<div id="listview-generic" class="listview"></div>
			<script type="text/javascript">
				var tabsRelated = new Tabs({ldelim}parent: ge('tabs-generic'){rdelim});
				new Listview({ldelim}template: 'comment', id: 'comments', name: LANG.tab_comments, tabs: tabsRelated, parent: 'listview-generic', data: lv_comments{rdelim});
				tabsRelated.flush();
			</script>

			{if $doc}
				{include file='bricks/contribute.tpl'}
			{/if}

		</div>
	</div>

{include file='footer.tpl'}
