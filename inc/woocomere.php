<?php
//https://jeroensormani.com/ultimate-guide-to-woocommerce-checkout-fields/

// # BEGIN REMOVE SLUG CUSTOM POST TYPE RULES
// RewriteRule ^product/(.+)/\$ /\$1 [R=301,L]
// RewriteRule ^product_variation/(.+)/\$ /\$1 [R=301,L]
// RewriteRule ^/(.+)/\$ /\$1 [R=301,L]
// RewriteRule ^shop_order_refund/(.+)/\$ /\$1 [R=301,L]
// RewriteRule ^/(.+)/\$ /\$1 [R=301,L]
// RewriteRule ^category/(.+)$ https://laptopcuhcm.net/$1 [R=301,L]
// RewriteRule ^danh-muc/(.+)$ https://laptopcuhcm.net/$1 [R=301,L]
// # END REMOVE SLUG CUSTOM POST TYPE RULES
add_theme_support( 'woocommerce' );
// wp_reset_query();

function check_is_json($string){
    return json_decode($string, true) !== null;
}
add_action('woocommerce_thankyou_bacs', function($order_id){
    $bacs_info = get_option('woocommerce_bacs_accounts');
    if(!empty($bacs_info) && count($bacs_info) > 0):
        $order = wc_get_order( $order_id );
        $content = 'Don hang ' . $order->get_order_number(); // Nội dung chuyển khoản
    ?>
    <div class="vdh_qr_code">
        <?php foreach($bacs_info as $item): ?>
        <span class="vdh_bank_item">
            <!-- https://img.vietqr.io/image/acb-123456-print.jpg?amount=125000&addInfo=ck mua hang&accountName=Dinh Van Tan -->
            <img class="img_qr_code" src="https://img.vietqr.io/image/<?php echo $item['bank_name']?>-<?php echo $item['account_number']?>-print.jpg?amount=<?php echo $order->get_total() ?>&addInfo=<?php echo $content ?>&accountName=<?php echo $item['account_name']?>" alt="QR Code">
        </span>
        <?php endforeach; ?>
            <div id="modal_qr_code" class="modal">
            <img class="modal-content" id="img01">
        </div>
    </div>

    <style>
        .vdh_qr_code{justify-content:space-between;display:flex}.vdh_qr_code .vdh_bank_item{width:260px;display:inline-block}.vdh_qr_code .vdh_bank_item img{width:100%}.vdh_qr_code .img_qr_code{border-radius:5px;cursor:pointer;transition:.3s;display:block;margin-left:auto;margin-right:auto}.vdh_qr_code .img_qr_code:hover{opacity:.7}.vdh_qr_code .modal{display:none;position:fixed;z-index:999999;left:0;top:0;width:100%;height:100%;background-color:rgba(0,0,0,.9)}.vdh_qr_code .modal-content{margin:auto;display:block;height:100%}.vdh_qr_code #caption{margin:auto;display:block;width:80%;max-width:700px;text-align:center;color:#ccc;padding:10px 0;height:150px}.vdh_qr_code #caption,.vdh_qr_code .modal-content{-webkit-animation-name:zoom;-webkit-animation-duration:.6s;animation-name:zoom;animation-duration:.6s}.vdh_qr_code .out{animation-name:zoom-out;animation-duration:.6s}@-webkit-keyframes zoom{from{-webkit-transform:scale(1)}to{-webkit-transform:scale(2)}}@keyframes zoom{from{transform:scale(.4)}to{transform:scale(1)}}@keyframes zoom-out{from{transform:scale(1)}to{transform:scale(0)}}.vdh_qr_code .close{position:absolute;top:15px;right:35px;color:#f1f1f1;font-size:40px;font-weight:700;transition:.3s}.vdh_qr_code .close:focus,.vdh_qr_code .close:hover{color:#bbb;text-decoration:none;cursor:pointer}@media only screen and (max-width:768px){.vdh_qr_code .modal-content{height:auto}}
    </style>

    <script>
        const modal = document.getElementById('modal_qr_code');
        const modalImg = document.getElementById("img01");
        var img = document.querySelectorAll('.img_qr_code');
        for (var i=0; i<img.length; i++){
            img[i].onclick = function(){
            modal.style.display = "block";
            modalImg.src = this.src;
            modalImg.alt = this.alt;
        }
        }
        modal.onclick = function() {
            img01.className += " out";
        setTimeout(function() {
            modal.style.display = "none";
            img01.className = "modal-content";
        }, 400);
        }
    </script>
    <?php
    endif;
});
// add_filter( 'query_vars', 'addnew_query_vars', 10, 1 );
// function addnew_query_vars($vars)
// {
//     $vars[] = 'pa_khu-vuc';
//     $vars[] = 'product_cat';
//     return $vars;
// }


// remove text Billing from the error message
function customize_wc_errors( $error ) {
    if ( strpos( $error, 'Thanh toán ' ) !== false ) {
        $error = str_replace("Thanh toán ", "", $error);
        // $error = str_replace("Giao hàng ", "", $error);
        // $error = str_replace("Xin hãy nhập một địa chỉ để tiếp tục.", "", $error);
    }
    return $error;
}
add_filter( 'woocommerce_add_error', 'customize_wc_errors' );
function custom_parse_request_tricksy( $query ) {
    // Only noop the main query
    if ( ! $query->is_main_query() )
        return;
    // Only noop our very specific rewrite rule match
    if ( 2 != count( $query->query ) || ! isset( $query->query['page'] ) ) {
        return;
    }
    // 'name' will be set if post permalinks are just post_name, otherwise the page rule will match
    if ( ! empty( $query->query['name'] ) ) {
        $query->set( 'post_type', array( 'post', 'product', 'page' ) );
    }
}
add_action( 'pre_get_posts', 'custom_parse_request_tricksy' );
function custom_remove_cpt_slug( $post_link, $post, $leavename ) {
    if ( 'product' != $post->post_type || 'publish' != $post->post_status ) {
        return $post_link;
    }
    $post_link = str_replace( '/san-pham/', '/', $post_link );
    $post_link = str_replace( '/product/', '/', $post_link );
    return $post_link;
}
add_filter( 'post_type_link', 'custom_remove_cpt_slug', 10, 3 );


function percence($re,$sale){
    return $percentage = round( ( ( $re - $sale ) / $re ) * 100 );
}

/** get content cart ***/

function get_cart_content_number() {
    $content = WC()->cart->cart_contents;
    $sl = 0;
    $count = WC()->cart->cart_contents_count;
    if(count($content) > 0){
        foreach( $content as $item ) {
            // Get the image and your specified image size.
            $sl += $item['quantity'];
        }
    }
    // return '<div class="wpcart"><a class="view-cart" href="'.WC()->cart->get_cart_url().'"><i class="fa fa-shopping-cart"></i><span>'.$sl.'</span></a></div>';
    $expire = time() + 60 * 60 * 24 * 30;
    // wc_setcookie('slsp', $sl, $expire, false );
    // setcookie( "slsp", $sl, $expire, "/", COOKIE_DOMAIN );
    return '<i class="fa fa-shopping-cart"></i><span class="slsp">'.$sl.'</span>';
}
/**
 * Add Cart icon and count to header if WC is active
 */
function my_wc_cart_count() {
    if ( in_array( 'woocommerce/woocommerce.php', apply_filters( 'active_plugins', get_option( 'active_plugins' ) ) ) ) {?>
          <?php echo get_cart_content_number(); ?>
<?php } }
add_action( 'your_theme_header_top', 'my_wc_cart_count' );
/**
 * Ensure cart contents update when products are added to the cart via AJAX
 */
function my_header_add_to_cart_fragment( $fragments = [] ) {
    ob_start();
    if ( in_array( 'woocommerce/woocommerce.php', apply_filters( 'active_plugins', get_option( 'active_plugins' ) ) ) ) {?>
          <?php echo get_cart_content_number(); ?>
    <?php }
    $fragments['#minicartCount'] = ob_get_clean();
    return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'my_header_add_to_cart_fragment' );



add_filter( 'woocommerce_checkout_fields' , 'custom_override_checkout_fields' );
function custom_override_checkout_fields( $fields ) {
    // unset($fields['billing']['billing_first_name']);
    unset($fields['billing']['billing_last_name']);
    unset($fields['billing']['billing_company']);
    // unset($fields['billing']['billing_address_1']);
    unset($fields['billing']['billing_address_2']);
    unset($fields['billing']['billing_city']);
    // unset($fields['billing']['billing_postcode']);
    // unset($fields['billing']['billing_country']);
    unset($fields['billing']['billing_state']);
    // unset($fields['billing']['billing_phone']);
    // unset($fields['order']['order_comments']);
    // unset($fields['billing']['billing_email']);
    unset($fields['account']['account_username']);
    unset($fields['account']['account_password']);
    unset($fields['account']['account_password-2']);

    unset($fields['shipping']['shipping_first_name']);
    unset($fields['shipping']['shipping_company']);
    unset($fields['shipping']['shipping_country']);
    unset($fields['shipping']['shipping_address_2']);
    unset($fields['shipping']['shipping_postcode']);
    unset($fields['shipping']['shipping_city']);
    unset($fields['shipping']['shipping_state']);


    $fields['billing']['billing_last_name']['class'] = array('form-row-wide');
    $fields['billing']['billing_first_name']['class'] = array('form-row-wide');
    $fields['billing']['billing_country']['class'] = array('form-row-wide');


    // $fields['shipping']['shipping_last_name']['default'] = 'VN';
    $fields['shipping']['shipping_phone'] = array(
        'label'     => __('SĐT nhận hàng', 'woocommerce'),
        'placeholder'   => _x('Số điện thoại', 'placeholder', 'woocommerce'),
        'required'  => true,
        'class'     => array('form-row-wide'),
        // 'clear'     => true,
        // 'default' => '',
        // 'priority' => 10,
        'type'=>'tel',
        'autocomplete' => 'tel',
        'validate' => array('shipping_phone')
     );
    // echo '<pre>';
    // print_r( $fields );
    // echo '</pre>';
    return $fields;
}
add_action( 'woocommerce_admin_order_data_after_shipping_address', 'my_custom_checkout_field_display_admin_order_meta', 10, 1 );
function my_custom_checkout_field_display_admin_order_meta($order){
    echo '<p><strong>'.__('Sđt Nhận Hàng').':</strong> ' . get_post_meta( $order->id, '_shipping_phone', true ) . '</p>';
}


add_filter( 'default_checkout_billing_country', 'change_default_checkout_country' );
add_filter( 'default_checkout_billing_state', 'change_default_checkout_state' );
function change_default_checkout_country() {
  return 'VN'; // country code
}
function change_default_checkout_state() {
  return 'HCM'; // state code
}


// change WooCommerce 'Ship to a different address?' Default State
add_filter( 'woocommerce_ship_to_different_address_checked', '__return_false' );

// remove fiel edit account
add_filter( 'woocommerce_billing_fields' , 'custom_override_billing_fields' );
add_filter( 'woocommerce_shipping_fields' , 'custom_override_shipping_fields' );
function custom_override_billing_fields( $fields ) {
    // unset($fields['billing_first_name']);
    unset($fields['billing_last_name']);
    unset($fields['billing_company']);
    // unset($fields['billing_address_1']);
    unset($fields['billing_address_2']);
    unset($fields['billing_city']);
    unset($fields['billing_postcode']);
    // unset($fields['billing_country']);
    unset($fields['billing_state']);
    $fields['billing_last_name']['class'] = array('form-row-wide');

    $fields['billing_email']['required'] = false;
    $fields['billing_phone']['required'] = true;
    // $address_fields['billing_country']['required'] = false;
    // $address_fields['billing_last_name']['required'] = false;
    $fields['billing_city']['required'] = false;
    $fields['billing_postcode']['required'] = false;
    $fields['billing_state']['required'] = false;
    $fields['billing_address_1']['required'] = true;
    $fields['billing_address_2']['required'] = false;
    return $fields;
}

function custom_override_shipping_fields( $fields ) {
    unset($fields['shipping_first_name']);
    unset($fields['shipping_company']);
    unset($fields['shipping_country']);
    unset($fields['shipping_address_2']);
    unset($fields['shipping_postcode']);
    unset($fields['shipping_city']);
    unset($fields['shipping_state']);
    $fields['shipping_last_name']['class'] = array('form-row-wide');
    $fields['shipping_first_name']['required']= false;
    $fields['shipping_last_name']['required'] = true;
    $fields['shipping_company']['required']= false;
    $fields['shipping_country']['required']= false;
    $fields['shipping_address_1']['required'] = true;
    $fields['shipping_address_2']['required']= false;
    $fields['shipping_postcode']['required']= false;
    $fields['shipping_city']['required']= false;
    $fields['shipping_state']['required']= false;
    $fields['shipping_phone'] = array(
        'label'     => __('SĐT nhận hàng', 'woocommerce'),
        'placeholder'   => _x('Số điện thoại', 'placeholder', 'woocommerce'),
        'required'  => true,
        'class'     => array('form-row-wide'),
        // 'clear'     => true,
        // 'default' => '',
        // 'priority' => 10,
        'type'=>'tel',
        'autocomplete' => 'tel',
        'validate' => array('shipping_phone')
     );
    return $fields;
}


add_action( 'wp_enqueue_scripts', 'child_manage_woocommerce_styles', 99 );
function child_manage_woocommerce_styles() {
    //remove generator meta tag
    remove_action( 'wp_head', array( $GLOBALS['woocommerce'], 'generator' ) );
    //first check that woo exists to prevent fatal errors
    if ( function_exists( 'is_woocommerce' ) ) {
        //dequeue scripts and styles
        if ( ! is_woocommerce() && ! is_cart() && ! is_checkout() ) {
            wp_dequeue_style( 'woocommerce_frontend_styles' );
            wp_dequeue_style( 'woocommerce_fancybox_styles' );
            wp_dequeue_style( 'woocommerce_chosen_styles' );
            wp_dequeue_style( 'woocommerce_prettyPhoto_css' );
            wp_dequeue_script( 'wc_price_slider' );
            wp_dequeue_script( 'wc-single-product' );
            wp_dequeue_script( 'wc-add-to-cart' );
            wp_dequeue_script( 'wc-cart-fragments' );
            wp_dequeue_script( 'wc-checkout' );
            wp_dequeue_script( 'wc-add-to-cart-variation' );
            wp_dequeue_script( 'wc-single-product' );
            wp_dequeue_script( 'wc-cart' );
            wp_dequeue_script( 'wc-chosen' );
            wp_dequeue_script( 'woocommerce' );
            wp_dequeue_script( 'prettyPhoto' );
            wp_dequeue_script( 'prettyPhoto-init' );
            wp_dequeue_script( 'jquery-blockui' );
            wp_dequeue_script( 'jquery-placeholder' );
            wp_dequeue_script( 'fancybox' );
            wp_dequeue_script( 'jqueryui' );
        }
    }
}
//limit to three per style
add_action('pre_get_posts', 'change_tax_num_of_posts' );
function change_tax_num_of_posts( $wp_query ) {
    if(!$wp_query->is_main_query()) return $wp_query;
    if( !is_admin() && is_tax('product_cat')) {
      return $wp_query->set('posts_per_page', 20);
    }
    if( !is_admin() && $wp_query->is_search ) {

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
            return $wp_query->set('posts_per_page', 20);

        }
    }
    return $wp_query;
}

function searchfilter($query) {
    if ($query->is_search && !is_admin() ) {
        $query->set('post_type',array('product'));
        $query->set('posts_per_page',20);
    }
    return $query;
}

add_filter('pre_get_posts','searchfilter');

function create_product_search_template($template) {
    global $wp_query;
    $post_type = get_query_var('post_type');
    if( $wp_query->is_search && $post_type[0] == 'product' ) {
        return locate_template('search-product.php');
    }
    return $template;
}
add_filter('template_include', 'create_product_search_template');


// Remove product cat base
add_filter('term_link', 'devvn_no_term_parents', 1000, 3);
function devvn_no_term_parents($url, $term, $taxonomy) {
    if($taxonomy == 'product_cat'){
        $term_nicename = $term->slug;
        $url = trailingslashit(get_option( 'home' )) . user_trailingslashit( $term_nicename, 'category' );
    }
    return $url;
}
// Add our custom product cat rewrite rules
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

function __search_by_title_only( $search, $wp_query )
{
    global $wpdb;

    if ( empty( $search ) )
        return $search; // skip processing - no search term in query

    $q = $wp_query->query_vars;    
    $n = ! empty( $q['exact'] ) ? '' : '%';

    $search =
    $searchand = '';

    foreach ( (array) $q['search_terms'] as $term ) {
        $term = esc_sql( like_escape( $term ) );
        $search .= "{$searchand}($wpdb->posts.post_title LIKE '{$n}{$term}{$n}')";
        $searchand = ' AND ';
    }

    if ( ! empty( $search ) ) {
        $search = " AND ({$search}) ";
        if ( ! is_user_logged_in() )
            $search .= " AND ($wpdb->posts.post_password = '') ";
    }
    // if(is_user_logged_in()) print_r($q['search_terms']);
    return $search;
}
add_filter( 'posts_search', '__search_by_title_only', 500, 2 );

if (is_admin() && isset($_GET['s']) && $_GET['s']){
    add_filter( 'pre_get_posts', function( \WP_Query $q ) {
        if ( !$q->is_main_query() ) {
            return;
        }
        $s = $_GET['s'];
        $q->set( 's',$s );
        $arr = explode(" ", $s);
        foreach($arr as $item) if($item) $q->set( 'post_title','LIKE', "%$item%" );
    } );
}

if (isset( $_POST['mark_as_received'] ) ){
    $order_id = intval( $_POST['order_id'] );
    add_action('init', 'runOnInit', 10, 0);
    function runOnInit() {
        global $woocommerce, $order_id;
        // basic security check
        if ( ! isset( $_POST['_so_38792085_nonce_field'] ) || ! wp_verify_nonce( $_POST['_so_38792085_nonce_field'], 'so_38792085_nonce_action' ) ) {
            return;
        }

        // make sure order id is submitted
        if ( isset( $_POST['order_id'] ) ){
            // ini_set('display_errors', 1);
            // ini_set('display_startup_errors', 1);
            // error_reporting(E_ALL);

            $order = wc_get_order( $order_id );
            $order->update_status( 'wc-cancelled' );
            return;
        }
    }
}


// add_action( 'woocommerce_before_calculate_totals', 'IG_recalculate_price',5,1 );
function IG_recalculate_price( $cart_object ) {
    if ( is_admin() && ! defined( 'DOING_AJAX' ) )
    return;
    $quantity = 0;

    foreach ( $cart_object->get_cart() as $key => $value ) {
            // count q.ty
            $quantity += $value['quantity'];
         // delta q.ty
        if( $quantity > 24 ) {
           // get price by custom field but you can use a simple var
            $newprice = get_post_meta( $value['data']->get_id(), 'custom_field2', true);
            $value['data']->set_price( $newprice );
           // reset q.ty for check every item in the cart
            $quantity = 0;
        }else{
            $newprice = get_post_meta( $value['data']->get_id(), 'custom_field', true);
            $value['data']->set_price( $newprice );
            $quantity = 0;
        }
    }
}
// Debug để kiểm tra hook có được gọi không
// add_action('woocommerce_thankyou', function($order_id) {
//     error_log('woocommerce_thankyou hook called for order ' . $order_id);
//     $order = wc_get_order($order_id);
//     if ($order) {
//         error_log('Payment method: ' . $order->get_payment_method());
//     }
// }, 5);


// Xử lý chức năng mua ngay
add_action('wp_ajax_woocommerce_ajax_add_to_cart', 'woocommerce_ajax_add_to_cart');
add_action('wp_ajax_nopriv_woocommerce_ajax_add_to_cart', 'woocommerce_ajax_add_to_cart');
function woocommerce_ajax_add_to_cart()
{
    // if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'woocommerce-ajax_add_to_cart')) {
    //     wp_send_json_error('Invalid nonce');
    //     die();
    // }
    if (isset($_POST['buy_now']) && $_POST['buy_now'] == '1') {
        // Kiểm tra WC()->cart đã được khởi tạo chưa
        if (!WC()->cart) {
            wc_load_cart();
        }
        // Lấy thông tin sản phẩm
        $is_varible = absint($_POST['is_varible']);
        $product_id = absint($_POST['product_id']);
        $quantity = empty($_POST['quantity']) ? 1 : wc_stock_amount($_POST['quantity']);
        // wp_send_json_error('so luong '.$quantity);
        
        // Thêm sản phẩm vào giỏ hàng
        if($is_varible) {   
            $variation_id = empty($_POST['variation_id']) ? '' : absint($_POST['variation_id']);
            $variations = array();
            
            // Lấy các thuộc tính biến thể
            foreach ($_POST as $key => $value) {
                if (strpos($key, 'attribute_') === 0) {
                    $variations[$key] = $value;
                }
            }

            // Thêm sản phẩm biến thể vào giỏ hàng
            $added = WC()->cart->add_to_cart($product_id, $quantity, $variation_id, $variations);
        } else {
            // Thêm sản phẩm thường vào giỏ hàng
            $added = WC()->cart->add_to_cart($product_id, $quantity);
        }

        // Nếu thêm thành công, chuyển đến trang giỏ hàng
        if (!$added){
            wc_add_notice('Không thể thêm sản phẩm vào giỏ hàng', 'error');
        }else{
            wp_send_json_success('Thêm sản phẩm vào giỏ hàng thành công');
        }
    }
    wp_die();
}


add_filter('woocommerce_get_price_html', 'custom_price_html', 100, 2);
function custom_price_html($price, $product) {
    if ($product->is_on_sale()) {
        $regular_price = wc_get_price_to_display($product, array('price' => $product->get_regular_price()));
        $sale_price = wc_get_price_to_display($product, array('price' => $product->get_sale_price()));
        // $savings = $regular_price - $sale_price;
        // $savings_html = '<p style="color:green;font-size:14px;">Tiết kiệm: ' . wc_price($savings) . '</p>';
        return sprintf('<del>%s</del> <ins>%s</ins>', 
            wc_price($regular_price),
            wc_price($sale_price)
        );
    } else {
        $price = $product->get_regular_price();
        $regular_price = $price ? wc_get_price_to_display($product, array('price' => $price)) : 'Liên Hệ';
        return sprintf('<ins>%s</ins>', $price ? wc_price($regular_price) : 'Liên Hệ' );
    }
}


// Cập nhật cookie khi có thay đổi trong giỏ hàng
add_action('woocommerce_add_to_cart', 'update_cart_count_cookie');
add_action('woocommerce_remove_cart_item', 'update_cart_count_cookie');
add_action('woocommerce_cart_item_restored', 'update_cart_count_cookie');
add_action('woocommerce_cart_item_set_quantity', 'update_cart_count_cookie');

function update_cart_count_cookie() {
    if (!WC()->cart) {
        wc_load_cart();
    }
    $count = WC()->cart->get_cart_contents_count();
    wc_setcookie('wc_cart_count', $count, time() + (86400 * 30)); // Cookie hết hạn sau 30 ngày
}

// Thêm script vào footer để xử lý cookie
add_action('wp_footer', 'cart_count_cookie_script');
function cart_count_cookie_script() {
    ?>
    <script>
    function getCookie(name) {
        const value = `; ${document.cookie}`;
        const parts = value.split(`; ${name}=`);
        if (parts.length === 2) return parts.pop().split(';').shift();
        return '';
    }

    function updateCartCountFromCookie() {
        const count = getCookie('wc_cart_count') || '0';
        document.querySelectorAll('.cart-count').forEach(el => {
            el.textContent = count;
        });
    }

    // Cập nhật số lượng khi trang load
    document.addEventListener('DOMContentLoaded', updateCartCountFromCookie);

    // Cập nhật khi thêm vào giỏ hàng
    jQuery(document).on('added_to_cart', function(event, fragments, cart_hash, button) {
        updateCartCountFromCookie();
    });

    // Theo dõi thay đổi cookie
    let lastCookieValue = getCookie('wc_cart_count');
    setInterval(function() {
        const currentValue = getCookie('wc_cart_count');
        if (currentValue !== lastCookieValue) {
            lastCookieValue = currentValue;
            updateCartCountFromCookie();
        }
    }, 1000);
    </script>
    <?php
}

// Khởi tạo cookie khi user đầu tiên vào trang
add_action('init', 'initialize_cart_count_cookie');
function initialize_cart_count_cookie() {
    if (!isset($_COOKIE['wc_cart_count'])) {
        if (!WC()->cart) {
            wc_load_cart();
        }
        $count = WC()->cart->get_cart_contents_count();
        wc_setcookie('wc_cart_count', $count, time() + (86400 * 30));
    }
}

// Mặc định sắp xếp sản phẩm theo SKU tăng dần
add_filter('woocommerce_get_catalog_ordering_args', 'custom_default_catalog_orderby');
function custom_default_catalog_orderby($args) {
    // Đặt orderby mặc định là meta_value (để sắp xếp theo SKU)
    $args['orderby'] = 'meta_value';
    $args['meta_key'] = '_sku';
    $args['order'] = 'ASC';
    
    return $args;
}

// Đặt sắp xếp mặc định trong trang cài đặt WooCommerce
add_filter('woocommerce_default_catalog_orderby', 'custom_default_catalog_orderby_option');
function custom_default_catalog_orderby_option() {
    return 'sku';
}

add_action('woocommerce_checkout_create_order', 'save_custom_data_to_order', 10, 2);
function save_custom_data_to_order($order, $data) {
    // Lưu thông tin font từ form checkout
    if (isset($_POST['data_font'])) {
        $data_font = str_replace('\"', '"', sanitize_text_field($_POST['data_font']));
        $order->update_meta_data('_data_font', $data_font);
    }
    
    // Lưu hình ảnh từ form checkout
    if (isset($_POST['data_img']) && !empty($_POST['data_img'])) {
        $img_data = $_POST['data_img'];
        
        // Tạo thư mục images nếu chưa có
        $upload_dir = ABSPATH . 'images/';
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        
        // Xử lý base64 image
        $img_data = preg_replace('#^data:image/\w+;base64,#i', '', $img_data);
        $img_data = str_replace(' ', '+', $img_data);
        $img_decoded = base64_decode($img_data);
        
        if ($img_decoded !== false) {
            $file_path = $upload_dir . $order->get_id() . '.png';
            file_put_contents($file_path, $img_decoded);
        }
    }
}

// Thêm hook để đảm bảo dữ liệu được lưu trước khi email được gửi
add_action('woocommerce_checkout_order_processed', 'ensure_font_data_saved', 10, 3);
function ensure_font_data_saved($order_id, $posted_data, $order) {
    // Kiểm tra xem thông tin font đã được lưu chưa
    $data_font = get_post_meta($order_id, '_data_font', true);
    
    if (!$data_font && isset($_POST['data_font'])) {
        // Nếu chưa lưu, lưu lại
        $data_font = str_replace('\"', '"', sanitize_text_field($_POST['data_font']));
        update_post_meta($order_id, '_data_font', $data_font);
    }
    
    // Kiểm tra và lưu hình ảnh nếu chưa có
    $img_path = ABSPATH . 'images/' . $order_id . '.png';
    if (!file_exists($img_path) && isset($_POST['data_img']) && !empty($_POST['data_img'])) {
        $img_data = $_POST['data_img'];
        
        // Tạo thư mục images nếu chưa có
        $upload_dir = ABSPATH . 'images/';
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        
        // Xử lý base64 image
        $img_data = preg_replace('#^data:image/\w+;base64,#i', '', $img_data);
        $img_data = str_replace(' ', '+', $img_data);
        $img_decoded = base64_decode($img_data);
        
        if ($img_decoded !== false) {
            file_put_contents($img_path, $img_decoded);
        }
    }
}

// thêm thông tin vào giỏ hàng
add_action('wp_footer', function() {
    if (is_wc_endpoint_url('order-received') || is_checkout()) : ?>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const checkoutForm = document.querySelector('form.checkout');
        
        if (!checkoutForm) {
            console.log('Checkout form not found');
            return;
        }

        // Dữ liệu bạn cần lấy từ localStorage
        const data_font = localStorage.getItem('data_font');
        console.log('Font data from localStorage:', data_font);
        
        if(data_font){
            try {
                const fontData = JSON.parse(data_font);
                const img = fontData.img_khac_chu;
                delete fontData.img_khac_chu;
                
                // Tạo input ẩn cho data font
                const hiddenFieldFont = document.createElement('input');
                hiddenFieldFont.type = 'hidden';
                hiddenFieldFont.name = 'data_font';
                hiddenFieldFont.value = JSON.stringify(fontData);
                checkoutForm.appendChild(hiddenFieldFont);

                // Tạo input ẩn cho image
                if (img) {
                    const hiddenFieldImg = document.createElement('input');
                    hiddenFieldImg.type = 'hidden';
                    hiddenFieldImg.name = 'data_img';
                    hiddenFieldImg.value = img;
                    checkoutForm.appendChild(hiddenFieldImg);
                }
                
                console.log('Font data added to form:', fontData);
                console.log('Image data added to form:', img ? 'Yes' : 'No');
                
                // Thêm event listener để log khi form được submit
                checkoutForm.addEventListener('submit', function(e) {
                    console.log('Form submitted with font data:', fontData);
                    console.log('Form submitted with image data:', img ? 'Yes' : 'No');
                });
                
            } catch (error) {
                console.error('Error parsing font data:', error);
            }
        } else {
            console.log('No font data found in localStorage');
        }
    });
    </script>
    <?php endif;
});

// Xóa function save_font_to_order_callback cũ vì không cần thiết nữa
// add_action('wp_ajax_save_font_to_order', 'save_font_to_order_callback');
// add_action('wp_ajax_nopriv_save_font_to_order', 'save_font_to_order_callback');

// Thêm cột mới vào danh sách đơn hàng
add_filter('manage_edit-shop_order_columns', 'add_font_info_order_column');
function add_font_info_order_column($columns) {
    // Thêm cột sau cột tổng tiền
    $new_columns = [];
    foreach ($columns as $key => $column) {
        $new_columns[$key] = $column;
        if ($key === 'order_total') {
            $new_columns['font_info'] = 'Font Khắc Chữ';
        }
    }
    return $new_columns;
}

// Hiển thị dữ liệu trong cột mới
add_action('manage_shop_order_posts_custom_column', 'show_font_info_order_column');
function show_font_info_order_column($column) {
    global $post;
    if ($column == 'font_info') {
        $data_font = get_post_meta($post->ID, '_data_font', true);
        // echo 'data_font: ';
        // echo isJson($data_font) ? $data_font : json_decode($data_font, true);
        if ($data_font) {
            // Nếu là chuỗi JSON, giải mã và hiển thị đẹp hơn
            $data = json_decode($data_font, true);
            if (is_array($data)) {
                echo '<div style="font-size:12px">';
                if (!empty($data['text_font1'])) echo '<b>Text 1:</b> ' . esc_html($data['text_font1']) . '<br>';
                if (!empty($data['text_font2'])) echo '<b>Text 2:</b> ' . esc_html($data['text_font2']) . '<br>';
                if (!empty($data['font1'])) echo '<b>Kiểu font1:</b> ' . esc_html($data['font1']) . '<br>';
                if (!empty($data['font2'])) echo '<b>Kiểu font2:</b> ' . esc_html($data['font2']) . '<br>';
                if (!empty($data['size_font1'])) echo '<b>Cỡ font1:</b> ' . esc_html($data['size_font1']) . '<br>';
                if (!empty($data['size_font2'])) echo '<b>Cỡ font2:</b> ' . esc_html($data['size_font2']) . '<br>';
                echo '<a href="/images/' . $post->ID . '.png" target="_blank"><img src="/images/' . $post->ID . '.png" alt="Ảnh khắc chữ" style="width: 50px; height: auto;"></a>';
                echo '</div>';
            } else {
                echo esc_html($data_font);
            }
        } else {
            echo '<em>Không có</em>';
        }
    }
}
function isJson($string) {
    json_decode($string);
    return json_last_error() === JSON_ERROR_NONE;
}
add_action('before_delete_post', function($post_id) {
    // Chỉ thực hiện với đơn hàng WooCommerce
    if (get_post_type($post_id) === 'shop_order') {
        $img_path = ABSPATH . 'images/' . $post_id . '.png';
        if (file_exists($img_path)) {
            @unlink($img_path);
        }
    }
});

// Thêm thông tin font vào email đơn hàng
// Hiển thị thông tin sau bảng sản phẩm
add_action('woocommerce_email_after_order_table', 'add_font_info_to_email', 10, 4);
// add_action('woocommerce_email_order_meta', 'add_font_info_to_email', 10, 4);


function add_font_info_to_email($order, $sent_to_admin, $plain_text, $email) {
    // if ( $email->id !== 'new_order' && $email->id !== 'customer_processing_order' ) {
    //     return;
    // }

    $data_font = get_post_meta($order->get_id(), '_data_font', true);
    if ($data_font) {
        $data = json_decode($data_font, true);
        if (is_array($data)) {
            
            
            // Hiển thị hình ảnh
            $img_path = ABSPATH . 'images/' . $order->get_id() . '.png';
            if (file_exists($img_path)) {
                echo '<div style="margin-top: 15px;margin-bottom: 15px;">';
                echo '<p style="margin-bottom: 10px;"><strong>Hình ảnh khắc chữ:</strong></p>';
                echo '<img src="' . site_url('/images/' . $order->get_id() . '.png') . '" alt="Ảnh khắc chữ" style="max-width: 100%; height: auto; border-radius: 5px; border: 1px solid #ddd;">';
                echo '</div>';
            }

        }
    }
}

// Thêm debug function để kiểm tra dữ liệu font
add_action('admin_footer', function() {
    if (isset($_GET['post_type']) && $_GET['post_type'] === 'shop_order') {
        ?>
        <script>
        // Debug function để kiểm tra dữ liệu font
        function debugFontData(orderId) {
            console.log('Debugging font data for order:', orderId);
            // Có thể thêm AJAX call để lấy dữ liệu font
        }
        </script>
        <?php
    }
});

// Cải thiện hiển thị thông tin font trong admin
// add_action('woocommerce_admin_order_data_after_billing_address', 'display_font_info_in_admin', 10, 1);
function display_font_info_in_admin($order) {
    $data_font = get_post_meta($order->get_id(), '_data_font', true);
    if ($data_font) {
        echo 'data_font: ' . $data_font;
        $data = json_decode($data_font, true);
        if (is_array($data)) {
            echo '<div style="margin-top: 15px; padding: 10px; background-color: #f9f9f9; border: 1px solid #ddd; border-radius: 3px;">';
            echo '<h3 style="margin: 0 0 10px 0;">Thông Tin Khắc Chữ</h3>';
            
            if (!empty($data['text_font1'])) {
                echo '<p style="margin: 5px 0;"><strong>Text 1:</strong> ' . esc_html($data['text_font1']) . '</p>';
            }
            if (!empty($data['text_font2'])) {
                echo '<p style="margin: 5px 0;"><strong>Text 2:</strong> ' . esc_html($data['text_font2']) . '</p>';
            }
            if (!empty($data['font1'])) {
                echo '<p style="margin: 5px 0;"><strong>Kiểu font 1:</strong> ' . esc_html($data['font1']) . '</p>';
            }
            if (!empty($data['font2'])) {
                echo '<p style="margin: 5px 0;"><strong>Kiểu font 2:</strong> ' . esc_html($data['font2']) . '</p>';
            }
            if (!empty($data['size_font1'])) {
                echo '<p style="margin: 5px 0;"><strong>Cỡ font 1:</strong> ' . esc_html($data['size_font1']) . '</p>';
            }
            if (!empty($data['size_font2'])) {
                echo '<p style="margin: 5px 0;"><strong>Cỡ font 2:</strong> ' . esc_html($data['size_font2']) . '</p>';
            }
            
            // Hiển thị hình ảnh nếu có
            $img_path = ABSPATH . 'images/' . $order->get_id() . '.png';
            if (file_exists($img_path)) {
                echo '<div style="margin-top: 10px;">';
                echo '<p style="margin-bottom: 5px;"><strong>Hình ảnh khắc chữ:</strong></p>';
                echo '<img src="' . site_url('/images/' . $order->get_id() . '.png') . '" alt="Ảnh khắc chữ" style="max-width: 200px; height: auto; border-radius: 3px; border: 1px solid #ccc;">';
                echo '</div>';
            }
            
            echo '</div>';
        }
    }
}

// Bước 1: Gỡ bỏ Select2 triệt để
add_action('admin_enqueue_scripts', function () {
    $screen = get_current_screen();
    if ($screen && $screen->id === 'edit-product') {
        wp_dequeue_style('select2');
        wp_deregister_style('select2');
        wp_dequeue_script('select2');
        wp_deregister_script('select2');
        wp_dequeue_script('wc-enhanced-select');
        wp_deregister_script('wc-enhanced-select');
    }
}, 999);

// Bước 2: Ghi đè bộ lọc danh mục bằng dropdown chuẩn với danh sách đầy đủ
add_filter('woocommerce_product_filters', function ($output) {
    if (!is_admin()) return $output;

    $selected = isset($_GET['product_cat']) ? $_GET['product_cat'] : '';
    $terms = get_terms([
        'taxonomy' => 'product_cat',
        'hide_empty' => false,
        'orderby' => 'name',
        'order' => 'ASC',
    ]);

    ob_start();
    ?>
    <select name="product_cat" id="dropdown_product_cat">
        <option value=""><?php esc_html_e('Tất cả danh mục', 'woocommerce'); ?></option>
        <?php foreach ($terms as $term): ?>
            <option value="<?php echo esc_attr($term->slug); ?>" <?php selected($selected, $term->slug); ?>>
                <?php echo esc_html($term->name); ?>
            </option>
        <?php endforeach; ?>
    </select>
    <?php

    return ob_get_clean(); // Ghi đè output dropdown
});
