<?php
$custompost = 'bds';
$namefillter = 'duocdat';
function wisdom_filter_tracked_plugins() {
    global $typenow;
    global $wp_query;
    global $custompost;
    global $namefillter;
      if ( $typenow == $custompost ) { // Your custom post type slug
        $items = array( 
            'Đã được đặt' => 'Đã được đặt', 
            'Chưa được đặt' => 'Chưa được đặt'
        ); // Options for the filter select field
        $current_plugin = '';
        if( isset( $_GET['duocdat'] ) ) {
          $current_plugin = $_GET['duocdat']; // Check if option has been selected
        } ?>
        <select name="<?php echo $namefillter; ?>" id="<?php echo $namefillter; ?>">
          <option value="all" <?php selected( 'all', $current_plugin ); ?>><?php _e( 'Tất cả tình trạng' ); ?></option>
          <?php foreach( $items as $key=>$value ) { ?>
            <option value="<?php echo esc_attr( $key ); ?>" <?php selected( $key, $current_plugin ); ?>><?php echo esc_attr( $key ); ?></option>
          <?php } ?>
        </select>
    <?php }
  }
  add_action( 'restrict_manage_posts', 'wisdom_filter_tracked_plugins' );

  
function wisdom_sort_plugins_by_slug( $query ) {
    global $pagenow;
    global $custompost;
    global $namefillter;
    // Get the post type
    $post_type = isset( $_GET['post_type'] ) ? $_GET['post_type'] : '';
    if ( is_admin() && $pagenow=='edit.php' && $post_type == $custompost && isset( $_GET[$namefillter] ) && $_GET[$namefillter] !='all' ) {
        $query->query_vars['meta_key'] = $namefillter;
        $query->query_vars['meta_value'] = $_GET[$namefillter] != 'Chưa được đặt' ? $_GET[$namefillter] :'';
        $query->query_vars['meta_compare'] = '=';
    }
}
add_filter( 'parse_query', 'wisdom_sort_plugins_by_slug' );