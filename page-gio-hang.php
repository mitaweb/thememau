<?php
/*
Template Name: Gio Hang
*/
get_header(); ?>
<div id="content" style="padding-top: 30px;">
    <div class="container">
        <div class="row">
            <div class="col-md-8 offset-md-2 mb-2">
                <h1 class="title-line"><?php edit_post_link('✍','',' '); the_title(); ?></h1>
                <div class="content"><?php the_content(); ?></div>
            </div>
        </div>
    </div>
</div>
<?php get_footer(); ?>