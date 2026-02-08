<?php
/**
 * Alumni CRM Frontend Functions
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

/**
 * Register the [alumni_crm_directory] shortcode.
 */
add_shortcode( 'alumni_crm_directory', 'alumni_crm_render_directory_shortcode' );

// Helper function to create sortable links
function alumni_crm_sortable_column_header( $title, $orderby_value, $current_orderby, $current_order ) {
    $order = ( $orderby_value == $current_orderby && $current_order == 'ASC' ) ? 'DESC' : 'ASC';
    $url = add_query_arg( array(
        'orderby' => $orderby_value,
        'order'   => $order,
    ) );
    return '<a href="' . esc_url( $url ) . '">' . esc_html( $title ) . '</a>';
}
function alumni_crm_render_directory_shortcode( $atts ) {
    // Handle filter submissions
    $search_name = isset( $_GET['search_name'] ) ? sanitize_text_field( $_GET['search_name'] ) : '';
    $class_of_filter = isset( $_GET['class_of_filter'] ) ? sanitize_text_field( $_GET['class_of_filter'] ) : '';
    $graduation_year_filter = isset( $_GET['graduation_year_filter'] ) ? sanitize_text_field( $_GET['graduation_year_filter'] ) : '';

    // Handle sorting
    $orderby = isset( $_GET['orderby'] ) ? sanitize_key( $_GET['orderby'] ) : 'title';
    $order = isset( $_GET['order'] ) && in_array( strtoupper( $_GET['order'] ), array( 'ASC', 'DESC' ) ) ? strtoupper( $_GET['order'] ) : 'ASC';

    // Query for all published students
    $args = array(
        'post_type'      => 'student',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
        'orderby'        => $orderby,
        'order'          => $order,
        's'              => $search_name, // Search by name
    );

    $meta_query = array( 'relation' => 'AND' );
    if ( ! empty( $class_of_filter ) ) {
        $meta_query[] = array(
            'key'     => '_alumni_crm_student_class_of',
            'value'   => $class_of_filter,
            'compare' => '=',
        );
    }
    if ( ! empty( $graduation_year_filter ) ) {
        $meta_query[] = array(
            'key'     => '_alumni_crm_student_year_of_graduation',
            'value'   => $graduation_year_filter,
            'compare' => '=',
        );
    }
    if ( count( $meta_query ) > 1 ) {
        $args['meta_query'] = $meta_query;
    }
    
    if ( in_array( $orderby, array( 'class_of', 'year_of_graduation' ) ) ) {
        $meta_key = '_alumni_crm_student_' . $orderby;
        $args['meta_query'] = array(
            'relation' => 'OR',
            array(
                'key'     => $meta_key,
                'compare' => 'EXISTS',
            ),
            array(
                'key'     => $meta_key,
                'compare' => 'NOT EXISTS',
            ),
        );
        $args['orderby'] = array( 'meta_value' => $order, 'title' => 'ASC' );
    }


    $students_query = new WP_Query( $args );

    // Get all unique values for filters
    global $wpdb;
    $class_of_values = $wpdb->get_col("SELECT DISTINCT meta_value FROM {$wpdb->postmeta} WHERE meta_key = '_alumni_crm_student_class_of' ORDER BY meta_value ASC");
    $graduation_year_values = $wpdb->get_col("SELECT DISTINCT meta_value FROM {$wpdb->postmeta} WHERE meta_key = '_alumni_crm_student_year_of_graduation' ORDER BY meta_value ASC");

    // Start output buffering
    ob_start();

    ?>
    <div class="alumni-crm-filters">
        <form method="get" action="">
            <input type="text" name="search_name" placeholder="Search by Name..." value="<?php echo esc_attr( $search_name ); ?>">
            
            <select name="class_of_filter" class="alumni-crm-select2">
                <option value="">All Classes</option>
                <?php foreach ( $class_of_values as $value ) : ?>
                    <option value="<?php echo esc_attr( $value ); ?>" <?php selected( $class_of_filter, $value ); ?>><?php echo esc_html( $value ); ?></option>
                <?php endforeach; ?>
            </select>

            <select name="graduation_year_filter" class="alumni-crm-select2">
                <option value="">All Graduation Years</option>
                <?php foreach ( $graduation_year_values as $value ) : ?>
                    <option value="<?php echo esc_attr( $value ); ?>" <?php selected( $graduation_year_filter, $value ); ?>><?php echo esc_html( $value ); ?></option>
                <?php endforeach; ?>
            </select>

            <input type="submit" value="Filter">
        </form>
    </div>
    <?php


    if ( $students_query->have_posts() ) {
        echo '<div class="alumni-crm-directory">';
        echo '<table>';
        echo '<thead>';
        echo '<tr>';
        
        echo '<th>' . alumni_crm_sortable_column_header( 'Name', 'title', $orderby, $order ) . '</th>';
        echo '<th>' . alumni_crm_sortable_column_header( 'Class Of', 'class_of', $orderby, $order ) . '</th>';
        echo '<th>' . alumni_crm_sortable_column_header( 'Year of Graduation', 'year_of_graduation', $orderby, $order ) . '</th>';
        
        echo '</tr>';
        echo '</thead>';
        echo '<tbody>';

        while ( $students_query->have_posts() ) {
            $students_query->the_post();
            $student_id = get_the_ID();
            $class_of = get_post_meta( $student_id, '_alumni_crm_student_class_of', true );
            $year_of_graduation = get_post_meta( $student_id, '_alumni_crm_student_year_of_graduation', true );

            echo '<tr>';
            echo '<td><a href="' . get_permalink() . '">' . get_the_title() . '</a></td>';
            echo '<td>' . esc_html( $class_of ) . '</td>';
            echo '<td>' . esc_html( $year_of_graduation ) . '</td>';
            echo '</tr>';
        }

        echo '</tbody>';
        echo '</table>';
        echo '</div>';

        // Restore original post data
        wp_reset_postdata();
    } else {
        echo '<p>' . __( 'No students found.', 'alumni-crm' ) . '</p>';
    }

    // Return the buffered content
    return ob_get_clean();
}

/**
 * Add basic styling for the directory.
 */
add_action( 'wp_head', 'alumni_crm_add_frontend_styles' );
function alumni_crm_add_frontend_styles() {
    ?>
    <style type="text/css">
        .alumni-crm-directory table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        .alumni-crm-directory th, 
        .alumni-crm-directory td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        .alumni-crm-directory th {
            background-color: #f2f2f2;
        }
        .alumni-crm-directory tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .alumni-crm-filters { margin-bottom: 20px; }
        .alumni-crm-filters .alumni-crm-select2 { width: 200px; }
    </style>
    <?php
}

add_action( 'wp_enqueue_scripts', 'alumni_crm_enqueue_frontend_scripts' );

/**
 * Register the [alumni_crm_admin] shortcode.
 */
add_shortcode( 'alumni_crm_admin', 'alumni_crm_render_admin_shortcode' );

/**
 * Handle the frontend form submission for adding a new student.
 */
function alumni_crm_handle_add_student_form() {
    if ( isset( $_POST['alumni_crm_submit_student'] ) && isset( $_POST['_wpnonce'] ) ) {
        if ( ! wp_verify_nonce( $_POST['_wpnonce'], 'alumni_crm_add_student_frontend' ) ) {
            die( 'Security check failed.' );
        }

        if ( ! current_user_can( 'manage_options' ) ) {
            return;
        }

        $first_name = sanitize_text_field( $_POST['new_student_first_name'] );
        $last_name = sanitize_text_field( $_POST['new_student_last_name'] );
        $email = sanitize_email( $_POST['new_student_email'] );

        if ( empty( $first_name ) || empty( $last_name ) || empty( $email ) ) {
            // In a real application, we would add a more user-friendly error message.
            return;
        }

        $full_name = $first_name . ' ' . $last_name;

        $new_student_data = array(
            'post_title'  => $full_name,
            'post_type'   => 'student',
            'post_status' => 'publish',
        );

        $post_id = wp_insert_post( $new_student_data );

        if ( ! is_wp_error( $post_id ) ) {
            update_post_meta( $post_id, '_alumni_crm_student_first_name', $first_name );
            update_post_meta( $post_id, '_alumni_crm_student_last_name', $last_name );
            update_post_meta( $post_id, '_alumni_crm_student_email', $email );

            // Redirect to the same page to prevent form resubmission
            wp_safe_redirect( wp_get_referer() );
            exit;
        }
    }
}
add_action( 'template_redirect', 'alumni_crm_handle_add_student_form' );
function alumni_crm_render_admin_shortcode( $atts ) {
    // Security Check: Only allow logged-in administrators
    if ( ! current_user_can( 'manage_options' ) ) {
        return '<p>You do not have permission to view this content.</p>';
    }

    // Start output buffering
    ob_start();

    echo '<h1>' . __( 'CRM Administration', 'alumni-crm' ) . '</h1>';

    // Display list of students
    $students_query = new WP_Query( array(
        'post_type' => 'student',
        'posts_per_page' => -1,
        'orderby' => 'title',
        'order' => 'ASC'
    ) );

    if ( $students_query->have_posts() ) {
        echo '<h2>' . __( 'All Students', 'alumni-crm' ) . '</h2>';
        echo '<ul>';
        while ( $students_query->have_posts() ) {
            $students_query->the_post();
            // We will create this edit link functionality later
            $edit_link = '#'; 
            echo '<li>' . get_the_title() . ' (<a href="' . esc_url( $edit_link ) . '">Edit</a>)</li>';
        }
        echo '</ul>';
        wp_reset_postdata();
    } else {
        echo '<p>' . __( 'No students found.', 'alumni-crm' ) . '</p>';
    }

    // Return the buffered content
    return ob_get_clean();
}
function alumni_crm_enqueue_frontend_scripts() {
    $plugin_url = plugin_dir_url( __FILE__ );
    wp_enqueue_style( 'select2', $plugin_url . 'assets/css/select2.min.css', array(), '4.1.0-rc.0' );
    wp_enqueue_script( 'select2', $plugin_url . 'assets/js/select2.min.js', array( 'jquery' ), '4.1.0-rc.0', true );
    wp_add_inline_script( 'select2', 'jQuery(document).ready(function($){ $(".alumni-crm-select2").select2(); });' );
}
