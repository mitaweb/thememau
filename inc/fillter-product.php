<?php
add_action('fillter_product', 'custom_product_filter_form');
function custom_product_filter_form() {
    // Get all product categories
    $term_id = '';
    if (is_shop()) {
        $product_cats = get_terms(array(
            'taxonomy' => 'product_cat',
            'hide_empty' => true,
            'parent' => 0 // Get only top level categories
        ));
    } else {
        $queried_object = get_queried_object();
        $term_id = $queried_object->term_id;
        $product_cats = get_terms(array(
            'taxonomy' => 'product_cat',
            'hide_empty' => true,
            'parent' => $term_id // Get child categories of current category
        ));
    }

    // Get price ranges
    $price_ranges = array(
        '500000-1000000' => '500.000đ - 1.000.000đ',
        '1000000-2000000' => '1.000.000đ - 2.000.000đ',
        '2000000-3000000' => '2.000.000đ - 3.000.000đ',
        '3000000-5000000' => '3.000.000đ - 5.000.000đ',
        '5000000-10000000' => '5.000.000đ - 10.000.000đ',
        '10000000-30000000' => '10.000.000đ - 30.000.000đ',
        '30000000-9999999999' => 'Trên 30.000.000đ'
    );

    // Get current filter values
    // $current_cat = isset($_GET['cat_id']) ? $_GET['cat_id'] : '';
    $current_price = isset($_GET['price_range']) ? $_GET['price_range'] : '';
    $current_order = isset($_GET['orderby']) ? $_GET['orderby'] : '';
    $current_loai_ngoi_but = isset($_GET['filter_loai_ngoi_but']) ? $_GET['filter_loai_ngoi_but'] : '';
    $current_mau_sac = isset($_GET['filter_mau_sac']) ? $_GET['filter_mau_sac'] : '';

    // Helper function to get product attributes for a category
    function get_category_product_attributes($category_id) {
        $args = array(
            'post_type' => 'product',
            'posts_per_page' => -1,
            'tax_query' => array(
                array(
                    'taxonomy' => 'product_cat',
                    'field' => 'term_id',
                    'terms' => $category_id
                )
            )
        );
        
        $products = get_posts($args);
        $attributes = array();
        
        foreach ($products as $product) {
            $product_obj = wc_get_product($product->ID);
            $product_attributes = $product_obj->get_attributes();
            
            foreach ($product_attributes as $attribute) {
                if ($attribute->is_taxonomy()) {
                    $taxonomy = $attribute->get_taxonomy();
                    if (!isset($attributes[$taxonomy])) {
                        $attributes[$taxonomy] = array();
                    }
                }
            }
        }
        
        return array_keys($attributes);
    }

    // Define the specific attributes we want to filter
    $specific_attributes = array('pa_dong-san-pham', 'pa_loai-ngoi-but', 'pa_mau-sac');

    // Get available attributes based on context
    $available_attributes = array();
    if (is_shop()) {
        $available_attributes = $specific_attributes;
    } else {
        $category_attributes = get_category_product_attributes($term_id);
        $available_attributes = array_intersect($specific_attributes, $category_attributes);
    }

    ?>
    <div class="product-filters">
        <form method="get" action="<?php echo strtok($_SERVER["REQUEST_URI"], '?'); ?>" class="filter-form">
            <input type="hidden" name="paged" value="1">
            <!-- <input type="hidden" name="post_type" value="product"> -->
            <input type="hidden" name="cat_id" value="<?php echo $term_id; ?>">
            <div class="filter-left">
                <label for="orderby">Sắp xếp theo:</label>
                <select name="orderby" id="orderby">
                    <option value="">Tất cả</option>
                    <option value="price-asc" <?php selected($current_order, 'price-asc'); ?>>Giá: Thấp đến Cao</option>
                    <option value="price-desc" <?php selected($current_order, 'price-desc'); ?>>Giá: Cao đến Thấp</option>
                    <option value="date" <?php selected($current_order, 'date'); ?>>Mới nhất</option>
                    <option value="popularity" <?php selected($current_order, 'popularity'); ?>>Phổ biến nhất</option>
                </select>
            </div>

            <div class="filter-right">
                <?php
                // Generate dynamic attribute filters
                foreach ($available_attributes as $attribute) {
                    $attribute_name = str_replace('pa_', '', $attribute);
                    $label = wc_attribute_label($attribute);
                    
                    if (is_shop()) {
                        // Nếu là trang shop, lấy tất cả các terms
                        $terms = get_terms(array(
                            'taxonomy' => $attribute,
                            'hide_empty' => true,
                        ));
                    } else {
                        // Nếu là trang danh mục, chỉ lấy terms được sử dụng trong danh mục
                        $terms = get_terms(array(
                            'taxonomy' => $attribute,
                            'hide_empty' => true,
                            'object_ids' => get_posts(array(
                                'post_type' => 'product',
                                'posts_per_page' => -1,
                                'tax_query' => array(
                                    array(
                                        'taxonomy' => 'product_cat',
                                        'field' => 'term_id',
                                        'terms' => $term_id
                                    )
                                ),
                                'fields' => 'ids'
                            ))
                        ));
                    }
                    
                    if ($terms && !is_wp_error($terms)) {
                        $current_value = isset($_GET['filter_' . $attribute_name]) ? $_GET['filter_' . $attribute_name] : '';
                        ?>
                        <select name="filter_<?php echo esc_attr($attribute_name); ?>">
                            <option value=""><?php echo esc_html($label); ?></option>
                            <?php foreach($terms as $term) : ?>
                                <option value="<?php echo esc_attr($term->slug); ?>" 
                                        <?php selected($current_value, $term->slug); ?>>
                                    <?php echo esc_html($term->name); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php
                    }
                }
                ?>

                <select name="price_range">
                    <option value="">Khoảng giá</option>
                    <?php foreach($price_ranges as $range => $label): ?>
                        <option value="<?php echo esc_attr($range); ?>" <?php selected($current_price, $range); ?>>
                            <?php echo esc_html($label); ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <button class="btn btn-primary d-none" type="submit">Lọc</button>
            </div>
        </form>
    </div>
    <?php
}

add_action('pre_get_posts', 'apply_custom_product_filters');
function apply_custom_product_filters($query) {
    if(!is_admin() && $query->is_main_query() && (is_shop() || is_product_category())) {
        $tax_query = array();
        $meta_query = array();
        
        // Apply category filter
        if(isset($_GET['cat_id']) && !empty($_GET['cat_id'])) {
            // $tax_query[] = array(
            //     'taxonomy' => 'product_cat',
            //     'field' => 'id',
            //     'terms' => $_GET['cat_id']
            // );
        }

        // Apply dynamic attribute filters
        $attribute_taxonomies = wc_get_attribute_taxonomies();
        foreach ($attribute_taxonomies as $tax) {
            $taxonomy = 'pa_' . $tax->attribute_name;
            $filter_key = 'filter_' . $tax->attribute_name;
            
            if(isset($_GET[$filter_key]) && !empty($_GET[$filter_key])) {
                $tax_query[] = array(
                    'taxonomy' => $taxonomy,
                    'field' => 'slug',
                    'terms' => $_GET[$filter_key]
                );
            }
        }

        // Apply price range filter
        if(isset($_GET['price_range']) && !empty($_GET['price_range'])) {
            $range = explode('-', $_GET['price_range']);
            $min = $range[0];
            $max = $range[1];
            
            $meta_query[] = array(
                'key' => '_price',
                'value' => array($min, $max),
                'type' => 'numeric',
                'compare' => 'BETWEEN'
            );
        }

        // Set tax query if we have any taxonomy filters
        if(!empty($tax_query)) {
            $tax_query['relation'] = 'AND';
            $query->set('tax_query', $tax_query);
        }

        // Set meta query if we have any meta filters
        if(!empty($meta_query)) {
            $meta_query['relation'] = 'AND';
            $query->set('meta_query', $meta_query);
        }

        // Apply sorting
        if(isset($_GET['orderby']) && !empty($_GET['orderby'])) {
            switch($_GET['orderby']) {
                case 'price-asc':
                    $query->set('orderby', 'meta_value_num');
                    $query->set('meta_key', '_price');
                    $query->set('order', 'ASC');
                    break;
                case 'price-desc':
                    $query->set('orderby', 'meta_value_num');
                    $query->set('meta_key', '_price');
                    $query->set('order', 'DESC');
                    break;
                case 'date':
                    $query->set('orderby', 'date');
                    break;
                case 'popularity':
                    $query->set('orderby', 'meta_value_num');
                    $query->set('meta_key', 'total_sales');
                    break;
            }
        }
    }
    return $query;
}
