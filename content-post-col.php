<div class="col-md-3 col-xs-12 col-sm-6 postcol">
    <a href="<?php the_permalink(); ?>">
        <?php if(has_post_thumbnail()) the_post_thumbnail('medium'); else { ?>
        <img src="<?php bloginfo('stylesheet_directory');?>/images/no-image.jpg"/>
        <?php } ?>
    </a>
    <h3>
    <?php edit_post_link('✍','',' '); ?><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
    </h3>
    <p><?php excerpt(15); ?></p>
</div>