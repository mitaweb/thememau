<form class="row" method="get" action="">
	<div class="col-sm-2 col-lg-offset-1 col-mm-6">
		<a class="btn btn-danger btn-select btn-select-light">
        <input class="btn-select-input" value="<?php if(isset($_GET['xuatphat'])) echo $_GET['xuatphat']; ?>" name="xuatphat" value="" type="hidden">
        <span class="btn-select-value">Điểm Đi</span>
        <span class="btn-select-arrow fa fa-chevron-down"></span>
        <ul style="display: none;">
            <li>Hồ Chí Minh</li>
            <li>Hà Nội</li>
            <li>Cần Thơ</li>
            <li>Đà Nẵng</li>
        </ul>
    	</a>
	</div>
	<div class="col-sm-2 col-mm-6">
		<a class="btn btn-danger btn-select btn-select-light">
        <input class="btn-select-input" name="diemden" value="<?php if(isset($_GET['diemden'])) echo $_GET['diemden']; ?>" type="hidden">
        <span class="btn-select-value">Điểm Đến</span>
        <span class="btn-select-arrow fa fa-chevron-down"></span>
        <ul style="display: none;">
        	<?php $tourcat = get_terms('nhom-tour', array('hide_empty' => 1));  ?>
			<?php foreach($tourcat as $tour){ ?>
			<li value="<?php echo $tour->term_id; ?>"><?php echo $tour->name; ?></li>
			<?php } ?>
        </ul>
    	</a>
	</div>
	<div class="col-sm-2 col-mm-4 mb-20px">
		<input name="giatu" value="<?php if(isset($_GET['giatu'])) echo $_GET['giatu']; ?>" placeholder="chọn giá từ" class="form-control number" type="number" min="0" step="100000" onchange="return addCommas(this.value)">
	</div>
	<div class="col-sm-2 col-mm-4 mb-20px">
		<input name="giaden" value="<?php if(isset($_GET['giaden'])) echo $_GET['giaden']; ?>" placeholder="chọn giá đến" class="form-control number" type="number" min="0" step="100000" onchange="return addCommas(this.value)">
	</div>
	<div class="col-sm-2 col-mm-4 mb-20px">
		<button class="btn btn-danger w100pc"><i class="fa fa-search"></i>
Tìm</button>
	</div>
	<input name="post_type" value="tours" type="hidden">
	<input name="searchad" value="1" type="hidden">
	<input name="s" value="" type="hidden">
</form>