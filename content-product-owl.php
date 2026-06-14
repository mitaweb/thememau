<?php
global $product, $id_ban_chay;
$is_simple = $product->is_type( 'simple' );
$is_variable = $product->is_type( 'variable' );
$id = $product->get_id();
$terms = wp_get_post_terms($id, 'product_cat', array('fields' => 'ids'));
$is_ban_chay = in_array($id_ban_chay, $terms);

if($product->is_on_sale()){
    $txt = 'SALE';
}else{
    $post_date = get_the_date('Y-m-d');
    $current_date = current_time('Y-m-d');
    $date1 = new DateTime($post_date);
    $date2 = new DateTime($current_date);
    $interval = $date1->diff($date2);
    $days_difference = $interval->days;
    $is_new = ($days_difference <= 30);
    if($is_ban_chay){
        $txt = 'HOT';
    }elseif($is_new){
        $txt = 'NEW';
    }else{
        $txt = '';
    }
}

$stock_status = $product->get_stock_status();
$stock_text = '';

switch($stock_status) {
    case 'outofstock':
        $stock_text = 'Hết hàng';
        break;
    case 'onbackorder': 
        $stock_text = 'Chờ hàng';
        break;
}



?>
<div <?php post_class('sp'); ?>>
    <?php if($txt!=''){ ?>
        <div class="iconsp"><span><?php echo $txt; ?></span></div>
    <?php } ?>
    <div class="wp-hover thumbnail-pro-cat ">
        <a href="<?php the_permalink(); ?>">
            <?php
            if($stock_text!='') {
                echo '<span class="stock-status">'.$stock_text.'</span>';
            }
            ?>
            <?php
            $image = wp_get_attachment_image_src( get_post_thumbnail_id( $id ), 'medium' );
            if(has_post_thumbnail()){
                echo '<img src="'.$image[0].'" class="'.get_the_title().'"/>';
            }else { ?>
            <img width="220" height="220" src="<?php bloginfo('stylesheet_directory');?>/images/no-image.jpg" class=""/>
            <?php } ?>
        </a>
        <div class="clearfix"></div>
    </div>
    <div class="info-sp">
        <?php if($is_variable){ ?>
            <?php
            $attribute = 'pa_mau-sac';
            $terms = wc_get_product_terms($product->get_id(), $attribute);
            
        if (!empty($terms) && count($terms) > 1) {
            echo '<div class="mau-sp">';
            foreach ($terms as $term) {
                $color = get_term_meta($term->term_id, 'color', true);
                if ($color) {
                    echo '<span class="color-view" style="background-color:' . esc_attr($color) . '" title="' . esc_attr($term->name) . '"></span>';
                }
            }
            echo '</div>';
        }
        ?>
        <?php } ?>
        <div class="wpsp">
            <p class="title-pro-cat" title="<?php the_title(); ?>"><?php edit_post_link('✍','',' '); ?><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></p>
        </div>
        <div class="rating-sp">
            <div class="first">Mã SP: <span class="txtsku"><?php echo $product->get_sku(); ?></span></div>
            <div class="last">
                <?php
                $rating_count = $product->get_rating_count();
                $average      = $product->get_average_rating();
                if ( function_exists( 'netsa_compact_rating_html' ) ) {
                    echo netsa_compact_rating_html( $average, $rating_count );
                } elseif ( $rating_count > 0 ) {
                    echo wc_get_rating_html( $average, $rating_count );
                } else {
                    echo '5 <i class="fa fa-star star-color"></i>';
                }
                echo '<span class="count-review">(' . (int) $rating_count . ' đánh giá )</span>';
                ?>
            </div>
        </div>
        <div class="gia">
            <?php 
            if($is_simple){
                if($product->get_price_html()!='') echo $product->get_price_html(); else echo '<ins class="price-new">Liên Hệ</ins>';
            }else{
                $prices = $product->get_variation_prices();
                $min_price = current($prices['price']); 
                $min_regular_price = current($prices['regular_price']);
                $max_price = end($prices['price']);
                
                if ($min_regular_price > $min_price) {
                    echo '<del class="price-old">'.wc_price($min_regular_price).'</del> ';
                }
                echo '<ins class="price-new">'.wc_price($min_price).'</ins>';
            }
            
            if($stock_text=='' && $product->is_on_sale()){ ?>
                <span class="percent">
                    <?php
                    if($is_simple){
                        $percentage = round( ( ( $product->get_regular_price() - $product->get_sale_price() ) / $product->get_regular_price() ) * 100 );
                        echo sprintf( __('-%s', 'woocommerce' ), $percentage . '%' );
                    }else{
                        $percentage = round( ( ( $min_regular_price - $min_price ) / $min_regular_price ) * 100 );
                        if($percentage > 0) echo sprintf( __('-%s', 'woocommerce' ), $percentage . '%' );
                    }
                    ?>
                </span>
            <?php } ?>
        </div>
    </div>
</div>