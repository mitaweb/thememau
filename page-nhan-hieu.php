<?php
/*
Template Name: Nhãn Hiệu
*/
get_header(); ?>
<div id="breadcrumbs">
	<div class="container">
		<div class="row">
			<div class="col-sm-12">
				<?php if ( function_exists('yoast_breadcrumb') ) {yoast_breadcrumb('<p>','</p>');} ?>
			</div>
		</div>
	</div>
</div>
<div id="content">
	<div class="container">
		<div class="row">
			<div class="col-sm-12">
                <div class="tilte-home">
					<h1 class="main"><?php edit_post_link('✍','',' '); the_title(); ?></h1>
				</div>
				<div class="content"><?php the_content(); ?></div>
				<div class="list-cha">
                    <?php
                    $brands = get_terms('product_brand', array('hide_empty' => 0));
                    // print_r($brands[0]);
                    $arr = [];
                    foreach($brands as $key => $item){
                        $fi = strtoupper(substr($item->name, 0, 1));
                        $arr[$fi][] = $item;
                    }
                    echo '<ul class="nhomchu">';
                    echo '<li data-id="all" class="active">Tất cả</li>';
                    foreach($arr as $key => $item){
                        echo '<li data-id="'.$key.'" >'.$key.'</li>';
                    }
                    echo '</ul>';
                    ?>
                </div>
                <div class="row">
                <?php
                $i = 1;
                $noimage = get_template_directory_uri().'/images/no-image.jpg';
                foreach($arr as $key => $item){ ?>
                    <div data-alpha="<?php echo $key; ?>" class="divlogo col-md-3 cot5 col-ms-4 col-xs-6 col-sm-6 active">
                        <?php foreach($item as $key2 => $item2){
                        $link = get_term_link($item2->term_id);
                        $image = get_field('logo', $item2->taxonomy.'_'.$item2->term_id); 
                        if($image == ''){
                            $image = $noimage;
                        }
                        // print_r($image);
                        ?>
                        <div class="wphang">
                        <a href="<?php echo $link; ?>">
                            <div class="wplogob">
                                <img src="<?php echo $image; ?>" alt="">
                            </div>
                            <strong><?php echo $item2->name; ?></strong>
                        </a>
                        </div>
                        <?php } ?>
                    </div>
                    <?php
                    $i++;
                }
                ?>
                </div>
			</div>
		</div>
	</div>
</div>

<?php
function child_theme_footer_script() { ?>
<script type="text/javascript">
$(document).ready(function(){
    $('.nhomchu li').click(function(){
        $(this).data('id');
        var id = $(this).data('id');
        $('.divlogo').removeClass('active');
        if(id !== 'all'){
            $('.divlogo[data-alpha="'+id+'"]').addClass('active');
        }else{
            $('.divlogo').addClass('active');
        }
        $('.nhomchu li').removeClass('active');
        $(this).addClass('active');
        return false;
    });
});
</script>
<?php }
add_action( 'wp_footer', 'child_theme_footer_script' );get_footer(); ?>