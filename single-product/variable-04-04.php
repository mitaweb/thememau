<?php
$arr_special = [
    'mau-sac',
    'combo'
];
function enqueue_variation_assets() {
    // Chèn CSS
    $custom_css = "
        .product-variations {
            margin: 10px 0px 0px 0px;
        }
        .attribute-group h4 {
            margin-bottom: 10px;
            font-weight: 600;
        }
        .attribute-values {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        .color-option, .attribute-option {
            cursor: pointer;
            padding: 5px;
            border: 2px solid transparent;
            border-radius: 4px;
            transition: all 0.3s ease;
        }
        .color-option {
            text-align: center;
        }
        .color-swatch {
            display: block;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            margin: 0 auto 5px;
            border: 1px solid #ddd;
        }
        .color-name, .attribute-name {
            font-size: 14px;
        }
        .attribute-option {
            padding: 2px 10px !important;
            background: #f5f5f5;
            position: relative;
        }
        .attribute-option.selected{
            background: var(--mau1);
            color: #fff;
            border-color: var(--mau1);
        }
        .attribute-option.selected:before {
            content: '';
            background: transparent url(/wp-content/themes/netsa.vn_v2.0/images/check.png) bottom right no-repeat;
            width: 14px;
            height: 14px;
            position: absolute;
            bottom: 0;
            right: 0;
            z-index: 1;
        }
        .variation-price {
            margin-top: 15px;
            font-size: 18px;
            font-weight: bold;
        }
        .out-of-stock {
            color: #ff0000;
            margin-top: 5px;
        }
        .variation-image {
            margin: 15px 0;
        }
        .variation-image img {
            max-width: 100%;
            height: auto;
        }
        .variation-sku {
            font-size: 14px;
            color: #666;
            margin: 5px 0;
        }
        .muangay.disabled,
        button[type=\"submit\"].disabled {
            opacity: 0.5 !important;
            cursor: not-allowed !important;
            pointer-events: none;
        }
        .muangay:disabled,
        button[type=\"submit\"]:disabled {
            opacity: 0.5 !important;
            cursor: not-allowed !important;
            pointer-events: none;
        }
    ";

    // Chèn JavaScript
    $custom_js = "
        
    ";

    // In CSS và JS
    echo "<style>{$custom_css}</style>";
    echo "<script>{$custom_js}</script>";
}

function get_product_variations($product_id) {
    global $arr_special;
    $product = wc_get_product($product_id);
    if (!$product || !$product->is_type('variable')) {
        return array(
            'error' => 'Sản phẩm không tồn tại hoặc không phải là sản phẩm biến thể',
            'product_type' => $product ? $product->get_type() : 'null'
        );
    }

    // Lấy thuộc tính mặc định từ admin
    $default_attributes = $product->get_default_attributes();
    
    // Chuyển đổi default attributes sang format phù hợp
    $formatted_default_attributes = array();
    foreach ($default_attributes as $key => $value) {
        $taxonomy = str_replace('pa_', '', $key);
        $formatted_default_attributes[$taxonomy] = $value;
    }

    // Lấy tất cả thuộc tính và biến thể
    $all_attributes = $product->get_attributes();
    $variation_attributes = $product->get_variation_attributes();
    $available_variations = $product->get_available_variations();
    
    // Debug: Kiểm tra dữ liệu đầu vào
    error_log('Total all_attributes: ' . count($all_attributes));
    error_log('Total variation_attributes: ' . count($variation_attributes));
    error_log('Total available_variations: ' . count($available_variations));
    
    // Debug: In ra tên các thuộc tính
    foreach ($all_attributes as $name => $obj) {
        error_log('All attribute: ' . $name . ' - variation: ' . $obj->get_variation());
    }
    
    foreach ($variation_attributes as $name => $values) {
        error_log('Variation attribute: ' . $name . ' - values count: ' . count($values));
    }

    if (empty($available_variations)) {
        return array(
            'error' => 'Không có biến thể nào',
            'attributes' => $variation_attributes
        );
    }

    $attribute_groups = array();

    // Tạo mapping từ variation attributes sang all attributes để lấy position
    $variation_attribute_positions = array();
    foreach ($all_attributes as $attribute_name => $attribute_obj) {
        $variation_value = $attribute_obj->get_variation();
        error_log('Checking attribute: ' . $attribute_name . ' - variation value: ' . var_export($variation_value, true));
        if ($variation_value === 'yes') {
            $variation_attribute_positions[$attribute_name] = $attribute_obj->get_position();
            error_log('Added to positions: ' . $attribute_name . ' - position: ' . $attribute_obj->get_position());
        }
    }
    
    error_log('Total variation_attribute_positions: ' . count($variation_attribute_positions));

    // Thử cách mới: Sắp xếp theo thứ tự xuất hiện trong available_variations
    $attribute_order_from_variations = array();
    $processed_attributes = array();
    
    // Lấy thứ tự từ variations
    foreach ($available_variations as $variation) {
        foreach ($variation['attributes'] as $attr_name => $attr_value) {
            $taxonomy = str_replace('attribute_pa_', '', $attr_name);
            if (!in_array($taxonomy, $processed_attributes)) {
                $attribute_order_from_variations[] = $taxonomy;
                $processed_attributes[] = $taxonomy;
            }
        }
    }
    
    error_log('Attribute order from variations: ' . print_r($attribute_order_from_variations, true));
    
    // Nếu không tìm thấy position từ all_attributes, sử dụng fallback
    if (empty($variation_attribute_positions)) {
        error_log('No positions found, using fallback method');
        // Fallback: sử dụng thứ tự từ variations
        $sorted_variation_attributes = array();
        foreach ($attribute_order_from_variations as $index => $taxonomy) {
            $attribute_name = 'pa_' . $taxonomy;
            if (isset($variation_attributes[$attribute_name])) {
                $sorted_variation_attributes[] = array(
                    'name' => $attribute_name,
                    'position' => $index,
                    'values' => $variation_attributes[$attribute_name]
                );
            }
        }
    } else {
        // Sắp xếp variation attributes theo position
        $sorted_variation_attributes = array();
        foreach ($variation_attributes as $attribute_name => $values) {
            if (isset($variation_attribute_positions[$attribute_name])) {
                $sorted_variation_attributes[] = array(
                    'name' => $attribute_name,
                    'position' => $variation_attribute_positions[$attribute_name],
                    'values' => $values
                );
            }
        }
        
        // Sắp xếp theo position
        usort($sorted_variation_attributes, function($a, $b) {
            return $a['position'] - $b['position'];
        });
    }

    // Debug: Kiểm tra số lượng thuộc tính được tìm thấy
    error_log('Total sorted variation attributes found: ' . count($sorted_variation_attributes));
    foreach ($sorted_variation_attributes as $attr) {
        error_log('Variation Attribute: ' . $attr['name'] . ' - Position: ' . $attr['position']);
        error_log('Values: ' . print_r($attr['values'], true));
    }

    // Xử lý từng thuộc tính theo thứ tự đã sắp xếp
    foreach ($sorted_variation_attributes as $attribute_data) {
        $attribute_name = $attribute_data['name'];
        $values = $attribute_data['values'];
        
        if (empty($values)) continue;

        $taxonomy = str_replace('pa_', '', $attribute_name);
        
        $attribute_groups[$taxonomy] = array(
            'name' => wc_attribute_label($attribute_name),
            'values' => array()
        );

        // Sắp xếp các giá trị theo thứ tự xuất hiện trong variations
        $ordered_values = array();
        $processed_values = array();
        
        // Lấy thứ tự từ variations
        foreach ($available_variations as $variation) {
            foreach ($variation['attributes'] as $attr_name => $attr_value) {
                if ($attr_name === 'attribute_' . $attribute_name && !in_array($attr_value, $processed_values)) {
                    $ordered_values[] = $attr_value;
                    $processed_values[] = $attr_value;
                }
            }
        }
        
        error_log('Ordered values for ' . $taxonomy . ': ' . print_r($ordered_values, true));
        
        // Sắp xếp values theo thứ tự đã lấy
        $sorted_values = array();
        foreach ($ordered_values as $ordered_slug) {
            if (in_array($ordered_slug, $values)) {
                $sorted_values[] = $ordered_slug;
            }
        }
        
        // Thêm các values còn lại (nếu có)
        foreach ($values as $term_slug) {
            if (!in_array($term_slug, $sorted_values)) {
                $sorted_values[] = $term_slug;
            }
        }
        
        error_log('Final sorted values for ' . $taxonomy . ': ' . print_r($sorted_values, true));

        foreach ($sorted_values as $term_slug) {
            $term = get_term_by('slug', $term_slug, $attribute_name);
            if (!$term) continue;

            $term_data = array(
                'term_id' => $term->term_id,
                'name' => $term->name,
                'slug' => $term_slug
            );

            // Xử lý đặc biệt cho thuộc tính màu sắc
            if (in_array($taxonomy, $arr_special)) {
                $color_value = get_field('color', $attribute_name . '_' . $term->term_id);
                if ($color_value) {
                    $term_data['color'] = $color_value;
                }
            }

            $attribute_groups[$taxonomy]['values'][] = $term_data;
        }
    }
    
    // Debug: Kiểm tra kết quả cuối cùng
    error_log('Total attribute_groups created: ' . count($attribute_groups));
    foreach ($attribute_groups as $taxonomy => $group) {
        error_log('Attribute group: ' . $taxonomy . ' - values count: ' . count($group['values']));
    }
    
    // Xử lý variations
    // global $gia;
    $variations_data = array();
    foreach ($available_variations as $variation) {
        $variation_obj = wc_get_product($variation['variation_id']);
        if (!$variation_obj) {
            error_log('Cannot get variation object for ID: ' . $variation['variation_id']);
            continue;
        }
        
        // Debug mỗi variation
        error_log('Processing variation ID: ' . $variation['variation_id']);
        // if(!$gia) $gia = wc_price($variation_obj->get_price());
        $variation_data = array(
            'variation_id' => $variation['variation_id'],
            'price' => $variation_obj->get_price(),
            'regular_price' => $variation_obj->get_regular_price(),
            'sale_price' => $variation_obj->get_sale_price(),
            'in_stock' => $variation_obj->is_in_stock(),
            'stock_quantity' => $variation_obj->get_stock_quantity(),
            'sku' => $variation_obj->get_sku(),
            'html_price' => $variation_obj->get_price_html(),
            'image' => array(
                'url' => wp_get_attachment_url($variation['image_id']),
                'thumb' => wp_get_attachment_thumb_url($variation['image_id']),
                'title' => isset($variation['image']['title']) ? $variation['image']['title'] : '',
                'alt' => isset($variation['image']['alt']) ? $variation['image']['alt'] : ''
            ),
            'attributes' => array()
        );

        // Xử lý attributes của variation
        foreach ($variation['attributes'] as $attr_name => $attr_value) {
            $taxonomy = str_replace('attribute_pa_', '', $attr_name);
            $variation_data['attributes'][$taxonomy] = $attr_value;
        }

        // Debug variation_data trước khi thêm vào mảng
        error_log('Variation data for ID ' . $variation['variation_id'] . ': ' . print_r($variation_data, true));
        
        $variations_data[] = $variation_data;
    }

    // Debug final variations_data
    error_log('Total variations: ' . count($variations_data));
    error_log('Final variations_data: ' . print_r($variations_data, true));

    return array(
        'attribute_groups' => $attribute_groups,
        'variations' => $variations_data,
        'default_attributes' => $formatted_default_attributes
    );
}

function display_product_variations($product_id) {
    global $arr_special;
    $data = get_product_variations($product_id);
    
    if (isset($data['error'])) {
        return 'Error: ' . $data['error'] . '<pre>' . print_r($data, true) . '</pre>';
    }

    if (empty($data['attribute_groups'])) {
        return 'Không tìm thấy thuộc tính biến thể';
    }

    // Chèn CSS và JS
    ob_start();
    enqueue_variation_assets();
    
    $output = '<div class="product-variations">';

    // Sắp xếp lại attribute_groups theo thứ tự đã được sắp xếp trong get_product_variations
    $sorted_attribute_groups = array();
    foreach ($data['attribute_groups'] as $taxonomy => $group) {
        $sorted_attribute_groups[] = array(
            'taxonomy' => $taxonomy,
            'group' => $group
        );
    }

    foreach ($sorted_attribute_groups as $attribute_data) {
        $taxonomy = $attribute_data['taxonomy'];
        $group = $attribute_data['group'];
        $output .= sprintf(
            '<div class="attribute-group %s">
                <h4>%s</h4>
                <div class="attribute-values">',
            esc_attr($taxonomy),
            esc_html($group['name'])
        );
        // echo '<pre>111';
        // print_r($group['values']);
        // echo '</pre>';
        foreach ($group['values'] as $value) {
            // Kiểm tra xem giá trị này có phải là mặc định không
            $is_default = isset($data['default_attributes'][$taxonomy]) && 
                         $data['default_attributes'][$taxonomy] === $value['slug'];
            
            if (in_array($taxonomy, $arr_special) && isset($value['color'])) {
                $output .= sprintf(
                    '<div class="color-option %s" data-value="%s" data-price="">
                        <span class="color-swatch" style="background-color: %s" title="%s"></span>
                        <span class="color-name">%s</span>
                    </div>',
                    $is_default ? 'selected' : '',  // Thêm class selected nếu là mặc định
                    esc_attr($value['slug']),
                    esc_attr($value['color']),
                    esc_attr($value['name']),
                    esc_html($value['name']),
                );
            } else {
                $output .= sprintf(
                    '<div class="attribute-option %s" data-value="%s">
                        <span class="attribute-name">%s</span>
                    </div>',
                    $is_default ? 'selected' : '',  // Thêm class selected nếu là mặc định
                    esc_attr($value['slug']),
                    esc_html($value['name'])
                );
            }
        }

        $output .= '</div></div>';
    }

    $output .= sprintf(
        '<script type="text/javascript">
            var product_variations = %s;
            var default_attributes = %s;
        </script>',
        wp_json_encode($data['variations']),
        wp_json_encode($data['default_attributes'])
    );

    $output .= '</div>';
    
    $assets = ob_get_clean();
    return $assets . $output;
}

function debug_variations($product_id) {
    $product = wc_get_product($product_id);
    $variations = $product->get_available_variations();
    
    echo '<h3>Debug Variations</h3>';
    echo '<pre>';
    echo 'Total variations found: ' . count($variations) . "\n\n";
    foreach ($variations as $variation) {
        echo "Variation ID: " . $variation['variation_id'] . "\n";
        echo "Attributes: " . print_r($variation['attributes'], true) . "\n";
        echo "-------------------\n";
    }
    echo '</pre>';
}

// Sử dụng
$product_id = $product->get_id();
echo display_product_variations($product_id);
// debug_variations($product_id);