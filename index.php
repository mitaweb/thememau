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
<div class="container-fluid pt-4 pb-4" id="tabs_products">
    <div class="row">
        <div class="col-sm-12">
            <div class="title-home">
                <h2 class="txt-main">Thế Giới Bút - Đại lý chính hãng bút Montblanc, bút Parker, Bút ký cao cấp</h2>
            </div>
        </div>

        <div class="col-sm-12">
            <ul class="nav nav-tabs sticker no-border mb-4" id="productTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active sticker" id="new-tab" data-bs-toggle="tab" data-bs-target="#new" type="button" role="tab" aria-controls="new" aria-selected="true">Sản Phẩm Mới <span class="icon">NEW</span></button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link sticker" id="bestseller-tab" data-bs-toggle="tab" data-bs-target="#bestseller" type="button" role="tab" aria-controls="bestseller" aria-selected="false"><span class="hidden-mobile">Sản Phẩm </span>Bán Chạy<span class="icon">HOT</span></button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link sticker" id="sale-tab" data-bs-toggle="tab" data-bs-target="#sale" type="button" role="tab" aria-controls="sale" aria-selected="false"><span class="hidden-mobile">Sản Phẩm </span>Giảm Giá <span class="icon">SALE OFF</span></button>
                </li>
            </ul>
            <div class="tab-content" id="productTabsContent">
                <div class="tab-pane fade show active" id="new" role="tabpanel" aria-labelledby="new-tab">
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

<div id="cat_cao_cap" class="container-fluid">
    <div class="row">
        <div class="col-sm-12 title-home left">
            <h5 class="txt-main">BÚT KÝ CAO CẤP</h5>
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
<div id="nenmua" class="container-fluid">
    <div class="row">
        <div class="col-sm-12 title-home">
            <h5 class="txt-main"><?php the_field('tdnm','option') ?></h5>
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
            <h5 class="txt-main">CHƯƠNG TRÌNH KHUYẾN MẠI</h5>
        </div>
    </div>
    <div class="row row-banner-hinh">
        <?php foreach(get_field('banner_hinh','option') as $item): ?>
        <div class="col-sm-4 item-banner-hinh">
            <a href="<?php echo $item['link'] ?>" class="banner">
                <img src="<?php echo $item['anh'] ?>" alt="banner">
            </a>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<div id="khachhang" class="">
    <div class="row">
        <div class="col-sm-12 title-home">
            <h5 class="txt-main">KHÁCH HÀNG THÂN THIẾT</h5>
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
                <h5 class="txt-main">CÙNG VỚI CÁC HÃNG SẢN XUẤT</h5>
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
            <h5 class="txt-main">Video chia sẻ kinh nghiệm</h5>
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
    $('.slider').html(html).owlCarousel({
        loop:true,
        dots: false,
        nav: false,
        margin:15,
        stagePadding: 0,
        navText: ['<i class="fa fa-angle-left" aria-hidden="true"></i>', '<i class="fa fa-angle-right" aria-hidden="true"></i>'],
        autoplay:true,
        responsive:{
            100:{
                items:1,
            }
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
            100:{
                items:2,
                margin: 10,
            },480:{
                items:3,
                margin: 10,
            },580:{
                items:6,
            },
            768:{
                items:8,
            },
        }
    });
    $('.products-carousel, .owl-cat-banner').owlCarousel({
        loop: true,
        margin: 20,
        nav: true,
        dots: false,
        autoplay: true,
        // slideBy: 'all',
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
    $('.owl-nenmua').owlCarousel({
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
            },
            576:{
                items:3,
                margin: 10,
            },
            768:{
                items:4,
                margin: 30,
            },
            992:{
                items:5,
                margin: 40,
            }
        }
    });
    const $owl = $('.owl-logo').owlCarousel({
        loop: true,
        margin: 20,
        nav: false,
        autoplay: true,
        navText: ['<i class="fas fa-long-arrow-alt-left"></i>', '<i class="fas fa-long-arrow-alt-right"></i>'],
        dots: false,
        // autoplayHoverPause:true,
        autoplayTimeout: 0,
        slideTransition: 'linear',
        autoplaySpeed: 2000,
        mouseDrag: false,
        touchDrag: false,
        // smartSpeed: 2000,
        responsive:{
            0:{
                items:2
            },
            480:{
                items:3
            },
            768:{
                items:6
            },
            1280:{
                margin: 30,
                items:8
            }
        }
    });
    setInterval(() => {
        console.log('play');
        $owl.trigger('next.owl.carousel',[2000]);
        // $owl.trigger('play.owl.autoplay',[2000]);
    }, 2100);

    $('.owl-khach').owlCarousel({
        loop: true,
        dots: false,
        nav: true,
        margin: 20,
        autoplay: true,
        navText: ['<i class="fas fa-long-arrow-alt-left"></i>', '<i class="fas fa-long-arrow-alt-right"></i>'],
        responsive:{
            0:{
                items:1,
                margin: 10,
                autoplayTimeout: 5000,
            },
            480:{
                items:2,
                margin: 10,
                slideBy: 2,
                autoplayTimeout: 5000,
            },
            768:{
                items:4,
                margin: 30,
                slideBy: 4,
                autoplayTimeout: 7000,
            }
        }
    });
    $('.owl-hangsx').owlCarousel({
        loop: true,
        margin: 20,
        nav: true,
        navText: ['<i class="fas fa-long-arrow-alt-left"></i>', '<i class="fas fa-long-arrow-alt-right"></i>'],
        dots: false,
        // autoplay: true,
        slideBy: 'page',
        // autoplayTimeout: 1000,
        responsive:{
            0:{
                items:1,
                margin: 10,
            },
            480:{
                items:2,
                margin: 10,
            },
            768:{
                margin: 30,
                items:4,
            },
            1440:{
                margin: 30,
                items:5,
            }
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

    // Initialize carousel when tab is shown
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
    // $(".marqueme").clone().appendTo(".marquestarthere");

    // Chỉ chạy trên mobile
    function initMobileCarousel() {
        if(!firstLoad) return;
        if ($(window).width() < 768) {
            let html = '<div class="owl-mobile owl-theme owl-carousel nav-middle bt nav-style2 col-md-12">';
            $('.row-video .item-video').each(function(){
                html += `<div class="item">${$(this).html()}</div>`;
                // let link = $(this).parents('a').attr('href');
                // html += `<a href="${link}"><img src="${$(this).attr('src')}" alt="banner"></a>`;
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
            // Hủy carousel nếu đang chạy trên desktop
            $('.owl-mobile').trigger('destroy.owl.carousel').removeClass('owl-mobile owl-carousel owl-theme');
        }
        firstLoad = false;
    }

    // Chạy khi load trang
    if(firstLoad) initMobileCarousel();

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