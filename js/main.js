jQuery(document).ready(function($){
    var width_window = $(window).width();
	// new WOW().init();
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    });
    $('img').removeAttr('sizes');

    // Hide tooltips when clicking outside
    document.addEventListener('click', function(e) {
        tooltipList.forEach(function(tooltip) {
            if (!tooltip._element.contains(e.target)) {
                tooltip.hide();
            }
        });
    });
    
    $('#productTabs').addClass('items-' + $('#productTabs .nav-item').length);
    $(".btn-select").each(function (e) {
        var value = $(this).find("ul li.selected").html();
        if (value != undefined) {
            $(this).find(".btn-select-input").val(value);
            $(this).find(".btn-select-value").html(value);
        }
    });

    $('.search-panel .dropdown-menu').find('a').click(function(e) {
        e.preventDefault();
        var param = $(this).attr("href").replace("#","");
        var concept = $(this).text();
        $('#search_concept').text(concept);
        $('#search_param').val(param);
    });
    $('.depth_2 a.dropdown-item.show').click();
    $('.dropdown-item, .dropdown-toggle').on('click', function(e) {
        if ($(e.target).is('.dropdown-toggle::after')) {
            e.preventDefault();
            $(this).next('.dropdown-menu').toggle();
        } else if ($(e.target).is('.nav-link-text')) {
            var href = $(this).attr('href');
            if (href && href !== '#') {
                window.location.href = href;
                showLoading();
            }
        } else if (!$(e.target).is('.dropdown-toggle')) {
            var href = $(this).attr('href');
            if (href && href !== '#') {
                window.location.href = href;
            }
        }
    });

    if(width_window > 767){
        setTimeout(function() {
            let height = $('nav').height();
            $('.wpfixed').css('height', height);
            $('.megamenu .depth_0 > li > a').removeClass('dropdown-toggle');
        }, 1000);
    }else{
        setTimeout(function() {
            $('.navbar-nav > li > a.dropdown-toggle').click();
            $('.dropdown-menu.sub-menu').parents('.dropdown').find('.dropdown-toggle').click();
        }, 1000);
    }
    // if($(this).scrollTop() > $('.wpfixed').offset().top){
    //     $('nav').addClass('truot');
    // }else{
    //     $('nav').removeClass('truot');
    // }
    // $(window).scroll(function(){
    //     if($(this).scrollTop() > $('.wpfixed').offset().top){
    //         $('nav').addClass('truot');
    //     }else{
    //         $('nav').removeClass('truot');
    //     }
    // });
    $('.filter-form select').on('change', function() {
        $(this).parents('form').submit();
    });

   // Auto close Bootstrap menu on mobile when clicking outside
   $(document).on('click', function(event) {
        var clickover = $(event.target);
        var _opened = $(".navbar-collapse").hasClass("show");
        if (_opened === true && !clickover.closest('.navbar').length && !clickover.closest('.dropdown-menu').length && !clickover.closest('.dropdown-toggle').length) {
            $(".navbar-toggler").click();
        }
    });
    $('.dropdown-toggle').on('click', function(e) {
        e.stopPropagation();
        $(this).next('.dropdown-menu').toggle();
    });
    $(".modal ").on('hidden.bs.modal', function (e) {
        $(".modal  iframe").attr("src", $(".modal  iframe").attr("src"));
    });
    
    
    // click outside search
    $(document).click(function(event) {
        if(!$(event.target).closest('#searchh').length) {
            $('#listajaxs').addClass('hidden');
        }
    });
    $('.megamenu > ul > li > a').on('click', function(e){
        return false;
    });
    $(document).on('click', '.btn-select', function (e) {
        e.preventDefault();
        var ul = $(this).find("ul");
        if ($(this).hasClass("active")) {
            if (ul.find("li").is(e.target)) {
                var target = $(e.target);
                target.addClass("selected").siblings().removeClass("selected");
                var value = target.attr('value');
                var txt = target.html();
                $(this).find(".btn-select-input").val(value);
                $(this).find(".btn-select-value").html(txt);
            }
            ul.hide();
            $(this).removeClass("active");
        }
        else {
            $('.btn-select').not(this).each(function () {
                $(this).removeClass("active").find("ul").hide();
            });
            ul.slideDown(300);
            $(this).addClass("active");
        }
    });

    $('.inputtxts').keyup(delay(function (e) {
        var inputtxts = $(this);
        var txt = inputtxts.val();
        if(txt.length <4) return false;
        $.ajax({
            url : ajaxurl,
            data : {
                'action': 'searchajax', // wp_ajax_cloadmore
                'txt': txt, // the current post
            },
            type : 'POST',
            beforeSend : function ( xhr ) {
                inputtxts.parents('form').find('.fa').addClass('hidden');
                inputtxts.parents('form').find('.spin').removeClass('hidden');
            },
            success : function( data ){
                if( data ) {
                    $('#listajaxs').removeClass('hidden').empty().append(data);
                }
                inputtxts.parents('form').find('.spin').addClass('hidden');
                inputtxts.parents('form').find('.fa').removeClass('hidden');
            }
        });
        return false;
    }, 1500));
    // Thêm thuộc tính auto-close cho tất cả dropdown
    $('.dropdown-toggle').attr('data-bs-auto-close', 'true');

    // Hoặc nếu bạn muốn đóng tất cả dropdown khi click ra ngoài
    // $('.dropdown-toggle').attr('data-bs-auto-close', 'outside');

    function toggleSubButtons() {
        let mainButton = document.querySelector(".main-button");
        let subButtons = document.querySelector(".sub-buttons");
        let subButtonList = document.querySelectorAll(".sub-button");
        $(document).on('click', '[rel-script="chat-buttons-toggle"]', function (e) {
            e.preventDefault()
            $('.circle-button').toggleClass('active');
            mainButton.classList.toggle("active");
            subButtons.classList.toggle("show");

            if (subButtons.classList.contains("show")) {
                $('.zalo-chat-widget').css('pointer-events', 'visible')
                subButtons.classList.remove("hide");
                subButtonList.forEach((button, index) => {
                    setTimeout(() => {
                        button.classList.add("show");
                    }, index * 5);
                });
            } else {
                subButtons.style.visibility = "visible";
                $('.zalo-chat-widget').css('pointer-events', 'none')
                subButtonList.forEach((button, index) => {
                    setTimeout(() => {
                        button.classList.remove("show");
                    }, (subButtonList.length - index - 1) * 10);
                });
                setTimeout(() => {
                    subButtons.classList.add("hide");
                }, 100);
            }
        })
    }

    toggleSubButtons();

    // Thêm biến để theo dõi vị trí scroll trước đó
    let lastScrollTop = 0;

    // Kiểm tra nếu không phải trang chi tiết sản phẩm
    if (width_window > 767 && !$('body').hasClass('single-product')) {
        // Thêm CSS transition cho menu ngay từ đầu
        // $('nav').css({
        //     'transition': 'all 0.4s ease',
        //     'transform': 'translateY(0)',
        //     'will-change': 'transform' // Tối ưu performance
        // });

        // Xử lý khi scroll
        $(window).scroll(function(){
            let currentScroll = $(this).scrollTop();
            
            // Thêm ngưỡng tối thiểu để tránh trigger quá nhạy
            if (Math.abs(lastScrollTop - currentScroll) <= 10) return;
            
            if (currentScroll > $('.wpfixed').offset().top) {
                if (currentScroll > lastScrollTop) {
                    // Scroll xuống - ẩn menu
                    $('nav').css({
                        'transform': 'translateY(-100%)',
                        'opacity': '0'
                    }).delay(300).removeClass('truot');
                } else {
                    // Scroll lên - hiện menu
                    $('nav').css({
                        'transform': 'translateY(0)',
                        'opacity': '1'
                    }).addClass('truot');
                }
            } else {
                // Trở về vị trí ban đầu
                $('nav').css({
                    'transform': 'unset',
                    'opacity': '1'
                }).removeClass('truot');
            }
            lastScrollTop = currentScroll;
        });
    }else{
        // Xử lý hiển thị fixed-bottom khi scroll qua wp-btn-buy
        let is_mobile = $(window).width() <= 767;
        $(window).scroll(function() {
            if($('body').hasClass('single-product')){
                let height_buy = !is_mobile ? $('.wp-btn-buy').height() : $('.wp-btn-buy2').height();
                let wpBtnBuyOffset = !is_mobile ? $('.wp-btn-buy').offset() : $('.wp-btn-buy2').position();
                // console.log(height_buy, wpBtnBuyOffset.top);
                if (wpBtnBuyOffset) {
                    if ($(this).scrollTop() > ( wpBtnBuyOffset.top + height_buy )) {
                        $('.fixed-bottom').fadeIn();
                    } else {
                        $('.fixed-bottom').fadeOut(); 
                    }
                }
            }
        });
    }

    // Xử lý menu mobile
    function initMobileMenu() {
        const menuButton = document.querySelector('.navbar-toggler');
        const menuClose = document.querySelector('.menu-close');
        const menu = document.querySelector('#main-menu');
        const overlay = document.querySelector('.menu-overlay');
        const body = document.body;

        // Mở menu
        menuButton.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation(); // Ngăn event bubble
            menu.classList.add('show');
            overlay.classList.add('show');
            body.style.overflow = 'hidden';
        });

        // Đóng menu
        function closeMenu() {
            menu.classList.remove('show');
            overlay.classList.remove('show');
            body.style.overflow = '';
        }

        // Đảm bảo các event listeners được gắn đúng
        if (menuClose) {
            menuClose.addEventListener('click', function(e) {
                e.preventDefault();
                closeMenu();
            });
        }

        if (overlay) {
            overlay.addEventListener('click', function(e) {
                e.preventDefault();
                closeMenu();
            });
        }

        // Xử lý dropdown trong menu mobile
        // const dropdownToggles = menu.querySelectorAll('.dropdown-toggle');
        // dropdownToggles.forEach(toggle => {
        //     toggle.addEventListener('click', function(e) {
        //         e.preventDefault();
        //         e.stopPropagation();
        //         const dropdownMenu = this.nextElementSibling;
                
        //         // Toggle dropdown
        //         if (dropdownMenu.style.display === 'block') {
        //             dropdownMenu.style.display = 'none';
        //             this.classList.remove('show');
        //         } else {
        //             dropdownMenu.style.display = 'block';
        //             this.classList.add('show');
        //         }
        //     });
        // });

        // Đóng menu khi resize về desktop
        window.addEventListener('resize', () => {
            if (window.innerWidth > 767) {
                closeMenu();
            }
        });
    }

    // Đảm bảo DOM đã load xong
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initMobileMenu);
    } else {
        initMobileMenu();
    }


    // Social Share Functionality
    initSocialShare();
    function initSocialShare() {
        var currentUrl = window.location.href;
        var productTitle = $('meta[property="og:title"]').attr('content') || document.title;
        var productImage = $('meta[property="og:image"]').attr('content') || '';
        var shareText = productTitle + ' - ' + currentUrl;
        var isMobile = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
        
        // Kiểm tra Web Share API (cho mobile)
        var hasWebShare = navigator.share && isMobile;
        
        // Facebook Share
        $('.share-facebook').on('click', function(e) {
            e.preventDefault();
            
            if (hasWebShare) {
                navigator.share({
                    title: productTitle,
                    text: productTitle,
                    url: currentUrl
                }).catch(function(err) {
                    console.log('Error sharing:', err);
                    // Fallback to direct URL
                    shareToFacebook();
                });
            } else {
                shareToFacebook();
            }
        });
        
        function shareToFacebook() {
            // Facebook với quote và hashtag để tự động điền
            var shareUrl = 'https://www.facebook.com/sharer/sharer.php?u=' + encodeURIComponent(currentUrl) + 
                        '&quote=' + encodeURIComponent(productTitle) +
                        '&hashtag=' + encodeURIComponent('#Share');
            
            if (isMobile) {
                // Trên mobile, dùng location.href để mở trực tiếp app
                window.location.href = shareUrl;
            } else {
                // Trên desktop, mở popup
                window.open(shareUrl, '_blank', 'width=600,height=400');
            }
        }
        
        // Zalo Share
        $('.share-zalo').on('click', function(e) {
            e.preventDefault();
            
            if (hasWebShare) {
                navigator.share({
                    title: productTitle,
                    text: productTitle,
                    url: currentUrl
                }).catch(function(err) {
                    console.log('Error sharing:', err);
                    shareToZalo();
                });
            } else {
                shareToZalo();
            }
        });
        
        function shareToZalo() {
            if (isMobile) {
                // Trên mobile iOS/Android, dùng URL scheme để mở Zalo app
                // Format: zalo://share?url=...&title=...
                var zaloAppUrl = 'zalo://share?url=' + encodeURIComponent(currentUrl) + '&title=' + encodeURIComponent(productTitle);
                
                // Tạo link ẩn để mở app
                var link = document.createElement('a');
                link.href = zaloAppUrl;
                link.style.display = 'none';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
                
                // Fallback: nếu không mở được app, chuyển sang web sau 1 giây
                setTimeout(function() {
                    var zaloWebUrl = 'https://zalo.me/share?url=' + encodeURIComponent(currentUrl) + '&title=' + encodeURIComponent(productTitle);
                    window.location.href = zaloWebUrl;
                }, 1000);
            } else {
                // Desktop: mở web Zalo
                var shareUrl = 'https://zalo.me/share?url=' + encodeURIComponent(currentUrl) + '&title=' + encodeURIComponent(productTitle);
                window.open(shareUrl, '_blank', 'width=600,height=400');
            }
        }
        
        // TikTok Share
        $('.share-tiktok').on('click', function(e) {
            e.preventDefault();
            if (hasWebShare) {
                navigator.share({
                    title: productTitle,
                    text: productTitle,
                    url: currentUrl
                }).catch(function(err) {
                    copyToClipboard(currentUrl);
                    alert('Đã sao chép link! Bạn có thể dán vào TikTok để chia sẻ.');
                });
            } else {
                copyToClipboard(currentUrl);
                alert('Đã sao chép link! Bạn có thể dán vào TikTok để chia sẻ.');
            }
        });
        
        // Copy Link
        $('.share-copy').on('click', function(e) {
            e.preventDefault();
            if (copyToClipboard(currentUrl)) {
                var $btn = $(this);
                var originalText = $btn.html();
                $btn.addClass('copied');
                $btn.html('<i class="fas fa-check"></i> <span class="hidden-mobile">Đã sao chép!</span>');
                
                setTimeout(function() {
                    $btn.removeClass('copied');
                    $btn.html(originalText);
                }, 2000);
            } else {
                alert('Không thể sao chép link. Vui lòng sao chép thủ công: ' + currentUrl);
            }
        });
    }
});
// Helper function to copy to clipboard
function copyToClipboard(text) {
    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(text).then(function() {
            return true;
        }).catch(function() {
            return fallbackCopyToClipboard(text);
        });
        return true;
    } else {
        return fallbackCopyToClipboard(text);
    }
}

// Fallback for older browsers
function fallbackCopyToClipboard(text) {
    var textArea = document.createElement('textarea');
    textArea.value = text;
    textArea.style.position = 'fixed';
    textArea.style.left = '-999999px';
    textArea.style.top = '-999999px';
    document.body.appendChild(textArea);
    textArea.focus();
    textArea.select();
    
    try {
        var successful = document.execCommand('copy');
        document.body.removeChild(textArea);
        return successful;
    } catch (err) {
        document.body.removeChild(textArea);
        return false;
    }
}

function addCommas(nStr) {
    nStr += '';
    x = nStr.split('.');
    x1 = x[0];
    x2 = x.length > 1 ? '.' + x[1] : '';
    var rgx = /(\d+)(\d{3})/;
    while (rgx.test(x1)) {
        x1 = x1.replace(rgx, '$1' + ',' + '$2');
    }
    return x1 + x2;
}
// $( function() {
//     $('.number').number( true, 0 );
// });
function calcTop(item){
    var topB = $(item).offset();
    return scrollbn = topB.top - 50;
}

function delay(callback, ms) {
    var timer = 0;
    return function() {
    var context = this, args = arguments;
    clearTimeout(timer);
    timer = setTimeout(function () {
        callback.apply(context, args);
    }, ms || 0);
    };
}