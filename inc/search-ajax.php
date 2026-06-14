<?php
add_action('wp_ajax_searchajax', 'search_via_ajax'); // wp_ajax_{action}
add_action('wp_ajax_nopriv_searchajax', 'search_via_ajax'); // wp_ajax_nopriv_{action}

function search_via_ajax(){
    // maybe it isn't the best way to declare global $post variable, but it is simple and works perfectly!
    // global $post;
    $txt = sanitize_text_field($_POST['txt']);
    //setup_postdata( $post );
    
    $args = array(
        'post_type' =>  'product', 
        'showposts' =>  8, 
        's' => $txt,
        'paged' => 1,
    );
    // print_r($args);
    query_posts($args);
    if(have_posts()){
        while(have_posts()){
            the_post(); global $product; ?>
            <div class="spajax">
                <a  class="hinhsp" href="<?php the_permalink(); ?>">
                <?php
                if(has_post_thumbnail()){
                    the_post_thumbnail('thumbnail', array('alt' => get_the_title()));
                }else { ?>
                <img src="<?php bloginfo('stylesheet_directory');?>/images/no-image.jpg" class=""/>
                <?php } ?>
                </a>
                <a href="<?php the_permalink(); ?>"><h2 title="<?php the_title(); ?>" class="title-pro-cat"><?php the_title(); ?></h2></a>
                <div class="gia"><?php if($product->get_price_html()!='') echo $product->get_price_html(); else echo '<span class="price-new">Liên Hệ</span>'; ?></div>
                <div class="clearfix"></div>
            </div>
        <?php }
    }else{
        $args = array(
            'post_type' =>  'product', 
            'showposts' =>  8, 
            'meta_query' => array(
                array(
                    'key' => '_sku',
                    'value' => $txt,
                    'compare' => 'like'
                )
            ),
            'paged' => 1,
        );
        query_posts($args);
        if(have_posts()){
            while(have_posts()){
                the_post(); global $product; ?>
                <div class="spajax">
                    <a  class="hinhsp" href="<?php the_permalink(); ?>">
                    <?php
                    if(has_post_thumbnail()){
                        the_post_thumbnail('thumbnail', array('alt' => get_the_title()));
                    }else { ?>
                    <img src="<?php bloginfo('stylesheet_directory');?>/images/no-image.jpg" class=""/>
                    <?php } ?>
                    </a>
                    <a href="<?php the_permalink(); ?>"><h2 title="<?php the_title(); ?>" class="title-pro-cat"><?php the_title(); ?></h2></a>
                    <div class="gia"><?php if($product->get_price_html()!='') echo $product->get_price_html(); else echo '<span class="price-new">Liên Hệ</span>'; ?></div>
                    <div class="clearfix"></div>
                </div>
            <?php }
        }else{
            $args = array(
                'post_type' =>  'product_variation', 
                'showposts' =>  8, 
                'meta_query' => array(
                    array(
                        'key' => '_sku',
                        'value' => $txt,
                        'compare' => 'like'
                    )
                ),
                'paged' => 1,
            );
            query_posts($args);
            if(have_posts()){
                while(have_posts()){
                    the_post(); global $product; ?>
                    <div class="spajax">
                        <a  class="hinhsp" href="<?php the_permalink(); ?>">
                        <?php
                        if(has_post_thumbnail()){
                            the_post_thumbnail('thumbnail', array('alt' => get_the_title()));
                        }else { ?>
                        <img src="<?php bloginfo('stylesheet_directory');?>/images/no-image.jpg" class=""/>
                        <?php } ?>
                        </a>
                        <a href="<?php the_permalink(); ?>"><h2 title="<?php the_title(); ?>" class="title-pro-cat"><?php the_title(); ?></h2></a>
                        <div class="gia"><?php if($product->get_price_html()!='') echo $product->get_price_html(); else echo '<span class="price-new">Liên Hệ</span>'; ?></div>
                        <div class="clearfix"></div>
                    </div>
                <?php }
            }else{
                echo '<div class="spajax">Không tìm thấy sản phẩm nào</div>';
            }
        }
    }
    
    die; // don't forget this thing if you don't want "0" to be displayed
}
// function get_product_by_sku( $sku ) {

//     global $wpdb;

//     $product_id = $wpdb->get_var( $wpdb->prepare( "SELECT post_id FROM $wpdb->postmeta WHERE meta_key='_sku' AND meta_value='%s' LIMIT 1", $sku ) );

//     if ( $product_id ) return new WC_Product( $product_id );

//     return null;
// }