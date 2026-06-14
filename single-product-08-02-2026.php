<?php get_header(); ?>
<link src="<?php bloginfo('stylesheet_directory'); ?>/css/jquery.fancybox.min.js"></li>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.css"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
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
    .wp-img-main{
        padding: 10px;
        border-radius: 5px;
        border: 1px solid #e5e5e5;
    }
    .fixed-bottom{
        padding: 10px 0px;
        background-color: #f0f0f0;
        border-top: 1px solid #e5e5e5;
        box-shadow: 0px -1px 10px rgba(0, 0, 0, 0.1);
        display: none;
    }
    .wp-fixed-bottom{
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 20px;
        flex-direction: row;
    }
    .wp-fixed-bottom .last{
        display: flex;
        gap: 20px;
        margin-left: auto;
    }
    .circle-button{
        bottom: 70px;
    }
    .fixed-bottom .list-phone, .fixed-bottom .list-phone a{
        color: var(--mau3);
    }
    .fixed-bottom .hotline:before{
        background: var(--mau3);
    }
	    body{
        padding-bottom: 77px;
    }
.scheduled-sale-info {
    margin: 15px 0;
    padding: 15px;
    background: linear-gradient(135deg, #fff5e6 0%, #ffe6cc 100%);
    border-radius: 8px;
    border: 2px dashed #ff9800;
    box-shadow: 0 2px 8px rgba(255, 152, 0, 0.2);
}

.sale-notice {
    margin: 0 0 12px 0;
    font-size: 16px;
    display: flex;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
}

.sale-notice i {
    color: #ff9800;
    font-size: 20px;
    flex-shrink: 0;
}

.sale-notice.active {
    animation: highlight 2s ease-in-out infinite;
}

.sale-notice.active i {
    color: #ff5722;
    animation: pulse 1.5s infinite;
}

@keyframes pulse {
    0%, 100% { 
        opacity: 1; 
        transform: scale(1);
    }
    50% { 
        opacity: 0.6;
        transform: scale(1.1);
    }
}

@keyframes highlight {
    0%, 100% { 
        background-color: transparent;
    }
    50% { 
        background-color: rgba(255, 87, 34, 0.1);
    }
}

.sale-text {
    color: #333;
    font-size: 15px;
}

.upcoming-price,
.active-price {
    color: #ff5722;
    font-size: 22px;
    font-weight: bold;
}

.active-sale .active-price {
    color: #d32f2f;
    font-size: 26px;
    text-shadow: 0 1px 2px rgba(211, 47, 47, 0.3);
}

.countdown-wrapper {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}

.countdown-prefix {
    font-weight: 600;
    color: #666;
    font-size: 14px;
}

.countdown-wrapper.active {
    background: linear-gradient(135deg, #fff3e0 0%, #ffe0b2 100%);
    padding: 12px;
    border-radius: 6px;
    border: 1px solid #ffb74d;
}

.countdown-wrapper.active .countdown-prefix {
    color: #e65100;
    font-size: 15px;
}

.countdown-timer {
    display: flex;
    align-items: center;
    gap: 5px;
}

.countdown-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    min-width: 45px;
    padding: 6px 8px;
    background: white;
    border-radius: 6px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.active-sale .countdown-item {
    background: linear-gradient(135deg, #ff5722 0%, #ff9800 100%);
    color: white;
    box-shadow: 0 2px 6px rgba(255, 87, 34, 0.4);
}

.countdown-separator {
    font-size: 20px;
    font-weight: bold;
    color: #ff9800;
    line-height: 1;
    margin: 0 2px;
}

.active-sale .countdown-separator {
    color: #ff5722;
    animation: blink 1s infinite;
}

@keyframes blink {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.3; }
}

.countdown-value {
    font-size: 22px;
    font-weight: bold;
    color: #ff5722;
    line-height: 1;
    font-family: 'Arial', sans-serif;
}

.active-sale .countdown-value {
    color: white;
    text-shadow: 0 1px 3px rgba(0,0,0,0.3);
}

.countdown-unit {
    font-size: 10px;
    color: #999;
    margin-top: 3px;
    font-weight: normal;
    text-transform: uppercase;
}

.active-sale .countdown-unit {
    color: rgba(255,255,255,0.9);
}
/* Banner Sale Lễ Hội - Pulse với hiệu ứng glow */
.banner-sale-le-hoi {
    border-radius: 8px;
    overflow: hidden;
    position: relative;
    margin-top: 22px;
    margin-bottom: 15px;
    max-height: 170px;
    animation: fadeInBanner 0.5s ease-in-out, glowPulse 3s ease-in-out infinite;
}

@keyframes fadeInBanner {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes glowPulse {
    0%, 100% {
        box-shadow: 0 2px 8px rgba(255, 152, 0, 0.2);
    }
    50% {
        box-shadow: 0 4px 16px rgba(255, 152, 0, 0.4);
    }
}

.banner-sale-le-hoi::before {
    content: '';
    display: block;
    padding-top: 25%;
}

.banner-sale-le-hoi img {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    max-height: 170px;
    object-fit: cover;
    object-position: center;
    display: block;
    animation: pulseImageGlow 3s ease-in-out infinite;
    transition: all 0.3s ease;
}

@keyframes pulseImageGlow {
    0%, 100% {
        transform: scale(1);
        filter: brightness(1);
    }
    50% {
        transform: scale(1.015);
        filter: brightness(1.03);
    }
}

.banner-sale-le-hoi:hover {
    animation: fadeInBanner 0.5s ease-in-out, glowPulseHover 1s ease-in-out infinite;
}

@keyframes glowPulseHover {
    0%, 100% {
        box-shadow: 0 4px 16px rgba(255, 152, 0, 0.4);
    }
    50% {
        box-shadow: 0 6px 20px rgba(255, 152, 0, 0.6);
    }
}

.banner-sale-le-hoi:hover img {
    animation: pulseImageHoverGlow 1s ease-in-out infinite;
}

@keyframes pulseImageHoverGlow {
    0%, 100% {
        transform: scale(1.02);
        filter: brightness(1.05);
    }
    50% {
        transform: scale(1.03);
        filter: brightness(1.08);
    }
}

/* Responsive cho mobile */
@media (max-width: 767px) {
    .banner-sale-le-hoi {
        margin-bottom: 15px;
        border-radius: 5px;
        max-height: 120px;
        animation: fadeInBanner 0.5s ease-in-out;
    }
    
    .banner-sale-le-hoi::before {
        padding-top: 30%;
    }
    
    .banner-sale-le-hoi img {
        max-height: 120px;
        animation: none;
    }
}
/* CSS Mobile*/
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
        .wp-fixed-bottom .last, .wp-btn-buy{
            gap: 10px;
            width: 100%;
        }
        .wp-btn-buy .btn, .wp-btn-bottom .btn{
            padding: 5px 5px;
            font-size: 17px;
            flex: 1;
        }
        body{
            padding-bottom: 60px;
        }
		 .scheduled-sale-info {
        padding: 12px;
    }
    
    .sale-notice {
        font-size: 14px;
    }
    
    .sale-notice i {
        font-size: 18px;
    }
    
    .sale-text {
        font-size: 14px;
    }
    
    .upcoming-price,
    .active-price {
        font-size: 18px;
    }
    
    .active-sale .active-price {
        font-size: 20px;
    }
    
    .countdown-wrapper {
        width: 100%;
        justify-content: center;
    }
    
    .countdown-prefix {
        font-size: 13px;
        width: 100%;
        text-align: center;
        margin-bottom: 5px;
    }
    
    .countdown-timer {
        gap: 3px;
    }
    
    .countdown-item {
        min-width: 38px;
        padding: 5px 6px;
    }
    
    .countdown-value {
        font-size: 18px;
    }
    
    .countdown-separator {
        font-size: 16px;
        margin: 0 1px;
    }
    
    .countdown-unit {
        font-size: 9px;
    }
    }
    @media (min-width: 768px) {
        .main-thumbnail{
            display: flex;
            justify-content: center;
            gap: 100px;
            flex-direction: row;
            height: calc(100vh - 270px);
        }
        .wp-img-main{
            padding: 10px;
            border-radius: 5px;
            height: calc(100vh - 270px);
            flex: 1;
            border: 1px solid #e5e5e5;
        }
        .swiper-gallery{
            width: 150px;
            flex-shrink: 0;
        }
        .swiper-slide img {
            display: block;
            width: auto;
            height: 100%;
            object-fit: cover;
            margin: 0px auto;
        }
    }
    @media (min-width: 1200px) and (max-width: 1600px) {
        .main-thumbnail{
            gap: 20px;
        }
        .main-thumbnail, .wp-img-main{
            min-height: 700px;
        }
        .col1{
            width: calc(65wh);
        }
        .col2{
            padding-left: 0px;
            width: calc(35wh);
        }
    }
    @media (min-width: 2000px) {
        .main-thumbnail, .wp-img-main{
            min-height: 700px;
        }
    }
    /* Social Share Styles */
    .share-product {
        margin-bottom: 15px;
    }
    .social-share-wrapper {
        display: flex;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
    }
    .share-label {
        font-weight: 600;
        color: #333;
        font-size: 14px;
    }
    .social-share-buttons {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }
    .share-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 15px;
        border-radius: 5px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 500;
        transition: all 0.3s ease;
        border: 1px solid transparent;
        cursor: pointer;
    }
    .share-btn i {
        font-size: 16px;
    }
    .share-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.15);
    }
    .share-facebook {
        background-color: #1877f2;
        color: #fff;
    }
    .share-facebook:hover {
        background-color: #166fe5;
        color: #fff;
    }
    .share-zalo {
        background-color: #0068ff;
        color: #fff;
    }
    .share-zalo:hover {
        background-color: #0056d6;
        color: #fff;
    }
    .share-tiktok {
        background-color: #000000;
        color: #fff;
    }
    .share-tiktok:hover {
        background-color: #333333;
        color: #fff;
    }
    .share-twitter {
        background-color: #1da1f2;
        color: #fff;
    }
    .share-twitter:hover {
        background-color: #1a91da;
        color: #fff;
    }
    .share-linkedin {
        background-color: #0077b5;
        color: #fff;
    }
    .share-linkedin:hover {
        background-color: #006399;
        color: #fff;
    }
    .share-whatsapp {
        background-color: #25d366;
        color: #fff;
    }
    .share-whatsapp:hover {
        background-color: #20ba5a;
        color: #fff;
    }
    .share-copy {
        background-color: #6c757d;
        color: #fff;
    }
    .share-copy:hover {
        background-color: #5a6268;
        color: #fff;
    }
    .share-copy.copied {
        background-color: #28a745;
        color: #fff;
    }
    @media (max-width: 767px) {
        .social-share-wrapper {
            flex-direction: column;
            align-items: flex-start;
        }
        .share-btn {
            padding: 8px 12px;
            font-size: 13px;
        }
        .share-btn span {
            display: none;
        }
        .share-btn i {
            font-size: 18px;
        }
    }
</style>
<?php the_post(); global $product; $is_variable = $product->is_type( 'variable' ); ?>
<div id="content" class="single-product pt-3">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12 col-lg-12"><?php do_action( 'woocommerce_before_single_product' ); ?></div>
            <div class="txt-sub col-md-12"><?php
                if ( function_exists('yoast_breadcrumb') ) {
                    yoast_breadcrumb( '<p class="mb-2 mt-1">','</p>' );
                }
                ?>
            </div>
            <div class="col-md-12 col-lg-12 share-product">
                <div class="social-share-wrapper">
                    <span class="share-label">Chia sẻ:</span>
                    <div class="social-share-buttons">
                        <a href="#" class="share-btn share-facebook" data-platform="facebook" title="Chia sẻ lên Facebook">
                            <i class="fab fa-facebook-f"></i>
                            <span class="hidden-mobile">Facebook</span>
                        </a>
                        <a href="#" class="share-btn share-zalo" data-platform="zalo" title="Chia sẻ lên Zalo">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 2C6.48 2 2 5.58 2 10c0 2.29 1.22 4.35 3.15 5.75L4 22l6.5-1.1c.87.15 1.78.23 2.7.23 5.52 0 10-3.58 10-8s-4.48-8-10-8zm0 14.5c-.83 0-1.64-.1-2.42-.28l-.17-.03-3.9.66.83-3.8-.2-.17C5.4 12.1 5 11.1 5 10c0-3.31 3.58-6 7-6s7 2.69 7 6-3.58 6-7 6z"/>
                            </svg>
                            <span class="hidden-mobile">Zalo</span>
                        </a>
                        <a href="#" class="share-btn share-tiktok" data-platform="tiktok" title="Chia sẻ lên TikTok">
                            <i class="fab fa-tiktok"></i>
                            <span class="hidden-mobile">TikTok</span>
                        </a>
                        <a href="#" class="share-btn share-twitter" data-platform="twitter" title="Chia sẻ lên Twitter">
                            <i class="fab fa-twitter"></i>
                            <span class="hidden-mobile">Twitter</span>
                        </a>
                        <a href="#" class="share-btn share-linkedin" data-platform="linkedin" title="Chia sẻ lên LinkedIn">
                            <i class="fab fa-linkedin-in"></i>
                            <span class="hidden-mobile">LinkedIn</span>
                        </a>
                        <a href="#" class="share-btn share-whatsapp" data-platform="whatsapp" title="Chia sẻ qua WhatsApp">
                            <i class="fab fa-whatsapp"></i>
                            <span class="hidden-mobile">WhatsApp</span>
                        </a>
                        <a href="#" class="share-btn share-copy" data-platform="copy" title="Sao chép link">
                            <i class="fas fa-link"></i>
                            <span class="hidden-mobile">Sao chép link</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="row row-main-single">
            <div class="col-md-6 col-lg-6 item-col col1">
                <div class="main-thumbnail mb-10px">
                    <div class="swiper swiper-gallery hidden-mobile">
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
                
                    <div class="wp-img-main relative">
					
					<?php

					$is_le_hoi_enabled = get_field('le_hoi_enabled', 'option');
					$le_hoi_categories = get_field('le_hoi_categories', 'option');
					$icon_url = get_field('le_hoi_icon_sale', 'option');
					if ($is_le_hoi_enabled ) {
					global $product; 
					if (has_term($le_hoi_categories, 'product_cat', $product->get_id())) {      
					$sale_name = get_field('le_hoi_name', 'option') ?: 'Sản phẩm Khuyến mãi'; 

					echo '<div class="le-hoi-badge-overlay">';
					echo '<img src="' . esc_url($icon_url) . '" alt="' . esc_attr($sale_name) . '" />';
					echo '</div>';
							}
						}
						?>
						
                        <?php
                        if(has_post_thumbnail()){
                        $post_thumbnail_id = get_post_thumbnail_id($post->ID);
                        $post_thumbnail_url = wp_get_attachment_image_src( $post_thumbnail_id,'full' );
                        ?>
                            <img class="imgmain" src="<?php echo $post_thumbnail_url[0]; ?>" />
                        <?php }else { ?>
                            <img class="imgmain" id="zoom1" src="<?php bloginfo('stylesheet_directory');?>/images/no-image.jpg" title="Your caption here" alt=''/>
                        <?php } ?>
                        <?php
                        global $id_ban_chay;
                        $terms = wp_get_post_terms($product->get_id(), 'product_cat', array('fields' => 'ids'));
                        $is_ban_chay = in_array($id_ban_chay, $terms);
                        
                        $post_date = get_the_date('Y-m-d');
                        $current_date = current_time('Y-m-d');
                        $date1 = new DateTime($post_date);
                        $date2 = new DateTime($current_date);
                        $interval = $date1->diff($date2);
                        $days_difference = $interval->days;
                        $is_new = ($days_difference <= 30);
                        
                        if($product->is_on_sale()){
                            $txt = 'SALE';
                        }else{
                            if($is_ban_chay){
                                $txt = 'HOT';
                            }elseif($is_new){
                                $txt = 'NEW';
                            }else{
                                $txt = '';
                            }
                        }
                        if($txt!=''){ ?>
                            <div class="iconsp"><span><?php echo $txt; ?></span></div>
                        <?php } ?>
                    </div>
					

                   <div class="hidden-desktop list-gallery-single"></div>
                </div>
				
 <?php
// Hiển thị Banner Sale Lễ Hội
$le_hoi_enabled = get_field('le_hoi_enabled', 'option');
if ($le_hoi_enabled) {
    $selected_categories = get_field('le_hoi_categories', 'option');
    
    if (!empty($selected_categories)) {
        $product_categories = wp_get_post_terms(get_the_ID(), 'product_cat', array('fields' => 'ids'));
        $is_in_selected_category = false;
        
        foreach ($product_categories as $cat_id) {
            if (in_array($cat_id, $selected_categories)) {
                $is_in_selected_category = true;
                break;
            }
        }
        
        if ($is_in_selected_category) {
            $banner_sale_url = get_field('banner_sale_le_hoi', 'option');
            $le_hoi_name = get_field('le_hoi_name', 'option');
            
            if ($banner_sale_url) {
                ?>
                <div class="banner-sale-le-hoi">
                    <img src="<?php echo esc_url($banner_sale_url); ?>" alt="<?php echo esc_attr($le_hoi_name ? $le_hoi_name : 'Banner Sale'); ?>" />
                </div>
                <?php
            }
        }
    }
}
?>
			
            </div>
            <div class="col-md-6 col-lg-6 item-col col2 info-product">
                <?php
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
                <div class="content-info-product">
                    <h1 class="title-single-post"><?php edit_post_link('✍','',' '); ?><?php the_title(); ?></h1>
                    <div class="clearfix"></div>
                    <div class="div-sku-tt w-100 mb-1">
                        <div class="first d-flex gap-3">
                            <?php if(get_post_meta( get_the_ID(), '_sku', true )!=''){ ?>
                            <p class="wp-sku-sing"><span class="titlelabel">Mã: </span><span class="txtsku"><?php echo get_post_meta( get_the_ID(), '_sku', true ); ?></span></p>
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
                    </div>
                    <div class="tinhtrang">
                        <?php if($stock_text) {
                            echo '<span style="color: #888;">Tình trạng: '.$stock_text.'</span>';
                        } else{
                            echo '<span style="color: #888;">Tình trạng: Còn hàng</span>';
                        } ?>
                    </div>
                    
                    <?php
                    $gia = $product->get_price_html();
                    if($is_variable){ ?>
                    <div class="wp-chon-mau">
                        <?php
                        include('single-product/variable.php'); ?>
                    </div>
                    <?php } ?>
                    <form id="form-buy" class="other-buy mb-2" action="<?php the_permalink() ?>" method="post" enctype="multipart/form-data">
                        <div class="wp-price-single">
                            <div class="gia gia-single">
                                <?php
                                // global $gia;
                                if($gia) echo $gia; else echo '<ins class="price-new">Liên Hệ</ins>'; ?>
                                <?php 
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
                                <div class="clearfix"></div>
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

                <?php
                // Hiển thị scheduled sale
                $scheduled_sale = get_scheduled_sale_info(get_the_ID());
                if ($scheduled_sale && $scheduled_sale['status'] != 'inactive') {
                    ?>
                    <div class="scheduled-sale-info" 
                         data-start="<?php echo $scheduled_sale['start_timestamp']; ?>"
                         data-end="<?php echo $scheduled_sale['end_timestamp']; ?>"
                         data-status="<?php echo $scheduled_sale['status']; ?>"
                         data-price="<?php echo number_format($scheduled_sale['price'], 0, ',', '.'); ?>">
                        
                        <?php if ($scheduled_sale['status'] == 'upcoming') { ?>
                            <!-- Giai đoạn 1: Trước khuyến mãi -->
                            <div class="upcoming-sale">
                                <p class="sale-notice">
                                    <i class="fas fa-clock"></i>
                                    <span class="sale-text">Sắp có giá <strong><?php echo esc_html($scheduled_sale['name']); ?></strong>: </span>
                                    <span class="upcoming-price"><?php echo number_format($scheduled_sale['price'], 0, ',', '.'); ?>₫</span>
                                </p>
                                <div class="countdown-wrapper">
                                    <span class="countdown-prefix">Bắt đầu trong:</span>
                                    <div class="countdown-timer" id="countdown-upcoming">
                                        <div class="countdown-item">
                                            <span class="countdown-value" data-days>0</span>
                                            <span class="countdown-unit">Ngày</span>
                                        </div>
                                        <div class="countdown-separator">:</div>
                                        <div class="countdown-item">
                                            <span class="countdown-value" data-hours>0</span>
                                            <span class="countdown-unit">Giờ</span>
                                        </div>
                                        <div class="countdown-separator">:</div>
                                        <div class="countdown-item">
                                            <span class="countdown-value" data-minutes>0</span>
                                            <span class="countdown-unit">Phút</span>
                                        </div>
                                        <div class="countdown-separator">:</div>
                                        <div class="countdown-item">
                                            <span class="countdown-value" data-seconds>0</span>
                                            <span class="countdown-unit">Giây</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php } elseif ($scheduled_sale['status'] == 'active') { ?>
                            <!-- Giai đoạn 2: Trong thời gian khuyến mãi -->
                            <div class="active-sale">
                                <p class="sale-notice active">
                                    <i class="fas fa-fire"></i>
                                    <span class="sale-text"><strong><?php echo esc_html($scheduled_sale['name']); ?></strong>: </span>
                                    <span class="active-price"><?php echo number_format($scheduled_sale['price'], 0, ',', '.'); ?>₫</span>
                                </p>
                                <div class="countdown-wrapper active">
                                    <span class="countdown-prefix">Chỉ còn:</span>
                                    <div class="countdown-timer" id="countdown-active">
                                        <div class="countdown-item">
                                            <span class="countdown-value" data-days>0</span>
                                            <span class="countdown-unit">Ngày</span>
                                        </div>
                                        <div class="countdown-separator">:</div>
                                        <div class="countdown-item">
                                            <span class="countdown-value" data-hours>0</span>
                                            <span class="countdown-unit">Giờ</span>
                                        </div>
                                        <div class="countdown-separator">:</div>
                                        <div class="countdown-item">
                                            <span class="countdown-value" data-minutes>0</span>
                                            <span class="countdown-unit">Phút</span>
                                        </div>
                                        <div class="countdown-separator">:</div>
                                        <div class="countdown-item">
                                            <span class="countdown-value" data-seconds>0</span>
                                            <span class="countdown-unit">Giây</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                    <?php
                }
                ?>
				
                        <div class="note-free mb-3">
                            <?php echo $product->get_short_description(); ?>
                        </div>
                        <input type="hidden" name="is_varible" value="<?php echo $is_variable ? '1' : '0'; ?>"/>
                        <input type="hidden" name="add-to-cart" value="<?php echo esc_attr($product->id); ?>"/>
                        <input type="hidden" name="product_id" value="<?php echo esc_attr($product->id); ?>"/>
                        
                        <div class="clearfix"></div>
                        <?php if(!$stock_text) { ?>
                        <div class="wp-btn-buy hidden-mobile">
                            <a href="#" class="add-to-cart muangay buy btn btn-black ">Mua Ngay</a>
                            <button type="submit" class="add-to-cart muahang buy btn btn-black2">Thêm Vào Giỏ</button>
                            <a href="<?php the_field('page_khac_but','option'); ?>" class="btn btn-warning2 btn-lg ">Chọn Font <span class="hidden-mobile"> Khắc Chữ</span></a>
                        </div>
                        <div class="wp-btn-buy2 hidden-desktop row">
                            <div class="col-6">
                                <a href="#" class="add-to-cart w-100 mb-2 muangay buy btn btn-black ">Mua Ngay</a>
                            </div>
                            <div class="col-6">
                                <button type="submit" class="add-to-cart w-100 mb-2 muahang buy btn btn-black2">Thêm Vào Giỏ</button>
                            </div>
                            <div class="col-12">
                                <a href="<?php the_field('page_khac_but','option'); ?>" class="btn btn-warning2 w-100 btn-lg ">Chọn Font <span class="hidden-mobile"> Khắc Chữ</span></a>
                            </div>
                        </div>
                        <?php } ?>
                    </form>
                    <div class="line xam" style="margin-bottom: 10px; margin-top: 10px;"></div>
                    <?php
                    $tt_km = get_field('tt_km');
                    if($tt_km!=''){ ?>
                        <p class="td_nhan_qua pulse"><?php echo $tt_km ?></p>
                    <?php } ?>
                    <?php
                    // if($product->stock_status=='instock'){
                    //     echo '<span class="statuspro text-success"><i class="fa fa-check"></i> Còn hàng</span>';
                    // }elseif($product->stock_status=='outstock'){
                    //     echo '<span class="statuspro text-danger"><i class="fa fa-close"></i> Hết hàng</span>';
                    // }else{
                    //     echo '<span class="statuspro text-danger"><i class="fa fa-close"></i> Chờ hàng</span>';
                    // }
                    ?>
                    <div class="wp-tt-kt">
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
                    </div>
                    <div class="clearfix"></div>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-12">
                <div class="line xam"></div>
            </div>
            <div class="col-md-8 offset-md-2 mb-3">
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
                            <div class="wp"><a href="#" class="btn btn-black btnxemthem">Xem Thêm Chi Tiết</a></div>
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
<div class="fixed-bottom">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12 wp-fixed-bottom">
                <div class="first hidden-mobile">
                    <div class="list-phone">
                        <div class="item">
                            <i class="fas fa-phone-volume"></i>
                            <div>
                                <div class="name">KINH DOANH</div>
                                <a class="hotline" href="tel:<?php the_field('hotline_kd','option'); ?>"><?php the_field('hotline_kd','option'); ?></a>
                            </div>
                        </div>
                        <div class="item">
                            <i class="fas fa-headphones-alt"></i>
                            <div>
                                <div class="name">CSKH</div>
                                <a class="hotline" href="tel:<?php the_field('hotline_cskh','option'); ?>"><?php the_field('hotline_cskh','option'); ?></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="last wp-btn-bottom">
                    <a href="#" class="add-to-cart muangay buy btn btn-black ">Mua Ngay</a>
                    <a href="#" class="add-to-cart muahang muahang-fixed buy btn btn-black2">Thêm Vào Giỏ</a>
                    <a href="<?php the_field('page_khac_but','option'); ?>" class="btn btn-warning btn-lg ">Chọn Font <span class="hidden-mobile"> Khắc Chữ</span></a>

                    <a href="<?php echo wc_get_cart_url(); ?>" class="cart-link hidden-mobile">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="cart-count"><?php echo isset($_COOKIE['wc_cart_count']) ? $_COOKIE['wc_cart_count'] : '0'; ?></span>
                    </a>
                </div>
            </div>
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
    let width = $(window).width();
    let width1 = $('.col1').width();
    if(width >= 1600){
        let width2 = width - width1 - (64*2) - 100;
        $('.col2').css('width',width2);
    }else if(width > 1200){
        let width2 = width - width1 - 30;
        $('.col2').css({'width':width2,'padding-left': 0});
    }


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
                            0:{
                                items:2,
                                margin: 10,
                                slideBy: 2,
                                autoplayTimeout: 5000,
                            },
                            576:{
                                items:3,
                                margin: 10,
                                slideBy: 3,
                                autoplayTimeout: 5000,
                            },
                            768:{
                                items:4,
                                slideBy: 4,
                                autoplayTimeout: 7000,
                                margin: 30,
                            },
                            992:{
                                items:5,
                                slideBy: 5,
                                autoplayTimeout: 7000,
                                margin: 40,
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
            $('.btnxemthem').text('Xem Thêm Chi Tiết');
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
            0:{
                items:2,
                margin: 10,
                slideBy: 2,
                autoplayTimeout: 5000,
            },
            576:{
                items:3,
                margin: 10,
                slideBy: 3,
                autoplayTimeout: 5000,
            },
            768:{
                items:4,
                slideBy: 4,
                autoplayTimeout: 7000,
                margin: 30,
            },
            992:{
                items:5,
                slideBy: 5,
                autoplayTimeout: 7000,
                margin: 40,
            }
        }
    });
    // $("#myModal").on('hidden.bs.modal', function (e) {
    //     $("#myModal iframe").attr("src", $("#myModal iframe").attr("src"));
    // });
    if ($(window).width() < 768) {
        let html = '';
        $('.swiper-slide').each(function(){
            html += `<div class="swiper-slide">${$(this).html()}</div>`;
        });
        $('.swiper-gallery').remove();
        $('.list-gallery-single').addClass('owl-carousel').addClass('owl-theme').html(html).owlCarousel({
            loop:true,
            // slideBy: 3,
            dots: false,
            nav: true,
            navText: ['<i class="fa fa-angle-left" aria-hidden="true"></i>', '<i class="fa fa-angle-right" aria-hidden="true"></i>'],
            // transitionStyle : 'fade',
            margin:10,
            autoplay:false,
            autoplayTimeout:3000,
            responsiveClass:true,
            // center:true,
            responsive:{
                0:{
                    items:4,
                    nav: false,
                },
                600:{
                    items:4,
                    nav: false,
                },
                1024:{
                    items:6,
                    nav: false,
                }
            }
        });
    }else{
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
                },
                1024: {
                    slidesPerView: 5,
                    spaceBetween: 20
                }
            }
        });
    }
    $('.muahang-fixed').click(function(){
        $('#form-buy button:not(.disabled)').click();
    });
    // console.log('swiper', swiper);

    $('.item-thumbnail').click(function(){
        let href = $(this).attr('href');
        $('.imgmain').attr('src',href);
        return false;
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
        // console.log('Initialized form inputs:');
        // form.find('input[type=\"hidden\"]').each(function() {
        //     console.log($(this).attr('name') + ' exists');
        // });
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
        // console.log('All form values after update:');
        // form.find('input[type=\"hidden\"]').each(function() {
        //     console.log($(this).attr('name') + ':', $(this).val());
        // });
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
        // var submitBtn = form.find('button[type=\"submit\"]');
        var submitBtn = $('.muahang.buy');
        var buyNowBtn = $('.muangay');
        console.log('validateSelection', requiredCount, selectedCount);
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
    if(is_variable) {
        // if($('.color-option.selected').length > 0) {
        //     $('.color-option.selected').click();
        // }else{
        // }
        console.log('is_variable 11', is_variable);
        setTimeout(function(){
            if($('.attribute-values .color-option:first-child').length > 0) {
                $('.attribute-values .color-option:first-child').click();
            }else{
                $('.attribute-values .attribute-option:first-child').click();
            }
        }, 300);
    }
    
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
        // console.log('Clicked attribute:', groupType, selectedAttributes[groupType]);
        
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
                $('.imgmain').attr('src', variation.image.url);
            }
            
            // Hiển thị SKU
            if (variation.sku) {
                $('.txtsku').text(variation.sku);
            }
            
            // Hiển thị giá - Sử dụng html_price thay vì formatMoney
            $('.gia-single').html(variation.html_price);
            
            // Hiển thị tình trạng kho
            output += '<div class=\"stock-status\">' + 
                (variation.in_stock ? 'Còn hàng' : '<span class=\"out-of-stock\">Hết hàng</span>') + 
                '</div>';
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
        showLoader();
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
    
    // Social Share Functionality
    function initSocialShare() {
        var currentUrl = window.location.href;
        var productTitle = $('.title-single-post').text().trim() || document.title;
        var productImage = $('.imgmain').attr('src') || '';
        var shareText = productTitle + ' - ' + currentUrl;
        
        // Facebook Share
        $('.share-facebook').on('click', function(e) {
            e.preventDefault();
            var shareUrl = 'https://www.facebook.com/sharer/sharer.php?u=' + encodeURIComponent(currentUrl);
            window.open(shareUrl, 'facebook-share', 'width=600,height=400,menubar=no,toolbar=no,resizable=yes,scrollbars=yes');
        });
        
        // Zalo Share
        $('.share-zalo').on('click', function(e) {
            e.preventDefault();
            var shareUrl = 'https://zalo.me/share?url=' + encodeURIComponent(currentUrl) + '&desc=' + encodeURIComponent(productTitle);
            window.open(shareUrl, 'zalo-share', 'width=600,height=400,menubar=no,toolbar=no,resizable=yes,scrollbars=yes');
        });
        
        // TikTok Share (mở app hoặc web)
        $('.share-tiktok').on('click', function(e) {
            e.preventDefault();
            // TikTok không có API share trực tiếp, nên copy link và thông báo
            copyToClipboard(currentUrl);
            alert('Đã sao chép link! Bạn có thể dán vào TikTok để chia sẻ.');
        });
        
        // Twitter Share
        $('.share-twitter').on('click', function(e) {
            e.preventDefault();
            var shareUrl = 'https://twitter.com/intent/tweet?url=' + encodeURIComponent(currentUrl) + '&text=' + encodeURIComponent(productTitle);
            window.open(shareUrl, 'twitter-share', 'width=600,height=400,menubar=no,toolbar=no,resizable=yes,scrollbars=yes');
        });
        
        // LinkedIn Share
        $('.share-linkedin').on('click', function(e) {
            e.preventDefault();
            var shareUrl = 'https://www.linkedin.com/sharing/share-offsite/?url=' + encodeURIComponent(currentUrl);
            window.open(shareUrl, 'linkedin-share', 'width=600,height=400,menubar=no,toolbar=no,resizable=yes,scrollbars=yes');
        });
        
        // WhatsApp Share
        $('.share-whatsapp').on('click', function(e) {
            e.preventDefault();
            var shareUrl = 'https://wa.me/?text=' + encodeURIComponent(shareText);
            window.open(shareUrl, 'whatsapp-share', 'width=600,height=400,menubar=no,toolbar=no,resizable=yes,scrollbars=yes');
        });
        
        // Copy Link
        $('.share-copy').on('click', function(e) {
            e.preventDefault();
            if (copyToClipboard(currentUrl)) {
                var $btn = $(this);
                var originalText = $btn.html();
                $btn.addClass('copied');
                $btn.html('<i class="fas fa-check"></i> <span class="hidden-mobile">Đã sao chép!</span>');
                
                setTimeout(function() {
                    $btn.removeClass('copied');
                    $btn.html(originalText);
                }, 2000);
            } else {
                alert('Không thể sao chép link. Vui lòng sao chép thủ công: ' + currentUrl);
            }
        });
    }
    
    // Helper function to copy to clipboard
    function copyToClipboard(text) {
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(text).then(function() {
                return true;
            }).catch(function() {
                return fallbackCopyToClipboard(text);
            });
            return true;
        } else {
            return fallbackCopyToClipboard(text);
        }
    }
    
    // Fallback for older browsers
    function fallbackCopyToClipboard(text) {
        var textArea = document.createElement('textarea');
        textArea.value = text;
        textArea.style.position = 'fixed';
        textArea.style.left = '-999999px';
        textArea.style.top = '-999999px';
        document.body.appendChild(textArea);
        textArea.focus();
        textArea.select();
        
        try {
            var successful = document.execCommand('copy');
            document.body.removeChild(textArea);
            return successful;
        } catch (err) {
            document.body.removeChild(textArea);
            return false;
        }
    }
    
    // Initialize social share
    initSocialShare();
});
// --- BẮT ĐẦU ĐOẠN CODE COUNTDOWN ĐÃ SỬA ---

/**
 * Hàm khởi tạo đồng hồ đếm ngược cho Sale
 * Đã sửa lỗi "Uncaught TypeError: $ is not a function"
 */
function initScheduledSaleCountdown() {
    // Sử dụng jQuery thay vì $ để tránh xung đột
    var $saleInfo = jQuery('.scheduled-sale-info');

    // Nếu không tìm thấy element thì dừng lại
    if ($saleInfo.length === 0) {
        return;
    }

    // Lấy dữ liệu từ attribute HTML
    var startTime = parseInt($saleInfo.attr('data-start')) * 1000;
    var endTime = parseInt($saleInfo.attr('data-end')) * 1000;
    var status = $saleInfo.attr('data-status');

    // Kiểm tra dữ liệu có hợp lệ không (tránh lỗi NaN)
    if (isNaN(startTime) || isNaN(endTime) || !status) {
        console.log('Dữ liệu thời gian Sale không hợp lệ.');
        return;
    }

    var countdownInterval;

    function updateCountdown() {
        var now = new Date().getTime();
        // Xác định mốc thời gian đích dựa trên trạng thái (sắp diễn ra hay đang diễn ra)
        var targetTime = (status === 'upcoming') ? startTime : endTime;
        var distance = targetTime - now;

        // Khi đếm ngược kết thúc
        if (distance < 0) {
            clearInterval(countdownInterval);
            // Reload trang sau 1 giây để cập nhật trạng thái mới (từ upcoming -> active, hoặc active -> kết thúc)
            setTimeout(function() {
                window.location.reload();
            }, 1000);
            return;
        }

        // Tính toán ngày, giờ, phút, giây
        var days = Math.floor(distance / (1000 * 60 * 60 * 24));
        var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        var seconds = Math.floor((distance % (1000 * 60)) / 1000);

        // Xác định ID của đồng hồ cần hiển thị
        var timerId = (status === 'upcoming') ? '#countdown-upcoming' : '#countdown-active';
        var $timer = jQuery(timerId);

        // Cập nhật giao diện
        if ($timer.length > 0) {
            $timer.find('[data-days]').text(days);
            $timer.find('[data-hours]').text(String(hours).padStart(2, '0'));
            $timer.find('[data-minutes]').text(String(minutes).padStart(2, '0'));
            $timer.find('[data-seconds]').text(String(seconds).padStart(2, '0'));
        }
    }

    // Chạy cập nhật lần đầu tiên ngay lập tức
    updateCountdown();

    // Cập nhật mỗi giây
    countdownInterval = setInterval(updateCountdown, 1000);
}

// Kích hoạt hàm khi tài liệu đã tải xong (Document Ready)
jQuery(document).ready(function($) {
    initScheduledSaleCountdown();
});

// --- KẾT THÚC ĐOẠN CODE COUNTDOWN ---
</script>
<?php }
add_action( 'wp_footer', 'child_theme_footer_script' );get_footer(); ?>