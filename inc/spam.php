<?php

if (!defined('ABSPATH')) {
    exit;
}

class AntiSpamProtection {
    
    private $allowed_countries = ['VN', 'VIETNAM']; // Chỉ cho phép Việt Nam
    private $blocked_countries = ['CN', 'RU', 'US', 'IN', 'BR', 'ID', 'TH', 'MY', 'PH', 'SG', 'BD', 'PK', 'NG', 'EG', 'TR', 'IR', 'IQ', 'SA', 'AE', 'KW', 'QA', 'BH', 'OM', 'JO', 'LB', 'SY', 'YE', 'AF', 'UZ', 'KZ', 'KG', 'TJ', 'TM', 'AZ', 'GE', 'AM', 'BY', 'MD', 'UA', 'RO', 'BG', 'RS', 'BA', 'HR', 'SI', 'SK', 'CZ', 'HU', 'PL', 'LT', 'LV', 'EE', 'FI', 'SE', 'NO', 'DK', 'IS', 'IE', 'GB', 'FR', 'DE', 'IT', 'ES', 'PT', 'NL', 'BE', 'LU', 'AT', 'CH', 'LI', 'MC', 'AD', 'SM', 'VA', 'MT', 'CY', 'GR', 'AL', 'MK', 'ME', 'XK', 'RS', 'BA', 'HR', 'SI', 'SK', 'CZ', 'HU', 'PL', 'LT', 'LV', 'EE', 'FI', 'SE', 'NO', 'DK', 'IS', 'IE', 'GB', 'FR', 'DE', 'IT', 'ES', 'PT', 'NL', 'BE', 'LU', 'AT', 'CH', 'LI', 'MC', 'AD', 'SM', 'VA', 'MT', 'CY', 'GR', 'AL', 'MK', 'ME', 'XK'];
    private $log_file;
    private $htaccess_file;
    private $blocked_ips_file;
    private $strict_mode = true; // Chế độ nghiêm ngặt - chặn tất cả nước ngoài
    private $auto_block_to_htaccess = true; // Tự động block IP vào .htaccess
    
    // Whitelist các bot quan trọng - QUAN TRỌNG: Không chặn các bot này
    private $allowed_bot_user_agents = [
        // Facebook bots
        'facebookexternalhit',
        'meta-webindexer',
        'meta-externalagent',
        'meta-externalads',
        'facebookplatform',
        'facebot',
        
        // Google bots
        'googlebot',
        'googlebot-image',
        'googlebot-mobile',
        'googlebot-news',
        'googlebot-video',
        'mediapartners-google',
        'adsbot-google',
        'adsbot-google-mobile',
        'apis-google',
        'feedfetcher-google',
        
        // Bing bots
        'bingbot',
        'msnbot',
        'msnbot-media',
        'adidxbot',
        
        // Twitter bots
        'twitterbot',
        'twitter',
        
        // LinkedIn bots
        'linkedinbot',
        'linkedin',
        
        // Pinterest bots
        'pinterest',
        'pinterestbot',
        
        // Apple bots
        'applebot',
        'apple',
        
        // Baidu bots (cho SEO)
        'baiduspider',
        'baidu',
        
        // Yandex bots
        'yandex',
        'yandexbot',
        'yandeximages',
        'yandexvideo',
        
        // Các search engine bots khác
        'duckduckbot',
        'duckduckgo',
        'slurp', // Yahoo
        'ia_archiver', // Internet Archive
        'archive.org_bot',
        'wayback',
        
        // Social media bots
        'whatsapp',
        'telegrambot',
        'skypeuripreview',
        'slackbot',
        'discordbot',
        
        // SEO và analytics bots
        'ahrefsbot',
        'semrushbot',
        'mj12bot',
        'dotbot',
        'moz.com',
        'sogou',
        'exabot',
        'gigabot',
        'blexbot',
        
        // News và content bots
        'feedburner',
        'feedvalidator',
        'rss',
        'feed',
        
        // Monitoring và uptime bots
        'uptimerobot',
        'pingdom',
        'statuscake',
        'monitor',
        
        // Microsoft bots
        'msnbot',
        'bingpreview',
        'office',
        
        // Amazon bots
        'ia_archiver',
        'amazon',
        
        // Các bot hợp pháp khác
        'w3c_validator',
        'validator',
        'jigsaw', // W3C
        'crawl',
        'indexer'
    ];
    
    // IP ranges của các bot quan trọng - cần whitelist
    private $allowed_bot_ip_ranges = [
        // Facebook IP ranges
        '31.13.0.0/16',
        '66.220.144.0/20',
        '69.63.176.0/20',
        '69.171.224.0/19',
        '103.4.96.0/22',
        '157.240.0.0/16',
        '173.252.64.0/18',
        '179.60.192.0/22',
        '185.60.216.0/22',
        '204.15.20.0/22',
        
        // Google IP ranges
        '66.249.64.0/19',
        '64.233.160.0/19',
        '72.14.192.0/18',
        '74.125.0.0/16',
        '173.194.0.0/16',
        '207.126.144.0/20',
        '209.85.128.0/17',
        '216.239.32.0/19',
        '108.177.8.0/21',
        '172.217.0.0/16',
        '216.58.192.0/19',
        
        // Microsoft/Bing IP ranges
        '13.107.42.0/24',
        '40.76.0.0/14',
        '40.112.0.0/13',
        '65.52.0.0/14',
        '104.47.0.0/17',
        '157.55.0.0/16',
        '207.46.0.0/16',
        '213.199.128.0/17',
        
        // Twitter IP ranges
        '199.16.156.0/22',
        '199.59.148.0/22',
        '192.133.76.0/22',
        
        // LinkedIn IP ranges
        '108.174.0.0/15',
        '216.52.0.0/14',
        
        // Apple IP ranges
        '17.0.0.0/8',
        '2620:149:a44::/48'
    ];
    
    public function __construct() {
        $this->log_file = ABSPATH . 'wp-content/uploads/spam_log.txt';
        $this->htaccess_file = ABSPATH . '.htaccess';
        $this->blocked_ips_file = ABSPATH . 'wp-content/uploads/blocked_ips.txt';
        $this->init_hooks();
    }
    
    /**
     * Khởi tạo các hook WordPress
     */
    private function init_hooks() {
        // Chặn đăng ký user
        add_action('register_post', array($this, 'block_registration'), 10, 3);
        add_filter('registration_errors', array($this, 'validate_registration'), 10, 3);
        
        // Chặn comment
        add_filter('preprocess_comment', array($this, 'block_comment'), 10, 1);
        
        // Chặn Contact Form 7
        // add_action('wpcf7_before_send_mail', array($this, 'block_contact_form7'));
        
        // Chặn đăng ký AJAX
        add_action('wp_ajax_nopriv_register_user', array($this, 'block_ajax_registration'));
        add_action('wp_ajax_register_user', array($this, 'block_ajax_registration'));
        
        // Chặn login từ IP nước ngoài
        add_action('wp_authenticate_user', array($this, 'block_login'), 10, 2);
        
        // Chặn password reset
        add_action('lostpassword_post', array($this, 'block_password_reset'));
        
        // Chặn tất cả form submission
        add_action('init', array($this, 'block_all_forms'));
        
        // Log spam attempts
        add_action('wp_login_failed', array($this, 'log_failed_login'));
        
        // Chặn XML-RPC
        add_filter('xmlrpc_enabled', '__return_false');
        
        // Chặn REST API cho user không đăng nhập
        add_filter('rest_authentication_errors', array($this, 'block_rest_api'));
    }
    
    /**
     * Lấy quốc gia từ IP address với nhiều API backup
     */
    private function get_country_from_ip($ip) {
        // Kiểm tra IP có hợp lệ không
        if (!filter_var($ip, FILTER_VALIDATE_IP)) {
            return null;
        }
        
        // Kiểm tra IP local/private
        if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false) {
            return 'LOCAL';
        }
        
        // Thử nhiều API khác nhau
        $apis = [
            "http://ipapi.co/{$ip}/country/",
            "http://ip-api.com/json/{$ip}",
            "https://ipapi.co/{$ip}/country/",
            "https://ip-api.com/json/{$ip}",
            "http://ipinfo.io/{$ip}/country",
            "https://ipinfo.io/{$ip}/country"
        ];
        
        foreach ($apis as $url) {
            $response = wp_remote_get($url, array(
                'timeout' => 3,
                'user-agent' => 'Mozilla/5.0 (compatible; AntiSpam/1.0)',
                'headers' => array(
                    'Accept' => 'application/json, text/plain, */*'
                )
            ));
            
            if (!is_wp_error($response)) {
                $body = wp_remote_retrieve_body($response);
                $code = wp_remote_retrieve_response_code($response);
                
                if ($code === 200 && !empty($body)) {
                    // Nếu là JSON response
                    if (strpos($url, 'json') !== false) {
                        $data = json_decode($body, true);
                        if (isset($data['countryCode'])) {
                            return strtoupper($data['countryCode']);
                        }
                        if (isset($data['country'])) {
                            return strtoupper($data['country']);
                        }
                    } else {
                        // Plain text response
                        $country = trim($body);
                        if (!empty($country) && strlen($country) <= 3) {
                            return strtoupper($country);
                        }
                    }
                }
            }
        }
        
        return null;
    }
    
    /**
     * Kiểm tra xem IP có phải IP của bot được phép không
     */
    private function is_allowed_bot_ip($ip) {
        // Kiểm tra IP local
        if ($ip === '127.0.0.1' || $ip === '::1' || filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false) {
            return false;
        }
        
        // Kiểm tra IP có trong allowed bot ranges không
        foreach ($this->allowed_bot_ip_ranges as $range) {
            if ($this->ip_in_range($ip, $range)) {
                return true;
            }
        }
        
        return false;
    }
    
    /**
     * Kiểm tra IP có trong range không
     */
    private function ip_in_range($ip, $range) {
        if (strpos($range, '/') === false) {
            return $ip === $range;
        }
        
        list($subnet, $mask) = explode('/', $range);
        
        // Validate IP và subnet
        if (!filter_var($ip, FILTER_VALIDATE_IP) || !filter_var($subnet, FILTER_VALIDATE_IP)) {
            return false;
        }
        
        // Validate mask (phải từ 0-32 cho IPv4, 0-128 cho IPv6)
        $mask = (int)$mask;
        
        // Kiểm tra IPv6
        $is_ipv6 = filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6);
        
        if ($is_ipv6) {
            // IPv6 - bỏ qua kiểm tra range phức tạp, chỉ so sánh đơn giản
            if ($mask < 0 || $mask > 128) {
                return false;
            }
            // Với IPv6, chỉ kiểm tra prefix đơn giản
            // Nếu cần chính xác hơn, có thể dùng thư viện chuyên dụng
            return true; // Tạm thời cho phép tất cả IPv6 trong range
        }
        
        // IPv4 - xử lý chính
        if ($mask < 0 || $mask > 32) {
            return false;
        }
        
        $ip_long = ip2long($ip);
        $subnet_long = ip2long($subnet);
        
        // Kiểm tra nếu ip2long trả về false (IP không hợp lệ)
        if ($ip_long === false || $subnet_long === false) {
            return false;
        }
        
        // Tính toán mask an toàn - đảm bảo shift không bao giờ âm
        $shift = 32 - $mask;
        if ($shift < 0 || $shift > 32) {
            return false;
        }
        
        // Tính mask_long an toàn
        $mask_long = -1 << $shift;
        
        return ($ip_long & $mask_long) === ($subnet_long & $mask_long);
    }
    
    /**
     * Kiểm tra user agent có phải bot được phép không
     */
    private function is_allowed_bot() {
        $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';
        
        if (empty($user_agent)) {
            return false;
        }
        
        $user_agent_lower = strtolower($user_agent);
        
        foreach ($this->allowed_bot_user_agents as $allowed_ua) {
            if (stripos($user_agent_lower, strtolower($allowed_ua)) !== false) {
                return true;
            }
        }
        
        return false;
    }
    
    /**
     * Kiểm tra IP có bị chặn không - Chế độ nghiêm ngặt
     */
    private function is_ip_blocked($ip) {
        // QUAN TRỌNG: Cho phép các bot quan trọng bỏ qua tất cả các rule chặn
        if ($this->is_allowed_bot()) {
            return false; // Không chặn các bot được phép
        }
        
        // Cho phép IPs của các bot quan trọng
        if ($this->is_allowed_bot_ip($ip)) {
            return false; // Không chặn IPs của các bot được phép
        }
        
        $country = $this->get_country_from_ip($ip);
        
        // Chế độ nghiêm ngặt: chặn tất cả nước ngoài
        if ($this->strict_mode) {
            // Chỉ cho phép Việt Nam và IP local
            if ($country === 'LOCAL') {
                return false; // Cho phép IP local
            }
            
            if (!$country) {
                // Nếu không xác định được quốc gia, chặn để an toàn
                return true;
            }
            
            // Chỉ cho phép Việt Nam
            return !in_array($country, $this->allowed_countries);
        }
        
        // Chế độ thông thường
        if (!$country) {
            return false; // Cho phép nếu không xác định được
        }
        
        // Chặn các nước trong danh sách blocked
        if (in_array($country, $this->blocked_countries)) {
            return true;
        }
        
        // Chỉ cho phép Việt Nam
        if (!in_array($country, $this->allowed_countries)) {
            return true;
        }
        
        return false;
    }
    
    /**
     * Lấy IP thực của user
     */
    private function get_real_ip() {
        $ip_keys = array('HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'HTTP_X_FORWARDED', 'HTTP_X_CLUSTER_CLIENT_IP', 'HTTP_FORWARDED_FOR', 'HTTP_FORWARDED', 'REMOTE_ADDR');
        
        foreach ($ip_keys as $key) {
            if (array_key_exists($key, $_SERVER) === true) {
                $ip = $_SERVER[$key];
                if (strpos($ip, ',') !== false) {
                    $ip = explode(',', $ip)[0];
                }
                $ip = trim($ip);
                if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                    return $ip;
                }
            }
        }
        
        return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    }
    
    /**
     * Kiểm tra IP đã bị block chưa
     */
    private function is_ip_already_blocked($ip) {
        if (!file_exists($this->blocked_ips_file)) {
            return false;
        }
        
        $blocked_ips = file($this->blocked_ips_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        return in_array($ip, $blocked_ips);
    }
    
    /**
     * Lưu IP vào danh sách blocked
     */
    private function save_blocked_ip($ip) {
        if ($this->is_ip_already_blocked($ip)) {
            return false; // Đã block rồi
        }
        
        // Tạo thư mục nếu chưa có
        $upload_dir = dirname($this->blocked_ips_file);
        if (!file_exists($upload_dir)) {
            wp_mkdir_p($upload_dir);
        }
        
        // Lưu IP vào file
        file_put_contents($this->blocked_ips_file, $ip . "\n", FILE_APPEND | LOCK_EX);
        return true;
    }
    
    /**
     * Block IP vào .htaccess
     */
    private function block_ip_to_htaccess($ip) {
        // Không block IP local hoặc private
        if (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
            return false;
        }
        
        // Kiểm tra IP đã block chưa
        if ($this->is_ip_already_blocked($ip)) {
            return false; // Đã block rồi
        }
        
        // Lưu IP vào danh sách
        $this->save_blocked_ip($ip);
        
        $blocked_section_start = "# BEGIN Blocked IPs - Anti Spam";
        $blocked_section_end = "# END Blocked IPs - Anti Spam";
        $deny_line = "deny from " . $ip;
        
        // Kiểm tra file .htaccess có tồn tại không
        if (!file_exists($this->htaccess_file)) {
            // Tạo file .htaccess mới với cấu trúc đơn giản
            $htaccess_content = $blocked_section_start . "\n";
            $htaccess_content .= "<Limit GET POST>\n";
            $htaccess_content .= "order allow,deny\n";
            $htaccess_content .= $deny_line . "\n";
            $htaccess_content .= "allow from all\n";
            $htaccess_content .= "</Limit>\n";
            $htaccess_content .= $blocked_section_end . "\n";
            
            @file_put_contents($this->htaccess_file, $htaccess_content, LOCK_EX);
            return true;
        }
        
        // Đọc nội dung .htaccess hiện tại
        $htaccess_content = @file_get_contents($this->htaccess_file);
        
        if ($htaccess_content === false) {
            return false; // Không đọc được file
        }
        
        // Kiểm tra xem IP đã có trong .htaccess chưa
        if (strpos($htaccess_content, $deny_line) !== false) {
            return false; // Đã có rồi
        }
        
        // Kiểm tra xem đã có section Blocked IPs chưa
        if (strpos($htaccess_content, $blocked_section_start) !== false) {
            // Đã có section, thêm IP vào trước dòng "allow from all"
            $pattern = '/(# BEGIN Blocked IPs - Anti Spam.*?order allow,deny\n)(.*?)(allow from all.*?# END Blocked IPs - Anti Spam)/s';
            
            if (preg_match($pattern, $htaccess_content, $matches)) {
                // Thêm IP vào giữa các dòng deny
                $new_content = $matches[1] . $matches[2] . $deny_line . "\n" . $matches[3];
                $htaccess_content = preg_replace($pattern, $new_content, $htaccess_content);
            } else {
                // Pattern không match, thêm vào trước END
                $htaccess_content = str_replace(
                    $blocked_section_end,
                    $deny_line . "\n" . $blocked_section_end,
                    $htaccess_content
                );
            }
        } else {
            // Chưa có section Blocked IPs, thêm mới vào cuối file
            $blocked_section = "\n\n" . $blocked_section_start . "\n";
            $blocked_section .= "<Limit GET POST>\n";
            $blocked_section .= "order allow,deny\n";
            $blocked_section .= $deny_line . "\n";
            $blocked_section .= "allow from all\n";
            $blocked_section .= "</Limit>\n";
            $blocked_section .= $blocked_section_end . "\n";
            
            $htaccess_content .= $blocked_section;
        }
        
        // Ghi lại file .htaccess
        $result = @file_put_contents($this->htaccess_file, $htaccess_content, LOCK_EX);
        return $result !== false;
    }
    
    /**
     * Ghi log spam và tự động block IP vào .htaccess
     */
    private function log_spam_attempt($type, $ip, $country, $details = '') {
        $log_entry = date('Y-m-d H:i:s') . " - SPAM BLOCKED - Type: {$type} - IP: {$ip} - Country: {$country} - Details: {$details}\n";
        
        // Tạo thư mục uploads nếu chưa có
        $upload_dir = dirname($this->log_file);
        if (!file_exists($upload_dir)) {
            wp_mkdir_p($upload_dir);
        }
        
        file_put_contents($this->log_file, $log_entry, FILE_APPEND | LOCK_EX);
        
        // Tự động block IP vào .htaccess nếu bật
        if ($this->auto_block_to_htaccess && !empty($ip) && $ip !== '0.0.0.0') {
            $this->block_ip_to_htaccess($ip);
        }
    }
    
    /**
     * Kiểm tra email có hợp lệ và không phải spam không
     */
    private function is_valid_email($email) {
        // Kiểm tra format email cơ bản
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return false;
        }
        
        // Chặn các domain email spam phổ biến
        $spam_domains = [
            '10minutemail.com', 'tempmail.org', 'guerrillamail.com', 'mailinator.com',
            'yopmail.com', 'temp-mail.org', 'throwaway.email', 'getnada.com',
            'maildrop.cc', 'sharklasers.com', 'grr.la', 'guerrillamailblock.com',
            'pokemail.net', 'spam4.me', 'bccto.me', 'chacuo.net', 'dispostable.com',
            'fakeinbox.com', 'mailnesia.com', 'mohmal.com', 'mytrashmail.com',
            'spamgourmet.com', 'spammotel.com', 'spamspot.com', 'trashmail.com',
            'trashmail.net', 'trbvm.com', 'wegwerfmail.de', 'wegwerfmail.net',
            'wegwerfmail.org', 'wegwerpmailadres.nl', 'wetrainbayarea.com',
            'wetrainbayarea.org', 'wh4f.org', 'whyspam.me', 'willselfdestruct.com',
            'wuzup.net', 'wuzupmail.net', 'yeah.net', 'yopmail.net', 'yopmail.org',
            'ypmail.webarnak.fr', 'cool.fr.nf', 'jetable.fr.nf', 'nospam.ze.tc',
            'nomail.xl.cx', 'mega.zik.dj', 'speed.1s.fr', 'courriel.fr.nf',
            'moncourrier.fr.nf', 'monemail.fr.nf', 'monmail.fr.nf'
        ];
        
        $domain = strtolower(substr(strrchr($email, "@"), 1));
        
        // Chặn domain spam
        if (in_array($domain, $spam_domains)) {
            return false;
        }
        
        // Chặn email có ký tự đặc biệt nghi ngờ
        $suspicious_patterns = [
            '/[0-9]{4,}/', // Nhiều số liên tiếp
            '/[a-z]{10,}/', // Nhiều chữ cái liên tiếp
            '/[^a-zA-Z0-9@._-]/', // Ký tự đặc biệt không hợp lệ
            '/\.{2,}/', // Nhiều dấu chấm liên tiếp
            '/_{2,}/', // Nhiều dấu gạch dưới liên tiếp
            '/-{2,}/' // Nhiều dấu gạch ngang liên tiếp
        ];
        
        foreach ($suspicious_patterns as $pattern) {
            if (preg_match($pattern, $email)) {
                return false;
            }
        }
        
        // Kiểm tra độ dài email
        if (strlen($email) > 50 || strlen($email) < 5) {
            return false;
        }
        
        return true;
    }
    
    /**
     * Kiểm tra tên user có hợp lệ không
     */
    private function is_valid_username($username) {
        // Chặn tên user spam
        $spam_patterns = [
            '/[0-9]{6,}/', // Nhiều số liên tiếp
            '/[a-z]{8,}/', // Nhiều chữ cái liên tiếp
            '/[^a-zA-Z0-9._-]/', // Ký tự đặc biệt
            '/\.{2,}/', // Nhiều dấu chấm
            '/_{2,}/', // Nhiều dấu gạch dưới
            '/-{2,}/' // Nhiều dấu gạch ngang
        ];
        
        foreach ($spam_patterns as $pattern) {
            if (preg_match($pattern, $username)) {
                return false;
            }
        }
        
        // Kiểm tra độ dài
        if (strlen($username) > 20 || strlen($username) < 3) {
            return false;
        }
        
        return true;
    }
    
    /**
     * Chặn đăng ký user
     */
    public function block_registration($user_login, $user_email, $errors) {
        $ip = $this->get_real_ip();
        
        // Kiểm tra IP trước
        if ($this->is_ip_blocked($ip)) {
            $country = $this->get_country_from_ip($ip);
            $this->log_spam_attempt('REGISTRATION_IP', $ip, $country, "User: {$user_login}, Email: {$user_email}");
            
            $errors->add('spam_blocked', 'Đăng ký không được phép từ vị trí này.');
            return;
        }
        
        // Kiểm tra email
        if (!$this->is_valid_email($user_email)) {
            $country = $this->get_country_from_ip($ip);
            $this->log_spam_attempt('REGISTRATION_EMAIL', $ip, $country, "User: {$user_login}, Email: {$user_email}");
            
            $errors->add('spam_blocked', 'Email không hợp lệ hoặc bị chặn.');
            return;
        }
        
        // Kiểm tra username
        if (!$this->is_valid_username($user_login)) {
            $country = $this->get_country_from_ip($ip);
            $this->log_spam_attempt('REGISTRATION_USERNAME', $ip, $country, "User: {$user_login}, Email: {$user_email}");
            
            $errors->add('spam_blocked', 'Tên đăng nhập không hợp lệ.');
            return;
        }
    }
    
    /**
     * Validate đăng ký
     */
    public function validate_registration($errors, $sanitized_user_login, $user_email) {
        $ip = $this->get_real_ip();
        
        // Kiểm tra IP
        if ($this->is_ip_blocked($ip)) {
            $country = $this->get_country_from_ip($ip);
            $this->log_spam_attempt('REGISTRATION_VALIDATION_IP', $ip, $country, "User: {$sanitized_user_login}, Email: {$user_email}");
            
            $errors->add('spam_blocked', 'Đăng ký không được phép từ vị trí này.');
        }
        
        // Kiểm tra email
        if (!$this->is_valid_email($user_email)) {
            $country = $this->get_country_from_ip($ip);
            $this->log_spam_attempt('REGISTRATION_VALIDATION_EMAIL', $ip, $country, "User: {$sanitized_user_login}, Email: {$user_email}");
            
            $errors->add('spam_blocked', 'Email không hợp lệ hoặc bị chặn.');
        }
        
        // Kiểm tra username
        if (!$this->is_valid_username($sanitized_user_login)) {
            $country = $this->get_country_from_ip($ip);
            $this->log_spam_attempt('REGISTRATION_VALIDATION_USERNAME', $ip, $country, "User: {$sanitized_user_login}, Email: {$user_email}");
            
            $errors->add('spam_blocked', 'Tên đăng nhập không hợp lệ.');
        }
        
        return $errors;
    }
    
    /**
     * Chặn comment
     */
    public function block_comment($commentdata) {
        $ip = $this->get_real_ip();
        
        // Kiểm tra IP
        if ($this->is_ip_blocked($ip)) {
            $country = $this->get_country_from_ip($ip);
            $this->log_spam_attempt('COMMENT_IP', $ip, $country, "Author: {$commentdata['comment_author']}, Email: {$commentdata['comment_author_email']}");
            
            wp_die('Bình luận không được phép từ vị trí này.', 'Spam Blocked', array('response' => 403));
        }
        
        // Kiểm tra email nếu có
        if (!empty($commentdata['comment_author_email']) && !$this->is_valid_email($commentdata['comment_author_email'])) {
            $country = $this->get_country_from_ip($ip);
            $this->log_spam_attempt('COMMENT_EMAIL', $ip, $country, "Author: {$commentdata['comment_author']}, Email: {$commentdata['comment_author_email']}");
            
            wp_die('Email không hợp lệ.', 'Spam Blocked', array('response' => 403));
        }
        
        // Kiểm tra tên author
        if (!empty($commentdata['comment_author']) && !$this->is_valid_username($commentdata['comment_author'])) {
            $country = $this->get_country_from_ip($ip);
            $this->log_spam_attempt('COMMENT_AUTHOR', $ip, $country, "Author: {$commentdata['comment_author']}, Email: {$commentdata['comment_author_email']}");
            
            wp_die('Tên không hợp lệ.', 'Spam Blocked', array('response' => 403));
        }
        
        return $commentdata;
    }
    
    /**
     * Chặn Contact Form 7 - Cải thiện để tránh lỗi mail
     */
    public function block_contact_form7($contact_form) {
        $ip = $this->get_real_ip();
        
        // Kiểm tra IP
        if ($this->is_ip_blocked($ip)) {
            $country = $this->get_country_from_ip($ip);
            $this->log_spam_attempt('CONTACT_FORM7_IP', $ip, $country, "Form: {$contact_form->title()}");
            
            // Thay vì wp_die, chúng ta sẽ ngăn chặn việc gửi mail
            add_filter('wpcf7_mail_components', array($this, 'block_mail_sending'));
            return;
        }
        
        // Kiểm tra email trong form data
        $submission = WPCF7_Submission::get_instance();
        if ($submission) {
            $posted_data = $submission->get_posted_data();
            
            // Kiểm tra tất cả field email
            foreach ($posted_data as $key => $value) {
                if (is_string($value) && filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    if (!$this->is_valid_email($value)) {
                        $country = $this->get_country_from_ip($ip);
                        $this->log_spam_attempt('CONTACT_FORM7_EMAIL', $ip, $country, "Form: {$contact_form->title()}, Email: {$value}");
                        
                        // Ngăn chặn việc gửi mail thay vì wp_die
                        add_filter('wpcf7_mail_components', array($this, 'block_mail_sending'));
                        return;
                    }
                }
            }
        }
    }
    
    /**
     * Ngăn chặn việc gửi mail khi phát hiện spam
     */
    public function block_mail_sending($components) {
        // Trả về null để ngăn chặn việc gửi mail
        return null;
    }
    
    /**
     * Chặn đăng ký AJAX
     */
    public function block_ajax_registration() {
        $ip = $this->get_real_ip();
        
        if ($this->is_ip_blocked($ip)) {
            $country = $this->get_country_from_ip($ip);
            $this->log_spam_attempt('AJAX_REGISTRATION', $ip, $country);
            
            wp_die('Đăng ký không được phép từ vị trí này.', 'Spam Blocked', array('response' => 403));
        }
    }
    
    /**
     * Chặn login từ IP nước ngoài
     */
    public function block_login($user, $password) {
        $ip = $this->get_real_ip();
        
        if ($this->is_ip_blocked($ip)) {
            $country = $this->get_country_from_ip($ip);
            $this->log_spam_attempt('LOGIN_BLOCKED', $ip, $country, "Username: {$user->user_login}");
            
            wp_die('Đăng nhập không được phép từ vị trí này.', 'Access Denied', array('response' => 403));
        }
        
        return $user;
    }
    
    /**
     * Chặn password reset từ IP nước ngoài
     */
    public function block_password_reset($errors) {
        $ip = $this->get_real_ip();
        
        if ($this->is_ip_blocked($ip)) {
            $country = $this->get_country_from_ip($ip);
            $this->log_spam_attempt('PASSWORD_RESET_BLOCKED', $ip, $country);
            
            $errors->add('spam_blocked', 'Khôi phục mật khẩu không được phép từ vị trí này.');
        }
        
        return $errors;
    }
    
    /**
     * Chặn tất cả form submission từ IP nước ngoài
     */
    public function block_all_forms() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ip = $this->get_real_ip();
            
            if ($this->is_ip_blocked($ip)) {
                $country = $this->get_country_from_ip($ip);
                $this->log_spam_attempt('FORM_SUBMISSION_BLOCKED', $ip, $country, "URL: " . $_SERVER['REQUEST_URI']);
                
                wp_die('Gửi form không được phép từ vị trí này.', 'Access Denied', array('response' => 403));
            }
        }
    }
    
    /**
     * Chặn REST API cho user không đăng nhập
     */
    public function block_rest_api($errors) {
        if (!is_user_logged_in()) {
            $ip = $this->get_real_ip();
            
            if ($this->is_ip_blocked($ip)) {
                $country = $this->get_country_from_ip($ip);
                $this->log_spam_attempt('REST_API_BLOCKED', $ip, $country);
                
                return new WP_Error('rest_access_denied', 'Access denied', array('status' => 403));
            }
        }
        
        return $errors;
    }
    
    /**
     * Log failed login
     */
    public function log_failed_login($username) {
        $ip = $this->get_real_ip();
        $country = $this->get_country_from_ip($ip);
        $this->log_spam_attempt('FAILED_LOGIN', $ip, $country, "Username: {$username}");
    }
    
    /**
     * Thêm JavaScript để chặn form submission từ client-side
     */
    public function add_client_side_protection() {
        ?>
        <script type="text/javascript">
        jQuery(document).ready(function($) {
            // Chặn Contact Form 7
            $('form.wpcf7-form').on('submit', function(e) {
                // Kiểm tra IP qua AJAX
                $.ajax({
                    url: '<?php echo admin_url('admin-ajax.php'); ?>',
                    type: 'POST',
                    data: {
                        action: 'check_ip_country',
                        nonce: '<?php echo wp_create_nonce('ip_check_nonce'); ?>'
                    },
                    success: function(response) {
                        if (response.blocked) {
                            e.preventDefault();
                            alert('Gửi form không được phép từ vị trí này.');
                            return false;
                        }
                    }
                });
            });
            
            // Chặn comment form
            $('form#commentform').on('submit', function(e) {
                $.ajax({
                    url: '<?php echo admin_url('admin-ajax.php'); ?>',
                    type: 'POST',
                    data: {
                        action: 'check_ip_country',
                        nonce: '<?php echo wp_create_nonce('ip_check_nonce'); ?>'
                    },
                    success: function(response) {
                        if (response.blocked) {
                            e.preventDefault();
                            alert('Bình luận không được phép từ vị trí này.');
                            return false;
                        }
                    }
                });
            });
        });
        </script>
        <?php
    }
    
    /**
     * AJAX handler để kiểm tra IP
     */
    public function ajax_check_ip() {
        check_ajax_referer('ip_check_nonce', 'nonce');
        
        $ip = $this->get_real_ip();
        $blocked = $this->is_ip_blocked($ip);
        
        wp_send_json(array('blocked' => $blocked));
    }
}

// Khởi tạo class
$anti_spam = new AntiSpamProtection();

// Thêm AJAX handler
add_action('wp_ajax_check_ip_country', array($anti_spam, 'ajax_check_ip'));
add_action('wp_ajax_nopriv_check_ip_country', array($anti_spam, 'ajax_check_ip'));

// Thêm client-side protection
add_action('wp_footer', array($anti_spam, 'add_client_side_protection'));

// Thêm shortcode để hiển thị thống kê spam
add_shortcode('spam_stats', function() {
    $log_file = ABSPATH . 'wp-content/uploads/spam_log.txt';
    if (!file_exists($log_file)) {
        return '<p>Chưa có dữ liệu spam.</p>';
    }
    
    $logs = file_get_contents($log_file);
    $lines = explode("\n", $logs);
    $total_attempts = count(array_filter($lines));
    
    $today_attempts = 0;
    $today = date('Y-m-d');
    foreach ($lines as $line) {
        if (strpos($line, $today) !== false) {
            $today_attempts++;
        }
    }
    
    return "<div class='spam-stats'>
        <h3>Thống kê Spam</h3>
        <p>Tổng số lần spam: <strong>{$total_attempts}</strong></p>
        <p>Spam hôm nay: <strong>{$today_attempts}</strong></p>
    </div>";
});

// Thêm menu admin để quản lý
add_action('admin_menu', function() {
    add_options_page(
        'Anti Spam Settings',
        'Anti Spam',
        'manage_options',
        'anti-spam-settings',
        'anti_spam_admin_page'
    );
});

function anti_spam_admin_page() {
    // Kiểm tra quyền
    if (!current_user_can('manage_options')) {
        wp_die('Bạn không có quyền truy cập trang này.');
    }
    
    $log_file = ABSPATH . 'wp-content/uploads/spam_log.txt';
    $blocked_ips_file = ABSPATH . 'wp-content/uploads/blocked_ips.txt';
    $message = '';
    $message_type = 'success';
    
    // Xử lý các action TRƯỚC KHI hiển thị HTML
    if (isset($_GET['action'])) {
        // Kiểm tra nonce cho security
        if (!isset($_GET['_wpnonce']) || !wp_verify_nonce($_GET['_wpnonce'], 'anti_spam_action')) {
            wp_die('Security check failed.');
        }
        
        if ($_GET['action'] === 'clear_log') {
            if (file_exists($log_file)) {
                if (@file_put_contents($log_file, '') !== false) {
                    $message = 'Đã xóa log spam thành công!';
                } else {
                    $message = 'Lỗi: Không thể xóa log. Vui lòng kiểm tra quyền truy cập file.';
                    $message_type = 'error';
                }
            } else {
                $message = 'File log không tồn tại.';
                $message_type = 'error';
            }
        } elseif ($_GET['action'] === 'download_log') {
            if (file_exists($log_file)) {
                header('Content-Type: text/plain; charset=utf-8');
                header('Content-Disposition: attachment; filename="spam_log_' . date('Y-m-d') . '.txt"');
                echo file_get_contents($log_file);
                exit;
            } else {
                wp_die('File log không tồn tại.');
            }
        } elseif ($_GET['action'] === 'clear_blocked_ips') {
            if (file_exists($blocked_ips_file)) {
                if (@file_put_contents($blocked_ips_file, '') !== false) {
                    $message = 'Đã xóa danh sách IP bị block thành công!';
                } else {
                    $message = 'Lỗi: Không thể xóa danh sách IP. Vui lòng kiểm tra quyền truy cập file.';
                    $message_type = 'error';
                }
            } else {
                $message = 'File danh sách IP không tồn tại.';
                $message_type = 'error';
            }
        }
    }
    
    // Đọc log sau khi xử lý action
    $logs = file_exists($log_file) ? file_get_contents($log_file) : 'Chưa có log spam.';
    $blocked_ips = file_exists($blocked_ips_file) ? file_get_contents($blocked_ips_file) : '';
    
    // Thống kê spam
    $lines = explode("\n", $logs);
    $total_attempts = count(array_filter($lines));
    
    $today_attempts = 0;
    $today = date('Y-m-d');
    foreach ($lines as $line) {
        if (strpos($line, $today) !== false) {
            $today_attempts++;
        }
    }
    
    // Thống kê theo loại
    $type_stats = array();
    foreach ($lines as $line) {
        if (preg_match('/Type: (\w+)/', $line, $matches)) {
            $type = $matches[1];
            $type_stats[$type] = isset($type_stats[$type]) ? $type_stats[$type] + 1 : 1;
        }
    }
    
    // Đếm số IP đã block
    $blocked_ips_count = 0;
    if (!empty($blocked_ips)) {
        $blocked_ips_array = array_filter(explode("\n", $blocked_ips));
        $blocked_ips_count = count($blocked_ips_array);
    }
    
    echo '<div class="wrap">';
    echo '<h1>Cài đặt Anti Spam</h1>';
    
    // Hiển thị thông báo
    if (!empty($message)) {
        echo '<div class="notice notice-' . esc_attr($message_type) . ' is-dismissible"><p>' . esc_html($message) . '</p></div>';
    }
    
    // Hiển thị thống kê
    echo '<div class="spam-stats">';
    echo '<h2>Thống kê Spam</h2>';
    echo '<p>Tổng số lần spam: <strong>' . $total_attempts . '</strong></p>';
    echo '<p>Spam hôm nay: <strong>' . $today_attempts . '</strong></p>';
    echo '<p>Số IP đã block: <strong>' . $blocked_ips_count . '</strong></p>';
    
    if (!empty($type_stats)) {
        echo '<h3>Thống kê theo loại:</h3>';
        echo '<ul>';
        foreach ($type_stats as $type => $count) {
            echo '<li>' . esc_html($type) . ': ' . $count . ' lần</li>';
        }
        echo '</ul>';
    }
    echo '</div>';
    
    echo '<h2>Log Spam</h2>';
    echo '<textarea readonly style="width:100%; height:400px;">' . esc_textarea($logs) . '</textarea>';
    
    $clear_log_url = wp_nonce_url(
        admin_url('options-general.php?page=anti-spam-settings&action=clear_log'),
        'anti_spam_action',
        '_wpnonce'
    );
    $download_log_url = wp_nonce_url(
        admin_url('options-general.php?page=anti-spam-settings&action=download_log'),
        'anti_spam_action',
        '_wpnonce'
    );
    $clear_ips_url = wp_nonce_url(
        admin_url('options-general.php?page=anti-spam-settings&action=clear_blocked_ips'),
        'anti_spam_action',
        '_wpnonce'
    );
    
    echo '<p>';
    echo '<a href="' . esc_url($clear_log_url) . '" class="button" onclick="return confirm(\'Bạn có chắc muốn xóa log spam?\');">Xóa Log</a> ';
    echo '<a href="' . esc_url($download_log_url) . '" class="button">Tải Log</a>';
    echo '</p>';
    
    echo '<h2>Danh sách IP đã Block</h2>';
    echo '<textarea readonly style="width:100%; height:200px;">' . esc_textarea($blocked_ips) . '</textarea>';
    echo '<p><a href="' . esc_url($clear_ips_url) . '" class="button" onclick="return confirm(\'Bạn có chắc muốn xóa danh sách IP đã block? (Lưu ý: IP vẫn còn trong .htaccess)\');">Xóa Danh sách IP</a></p>';
    
    echo '</div>';
}

// Thêm CSS cho admin
add_action('admin_head', function() {
    echo '<style>
    .spam-stats { background: #f1f1f1; padding: 15px; border-radius: 5px; margin: 20px 0; }
    .spam-stats h3 { margin-top: 0; }
    .spam-stats ul { margin: 10px 0; }
    .spam-stats li { margin: 5px 0; }
    </style>';
});

// Thêm bảo vệ bổ sung
add_action('init', function() {
    // QUAN TRỌNG: Cho phép các bot quan trọng bỏ qua tất cả các rule chặn
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';
    
    // Danh sách các bot được phép
    $allowed_bots = [
        // Facebook
        'facebookexternalhit', 'meta-webindexer', 'meta-externalagent', 'meta-externalads', 'facebookplatform', 'facebot',
        // Google
        'googlebot', 'googlebot-image', 'googlebot-mobile', 'googlebot-news', 'googlebot-video', 'mediapartners-google', 'adsbot-google',
        // Bing
        'bingbot', 'msnbot', 'msnbot-media', 'adidxbot',
        // Twitter
        'twitterbot', 'twitter',
        // LinkedIn
        'linkedinbot', 'linkedin',
        // Pinterest
        'pinterest', 'pinterestbot',
        // Apple
        'applebot', 'apple',
        // Baidu
        'baiduspider', 'baidu',
        // Yandex
        'yandex', 'yandexbot', 'yandeximages', 'yandexvideo',
        // Các search engine khác
        'duckduckbot', 'duckduckgo', 'slurp', 'ia_archiver', 'archive.org_bot', 'wayback',
        // Social media
        'whatsapp', 'telegrambot', 'skypeuripreview', 'slackbot', 'discordbot',
        // SEO bots
        'ahrefsbot', 'semrushbot', 'mj12bot', 'dotbot', 'sogou', 'exabot', 'gigabot', 'blexbot',
        // News và content
        'feedburner', 'feedvalidator', 'rss', 'feed',
        // Monitoring
        'uptimerobot', 'pingdom', 'statuscake', 'monitor',
        // Microsoft
        'bingpreview', 'office',
        // Amazon
        'amazon',
        // Validators
        'w3c_validator', 'validator', 'jigsaw', 'crawl', 'indexer'
    ];
    
    $is_allowed_bot = false;
    $user_agent_lower = strtolower($user_agent);
    
    foreach ($allowed_bots as $bot) {
        if (stripos($user_agent_lower, strtolower($bot)) !== false) {
            $is_allowed_bot = true;
            break;
        }
    }
    
    // Nếu là bot được phép, bỏ qua tất cả các rule chặn
    if ($is_allowed_bot) {
        return; // Không chặn các bot được phép
    }
    
    // Chặn user agent spam (nhưng không chặn Facebook)
    $spam_user_agents = [
        'bot', 'crawler', 'spider', 'scraper', 'curl', 'wget', 'python', 'java',
        'php', 'perl', 'ruby', 'go-http', 'okhttp', 'apache-httpclient'
    ];
    
    foreach ($spam_user_agents as $spam_ua) {
        if (stripos($user_agent, $spam_ua) !== false) {
            $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
            $log_entry = date('Y-m-d H:i:s') . " - SPAM BLOCKED - Type: USER_AGENT - IP: {$ip} - User Agent: {$user_agent}\n";
            file_put_contents(ABSPATH . 'wp-content/uploads/spam_log.txt', $log_entry, FILE_APPEND | LOCK_EX);
            
            wp_die('Truy cập không được phép.', 'Access Denied', array('response' => 403));
        }
    }
    
    // Chặn request từ các domain spam
    $referer = $_SERVER['HTTP_REFERER'] ?? '';
    $spam_domains = [
        'spam.com', 'spammer.net', 'bot.org', 'crawler.info'
    ];
    
    foreach ($spam_domains as $spam_domain) {
        if (strpos($referer, $spam_domain) !== false) {
            $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
            $log_entry = date('Y-m-d H:i:s') . " - SPAM BLOCKED - Type: REFERER - IP: {$ip} - Referer: {$referer}\n";
            file_put_contents(ABSPATH . 'wp-content/uploads/spam_log.txt', $log_entry, FILE_APPEND | LOCK_EX);
            
            wp_die('Truy cập không được phép.', 'Access Denied', array('response' => 403));
        }
    }
});


add_filter('wpcf7_validate_email*', 'validate_real_email_cf7', 20, 2);

function validate_real_email_cf7($result, $tag) {
    $email = isset($_POST[$tag->name]) ? sanitize_email($_POST[$tag->name]) : '';

    if ($email && !email_exists_real($email)) {
        $result->invalidate($tag, "Địa chỉ email không tồn tại, vui lòng nhập email thật.");
    }

    return $result;
}

function email_exists_real($email) {
    list($user, $domain) = explode('@', $email);

    // Lấy MX của domain
    if (!checkdnsrr($domain, 'MX')) return false;

    return true; // Chỉ kiểm tra MX, không kiểm SMTP
}
