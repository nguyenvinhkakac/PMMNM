<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Đăng ký Custom Post Type: Sinh viên.
 */
function sm_register_student_cpt() {
    $labels = array(
        'name'                  => 'Sinh viên',
        'singular_name'         => 'Sinh viên',
        'menu_name'             => 'Sinh viên',
        'name_admin_bar'        => 'Sinh viên',
        'add_new'               => 'Thêm mới',
        'add_new_item'          => 'Thêm sinh viên mới',
        'new_item'              => 'Sinh viên mới',
        'edit_item'             => 'Sửa sinh viên',
        'view_item'             => 'Xem sinh viên',
        'all_items'             => 'Tất cả sinh viên',
        'search_items'          => 'Tìm kiếm sinh viên',
        'not_found'             => 'Không tìm thấy sinh viên',
        'not_found_in_trash'    => 'Không có sinh viên trong thùng rác',
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'menu_icon'          => 'dashicons-welcome-learn-more',
        'query_var'          => true,
        'rewrite'            => array('slug' => 'sinh-vien'),
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => 20,
        'supports'           => array('title', 'editor'),
        'show_in_rest'       => true,
    );

    register_post_type('student', $args);
}
add_action('init', 'sm_register_student_cpt');

/**
 * Flush rewrite rules khi kích hoạt plugin để CPT hoạt động đúng permalink.
 */
function sm_activate_plugin() {
    sm_register_student_cpt();
    flush_rewrite_rules();
}
register_activation_hook(SM_PLUGIN_DIR . 'student-manager.php', 'sm_activate_plugin');

/**
 * Flush rewrite rules khi tắt plugin.
 */
function sm_deactivate_plugin() {
    flush_rewrite_rules();
}
register_deactivation_hook(SM_PLUGIN_DIR . 'student-manager.php', 'sm_deactivate_plugin');
