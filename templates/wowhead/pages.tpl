{include file='header.tpl'}

	<div id="main">
		<div id="main-precontents"></div>
		<div id="main-contents" class="main-contents">

			<script type="text/javascript">
				g_initPath({$page.path});
			</script>

			<div class="text">

				<h1>{#Pages#}</h1>

				<div class="pad"></div>

				{if $docs}
				<ul>
					{foreach from=$docs item=doc}
					<li>
						<a href="?page={$doc.slug|escape:"url"}">{$doc.title|escape:"html"}</a>
						<small class="q0">({$doc.updated})</small>
					</li>
					{/foreach}
				</ul>
				{else}
				<p>{#No_pages_yet#}</p>
				{/if}

			</div>

			<div class="clear"></div>

		</div>
	</div>

{include file='footer.tpl'}
