<?php global $name; ?>
<div class="post-item-horizontal">
    <div class="thumbnail-post-cat">
        <a href="<?php the_permalink(); ?>" class="hover-thumbnail thumbnail mb-0px">
            <?php
            if(has_post_thumbnail()){
                the_post_thumbnail('medium', array('class' => 'img-responsive'));
            } else { ?>
                <img src="<?php bloginfo('stylesheet_directory');?>/images/no-image.jpg" class="img-responsive"/>
            <?php } ?>
        </a>
    </div>
    <div class="info-news">
        <?php if($name) { ?>
            <p class="name-cat"><?php echo $name; ?></p>
        <?php } ?>
        <h3 class="title-post-cat">
            <?php edit_post_link('✍','',' '); ?>
            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
        </h3>
        <p class="post-excerpt"><?php echo excerpt(50); ?></p>
    </div>
</div>