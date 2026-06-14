<?php

add_filter('woocommerce_add_cart_item_data','wdm_add_item_data',10,3);
function wdm_add_item_data($cart_item_data, $product_id, $variation_id)
{
    if(isset($_REQUEST['attrda']))
    {
        $cart_item_data['attrda'] = sanitize_text_field($_REQUEST['attrda']);
    }

    return $cart_item_data;
}

add_filter('woocommerce_get_item_data','wdm_add_item_meta',10,2);
function wdm_add_item_meta($item_data, $cart_item)
{

    if(array_key_exists('attrda', $cart_item))
    {
        $custom_details = $cart_item['attrda'];

        $item_data[] = array(
            'key'   => 'Đá',
            'value' => $custom_details
        );
    }

    return $item_data;
}

add_action( 'woocommerce_checkout_create_order_line_item', 'wdm_add_custom_order_line_item_meta',10,4 );
function wdm_add_custom_order_line_item_meta($item, $cart_item_key, $values, $order)
{

    if(array_key_exists('attrda', $values))
    {
        $item->add_meta_data('Đá',$values['attrda']);
    }
}