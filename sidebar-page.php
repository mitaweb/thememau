<style>
    .owl-dots {
        position: static;
        bottom: 10px;
        left: 0px;
        width: 100%;
        z-index: 333;
        margin-top: 10px;
    }
    .yk{
        text-align: center;
    }
    .danhgia strong{
        color: var(--mau1);
    }
</style>
<div class="col-sm-3 col-mm-4 col-ms-12 col-xs-12 static">
    <?php if(get_field('bannersb','option')){ ?>
	<div class="sb">
		<a href="#" data-toggle="modal" data-target="#tuvan" ><img src="<?php the_field('bannersb','option'); ?>" alt=""></a>
	</div>
    <?php } ?>

	<div class="sb">
		<h3 class="title-line"><?php _e("Đánh Giá Khách Hàng","netsa"); ?></h3>
		<div class="w100pc">
            <div id="scrollbn">
                <div class="sb yk">
                    <div class="wpyk owl-carousel owl-theme">
                        <?php foreach(get_field('khnoigi','option') as $key => $item){ ?>
                        <div class="danhgia">
                            <img src="<?php echo $item['anh']['sizes']['thumbnail']; ?>" alt="đánh giá">
                            <p><?php echo $item['diengiai']; ?></p>
                            <strong><?php echo $item['ten']; ?></strong>
                            <div class="vitri"><?php echo $item['vitri']; ?></div>
                        </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
	</div><!-- sb -->

</div>

<?php
function scriptsb() { ?>

<script type="text/javascript">
$(document).ready(function(){
    $('.wpyk').owlCarousel({
        loop:true,
        dots: true,
        nav: false,
        margin:0,
        navText: ['', ''],
        autoplay:true,
        // center:true,
        responsive:{
            100:{
                items:1,
                nav: false,
            }
        }
    });
    $(window).scroll(function(){
        var top = $(this).scrollTop();
        var $this = $("#scrollbn");
        var pos = $this.parent().offset().top - 70;
        var height = $this.outerHeight(true);

        var limit= $('footer').offset().top - height - 20;
        var windowsize = $(window).width();

        // console.log('top: '+top+' pos: '+pos+' limit: '+limit+' height: '+height+' windowsize: '+windowsize);
        if(windowsize <768) return true;
        var maxwidth = $this.parent().width();
        $this.css({
            'max-width': maxwidth,
        });
        if((pos+height)>=limit){
            $this.css({
                position: 'static',
                top: 0
            });
        }else if (top >= limit) {
            $this.css({
                position: 'absolute',
                top: limit
            });
        }else if(top <= pos){
            $this.css({
                position: 'static',
                top: 0
            });
        }else if(top >= pos && top <= limit){
            $this.css({
                position: 'fixed',
                top: 70
            });
        }
    });
});
</script>
<?php }
add_action( 'wp_footer', 'scriptsb' ); ?>