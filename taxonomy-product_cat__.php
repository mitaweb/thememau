<?php get_header(); ?>
<div id="breadcrumbs">
	<div class="container">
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
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <h1 class="title-line"><?php single_cat_title( $prefix = '', $display = true ); ?></h1>
                <div class="row row5px">
				    <?php
                    if(have_posts()){ while(have_posts()){ the_post();
                        get_template_part('content','product');
                    }}else echo '<div class="col-sm-12 mb-15px">'.__("Không tìm thấy bài viết nào","netsa").'.</div>'; 
                    if( function_exists('bootstrap_pagination') ) bootstrap_pagination(); ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php get_footer(); ?>