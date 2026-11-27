{include file='header.tpl'}

	<div id="main">
		<div id="main-precontents"></div>
		<div id="main-contents" class="main-contents">

			<script type="text/javascript">
				g_initPath({$page.path});
			</script>

			<div class="text">

				<h1>{#Documents#}</h1>

				<p>
					<a href="?admin=new">{#New_document#}</a>
					&nbsp;|&nbsp; <a href="?pages">{#View_all#}</a>
				</p>

				{if $errors}
				<div class="q1">
					{foreach from=$errors item=error}
						{$error|escape:"html"}<br />
					{/foreach}
				</div>
				{/if}

				{if $docs}
				<table style="width: 100%">
					<tr>
						<th align="left">{#Title#}</th>
						<th align="left">{#Slug#}</th>
						<th align="left">{#Author#}</th>
						<th align="left">{#Last_updated#}</th>
						<th align="left">{#Actions#}</th>
					</tr>
					{foreach from=$docs item=row}
					<tr>
						<td>{$row.title_loc0|escape:"html"}</td>
						<td><a href="?page={$row.slug|escape:"url"}">{$row.slug|escape:"html"}</a></td>
						<td>{$row.author|escape:"html"}</td>
						<td>{if $row.updated}{$row.updated}{else}{$row.time}{/if}</td>
						<td>
							<a href="?admin=edit&amp;id={$row.id}">{#Edit#}</a>
							<form method="post" action="?admin=delete" style="display: inline" onsubmit="return confirm('{#Delete_confirm#}')">
								<input type="hidden" name="csrf" value="{$csrf}" />
								<input type="hidden" name="id" value="{$row.id}" />
								<input type="submit" value="{#Delete#}" />
							</form>
						</td>
					</tr>
					{/foreach}
				</table>
				{else}
				<p>{#No_pages_yet#}</p>
				{/if}

			</div>

			<div class="clear"></div>

		</div>
	</div>

{include file='footer.tpl'}
