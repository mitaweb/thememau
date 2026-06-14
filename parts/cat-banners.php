
<?php 
global $banner_6 ;
if ($banner_6 && is_array($banner_6)): 
    $total_banners = count($banner_6);
    if ($total_banners > 0):
?>
    <div class="container-fluid" id="banner_6">
        <div class="row">
            <div class="col-md-12 owl-cat-banner owl-carousel owl-theme">
                <?php foreach($banner_6 as $key => $item){ ?>
                    <div class="item">
                        <a href="<?php echo !empty($item['link']) ? $item['link'] : '#'; ?>" class="banner ">
                            <img src="<?php echo $item['image']; ?>" alt="Banner <?php echo $key + 1; ?>" class="">
                        </a>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
<?php 
    endif;
endif; 
?>