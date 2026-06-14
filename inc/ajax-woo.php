<?php
// if ( is_product()){
    add_action( 'wp_footer', function () { ?>

    <!-- Modal -->
    <div id="addsuccess" class="modal" role="dialog">
        <div class="modal-dialog ">
            <!-- Modal content-->
            <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <p class="modal-title">Thêm Thành Công</p>
            </div>
            <div class="modal-body">
                <p class="mb-15px">Bạn đã thêm sản phẩm vào giỏ hàng thành công !</p>
                <a href="#" class="btn btn-info" data-dismiss="modal"><i class="fa fa-share"></i> Tiếp Tục Mua Hàng</a>
                <a href="<?php echo wc_get_cart_url(); ?>" class="btn btn-success"><i class="fa fa-shopping-bag"></i> Thanh Toán</a>
            </div>
            </div>
        </div>
    </div>
    <button type="button" class="btn btn-primary hidden btnaddsuccess" data-toggle="modal" data-target="#addsuccess"></button>

    <style>
        .lds-roller {
            display: inline-block;
            position: relative;
            width: 64px;
            height: 64px;
            padding: 10px 0px;
        }
        .lds-roller div {
            animation: lds-roller 1.2s cubic-bezier(0.5, 0, 0.5, 1) infinite;
            transform-origin: 32px 32px;
        }
        .lds-roller div:after {
            content: " ";
            display: block;
            position: absolute;
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #fff;
            margin: -3px 0 0 -3px;
        }
        .lds-roller div:nth-child(1) {
            animation-delay: -0.036s;
        }
        .lds-roller div:nth-child(1):after {
            top: 50px;
            left: 50px;
        }
        .lds-roller div:nth-child(2) {
            animation-delay: -0.072s;
        }
        .lds-roller div:nth-child(2):after {
            top: 54px;
            left: 45px;
        }
        .lds-roller div:nth-child(3) {
            animation-delay: -0.108s;
        }
        .lds-roller div:nth-child(3):after {
            top: 57px;
            left: 39px;
        }
        .lds-roller div:nth-child(4) {
            animation-delay: -0.144s;
        }
        .lds-roller div:nth-child(4):after {
            top: 58px;
            left: 32px;
        }
        .lds-roller div:nth-child(5) {
            animation-delay: -0.18s;
        }
        .lds-roller div:nth-child(5):after {
            top: 57px;
            left: 25px;
        }
        .lds-roller div:nth-child(6) {
            animation-delay: -0.216s;
        }
        .lds-roller div:nth-child(6):after {
            top: 54px;
            left: 19px;
        }
        .lds-roller div:nth-child(7) {
            animation-delay: -0.252s;
        }
        .lds-roller div:nth-child(7):after {
            top: 50px;
            left: 14px;
        }
        .lds-roller div:nth-child(8) {
            animation-delay: -0.288s;
        }
        .lds-roller div:nth-child(8):after {
            top: 45px;
            left: 10px;
        }
        @keyframes lds-roller {
            0% {
                transform: rotate(0deg);
            }
            100% {
                transform: rotate(360deg);
            }
            }
            .wploading{
                background: rgba(0,0,0,0.65);
                position:fixed;
                top:0px;
                left:0px;
                z-index: 9999;
                text-align:center;
                width:100%;
                height:100%;
            }
            .wploading .lds-roller{
                position: absolute;
                top: calc(50% - 45px);
                left: calc(50% - 45px);
                z-index: 99999;
            }
        }
    </style>
    <div class="wploading hidden">
        <div class="lds-roller"><div></div><div></div><div></div><div></div><div></div><div></div><div></div><div></div></div>
    </div>
    
    <script>
    let slitem = parseInt(Cookies.get('slitem') ? Cookies.get('slitem') : 0);
    $('.slsp').text(slitem);
    console.log('slitem',slitem);

    (function ($) {
        $(document).on('click', '.single_add_to_cart_button', function (e) {
            e.preventDefault();
            var $thisbutton = $(this),
                $form = $thisbutton.closest('form.cart'),
                id = $thisbutton.val(),
                product_qty = $form.find('input[name=quantity]').val() || 1,
                product_id = $form.find('input[name=product_id]').val() || id,
                variation_id = $form.find('input[name=variation_id]').val() || 0;

            var data = {
                action: 'woocommerce_ajax_add_to_cart',
                product_id: product_id,
                product_sku: '',
                quantity: product_qty,
                variation_id: variation_id,
            };

            $(document.body).trigger('adding_to_cart', [$thisbutton, data]);

            $.ajax({
                type: 'post',
                url: wc_add_to_cart_params.ajax_url,
                data: data,
                beforeSend: function (response) {
                    $thisbutton.removeClass('added').addClass('loading');
                    $('.wploading').removeClass('hidden');
                },
                complete: function (response) {
                    $thisbutton.addClass('added').removeClass('loading');
                    $('.wploading').addClass('hidden');
                },
                success: function (response) {
                    Cookies.set("slitem", parseInt(response.fragments.sl));
                    // console.log(111, response);
                    if (response.error && response.product_url) {
                        window.location = response.product_url;
                        return;
                    } else {
                        $(".btnaddsuccess").click();
                        // $("#addsuccess").modal();
                        $(document.body).trigger('added_to_cart', [response.fragments, response.cart_hash, $thisbutton]);
                    }
                },
            });
            return false;
        });
    })(jQuery);


    </script>
    <?php });

    add_action('wp_ajax_woocommerce_ajax_add_to_cart', 'woocommerce_ajax_add_to_cart');
    add_action('wp_ajax_nopriv_woocommerce_ajax_add_to_cart', 'woocommerce_ajax_add_to_cart');
    function woocommerce_ajax_add_to_cart() {
        $product_id = apply_filters('woocommerce_add_to_cart_product_id', absint($_POST['product_id']));
        $quantity = empty($_POST['quantity']) ? 1 : wc_stock_amount($_POST['quantity']);
        $variation_id = absint($_POST['variation_id']);
        $passed_validation = apply_filters('woocommerce_add_to_cart_validation', true, $product_id, $quantity);
        $product_status = get_post_status($product_id);
        if ($passed_validation && WC()->cart->add_to_cart($product_id, $quantity, $variation_id) && 'publish' === $product_status) {
            do_action('woocommerce_ajax_added_to_cart', $product_id);
            if ('yes' === get_option('woocommerce_cart_redirect_after_add')) {
                wc_add_to_cart_message(array($product_id => $quantity), true);
            }
            WC_AJAX :: get_refreshed_fragments();
        } else {
            $data = array(
                'error' => true,
                'product_url' => apply_filters('woocommerce_cart_redirect_after_error', get_permalink($product_id), $product_id));
            echo wp_send_json($data);
        }
        wp_die();
    }

    /** get content cart ***/
    function get_cart_content_number() {
        $sl = WC()->cart->cart_contents_count;
        // return '<div class="wpcart"><a class="view-cart" href="'.WC()->cart->get_cart_url().'"><i class="fa fa-shopping-cart"></i><span>'.$sl.'</span></a></div>';
        // $expire = time() + 60 * 60 * 24 * 30;
        // wc_setcookie('slsp', $sl, $expire, false );
        // setcookie( "slsp", $sl, $expire, "/", COOKIE_DOMAIN );
        return '<a href="'.wc_get_cart_url().'"><i class="fa fa-shopping-cart"></i><span class="slsp">'.$sl.'</span></a>';
    }
    /**
     * Add Cart icon and count to header if WC is active
     */
    function my_wc_cart_count() {
        if ( in_array( 'woocommerce/woocommerce.php', apply_filters( 'active_plugins', get_option( 'active_plugins' ) ) ) ) {?>
            <?php echo get_cart_content_number(); ?>
    <?php } }
    add_action( 'your_theme_header_top', 'my_wc_cart_count' );
    /**
     * Ensure cart contents update when products are added to the cart via AJAX
     */
    function my_header_add_to_cart_fragment( $fragments = [] ) {
        ob_start();
        if ( in_array( 'woocommerce/woocommerce.php', apply_filters( 'active_plugins', get_option( 'active_plugins' ) ) ) ) {?>
            <?php echo get_cart_content_number(); ?>
        <?php }
        $fragments['.cartb a'] = ob_get_clean();

        ob_start();
        if ( in_array( 'woocommerce/woocommerce.php', apply_filters( 'active_plugins', get_option( 'active_plugins' ) ) ) ) {?>
            <?php echo WC()->cart->cart_contents_count; ?>
        <?php }
        $fragments['sl'] = ob_get_clean();
        return $fragments;
    }
    add_filter( 'woocommerce_add_to_cart_fragments', 'my_header_add_to_cart_fragment' );
// }