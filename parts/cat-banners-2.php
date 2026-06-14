
<?php 
global $banner_6 ;
if ($banner_6 && is_array($banner_6)): 
    $total_banners = count($banner_6);
    if ($total_banners > 0):
?>
    <div class="container-fluid" id="banner_6">
        <div class="row justify-content-center g-4">
            <!-- Column 1: 2 banners -->
            <div class="col-12 custom-col-30 d-flex">
                <div class="banner-column h-100">
                    <?php if (isset($banner_6[0])): ?>
                        <a href="<?php echo !empty($banner_6[0]['link']) ? $banner_6[0]['link'] : '#'; ?>" class="banner flex-grow-1">
                            <img src="<?php echo $banner_6[0]['image']; ?>" alt="Banner 1" class="img-fluid w-100">
                        </a>
                    <?php endif; ?>
                    
                    <?php if (isset($banner_6[1])): ?>
                        <a href="<?php echo !empty($banner_6[1]['link']) ? $banner_6[1]['link'] : '#'; ?>" class="banner flex-grow-1">
                            <img src="<?php echo $banner_6[1]['image']; ?>" alt="Banner 2" class="img-fluid w-100">
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Column 2: 1 banner -->
            <div class="col-12 custom-col-40 d-flex">
                <div class="banner-column h-100">
                    <?php if (isset($banner_6[2])): ?>
                        <a href="<?php echo !empty($banner_6[2]['link']) ? $banner_6[2]['link'] : '#'; ?>" class="banner flex-grow-1">
                            <img src="<?php echo $banner_6[2]['image']; ?>" alt="Banner 3" class="img-fluid w-100">
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Column 3: 3 banners -->
            <div class="col-12 custom-col-30 d-flex">
                <div class="banner-column h-100">
                    <?php if (isset($banner_6[3])): ?>
                        <a href="<?php echo !empty($banner_6[3]['link']) ? $banner_6[3]['link'] : '#'; ?>" class="banner flex-grow-1">
                            <img src="<?php echo $banner_6[3]['image']; ?>" alt="Banner 4" class="img-fluid w-100">
                        </a>
                    <?php endif; ?>
                    
                    <?php if (isset($banner_6[4])): ?>
                        <a href="<?php echo !empty($banner_6[4]['link']) ? $banner_6[4]['link'] : '#'; ?>" class="banner flex-grow-1">
                            <img src="<?php echo $banner_6[4]['image']; ?>" alt="Banner 5" class="img-fluid w-100">
                        </a>
                    <?php endif; ?>
                    
                    <?php if (isset($banner_6[5])): ?>
                        <a href="<?php echo !empty($banner_6[5]['link']) ? $banner_6[5]['link'] : '#'; ?>" class="banner flex-grow-1">
                            <img src="<?php echo $banner_6[5]['image']; ?>" alt="Banner 6" class="img-fluid w-100">
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
<?php 
    endif;
endif; 
?>