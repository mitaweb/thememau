<?php
// Add this line at the top of your file, after the opening <?php tag
require_once(ABSPATH . 'wp-admin/includes/template.php');

flush_rewrite_rules();
function cptui_register_my_cpts() {

	/**
	 * Post Type: Product.
	 */

	$labels = [
		"name" => __( "Products", "custom-post-type-ui" ),
		"singular_name" => __( "Product", "custom-post-type-ui" ),
		"add_new" => __( "Add New", "custom-post-type-ui" ),
		"add_new_item" => __( "Add New Product", "custom-post-type-ui" ),
		"edit_item" => __( "Edit Product", "custom-post-type-ui" ),
		"new_item" => __( "New Product", "custom-post-type-ui" ),
		"view_item" => __( "View Product", "custom-post-type-ui" ),
		"view_items" => __( "View Products", "custom-post-type-ui" ),
		"search_items" => __( "Search Products", "custom-post-type-ui" ),
		"not_found" => __( "No products found", "custom-post-type-ui" ),
		"not_found_in_trash" => __( "No products found in trash", "custom-post-type-ui" ),
		"parent_item_colon" => __( "Parent Product:", "custom-post-type-ui" ),
		"all_items" => __( "All Products", "custom-post-type-ui" ),
		"archives" => __( "Product Archives", "custom-post-type-ui" ),
		"attributes" => __( "Product Attributes", "custom-post-type-ui" ),
		"insert_into_item" => __( "Insert into product", "custom-post-type-ui" ),
		"uploaded_to_this_item" => __( "Uploaded to this product", "custom-post-type-ui" ),
		"featured_image" => __( "Featured image", "custom-post-type-ui" ),
		"set_featured_image" => __( "Set featured image", "custom-post-type-ui" ),
		"remove_featured_image" => __( "Remove featured image", "custom-post-type-ui" ),
		"use_featured_image" => __( "Use as featured image", "custom-post-type-ui" ),
	];

	$args = [
		"label" => __( "Products", "custom-post-type-ui" ),
		"labels" => $labels,
		"description" => "",
		"public" => true,
		"publicly_queryable" => true,
		"show_ui" => true,
		"show_in_rest" => true,
		"rest_base" => "",
		"rest_controller_class" => "WP_REST_Posts_Controller",
		"has_archive" => false,
		"show_in_menu" => true,
		"show_in_nav_menus" => true,
		"delete_with_user" => false,
		"exclude_from_search" => false,
		"capability_type" => "post",
		"map_meta_cap" => true,
		"hierarchical" => false,
		"rewrite" => [ "slug" => "product", "with_front" => true ],
		"query_var" => true,
		"supports" => [ "title", "editor", "thumbnail" ],
		"show_in_graphql" => false,
	];

	register_post_type( "product", $args );
}
add_action( 'init', 'cptui_register_my_cpts' );

function cptui_register_my_taxes_product_cat() {

	/**
	 * Taxonomy: Product Categories.
	 */

	$labels = [
		"name" => __( "Product Categories", "custom-post-type-ui" ),
		"singular_name" => __( "Product Category", "custom-post-type-ui" ),
		"menu_name" => __( "Categories", "custom-post-type-ui" ),
		"all_items" => __( "All Categories", "custom-post-type-ui" ),
		"edit_item" => __( "Edit Category", "custom-post-type-ui" ),
		"view_item" => __( "View Category", "custom-post-type-ui" ),
		"update_item" => __( "Update Category", "custom-post-type-ui" ),
		"add_new_item" => __( "Add New Category", "custom-post-type-ui" ),
		"new_item_name" => __( "New Category Name", "custom-post-type-ui" ),
		"parent_item" => __( "Parent Category", "custom-post-type-ui" ),
		"parent_item_colon" => __( "Parent Category:", "custom-post-type-ui" ),
		"search_items" => __( "Search Categories", "custom-post-type-ui" ),
		"popular_items" => __( "Popular Categories", "custom-post-type-ui" ),
		"separate_items_with_commas" => __( "Separate categories with commas", "custom-post-type-ui" ),
		"add_or_remove_items" => __( "Add or remove categories", "custom-post-type-ui" ),
		"choose_from_most_used" => __( "Choose from the most used categories", "custom-post-type-ui" ),
		"not_found" => __( "No categories found", "custom-post-type-ui" ),
		"no_terms" => __( "No categories", "custom-post-type-ui" ),
		"items_list" => __( "Categories list", "custom-post-type-ui" ),
		"items_list_navigation" => __( "Categories list navigation", "custom-post-type-ui" ),
		"filter_by_search" => __( "Filter by search", "custom-post-type-ui" ),
		"filter_by_term" => __( "Filter by term", "custom-post-type-ui" ),
		"view_all" => __( "View all", "custom-post-type-ui" ),
	];

	$args = [
		"label" => __( "Product Categories", "custom-post-type-ui" ),
		"labels" => $labels,
		"public" => true,
		"publicly_queryable" => true,
		"hierarchical" => true,
		"show_ui" => true,
		"show_in_menu" => true,
		"show_in_nav_menus" => true,
		"query_var" => true,
		"rewrite" => [ 'slug' => 'product_cat', 'with_front' => true, ],
		"show_admin_column" => false,
		"show_in_rest" => true,
		"rest_base" => "product_cat",
		"rest_controller_class" => "WP_REST_Terms_Controller",
		"show_in_quick_edit" => false,
		"show_in_graphql" => false,
	];
	register_taxonomy( "product_cat", [ "product" ], $args );
}
add_action( 'init', 'cptui_register_my_taxes_product_cat' );




// Remove Nhóm SP base
add_filter('term_link', 'devvn_no_term_parents', 1000, 3);
function devvn_no_term_parents($url, $term, $taxonomy) {
    if($taxonomy == 'product_cat'){
        $term_nicename = $term->slug;
        $url = trailingslashit(get_option( 'home' )) . user_trailingslashit( $term_nicename, 'category' );
    }
    return $url;
}
// Add our custom Nhóm SP rewrite rules
add_filter('rewrite_rules_array', 'devvn_no_product_cat_parents_rewrite_rules');
function devvn_no_product_cat_parents_rewrite_rules($rules) {
    $new_rules = array();
    $terms = get_terms( array(
        'taxonomy' => 'product_cat',
        'post_type' => 'product',
        'hide_empty' => false,
    ));
    if($terms && !is_wp_error($terms)){
        foreach ($terms as $term){
            $term_slug = $term->slug;
            $new_rules[$term_slug.'/?$'] = 'index.php?product_cat='.$term_slug;
            $new_rules[$term_slug.'/page/([0-9]{1,})/?$'] = 'index.php?product_cat='.$term_slug.'&paged=$matches[1]';
            $new_rules[$term_slug.'/(?:feed/)?(feed|rdf|rss|rss2|atom)/?$'] = 'index.php?product_cat='.$term_slug.'&feed=$matches[1]';
        }
    }
    return $new_rules + $rules;
}




/**
 * Remove custom post type slug from URL.
 */
function remove_cpt_slug( $post_link, $post, $leavename ) {

    if ( $post->post_type != 'product' ) {
        return $post_link;
    } else {
        $post_link = str_replace( '/' . $post->post_type . '/', '/', $post_link );
        return $post_link;
    }
}
add_filter( 'post_type_link', 'remove_cpt_slug', 10, 3 );


// instruct wordpress on how to find posts from the new permalinks
function parse_request_remove_cpt_slug( $query_vars ) {

    // return if admin dashboard 
    if ( is_admin() ) {
        return $query_vars;
    }

    // return if pretty permalink isn't enabled
    if ( ! get_option( 'permalink_structure' ) ) {
        return $query_vars;
    }

    $cpt = 'product';

    // store post slug value to a variable
    if ( isset( $query_vars['pagename'] ) ) {
        $slug = $query_vars['pagename'];
    } elseif ( isset( $query_vars['name'] ) ) {
        $slug = $query_vars['name'];
    } else {
        global $wp;
        
        $path = $wp->request;

        // use url path as slug
        if ( $path && strpos( $path, '/' ) === false ) {
            $slug = $path;
        } else {
            $slug = false;
        }
    }

    if ( $slug ) {
        $post_match = get_page_by_path( $slug, 'OBJECT', $cpt );

        if ( ! is_admin() && $post_match ) {

            // remove any 404 not found error element from the query_vars array because a post match already exists in cpt
            if ( isset( $query_vars['error'] ) && $query_vars['error'] == 404 ) {
                unset( $query_vars['error'] );
            }

            // remove unnecessary elements from the original query_vars array
            unset( $query_vars['pagename'] );
    
            // add necessary elements in the the query_vars array
            $query_vars['post_type'] = $cpt;
            $query_vars['name'] = $slug;
            $query_vars[$cpt] = $slug; // this constructs the "cpt=>post_slug" element
        }
    }

    return $query_vars;
}
add_filter( 'request', "parse_request_remove_cpt_slug" , 1, 1 );


function create_product_search_template($template) {
    global $wp_query;
    $post_type = get_query_var('post_type');
    // print_r($post_type);
    if( $wp_query->is_search && ( $post_type == 'product' || $post_type[0] == 'product' )) {
        return locate_template('search-product.php');
    }
    return $template;
}
add_filter('template_include', 'create_product_search_template');



//limit to three per style
add_action('pre_get_posts', 'change_tax_num_of_posts' );
function change_tax_num_of_posts( $wp_query ) {
    if(!$wp_query->is_main_query()) return $wp_query;
    if( is_tax('product_cat')) {
      return $wp_query->set('posts_per_page', 24);
    }
    if( $wp_query->is_search ) {

        $post_type = get_query_var('post_type');
        if($post_type == 'product'){
            // echo 'search';
            if(!empty($_GET) ){

                // if(!empty($_GET['cat']) && $_GET['cat']!='')  {
                //     $wp_query->set (array ( 'taxonomy' => 'product_cat',   'field' => 'id', 'terms' => array($_GET['cat'])));
                // }
                // if(!empty($_GET['kv']) && $_GET['kv']!='')  {
                //      $wp_query->set (array ( 'taxonomy' => 'pa_khu-vuc',   'field' => 'id', 'terms' => array($_GET['kv'])));
                // }

            }
            return $wp_query->set('posts_per_page', 24);

        }
    }
    return $wp_query;
}

function searchfilter($query) {
    if ($query->is_search && !is_admin() ) {
        $query->set('post_type',array('product'));
        $query->set('posts_per_page',24);
    }
    return $query;
}

add_filter('pre_get_posts','searchfilter');

add_filter( 'loop_shop_per_page', 'new_loop_shop_per_page', 20 );
function new_loop_shop_per_page( $cols ) {
  $cols = 24;
  return $cols;
}
// Add thumbnail column to product list in admin
function add_product_thumbnail_column($columns) {
    $new_columns = array();
    foreach ($columns as $key => $value) {
        if ($key == 'title') {
            $new_columns['thumbnail'] = __('Thumbnail', 'custom-post-type-ui');
        }
        $new_columns[$key] = $value;
    }
    return $new_columns;
}
add_filter('manage_product_posts_columns', 'add_product_thumbnail_column');

// Populate thumbnail column
function display_product_thumbnail_column($column, $post_id) {
    if ($column == 'thumbnail') {
        echo get_the_post_thumbnail($post_id, array(50, 50));
    }
}
add_action('manage_product_posts_custom_column', 'display_product_thumbnail_column', 10, 2);

// Make thumbnail column sortable
function make_product_thumbnail_column_sortable($columns) {
    $columns['thumbnail'] = 'thumbnail';
    return $columns;
}
add_filter('manage_edit-product_sortable_columns', 'make_product_thumbnail_column_sortable');

// Add taxonomy columns to product list in admin
function add_product_taxonomy_columns($columns) {
    $new_columns = $columns;
    $new_columns['product_cat'] = __('Category', 'custom-post-type-ui');
    // $new_columns['product_tag'] = __('Tags', 'custom-post-type-ui');
    return $new_columns;
}
add_filter('manage_product_posts_columns', 'add_product_taxonomy_columns');

// Populate taxonomy columns
function display_product_taxonomy_columns($column, $post_id) {
    switch ($column) {
        case 'product_cat':
            $terms = get_the_terms($post_id, 'product_cat');
            if (!empty($terms)) {
                $output = array();
                foreach ($terms as $term) {
                    $output[] = sprintf(
                        '<a href="%s">%s</a>',
                        esc_url(add_query_arg(array('post_type' => 'product', 'product_cat' => $term->slug), 'edit.php')),
                        esc_html($term->name)
                    );
                }
                echo join(', ', $output);
            } else {
                echo '—';
            }
            break;
        // case 'product_tag':
        //     $terms = get_the_terms($post_id, 'product_tag');
        //     if (!empty($terms)) {
        //         $output = array();
        //         foreach ($terms as $term) {
        //             $output[] = sprintf(
        //                 '<a href="%s">%s</a>',
        //                 esc_url(add_query_arg(array('post_type' => 'product', 'product_tag' => $term->slug), 'edit.php')),
        //                 esc_html($term->name)
        //             );
        //         }
        //         echo join(', ', $output);
        //     } else {
        //         echo '—';
        //     }
        //     break;
    }
}
add_action('manage_product_posts_custom_column', 'display_product_taxonomy_columns', 10, 2);

// Make taxonomy columns sortable
function make_product_taxonomy_columns_sortable($columns) {
    $columns['product_category'] = 'product_category';
    $columns['product_tag'] = 'product_tag';
    return $columns;
}
add_filter('manage_edit-product_sortable_columns', 'make_product_taxonomy_columns_sortable');

// Modify the quick edit function
function add_quick_edit_product_cat($column_name, $post_type) {
    if ($column_name != 'product_cat' || $post_type != 'product') return;
    ?>
    <fieldset class="inline-edit-col-right">
        <div class="inline-edit-col">
            <label class="inline-edit-categories-label">
                <span class="title">Product Categories</span>
                <ul class="cat-checklist product-cat-checklist">
                    <?php
                    $categories = get_terms(array(
                        'taxonomy' => 'product_cat',
                        'hide_empty' => false,
                    ));
                    foreach ($categories as $category) {
                        echo '<li id="product_cat-' . $category->term_id . '">';
                        echo '<label class="selectit">';
                        echo '<input value="' . $category->term_id . '" type="checkbox" name="tax_input[product_cat][]" id="in-product_cat-' . $category->term_id . '"> ';
                        echo esc_html($category->name);
                        echo '</label>';
                        echo '</li>';
                    }
                    ?>
                </ul>
            </label>
        </div>
    </fieldset>
    <?php
}
add_action('quick_edit_custom_box', 'add_quick_edit_product_cat', 10, 2);

// Add bulk edit field
function add_bulk_edit_product_cat($column_name, $post_type) {
    if ($column_name != 'product_cat' || $post_type != 'product') return;
    ?>
    <fieldset class="inline-edit-col-right">
        <div class="inline-edit-col">
            <label class="inline-edit-categories-label">
                <span class="title">Product Categories</span>
                <ul class="cat-checklist product-cat-checklist">
                    <?php
                    $categories = get_terms(array(
                        'taxonomy' => 'product_cat',
                        'hide_empty' => false,
                    ));
                    foreach ($categories as $category) {
                        echo '<li id="bulk-product_cat-' . $category->term_id . '">';
                        echo '<label class="selectit">';
                        echo '<input value="' . $category->term_id . '" type="checkbox" name="tax_input[product_cat][]" id="bulk-in-product_cat-' . $category->term_id . '"> ';
                        echo esc_html($category->name);
                        echo '</label>';
                        echo '</li>';
                    }
                    ?>
                </ul>
            </label>
        </div>
    </fieldset>
    <?php
    wp_nonce_field('bulk_edit_product_cat', 'bulk_edit_nonce');
}
add_action('bulk_edit_custom_box', 'add_bulk_edit_product_cat', 10, 2);

// Handle bulk edit save
function save_bulk_edit_product_cat() {
    check_ajax_referer('bulk_edit_product_cat', 'nonce');

    if (!current_user_can('edit_products')) {
        wp_die(-1);
    }

    $post_ids = isset($_POST['post_ids']) ? array_map('absint', $_POST['post_ids']) : array();
    $product_cats = isset($_POST['tax_input']['product_cat']) ? array_map('absint', $_POST['tax_input']['product_cat']) : array();

    foreach ($post_ids as $post_id) {
        if (!current_user_can('edit_product', $post_id)) {
            continue;
        }

        wp_set_object_terms($post_id, $product_cats, 'product_cat');
    }

    wp_die();
}
add_action('wp_ajax_save_bulk_edit_product_cat', 'save_bulk_edit_product_cat');

// Modify the save function for quick edit
function save_quick_edit_product_cat($post_id) {
    // Check if this is a quick edit
    if (!isset($_POST['_inline_edit']) || !wp_verify_nonce($_POST['_inline_edit'], 'inlineeditnonce')) {
        return $post_id;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return $post_id;
    if (!current_user_can('edit_post', $post_id)) return $post_id;

    // Check if our taxonomy data is set
    if (isset($_POST['tax_input']) && isset($_POST['tax_input']['product_cat'])) {
        $term_ids = array_map('intval', $_POST['tax_input']['product_cat']);
        $result = wp_set_object_terms($post_id, $term_ids, 'product_cat');
        if (is_wp_error($result)) {
            error_log('Error saving product categories: ' . $result->get_error_message());
        }
    }

    return $post_id;
}
add_action('save_post_product', 'save_quick_edit_product_cat');

// Add this new function to handle AJAX quick edit saves
function handle_quick_edit_save() {
    $post_id = isset($_POST['post_ID']) ? intval($_POST['post_ID']) : 0;

    if (!$post_id || !current_user_can('edit_post', $post_id)) {
        wp_send_json_error('Permission denied or invalid post ID');
        return;
    }

    if (!check_ajax_referer('inlineeditnonce', '_inline_edit', false)) {
        wp_send_json_error('Nonce verification failed');
        return;
    }

    if (isset($_POST['tax_input']) && isset($_POST['tax_input']['product_cat'])) {
        $term_ids = array_map('intval', $_POST['tax_input']['product_cat']);
        $result = wp_set_object_terms($post_id, $term_ids, 'product_cat');
        if (is_wp_error($result)) {
            wp_send_json_error('Error saving product categories: ' . $result->get_error_message());
        } else {
            wp_send_json_success('Product categories updated successfully');
        }
    } else {
        wp_send_json_error('No product categories data received');
    }
}
add_action('wp_ajax_inline-save', 'handle_quick_edit_save', 1);

// Enqueue the script
function enqueue_quick_edit_script() {
    global $current_screen;
    if ($current_screen->id != 'edit-product') return;

    wp_enqueue_script('quick-edit-product-cat', get_template_directory_uri() . '/js/quick-edit-product-cat.js', array('jquery', 'inline-edit-post'), '', true);
}
add_action('admin_enqueue_scripts', 'enqueue_quick_edit_script');

function custom_product_cat_column($column, $post_id) {
    if ($column == 'product_cat') {
        $terms = get_the_terms($post_id, 'product_cat');
        if (!empty($terms) && !is_wp_error($terms)) {
            $term_names = array();
            $term_ids = array();
            foreach ($terms as $term) {
                $term_names[] = $term->name;
                $term_ids[] = $term->term_id;
            }
            $json_term_ids = json_encode($term_ids);
            echo '<div style="display: none;" class="product_cat" data-terms="' . esc_attr($json_term_ids) . '">' . implode(', ', $term_names) . '</div>';
            // Debug output
            // error_log("Product ID: $post_id, Categories: $json_term_ids");
        } else {
            echo '<div style="display: none;" class="product_cat" data-terms="[]">—</div>';
            // Debug output
            error_log("Product ID: $post_id, No categories");
        }
    }
}
add_action('manage_product_posts_custom_column', 'custom_product_cat_column', 10, 2);

function add_product_cat_refresh_nonce() {
    $screen = get_current_screen();
    if ($screen->id === 'edit-product') {
        $nonce = wp_create_nonce('product_cat_refresh_nonce');
        echo '<script type="text/javascript">var productCatRefreshNonce = "' . $nonce . '";</script>';
    }
}
add_action('admin_footer', 'add_product_cat_refresh_nonce');

function refresh_product_cat_column() {
    // Check nonce for security
    if (!check_ajax_referer('product_cat_refresh_nonce', 'security', false)) {
        wp_send_json_error('Invalid security token sent.');
        return;
    }

    $post_id = isset($_POST['post_id']) ? intval($_POST['post_id']) : 0;
    $category_ids = isset($_POST['category_ids']) ? $_POST['category_ids'] : array();

    // Ensure category_ids is an array
    if (!is_array($category_ids)) {
        $category_ids = explode(',', $category_ids);
    }
    $category_ids = array_map('intval', $category_ids);

    if (!$post_id || !current_user_can('edit_post', $post_id)) {
        wp_send_json_error('Permission denied or invalid post ID');
        return;
    }

    // Set the new categories
    $result = wp_set_object_terms($post_id, $category_ids, 'product_cat');

    if (is_wp_error($result)) {
        wp_send_json_error('Error setting product categories: ' . $result->get_error_message());
        return;
    }

    // Get the updated category names
    $terms = get_the_terms($post_id, 'product_cat');
    if (!empty($terms) && !is_wp_error($terms)) {
        $term_links = array();
        $term_ids = array();
        foreach ($terms as $term) {
            $term_links[] = sprintf(
                '<a href="%s">%s</a>',
                esc_url(add_query_arg(array('post_type' => 'product', 'product_cat' => $term->slug), 'edit.php')),
                esc_html($term->name)
            );
            $term_ids[] = $term->term_id;
        }
        $json_term_ids = json_encode($term_ids);
        $html = '<div class="product_cat" data-terms=\'' . $json_term_ids . '\'>' . implode(', ', $term_links) . '</div>';
        wp_send_json_success($html);
    } else {
        wp_send_json_success('<div class="product_cat" data-terms="[]">—</div>');
    }
}
add_action('wp_ajax_refresh_product_cat_column', 'refresh_product_cat_column');



