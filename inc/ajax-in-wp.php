<?php
add_action( 'wp_ajax_khaosat', 'khaosat_init' );
add_action( 'wp_ajax_nopriv_khaosat', 'khaosat_init' );
function khaosat_init() {

    //do bên js để dạng json nên giá trị trả về dùng phải encode
    $name = (isset($_POST['hvt'])) ? esc_attr($_POST['hvt']) : '';
    $sdt = (isset($_POST['sdt'])) ? esc_attr($_POST['sdt']) : '';
    $email = (isset($_POST['email'])) ? esc_attr($_POST['email']) : '';
    $diachi = (isset($_POST['diachi'])) ? esc_attr($_POST['diachi']) : '';
    $nuoc = (isset($_POST['nuoc'])) ? esc_attr($_POST['nuoc']) : '';
    $mucdich = (isset($_POST['mucdich'])) ? esc_attr($_POST['mucdich']) : '';


    $message = '<strong>Nước:</strong> '.$nuoc.'<br/><strong>Mục đích:</strong> '.$mucdich.'<br/><strong>Tên:</strong> '.$name.'<br/><strong>Email:</strong> '.$email.'<br/><strong>Số ĐT:</strong> '.$sdt.'<br/><strong>Địa chỉ:</strong> '.$diachi;

    // get the blog administrator's email address
    $to = "visa1giay@gmail.com";// get_option( 'admin_email' );
    // $to = "vantan7211@gmail.com";

    $headers = "Content-type: text/html;charset=utf-8" . "\r\nFrom: $name <$email>\r\n";

    // If email has been process for sending, display a success message
    if ( $result = wp_mail( $to, "Khách Hàng Khảo Sát Trên Visa1giay", $message, $headers ) ) {
        wp_send_json_success(1);
    } else {

        if (!$result) {
            global $ts_mail_errors;
            global $phpmailer;
            if (!isset($ts_mail_errors)) $ts_mail_errors = array();
            if (isset($phpmailer)) {
                $ts_mail_errors[] = $phpmailer->ErrorInfo;
            }
            wp_send_json_success($ts_mail_errors,1);
        }

    }

    wp_send_json_success(1);

    die();//bắt buộc phải có khi kết thúc
}

// jQuery.ajax({
//     type : "POST",
//     dataType : "json",
//     url : 'http://abc.com',
//     data : {
//         action: "khaosat",
//         hvt : hvt,
//         sdt: sdt,
//         email: email,
//         diachi: diachi,
//         nuoc: nuoc,
//         mucdich: mucdich
//     },
//     context: this,
//     beforeSend: function(){
//         //Làm gì đó trước khi gửi dữ liệu vào xử lý
//     },
//     success: function(response) {
//         if(response.success) {
//           $('.wploading').addClass('hidden');
//         }
//         else {
//             alert('Đã có lỗi xảy ra');
//         }
//     },
//     error: function( jqXHR, textStatus, errorThrown ){
//         console.log( 'The following error occured: ' + textStatus, errorThrown );
//     }
// });