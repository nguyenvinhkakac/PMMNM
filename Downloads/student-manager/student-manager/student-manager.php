<?php
/**
 * Plugin Name: Student Manager
 * Plugin URI:  https://example.com/student-manager
 * Description: Plugin quản lý sinh viên: tạo Custom Post Type Sinh viên, Meta Box thông tin sinh viên và shortcode hiển thị danh sách sinh viên.
 * Version:     1.0.0
 * Author:      Nguyễn Thành Vinh
 * Text Domain: student-manager
 */

if (!defined('ABSPATH')) {
    exit;
}

// Định nghĩa hằng số đường dẫn plugin.
define('SM_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('SM_PLUGIN_URL', plugin_dir_url(__FILE__));

// Nạp các file xử lý chính.
require_once SM_PLUGIN_DIR . 'includes/cpt-student.php';
require_once SM_PLUGIN_DIR . 'includes/meta-boxes.php';
require_once SM_PLUGIN_DIR . 'includes/shortcode.php';

/**
 * Load CSS frontend cho bảng danh sách sinh viên.
 */
function sm_enqueue_assets() {
    wp_enqueue_style(
        'student-manager-style',
        SM_PLUGIN_URL . 'assets/style.css',
        array(),
        '1.0.0'
    );
}
add_action('wp_enqueue_scripts', 'sm_enqueue_assets');
