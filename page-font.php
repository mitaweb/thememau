<?php
/*
Template Name: Chọn Font Khắc Chữ
*/
get_header();
$fonts = get_field('list_font_gg','option');
?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<?php foreach($fonts as $font){ ?>
<link href="<?php echo $font['link_font']; ?>" rel="stylesheet">
<?php } ?>
<style>
    <?php foreach($fonts as $key => $font){ 
    if($font['family']) { ?>
        .font-<?php echo $key; ?>{
            font-family: <?php echo $font['family']; ?>;
        }
    <?php } if($font['file']){ ?>
        @font-face {
            font-family: <?php echo $font['family']; ?>;
            src: url('<?php echo $font['file']; ?>');
        }
    <?php } ?>
    <?php } ?>
    <?php the_field('css_khac_but','option'); ?>
    .wp-font{
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .wp-img-khac-chu{
        position: relative;
    }
    .wp-img-khac-chu img{
        width: 100%;
        border-radius: 10px;
    }
    #review-font-1{
        position: absolute;
        top: <?php the_field('chu_1_x','option'); ?>%;
        left: <?php the_field('chu_1_y','option'); ?>%;
        font-size: <?php the_field('size_khac_chu','option'); ?>px;
        color: <?php the_field('mau_chu_khac','option'); ?>;
        transform: rotate(<?php the_field('goc_nghieng','option'); ?>deg);
        cursor: move;
    }
    #review-font-2{
        position: absolute;
        top: <?php the_field('chu_2_x','option'); ?>%;
        left: <?php the_field('chu_2_y','option'); ?>%;
        font-size: <?php the_field('size_khac_chu','option'); ?>px;
        color: <?php the_field('mau_chu_khac','option'); ?>;
        transform: rotate(<?php the_field('goc_nghieng','option'); ?>deg);
        cursor: move;
        display: none;
    }
    .wp-font-txt, .wp-font-txt2{
        background: rgba(255, 0, 0, 0.13) !important;
    }
    .wp-font-txt:focus, .wp-font-txt2:focus{
        box-shadow: 0 0 10px 0 rgba(255, 0, 0, 0.37) !important;
        border-color: red !important;
    }
    
</style>
<div class="container" id="content">
    <div class="row">
        <div class="col-md-12">
            <div class="wp-title-sing">
                <h1 class="title-single"><?php the_title(); ?></h1>
            </div>
            <div class="content"><?php the_content(); ?></div>
            <div class="row">
                <div class="col-md-6">
                    <div class="wp-img-khac-chu">
                        <img src="<?php the_field('image_pen','option'); ?>" alt="ảnh">
                        <span id="review-font-1" class="font-0">
                            <span id="text">The Gioi But</span>
                        </span>
                        <span id="review-font-2" class="font-0">
                            <span id="text2">The Gioi But</span>
                        </span>
                    </div>
                </div>
                <div class="col-md-5 wp-fonts">
                    <h5 class="sub-title">Nội dung cần khắc bút</h5>
                    <div class="mb-2">
                        <input type="radio" checked name="number-line" class="number-line" id="line-1" value="line-1"> <label for="line-1">1 dòng</label> &nbsp;
                        <input type="radio" name="number-line" class="number-line" id="line-2" value="line-2"> <label for="line-2">2 dòng</label> &nbsp;
                        <span class="text-danger">(Bạn có thể kéo chữ vào vị trí bạn muốn)</span>
                    </div>
                    <div class="row row5px">
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-9">
                                    <input type="text" class="wp-font-txt mb-1" value="The Gioi But">
                                </div>
                                <div class="col-md-3">
                                    <input data-element="font1" type="number" class="size_khac_chu mb-1" value="<?php the_field('size_khac_chu','option'); ?>">
                                </div>
                            </div>
                            <h5 class="sub-title">Chọn font chữ</h5>
                            <?php foreach($fonts as $key => $font){ ?>
                            <div class="wp-font">
                                <label>
                                    <input <?php echo $key == 0 ? 'checked' : ''; ?> style='font-family: <?php echo $font['family']; ?>;' type="radio" name="font1" value="<?php echo $key; ?>">
                                    <span class="font-<?php echo $key; ?>" ><?php echo $key + 1; ?>. Thế Giới Bút.</span>
                                </label>
                            </div>
                            <?php } ?>
                        </div>
                        <div class="col-md-6 col-font-2 d-none">
                            <div class="row row5px">
                                <div class="col-md-9">
                                    <input type="text" class="wp-font-txt2 mb-1" value="The Gioi But">
                                </div>
                                <div class="col-md-3">
                                    <input data-element="font2" type="number" class="size_khac_chu mb-1" value="<?php the_field('size_khac_chu','option'); ?>">
                                </div>
                            </div>

                            <h5 class="sub-title">Chọn font chữ</h5>
                            <?php foreach($fonts as $key => $font){ ?>
                            <div class="wp-font">
                                <label>
                                    <input <?php echo $key == 0 ? 'checked' : ''; ?> style='font-family: <?php echo $font['family']; ?>;' type="radio" name="font2" value="<?php echo $key; ?>">
                                    <span class="font-<?php echo $key; ?>" ><?php echo $key + 1; ?>. Thế Giới Bút.</span>
                                </label>
                            </div>
                            <?php } ?>
                        </div>
                    </div>
                    <a class="btn btn-black btn-lg mb-2" href="https://thegioibut.com/but-parker-khac-ten-co-duoc-khong/" target="_blank">Xem Hướng Dẫn</a>
                    <a class="btn btn-warning btn-lg btn-save-font mb-2" href="#" target="_blank">Lưu Thông Tin</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
function child_theme_footer_script() {  ?>
<link rel="stylesheet" href="//code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
<link rel="stylesheet" href="//cdn.jsdelivr.net/gh/godswearhats/jquery-ui-rotatable@1.1/jquery.ui.rotatable.css">
<script src="https://cdn.jsdelivr.net/gh/godswearhats/jquery-ui-rotatable@1.1/jquery.ui.rotatable.min.js"></script>
<!-- Thêm jQuery UI Touch Punch để hỗ trợ touch events -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui-touch-punch/0.2.3/jquery.ui.touch-punch.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-cookie/1.4.1/jquery.cookie.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script type="text/javascript">
jQuery(document).ready(function($){
    // Get referrer URL
    var referrer = document.referrer;
    if (!referrer) {
        referrer = 'Direct';
    }
    console.log('referrer',referrer);
    $('.number-line').on('change',function(){
        if($(this).val() == 'line-2'){
            $('.col-font-2').removeClass('d-none');
            $('#review-font-2').show();
        }else{
            $('.col-font-2').addClass('d-none');
            $('#review-font-2').hide();
        }
    });
    let data_font = localStorage.getItem('data_font');
    if (data_font) {
        data_font = JSON.parse(data_font);
        if (data_font.expires && Date.now() > data_font.expires) {
            // Đã hết hạn
            localStorage.removeItem('data_font');
            data_font = null;
        }
    }
    if(data_font){
        console.log('data_font',data_font);
        $('.wp-font-txt').val(data_font.text_font1);
        $('.wp-font-txt2').val(data_font.text_font2);
        $('input[name="font1"]').val(data_font.font1);
        $('input[name="font2"]').val(data_font.font2);
        $('input[data-element="font1"]').val(data_font.size_font1);
        $('input[data-element="font2"]').val(data_font.size_font2);
    }
    $('.btn-save-font').on('click',function(e){
        e.preventDefault();
        let font1 = parseInt($('input[name="font1"]').val()) + 1;
        let font2 = parseInt($('input[name="font2"]').val()) + 1;
        let size_font1 = parseInt($('input[data-element="font1"]').val());
        let size_font2 = parseInt($('input[data-element="font2"]').val());
        let text_font1 = $('.wp-font-txt').val();
        let text_font2 = $('.wp-font-txt2').val();
        data_font = {
            font1: font1,
            font2: font2,
            size_font1: size_font1,
            size_font2: size_font2,
            text_font1: text_font1,
            text_font2: text_font2,
            expires: Date.now() + 3600 * 1000 // 1 giờ (3600 giây)
        };

        // Tạo một div tạm thời để chứa ảnh và thông tin
        var tempDiv = $('<div>').css({
            'background': 'white',
            'padding': '20px',
            'border-radius': '10px',
            'width': '100%',
            'max-width': '650px',
            'margin': '0 auto',
            'position': 'absolute',
            'left': '-9999px',
            'top': '-9999px'
        }).appendTo('body');

        // Clone ảnh gốc và các phần tử con
        var originalImage = $('.wp-img-khac-chu').clone(true, true);
        tempDiv.append(originalImage);

        // Thêm thông tin bên dưới
        var infoDiv = $('<div>').css({
            'margin-top': '20px',
            'padding': '15px',
            'background': '#f8f9fa',
            'border-radius': '5px',
            'font-size': '14px',
            'line-height': '1.6',
            'display': 'flex',
            'gap': '20px'
        });

        // Container cho thông tin dòng 1
        var infoLine1 = $('<div>').css({
            'flex': '1',
            'padding': '10px',
            'background': '#fff',
            'border-radius': '5px',
            'box-shadow': '0 1px 3px rgba(0,0,0,0.1)'
        });

        // Thông tin dòng 1
        infoLine1.append($('<div>').html('<strong>Dòng 1:</strong>'));
        infoLine1.append($('<div>').html('Font: ' + font1));
        infoLine1.append($('<div>').html('Size: ' + size_font1 + 'px'));
        infoLine1.append($('<div>').html('Text: ' + text_font1));

        infoDiv.append(infoLine1);

        // Chỉ thêm thông tin dòng 2 nếu đang chọn 2 dòng
        if ($('#line-2').is(':checked')) {
            // Container cho thông tin dòng 2
            var infoLine2 = $('<div>').css({
                'flex': '1',
                'padding': '10px',
                'background': '#fff',
                'border-radius': '5px',
                'box-shadow': '0 1px 3px rgba(0,0,0,0.1)'
            });

            // Thông tin dòng 2
            infoLine2.append($('<div>').html('<strong>Dòng 2:</strong>'));
            infoLine2.append($('<div>').html('Font: ' + font2));
            infoLine2.append($('<div>').html('Size: ' + size_font2 + 'px'));
            infoLine2.append($('<div>').html('Text: ' + text_font2));

            infoDiv.append(infoLine2);
        }

        tempDiv.append(infoDiv);

        // Đợi một chút để đảm bảo DOM đã được cập nhật
        setTimeout(function() {
            html2canvas(tempDiv[0], {
                useCORS: true,
                allowTaint: true,
                backgroundColor: '#ffffff',
                scale: 2, // Tăng chất lượng ảnh
                logging: false,
                onclone: function(clonedDoc) {
                    // Đảm bảo các style được áp dụng đúng
                    $(clonedDoc).find('.wp-img-khac-chu').css({
                        'position': 'relative',
                        'width': '100%'
                    });
                }
            }).then(function(canvas) {
                var maxWidth = 650;
                var width = canvas.width;
                var height = canvas.height;
                
                if (width > maxWidth) {
                    var ratio = maxWidth / width;
                    var newCanvas = document.createElement('canvas');
                    newCanvas.width = maxWidth;
                    newCanvas.height = height * ratio;
                    var ctx = newCanvas.getContext('2d');
                    ctx.drawImage(canvas, 0, 0, maxWidth, height * ratio);
                    var imgData = newCanvas.toDataURL('image/png');
                } else {
                    var imgData = canvas.toDataURL('image/png');
                }
                data_font.img_khac_chu = imgData;
                
                localStorage.setItem('data_font', JSON.stringify(data_font));
                console.log('save data_font',data_font);

                // Xóa div tạm thời
                tempDiv.remove();
                let str_data = 'Lưu thông tin thành công';
                if(referrer !== 'Direct'){
                    str_data = '<span class="text-danger">QUÝ KHÁCH LƯU Ý ĐỐI VỚI BÚT KHẮC TÊN XIN VUI LÒNG THANH TOÁN TRƯỚC 100% ĐƠN HÀNG. LIÊN HỆ HOTLINE <a target="_blank" rel="nofollow" href="tel:0888168968">0888.168.968</a> ĐỂ ĐƯỢC TƯ VẤN THÊM</span><br>Quay lại trang sản phẩm sau <span class="time-count text-danger">5</span> giây nữa hoặc <a href="javascript:void(0)" onclick="window.location.href = referrer;" class="text-danger">quay lại trang sản phẩm</a>.';
                    let time_count = 20;
                    setInterval(function(){
                        time_count--;
                        if(time_count >= 0){
                            $('.time-count').text(time_count);
                        }
                        if(time_count == 0){
                            window.location.href = referrer;
                        }
                    }, 1000);
                }
                Swal.fire({
                    html: str_data,
                    showConfirmButton: false,
                });
                
            }).catch(function(error) {
                console.error('Error capturing image:', error);
                tempDiv.remove();
            });
        }, 100);
    });
    // Code xử lý input text và font không thay đổi
    var option_khac = {
        containment: ".wp-img-khac-chu",
        cursor: "move",
        // Thêm các options cho touch
        addClasses: false,
        scroll: false,
        stop: function(event, ui) {
            var parent = $('.wp-img-khac-chu');
            var parentWidth = parent.width();
            var parentHeight = parent.height();
            
            var leftPercent = (ui.position.left / parentWidth) * 100;
            var topPercent = (ui.position.top / parentHeight) * 100;
            
            $('.left-font-1').text(leftPercent.toFixed(2));
            $('.top-font-1').text(topPercent.toFixed(2));
        }
    };
    var $element = $('#review-font-1');
    var $element2 = $('#review-font-2');
    $('.wp-font-txt').on('keyup',function(){
        let old_txt = $element.text();
        let txt = $(this).val();
        $('#text').text(txt);
        $element.contents().filter(function() {
            return this.nodeType === 3; // Chỉ chọn node dạng text
        }).each(function() {
            this.nodeValue = this.nodeValue.replace(old_txt, txt);
        });

        // $element.draggable(option_khac);
    });

    $('.wp-font-txt2').on('keyup',function(){
        let old_txt = $element2.text();
        let txt = $(this).val();
        $('#text2').text(txt);
        $element2.contents().filter(function() {
            return this.nodeType === 3; // Chỉ chọn node dạng text
        }).each(function() {
            this.nodeValue = this.nodeValue.replace(old_txt, txt);
        });
    });

    $('.size_khac_chu').on('keyup',function(){
        let size = $(this).val();
        let element = $(this).data('element');
        if(element == 'font1'){
            $element.css('font-size',size+'px');
        }else{
            $element2.css('font-size',size+'px');
        }
    });
    $('.size_khac_chu').on('change',function(){
        let size = $(this).val();
        let element = $(this).data('element');
        if(element == 'font1'){
            $element.css('font-size',size+'px');
        }else{
            $element2.css('font-size',size+'px');
        }
    });
    $('input[name="font1"]').on('click',function(){
        let style_font = $(this).attr('style');
        $element.attr('style',style_font);
    });

    $('input[name="font2"]').on('click',function(){
        let fontClass = $(this).val();
        $element2.removeClass().addClass('font-' + fontClass);
        let style_font = $(this).attr('style');
        $element2.attr('style',style_font);
        // Đảm bảo phần tử hiển thị
        $element2.show();
    });

    // Thêm xử lý khi chuyển đổi số dòng
    $('.number-line').on('change',function(){
        if($(this).val() == 'line-2'){
            $('.col-font-2').removeClass('d-none');
            setTimeout(function(){
                $('#review-font-2').show();
            },100);
            // Đảm bảo font được áp dụng cho dòng 2
            // console.log('change number line',$(this).val());
            let selectedFont = $('input[name="font2"]:checked').val();
            $element2.removeClass().addClass('font-' + selectedFont);
            let style_font = $('input[name="font2"]:checked').attr('style');
            $element2.attr('style',style_font);
        }else{
            $('.col-font-2').addClass('d-none');
            setTimeout(function(){
                $('#review-font-2').hide();
            },100);
        }
    });

    // Khởi tạo draggable với hỗ trợ touch
    $element.draggable(option_khac);
    $element2.draggable(option_khac);
    
    // Cải thiện rotatable cho mobile
    $element.rotatable({
        // Cấu hình cơ bản
        handles: true,
        degress: <?php echo get_field('goc_nghieng','option') ?: 0; ?>,
        touchStart: function(e) {
            e.preventDefault();
        },
        rotate: function(event, ui) {
            var degrees = ui.angle.degrees;
            $(this).css('transform', 'rotate(' + degrees + 'deg)');
            $('.goc_nghieng').text(degrees.toFixed(2) + '°');
        },
        stop: function(event, ui) {
            var degrees = ui.angle.degrees;
            $('.goc_nghieng').text(degrees.toFixed(2) + '°');
        }
    });
    $element2.rotatable({
        // Cấu hình cơ bản
        handles: true,
        degress: <?php echo get_field('goc_nghieng','option') ?: 0; ?>,
        touchStart: function(e) {
            e.preventDefault();
        },
        rotate: function(event, ui) {
            var degrees = ui.angle.degrees;
            $(this).css('transform', 'rotate(' + degrees + 'deg)');
            $('.goc_nghieng').text(degrees.toFixed(2) + '°');
        },
        stop: function(event, ui) {
            var degrees = ui.angle.degrees;
            $('.goc_nghieng').text(degrees.toFixed(2) + '°');
        }
    });

    // Thêm nút reset với xử lý touch
    // $('<button>')
    //     .text('Reset Góc Nghiêng')
    //     .addClass('reset-rotation-btn btn btn-warning btn-sm')
    //     .insertAfter($element)
    //     .on('click touchend', function(e) {
    //         e.preventDefault();
    //         $element.css('transform', 'rotate(0deg)');
    //         $element.rotatable('angle', 0);
    //         $('.goc_nghieng').text('0°');
    //     });

    // Thêm xử lý cho zoom trên mobile
    var initialPinchDistance = 0;
    var initialFontSize = 0;

    $element.on('touchstart', function(e) {
        if (e.originalEvent.touches.length === 2) {
            initialPinchDistance = Math.hypot(
                e.originalEvent.touches[0].pageX - e.originalEvent.touches[1].pageX,
                e.originalEvent.touches[0].pageY - e.originalEvent.touches[1].pageY
            );
            initialFontSize = parseInt($element.css('font-size'));
        }
    });

    $element.on('touchmove', function(e) {
        if (e.originalEvent.touches.length === 2) {
            e.preventDefault();
            
            var currentPinchDistance = Math.hypot(
                e.originalEvent.touches[0].pageX - e.originalEvent.touches[1].pageX,
                e.originalEvent.touches[0].pageY - e.originalEvent.touches[1].pageY
            );

            var scaleFactor = currentPinchDistance / initialPinchDistance;
            var newFontSize = initialFontSize * scaleFactor;
            
            // Giới hạn kích thước font
            newFontSize = Math.min(Math.max(newFontSize, 10), 100);
            
            $element.css('font-size', newFontSize + 'px');
            $('.size_khac_chu').val(Math.round(newFontSize));
        }
    });

    $element2.on('touchstart', function(e) {
        if (e.originalEvent.touches.length === 2) {
            initialPinchDistance = Math.hypot(
                e.originalEvent.touches[0].pageX - e.originalEvent.touches[1].pageX,
                e.originalEvent.touches[0].pageY - e.originalEvent.touches[1].pageY
            );
            initialFontSize = parseInt($element2.css('font-size'));
        }
    });

    $element2.on('touchmove', function(e) {
        if (e.originalEvent.touches.length === 2) {
            e.preventDefault();
            
            var currentPinchDistance = Math.hypot(
                e.originalEvent.touches[0].pageX - e.originalEvent.touches[1].pageX,
                e.originalEvent.touches[0].pageY - e.originalEvent.touches[1].pageY
            );

            var scaleFactor = currentPinchDistance / initialPinchDistance;
            var newFontSize = initialFontSize * scaleFactor;
            
            // Giới hạn kích thước font
            newFontSize = Math.min(Math.max(newFontSize, 10), 100);
            
            $element2.css('font-size', newFontSize + 'px');
            $('.size_khac_chu').val(Math.round(newFontSize));
        }
    });
});
</script>

<style>
    /* Cải thiện UI cho mobile */
    .reset-rotation-btn {
        position: absolute;
        bottom: 10px;
        right: 10px;
        padding: 8px 15px;
        z-index: 1000;
    }

    /* Tăng kích thước handle xoay trên mobile */
    @media (max-width: 767px) {
        .ui-rotatable-handle {
            width: 24px;
            height: 24px;
        }
        
        #review-font-1 {
            touch-action: none; /* Ngăn chặn các gesture mặc định của trình duyệt */
        }
    }
</style>
<?php }
add_action( 'wp_footer', 'child_theme_footer_script' );get_footer(); ?>