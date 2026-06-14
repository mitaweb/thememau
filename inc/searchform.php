<form role="search" action="<?php the_field('ptimkiem','option'); ?>" method="GET" class="searchform">
<div class="cot5 col-sm-3 item">
	<select name="hang" class="form-control fillerhang">
		<option value="">Chọn Hãng</option>
		<?php $wcatTerms = get_terms('product_cat', array('hide_empty' => 1));
			$hang = '';
			if(isset($_GET['hang'])) $hang = $_GET['hang'];
			foreach($wcatTerms as $wcatTerm){ ?>
			<option <?php if($hang==$wcatTerm->term_id) echo 'selected'; ?> value="<?php echo $wcatTerm->term_id; ?>"><?php echo $wcatTerm->name; ?> (<?php echo $wcatTerm->count; ?>)</option>
	    <?php } ?>
	</select>
</div>
<div class="cot5  col-sm-3 item">
	<select name="cpu" class="form-control fillerdx">
		<option value="">Chọn CPU</option>
		<?php $wcatTerms = get_terms('pa_cpu', array('hide_empty' => 1));
			$cpu = '';
			if(isset($_GET['cpu'])) $cpu = $_GET['cpu'];
			foreach($wcatTerms as $wcatTerm){ ?>
			<option <?php if($cpu==$wcatTerm->term_id) echo 'selected'; ?> value="<?php echo $wcatTerm->term_id; ?>"><?php echo $wcatTerm->name; ?> (<?php echo $wcatTerm->count; ?>)</option>
	    <?php } ?>
	</select>
</div>
<div class="cot5 col-sm-3 item">
	<select name="vga" class="form-control fillerdx">
		<option value="">Chọn Loại Vga</option>
		<?php $wcatTerms = get_terms('pa_vga', array('hide_empty' => 1));
			$vga = '';
			if(isset($_GET['vga'])) $vga = $_GET['vga'];
			foreach($wcatTerms as $wcatTerm){ ?>
			<option <?php if($vga==$wcatTerm->term_id) echo 'selected'; ?> value="<?php echo $wcatTerm->term_id; ?>"><?php echo $wcatTerm->name; ?> (<?php echo $wcatTerm->count; ?>)</option>
	    <?php } ?>
	</select>
</div>
<div class="cot5 col-sm-3 item">
	<select name="ktmh" class="form-control fillerdx">
		<option value="">Kích Thước Màn Hình</option>
		<?php $wcatTerms = get_terms('pa_kich-thuoc-man-hinh', array('hide_empty' => 1));
			$ktmh = '';
			if(isset($_GET['ktmh'])) $ktmh = $_GET['ktmh'];
			foreach($wcatTerms as $wcatTerm){ ?>
			<option <?php if($ktmh==$wcatTerm->term_id) echo 'selected'; ?> value="<?php echo $wcatTerm->term_id; ?>"><?php echo $wcatTerm->name; ?> (<?php echo $wcatTerm->count; ?>)</option>
	    <?php } ?>
	</select>
</div>
<div class="cot5 col-sm-3 item">
	<button type="submit" class="btn btn-primary">Tìm Kiếm</button>
</div>
<?php //wp_nonce_field('timkiem'); ?>
<div class="clearfix"></div>
</form>