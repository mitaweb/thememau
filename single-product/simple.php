<?php if($product->stock_status == 'instock'){ ?>
    <div class="price-sing">
        <?php
        echo $product->get_price_html();
        if($product->is_on_sale()){
            $percentage = round( ( ( $product->regular_price - $product->sale_price ) / $product->regular_price ) * 100 );
            echo ' <span class="per"> ( -'.$percentage . '% )</span>';
        } ?>
    </div>


<?php // woocommerce_variable_add_to_cart(); 
$sku = $product->get_sku();
$fi = get_field('ma_youtute');
if($fi != ''){
  echo '<a  href="#" data-toggle="modal" data-target="#myModal" class="mb-5px btn btn-danger btn-square"><i class="fa fa-youtube"></i> Xem Video '.$sku.'</a>';
}
?>
<?php
echo $product->list_attributes();
 ?>
    <?php if(get_field('singkm','option') != ''){ ?>
    <div class="uudai">
        <span class="head">Ưu Đãi</span>
        <?php echo get_field('singkm','option'); ?>
    </div>
    <?php } ?>

    <?php if($product->regular_price != 0){ ?>
    <form class="other-buy" action="<?php the_permalink() ?>" method="post" enctype="multipart/form-data">
        <div class="other-buy custom-buy">
            <div class="quantity">
                <span title="bớt" class="sub-qty btn"><i class="fa fa-minus" aria-hidden="true"></i></span>
                <input id="sl" name="quantity" value="1" class="txtNumPro" type="text">
                <span title="thêm" class="add-qty btn"><i class="fa fa-plus" aria-hidden="true"></i></span>
            </div>
            <button type="submit" class="add-to-cart muahang buy btn btn-default mr-10px "><i class="fa fa-plus"></i> Thêm Vào Giỏ</button>
            <a href="#" type="submit" class="add-to-cart muangay buy btn btn-danger "><i class="fa fa-shopping-bag"></i> Mua Ngay</a>
    
        </div>
        <input type="hidden" name="add-to-cart" value="<?php echo esc_attr($product->id); ?>"/>
        <div class="clearfix"></div>
    </form>
    <?php } ?>
<?php }else{ ?>
<div class="price-sing text-danger">
    <strong>Giá: Liên Hệ</strong>
</div>
<?php } include('tongdai.php'); ?>