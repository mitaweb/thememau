<?php
function alp_embed_preview_styles_once() {
    static $printed = false;
    if ($printed) return;
    $printed = true;
    ?>
    <style>
        .alp-preview {
            border: 1px solid #ccc;
            padding: 12px;
            border-radius: 8px;
            display: flex;
            gap: 12px;
            max-width: 600px;
            margin-bottom: 1em;
        }

        .alp-preview img {
            width: 120px;
            height: auto;
            border-radius: 4px;
            margin-bottom: 0;
            flex-shrink: 0;
        }

        .alp-preview-title {
            font-size: 16px;
            font-weight: bold;
            margin: 0 0 6px 0;
        }

        .alp-preview-desc {
            font-size: 14px;
            color: #555;
            margin: 0 0 6px 0;
            padding: 0;
        }

        .alp-preview-link {
            font-size: 13px;
            color: #0073aa;
        }
    </style>
    <?php
}
add_action('wp_head', 'alp_embed_preview_styles_once');
function alp_editor_styles() {
    add_editor_style('css/preview-link.css');
}
add_action('admin_init', 'alp_editor_styles');

add_action('admin_enqueue_scripts', function($hook) {
    if ($hook === 'post.php' || $hook === 'post-new.php') {
        add_filter('mce_external_plugins', function($plugins) {
            $plugins['alp_preview'] = admin_url('admin-ajax.php') . '?action=alp_preview_js';
            return $plugins;
        });
    }
});

// Trả về file JS động để chèn vào TinyMCE
add_action('wp_ajax_alp_preview_js', function() {
    header('Content-Type: application/javascript');

    ?>
    (function() {
        tinymce.PluginManager.add('alp_preview', function(editor, url) {

            function isSingleLink(text) {
                return /^https?:\/\/[^\s<>"]+$/.test(text.trim());
            }

            editor.on('paste', function(e) {
                const clipboard = (e.clipboardData || e.originalEvent.clipboardData);
                const pastedText = clipboard.getData('text');

                if (!isSingleLink(pastedText)) return;

                setTimeout(function() {
                    const node = editor.selection.getNode();
                    if (node.nodeName !== 'P') return;

                    const text = node.textContent.trim();
                    if (text !== pastedText.trim()) return;

                    jQuery.post(ajaxurl, {
                        action: 'alp_ajax_preview_html',
                        url: pastedText.trim()
                    }, function(response) {
                        if (response.success && response.data) {
                            editor.dom.setHTML(node, response.data);
                        }
                    });
                }, 100);
            });

        });
    })();
    <?php

    exit;
});

add_action('wp_ajax_alp_ajax_preview_html', function() {
    if (!current_user_can('edit_posts') || empty($_POST['url'])) {
        wp_send_json_error();
    }

    $url = esc_url_raw($_POST['url']);
    $response = wp_remote_get($url, ['timeout' => 5]);

    if (is_wp_error($response)) {
        wp_send_json_error();
    }

    $html = wp_remote_retrieve_body($response);
    preg_match('/<meta property="og:title" content="(.*?)"/i', $html, $title_match);
    preg_match('/<meta property="og:description" content="(.*?)"/i', $html, $desc_match);
    preg_match('/<meta property="og:image" content="(.*?)"/i', $html, $img_match);
    preg_match('/<title>(.*?)<\/title>/i', $html, $fallback_title);

    $title = $title_match[1] ?? $fallback_title[1] ?? $url;
    $desc = $desc_match[1] ?? '';
    $img = $img_match[1] ?? '';

    ob_start(); ?>
    <figure class="alp-preview" contenteditable="false">
        <?php if ($img): ?>
            <div>
                <img src="<?php echo esc_url($img); ?>" alt="">
            </div>
        <?php endif; ?>
        <div>
            <div class="alp-preview-title"><?php echo esc_html($title); ?></div>
            <?php if ($desc): ?>
                <div class="alp-preview-desc"><?php echo esc_html($desc); ?></div>
            <?php endif; ?>
            <div>
                <a href="<?php echo esc_url($url); ?>" target="_blank" class="alp-preview-link"><?php echo esc_html($url); ?></a>
            </div>
        </div>
    </figure>

    <?php
    wp_send_json_success(ob_get_clean());
});

add_filter('the_content', 'alp_auto_embed_link_preview');

function alp_auto_embed_link_preview($content) {
    // Regex tìm các dòng chỉ chứa URL hoặc <a> tag
    $pattern = '/<p>\s*(?:<a[^>]+href=["\']([^"\']+)["\'][^>]*>\s*[^<]*\s*<\/a>|(https?:\/\/[^\s<]+))\s*<\/p>/i';

    $content = preg_replace_callback($pattern, function ($matches) {
        $url = !empty($matches[1]) ? $matches[1] : $matches[2];

        // Lấy dữ liệu Open Graph
        $response = wp_remote_get($url);
        if (is_wp_error($response)) return $matches[0];

        $html = wp_remote_retrieve_body($response);
        if (!$html) return $matches[0];

        preg_match('/<meta property="og:title" content="(.*?)"/i', $html, $titleMatch);
        preg_match('/<meta property="og:description" content="(.*?)"/i', $html, $descMatch);
        preg_match('/<meta property="og:image" content="(.*?)"/i', $html, $imgMatch);

        $title = isset($titleMatch[1]) ? $titleMatch[1] : '';
        $desc  = isset($descMatch[1]) ? $descMatch[1] : '';
        $img   = isset($imgMatch[1]) ? $imgMatch[1] : '';

        if (!$title && !$desc && !$img) return $matches[0]; // Không đủ dữ liệu thì bỏ qua

        ob_start(); ?>
        <div class="alp-preview" data-alp-preview style="border:1px solid #ccc;padding:12px;border-radius:8px;display:flex;gap:12px;max-width:600px;margin-bottom:1em;">
            <?php if ($img): ?>
                <div style="flex-shrink:0;">
                    <img src="<?php echo esc_url($img); ?>" style="width:120px;height:auto;border-radius:4px;margin-bottom:0;" />
                </div>
            <?php endif; ?>
            <div>
                <strong class="alp-preview-title" style="font-size:16px;"><?php echo esc_html($title); ?></strong>
                <?php if ($desc): ?>
                    <p class="alp-preview-desc" style="font-size:14px;color:#555;margin:0px;padding:0px;"><?php echo esc_html($desc); ?></p>
                <?php endif; ?>
                <a href="<?php echo esc_url($url); ?>" target="_blank" class="alp-preview-link" style="font-size:13px;color:#0073aa;"><?php echo esc_html($url); ?></a>
            </div>
        </div>
        <?php return ob_get_clean();
    }, $content);

    return $content;
}
