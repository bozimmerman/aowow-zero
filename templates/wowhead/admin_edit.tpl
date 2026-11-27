{include file='header.tpl'}

	<div id="main">
		<div id="main-precontents"></div>
		<div id="main-contents" class="main-contents">

			<script type="text/javascript">
				g_initPath({$page.path});
			</script>

			<div class="text">

				<h1>{if $doc.id}{#Edit_document#}{else}{#New_document#}{/if}</h1>

				{if $saved}<div class="q2">{#Document_saved#}</div>{/if}

				{if $errors}
				<div class="q1">
					{foreach from=$errors item=error}
						{$error|escape:"html"}<br />
					{/foreach}
				</div>
				{/if}

				<form method="post" action="?admin=save">
					<input type="hidden" name="csrf" value="{$csrf}" />
					<input type="hidden" name="id" value="{$doc.id}" />

					<table>
						<tr>
							<td align="right">{#Slug#}:</td>
							<td>
								<input type="text" name="slug" value="{$doc.slug|escape:"html"}" maxlength="64" style="width: 20em" />
								<small class="q0">{#Slug_hint#}</small>
							</td>
						</tr>
						<tr>
							<td align="right">{#Author#}:</td>
							<td><input type="text" name="author" value="{$doc.author|escape:"html"}" maxlength="32" style="width: 12em" /></td>
						</tr>
						<tr>
							<td align="right">{#Title_enus#}:</td>
							<td><input type="text" name="title_loc0" value="{$doc.title_loc0|escape:"html"}" maxlength="255" style="width: 40em" /></td>
						</tr>
						<tr>
							<td align="right" valign="top">{#Body_enus#}:</td>
							<td><textarea name="text_loc0" rows="18" style="width: 100%">{$doc.text_loc0|escape:"html"}</textarea></td>
						</tr>
						<tr>
							<td align="right">{#Title_ruru#}:</td>
							<td><input type="text" name="title_loc8" value="{$doc.title_loc8|escape:"html"}" maxlength="255" style="width: 40em" /></td>
						</tr>
						<tr>
							<td align="right" valign="top">{#Body_ruru#}:</td>
							<td><textarea name="text_loc8" rows="10" style="width: 100%">{$doc.text_loc8|escape:"html"}</textarea></td>
						</tr>
						<tr>
							<td></td>
							<td>
								<input type="submit" value="{#Save#}" />
								<a href="?admin">{#Cancel#}</a>
								{if $doc.id}&nbsp;|&nbsp; <a href="?page={$doc.slug|escape:"url"}">{#View#}</a>{/if}
							</td>
						</tr>
					</table>
				</form>

				<p><small class="q0">{#Body_is_html#}</small></p>

			</div>

			<div class="clear"></div>

		</div>
	</div>

{include file='footer.tpl'}
