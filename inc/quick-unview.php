<?php
global $quicks_arr_un;
$quicks_arr_un = [
    'un_an_mobile' => [
        "name" => "Bỏ ẩn mobile",
        "type" => "checkbox",
        "value" => 1,
    ],
    'un_an_laptop' => [
        "name" => "Bỏ ẩn laptop",
        "type" => "checkbox",
        "value" => 1,
    ],
];

add_filter( 'manage_post_posts_columns', 'unview_columns' );
function unview_columns( $column_array ) {
    global $quicks_arr_un;
    foreach($quicks_arr_un as $key => $item) {
        $column_array[$key] = $item['name'];
    }
	return $column_array;
}


function unview_quick_edit_fields( $column_name, $post_type ) {
    global $quicks_arr_un;
    foreach($quicks_arr_un as $key => $item) {
        if($column_name == $key) { ?>
        <fieldset class="inline-edit-col-left">
            <div class="inline-edit-col">
                <label>
                    <span class=""><?php echo $item['name']; ?></span>
                    <input type="<?php echo $item['type']; ?>" value="<?php echo $item['value']; ?>" name="<?php echo $key; ?>">
                </label>
            </div>
        </fieldset>
        <?php }
    }
}


add_action( 'bulk_edit_custom_box',  'unview_quick_edit_fields', 10, 2 );
add_action( 'save_post', 'unview_bulk_edit_save' );
function unview_bulk_edit_save( $post_id ){
	if ( ! wp_verify_nonce( $_REQUEST[ '_wpnonce' ], 'bulk-posts' ) ) {
		return;
	}

    global $quicks_arr_un;
    foreach($quicks_arr_un as $key => $item) {
        $val = ! empty( $_REQUEST[ $key ] ) ? (int)$_REQUEST[ $key ] : 0;
        if($val && $key == 'un_an_mobile') delete_post_meta($post_id, 'an_mobile');
        elseif($val && $key == 'un_an_laptop') delete_post_meta($post_id, 'an_laptop');
    }

}