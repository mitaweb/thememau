<?php
/*
Template Name: Lien He
*/
get_header(); ?>
<style>
	#content-lienhe{
		background-color: #f5f5f5;
		padding: 60px 0 30px 0px;
	}
	#content-chi-nhanh{
		background-color: #fff;
		padding: 60px 0 30px 0px;
	}
	.form-contact textarea{
		height: 150px;
	}
</style>
<div id="content-lienhe">
	<div class="container-fluid">
		<div class="row">
			<div class="col-md-4 offset-md-1 content mb-3">
				<div class="title-home left">
					<h3 class="txt-main">BẠN CẦN HỖ TRỢ ?</h3>
				</div>
				<p>Thế Giới Bút rất hân hạnh được hỗ trợ bạn, hãy để lại thông tin cho chúng tôi nhé. Yêu cầu của bạn
				sẽ đcợc xử lý và phản hồi trong thời gian sớm nhất</p>
				<?php the_content(); ?>
			</div>
			<div class="col-md-4 offset-md-2 mb-15px max100pc hidden-mobile relative">
				<img style="max-height: 460px; position: absolute; bottom: -43px;" src="<?php the_field('hinh_anh_lh','option'); ?>" alt="">
			</div>
		</div>
	</div>
</div>
<div id="content-chi-nhanh">
	<div class="container-fluid">

		<div class="row">
			<div class="col-md-6 offset-md-1 content mb-3">
				<div class="title-home left">
					<h3 class="txt-main">CÔNG TY TNHH TM QUỐC TẾ MỘC ĐỨC</h3>
				</div>
				<?php the_field('noi_dung','option'); ?>
			</div>
			<div class="col-md-4 offset-md-1 mb-3 wp-info-lh">
				<div class="title-home left">
					<h3 class="txt-main">Liên Hệ Với Chúng Tôi</h3>
				</div>
				<div class="content">
					<p><i class="fa fa-globe"></i> <?php echo $_SERVER['HTTP_HOST']; ?></p>
					<p><i class="fa fa-envelope"></i> <?php echo get_field('email','option'); ?></p>
					<p><i class="fa fa-map-marker-alt"></i> <?php echo get_field('dia_chi','option'); ?></p>
					<p><i class="fa fa-phone"></i> <?php echo get_field('hotline','option'); ?></p>
					<p><i class="fa fa-facebook"></i> <?php echo get_field('fanpage','option'); ?></p>
				</div>
			</div>
			<div class="col-md-12">
				<div class="line xam" style="margin: 0px 0px 43px 0;"></div>
			</div>
		</div>
		<div class="row">
			<?php foreach(get_field('chi_nhanh','option') as $key => $item){ ?>
			<div class="col-md-6">
				<div class="wp-item-lienhe">
					<img src="<?php echo $item['anh']; ?>" alt="cho nhánh">
					<div class="info-lh">
						<h4 class="name-office"><span class="mau1">Showroom <?php echo $key+1; ?>:</span> <?php echo $item['thoi_gian']; ?></h4>
						<div class="info-lh-phone">
							<div>
								<i class="fa fa-map-marker-alt"></i> <?php echo $item['dia_chi']; ?>
							</div>
							<div class="">
								<i class="fa fa-phone"></i> <?php echo $item['sdt']; ?>
							</div>
						</div>
						<a href="<?php echo $item['ban_do']; ?>" target="_blank">
							<i class="fa fa-map-marker-alt"></i> Xem trên Google Map
						</a>
					</div>
				</div>
			</div>
			<?php } ?>
		</div>
	</div>
</div>
<?php get_template_part('parts/member'); ?>
<?php get_footer(); ?>