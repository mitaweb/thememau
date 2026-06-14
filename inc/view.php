<?php
// đếm không cần tính sau 1 khoảng thời gian
// add_action('template_redirect', function() {
//     if (is_singular(['post', 'product'])) {
//         global $post;

//         $meta_key = '_views';
//         $current = (int) get_post_meta($post->ID, $meta_key, true);
//         update_post_meta($post->ID, $meta_key, $current + 1);
//     }
// });
add_action('template_redirect', function() {
    if (!is_singular(['post', 'product'])) return;
    if (is_admin()) return;

    global $post;
    $post_id = $post->ID;
    $meta_key = '_views';
    $cookie_name = 'alp_viewed_posts';
    $view_expire_minutes = 10;

    // Lấy cookie hiện tại
    $viewed = [];
    if (!empty($_COOKIE[$cookie_name])) {
        $viewed = json_decode(stripslashes($_COOKIE[$cookie_name]), true);
    }

    // Nếu chưa xem hoặc đã hết thời gian
    $now = time();
    if (!isset($viewed[$post_id]) || ($now - $viewed[$post_id]) > ($view_expire_minutes * 60)) {
        // Cập nhật view
        $current = (int) get_post_meta($post_id, $meta_key, true);
        update_post_meta($post_id, $meta_key, $current + 1);

        // Cập nhật cookie
        $viewed[$post_id] = $now;
        setcookie($cookie_name, json_encode($viewed), time() + (86400), '/'); // Cookie sống 1 ngày
    }
});


// Thêm cột vào admin cho post và product
add_filter('manage_post_posts_columns', 'alp_add_view_column');
add_filter('manage_product_posts_columns', 'alp_add_view_column');

function alp_add_view_column($columns) {
    $columns['views'] = 'Lượt xem';
    return $columns;
}

add_action('manage_post_posts_custom_column', 'alp_show_view_column', 10, 2);
add_action('manage_product_posts_custom_column', 'alp_show_view_column', 10, 2);

function alp_show_view_column($column, $post_id) {
    if ($column === 'views') {
        echo (int) get_post_meta($post_id, '_views', true);
    }
}

// Cho phép sắp xếp theo lượt xem
add_filter('manage_edit-post_sortable_columns', function($columns) {
    $columns['views'] = 'views';
    return $columns;
});

add_filter('manage_edit-product_sortable_columns', function($columns) {
    $columns['views'] = 'views';
    return $columns;
});

add_action('pre_get_posts', function($query) {
    if (!is_admin() || !$query->is_main_query()) return;

    if ($query->get('orderby') === 'views') {
        $query->set('meta_key', '_views');
        $query->set('orderby', 'meta_value_num');
    }
});
