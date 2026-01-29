<?php
/**
 * The searchform.php template.
 *
 */
$search_placeholder = lawgne_get_opts('search_field_placeholder', esc_html__('Search&hellip;', 'lawgne'));
?>
<form role="search" method="get" class="kng-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<input type="search" class="kng-search-field" placeholder="<?php echo esc_attr( $search_placeholder ); ?>" value="<?php echo get_search_query(); ?>" name="s" />
	<button type="submit" class="kng-search-submit" value=""><span class="kngi-search-400"></span></button>
</form>