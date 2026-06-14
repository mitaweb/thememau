<?php
function deliver_mail() {
    // if the submit button is clicked, send the email
    if ( isset( $_POST['submitlienhe'] ) ) {
        // sanitize form values
        $url   = sanitize_text_field( $_POST["url"] );
        $tent   = sanitize_text_field( $_POST["tent"] );
        $ten   = sanitize_text_field( $_POST["ten"] );
        $cty    = sanitize_text_field( $_POST["cty"] );
        $email   = sanitize_email( $_POST["email"] );
        $sdt = sanitize_text_field( $_POST["sdt"] );
        $diachi = sanitize_text_field( $_POST["diachi"] );
        $tieude = sanitize_text_field( $_POST["tieude"] );
        $tieudemail = get_the_title();

        $message = '';
        if($tent != '') $message .= '<strong>Trang:</strong> <a href="'.$url.'" target="_blank">'.$tent.'</a><br/>';
        $message .= '<strong>Tên:</strong> '.$ten.'<br/><strong>Email:</strong> '.$email.'<br/><strong>Số ĐT:</strong> '.$sdt.'<br/>';
        $message .= '<strong>Công ty:</strong> '.$cty.'<br/>';
        $message .= '<strong>Tiêu đề:</strong> '.$tieude.'<br/>';
        $message .= '<strong>Thông Điệp:</strong> '.esc_textarea( $_POST["noidung"] );
 
        // get the blog administrator's email address
        $to = get_field( 'email','option' );
 
        $headers = "Content-type: text/html;charset=utf-8" . "\r\nFrom: $ten <$email>\r\n";
 
        // If email has been process for sending, display a success message
        if ( $result = wp_mail( $to, $tieudemail." Từ Trang somatestudio.com", $message, $headers ) ) {
            // echo '<div class="alert alert-success">Thông điệp của bạn đã được gửi đi thành công</div>';
            echo '<script type="text/javascript">alert("Thông điệp đã được gửi đi thành công");</script>';
        } else {
            echo '<p class="text-danger">';
            if (!$result) {
                global $ts_mail_errors;
                global $phpmailer;
                if (!isset($ts_mail_errors)) $ts_mail_errors = array();
                if (isset($phpmailer)) {
                    echo $ts_mail_errors[] = $phpmailer->ErrorInfo;
                }
            }
            echo '</p>';
        }   
    }
}
function deliver_mail_tour() {
    // if the submit button is clicked, send the email
    if ( isset( $_POST['cf-submitted'] ) ) {
        // sanitize form values
        // $tour   = sanitize_text_field( $_POST["tent"] );
        // $url   = sanitize_text_field( $_POST["url"] );
        // $gia = sanitize_text_field( $_POST["gia"] );
        $name    = sanitize_text_field( $_POST["ten"] );
        $email   = sanitize_email( $_POST["email"] );
        $note = sanitize_text_field( $_POST["note"] );
        

        $message = '
        <strong>Tên:</strong> '.$name.'<br/>
        <strong>Email:</strong> '.$email.'<br/>
        <strong>Thông Điệp:</strong> '.esc_textarea( $note );
 
        // get the blog administrator's email address
        $to = get_field( 'email','option' );
 
        $headers = "Content-type: text/html;charset=utf-8" . "\r\nFrom: $name <$email>\r\n";
 
        if ( $result = wp_mail( $to, "Liên Hệ Tour www. somatestudio.com", $message, $headers ) ) {
            echo '<script type="text/javascript">alert("Thông điệp đã được gửi đi thành công");</script>';
        } else {
            echo '<p class="text-danger">';
            if (!$result) {
                global $ts_mail_errors;
                global $phpmailer;
                if (!isset($ts_mail_errors)) $ts_mail_errors = array();
                if (isset($phpmailer)) {
                    echo $ts_mail_errors[] = $phpmailer->ErrorInfo;
                }
            }
            echo '</p>';
        }   
    }
}
function html_form_code() {
    global $post; 
    $id = $post->ID; 
    $title = get_the_title($id);
    $link = get_permalink($id);

    echo '<form method="post" class="row">';
    echo '<div class="col-sm-4 wow fadeInUp" data-wow-delay="0.3s"><div class="md-input">
          <input required="" placeholder=" " type="text" class="md-form-control" name="cf-name" value="' . ( isset( $_POST["cf-name"] ) ? esc_attr( $_POST["cf-name"] ) : '' ) . '">
          <span class="highlight"></span>
          <span class="bar"></span>
          <label>Tên</label>
        </div></div>';

    echo '<div class="col-sm-4 wow fadeInUp" data-wow-delay="0.6s"><div class="md-input">
          <input required="" placeholder=" " type="email" class="md-form-control" name="cf-email" value="' . ( isset( $_POST["cf-email"] ) ? esc_attr( $_POST["cf-email"] ) : '' ) . '" >
          <span class="highlight"></span>
          <span class="bar"></span>
          <label>Email</label>
        </div></div>';
    echo '<div class="col-sm-4 wow fadeInUp" data-wow-delay="0.9s"><div class="md-input">
          <input required="" placeholder=" " type="text" class="md-form-control" name="cf-subject" value="' . ( isset( $_POST["cf-subject"] ) ? esc_attr( $_POST["cf-subject"] ) : '' ) . '" >
          <span class="highlight"></span>
          <span class="bar"></span>
          <label>Phone</label>
        </div></div>';

    echo '<div class="col-sm-12 wow fadeInUp" data-wow-delay="1.2s"><div class="md-input">
        <input required="" placeholder=" " type="text" class="md-form-control" name="cf-message" value="' . ( isset( $_POST["cf-message"] ) ? esc_attr( $_POST["cf-message"] ) : '' ) . '" >
        <span class="highlight"></span>
        <span class="bar"></span>
        <label>Thông Điệp</label>
        </div></div>';

    echo '<div class="col-sm-12 text-center wow fadeInUp" data-wow-delay="1.5s"><button class="btn btn-default" name="cf-submitted"><i class="fa fa-envelope" aria-hidden="true"></i>
 Gửi</button></div>';
    echo '<input type="hidden" class="url" name="url" value="'.$link.'">';
    echo '<input type="hidden" name="tent" value="'.$title.'" class="tent">';
    echo '</form>';
}
function html_form_code_2() {
    global $post; 
    ?>
    <form method="post" class="row">
        <div class="col-sm-12 mb-20px">
            <input type="text" required class="form-control" name="ten" value="<?php echo isset( $_POST["ten"] ) ? esc_attr( $_POST["ten"] ) : ''; ?>" placeholder="Your name">
        </div>
        <div class="col-sm-12 mb-20px">
            <input type="email" required class="form-control" name="email" placeholder="Bussines email" value="<?php echo isset( $_POST["email"] ) ? esc_attr( $_POST["email"] ) : ''; ?>">
        </div>
        <div class="col-sm-12 mb-20px">
            <textarea name="noidung" class="form-control" rows="5" placeholder="What can we help you ?"><?php echo isset( $_POST["noidung"] ) ? esc_attr( $_POST["noidung"] ) : ''; ?></textarea>
        </div>
        <div class="col-sm-12 text-center" >
            <button class="btn btn-info btn-md btn-suqare border-outside" name="submitlienhe">Sent</button>
        </div>
    </form>
<?php }
function cf_shortcode() {
    ob_start();
    deliver_mail();
    html_form_code_2();
    return ob_get_clean();
}
add_shortcode( 'sitepoint_contact_form', 'cf_shortcode' );

function html_form_code_one_line() {
    echo '<form method="post" class="row">';
    echo '<div class="col-sm-12 wow fadeInUp" data-wow-delay="0.3s"><div class="md-input">
          <input required="" placeholder=" " type="text" class="md-form-control" name="cf-name" value="' . ( isset( $_POST["cf-name"] ) ? esc_attr( $_POST["cf-name"] ) : '' ) . '">
          <span class="highlight"></span>
          <span class="bar"></span>
          <label>Tên</label>
        </div></div>';

    echo '<div class="col-sm-12 wow fadeInUp" data-wow-delay="0.6s"><div class="md-input">
          <input required="" placeholder=" " type="email" class="md-form-control" name="cf-email" value="' . ( isset( $_POST["cf-email"] ) ? esc_attr( $_POST["cf-email"] ) : '' ) . '" >
          <span class="highlight"></span>
          <span class="bar"></span>
          <label>Email</label>
        </div></div>';
    echo '<div class="col-sm-12 wow fadeInUp" data-wow-delay="0.9s"><div class="md-input">
          <input required="" placeholder=" " type="text" class="md-form-control" name="cf-subject" value="' . ( isset( $_POST["cf-subject"] ) ? esc_attr( $_POST["cf-subject"] ) : '' ) . '" >
          <span class="highlight"></span>
          <span class="bar"></span>
          <label>Phone</label>
        </div></div>';

    echo '<div class="col-sm-12 wow fadeInUp" data-wow-delay="1.2s"><div class="md-input">
        <input required="" placeholder=" " type="text" class="md-form-control" name="cf-message" value="' . ( isset( $_POST["cf-message"] ) ? esc_attr( $_POST["cf-message"] ) : '' ) . '" >
        <span class="highlight"></span>
        <span class="bar"></span>
        <label>Thông Điệp</label>
        </div></div>';

    echo '<div class="col-sm-12 text-center wow fadeInUp" data-wow-delay="1.5s"><button class="btn btn-default" name="cf-submitted"><i class="fa fa-envelope" aria-hidden="true"></i>
 Gửi</button></div>';
    echo '</form>';
}
function cf_shortcode_one_line() {
    ob_start();
    deliver_mail();
    html_form_code_one_line();
    return ob_get_clean();
}
add_shortcode( 'contact_form_one_line', 'cf_shortcode_one_line' );



function html_form_code_tour() {
?>
<form method="post">
    <div class="row">
        <div class="col-sm-12 titleform">Thông Tin Của Bạn</div>
        <div class="col-sm-4 mb-10px"><div class="input-group">
            <span class="input-group-addon" >Họ và tên<span class="text-danger">*</span></span>
            <input type="text" required class="form-control" name="ten" value="<?php echo isset( $_POST["ten"] ) ? esc_attr( $_POST["ten"] ) : ''; ?>" placeholder="">
        </div></div>
        <div class="col-sm-4 mb-10px"><div class="input-group">
            <span class="input-group-addon" >Email<span class="text-danger">*</span></span>
            <input type="email" required class="form-control" name="email" placeholder="" value="<?php echo isset( $_POST["email"] ) ? esc_attr( $_POST["email"] ) : ''; ?>">
        </div></div>
        <div class="col-sm-4 mb-10px"><div class="input-group">
            <span class="input-group-addon" >Số điện thoại<span class="text-danger">*</span></span>
            <input type="text" required class="form-control" name="sdt" placeholder="" value="<?php echo isset( $_POST["sdt"] ) ? esc_attr( $_POST["sdt"] ) : ''; ?>">
        </div></div>
        <div class="col-sm-4 mb-10px"><div class="input-group">
            <span class="input-group-addon" >Địa chỉ<span class="text-danger">*</span></span>
            <input type="text" class="form-control" name="diachi" placeholder="" value="<?php echo isset( $_POST["diachi"] ) ? esc_attr( $_POST["diachi"] ) : ''; ?>">
        </div></div>
        <div class="col-sm-4 mb-10px"><div class="input-group">
            <span class="input-group-addon" >Tiêu đề</span>
            <input type="text" class="form-control" name="tieude" placeholder="" value="<?php echo isset( $_POST["tieude"] ) ? esc_attr( $_POST["tieude"] ) : ''; ?>">
        </div></div>
    </div>


    <div class="row">
        <div class="col-sm-12 mb-10px">
            <textarea placeholder="Nội dung ý kiến khác" rows="4" class="form-control" name="note" ><?php echo isset( $_POST["note"] ) ? esc_attr( $_POST["note"] ) : ''; ?></textarea>
        </div>
    </div>

    <div class="col-sm-12 text-center fadeInUp" >
        <button class="btn btn-primary" name="cf-submitted"><i class="fa fa-shopping-cart"></i> Đặt Tour</button>
    </div>
</form>
<?php }
function cf_shortcode_tour() {
    ob_start();
    deliver_mail_tour();
    html_form_code_tour();
    return ob_get_clean();
}
add_shortcode( 'contact_form_tour', 'cf_shortcode_tour' );
?>