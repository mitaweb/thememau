<?php get_header(); ?>
<div id="breadcrumbs">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
				<?php
				if ( function_exists('yoast_breadcrumb') ) {
					yoast_breadcrumb( '<p id="">','</p>' );
				}
				?>
            </div>
        </div>
    </div>
</div>
<div id="content">
	<div class="container-fluid">
		<div class="row row-30px">
			<div class="col-sm-9 col-mm-8">
				<div class="title-home left">
					<h1 class="txt-main"><?php edit_post_link('✍','',' '); the_title(); ?></h1>
				</div>
				<div class="social-share-wrapper sm mb-3">
					<span class="share-label">Chia sẻ:</span>
					<div class="social-share-buttons">
						<a href="#" class="share-btn share-facebook" data-platform="facebook" title="Chia sẻ lên Facebook">
							<i class="fab fa-facebook-f"></i>
							<span class="">Facebook</span>
						</a>
						<a href="#" class="share-btn share-zalo" data-platform="zalo" title="Chia sẻ lên Zalo">
							<svg height="15" viewBox="0 0 100 120" xmlns="http://www.w3.org/2000/svg">
								<path 
									d="M10 10 
									H90 
									L10 110 
									H90" 
									fill="none" 
									stroke="#fcf8c2" 
									stroke-width="18" 
									stroke-linecap="round" 
									stroke-linejoin="round"
								/>
							</svg>
							<span class="">Zalo</span>
						</a>
						<a href="#" class="share-btn share-copy" data-platform="copy" title="Sao chép link">
							<i class="fas fa-link"></i>
							<span class="">Sao chép link</span>
						</a>
					</div>
				</div>
				<div class="content main mb-3">
                    <?php the_content(); ?>
                </div>
			</div>
			<?php get_sidebar(); ?>
		</div>
		<div class="row">
			<div class="col-sm-12">
				<div class="title-home left">
					<p class="txt-main">Bài Viết Liên Quan</p>
				</div>
			</div>
		</div>
		<div class="row wraper-related">
			<?php
				wp_reset_query();
				global $post, $name;
				$name = null;
				$category = get_the_category();
				$firstCategory = $category[0]->term_id;

				$args=array(
					'cat' => $firstCategory,
					'post__not_in' => array($post->ID),
					'posts_per_page'=>6,
				);

				$my_query = new wp_query( $args );
				$time = array(0.5,0.9,1.3,1.7,2.1);
				if($my_query->have_posts()){
					while( $my_query->have_posts() ) {
						$my_query->the_post();
						get_template_part('content','post-3');
					}
				}else{
					echo '<p class="col-md-12">Không tìm thấy bài viết liên quan</p>';
				}
				wp_reset_query();
			?>
		</div>
		<?php comments_template(); ?>
	</div>
</div>

<?php get_footer(); ?>
