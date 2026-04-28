<?php



	/* === Template Function === */



	require_once('functions/base.php');

	require_once('functions/menus.php');






add_filter('wpcf7_autop_or_not', '__return_false');
// disable for posts
add_filter('use_block_editor_for_post', '__return_false', 10);

// disable for post types
add_filter('use_block_editor_for_post_type', '__return_false', 10);


if( function_exists('acf_add_options_page') ) {

    acf_add_options_page(array(
        'page_title'    => 'Theme General Settings',
        'menu_title'    => 'Theme Settings',
        'menu_slug'     => 'theme-general-settings',
        'capability'    => 'edit_posts',
        'redirect'      => false
    ));

    acf_add_options_sub_page(array(
        'page_title'    => 'Theme Header Settings',
        'menu_title'    => 'Header',
        'parent_slug'   => 'theme-general-settings',
    ));

    acf_add_options_sub_page(array(
        'page_title'    => 'Theme Footer Settings',
        'menu_title'    => 'Footer',
        'parent_slug'   => 'theme-general-settings',
    ));
    remove_filter ('acf_the_content', 'wpautop');

}
  // Allow SVG
// Fix file type and extension checks for WordPress
add_filter('wp_check_filetype_and_ext', function ($data, $file, $filename, $mimes) {
	global $wp_version;

	// Only modify for WordPress 4.7.1, or remove condition if supporting all versions
	if ($wp_version !== '4.7.1') {
		return $data;
	}

	$filetype = wp_check_filetype($filename, $mimes);

	return [
		'ext'             => $filetype['ext'],
		'type'            => $filetype['type'],
		'proper_filename' => $data['proper_filename'],
	];
}, 10, 4);

// Allow SVG uploads by adding the MIME type
function cc_mime_types($mimes)
{
	$mimes['svg']  = 'image/svg+xml';  // Allow SVG files
	$mimes['svgz'] = 'image/svg+xml'; // Allow compressed SVG files
	return $mimes;
}
add_filter('upload_mimes', 'cc_mime_types');


function custom_date_format($date) {
    return date('F j, Y', strtotime($date));
}
function get_estimated_reading_time($post_id = null) {
    $post_id  = $post_id ?: get_the_ID();
    $content  = get_post_field('post_content', $post_id);
    $word_cnt = str_word_count(strip_tags($content));

    $minutes            = ceil($word_cnt / 200);   // 200 wpm baseline
    $formatted_minutes  = sprintf('%02d', $minutes); // 01‑09, 10+

    return $formatted_minutes . ' min read';
}

// Force full-size image on Cart page
add_filter( 'woocommerce_cart_item_thumbnail', function( $thumbnail, $cart_item, $cart_item_key ) {
    return $cart_item['data']->get_image( 'full' ); 
}, 10, 3 );

// Add product thumbnail to checkout order review without cropping
add_filter( 'woocommerce_cart_item_name', 'add_product_thumbnail_checkout', 10, 3 );
function add_product_thumbnail_checkout( $product_name, $cart_item, $cart_item_key ) {
    if ( is_checkout() ) {
        // Use full image OR a custom size that isn't cropped
        $thumbnail = $cart_item['data']->get_image( 'full' ); 
        $product_name = '<div class="checkout-product-thumb">' . $thumbnail . '</div> ' . $product_name;
    }
    return $product_name;
}



add_filter( 'woocommerce_get_breadcrumb', 'custom_checkout_breadcrumb', 20, 2 );
function custom_checkout_breadcrumb( $crumbs, $breadcrumb ) {
    if ( is_checkout() && ! is_wc_endpoint_url() ) {
        $cart_page_id = wc_get_page_id( 'cart' );
        if ( $cart_page_id > 0 ) {
            $cart_crumb = array(
                get_the_title( $cart_page_id ),
                get_permalink( $cart_page_id )
            );
            // Insert Cart breadcrumb before Checkout
            array_splice( $crumbs, count($crumbs) - 1, 0, array($cart_crumb) );
        }
    }
    return $crumbs;
}

