<?php
/**
 * Plugin Name: Interactive Product Tutorial with Video
 * Description: WooCommerce প্রোডাক্ট পেজে Interactive Tutorial দেখাবে + Close এবং View Video বাটন + Admin থেকে ভিডিও URL সেট করা যাবে।
 * Version: 1.3
 * Author: RKC
 * License: GPL2
 */

if (!defined('ABSPATH')) exit;

if (!class_exists('IPT_Interactive_Product_Tutorial')) {

    class IPT_Interactive_Product_Tutorial {

        public function __construct() {
            add_action('wp_enqueue_scripts', [$this, 'enqueue_scripts']);
            add_action('woocommerce_after_single_product_summary', [$this, 'add_tutorial_box'], 5);
            
            // Admin Meta Box
            add_action('add_meta_boxes', [$this, 'add_video_meta_box']);
            add_action('save_post', [$this, 'save_video_meta_box']);
        }

        // JS & CSS লোড
        public function enqueue_scripts() {
            if (function_exists('is_product') && is_product()) {
                wp_enqueue_script(
                    'ipt-tutorial-js',
                    plugin_dir_url(__FILE__) . 'js/tutorial-popup.js',
                    ['jquery'],
                    '1.3',
                    true
                );

                wp_enqueue_style(
                    'ipt-tutorial-css',
                    plugin_dir_url(__FILE__) . 'css/tutorial-popup.css'
                );
            }
        }

        // প্রোডাক্ট পেজে টিউটোরিয়াল HTML
        public function add_tutorial_box() {
            global $product;
            $video_url = get_post_meta($product->get_id(), '_ipt_tutorial_video_url', true);
            ?>
            <div id="ipt-tutorial-box" style="display:none;">
                <h3>Hunny Product Tutorial</h3>
                <p>Learn how to use this Hunny product effectively</p>
                <div class="ipt-buttons">
                    <button id="ipt-close-btn">Close</button>
                    <?php if ($video_url): ?>
                        <button id="ipt-view-video-btn" data-video="<?php echo esc_url($video_url); ?>">View Video</button>
                    <?php endif; ?>
                </div>
                <div class="ipt-modal-overlay" id="ipt-modal-overlay" style="display:none;">
                    <div id="ipt-video-container">
                        <button id="ipt-close-video" style="position:absolute; color: #111111; top:10px; right:10px; background:#fff; border:1px solid #333; cursor:pointer;">Close</button>
                        <iframe id="ipt-video-iframe" width="560" height="315" src="" frameborder="0" allowfullscreen></iframe>
                    </div>
                </div>
            </div>
            <?php
        }

        // Admin Meta Box
        public function add_video_meta_box() {
            add_meta_box(
                'ipt_video_meta',
                'Product Tutorial Video URL',
                [$this, 'video_meta_box_html'],
                'product',
                'side',
                'default'
            );
        }

        public function video_meta_box_html($post) {
            $value = get_post_meta($post->ID, '_ipt_tutorial_video_url', true);
            ?>
            <label for="ipt_tutorial_video_url">Video URL (MP4 or YouTube):</label>
            <input type="text" name="ipt_tutorial_video_url" id="ipt_tutorial_video_url" value="<?php echo esc_attr($value); ?>" style="width:100%;" />
            
            <?php
        }

        public function save_video_meta_box($post_id) {
            if (array_key_exists('ipt_tutorial_video_url', $_POST)) {
                update_post_meta($post_id, '_ipt_tutorial_video_url', esc_url_raw($_POST['ipt_tutorial_video_url']));
            }
        }

    }

    new IPT_Interactive_Product_Tutorial();
}
