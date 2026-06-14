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
				<h1 class="title-line"><?php _e("Không Tìm Thấy","netsa"); ?></h1>
				<div class="content"><p><?php _e("Không tìm thấy nội dung bạn đang xem trên hệ thống, bạn hãy thử lại hoặc liên hệ với người quản lý website để biết thêm chi tiết.","netsa"); ?></p></div>
			</div>
			<?php //get_sidebar(); ?>
		</div>
	</div>
</div>
<?php get_footer(); ?>