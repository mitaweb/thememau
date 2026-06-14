<form class="other-buy" action="<?php the_permalink() ?>" method="post" enctype="multipart/form-data">
    <div class="other-buy custom-buy">
        <span class="title-chon">Số Lượng</span>
        <div class="quantity">
            <span title="bớt" class="sub-qty btn"><i class="fa fa-minus" aria-hidden="true"></i></span>
            <input id="sl" name="quantity" value="1" class="txtNumPro" type="text">
            <span title="thêm" class="add-qty btn"><i class="fa fa-plus" aria-hidden="true"></i></span>
        </div>
    </div>
    <div class="clearfix"></div>
    <div class="row row5px wpbtnsing">
        <div class="col-sm-6 mb-10px d-grid">
            <a href="#" type="submit" class="add-to-cart muangay btn-block btn-lg buy btn btn-danger ">Mua Ngay<p>Giá bán lẻ</p></a>
        </div>
        <div class="col-sm-6 mb-10px d-grid">
            <a href="#" data-bs-toggle="modal" data-bs-target="#lienhe" class="btn btn-lg btn-warning btn-block btnloai" titlef="Form Yêu Cầu Báo Giá" rel="Yêu Cầu Báo Giá" ct="Giá sản phẩm sẽ thay đổi tùy theo số lượng và từng thời điểm. Bạn vui lòng điền đầy đủ thông tin dưới đây, sẽ có nhân viên báo giá ngay cho Bạn." dc="0">Yêu Cầu Báo Giá<p>Giá bán sỉ</p></a>
        </div>
    </div>
    
    <input type="hidden" name="add-to-cart" value="<?php echo esc_attr($product->id); ?>"/>
    <?php if($first != ''){ ?><input type="hidden" name="attribute_pa_<?php echo $slugterm1; ?>" value="<?php echo $first; ?>"/><?php } ?>
    <?php if($slugterm2){ ?><input type="hidden" name="attribute_pa_<?php echo $slugterm2; ?>" value="<?php echo $firstsize; ?>"/><?php } ?>
      
    <input type="hidden" name="variation_id" value="<?php echo $available_variations[0]['variation_id']; ?>"/>

    <div class="clearfix"></div>
</form>