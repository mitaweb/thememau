<div class="blog_inner">
    <a href="<?php the_permalink(); ?>">
        <?php if(has_post_thumbnail()) the_post_thumbnail('medium'); else { ?>
        <img src="<?php bloginfo('stylesheet_directory');?>/images/no-image.jpg"/>
        <?php } ?>
        <h3><?php the_title(); ?></h3>
    </a>
</div>