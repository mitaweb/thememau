<?php get_header(); ?>
<div id="content">
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <div class="row">
                <div class="col-sm-12 text-center">
                    <span class="title-home news">
                        Tác Giả: <?php echo get_the_author(); ?>
                    </span>
                </div>
                <?php
                    if ( get_the_author_meta( 'description' ) ) :
                        ?>
                        <div id="entry-author-info">
                            <div id="author-avatar">
                                <?php
                                echo get_avatar( get_the_author_meta( 'user_email' ), apply_filters( 'twentyten_author_bio_avatar_size', 60 ) );
                                ?>
                            </div><!-- #author-avatar -->
                            <div id="author-description">
                                <h2><?php printf( __( 'Về Tác Giả: %s', 'twentyten' ), get_the_author() ); ?></h2>
                                <?php the_author_meta( 'description' ); ?>
                            </div><!-- #author-description  -->
                        </div><!-- #entry-author-info -->
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php get_footer(); ?>