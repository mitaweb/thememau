<?php
global $quicks_arr;
$quicks_arr = [
    'an_mobile' => [
        "name" => "Ẩn mobile",
        "type" => "checkbox",
        "value" => "anmobile",
    ],
    'an_laptop' => [
        "name" => "Ẩn laptop",
        "type" => "checkbox",
        "value" => "anlaptop",
    ],
];

add_filter( 'manage_post_posts_columns', 'misha_price_and_featured_columns' );
function misha_price_and_featured_columns( $column_array ) {
    global $quicks_arr;
    foreach($quicks_arr as $key => $item) {
        $column_array[$key] = $item['name'];
    }
	return $column_array;
}

add_action( 'manage_posts_custom_column', 'misha_populate_both_columns', 10, 2 );
function misha_populate_both_columns( $column_name, $post_id ) {
    global $quicks_arr;
    foreach($quicks_arr as $key => $item) {
        if($column_name == $key) {
            $an = get_post_meta( $post_id, $key, true );
			echo $an && $an == $item['value'] ? 'Đã ẩn' : '';
        }
    }
}

// quick_edit_custom_box allows to add HTML in Quick Edit
add_action( 'quick_edit_custom_box',  'misha_quick_edit_fields', 10, 2 );

function misha_quick_edit_fields( $column_name, $post_type ) {
    global $quicks_arr;
    foreach($quicks_arr as $key => $item) {
        if($column_name == $key) { ?>
        <fieldset class="inline-edit-col-left">
            <div class="inline-edit-col">
                <label>
                    <input type="<?php echo $item['type']; ?>" value="<?php echo $item['value']; ?>" name="<?php echo $key; ?>">
                    <span class="title"><?php echo $item['name']; ?></span>
                </label>
            </div>
        </fieldset>
        <?php }
    }
}

// save fields after quick edit
add_action( 'save_post', 'misha_quick_edit_save' );

function misha_quick_edit_save( $post_id ){

	// check inlint edit nonce
	if ( ! wp_verify_nonce( $_POST[ '_inline_edit' ], 'inlineeditnonce' ) ) {
		return;
	}

    global $quicks_arr;
    foreach($quicks_arr as $key => $item) {

        $val = ! empty( $_POST[ $key ] ) ? $_POST[ $key ] : '';
        // wp_die($val);
        update_post_meta( $post_id, $key, $val );
    }
}

// Function to render LiveChat JS code
function lh_add_livechat_js_code() { global $quicks_arr; ?>
<script>
jQuery( function( $ ){
    const wp_inline_edit_function = inlineEditPost.edit;
    // we overwrite the it with our own
    inlineEditPost.edit = function( post_id ) {
        // let's merge arguments of the original function
        wp_inline_edit_function.apply( this, arguments );
        // get the post ID from the argument
        if ( typeof( post_id ) == 'object' ) {
            post_id = parseInt( this.getId( post_id ) );
        }
        // add rows to variables
        const edit_row = $( '#edit-' + post_id )
        const post_row = $( '#post-' + post_id )
        <?php
        foreach($quicks_arr as $key => $item) { if($item['type'] == 'checkbox') {?>
            const <?php echo $key; ?> = $( '.column-<?php echo $key; ?>', post_row ).text() ? true : false;
            $( ':input[name="<?php echo $key; ?>"]', edit_row ).prop( 'checked', <?php echo $key; ?> );
            console.log('<?php echo $key; ?>',<?php echo $key; ?>);
            <?php }else{ ?>
            const <?php echo $key; ?> = $( '.column-<?php echo $key; ?>', post_row ).text();
            $( ':input[name="<?php echo $key; ?>"]', edit_row ).val( <?php echo $key; ?> );
        <?php }} ?>
    }
});
</script>
<?php
}
add_action( 'admin_footer', 'lh_add_livechat_js_code' ); // For back-end
// add_action( 'wp_footer', 'lh_add_livechat_js_code' ); // For front-end

add_action( 'bulk_edit_custom_box',  'misha_quick_edit_fields', 10, 2 );
add_action( 'save_post', 'misha_bulk_edit_save' );
function misha_bulk_edit_save( $post_id ){

	// check bulk edit nonce
	if ( ! wp_verify_nonce( $_REQUEST[ '_wpnonce' ], 'bulk-posts' ) ) {
		return;
	}

    global $quicks_arr;
    foreach($quicks_arr as $key => $item) {
        $val = ! empty( $_REQUEST[ $key ] ) ? $_REQUEST[ $key ] : '';
        update_post_meta( $post_id, $key, $val );
    }

}