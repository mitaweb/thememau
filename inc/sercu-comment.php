<?php
add_filter('comment_form_field_url', '__return_false');
remove_filter('comment_text', 'make_clickable', 9);
function remove_links( $comment_text) {
    $regexp = "<a\s[^>]*href=(\"??)([^\" >]*?)\\1[^>]*>(.*)<\/a>";
    if(preg_match_all("/$regexp/siU", $comment_text, $matches)) {
        // $matches[2] = array of link addresses
        // $matches[3] = array of link text - including HTML code
        if(count($matches[2]) > 0){
            return null;
        }
    }
    $allowed_html = array(
        'br'     => array(),
        'em'     => array(),
        'strong' => array()
	);
	$content = wp_kses( $comment_text, $allowed_html );

    return $content;
}
add_filter( 'get_comment_text', 'remove_links', 2);