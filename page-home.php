<?php
/*
Template Name: Home
*/
get_header(); ?>
<?php //echo do_shortcode('[masterslider id="1"]'); ?>
<div class="slider owl-carousel owl-theme"></div>
<div id="hang_tieu_bieu">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="owl-carousel owl-theme owl-category nav-middle">
                    <?php foreach(get_field('hang_tieu_bieu','option') as $item): ?>
                    <?php
                    $term = $item['nhom_sp'];
                    $link = '';
                    if($term){
                        $link = get_term_link($term->term_id);
                        $term_slug    = $term->slug;
                        $taxonomy     = 'product_cat';
                    }
                    ?>
                    <a href="<?php echo $link ?>" class="item_htb">
                        <img src="<?php echo $item['anh']['url'] ?>" alt="<?php echo $term->name ?>">
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$holiday_enabled = get_field('le_hoi_enabled', 'option');
$holiday_name = get_field('le_hoi_name', 'option');
$holiday_icon = get_field('le_hoi_icon', 'option');
$holiday_categories = get_field('le_hoi_categories', 'option');
// Lấy ảnh ruy băng từ ACF (trả về URL)
$holiday_sale_icon = get_field('le_hoi_icon_sale', 'option'); 
?>

<div class="container-fluid pt-4 pb-4" id="tabs_products">
    <div class="row">
        <div class="col-sm-12">
            <div class="title-home">
                <h1 class="txt-main sm">Thế Giới Bút - Đại lý chính hãng bút Montblanc, bút Parker, Bút ký cao cấp</h1>
            </div>
        </div>
        <div class="col-sm-12">
            <ul class="nav nav-tabs sticker no-border mb-4" id="productTabs" role="tablist">
                
                <?php if ($holiday_enabled ): ?>
                <li class="nav-item" role="presentation">
                    <button class="nav-link active sticker" id="holiday-tab" data-bs-toggle="tab" data-bs-target="#holiday" type="button" role="tab" aria-controls="holiday" aria-selected="true">
                        <?php echo esc_html($holiday_name); ?> 
                        <span class="icon"><?php echo esc_html($holiday_icon); ?></span>
                    </button>
                </li>
                <?php endif; ?>
                
                <li class="nav-item" role="presentation">
                    <button class="nav-link <?php echo (!$holiday_enabled) ? 'active' : ''; ?> sticker" id="new-tab" data-bs-toggle="tab" data-bs-target="#new" type="button" role="tab" aria-controls="new" aria-selected="<?php echo (!$holiday_enabled ) ? 'true' : 'false'; ?>">
                       Sản Phẩm Mới <span class="icon">NEW</span>
                    </button>
                </li>
                
                <li class="nav-item" role="presentation">
                    <button class="nav-link sticker" id="bestseller-tab" data-bs-toggle="tab" data-bs-target="#bestseller" type="button" role="tab" aria-controls="bestseller" aria-selected="false">
                        <span class="hidden-mobile">Sản Phẩm </span>Bán Chạy<span class="icon">HOT</span>
                    </button>
                </li>
                
                <li class="nav-item" role="presentation">
                    <button class="nav-link sticker" id="sale-tab" data-bs-toggle="tab" data-bs-target="#sale" type="button" role="tab" aria-controls="sale" aria-selected="false">
                        <span class="hidden-mobile">Sản Phẩm </span>Giảm Giá <span class="icon">SALE OFF</span>
                    </button>
                </li>
            </ul>
            
            <div class="tab-content" id="productTabsContent">
                
                <?php if ($holiday_enabled ): ?>
           
                    <div class="tab-pane fade show active" id="holiday" role="tabpanel" aria-labelledby="holiday-tab">
                    <?php
                        $pinned_products = get_field('le_hoi_pinned_product', 'option');
                        
                        if (!is_array($pinned_products)) {
                            $pinned_products = $pinned_products ? array($pinned_products) : array();
                        }

                        $exclude_ids = array();
                        foreach ($pinned_products as $p) {
                            if (isset($p->ID)) $exclude_ids[] = $p->ID;
                        }

                        $args = array(
                            'post_type' => 'product',
                            'posts_per_page' => 20,
                            'post__not_in' => $exclude_ids,
                            'tax_query' => array(
                                array(
                                    'taxonomy' => 'product_cat',
                                    'field' => 'term_id',
                                    'terms' => $holiday_categories,
                                    'operator' => 'IN'
                                )
                            ),
                            'orderby' => 'menu_order',
                            'order' => 'ASC'
                        );
                        $loop = new WP_Query($args);

                        if (!empty($pinned_products)) {
                            echo '<div class="row">';
                            
                            echo '<div class="col-xl-5 col-lg-5 col-md-12 col-sm-12 mb-3 mb-md-0">';
                                echo '<div class="row">'; 
                                
                                global $post;
                                $original_post = $post;
                                
                                foreach ($pinned_products as $pinned_post) {
                                    if (!($pinned_post instanceof WP_Post)) continue;

                                    $post = $pinned_post;
                                    setup_postdata($post);
                                    global $product;
                                    $product = wc_get_product($post->ID);
                                    
                                    echo '<div class="col-6 mb-3">'; 
                                        echo '<div class="pinned-item h-100">'; 
                                        wc_get_template_part('content', 'product-owl');
                                        echo '</div>';
                                    echo '</div>';
                                }
                                
                                $post = $original_post;
                                wp_reset_postdata();
                                
                                echo '</div>'; 
                            echo '</div>'; 

                            echo '<div class="col-xl-7 col-lg-7 col-md-12 col-sm-12">';
                                if ($loop->have_posts()) {
                                    echo '<div class="owl-carousel owl-theme products-carousel slider-holiday-right nav-middle nav-style2">';
                                    while ($loop->have_posts()) : $loop->the_post();
                                        wc_get_template_part('content', 'product-owl');
                                    endwhile;
                                    echo '</div>';
                                }
                            echo '</div>';
                            
                            echo '</div>'; 
                        } else {
                            if ($loop->have_posts()) {
                                echo '<div class="owl-carousel owl-theme products-carousel nav-middle nav-style2">';
                                while ($loop->have_posts()) : $loop->the_post();
                                    wc_get_template_part('content', 'product-owl');
                                endwhile;
                                echo '</div>';
                            } else {
                                echo '<p>Chưa có sản phẩm nào cho chương trình này.</p>';
                            }
                        }
                        wp_reset_postdata();
                        ?>
                    </div>
          
                <?php endif; ?>
                
                <div class="tab-pane fade <?php echo (!$holiday_enabled ) ? 'show active' : ''; ?>" id="new" role="tabpanel" aria-labelledby="new-tab">
                    <?php
                    $args = array(
                        'post_type' => 'product',
                        'posts_per_page' => 20,
                        'orderby' => 'date',
                        'order' => 'DESC'
                    );
                    $loop = new WP_Query($args);
                    if ($loop->have_posts()) {
                        echo '<div class="owl-carousel owl-theme products-carousel nav-middle nav-style2">';
                        while ($loop->have_posts()) : $loop->the_post();
                            wc_get_template_part('content', 'product-owl');
                        endwhile;
                        echo '</div>';
                    }
                    wp_reset_postdata();
                    ?>
                </div>
                
                <div class="tab-pane fade" id="bestseller" role="tabpanel" aria-labelledby="bestseller-tab">
                    <?php
                    $taxonomy_ids = get_field('sp_ban_chay', 'option');
                    $args = array(
                        'post_type' => 'product',
                        'posts_per_page' => 20,
                        'tax_query' => array(
                            array(
                                'taxonomy' => 'product_cat',
                                'field' => 'term_id',
                                'terms' => $taxonomy_ids
                            )
                        ),
                        'orderby' => 'menu_order'
                    );
                    $loop = new WP_Query($args);
                    if ($loop->have_posts()) {
                        echo '<div class="owl-carousel owl-theme products-carousel nav-middle nav-style2">';
                        while ($loop->have_posts()) : $loop->the_post();
                            wc_get_template_part('content', 'product-owl');
                        endwhile;
                        echo '</div>';
                    }
                    wp_reset_postdata();
                    ?>
                </div>
                
                <div class="tab-pane fade" id="sale" role="tabpanel" aria-labelledby="sale-tab">
                    <?php
                    $args = array(
                        'post_type' => 'product',
                        'posts_per_page' => 20,
                        'meta_query' => array(
                            'relation' => 'OR',
                            array(
                                'key' => '_sale_price',
                                'value' => 0,
                                'compare' => '>',
                                'type' => 'NUMERIC'
                            ),
                            array(
                                'key' => '_min_variation_sale_price',
                                'value' => 0,
                                'compare' => '>',
                                'type' => 'NUMERIC'
                            )
                        )
                    );
                    $loop = new WP_Query($args);
                    if ($loop->have_posts()) {
                        echo '<div class="owl-carousel owl-theme products-carousel nav-middle nav-style2">';
                        while ($loop->have_posts()) : $loop->the_post();
                            wc_get_template_part('content', 'product-owl');
                        endwhile;
                        echo '</div>';
                    }
                    wp_reset_postdata();
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="banner-cat" class="container-fluid">
    <div class="row row-banner-cat">
        <?php foreach(get_field('banner_home_cat','option') as $key => $item): ?>
        <div class="col-md-4 col-sm-12 item-banner-cat">
            <a href="<?php echo $item['link'] ?>" class="banner <?php echo $key == 1 ? 'info-right' : '' ?>">
                <img src="<?php echo $item['anh'] ?>" alt="<?php echo $item['tieu_de'] ?>">
                <div class="info">
                    <h3 style="color: <?php echo !$item['color'] ? 'var(--mau3)' : $item['color']; ?>" class="title-banner"><?php echo $item['tieu_de'] ?></h3>
                    <span class="btn btn-lg btn-black btn-circle">Khám Phá Ngay</span>
                </div>
            </a>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<div id="cat_cao_cap" class="container-fluid mb-3">
    <div class="row">
        <div class="col-sm-12 title-home left">
            <h2 class="txt-main">BÚT KÝ CAO CẤP</h2>
        </div>
        <?php
        $term_id = get_field('cat_cao_cap','option');
        $args = array(
            'post_type' => 'product',
            'posts_per_page' => 10,
            'orderby' => 'date',
            'order' => 'DESC',
            'tax_query' => array(
                array(
                    'taxonomy' => 'product_cat',
                    'field' => 'id',
                    'terms' => $term_id
                )
            )
        );
        $loop = new WP_Query($args);
        if ($loop->have_posts()) {
            echo '<div class="owl-carousel owl-theme products-carousel nav-middle nav-style2">';
            while ($loop->have_posts()) : $loop->the_post();
                wc_get_template_part('content', 'product-owl');
            endwhile;
            echo '</div>';
        }
        wp_reset_postdata();
    ?>
    </div>
</div>


<?php
$child_terms = get_field('cat_nb_home','option');
if(!empty($child_terms) && !is_wp_error($child_terms)) { ?>
<style>
    .owl_cat_child .info{
        padding: 0 10px;
        height: 3.5em;
        min-height: 3.5em;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        overflow: hidden;
        background: var(--den);
        border-radius: 5px;
    }
    .owl_cat_child .info .title-child{
        margin: 0;
        line-height: 1.25;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        width: 100%;
    }
</style>
<div class="container-fluid">
    <div class="row">
        <div class="col-sm-12 mb-4">
            <div class="title-home">
                <h2 class="txt-main">Thương hiệu bút ký cao cấp nổi bật</h2>
            </div>
            <div class="owl-carousel owl-theme owl-category2 nav-middle nav-style">
            <?php
            foreach($child_terms as $child) {
                $thumbnail_id = get_term_meta($child->term_id, 'thumbnail_id', true);
                $image = wp_get_attachment_url($thumbnail_id);
                ?>
                <div class="owl_cat_child">
                    <a href="<?php echo get_term_link($child); ?>" class="">
                        <div class="info">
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
<?php } ?>

<div id="banner" class="container-fluid">
    <div class="row row-banner-1">
        <?php foreach(get_field('banner_home_1','option') as $item): ?>
        <div class="col-sm-6 item-banner-1">
            <a href="<?php echo $item['link'] ?>" class="banner">
                <img src="<?php echo $item['anh'] ?>" alt="<?php echo $item['tieu_de'] ?>">
                <div class="info">
                    <h3 style="color: <?php echo !$item['color'] ? 'var(--mau3)' : $item['color']; ?>" class="title-banner"><?php echo $item['tieu_de'] ?></h3>
                    <span class="btn btn-lg btn-black btn-circle">Khám Phá Ngay</span>
                </div>
            </a>
        </div>
        <?php endforeach; ?>
    </div>
    <div class="row row-banner-2">
        <?php foreach(get_field('banner_home_2','option') as $item): ?>
        <div class="col-sm-4">
            <a href="<?php echo $item['link'] ?>" class="banner info-top">
                <img src="<?php echo $item['anh'] ?>" alt="<?php echo $item['tieu_de'] ?>">
                <div class="info">
                    <h3 class="title-banner"><?php echo $item['tieu_de'] ?></h3>
                    <p><?php echo $item['dien_giai'] ?></p>
                    <span class="btn btn-lg btn-black btn-circle">Khám Phá Ngay</span>
                </div>
            </a>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<section id="faqs_home" class="container-fluid">
    <div class="row">
        <div class="col-sm-12 title-home">
            <h2 class="txt-main">Vì sao nên chọn Thế Giới Bút?</h2>
        </div>
        <div class="col-sm-12">
            <p class="home-faq-subtitle">6 lý do giúp bạn an tâm chọn mua bút ký tại Thế Giới Bút</p>
        </div>
        <div class="col-sm-12">
            <div class="home-faq-grid row g-3">
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="home-faq-card">
                        <span class="home-faq-num">1</span>
                        <div class="home-faq-icon">
                            <i class="fas fa-shield-alt" aria-hidden="true"></i>
                        </div>
                        <div class="home-faq-content">
                            <h3 class="home-faq-title">Chính hãng 100%</h3>
                            <p class="home-faq-desc">Cam kết sản phẩm chính hãng, nguồn gốc xuất xứ rõ ràng, đầy đủ giấy tờ.</p>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="home-faq-card">
                        <span class="home-faq-num">2</span>
                        <div class="home-faq-icon">
                            <i class="fas fa-store" aria-hidden="true"></i>
                        </div>
                        <div class="home-faq-content">
                            <h3 class="home-faq-title">Showroom lớn, xem trực tiếp dễ</h3>
                            <p class="home-faq-desc">Không gian trưng bày hiện đại, đa dạng mẫu mã cho trải nghiệm thực tế dễ dàng.</p>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="home-faq-card">
                        <span class="home-faq-num">3</span>
                        <div class="home-faq-icon">
                            <i class="fas fa-gift" aria-hidden="true"></i>
                        </div>
                        <div class="home-faq-content">
                            <h3 class="home-faq-title">Khắc tên, gói quà, thiệp miễn phí</h3>
                            <p class="home-faq-desc">Cá nhân hoá theo yêu cầu, đóng gói sang trọng, tặng thiệp miễn phí.</p>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="home-faq-card">
                        <span class="home-faq-num">4</span>
                        <div class="home-faq-icon">
                            <i class="fas fa-user-check" aria-hidden="true"></i>
                        </div>
                        <div class="home-faq-content">
                            <h3 class="home-faq-title">Tư vấn chọn bút đúng nhu cầu</h3>
                            <p class="home-faq-desc">Đội ngũ am hiểu sản phẩm, tư vấn tận tình giúp bạn chọn bút phù hợp nhất.</p>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="home-faq-card">
                        <span class="home-faq-num">5</span>
                        <div class="home-faq-icon">
                            <i class="fas fa-shipping-fast" aria-hidden="true"></i>
                        </div>
                        <div class="home-faq-content">
                            <h3 class="home-faq-title">Giao nhanh, hỗ trợ tận tâm</h3>
                            <p class="home-faq-desc">Giao nhanh toàn quốc, đóng gói kỹ lưỡng, hỗ trợ trước và sau khi mua.</p>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="home-faq-card">
                        <span class="home-faq-num">6</span>
                        <div class="home-faq-icon">
                            <i class="fas fa-certificate" aria-hidden="true"></i>
                        </div>
                        <div class="home-faq-content">
                            <h3 class="home-faq-title">Bảo hành và hậu mãi rõ ràng</h3>
                            <p class="home-faq-desc">Chính sách minh bạch, hỗ trợ đổi/trả nhanh chóng, rõ ràng.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<div id="nenmua" class="container-fluid">
    <div class="row">
        <div class="col-sm-12 title-home">
            <h3 class="txt-main"><?php the_field('tdnm','option') ?></h3>
            <p class="txt-sub"><?php the_field('tdnm_dd','option') ?></p>
        </div>
        <div class="col-sm-12">
            <div class="owl-carousel owl-theme owl-nenmua nav-middle nav-style2 bt">
                <?php foreach(get_field('dsnenmua_sp','option') as $item) { ?>
                <div class="item">
                    <div class="wp-hover thumbnail-pro-cat ">
                        <?php
                        $image = $item['image'];
                        $post = $item['product'];
                        $thumbnail = $image ? $image['url'] : get_the_post_thumbnail_url($post->ID, 'medium');
                        $large = $image ? $image['url'] : get_the_post_thumbnail_url($post->ID, 'large');
                        $gallery_ids = get_post_meta($post->ID, '_product_image_gallery', true);
                        $gallery_array = array_filter(explode(',', $gallery_ids));
                        $first_gallery_image = '';
                        if (!empty($gallery_array)) {
                            $first_gallery_image = wp_get_attachment_image_url($gallery_array[0], 'medium');
                        }
                        $product = wc_get_product($post->ID);
                        $price_html = $product->get_price_html();
                        $giamgia = 0;
                        $percentage = '';
                        if($product->is_on_sale()){ ?>
                            <span class="percent d-none">
                                <?php
                                if($product->is_type( 'simple' )){
                                    $percentage = round( ( ( $product->regular_price - $product->sale_price ) / $product->regular_price ) * 100 );
                                    // $giamgia = sprintf( __('-%s', 'woocommerce' ), $percentage . '%' );
                                }else{
                                    $available_variations = $product->get_available_variations();
                                    $giabd = $available_variations[0]['display_regular_price'];
                                    $giasau = $available_variations[0]['display_price'];
                                    $percentage = round( ( ( $giabd - $giasau ) / $giabd ) * 100 );
                                    // $giamgia = sprintf( __('-%s', 'woocommerce' ), $percentage . '%' );
                                }
                                ?>
                            </span>
                        <?php } ?>
                        <a class="item-nenmua thumbnail-pro-cat " data-percent="<?php echo $percentage ?>" data-link='<?php echo get_the_permalink($post->ID) ?>' data-giamgia='<?php echo $giamgia ?>' data-mainimg="<?php echo $large ?>" data-price='<?php echo $price_html ?>' href="#" data-id="<?php echo $post->ID; ?>" data-first_gallery_image="<?php echo $first_gallery_image ?>" data-name="<?php echo $post->post_title ?>" >
                            <img src="<?php echo $thumbnail ?>" alt="<?php echo $post->post_title ?>">
                            <i class="fas fa-cart-plus icon-quick-buy"></i>
                        </a>
                    </div>
                </div>
                <?php } ?>
            </div>
        </div>
    </div>
</div>
<div id="banner_hinh" class="container-fluid">
    <div class="row">
        <div class="col-sm-12 title-home">
            <h2 class="txt-main">DỊCH VỤ TƯ VẤN</h2>
        </div>
    </div>
    <div class="row row-banner-hinh">
        <?php foreach(get_field('banner_hinh','option') as $item): ?>
        <div class="col-sm-4 item-banner-hinh">
            <a href="<?php echo $item['link'] ?>" class="banner">
                <img src="<?php echo $item['anh'] ?>" alt="banner">
                <div class="info">
                    <h3 style="color: <?php echo !$item['color'] ? 'var(--mau3)' : $item['color']; ?>" class="title-banner"><?php echo $item['tieu_de'] ?></h3>
                    <span class="btn btn-lg btn-black btn-circle">Khám Phá Ngay</span>
                </div>
            </a>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<div id="khachhang" class="">
    <div class="row">
        <div class="col-sm-12 title-home">
            <h3 class="txt-main">KHÁCH HÀNG THÂN THIẾT</h3>
        </div>
        <div class="col-sm-12">
            <div class="marquee wplogos" style="background-color: var(--mau3);">
                <div id="logos" class="marquee-wrapper">
                    <ul class="flex">
                    <?php foreach(get_field('logo_hang','option') as $item): ?>
                    <li class="item">
                        <img src="<?php echo $item ?>" alt="logo">
                    </li>
                    <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="col-sm-12">
            <div class="owl-carousel owl-theme owl-khach nav-middle nav-style2 bt">
                <?php foreach(get_field('khach_hang_tt','option') as $item): ?>
                <div class="item-khach">
                    <img src="<?php echo $item['anh'] ?>" alt="logo">
                    <div class="info">
                        <b class="name"><?php echo $item['ten'] ?></b>
                        <p><?php echo $item['vi_tri'] ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
<div id="hang_sx">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12 title-home">
                <h3 class="txt-main">CÙNG VỚI CÁC HÃNG SẢN XUẤT</h3>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 owl-theme owl-hangsx nav-bottom nav-style2 owl-carousel">
                <?php foreach(get_field('nhan_xet_hang','option') as $item): ?>
                <div class="item_nhan_xet">
                    <img src="<?php echo $item['image']['url'] ?>" alt="hãng">
                    <div class="info">
                        <p><?php echo $item['noi_dung'] ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
<div class="container-fluid" id="videos">
    <div class="row">
        <div class="col-md-12 title-home">
            <h3 class="txt-main">Video chia sẻ kinh nghiệm</h3>
        </div>
        <div class="col-sm-7 wp-main-video">
            <iframe width="100%" class="video" src="https://www.youtube.com/embed/<?php the_field('sku_yt_main','option') ?>?version=3&autoplay=1&loop=1&rel=0&showinfo=0&mute=1" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
        </div>
        <div class="col-sm-5">
            <div class="row row-video">
                <?php foreach(get_field('list_yt_sub','option') as $item): ?>
                <div class="col-sm-6 item-video">
                    <a href="#" data-id="<?php echo $item['ma_youtube_phu'] ?>" class="video-con">
                        <img src="https://img.youtube.com/vi/<?php echo $item['ma_youtube_phu'] ?>/maxresdefault.jpg" alt="video">
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
<div class="modal" id="modal-quick-buy" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-body">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        <form action="" method="post" class="quick-buy row">
            <div class="col-md-6">
                <img class="mainimg" src="<?php echo get_field('logo','option') ?>" alt="logo">
            </div>
            <div class="col-md-6 col-info">
                <div class="wpnd-qick-buy">
                    <img class="first_gallery_image hidden-mobile" src="<?php echo get_field('logo','option') ?>" alt="logo">
                    <b class="name">Tên sản phẩm</b>
                    <div class="gia gia-single"></div>
                    <a href="#" class="link-quick btn btn-lg btn-black btn-circle">Mua Ngay</a>
                </div>
            </div>
        </form>
      </div>
    </div>
  </div>
</div>
<?php
$noi_dung_popup = get_field('noi_dung_popup','option');
if($noi_dung_popup){
?>
<div class="modal auto-popup" id="modal-popup" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-body">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                <?php echo $noi_dung_popup ?>
            </div>
        </div>
    </div>
</div>
<?php } ?>

<?php get_template_part('parts/member'); ?>
<?php
function child_theme_footer_script() { ?>
<script type="text/javascript" src="<?php bloginfo('stylesheet_directory'); ?>/js/jquery.marquee.min.js"></script>
<script type="text/javascript">
jQuery(document).ready(function($){
    var firstLoad = true;
    $('#modal-popup').modal('show');
    <?php
    $slider = [];
    foreach(get_field('slider','option') as $item) if($item['anhsl_mobile']){
        $arr = [
            'link' => $item['link_slider'],
            'img_desktop' => $item['anhsl_laptop'],
            'img_mobile' => $item['anhsl_mobile'],
        ];
        $slider[] = $arr;
    }
    echo 'let slider = ' . json_encode($slider) . ';';
    ?>
    console.log('slider', slider);
    let html = '';
    let width_window = $(window).width();
    slider.forEach(item => {
        html += `<a href="${item.link}"><img src="${width_window < 768 ? item.img_mobile : item.img_desktop}" alt="slider"></a>`;
    });
    
    // --- SLIDER ĐẦU TRANG: HIỆU ỨNG FADE ---
    $('.slider').html(html).owlCarousel({
        items: 1,
        loop: true,
        dots: false,
        nav: false,
        margin: 0,
        stagePadding: 0,
        autoplay: true,
        autoplayTimeout: 6000,
        autoplayHoverPause: true,
        
        animateOut: 'fadeOut', 
        animateIn: 'fadeIn',
        smartSpeed: 1000,
        
        mouseDrag: false,
        touchDrag: false,

        responsive:{
            0:{
                items:1,
            }
        }
    });

    /* --- LOGIC MOBILE GRID (4 SP/SLIDE) --- */
    if(width_window < 768) {
        $('#new, #bestseller, #sale').find('.products-carousel').each(function(){
            var $container = $(this);
            var items = $container.children(); 
            var newHtml = '';
            
            var chunkSize = 4;
            for (var i = 0; i < items.length; i += chunkSize) {
                newHtml += '<div class="mobile-grid-slide">';
                for (var j = 0; j < chunkSize; j++) {
                    if (items[i + j]) {
                        newHtml += '<div class="mobile-grid-item">' + items[i + j].outerHTML + '</div>';
                    }
                }
                newHtml += '</div>';
            }
            $container.html(newHtml).addClass('owl-grid-mobile');
        });
    }

    /* --- KHỞI TẠO OWL CAROUSEL CÁC MỤC KHÁC --- */
    
    $('.products-carousel.owl-grid-mobile').owlCarousel({
        loop: true,
        margin: 0,
        nav: true,
        dots: false,
        autoplay: true,
        navText: ['<i class="fas fa-long-arrow-alt-left"></i>', '<i class="fas fa-long-arrow-alt-right"></i>'],
        items: 1, 
        autoplayTimeout: 5000,
        smartSpeed: 800
    });

    $('.products-carousel:not(.owl-grid-mobile):not(.slider-holiday-right), .owl-cat-banner').owlCarousel({
        loop: true,
        margin: 20,
        nav: true,
        dots: false,
        autoplay: true,
        navText: ['<i class="fas fa-long-arrow-alt-left"></i>', '<i class="fas fa-long-arrow-alt-right"></i>'],
        responsive:{
            0:{ 
                items:2,
                margin: 10,
                autoplay: true,
                slideBy: 2,
                autoplayTimeout: 5000,
            },
            576:{
                items:3,
                margin: 10,
                autoplay: true,
                slideBy: 3,
                autoplayTimeout: 5000,
            },
            768:{
                items:4,
                slideBy: 4,
                margin: 30,
                autoplayTimeout: 7000,
            },
            992:{
                items:5,
                slideBy: 5,
                autoplayTimeout: 7000,
                margin: 40,
            }
        }
    });

    $('.slider-holiday-right').owlCarousel({
        loop: true,
        margin: 20,
        nav: true,
        dots: false,
        autoplay: true,
        navText: ['<i class="fas fa-long-arrow-alt-left"></i>', '<i class="fas fa-long-arrow-alt-right"></i>'],
        responsive:{
            0:{ items: 2, margin: 10 },
            576:{ items: 2, margin: 15 },
            768:{ items: 3, margin: 20 },
            992:{ items: 3, margin: 20 },
            1200:{ items: 3, margin: 20 }
        }
    });

    $('.owl-category').owlCarousel({
        loop:true,
        dots: false,
        nav: true,
        margin:25,
        stagePadding: 0,
        navText: ['<i class="fas fa-chevron-left"></i>', '<i class="fas fa-chevron-right"></i>'],
        autoplay:false,
        responsive:{
            100:{ items:2, margin: 10 },
            480:{ items:3, margin: 10 },
            580:{ items:6 },
            768:{ items:8 },
        }
    });
    $('.owl-category2').owlCarousel({
        loop:true,
        dots: false,
        nav: true,
        margin:25,
        stagePadding: 0,
        navText: ['<i class="fas fa-chevron-left"></i>', '<i class="fas fa-chevron-right"></i>'],
        autoplay:false,
        responsive:{
            100:{ items:2, margin: 10 },
            480:{ items:3, margin: 10 },
            580:{ items:6 },
            768:{ items:8 },
        }
    });

    $('.owl-nenmua').owlCarousel({
        loop: true,
        margin: 20,
        nav: true,
        dots: false,
        autoplay: true,
        navText: ['<i class="fas fa-long-arrow-alt-left"></i>', '<i class="fas fa-long-arrow-alt-right"></i>'],
        responsive:{
            0:{ items:2, margin: 10 },
            576:{ items:3, margin: 10 },
            768:{ items:4, margin: 30 },
            992:{ items:5, margin: 40 }
        }
    });
    const $owl = $('.owl-logo').owlCarousel({
        loop: true,
        margin: 20,
        nav: false,
        autoplay: true,
        navText: ['<i class="fas fa-long-arrow-alt-left"></i>', '<i class="fas fa-long-arrow-alt-right"></i>'],
        dots: false,
        autoplayTimeout: 0,
        slideTransition: 'linear',
        autoplaySpeed: 2000,
        mouseDrag: false,
        touchDrag: false,
        responsive:{
            0:{ items:2 },
            480:{ items:3 },
            768:{ items:6 },
            1280:{ margin: 30, items:8 }
        }
    });
    setInterval(() => {
        $owl.trigger('next.owl.carousel',[2000]);
    }, 2100);

    $('.owl-khach').owlCarousel({
        loop: true,
        dots: false,
        nav: true,
        margin: 20,
        autoplay: true,
        navText: ['<i class="fas fa-long-arrow-alt-left"></i>', '<i class="fas fa-long-arrow-alt-right"></i>'],
        responsive:{
            0:{ items:1, margin: 10, autoplayTimeout: 5000 },
            480:{ items:2, margin: 10, slideBy: 2, autoplayTimeout: 5000 },
            768:{ items:4, margin: 30, slideBy: 4, autoplayTimeout: 7000 }
        }
    });
    $('.owl-hangsx').owlCarousel({
        loop: true,
        margin: 20,
        nav: true,
        navText: ['<i class="fas fa-long-arrow-alt-left"></i>', '<i class="fas fa-long-arrow-alt-right"></i>'],
        dots: false,
        slideBy: 'page',
        responsive:{
            0:{ items:1, margin: 10 },
            480:{ items:2, margin: 10 },
            768:{ margin: 30, items:4 },
            1440:{ margin: 30, items:5 }
        }
    });
    $("#logos").marquee({
        direction: 'left',
        speed: 20,
        loop: true,
        pausehover: false,
        spaceBetween: 20
    });

    $('.item-nenmua').on('click', function(e){
        e.preventDefault();
        var id = $(this).data('id');
        var first_gallery_image = $(this).data('first_gallery_image');
        var price = $(this).data('price');
        var mainimg = $(this).data('mainimg');
        var name = $(this).data('name');
        var giamgia = $(this).data('giamgia');
        var link = $(this).data('link');
        if(giamgia) price += `<span class="percent">${giamgia}</span>`;
        $('.quick-buy .gia').html(price);
        $('.quick-buy .name').html(name);
        $('.quick-buy .mainimg').attr('src', mainimg);
        $('.quick-buy .first_gallery_image').attr('src', first_gallery_image);
        $('.link-quick').attr('href', link);
        $('#modal-quick-buy').modal('show');
    });

    $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
        var target = $(e.target).attr("data-bs-target");
        $(target).find('.owl-carousel').trigger('refresh.owl.carousel');
    });
    $('body').on('click', '.video-con', function(){
        var id = $(this).data('id');
        let src = 'https://www.youtube.com/embed/' + id + '?version=3&autoplay=1&rel=0&showinfo=0';
        $('.wp-main-video iframe').attr('src', src);
        return false;
    });
    
    function initMobileCarousel() {
        if(!firstLoad) return;
        if ($(window).width() < 768) {
            let html = '<div class="owl-mobile owl-theme owl-carousel nav-middle bt nav-style2 col-md-12">';
            $('.row-video .item-video').each(function(){
                html += `<div class="item">${$(this).html()}</div>`;
            });
            html += '</div>';
            $('.row-video').html(html);
            
            $('.owl-mobile').owlCarousel({
                loop: true,
                margin: 10,
                nav: true,
                dots: false,
                navText: ['<i class="fas fa-chevron-left"></i>', '<i class="fas fa-chevron-right"></i>'],
                items: 2
            });

            html = '<div class="owl-mobile-1 mb-3 owl-theme owl-carousel nav-middle bt nav-style2 col-md-12">';
            $('.item-banner-hinh').each(function(){
                html += `<div class="item">${$(this).html()}</div>`;
            });
            html += '</div>';
            if($('.row-banner-hinh').length > 0) $('.row-banner-hinh').html(html);

            if($('.row-banner-hinh').length > 0) $('.owl-mobile-1').owlCarousel({
                loop: true,
                margin: 10,
                nav: true,
                dots: false,
                autoplay: true,
                navText: ['<i class="fas fa-chevron-left"></i>', '<i class="fas fa-chevron-right"></i>'],
                items: 1
            });
            
        } else {
            $('.owl-mobile').trigger('destroy.owl.carousel').removeClass('owl-mobile owl-carousel owl-theme');
        }
        firstLoad = false;
    }

    if(firstLoad) initMobileCarousel();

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