<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Thêm Meta Box thông tin sinh viên.
 */
function sm_add_student_meta_boxes() {
    add_meta_box(
        'sm_student_info',
        'Thông tin sinh viên',
        'sm_render_student_meta_box',
        'student',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'sm_add_student_meta_boxes');

/**
 * Hiển thị form nhập thông tin trong Meta Box.
 */
function sm_render_student_meta_box($post) {
    wp_nonce_field('sm_save_student_meta', 'sm_student_meta_nonce');

    $mssv       = get_post_meta($post->ID, '_sm_mssv', true);
    $class      = get_post_meta($post->ID, '_sm_class', true);
    $birth_date = get_post_meta($post->ID, '_sm_birth_date', true);
    ?>
    <table class="form-table">
        <tr>
            <th><label for="sm_mssv">Mã số sinh viên (MSSV)</label></th>
            <td>
                <input type="text" id="sm_mssv" name="sm_mssv" value="<?php echo esc_attr($mssv); ?>" class="regular-text" placeholder="Ví dụ: 23810310107">
            </td>
        </tr>
        <tr>
            <th><label for="sm_class">Lớp/Chuyên ngành</label></th>
            <td>
                <select id="sm_class" name="sm_class">
                    <option value="">-- Chọn lớp/chuyên ngành --</option>
                    <option value="CNTT" <?php selected($class, 'CNTT'); ?>>CNTT</option>
                    <option value="Kinh tế" <?php selected($class, 'Kinh tế'); ?>>Kinh tế</option>
                    <option value="Marketing" <?php selected($class, 'Marketing'); ?>>Marketing</option>
                </select>
            </td>
        </tr>
        <tr>
            <th><label for="sm_birth_date">Ngày sinh</label></th>
            <td>
                <input type="date" id="sm_birth_date" name="sm_birth_date" value="<?php echo esc_attr($birth_date); ?>">
            </td>
        </tr>
    </table>
    <?php
}

/**
 * Lưu dữ liệu Meta Box an toàn bằng Nonce và Sanitize.
 */
function sm_save_student_meta($post_id) {
    if (!isset($_POST['sm_student_meta_nonce'])) {
        return;
    }

    if (!wp_verify_nonce($_POST['sm_student_meta_nonce'], 'sm_save_student_meta')) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (isset($_POST['post_type']) && $_POST['post_type'] === 'student') {
        if (!current_user_can('edit_post', $post_id)) {
            return;
        }
    }

    if (isset($_POST['sm_mssv'])) {
        update_post_meta($post_id, '_sm_mssv', sanitize_text_field($_POST['sm_mssv']));
    }

    if (isset($_POST['sm_class'])) {
        $allowed_classes = array('CNTT', 'Kinh tế', 'Marketing');
        $class = sanitize_text_field($_POST['sm_class']);

        if (in_array($class, $allowed_classes, true)) {
            update_post_meta($post_id, '_sm_class', $class);
        } else {
            delete_post_meta($post_id, '_sm_class');
        }
    }

    if (isset($_POST['sm_birth_date'])) {
        update_post_meta($post_id, '_sm_birth_date', sanitize_text_field($_POST['sm_birth_date']));
    }
}
add_action('save_post_student', 'sm_save_student_meta');
