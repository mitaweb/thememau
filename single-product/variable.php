<?php
$arr_special = [
    'mau-sac',
    'combo'
];

function enqueue_variation_assets() {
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

    echo "<style>{$custom_css}</style>";
}

function get_product_variations($product_id) {
    global $arr_special;

    $product = wc_get_product($product_id);
    if (!$product || !$product->is_type('variable')) {
        return ['error' => 'Invalid product'];
    }

    // ===== DEFAULT =====
    $default_attributes = [];
    foreach ($product->get_default_attributes() as $key => $value) {
        $default_attributes[str_replace('pa_', '', $key)] = $value;
    }

    // ===== VARIATIONS (LẤY TRƯỚC - QUAN TRỌNG) =====
    $available_variations = $product->get_available_variations();

    $variation_order = [];
    foreach ($available_variations as $variation) {
        foreach ($variation['attributes'] as $attr_name => $attr_value) {
            $taxonomy = str_replace('attribute_pa_', '', $attr_name);

            if (!isset($variation_order[$taxonomy])) {
                $variation_order[$taxonomy] = [];
            }

            if (!in_array($attr_value, $variation_order[$taxonomy])) {
                $variation_order[$taxonomy][] = $attr_value;
            }
        }
    }

    // ===== ATTRIBUTES =====
    $all_attributes = $product->get_attributes();
    $variation_attributes = $product->get_variation_attributes();

    // sort attribute theo position
    $sorted_attributes = [];
    foreach ($all_attributes as $name => $obj) {
        if (!$obj->get_variation()) continue;

        $sorted_attributes[] = [
            'name' => $name,
            'position' => $obj->get_position()
        ];
    }

    usort($sorted_attributes, fn($a, $b) => $a['position'] - $b['position']);

    // ===== BUILD GROUP =====
    $attribute_groups = [];

    foreach ($sorted_attributes as $attr) {
        $attribute_name = $attr['name'];
        $taxonomy = str_replace('pa_', '', $attribute_name);

        $attribute_groups[$taxonomy] = [
            'name' => wc_attribute_label($attribute_name),
            'values' => []
        ];

        $valid_values = $variation_attributes[$attribute_name] ?? [];
        $ordered_slugs = $variation_order[$taxonomy] ?? [];

        foreach ($ordered_slugs as $slug) {
            if (!in_array($slug, $valid_values)) continue;

            $term = get_term_by('slug', $slug, $attribute_name);
            if (!$term) continue;

            $term_data = [
                'term_id' => $term->term_id,
                'name'    => $term->name,
                'slug'    => $slug
            ];

            if (in_array($taxonomy, $arr_special)) {
                $color = get_field('color', $attribute_name . '_' . $term->term_id);
                if ($color) $term_data['color'] = $color;
            }

            $attribute_groups[$taxonomy]['values'][] = $term_data;
        }
    }

    // ===== VARIATION DATA =====
    $variations_data = [];

    foreach ($available_variations as $variation) {
        $obj = wc_get_product($variation['variation_id']);
        if (!$obj) continue;

        $data = [
            'variation_id'   => $variation['variation_id'],
            'price'          => $obj->get_price(),
            'regular_price'  => $obj->get_regular_price(),
            'sale_price'     => $obj->get_sale_price(),
            'in_stock'       => $obj->is_in_stock(),
            'stock_quantity' => $obj->get_stock_quantity(),
            'sku'            => $obj->get_sku(),
            'html_price'     => $obj->get_price_html(),
            'image'          => [
                'url'   => wp_get_attachment_url($variation['image_id']),
                'thumb' => wp_get_attachment_thumb_url($variation['image_id']),
                'title' => isset($variation['image']['title']) ? $variation['image']['title'] : '',
                'alt'   => isset($variation['image']['alt']) ? $variation['image']['alt'] : '',
            ],
            'attributes'     => [],
        ];

        foreach ($variation['attributes'] as $k => $v) {
            $data['attributes'][str_replace('attribute_pa_', '', $k)] = $v;
        }

        $variations_data[] = $data;
    }

    return [
        'attribute_groups' => $attribute_groups,
        'variations' => $variations_data,
        'default_attributes' => $default_attributes
    ];
}

function display_product_variations($product_id) {
    global $arr_special;

    $data = get_product_variations($product_id);
    if (isset($data['error'])) {
        return 'Error: ' . esc_html($data['error']);
    }

    if (empty($data['attribute_groups'])) {
        return 'Không tìm thấy thuộc tính biến thể';
    }

    ob_start();
    enqueue_variation_assets();

    $output = '<div class="product-variations">';

    foreach ($data['attribute_groups'] as $taxonomy => $group) {
        $output .= sprintf(
            '<div class="attribute-group %s">
                <h4>%s</h4>
                <div class="attribute-values">',
            esc_attr($taxonomy),
            esc_html($group['name'])
        );

        foreach ($group['values'] as $value) {
            $is_default = isset($data['default_attributes'][$taxonomy])
                && $data['default_attributes'][$taxonomy] === $value['slug'];

            if (in_array($taxonomy, $arr_special, true) && isset($value['color'])) {
                $output .= sprintf(
                    '<div class="color-option %s" data-value="%s" data-price="">
                        <span class="color-swatch" style="background-color: %s" title="%s"></span>
                        <span class="color-name">%s</span>
                    </div>',
                    $is_default ? 'selected' : '',
                    esc_attr($value['slug']),
                    esc_attr($value['color']),
                    esc_attr($value['name']),
                    esc_html($value['name'])
                );
            } else {
                $output .= sprintf(
                    '<div class="attribute-option %s" data-value="%s">
                        <span class="attribute-name">%s</span>
                    </div>',
                    $is_default ? 'selected' : '',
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

// ===== USE =====
echo display_product_variations($product->get_id());