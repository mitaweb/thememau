<div class="col-md-4 col-lg-3">
	<div class="sb">
		<h3 class="title-line"><?php _e("Sản Phẩm","netsa"); ?></h3>
		<div class="content-sb row">
            <?php
            	wp_reset_query(); 
                $que = array(
                    array(
                        'taxonomy' => 'product_cat',
                        'terms' => array(get_field('prosb','option')),
                        'field' => 'id',
                    ),
                );
                $args = array('post_type' => 'product', 'showposts' => 4, 'tax_query' => $que);
                query_posts($args);
                if(have_posts()){
                    while(have_posts()){
                     the_post(); ?>
                     <div class="wow fadeInLeft col-sm-12 col-ms-6" data-wow-delay="0.5s">
                        <a class="thumbnail pull-left mr-5px">
                            <?php if(has_post_thumbnail()) the_post_thumbnail('thumbnail'); else { ?>
                            <img src="<?php bloginfo("stylesheet_directory");?>/images/no-image.jpg"/>
                            <?php } ?>
                        </a>
                        <a class="title" href="<?php the_permalink(); ?>" title="<?php the_title(); ?>"><h2><?php echo the_title("", "", FALSE); ?></h2></a>
		                <div class="clearfix"></div>
                    </div>
                    <?php }
                }else{
                    echo "<div class='col-sm-12'>".__("Không tìm thấy xe nào","netsa")."</div>";
                }
            ?>
		</div>
	</div><!-- sb -->
	<div class="sb">
		<h3 class="title-line"><?php _e("Tin Tức","netsa"); ?></h3>
		<div class="content-sb row">
            <?php
                $args = array("cat" =>  get_field('catsb','option'), "showposts" =>  5 );
                query_posts($args);
                if(have_posts()){
                   while(have_posts()){
                    the_post();?>
                    <div class="wow fadeInLeft  col-sm-12 col-ms-6" data-wow-delay="0.5s">
                        <a class="thumbnail pull-left mr-5px">
                            <?php if(has_post_thumbnail()) the_post_thumbnail('thumbnail'); else { ?>
                            <img src="<?php bloginfo("stylesheet_directory");?>/images/no-image.jpg"/>
                            <?php } ?>
                        </a>
                        <a class="title" href="<?php the_permalink(); ?>" title="<?php the_title(); ?>"><h2><?php echo the_title("", "", FALSE); ?></h2></a>
                         <div class="clearfix"></div>
                    </div>
                   <?php }
                }else{
                   echo "<div class='col-sm-12'>".__("không tìm thấy bài viết nào","netsa").".</div>";
                }
            ?>
		</div>
	</div><!-- sb -->
	<?php if(get_field('bnsb','option') != '') { ?>
	<div class="sb">
		<a class="banner" href="<?php echo get_field('linkbnp','option'); ?>"><img src="<?php echo get_field('bnsb','option'); ?>" alt="banner"></a>
	</div>
	<?php } ?>
</div>