<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Shortcode [danh_sach_sinh_vien]
 * Hiển thị toàn bộ sinh viên dưới dạng bảng HTML.
 */
function sm_student_list_shortcode() {
    $args = array(
        'post_type'      => 'student',
        'post_status'    => 'publish',
        'posts_per_page' => -1,
        'orderby'        => 'date',
        'order'          => 'DESC',
    );

    $student_query = new WP_Query($args);

    ob_start();
    ?>
    <div class="sm-student-wrapper">
        <h2>Danh sách sinh viên</h2>

        <?php if ($student_query->have_posts()) : ?>
            <table class="sm-student-table">
                <thead>
                    <tr>
                        <th>STT</th>
                        <th>MSSV</th>
                        <th>Họ tên</th>
                        <th>Lớp</th>
                        <th>Ngày sinh</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $stt = 1;
                    while ($student_query->have_posts()) :
                        $student_query->the_post();
                        $student_id = get_the_ID();
                        $mssv       = get_post_meta($student_id, '_sm_mssv', true);
                        $class      = get_post_meta($student_id, '_sm_class', true);
                        $birth_date = get_post_meta($student_id, '_sm_birth_date', true);
                        ?>
                        <tr>
                            <td><?php echo esc_html($stt); ?></td>
                            <td><?php echo esc_html($mssv); ?></td>
                            <td><?php echo esc_html(get_the_title()); ?></td>
                            <td><?php echo esc_html($class); ?></td>
                            <td><?php echo esc_html($birth_date); ?></td>
                        </tr>
                        <?php
                        $stt++;
                    endwhile;
                    ?>
                </tbody>
            </table>
        <?php else : ?>
            <p>Chưa có sinh viên nào được thêm vào hệ thống.</p>
        <?php endif; ?>
    </div>
    <?php

    wp_reset_postdata();
    return ob_get_clean();
}
add_shortcode('danh_sach_sinh_vien', 'sm_student_list_shortcode');
