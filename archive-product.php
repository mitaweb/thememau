<?php
get_header();
$background = get_field('bg_title_sp','option');
$check_is_tax = is_tax('product_cat');
global $term_id, $banner_6 ;
$term_id = 0;
$main_term = null;
$current_url = strtok($_SERVER["REQUEST_URI"], '?');
$banner_6 = [];
$link_bc_more = '';
if($check_is_tax){
    $main_term = get_queried_object();
    $term_id = $main_term->term_id;
    $background_term = get_field('background', 'product_cat_' . $term_id);

    $parent_term = $main_term->parent ? get_term($main_term->parent, 'product_cat') : null;
    $term_parent_id = $parent_term ? $parent_term->term_id : null;

    $banner_6 = $term_parent_id ? get_field('6_banners', 'product_cat_' . $term_parent_id) : null;
    if(!$banner_6){
        $banner_6 = get_field('6_banners', 'product_cat_' . $term_id);
    }
    if($background_term){
        $background = $background_term;
    }
}

$total = wc_get_loop_prop('total');
$per_page = wc_get_loop_prop('per_page'); 
$current = wc_get_loop_prop('current_page');
$last_page = wc_get_loop_prop('last_page');
?>
<style>
.link-bc-more{
    font-style: italic;
    text-decoration: underline;
}
@media (min-width: 768px) {
    .link-bc-more{
        float: right;
    }
}
</style>
<div id="banner_title" style="background-image: url(<?php echo $background ?>);">
    <div class="container-fluid banner-title-content">
        <div class="row">
            <div class="info col-md-12">
                <div class="title-home left">
                    <h1 class="txt-main"><?php woocommerce_page_title(); ?></h1>
                    <div class="txt-sub"><?php
                        if ( function_exists('yoast_breadcrumb') ) {
                            yoast_breadcrumb( '<p id="">','</p>' );
                        }
                        ?>
                    </div>
                </div>
            </div>
            <div class="des-cat content col-md-5">
                <?php
                if($check_is_tax && $main_term->description) {
                    echo wpautop($main_term->description);
                }
                ?>
            </div>
        </div>
    </div>
</div>
<?php if($check_is_tax): ?>
<?php
$term_name = $main_term->name;
$taxonomy = 'product_cat';

$args = array(
    'taxonomy' => $taxonomy,
    'parent' => $term_id,
    'hide_empty' => false
);

$child_terms = get_terms($args);
$intro_top = get_field('intro_top', 'product_cat_' . $term_id);
if($intro_top){
    echo '<div class="container-fluid">
        <div class="row">
            <div class="col-sm-12 pt-3 pb-3">
                <div class="intro-top content">
                    '.$intro_top.'
                </div>
            </div>
        </div>
    </div>';
}
if(!empty($child_terms) && !is_wp_error($child_terms)) { ?>
<div id="cat_chilrents" class="">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="owl-carousel owl-theme owl-category nav-middle nav-style">
                <?php
                foreach($child_terms as $child) {
                    $thumbnail_id = get_term_meta($child->term_id, 'thumbnail_id', true);
                    $image = wp_get_attachment_url($thumbnail_id);
                    ?>
                    <div class="owl_cat_child">
                        <a href="<?php echo get_term_link($child); ?>" class="">
                            <div class="info">
                                <b><?php echo $term_name ?></b>
                                <h3 class="title-child"><?php echo $child->name; ?></h3>
                            </div>
                        </a>
                    </div>
                    <?php
                }
                ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php } ?>
<?php endif; ?>
<div class="container-fluid" id="wp_filter_form">
    <div class="row">
        <div class="col-sm-12">
            <?php do_action('fillter_product'); ?>
        </div>
    </div>
</div>

<?php
$term_id_bc = get_field('cat_sp_bc','option');
$tax_query = [];
if($term_id_bc){
    $tax_query[] = [
        'taxonomy' => 'product_cat',
        'field'    => 'term_id',
        'terms'    => $term_id_bc,
    ];
    $link_bc_more = get_term_link($term_id_bc);
}
if($term_id){
    $tax_query[] = array(
        'taxonomy' => 'product_cat',
        'field'    => 'term_id',
        'terms'    => $term_id,
    );
    $link_bc_more = get_term_link($term_id);
}
if(count($tax_query) > 0){
    $taxonomy_ids = get_field('sp_ban_chay', 'option');
    $args = array(
        'post_type' => 'product',
        'posts_per_page' => 20,
        'tax_query' => $tax_query,
        'orderby' => 'menu_order'
    );
    $loop = new WP_Query($args);
    if ($loop->have_posts()) { ?>
    <div id="sp_ban_chay" class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="title-home left">
                    <h2 class="txt-main pull-left"><?php echo $term_name ?> bán chạy</h2>
                    <?php if($link_bc_more) : ?>
                        <!-- <a class="italic link-bc-more pull-right" href="<?php echo $link_bc_more; ?>">Xem thêm</a> -->
                    <?php endif; ?>
                    <div class="clearfix"></div>
                </div>
            </div>
        </div>
        <div class="row">
            
            <?php
                echo '<div class="owl-carousel owl-theme products-carousel nav-middle nav-style2">';
                while ($loop->have_posts()) : $loop->the_post();
                    wc_get_template_part('content', 'product-owl-bc');
                endwhile;
                echo '</div>';
                wp_reset_postdata();
            ?>
        </div>
    </div>
<?php }} ?>

<div id="content" class="mt-2 pt-4 bg-xam">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-5 title-home left">
                <h2 class="txt-main">Bộ sưu tập <?php echo $term_name ?> </h2>
                <?php
                if ($total) {
                    if ($total <= $per_page) {
                        printf( _n( 'Đang hiển thị %d sản phẩm', 'Đang hiển thị %d sản phẩm', $total, 'woocommerce' ), $total );
                    } else {
                        $first = ($per_page * $current) - $per_page + 1;
                        $last  = min($total, $per_page * $current);
                        printf( 'Đang hiển thị %1$d-%2$d trên tổng số %3$d sản phẩm', $first, $last, $total );
                    }
                }
                ?>
            </div>
            <div class="col-md-7 right-quick-fillter">
                <?php 
                $terms = get_terms(array(
                    'taxonomy' => 'pa_loai-ngoi-but',
                    'hide_empty' => true,
                ));
                
                if(!empty($terms) && !is_wp_error($terms)) :
                    $current_loai_ngoi_but = isset($_GET['filter_loai-ngoi-but']) ? $_GET['filter_loai-ngoi-but'] : '';

                    foreach($terms as $term) : ?>
                        <a href="<?php echo $current_url."?cat_id=".$term_id."&filter_loai-ngoi-but=".$term->slug; ?>" class="btn btn-sm btn-black btn-circle  <?php echo $current_loai_ngoi_but == $term->slug ? '' : 'no-active'; ?>" data-slug="<?php echo esc_attr($term->slug); ?>">
                            <?php echo esc_html($term->name); ?>
                        </a>
                    <?php endforeach;
                endif; ?>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12">
                <div class="des col-sm-12 content">
                    <?php //do_action( 'woocommerce_archive_description' ); ?>
                    <div class="clearfix"></div>
                </div>
                <div class="row products">
                    <?php
                    if ( woocommerce_product_loop() ) {
                        // echo '<div class="col-sm-12">';
                        // do_action( 'woocommerce_before_shop_loop' );
                        // echo '</div>';
                        // woocommerce_product_loop_start();
                        $total = wc_get_loop_prop('total');
                        $per_page = wc_get_loop_prop('per_page');
                        $last_page = ceil($total / $per_page);
                        // echo '<div class="products">';
                        if ($total) {
                            while ( have_posts() ) {
                                the_post();
                                do_action( 'woocommerce_shop_loop' );
                                wc_get_template_part( 'content', 'product' );
                            }
                        }
                        // echo '</div>';

                        // woocommerce_product_loop_end();
                        // echo '<div class="col-sm-12">';
                        // do_action( 'woocommerce_after_shop_loop' );
                        // echo '</div>';
                        
                    } else {
                        echo '<div class="col-sm-12 mb-3">';
                        // do_action( 'woocommerce_no_products_found' );
                        _e('Không tìm thấy sản phẩm nào');
                        echo '</div>';
                    }
                    ?>
                </div>
                <div class="row">
                    <?php
                    if ($last_page > 1) {
                        echo '<div class="col-sm-12 text-center mb-3">';
                        echo '<button data-paged="1" data-per_page="'.$per_page.'" data-last_page="'.$last_page.'" class="btn btn-black btn-circle load-more">Xem thêm sản phẩm</button>';
                        echo '</div>';
                    }
                    if( function_exists('wp_bootstrap_pagination') ) wp_bootstrap_pagination();
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php

$hero_content = get_field('hero_content', 'product_cat_' . $term_id);
if($hero_content){
    echo '<div class="container-fluid">
        <div class="row">
            <div class="col-sm-12 pt-3 pb-3">
                <div class="hero-content content">
                    '.$hero_content.'
                </div>
            </div>
        </div>
    </div>';
} ?>


<?php
$faq_items_1 = get_field('faq_items_1', 'product_cat_' . $term_id);
$faq_subtitle = get_field('faq_subtitle', 'product_cat_' . $term_id);
$site_favicon = get_field('favicon', 'option');
if ($faq_items_1) { ?>
<section id="faqs_home" class="container-fluid">
    <div class="row">
        <div class="col-sm-12 title-home">
            <h2 class="txt-main">Câu hỏi thường gặp <?php echo esc_html($term_name); ?></h2>
        </div>
        <?php if ($faq_subtitle) { ?>
        <div class="col-sm-12">
            <p class="home-faq-subtitle"><?php echo esc_html($faq_subtitle); ?></p>
        </div>
        <?php } ?>
        <div class="col-sm-12">
            <div class="home-faq-grid row g-3">
                <?php foreach ($faq_items_1 as $key => $faq_item) : ?>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="home-faq-card">
                        <span class="home-faq-num"><?php echo (int) $key + 1; ?></span>
                        <div class="home-faq-icon">
                            <?php if ($site_favicon) { ?>
                            <img src="<?php echo esc_url($site_favicon); ?>" alt="" aria-hidden="true">
                            <?php } ?>
                        </div>
                        <div class="home-faq-content">
                            <h3 class="home-faq-title"><?php echo wp_kses_post($faq_item['question']); ?></h3>
                            <p class="home-faq-desc"><?php echo wp_kses_post($faq_item['answer']); ?></p>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
<?php } ?>


<?php get_template_part('parts/cat-banners'); ?>
<?php //get_template_part('parts/banner_ngoi_but_cat'); ?>
<?php get_template_part('parts/member'); ?>
<?php
function child_theme_footer_script() { global $term_id; ?>
<script type="text/javascript">
jQuery(document).ready(function($){
    $('.owl-category').owlCarousel({
        loop:true,
        dots: false,
        nav: true,
        margin:25,
        stagePadding: 0,
        navText: ['<i class="fas fa-chevron-left"></i>', '<i class="fas fa-chevron-right"></i>'],
        autoplay:false,
        responsive:{
            100:{
                items:2,
                margin:10,
            },480:{
                items:3,
                margin:15,
            },580:{
                items:5,
            },
            768:{
                items:7,
            },
        }
    });
    $('.products-carousel, .owl-cat-banner').owlCarousel({
        loop: true,
        margin: 10,
        nav: true,
        dots: false,
        navText: ['<i class="fas fa-long-arrow-alt-left"></i>', '<i class="fas fa-long-arrow-alt-right"></i>'],
        responsive:{
            0:{
                items:2,
                slideBy: 2,
                autoplayTimeout: 5000,
            },
            576:{
                margin: 20,
                items:3,
                slideBy: 3,
                autoplayTimeout: 5000,
            },
            768:{
                items:4,
                margin: 40,
                slideBy: 4,
                autoplayTimeout: 7000,
            },
            992:{
                margin: 40,
                items:5,
                slideBy: 5,
                autoplayTimeout: 7000,
            }
        }
    });
    $('.load-more').click(function(){
        let $this = $(this);
        let paged = parseInt($this.data('paged')) + 1;
        let per_page = parseInt($this.data('per_page'));
        let last_page = parseInt($this.data('last_page'));
        $.ajax({
            url: '<?php echo admin_url('admin-ajax.php'); ?>',
            type: 'POST',
            data: {
                action: 'load_more_products',
                paged: paged,
                per_page: per_page,
                filter_dong_san_pham: '<?php echo isset($_GET['filter_dong-san-pham']) ? $_GET['filter_dong-san-pham'] : ''; ?>',
                filter_loai_ngoi_but: '<?php echo isset($_GET['filter_loai-ngoi-but']) ? $_GET['filter_loai-ngoi-but'] : ''; ?>',
                filter_mau_sac: '<?php echo isset($_GET['filter_mau-sac']) ? $_GET['filter_mau-sac'] : ''; ?>',
                price_range: '<?php echo isset($_GET['price_range']) ? $_GET['price_range'] : ''; ?>',
                term_id: '<?php echo $term_id; ?>',
                product_cat: '<?php echo isset($_GET['product_cat']) ? $_GET['product_cat'] : ''; ?>',
                orderby: '<?php echo isset($_GET['orderby']) ? $_GET['orderby'] : ''; ?>',
            },
            beforeSend: function() {
                $this.text('Loading...');
                showLoader();
            },
            success: function(response) {
                if(response) {
                    $('.products').append(response);
                    $this.text('Xem thêm sản phẩm');
                    $this.data('paged', paged);
                    
                    if(paged >= last_page) {
                        $this.hide();
                    }
                } else {
                    $this.hide();
                }
                hideLoader();
            },
            error: function(response) {
                hideLoader();
            }
        });
    });
    // Chỉ chạy trên mobile
    function initMobileCarousel() {
        if ($(window).width() < 768) {
            let html = '<div class="owl-mobile owl-theme owl-carousel nav-middle bt nav-style2 col-md-12">';
            $('#banner_ngoi_but_cat_row img').each(function(){
                let link = $(this).parent().attr('href');
                html += `<a href="${link}"><img src="${$(this).attr('src')}" alt="banner"></a>`;
            });
            html += '</div>';
            $('#banner_ngoi_but_cat_row').html(html);

            html = '<div class="owl-mobile owl-theme owl-carousel nav-middle bt nav-style2 col-md-12">';
            $('#banner_6 .row img').each(function(){
                let link = $(this).parent().attr('href');
                html += `<a href="${link}"><img src="${$(this).attr('src')}" alt="banner"></a>`;
            });
            html += '</div>';
            $('#banner_6 .row').html(html);

            $('.owl-mobile').owlCarousel({
                loop: true,
                margin: 0,
                nav: true,
                dots: false,
                navText: ['<i class="fas fa-chevron-left"></i>', '<i class="fas fa-chevron-right"></i>'],
                items: 1
            });
        } else {
            // Hủy carousel nếu đang chạy trên desktop
            $('.owl-mobile').trigger('destroy.owl.carousel').removeClass('owl-mobile owl-carousel owl-theme');
        }
    }

    // Chạy khi load trang
    initMobileCarousel();

    // Chạy khi resize window
    var resizeTimer;
    $(window).on('resize', function() {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(function() {
            initMobileCarousel();
        }, 250);
    });
});
</script>
<?php }
add_action( 'wp_footer', 'child_theme_footer_script' );get_footer(); ?>