<?php get_header(); ?>
<link src="<?php bloginfo('stylesheet_directory'); ?>/css/jquery.fancybox.min.js"></li>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.css"/>
<style>
    #toc_container{
        /* border: none;
        padding: 0px; */
    }
    #toc_container p.toc_title{
        background-color: #344150;
        padding: 8px 10px;
        color: #fff;
    }
    #toc_container p.toc_title a{
        color: var(--mau1) !important;
    }
    .toc_list, #toc_container p.toc_title+ul.toc_list {
        color: #333;
        background: transparent;
        margin-top: 1px;
    }
    ul.toc_list li {
        display: block;
        list-style: none;
        margin: 0px 0px 0px 0px;
        line-height: normal;
        background: #f0f0f0 !important;
    }
    ul.toc_list li a {
        padding: 10px 15px;
        border-left: 5px solid #dde4e6;
        /* overflow: hidden; */
        display: block;
        width: 100%;
        color: #67707c;
        border-bottom: 1px solid #f9f9f9;
    }
    #toc_container ul ul {
        margin-left: 0px;
    }
    #toc_container ul ul a{
        padding-left: 30px;
    }
    .nav-tabs.no-border{
        margin-bottom: 0px;
    }
    .nav-tabs.no-border li{
        flex: 1;
    }
    .nav-tabs.no-border .nav-link{
        display: block;
        width: 100%;
        padding: 10px 20px;
    }
    .swiper {
      width: 100%;
      height: 100%;
    }
    .swiper-slide {
      text-align: center;
      font-size: 18px;
      background: #fff;
      display: flex;
      justify-content: center;
      align-items: center;
    }
    .swiper-slide a{
        width: 100%;
        height: 100%;
        display: block;
        max-height: 100%;
        padding: 10px;
        border-radius: 5px;
        border: 1px solid #e5e5e5;
    }
    .swiper-slide img {
        display: block;
        width: auto;
        height: 100%;
        object-fit: cover;
        margin: 0px auto;
    }
    .swiper-button-next, .swiper-button-prev{
        color: var(--mau3);
    }
    .swiper-button-next{
        bottom: unset;
        top: 30px;
        left: calc(50% - 17px);
        transform: rotate(-90deg) scale(0.8);
    }
    .swiper-button-prev{
        top: unset;
        bottom: 30px;
        left: calc(50% - 17px);
        transform: rotate(-90deg) scale(0.8);
    }
    .swiper-scrollbar, .swiper-pagination{
        display: none;
    }
    .wp-img-main, .content-info-product{
        padding: 10px;
        border-radius: 5px;
        border: 1px solid #e5e5e5;
    }
    @media (max-width: 767px) {
        #banner_6 .owl-carousel {
            height: auto;
        }
        #banner_6 .owl-carousel .owl-stage {
            display: flex;
            align-items: center;
        }
        #banner_6 .owl-carousel .owl-item {
            display: flex;
            justify-content: center;
            align-items: center;
            opacity: 0;
        }
        #banner_6 .owl-carousel .owl-item.active{
            opacity: 1;
        }
        #banner_6 .owl-carousel .owl-item img {
            width: auto;
            max-width: 100%;
            height: auto;
            margin: auto;
            display: block;
        }
    }
    @media (min-width: 768px) {
        .main-thumbnail{
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-direction: row;
            height: calc(100vh - 150px);
        }
        .wp-img-main, .content-info-product{
            padding: 10px;
            border-radius: 5px;
            height: calc(100vh - 150px);
            border: 1px solid #e5e5e5;
        }
        .content-info-product{
            overflow-y: auto;
        }
        .swiper-gallery{
            width: 180px;
            flex-shrink: 0;
        }
    }
    @media (min-width: 2000px) {
        .main-thumbnail, .wp-img-main, .content-info-product{
            min-height: 800px;
        }
    }
</style>
<?php the_post(); global $product; $is_variable = $product->is_type( 'variable' ); ?>
<div id="content" class="single-product pt-3">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12 col-lg-12"><?php do_action( 'woocommerce_before_single_product' ); ?></div>
            <div class="col-md-6 col-lg-6">
                <div class="main-thumbnail mb-10px">
                    <div class="swiper swiper-gallery">
                        <div class="swiper-wrapper">
                            <?php
                            $attachment_ids = $product->get_gallery_attachment_ids();
                            foreach( $attachment_ids as $attachment_id )
                            {
                            $post_thumbnail_url = wp_get_attachment_image_src( $attachment_id,'full' );
                            $post_thumbnail_url_small = wp_get_attachment_image_src( $attachment_id,'thumbnail' );
                            $post_thumbnail_url_large = wp_get_attachment_image_src( $attachment_id,'large' );
                            ?>
                            <div class="swiper-slide">
                                <a href="<?php echo $post_thumbnail_url_large[0]; ?>" class="cloudzoom-gallery item-thumbnail" >
                                    <img src="<?php echo $post_thumbnail_url_small[0]; ?>" alt="ảnh">
                                </a>
                            </div>
                            <?php } ?>
                        </div>
                        <!-- Nếu cần thêm phân trang -->
                        <div class="swiper-pagination"></div>
                        <!-- Nếu chúng ta cần thêm các nút điều hướng -->
                        <div class="swiper-button-prev"></div>
                        <div class="swiper-button-next"></div>
                        <!-- Nếu chúng ta cần thanh cuộn -->
                        <div class="swiper-scrollbar"></div>
                    </div>
                
                    <div class="wp-img-main">
                        <?php
                        if(has_post_thumbnail()){
                        $post_thumbnail_id = get_post_thumbnail_id($post->ID);
                        $post_thumbnail_url = wp_get_attachment_image_src( $post_thumbnail_id,'full' );
                        ?>
                            <img class="imgmain" src="<?php echo $post_thumbnail_url[0]; ?>" />
                        <?php }else { ?>
                            <img class="imgmain" id="zoom1" src="<?php bloginfo('stylesheet_directory');?>/images/no-image.jpg" title="Your caption here" alt=''/>
                        <?php } ?>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-6 info-product">
                <div class="content-info-product">
                    <div class="text-center">
                        <p class="sku-product">MSP: <?php echo $product->get_sku(); ?></p>
                        <h1 class="title-pro-sing"><?php edit_post_link('✍','',' '); ?><?php the_title(); ?></h1>
                    </div>
                    <div class="clearfix"></div>
                    <div class="d-flex w-100 mb-2">
                        <div class="first d-flex gap-3 mb-2">
                            <?php if(get_post_meta( get_the_ID(), '_sku', true )!=''){ ?>
                            <p class="wp-sku-sing"><span class="titlelabel">Mã: </span><span class="text-danger txtsku"><?php echo get_post_meta( get_the_ID(), '_sku', true ); ?></span></p>
                            <?php } ?>
                            <div class="wp-rating-sing">
                                <?php 
                                $rating_count = $product->get_rating_count();
                                $average = $product->get_average_rating();
                                if ($rating_count > 0) {
                                    echo wc_get_rating_html($average, $rating_count);
                                }else{
                                    echo '5 <i class="fa fa-star star-color"></i>';
                                }
                                echo '<span class="count-review">(' . $rating_count . ' đánh giá )</span>';
                                ?>
                            </div>
                        </div>
                        <div class="last text-md-right note-free mb-2">
                            <?php
                            $arr = [];
                            if(get_field('dac_biet')) $arr[] = 'Phiên bản đặc biệt';
                            if(get_field('hang_moi')) $arr[] = 'hàng mới về';
                            if(get_field('khac_ten')) $arr[] = 'miễn phí khắc tên';
                            ?>
                            <?php echo implode(', ', $arr); ?>
                        </div>
                    </div>
                    
                    <?php if($is_variable){ ?>
                    <div class="wp-chon-mau">
                        <?php include('single-product/variable.php'); ?>
                    </div>
                    <?php } ?>
                    <form id="form-buy" class="other-buy mb-2" action="<?php the_permalink() ?>" method="post" enctype="multipart/form-data">
                        <div class="wp-price-single">
                            <div class="gia gia-single">
                                <?php if($product->get_price_html()!='') echo $product->get_price_html(); else echo '<span class="price-new">Liên Hệ</span>'; ?>
                                <?php 
                                // if( get_post_meta( $post->ID, '_stock_status', true ) == 'outofstock'){
                                //     echo '<div class="outofstock">hết hàng</div>';
                                // }elseif( get_post_meta( $post->ID, '_stock_status', true ) == 'onbackorder'){
                                //     echo '<div class="onbackorder">chờ hàng</div>';
                                // }
                                if($product->is_on_sale()){ ?>
                                    <span class="percent">
                                        <?php
                                        if($product->is_type( 'simple' )){
                                            $percentage = round( ( ( $product->regular_price - $product->sale_price ) / $product->regular_price ) * 100 );
                                            echo sprintf( __('-%s', 'woocommerce' ), $percentage . '%' );
                                        }else{
                                            $available_variations = $product->get_available_variations();
                                            $giabd = $available_variations[0]['display_regular_price'];
                                            $giasau = $available_variations[0]['display_price'];
                                            $percentage = round( ( ( $giabd - $giasau ) / $giabd ) * 100 );
                                            echo sprintf( __('-%s', 'woocommerce' ), $percentage . '%' );
                                        }
                                        ?>
                                    </span>
                                <?php } ?>
                            </div>
                            <div class="other-buy custom-buy">
                                <label for="">Số lượng</label>
                                <div class="quantity">
                                    <?php wp_nonce_field('woocommerce-ajax_add_to_cart', 'nonce'); ?>
                                    <span title="bớt" class="sub-qty btn"><i class="fa fa-minus" aria-hidden="true"></i></span>
                                    <input id="sl" name="quantity" value="1" class="txtNumPro" type="text">
                                    <span title="thêm" class="add-qty btn"><i class="fa fa-plus" aria-hidden="true"></i></span>
                                </div>
                            </div>
                        </div>
                        <input type="hidden" name="is_varible" value="<?php echo $is_variable ? '1' : '0'; ?>"/>
                        <input type="hidden" name="add-to-cart" value="<?php echo esc_attr($product->id); ?>"/>
                        <input type="hidden" name="product_id" value="<?php echo esc_attr($product->id); ?>"/>
                        
                        <div class="clearfix"></div>
                        <div class="wp-btn-buy">
                            <a href="#" class="add-to-cart muangay buy btn btn-warning ">Mua Ngay</a>
                            <button type="submit" class="add-to-cart muahang buy btn btn-black">Thêm Vào Giỏ</button>
                            <a href="<?php the_field('page_khac_but','option'); ?>" class="btn btn-outline-warning btn-lg ">Chọn Font<span class="hidden-mobile">Mẫu Khắc Chữ</span></a>
                        </div>
                    </form>
                    <div class="line xam"></div>
                    <p class="td_nhan_qua"><?php the_field('td_nhan_qua','option') ?></p>
                    <!-- <div class="col-top2">
                        <?php foreach(get_field('top_bar_right','option') as $item){ ?>
                            <span class="item">
                                <img src="<?php echo $item['image']; ?>" alt="<?php echo $item['text']; ?>"> <?php echo $item['text']; ?>
                            </span>
                        <?php } ?>
                    </div> -->
                    <?php
                    // if($product->stock_status=='instock'){
                    //     echo '<span class="statuspro text-success"><i class="fa fa-check"></i> Còn hàng</span>';
                    // }elseif($product->stock_status=='outstock'){
                    //     echo '<span class="statuspro text-danger"><i class="fa fa-close"></i> Hết hàng</span>';
                    // }else{
                    //     echo '<span class="statuspro text-danger"><i class="fa fa-close"></i> Chờ hàng</span>';
                    // }
                    ?>
                    <b class="title-info">THÔNG SỐ KỸ THUẬT</b>
                    <table class="table table-striped table-tech">
                        <?php 
                        $attributes = $product->get_attributes();
                        foreach ($attributes as $attribute) {
                            // Skip if attribute is used for variations
                            if ($attribute->get_variation()) {
                                continue;
                            }
                            
                            $name = wc_attribute_label($attribute->get_name());
                            $values = array();
                            
                            if ($attribute->is_taxonomy()) {
                                $attribute_taxonomy = $attribute->get_taxonomy_object();
                                $attribute_values = wc_get_product_terms($product->get_id(), $attribute->get_name(), array('fields' => 'all'));
                                
                                foreach ($attribute_values as $attribute_value) {
                                    $values[] = $attribute_value->name;
                                }
                            } else {
                                $values = $attribute->get_options();
                            }
                            
                            echo '<tr>';
                            echo '<td>' . esc_html($name) . '</td>';
                            echo '<td>' . esc_html(implode(', ', $values)) . '</td>';
                            echo '</tr>';
                        }
                        ?>
                    </table>
                    <div class="clearfix"></div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12 mb-3">
                <ul class="nav nav-tabs no-border mb-3" id="productTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="new-tab" data-bs-toggle="tab" data-bs-target="#new" type="button" role="tab" aria-controls="new" aria-selected="true">CHI TIẾT <span class="hidden-mobile">SẢN PHẨM</span></button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="bestseller-tab" data-bs-toggle="tab" data-bs-target="#bestseller" type="button" role="tab" aria-controls="bestseller" aria-selected="false">Hướng Dẫn <span class="hidden-mobile">Mua Hàng</span></button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="sale-tab" data-bs-toggle="tab" data-bs-target="#sale" type="button" role="tab" aria-controls="sale" aria-selected="false">Câu Hỏi <span class="hidden-mobile">Thường Gặp</span></button>
                    </li>
                </ul>
                <div class="tab-content" id="productTabsContent">
                    <div class="tab-pane fade show active" id="new" role="tabpanel" aria-labelledby="new-tab">
                        <div class="wpcontent">
                            <div class="heightcontent content">
                                <?php
                                // echo $des = apply_filters( 'woocommerce_short_description', $post->post_excerpt );
                                the_content();
                                ?>
                                <div class="chuky">
                                    <?php the_field('chuky','option'); ?>
                                </div>
                                <?php echo wc_get_product_tag_list( $product->get_id(), ', ', '<span class="tagged_as">' . _n( 'Tag:', 'Tags:', count( $product->get_tag_ids() ), 'woocommerce' ) . ' ', '</span>' ); ?>
                            </div>
                            <div class="wp"><a href="#" class="btn btn-outline-warning btnxemthem">Xem Thêm Chi Tiết Sản Phẩm</a></div>
                        </div>
                    </div>
                    <div class="tab-pane fade content" id="bestseller" role="tabpanel" aria-labelledby="bestseller-tab">
                        <?php the_field('hd_mua_hang','option') ?>
                    </div>
                    <div class="tab-pane fade content" id="sale" role="tabpanel" aria-labelledby="sale-tab">
                        <?php the_field('cau_hoi_thuong_gap','option') ?>
                        
                    </div>
                </div>
            </div>
            <div class="col-md-12">
                <?php //$des = apply_filters( 'woocommerce_short_description', $post->post_excerpt ); ?>
            
                <?php
                $primID = get_post_meta($post->ID, '_yoast_wpseo_primary_product_cat',true);
                // $terms = get_the_terms( $post->ID , 'product_cat', 'string');
                // $term_ids = wp_list_pluck($terms,'term_id');
                $second_query = new WP_Query( array(
                    'post_type' => 'product',
                    'tax_query' => array(
                        array(
                            'taxonomy' => 'product_cat',
                            'field' => 'id',
                            'terms' => $primID,
                            'operator'=> 'IN' //Or 'AND' or 'NOT IN'
                        )),
                    'posts_per_page' => 10,
                    'ignore_sticky_posts' => 1,
                    'orderby' => 'rand',
                    'post__not_in'=>array($post->ID)
                ) );
                //Loop through posts and display...
                if($second_query->have_posts()) {
                    echo '<div class="title-home left"><h5 class="txt-main small">SẢN PHẨM CÙNG LOẠI</h5></div>';
                    echo '<div class="owl-theme owl-carousel owllienquan nav-middle nav-style2 mb-3">';
                    while ($second_query->have_posts() ){
                        $second_query->the_post();
                        get_template_part('content','product-owl');
                    }
                    wp_reset_query();
                    echo '</div>';
                }else{
                    echo '<div class="mb-3">Không tìm thấy sản phẩm nào</div>';
                } ?>
                <div class="clearfix"></div>
            </div>
            <?php //get_sidebar(); ?>
        </div>
    </div>
</div>
<div id="daxem" class="mb-3 d-none">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12 mb-3">
                <div class="title-home left"><h5 class="txt-main small">SẢN PHẨM ĐÃ XEM</h5></div>
                <div class="products-viewed nav-middle nav-style2 mb-3"></div>
            </div>
        </div>
    </div>
</div>
<?php
// Check if comments are open
if (comments_open()) { ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12 mb-3">
            <?php comments_template(); ?>
        </div>
    </div>
</div>
<?php }
?>
<?php
global $banner_6 ;
$banner_6 = get_field('6_banners', 'product_cat_' . $primID);

get_template_part('parts/cat-banners'); ?>
<?php get_template_part('parts/banner_ngoi_but_cat'); ?>
<?php get_template_part('parts/member'); ?>

<?php
function child_theme_footer_script() { ?>
<script src="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.js"></script>
<script type="text/javascript" src="<?php bloginfo('stylesheet_directory'); ?>/js/jquery.fancybox.min.js"></script>
<script type="text/javascript" src="<?php bloginfo('stylesheet_directory'); ?>/js/js.cookie.js"></script>
<script type="text/javascript">
jQuery(document).ready(function($){
    // Thay đổi cách xử lý cookie để tránh lỗi same-origin
    function getViewedProducts() {
        try {
            const viewed = localStorage.getItem('viewed_products');
            return viewed ? JSON.parse(viewed) : [];
        } catch (e) {
            return [];
        }
    }

    function saveViewedProducts(products) {
        try {
            localStorage.setItem('viewed_products', JSON.stringify(products));
        } catch (e) {
            console.log('Error saving viewed products');
        }
    }

    function handleViewedProducts() {
        const productId = $('body').attr('class').match(/postid-(\d+)/)?.[1];
        
        if (productId) {
            let viewedProducts = getViewedProducts();
            
            // Add current product if not already in list
            if (!viewedProducts.includes(productId)) {
                viewedProducts.unshift(productId);
                viewedProducts = viewedProducts.slice(0, 10);
                saveViewedProducts(viewedProducts);
            }
        }
    }

    // Load viewed products via AJAX
    let ids = getViewedProducts();
    if(ids.length > 0){
        $.ajax({
            url: '<?php echo admin_url('admin-ajax.php'); ?>',
            type: 'POST',
            data: {
                action: 'load_products_viewed',
                ids: getViewedProducts(),
            },
            beforeSend: function() {
                showLoader();
            },
            success: function(response) {
                if(response) {
                    $('#daxem').removeClass('d-none');
                    $('.products-viewed').addClass('owl-carousel').addClass('owl-theme').append(response);
                    $('.owllienquan, .products-viewed').owlCarousel({
                        loop:true,
                        dots: false,
                        nav: true,
                        margin: 10,
                        navText: ['<i class="fas fa-chevron-left"></i>', '<i class="fas fa-chevron-right"></i>'],
                        items:2,
                        autoplay:true,
                        responsive:{
                            100:{
                                items:2
                            },
                            768:{
                                items:4,
                                margin:20,
                            }
                        }
                    });
                } else {
                    $('.products-viewed').html('Không có sản phẩm nào');
                }
                hideLoader();
            },
            error: function(response) {
                hideLoader();
            }
        });
    }

    // Handle viewed products on single product pages
    if ($('body').hasClass('single-product')) {
        handleViewedProducts();
    }

    $('.btnxemthem').click(function(){
        let check = $('.wpcontent').hasClass('show');
        let heightcontent = $('.heightcontent').height() + 120;
        $('.wpcontent').toggleClass('show');
        
        if(check){
            $('.wpcontent').css('height','400px');
            $('.btnxemthem').text('Xem Thêm Chi Tiết Sản Phẩm');
            // $(window).scrollTop(0);
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }else{
            $('.wpcontent').css('height',heightcontent+'px');
            $('.btnxemthem').text('Thu Gọn Nội Dung');
        }
        return false;
    });
    $('.sub-qty').click(function(){
        var sl = $('.quantity .txtNumPro').val();
        if(sl == 1 ) return false;
        sl = sl - 1;
        $('.quantity .txtNumPro').val(sl)
    });
    $('.add-qty').click(function(){
        var sl = $('.quantity .txtNumPro').val();
        sl++;
        $('.quantity .txtNumPro').val(sl)
    });
    $('.list-img').owlCarousel({
        loop:true,
        // slideBy: 3,
        dots: false,
        nav: false,
        navText: ['', ''],
        // transitionStyle : 'fade',
        margin:10,
        autoplay:false,
        autoplayTimeout:3000,
        responsiveClass:true,
        // center:true,
        responsive:{
            0:{
                items:1,
                nav: false,
            }
        }
    });
    
    $('.owllienquan').owlCarousel({
        loop:true,
        dots: false,
        nav: true,
        margin: 10,
        navText: ['<i class="fas fa-chevron-left"></i>', '<i class="fas fa-chevron-right"></i>'],
        autoplay:true,
        // center:true,
        responsive:{
            100:{
                items:2
            },
            480:{
                items:2,
                margin:15,
            },
            768:{
                items:4,
                margin:20,
            }
        }
    });
    $("#myModal").on('hidden.bs.modal', function (e) {
        $("#myModal iframe").attr("src", $("#myModal iframe").attr("src"));
    });
    // $('.list-thumbs').owlCarousel({
    //     loop:true,
    //     // slideBy: 3,
    //     dots: false,
    //     nav: true,
    //     navText: ['<i class="fa fa-angle-left" aria-hidden="true"></i>', '<i class="fa fa-angle-right" aria-hidden="true"></i>'],
    //     // transitionStyle : 'fade',
    //     margin:10,
    //     autoplay:false,
    //     autoplayTimeout:3000,
    //     responsiveClass:true,
    //     // center:true,
    //     responsive:{
    //         0:{
    //             items:4,
    //             nav: false,
    //         },
    //         600:{
    //             items:4,
    //             nav: false,
    //         },
    //         1024:{
    //             items:6,
    //             nav: false,
    //         }
    //     }
    // });
    var swiper = new Swiper('.swiper-gallery', {
        // Default parameters
        slidesPerView: 1,
        spaceBetween: 10,
        direction: 'vertical',
        loop: true,
        // Responsive breakpoints
        pagination: {
            el: ".swiper-pagination",
            clickable: true,
            hide: true,
        },
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        },
        scrollbar: {
            el: '.swiper-scrollbar',
            hide: false,
        },
        breakpoints: {
            // when window width is >= 320px
            320: {
                slidesPerView: 2,
                spaceBetween: 20
            },
            // when window width is >= 480px
            480: {
                slidesPerView: 3,
                spaceBetween: 20
            },
            // when window width is >= 640px
            640: {
                slidesPerView: 4,
                spaceBetween: 20
            }
        }
    });
    console.log('swiper', swiper);

    $('.item-thumbnail').click(function(){
        let href = $(this).attr('href');
        $('.imgmain').attr('src',href);
        return false;
    });

    $('.muahang').click(function(){
        showLoader();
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
    
    // Lưu trữ các thuộc tính đã chọn
    var selectedAttributes = {};
    var selectedVariation = null;
    var is_variable = parseInt($('input[name="is_varible"]').val());
    
    // Kiểm tra và thêm input hidden nếu chưa có
    function initializeFormInputs() {
        var form = $('#form-buy');
        if (!form.length) {
            console.log('Form not found');
            return;
        }

        // Thêm input variation_id nếu chưa có
        if (!form.find('input[name=\"variation_id\"]').length) {
            form.append('<input type=\"hidden\" name=\"variation_id\" value=\"\">');
        }

        // Thêm input cho mỗi thuộc tính
        $('.attribute-group').each(function() {
            var attrName = $(this).attr('class').split(' ')[1];
            var inputName = 'attribute_pa_' + attrName;
            
            if (!form.find('input[name=\"' + inputName + '\"]').length) {
                form.append('<input type=\"hidden\" name=\"' + inputName + '\" value=\"\">');
            }
        });

        // Log tất cả inputs sau khi khởi tạo
        console.log('Initialized form inputs:');
        form.find('input[type=\"hidden\"]').each(function() {
            console.log($(this).attr('name') + ' exists');
        });
    }
    
    // Cập nhật giá trị cho form
    function updateFormValues() {
        var form = $('#form-buy');
        if (!form.length) {
            console.log('Form not found');
            return;
        }
        
        if (!selectedVariation) {
            console.log('No variation selected');
            return;
        }

        console.log('Selected Variation:', selectedVariation);
        console.log('Selected Attributes:', selectedAttributes);

        // Cập nhật variation_id
        form.find('input[name=\"variation_id\"]').val(selectedVariation.variation_id);
        console.log('Updated variation_id:', selectedVariation.variation_id);

        // Cập nhật giá trị cho từng thuộc tính
        for (var attr in selectedAttributes) {
            var inputName = 'attribute_pa_' + attr;
            var value = selectedAttributes[attr];
            var input = form.find('input[name=\"' + inputName + '\"]');
            
            if (input.length) {
                input.val(value);
                console.log('Updated ' + inputName + ':', value);
            } else {
                console.log('Input not found:', inputName);
            }
        }

        // Log tất cả các giá trị form sau khi cập nhật
        console.log('All form values after update:');
        form.find('input[type=\"hidden\"]').each(function() {
            console.log($(this).attr('name') + ':', $(this).val());
        });
    }
    
    // Kiểm tra xem đã chọn đủ thuộc tính chưa
    function validateSelection() {
        if(!is_variable) return true;
        var form = $('#form-buy');
        if (!form.length) return false;

        var isValid = true;
        var requiredCount = 0;
        var selectedCount = 0;

        // Đếm số thuộc tính bắt buộc phải chọn
        $('.attribute-group').each(function() {
            var attrName = $(this).attr('class').split(' ')[1];
            var variationAttr = 'pa_' + attrName;
            
            var isRequired = false;
            product_variations.forEach(function(variation) {
                if (variation.attributes[variationAttr] !== '') {
                    isRequired = true;
                    return false;
                }
            });

            if (isRequired) {
                requiredCount++;
                if (selectedAttributes[attrName]) {
                    selectedCount++;
                }
            }
        });

        isValid = (requiredCount === selectedCount);

        // Chỉ disable/enable các nút, không ẩn
        var submitBtn = form.find('button[type=\"submit\"]');
        var buyNowBtn = $('.muangay');
        
        if (isValid && selectedVariation && selectedVariation.in_stock) {
            submitBtn.prop('disabled', false)
                .removeClass('disabled')
                .css('opacity', '1')
                .css('cursor', 'pointer');
            buyNowBtn.prop('disabled', false)
                .removeClass('disabled')
                .css('opacity', '1')
                .css('cursor', 'pointer');
        } else {
            submitBtn.prop('disabled', true)
                .addClass('disabled')
                .css('opacity', '0.5')
                .css('cursor', 'not-allowed');
            buyNowBtn.prop('disabled', true)
                .addClass('disabled')
                .css('opacity', '0.5')
                .css('cursor', 'not-allowed');
        }

        return isValid;
    }
    
    // Thêm xử lý cho trường hợp biến thể mặc định
    function setDefaultVariation() {
        if(!is_variable) return true;

        var defaultAttributes = {};
        var hasDefault = false;

        // Tìm biến thể mặc định (thường là biến thể đầu tiên có sẵn)
        if (product_variations.length > 0) {
            var firstVariation = product_variations[0];
            for (var attr in firstVariation.attributes) {
                if (firstVariation.attributes[attr] !== '') {
                    var attrName = attr.replace('pa_', '');
                    defaultAttributes[attrName] = firstVariation.attributes[attr];
                    hasDefault = true;
                }
            }
        }

        // Nếu có biến thể mặc định, chọn nó
        if (hasDefault) {
            for (var attr in defaultAttributes) {
                var value = defaultAttributes[attr];
                $('.attribute-group.' + attr + ' [data-value=\"' + value + '\"]').click();
            }
        }
    }
    
    // Khởi tạo form inputs và biến thể mặc định
    initializeFormInputs();
    setDefaultVariation();
    
    // Log initial state
    console.log('Initial form state:');
    $('#form-buy input[type=\"hidden\"]').each(function() {
        console.log($(this).attr('name') + ':', $(this).val());
    });
    
    // Xử lý khi click vào thuộc tính
    $('.color-option, .attribute-option').click(function() {
        var group = $(this).closest('.attribute-group');
        var groupType = group.attr('class').split(' ')[1];
        
        // Bỏ chọn các option khác trong cùng nhóm
        group.find('.selected').removeClass('selected');
        $(this).addClass('selected');
        
        // Cập nhật thuộc tính đã chọn
        selectedAttributes[groupType] = $(this).data('value');
        console.log('Clicked attribute:', groupType, selectedAttributes[groupType]);
        
        // Tìm biến thể phù hợp
        findMatchingVariation();
        
        // Validate và cập nhật form
        validateSelection();
    });
    
    function findMatchingVariation() {
        selectedVariation = null;
        
        // Kiểm tra từng biến thể
        product_variations.forEach(function(variation) {
            var isMatch = true;
            
            // Kiểm tra từng thuộc tính đã chọn
            for (var attr in selectedAttributes) {
                var variationAttr = attr;
                console.log('match ariationAttr', variationAttr, variation.attributes[variationAttr], 1);
                
                // Nếu biến thể có giá trị là '' (any) hoặc khớp với giá trị đã chọn
                if (variation.attributes[variationAttr] !== '' && 
                variation.attributes[variationAttr] !== selectedAttributes[attr]) {
                    isMatch = false;
                    break;
                }
            }
            
            if (isMatch) {
                selectedVariation = variation;
                console.log('Found matching variation:', variation);
            }
        });
        
        // Cập nhật UI và form values
        updateVariationUI(selectedVariation);
        updateFormValues();
    }
    
    function updateVariationUI(variation) {
        // Xóa thông tin cũ
        $('.variation-price, .stock-status, .variation-sku, .variation-image').remove();
        
        if (variation) {
            var output = '';
            
            // Hiển thị hình ảnh biến thể
            if (variation.image.url) {
                output += '<div class=\"variation-image\">' +
                    '<img src=\"' + variation.image.url + '\" ' +
                    'alt=\"' + variation.image.alt + '\" ' +
                    'title=\"' + variation.image.title + '\">' +
                    '</div>';
            }
            
            // Hiển thị SKU
            if (variation.sku) {
                output += '<div class=\"variation-sku\">Mã: ' + variation.sku + '</div>';
            }
            
            // Hiển thị giá
            output += '<div class=\"variation-price\">' + 
                formatMoney(variation.price) + '</div>';
            
            // Hiển thị tình trạng kho
            output += '<div class=\"stock-status\">' + 
                (variation.in_stock ? 'Còn hàng' : '<span class=\"out-of-stock\">Hết hàng</span>') + 
                '</div>';
            
            // $('.product-variations').append(output);
            
            // Cập nhật hình ảnh chính của sản phẩm (nếu cần)
            // if (variation.image.url && $('.product-gallery-main').length) {
            //     $('.product-gallery-main img').attr({
            //         'src': variation.image.url,
            //         'alt': variation.image.alt,
            //         'title': variation.image.title
            //     });
            // }
        }
    }
    
    function formatMoney(amount) {
        return new Intl.NumberFormat('vi-VN', {
            style: 'currency',
            currency: 'VND'
        }).format(amount);
    }

    // Validate form trước khi submit
    $('#form-buy').on('submit', function(e) {
        if (!validateSelection()) {
            e.preventDefault();
            alert('Vui lòng chọn đầy đủ thuộc tính sản phẩm');
            return false;
        }
        return true;
    });

    // Xử lý nút Mua ngay
    $('.muangay').click(function(e) {
        e.preventDefault();
        
        if(is_variable) {
            if (!validateSelection()) {
                alert('Vui lòng chọn đầy đủ thuộc tính sản phẩm');
                return;
            }
        }
        var form = $('#form-buy');
        if (!form.length) return;
        var quantity = form.find('input[name=quantity]').val() || 1;
        var data = {
            action: 'woocommerce_ajax_add_to_cart',
            product_id: $('input[name=product_id]').val(),
            quantity: quantity,
            buy_now: '1',
            is_varible: is_variable,
            nonce: '<?php echo wp_create_nonce('woocommerce-add-to-cart'); ?>'
        };

        // Nếu là sản phẩm biến thể
        if (form.find('input[name=variation_id]').length > 0) {
            data.variation_id = form.find('input[name=variation_id]').val();
            data.variations = {};
            
            form.find('input[name^=attribute_]').each(function() {
                var attribute = $(this).attr('name');
                data[attribute] = $(this).val();
            });
        }

        showLoader();
        // Gửi Ajax request để thêm vào giỏ hàng
        $.ajax({
            type: 'POST',
            // url: wc_add_to_cart_params.wc_ajax_url.toString().replace('%%endpoint%%', 'add_to_cart'),
            url: '<?php echo admin_url('admin-ajax.php'); ?>',
            data: data,
            success: function(response) {
                if (!response.success) {
                    alert(response.data);
                    return;
                }
                // hideLoader();
                // Chuyển đến trang giỏ hàng
                window.location.href = wc_add_to_cart_params.cart_url;
            },
            error: function() {
                alert('Có lỗi xảy ra. Vui lòng thử lại.');
                hideLoader();
            },
            complete: function() {
                // hideLoader();
            }
        });
    });
    // Khởi tạo trạng thái ban đầu của các nút
    validateSelection();
});
</script>
<?php }
add_action( 'wp_footer', 'child_theme_footer_script' );get_footer(); ?>