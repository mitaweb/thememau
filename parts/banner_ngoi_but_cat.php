<div id="banner_ngoi_but_cat" class="container-fluid mb-3">
    <div class="row" id="banner_ngoi_but_cat_row">
        <?php foreach(get_field('banner_ngoi_but_cat','option') as $item): ?>
            <div class="col-sm-3">
                <a href="<?php echo $item['link']; ?>" class="banner">
                    <h3 class="title-ngoi-but"><?php echo $item['name']; ?></h3>
                    <img src="<?php echo $item['image']; ?>" alt="banner">
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</div>