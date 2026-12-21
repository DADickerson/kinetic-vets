<?php
/* Page title bar - used by page.php, single.php, index.php and the archive templates. */
if (is_home()) {
	$kv_title = get_the_title(get_option('page_for_posts')) ?: 'News';
} elseif (is_search()) {
	$kv_title = 'Search results';
} elseif (is_archive()) {
	$kv_title = get_the_archive_title();
} else {
	$kv_title = get_the_title();
}
?>
<div class="page-title uk-section uk-section-small uk-section-primary">
	<div class="uk-container">
		<h1 class="uk-margin-remove"><?php echo $kv_title; ?></h1>
	</div>
</div>
