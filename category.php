<?php get_header(); ?>

<div id="content">
	<div class="container-fluid">
		<div class="row mb-3">
			<?php foreach(get_field('nhom_news_nb','option') as $item){ ?>
				<div class="col-sm-4 col-cus-2">
					<div class="cat-nb">
						<?php
						$term = get_term($item['cat']);
						?>
						<a href="<?php echo get_category_link($item['cat']); ?>">
							<h3 class="cat-name"><?php echo $term->name; ?></h3>
							<img src="<?php echo $item['anh']; ?>" alt="<?php echo $term->name; ?>">
						</a>
					</div>
				</div>
			<?php } ?>
		</div>
		<div class="row row-30px">
			<div class="col-md-8 col-lg-9">
				<div class="row">
					<div class="col-md-12 title-home">
						<h1 class="txt-main"><?php global $name; $name = single_cat_title( $prefix = '', false ); echo $name; ?></h1>
					</div>
					
					<?php
					$category = get_queried_object();
					if ($category->description) { ?>
						<div class="category-description content col-md-12">
							<?php echo wpautop($category->description); ?>
						</div>
					<?php } ?>
					
					<?php
					$banner_tt = get_field('banner_tt','option');
					if($banner_tt){
						$color = get_field('color_banner_tt','option');
						$title_banner_tt = get_field('title_bn_tt','option');
						$link_banner_tt = get_field('link_bn_tt','option');
					?>
					<div class="col-md-12">
						<div class="banner">
							<img src="<?php echo $banner_tt ?>" alt="banner">
							<div class="info">
								<h3 style="color: <?php echo !$color ? 'var(--mau3)' : $color; ?>" class="title-banner"><?php echo $title_banner_tt ?></h3>
								<a href="<?php echo $link_banner_tt ?>" class="btn btn-lg btn-black btn-circle">Khám Phá Ngay</a>
							</div>
						</div>
					</div>
					<?php } ?>
					<?php
					$category = get_queried_object();
					if ($category->description && 1 == 0) { ?>
						<div class="col-md-12 content category-description">
							<?php echo wpautop($category->description); ?>
						</div>
					<?php } ?>
				</div>
<div class="row row-30px posts-container">
                    <?php
                    if(have_posts()){ 
                        while(have_posts()){ 
                            the_post();
                            get_template_part('content','post');
                        }
                    } else {
                        echo '<div class="col-sm-12 mb-15px">'.__("Không tìm thấy bài viết nào","netsa").'.</div>';
                    }
                    ?>
                </div>
                <div class="row">
                    <div class="col-md-12 wp-load">
                        <?php 
                        global $wp_query;
                        if ($wp_query->max_num_pages > 1) : ?>
                            <div class="text-center">
                                <button class="btn btn-black btn-circle btn-load-more" 
                                    data-page="1"
                                    data-cat='<?php echo get_query_var('cat'); ?>'
                                    
                                >
                                    Xem thêm
                                </button>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php get_sidebar(); ?>
        </div>
    </div>
</div>

<?php
function child_theme_footer_script() { ?>
<script type="text/javascript">
var ajax_object = {
	ajax_url: '<?php echo admin_url('admin-ajax.php'); ?>'
};
jQuery(document).ready(function($) {
    $('.btn-load-more').on('click', function() {
		console.log('1');
        var button = $(this);
        var page = button.data('page');
        var cat = button.data('cat');
        $.ajax({
            url: ajax_object.ajax_url,
            type: 'POST',
            data: {
                action: 'load_more_posts',
                page: page,
                cat: cat
            },
            beforeSend: function() {
                button.text('Đang tải...');
				showLoader();
            },
            success: function(response) {
                var data = JSON.parse(response);
                if(data.html) {
                    $('.posts-container').append(data.html);
                    button.data('page', page + 1);
                    button.text('Xem thêm');
                    
                    if(!data.has_more) {
                        button.remove();
                    }
                } else {
                    button.remove();
                }
            },
			complete: function() {
				hideLoader();
			}
        });
    });
});
</script>
<?php }
add_action( 'wp_footer', 'child_theme_footer_script' );get_footer(); ?>