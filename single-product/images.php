<div class="main-thumbnail mb-10px">
    <div class="wp-img-main">
        <?php
        if(has_post_thumbnail()){
        $post_thumbnail_id = get_post_thumbnail_id($post->ID);
        $post_thumbnail_url = wp_get_attachment_image_src( $post_thumbnail_id,'full' );
        ?>
            <img class="imgmain" src="<?php echo $post_thumbnail_url[0]; ?>" />
        <?php }else { ?>
            <img class="imgmain" id="zoom1" src="<?php bloginfo('stylesheet_directory');?>/images/no-image.jpg" title="Your caption here" alt=''/>
        <?php } ?>
    </div>
</div>
<div class="wp-listthumb relative mb-10px">
    <div class="list-thumbs owl-carousel owl-theme ">
        <?php
        $attachment_ids = $product->get_gallery_attachment_ids();
        foreach( $attachment_ids as $attachment_id )
        {
        $post_thumbnail_url = wp_get_attachment_image_src( $attachment_id,'full' );
        $post_thumbnail_url_small = wp_get_attachment_image_src( $attachment_id,'thumbnail' );
        $post_thumbnail_url_large = wp_get_attachment_image_src( $attachment_id,'large' );
        ?>
          <div class="">
            <a data-fancybox="images" href="<?php echo $post_thumbnail_url_large[0]; ?>" data-fancybox="thumb" rel="lightbox" class="cloudzoom-gallery" >
            <img src="<?php echo $post_thumbnail_url_small[0]; ?>" alt="ảnh">
            </a>
          </div>
        <?php } ?>
    </div>
</div>


