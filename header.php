<!DOCTYPE html PUBLIC '-//W3C//DTD XHTML 1.0 Strict//EN' 'http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd'>
<html itemtype="http://schema.org/WebPage" lang="vi" prefix="og: http://ogp.me/ns#">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
<meta name="Abstract" content="<?php bloginfo('keywords'); ?>" />
<meta name="msnbot" content="NOODP" />
<meta content="INDEX,FOLLOW,ALL" name="robots" />
<meta name="format-detection" content="telephone=no" />
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0" />
<link type="image/x-icon" href="<?php the_field('favicon','option'); ?>" rel="shortcut icon" />

<style>
<?php
$mau1 = get_field('mau_1','option');
list($r1, $g1, $b1) = sscanf($mau1, "#%02x%02x%02x");
?>
:root{
  --mau1: <?php echo $mau1; ?>;
  --mau2: <?php the_field('mau_2','option'); ?>;
  --mau3: <?php the_field('mau_3','option'); ?>;
  --mau4: <?php the_field('mau_4','option'); ?>;
  --r1: <?php echo $r1;?>;
  --g1: <?php echo $g1;?>;
  --b1: <?php echo $b1;?>;
  --xam: #2f3841;
  --den: #011416;
  --xanhden: #111827;
  --title: #800000;

}
</style>
<?php the_field('code_header','option');  wp_head(); ?>
</head>


<title><?php wp_title(); ?></title>
<body <?php body_class(); ?>>

<div class="loading">
    <div class="spinner">
        <div class="double-bounce1"></div>
        <div class="double-bounce2"></div>
    </div>
</div>
<div class="modal" id="modal-search" tabindex="-1">
  <div class="modal-dialog mdal-md">
    <form action="<?php echo home_url(); ?>" method="get" class="modal-content">
      <div class="modal-header">
        <b class="modal-title">Tìm Kiếm Sản Phẩm</b>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="input-group">
          <input type="text" class="form-control" name="s" placeholder="Tìm kiếm...">
          <button class="btn btn-warning" type="submit">
            <i class="fa fa-search"></i>
          </button>
        </div>
        <input type="hidden" name="post_type" value="product">
      </div>
    </form>
  </div>
</div>
<div id="top-bar" class="top-bar">
	<div class="container-fluid">
		<div class="row">
			<div class="col-md-6">
                <div class="top-col left">
                    <?php foreach(get_field('top_bar_left','option') as $key => $item){ ?>
                        <span class="item <?php echo $item['hieu_ung'] ? 'pulse' : ''; ?>">
                            <a href="<?php echo $item['link']; ?>">
                                <?php if($item['image']): ?>
                                    <img src="<?php echo $item['image']; ?>" alt="<?php echo $item['text']; ?>"> 
                                <?php endif; ?>
                                <?php echo $item['text']; ?>
                            </a>
                        </span>
                    <?php } ?>
                </div>
			</div>
			<div class="col-md-6 justify-content-end">
                <div class="top-col right justify-content-end">
                    <?php foreach(get_field('top_bar_right','option') as $item){ ?>
                        <span class="item">
                            <?php if($item['image']): ?>
                                <img src="<?php echo $item['image']; ?>" alt="<?php echo $item['text']; ?>"> 
                            <?php endif; ?>
                            <?php echo $item['text']; ?>
                        </span>
                    <?php } ?>
                    <div class="item">
                        <?php if(is_user_logged_in()): ?>
                            <a href="<?php echo wp_logout_url(home_url()); ?>">
                                <i class="fas fa-right-from-bracket"></i>
                            </a>
                        <?php else: ?>
                            <a href="<?php echo get_field('link_login','option'); ?>">
                                <i class="fas fa-user"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
		</div>
	</div>
</div>
<div class="wpfixed">
    <nav class="navbar navbar-expand-md" style="background-color: var(--mau3);">
        <div class="container-fluid">
            <div class="wp-contain-menu relative w-100">
                <div class="wp-menu">
                    <div class="left hidden-desktop">
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#main-menu" aria-controls="main-menu" aria-expanded="false" aria-label="Toggle navigation">
                            <i class="fas fa-bars"></i>
                        </button>
                    </div>
                    <a class="navbar-brand" href="/"><img class="logo" src="<?php the_field('logo','option'); ?>" alt="logo"></a>
                    <div class="right right-mobile hidden-desktop">
                        <a href="<?php echo wc_get_cart_url(); ?>" class="cart-link mr-2">
                            <i class="fas fa-shopping-cart"></i>
                            <span class="cart-count"><?php echo isset($_COOKIE['wc_cart_count']) ? $_COOKIE['wc_cart_count'] : '0'; ?></span>
                        </a>
                        <a href="#" style="display: block;" class="mr-1" data-bs-toggle="modal" data-bs-target="#modal-search">
                            <i class="fas fa-search"></i>
                        </a>
                    </div>
                </div>
                <div class="collapse navbar-collapse" id="main-menu">
                    <button class="menu-close hidden-desktop" type="button" aria-label="Close menu">
                        <i class="fas fa-times"></i>
                    </button>
                    
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'nav9',
                        'menu'              => 'nav9',
                        'container' => false,
                        'menu_class' => '',
                        'fallback_cb' => '__return_false',
                        'items_wrap' => '<ul id="%1$s" class="navbar-nav %2$s">%3$s</ul>',
                        'depth' => 4,
                        'walker' => new bootstrap_5_wp_nav_menu_walker()
                    ));
                    ?>
                </div>
                <div class="right hidden-mobile">
                    <div class="search-box-wrap">
                        <form action="<?php echo home_url(); ?>" method="get" class="search-box">
                            <input type="text" class="search-input" name="s" placeholder="Tìm kiếm...">
                            <input type="hidden" name="post_type" value="product">
                            <button><i class="fas fa-search"></i></button>
                        </form>
                        <div class="listajaxs"></div>
                    </div>
                    <a href="<?php echo wc_get_cart_url(); ?>" class="cart-link">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="cart-count"><?php echo isset($_COOKIE['wc_cart_count']) ? $_COOKIE['wc_cart_count'] : '0'; ?></span>
                    </a>
                </div>
            </div>
        </div>
    </nav>
</div>

<div class="menu-overlay hidden-desktop"></div>