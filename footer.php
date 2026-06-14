<footer style="background-color: var(--mau3);">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-6">
                <div class="list-phone">
                    <div class="item">
                        <i class="fas fa-phone-volume"></i>
                        <div>
                            <div class="name">KINH DOANH 1</div>
                            <a class="hotline" href="tel:<?php the_field('hotline_kd','option'); ?>"><?php the_field('hotline_kd','option'); ?></a>
                        </div>
                    </div>
                    <div class="item">
                        <i class="fas fa-headphones-alt"></i>
                        <div>
                            <div class="name">KINH DOANH 2</div>
                            <a class="hotline" href="tel:<?php the_field('hotline_cskh','option'); ?>"><?php the_field('hotline_cskh','option'); ?></a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <ul class="social_block">
                    <?php if(get_field('facebook','option')){ ?>
                    <li><a target="_blank" href="<?php the_field('facebook','option'); ?>"><i class="fab fa-facebook"></i></a></li>
                    <?php } ?>
                    <?php if(get_field('instagram','option')){ ?>
                    <li><a target="_blank" href="<?php the_field('instagram','option'); ?>"><i class="fab fa-instagram"></i></a></li>
                    <?php } ?>
                    <?php if(get_field('youtube','option')){ ?>
                    <li><a target="_blank" href="<?php the_field('youtube','option'); ?>"><i class="fab fa-youtube"></i></a></li>
                    <?php } ?>
                    <?php if(get_field('tiktok','option')){ ?>
                    <li><a target="_blank" href="<?php the_field('tiktok','option'); ?>"><i class="fab fa-tiktok"></i></a></li>
                    <?php } ?>
                    <?php if(get_field('linkedin','option')){ ?>
                    <li><a target="_blank" href="<?php the_field('linkedin','option'); ?>"><i class="fab fa-linkedin"></i></a></li>
                    <?php } ?>
                    <?php if(get_field('twitter','option')){ ?>
                    <li><a target="_blank" href="<?php the_field('twitter','option'); ?>"><i class="fab fa-twitter"></i></a></li>
                    <?php } ?>
                </ul>
            </div>
        </div>
        <div class="line"></div>
        <div class="row">
            <div class="col-md-3 mb-15px">
                <h4 class="title-f"><?php _e("Hệ Thống Chi Nhánh","netsa"); ?></h4>
                <?php foreach(get_field('chi_nhanh','option') as $key => $chi_nhanh){ $so = $key + 1; ?>
                <div class="chi_nhanh">
                    <i class="fa fa-map-marker"></i> 
                    <div class="infof">
                        <b>Chi Nhánh <?php echo $so; ?></b>
                        <div><?php echo $chi_nhanh['dia_chi']; ?></div>
                        <div><?php echo $chi_nhanh['thoi_gian']; ?></div>
                    </div>
                </div>
                <?php } ?>
                <div class="chi_nhanh">
                    <i class="fa fa-envelope"></i> 
                    <div class="infof">
                        <b>Email</b>
                        <div><?php echo get_field('email','option'); ?></div>
                    </div>
                </div>
            </div>
            <div class="col-md-9 hidden-mobile">
                <div class="row">
                    <?php foreach(get_field('menu_footer','option') as $item){ ?>
                    <div class="col-md-3 mb-15px contentf">
                        <h4 class="title-f"><?php echo $item['tieu_de']; ?></h4>
                        <div class="contentf">
                            <?php echo $item['noi_dung']; ?>
                        </div>
                    </div>
                    <?php } ?>
                </div>
            </div>
        </div>
        <div class="line" style="margin-top: 10px;"></div>
        <div class="row">
            <div class="col-md-7 copyright">
                <?php the_field('footer_copyright','option'); ?>
            </div>
            <div class="col-md-5 hidden-mobile">
                <div class="wp-bct">
                    <a href="<?php the_field('link_dmca','option'); ?>" target="_blank">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/dmca.png" alt="dmca">
                    </a>
                    <a href="<?php the_field('link_bct','option'); ?>" target="_blank">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/dathongbao.png" alt="bct">
                    </a>
                </div>
            </div>
        </div>
    </div>
</footer>

<div class="circle-button" style="display: block" id="chat-box-widgets">
    <button class="main-button" rel-script="chat-buttons-toggle"></button>
    <div class="sub-buttons">
        <?php
        $html_tooltip = '';
        foreach(get_field('zalos','option') as $zalo){ 
            $number_zalo = str_replace(['+','-','.',' '],'',$zalo['number_zalo']);
            $html_tooltip .= '<a target="_blank" href="https://zalo.me/'.$number_zalo.'" class="item_zalo">
            <p>'.$zalo['ten'].'</p>
            <span>'.$zalo['number_zalo'].'</span>
            </a>';
        } ?>
        <button data-bs-toggle="tooltip" data-bs-placement="left" data-bs-html="true" data-bs-trigger="click" title='<?php echo $html_tooltip; ?>' class="sub-button zalo" data-id="zalo" ga-tracking-value="widget-zalo" ga-tracking-label="Chat Zalo" style="border: none;">
            <div class="btn-zalo" ga-tracking-value="widget-zalo" ga-tracking-label="Chat Zalo" >
                <img src="<?php echo get_template_directory_uri(); ?>/images/icon-zalo-2.png" alt="">
            </div>
        </button>
        <button class="sub-button chatmessenger" rel-script="toggle-chat-box" data-id="chatmessenger">
            <a target="_blank" href="<?php the_field('facebook','option'); ?>" ga-tracking-value="widget-messenger" ga-tracking-label="Chat Messenger">
                <i class="fab fa-facebook-messenger"></i>
            </a>
        </button>
        <?php
        $hotline = get_field('hotline','option');
        $html_tooltip = '<a href="tel:'.$hotline.'" class="">'.$hotline.'</a>'; ?>
        <button data-bs-toggle="tooltip" data-bs-placement="left" data-bs-html="true" data-bs-trigger="click hover" title='<?php echo $html_tooltip; ?>' class="sub-button livechat" >
            <a href="tel:<?php the_field('hotline','option'); ?>" ga-tracking-value="widget-hotline" ga-tracking-label="Gọi hotline">
                <i class="fas fa-phone-volume"></i>
            </a>
        </button>
    </div>
</div>

<?php wp_reset_query(); ?>
<script>
hideLoader();
window.addEventListener('load', function() {
    hideLoader();
});
// setTimeout(function() {
//     hideLoader();
// }, 10000);

function hideLoader() {
    const loader = document.querySelector('.loading');
    loader.style.opacity = '1';
    loader.style.transition = 'opacity 0.5s ease';
    
    // Start fade out
    loader.style.opacity = '0';
    
    // Remove from DOM after animation completes
    setTimeout(() => {
        loader.style.display = 'none';
    }, 500);
}
function showLoader() {
    const loader = document.querySelector('.loading');
    loader.style.display = 'flex';
    // Small delay to ensure display:block is processed before opacity transition
    setTimeout(() => {
        loader.style.opacity = '1';
    }, 10);
}
// (function(d, s, id) {
//   var js, fjs = d.getElementsByTagName(s)[0];
//   if (d.getElementById(id)) return;
//   js = d.createElement(s); js.id = id;
//   js.src = "//connect.facebook.net/vi_VN/sdk.js#xfbml=1&version=v2.0";
//   fjs.parentNode.insertBefore(js, fjs);
// }(document, 'script', 'facebook-jssdk'));

</script>
<?php the_field('code_footer','option'); 
wp_footer(); ?>

</body>
</html>