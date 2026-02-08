<?php
/**
 * Plugin Name: Alumni CRM
 * Plugin URI: https://example.com/alumni-crm
 * Description: A CRM plugin for managing student alumni relationships.
 * Version: 1.4.1
 * Author: Gemini CLI
 * Author URI: https://example.com
 * License: GPL2
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

// Include the frontend functions
require_once plugin_dir_path( __FILE__ ) . 'alumni-crm-frontend.php';

  /**
    * Adds a "Back to Opportunity" link on the Add New Activity screen.
   */

 


/**
 * =================================================================
 * 1. CPT AND TAXONOMY REGISTRATION
 * =================================================================
 */

add_action( 'init', 'alumni_crm_register_all_cpts_and_taxonomies', 0 );

/**
 * Load our custom template for single student pages.
 */
add_filter( 'single_template', 'alumni_crm_load_student_template' );
function alumni_crm_load_student_template( $template ) {
    global $post;

    if ( 'student' === $post->post_type && locate_template( array( 'single-student.php' ) ) === '' ) {
        return plugin_dir_path( __FILE__ ) . 'single-student.php';
    }

    return $template;
}
  /**
    * Adds a "Back" button using JavaScript's history.back().
   */



function alumni_crm_register_all_cpts_and_taxonomies() {
    alumni_crm_register_student_cpt();
    alumni_crm_register_alumni_contact_cpt();
    alumni_crm_register_alumni_activity_cpt();
    alumni_crm_register_alumni_outreach_cpt();
    alumni_crm_register_alumni_opportunity_cpt();
    alumni_crm_register_alumni_offering_cpt();
    alumni_crm_register_event_cpt();
    alumni_crm_register_alumni_transaction_cpt();
    alumni_crm_register_opportunity_taxonomy();
    alumni_crm_register_activity_taxonomy();
}

function alumni_crm_register_student_cpt() {
    $labels = array('name' => _x( 'Students', 'Post Type General Name', 'alumni-crm' ), 'singular_name' => _x( 'Student', 'Post Type Singular Name', 'alumni-crm' ), 'menu_name' => __( 'Students', 'alumni-crm' ));
    $args = array('label' => __( 'Student', 'alumni-crm' ), 'description' => __( 'Alumni Student Information', 'alumni-crm' ), 'labels' => $labels, 'supports' => array( 'title' ), 'hierarchical' => false, 'public' => true, 'show_ui' => true, 'show_in_menu' => true, 'menu_position' => 5, 'menu_icon' => 'dashicons-welcome-learn-more', 'show_in_admin_bar' => true, 'show_in_nav_menus' => true, 'can_export' => true, 'has_archive' => true, 'exclude_from_search' => false, 'publicly_queryable' => true, 'capability_type' => 'post', 'show_in_rest' => true);
    register_post_type( 'student', $args );
}

function alumni_crm_register_alumni_contact_cpt() {
    $labels = array('name' => _x( 'Alumni Contacts', 'Post Type General Name', 'alumni-crm' ), 'singular_name' => _x( 'Alumni Contact', 'Post Type Singular Name', 'alumni-crm' ), 'menu_name' => __( 'Alumni Contacts', 'alumni-crm' ));
    $args = array('label' => __( 'Alumni Contact', 'alumni-crm' ), 'description' => __( 'Alumni Contact Information', 'alumni-crm' ), 'labels' => $labels, 'supports' => array( 'title' ), 'hierarchical' => false, 'public' => true, 'show_ui' => true, 'show_in_menu' => 'edit.php?post_type=student', 'menu_icon' => 'dashicons-id', 'show_in_admin_bar' => true, 'show_in_nav_menus' => true, 'can_export' => true, 'has_archive' => true, 'exclude_from_search' => false, 'publicly_queryable' => true, 'capability_type' => 'post', 'show_in_rest' => true);
    register_post_type( 'alumni_contact', $args );
}

function alumni_crm_register_alumni_activity_cpt() {
    $labels = array('name' => _x( 'Alumni Activities', 'Post Type General Name', 'alumni-crm' ), 'singular_name' => _x( 'Alumni Activity', 'Post Type Singular Name', 'alumni-crm' ), 'menu_name' => __( 'Alumni Activities', 'alumni-crm' ));
    $args = array('label' => __( 'Alumni Activity', 'alumni-crm' ), 'description' => __( 'Alumni Activity Information', 'alumni-crm' ), 'labels' => $labels, 'supports' => array( 'title', 'editor' ), 'hierarchical' => false, 'public' => true, 'show_ui' => true, 'show_in_menu' => 'edit.php?post_type=student', 'menu_icon' => 'dashicons-calendar-alt', 'show_in_admin_bar' => true, 'show_in_nav_menus' => true, 'can_export' => true, 'has_archive' => true, 'exclude_from_search' => false, 'publicly_queryable' => true, 'capability_type' => 'post', 'show_in_rest' => true);
    register_post_type( 'alumni_activity', $args );
}

function alumni_crm_register_alumni_outreach_cpt() {
    $labels = array('name' => _x( 'Alumni Outreach', 'Post Type General Name', 'alumni-crm' ), 'singular_name' => _x( 'Alumni Outreach', 'Post Type Singular Name', 'alumni-crm' ), 'menu_name' => __( 'Alumni Outreach', 'alumni-crm' ));
    $args = array('label' => __( 'Alumni Outreach', 'alumni-crm' ), 'description' => __( 'Alumni Outreach Information', 'alumni-crm' ), 'labels' => $labels, 'supports' => array( 'title' ), 'hierarchical' => false, 'public' => true, 'show_ui' => true, 'show_in_menu' => 'edit.php?post_type=student', 'menu_icon' => 'dashicons-megaphone', 'show_in_admin_bar' => true, 'show_in_nav_menus' => true, 'can_export' => true, 'has_archive' => true, 'exclude_from_search' => false, 'publicly_queryable' => true, 'capability_type' => 'post', 'show_in_rest' => true);
    register_post_type( 'alumni_outreach', $args );
}

function alumni_crm_register_alumni_opportunity_cpt() {
    $labels = array('name' => _x( 'Alumni Opportunities', 'Post Type General Name', 'alumni-crm' ), 'singular_name' => _x( 'Alumni Opportunity', 'Post Type Singular Name', 'alumni-crm' ), 'menu_name' => __( 'Alumni Opportunities', 'alumni-crm' ));
    $args = array('label' => __( 'Alumni Opportunity', 'alumni-crm' ), 'description' => __( 'Alumni Opportunity Information', 'alumni-crm' ), 'labels' => $labels, 'supports' => array( 'title', 'editor' ), 'hierarchical' => false, 'public' => true, 'show_ui' => true, 'show_in_menu' => 'edit.php?post_type=student', 'menu_icon' => 'dashicons-lightbulb', 'show_in_admin_bar' => true, 'show_in_nav_menus' => true, 'can_export' => true, 'has_archive' => true, 'exclude_from_search' => false, 'publicly_queryable' => true, 'capability_type' => 'post', 'show_in_rest' => true);
    register_post_type( 'alumni_opportunity', $args );
}

function alumni_crm_register_alumni_offering_cpt() {
    $labels = array('name' => _x( 'Alumni Offerings', 'Post Type General Name', 'alumni-crm' ), 'singular_name' => _x( 'Alumni Offering', 'Post Type Singular Name', 'alumni-crm' ), 'menu_name' => __( 'Alumni Offerings', 'alumni-crm' ));
    $args = array('label' => __( 'Alumni Offering', 'alumni-crm' ), 'description' => __( 'Alumni Offering Information', 'alumni-crm' ), 'labels' => $labels, 'supports' => array( 'title', 'editor' ), 'hierarchical' => false, 'public' => true, 'show_ui' => true, 'show_in_menu' => 'edit.php?post_type=student', 'menu_icon' => 'dashicons-cart', 'show_in_admin_bar' => true, 'show_in_nav_menus' => true, 'can_export' => true, 'has_archive' => true, 'exclude_from_search' => false, 'publicly_queryable' => true, 'capability_type' => 'post', 'show_in_rest' => true);
    register_post_type( 'alumni_offering', $args );
}

function alumni_crm_register_event_cpt() {
    $labels = array('name' => _x( 'Events', 'Post Type General Name', 'alumni-crm' ), 'singular_name' => _x( 'Event', 'Post Type Singular Name', 'alumni-crm' ), 'menu_name' => __( 'Events', 'alumni-crm' ));
    $args = array('label' => __( 'Event', 'alumni-crm' ), 'description' => __( 'Alumni Events', 'alumni-crm' ), 'labels' => $labels, 'supports' => array( 'title', 'editor' ), 'hierarchical' => false, 'public' => true, 'show_ui' => true, 'show_in_menu' => 'edit.php?post_type=student', 'menu_icon' => 'dashicons-calendar', 'show_in_admin_bar' => true, 'show_in_nav_menus' => true, 'can_export' => true, 'has_archive' => true, 'exclude_from_search' => false, 'publicly_queryable' => true, 'capability_type' => 'post', 'show_in_rest' => true);
    register_post_type( 'event', $args );
}

function alumni_crm_register_alumni_transaction_cpt() {
    $labels = array('name' => _x( 'Alumni Transactions', 'Post Type General Name', 'alumni-crm' ), 'singular_name' => _x( 'Alumni Transaction', 'Post Type Singular Name', 'alumni-crm' ), 'menu_name' => __( 'Alumni Transactions', 'alumni-crm' ));
    $args = array('label' => __( 'Alumni Transaction', 'alumni-crm' ), 'description' => __( 'Alumni Transaction Information', 'alumni-crm' ), 'labels' => $labels, 'supports' => array( 'title' ), 'hierarchical' => false, 'public' => true, 'show_ui' => true, 'show_in_menu' => 'edit.php?post_type=student', 'menu_icon' => 'dashicons-money-alt', 'show_in_admin_bar' => true, 'show_in_nav_menus' => true, 'can_export' => true, 'has_archive' => true, 'exclude_from_search' => false, 'publicly_queryable' => true, 'capability_type' => 'post', 'show_in_rest' => true);
    register_post_type( 'alumni_transaction', $args );
}

function alumni_crm_register_opportunity_taxonomy() {
    $labels = array('name' => _x( 'Opportunity Types', 'taxonomy general name', 'alumni-crm' ), 'singular_name' => _x( 'Opportunity Type', 'taxonomy singular name', 'alumni-crm' ), 'menu_name' => __( 'Opportunity Types', 'alumni-crm' ));
    register_taxonomy( 'opportunity_type', array( 'alumni_opportunity' ), array('hierarchical' => true, 'labels' => $labels, 'show_ui' => true, 'show_admin_column' => true, 'query_var' => true, 'rewrite' => array( 'slug' => 'opportunity-type' ), 'show_in_rest' => true));
}

function alumni_crm_register_activity_taxonomy() {
    $labels = array('name' => _x( 'Activity Types', 'taxonomy general name', 'alumni-crm' ), 'singular_name' => _x( 'Activity Type', 'taxonomy singular name', 'alumni-crm' ), 'menu_name' => __( 'Activity Types', 'alumni-crm' ));
    register_taxonomy( 'activity_type', array( 'alumni_activity' ), array('hierarchical' => true, 'labels' => $labels, 'show_ui' => true, 'show_admin_column' => true, 'query_var' => true, 'rewrite' => array( 'slug' => 'activity-type' ), 'show_in_rest' => true));
}


/**
 * =================================================================
 * 2. META BOX SETUP & RENDERING
 * =================================================================
 */

add_action( 'add_meta_boxes', 'alumni_crm_add_all_meta_boxes' );
function alumni_crm_add_all_meta_boxes() {

    add_meta_box('alumni_crm_student_contact_info', 'Contact Information', 'alumni_crm_render_student_contact_info_meta_box', 'student', 'normal', 'high');
    add_meta_box('alumni_crm_student_academic_info', 'Academic Information', 'alumni_crm_render_student_academic_info_meta_box', 'student', 'normal', 'default');
    add_meta_box('alumni_crm_student_personal_info', 'Personal Information', 'alumni_crm_render_student_personal_info_meta_box', 'student', 'normal', 'default');
    add_meta_box('alumni_crm_student_education_history', 'Educational History', 'alumni_crm_render_student_education_history_meta_box', 'student', 'normal', 'default');
    add_meta_box('alumni_crm_student_employment_history', 'Employment History', 'alumni_crm_render_student_employment_history_meta_box', 'student', 'normal', 'default');
    add_meta_box('alumni_crm_student_associated_contacts', 'Associated Contacts', 'alumni_crm_render_student_associated_contacts_meta_box', 'student', 'side', 'low');
    add_meta_box('alumni_crm_student_associated_opportunities', 'Associated Opportunities', 'alumni_crm_render_student_associated_opportunities_meta_box', 'student', 'side', 'low');

    add_meta_box('alumni_crm_alumni_contact_details', 'Contact Details', 'alumni_crm_render_alumni_contact_details_meta_box', 'alumni_contact', 'normal', 'high');
    add_meta_box('alumni_crm_alumni_contact_association', 'Student Association', 'alumni_crm_render_alumni_contact_association_meta_box', 'alumni_contact', 'normal', 'high');

    add_meta_box('alumni_crm_alumni_activity_details', 'Activity Details', 'alumni_crm_render_alumni_activity_details_meta_box', 'alumni_activity', 'normal', 'high');
    add_meta_box('alumni_crm_alumni_activity_associations', 'Activity Associations', 'alumni_crm_render_alumni_activity_associations_meta_box', 'alumni_activity', 'normal', 'high');

    add_meta_box('alumni_crm_alumni_opportunity_details', 'Opportunity Details', 'alumni_crm_render_alumni_opportunity_details_meta_box', 'alumni_opportunity', 'normal', 'high');
    add_meta_box('alumni_crm_alumni_opportunity_associations', 'Opportunity Associations', 'alumni_crm_render_alumni_opportunity_associations_meta_box', 'alumni_opportunity', 'normal', 'high');
    add_meta_box('alumni_crm_opportunity_associated_activities', 'Associated Activities', 'alumni_crm_render_opportunity_associated_activities_meta_box', 'alumni_opportunity', 'normal', 'low');

    add_meta_box('alumni_crm_event_details', 'Event Details', 'alumni_crm_render_event_details_meta_box', 'event', 'normal', 'high');

    add_meta_box('alumni_crm_alumni_transaction_details', 'Transaction Details', 'alumni_crm_render_alumni_transaction_details_meta_box', 'alumni_transaction', 'normal', 'high');
    add_meta_box('alumni_crm_alumni_transaction_association', 'Student Association', 'alumni_crm_render_alumni_transaction_association_meta_box', 'alumni_transaction', 'normal', 'high');
}

// --- All Meta Box Rendering Functions ---

// Student
function alumni_crm_render_student_contact_info_meta_box( $post ) {
    wp_nonce_field( 'alumni_crm_save_student_meta', 'alumni_crm_student_meta_nonce' );
    $first_name = get_post_meta( $post->ID, '_alumni_crm_student_first_name', true );
    $last_name = get_post_meta( $post->ID, '_alumni_crm_student_last_name', true );
    $email = get_post_meta( $post->ID, '_alumni_crm_student_email', true );
    $phone = get_post_meta( $post->ID, '_alumni_crm_student_phone', true );
    $address = get_post_meta( $post->ID, '_alumni_crm_student_address', true );
    ?>
    <p><label for="alumni_crm_student_first_name"><?php _e( 'First Name', 'alumni-crm' ); ?></label><input type="text" id="alumni_crm_student_first_name" name="_alumni_crm_student_first_name" value="<?php echo esc_attr( $first_name ); ?>" class="large-text" /></p>
    <p><label for="alumni_crm_student_last_name"><?php _e( 'Last Name', 'alumni-crm' ); ?></label><input type="text" id="alumni_crm_student_last_name" name="_alumni_crm_student_last_name" value="<?php echo esc_attr( $last_name ); ?>" class="large-text" /></p>
    <p><label for="alumni_crm_student_email"><?php _e( 'Email', 'alumni-crm' ); ?></label><input type="email" id="alumni_crm_student_email" name="_alumni_crm_student_email" value="<?php echo esc_attr( $email ); ?>" class="large-text" /></p>
    <p><label for="alumni_crm_student_phone"><?php _e( 'Phone', 'alumni-crm' ); ?></label><input type="text" id="alumni_crm_student_phone" name="_alumni_crm_student_phone" value="<?php echo esc_attr( $phone ); ?>" class="large-text" /></p>
    <p><label for="alumni_crm_student_address"><?php _e( 'Address', 'alumni-crm' ); ?></label><textarea id="alumni_crm_student_address" name="_alumni_crm_student_address" class="large-text"><?php echo esc_textarea( $address ); ?></textarea></p>
    <?php
}
function alumni_crm_render_student_academic_info_meta_box( $post ) {
    wp_nonce_field( 'alumni_crm_save_student_meta', 'alumni_crm_student_meta_nonce' );
    $year_of_entry = get_post_meta( $post->ID, '_alumni_crm_student_year_of_entry', true );
    $year_of_graduation = get_post_meta( $post->ID, '_alumni_crm_student_year_of_graduation', true );
    $class_of = get_post_meta( $post->ID, '_alumni_crm_student_class_of', true );
    ?>
    <p><label for="alumni_crm_student_year_of_entry"><?php _e( 'Year of Entry', 'alumni-crm' ); ?></label><input type="number" id="alumni_crm_student_year_of_entry" name="_alumni_crm_student_year_of_entry" value="<?php echo esc_attr( $year_of_entry ); ?>" class="large-text" /></p>
    <p><label for="alumni_crm_student_year_of_graduation"><?php _e( 'Year of Graduation', 'alumni-crm' ); ?></label><input type="number" id="alumni_crm_student_year_of_graduation" name="_alumni_crm_student_year_of_graduation" value="<?php echo esc_attr( $year_of_graduation ); ?>" class="large-text" /></p>
    <p><label for="alumni_crm_student_class_of"><?php _e( 'Class Of', 'alumni-crm' ); ?></label><input type="text" id="alumni_crm_student_class_of" name="_alumni_crm_student_class_of" value="<?php echo esc_attr( $class_of ); ?>" class="large-text" /></p>
    <?php
}
function alumni_crm_render_student_personal_info_meta_box( $post ) {
    wp_nonce_field( 'alumni_crm_save_student_meta', 'alumni_crm_student_meta_nonce' );
    $hobbies = get_post_meta( $post->ID, '_alumni_crm_student_hobbies', true );
    $sports_teams = get_post_meta( $post->ID, '_alumni_crm_student_sports_teams', true );
    ?>
    <p><label for="alumni_crm_student_hobbies"><?php _e( 'Hobbies', 'alumni-crm' ); ?></label><textarea id="alumni_crm_student_hobbies" name="_alumni_crm_student_hobbies" class="large-text"><?php echo esc_textarea( $hobbies ); ?></textarea></p>
    <p><label for="alumni_crm_student_sports_teams"><?php _e( 'Sports Teams', 'alumni-crm' ); ?></label><textarea id="alumni_crm_student_sports_teams" name="_alumni_crm_student_sports_teams" class="large-text"><?php echo esc_textarea( $sports_teams ); ?></textarea></p>
    <?php
}
function alumni_crm_render_student_education_history_meta_box( $post ) {
    wp_nonce_field( 'alumni_crm_save_student_meta', 'alumni_crm_student_meta_nonce' );
    $education_history = get_post_meta( $post->ID, '_alumni_crm_student_education_history', true );
    ?>
    <p><textarea id="alumni_crm_student_education_history" name="_alumni_crm_student_education_history" class="large-text" rows="5"><?php echo esc_textarea( $education_history ); ?></textarea></p>
    <?php
}
function alumni_crm_render_student_employment_history_meta_box( $post ) {
    wp_nonce_field( 'alumni_crm_save_student_meta', 'alumni_crm_student_meta_nonce' );
    $employment_history = get_post_meta( $post->ID, '_alumni_crm_student_employment_history', true );
    ?>
    <p><textarea id="alumni_crm_student_employment_history" name="_alumni_crm_student_employment_history" class="large-text" rows="5"><?php echo esc_textarea( $employment_history ); ?></textarea></p>
    <?php
}
function alumni_crm_render_student_associated_contacts_meta_box( $post ) {
    $args = array('post_type' => 'alumni_contact', 'posts_per_page' => -1, 'meta_query' => array(array('key' => '_alumni_crm_alumni_contact_associated_student', 'value' => $post->ID)));
    $associated_contacts = get_posts( $args );
    if ( ! empty( $associated_contacts ) ) {
        echo '<ul>';
        foreach ( $associated_contacts as $contact ) {
            $edit_link = get_edit_post_link( $contact->ID );
            echo '<li><a href="' . esc_url( $edit_link ) . '">' . esc_html( $contact->post_title ) . '</a></li>';
        }
        echo '</ul>';
    } else {
        echo '<p>' . __( 'No contacts found.', 'alumni-crm' ) . '</p>';
    }
    $add_new_link = admin_url( 'post-new.php?post_type=alumni_contact&student_id=' . $post->ID );
    echo '<a href="' . esc_url( $add_new_link ) . '" class="button">' . __( 'Add New Contact', 'alumni-crm' ) . '</a>';
}
function alumni_crm_render_student_associated_opportunities_meta_box( $post ) {
    $args = array('post_type' => 'alumni_opportunity', 'posts_per_page' => -1, 'meta_query' => array(array('key' => '_alumni_crm_alumni_opportunity_associated_student', 'value' => $post->ID)));
    $associated_opportunities = get_posts( $args );
    if ( ! empty( $associated_opportunities ) ) {
        echo '<ul>';
        foreach ( $associated_opportunities as $opportunity ) {
            $edit_link = get_edit_post_link( $opportunity->ID );
            echo '<li><a href="' . esc_url( $edit_link ) . '">' . esc_html( $opportunity->post_title ) . '</a></li>';
        }
        echo '</ul>';
    } else {
        echo '<p>' . __( 'No opportunities found.', 'alumni-crm' ) . '</p>';
    }
    $add_new_link = admin_url( 'post-new.php?post_type=alumni_opportunity&student_id=' . $post->ID );
    echo '<a href="' . esc_url( $add_new_link ) . '" class="button">' . __( 'Add New Opportunity', 'alumni-crm' ) . '</a>';
}

// Contact
function alumni_crm_render_alumni_contact_details_meta_box( $post ) {
    wp_nonce_field( 'alumni_crm_save_alumni_contact_meta', 'alumni_crm_alumni_contact_meta_nonce' );
    $first_name = get_post_meta( $post->ID, '_alumni_crm_alumni_contact_first_name', true );
    $last_name = get_post_meta( $post->ID, '_alumni_crm_alumni_contact_last_name', true );
    $email = get_post_meta( $post->ID, '_alumni_crm_alumni_contact_email', true );
    $phone = get_post_meta( $post->ID, '_alumni_crm_alumni_contact_phone', true );
    $title = get_post_meta( $post->ID, '_alumni_crm_alumni_contact_title', true );
    $department = get_post_meta( $post->ID, '_alumni_crm_alumni_contact_department', true );
    ?>
    <p><label for="alumni_crm_alumni_contact_first_name"><?php _e( 'First Name', 'alumni-crm' ); ?></label><input type="text" id="alumni_crm_alumni_contact_first_name" name="_alumni_crm_alumni_contact_first_name" value="<?php echo esc_attr( $first_name ); ?>" class="large-text" /></p>
    <p><label for="alumni_crm_alumni_contact_last_name"><?php _e( 'Last Name', 'alumni-crm' ); ?></label><input type="text" id="alumni_crm_alumni_contact_last_name" name="_alumni_crm_alumni_contact_last_name" value="<?php echo esc_attr( $last_name ); ?>" class="large-text" /></p>
    <p><label for="alumni_crm_alumni_contact_email"><?php _e( 'Email', 'alumni-crm' ); ?></label><input type="email" id="alumni_crm_alumni_contact_email" name="_alumni_crm_alumni_contact_email" value="<?php echo esc_attr( $email ); ?>" class="large-text" /></p>
    <p><label for="alumni_crm_alumni_contact_phone"><?php _e( 'Phone', 'alumni-crm' ); ?></label><input type="text" id="alumni_crm_alumni_contact_phone" name="_alumni_crm_alumni_contact_phone" value="<?php echo esc_attr( $phone ); ?>" class="large-text" /></p>
    <p><label for="alumni_crm_alumni_contact_title"><?php _e( 'Title', 'alumni-crm' ); ?></label><input type="text" id="alumni_crm_alumni_contact_title" name="_alumni_crm_alumni_contact_title" value="<?php echo esc_attr( $title ); ?>" class="large-text" /></p>
    <p><label for="alumni_crm_alumni_contact_department"><?php _e( 'Department', 'alumni-crm' ); ?></label><input type="text" id="alumni_crm_alumni_contact_department" name="_alumni_crm_alumni_contact_department" value="<?php echo esc_attr( $department ); ?>" class="large-text" /></p>
    <?php
}
function alumni_crm_render_alumni_contact_association_meta_box( $post ) {
    wp_nonce_field( 'alumni_crm_save_alumni_contact_meta', 'alumni_crm_alumni_contact_meta_nonce' );
    $default_student_id = isset( $_GET['student_id'] ) ? absint( $_GET['student_id'] ) : '';
    $associated_student_id = get_post_meta( $post->ID, '_alumni_crm_alumni_contact_associated_student', true );
    if ( empty( $associated_student_id ) && ! empty( $default_student_id ) ) { $associated_student_id = $default_student_id; }
    $students = get_posts( array('post_type' => 'student', 'posts_per_page' => -1, 'orderby' => 'title', 'order' => 'ASC') );
    ?>
    <p><label for="alumni_crm_alumni_contact_associated_student"><?php _e( 'Associated Student', 'alumni-crm' ); ?></label><select id="alumni_crm_alumni_contact_associated_student" name="_alumni_crm_alumni_contact_associated_student" class="large-text"><option value=""><?php _e( 'Select a Student', 'alumni-crm' ); ?></option><?php foreach ( $students as $student ) { echo '<option value="' . esc_attr( $student->ID ) . '" ' . selected( $associated_student_id, $student->ID, false ) . '>' . esc_html( $student->post_title ) . '</option>'; } ?></select></p>
    <?php
}

// Activity
function alumni_crm_render_alumni_activity_details_meta_box( $post ) {
    wp_nonce_field( 'alumni_crm_save_alumni_activity_meta', 'alumni_crm_alumni_activity_meta_nonce' );
    $activity_date = get_post_meta( $post->ID, '_alumni_crm_alumni_activity_date', true );
    ?>
    <p><label for="alumni_crm_alumni_activity_date"><?php _e( 'Activity Date', 'alumni-crm' ); ?></label><input type="date" id="alumni_crm_alumni_activity_date" name="_alumni_crm_alumni_activity_date" value="<?php echo esc_attr( $activity_date ); ?>" class="large-text" /></p>
    <p><em><?php _e( 'Activity Type is now handled in the sidebar. Notes use the main content editor.', 'alumni-crm' ); ?></em></p>
    <?php
}
  function alumni_crm_render_alumni_activity_associations_meta_box(
  $post ) {
      wp_nonce_field( 'alumni_crm_save_alumni_activity_meta',
  'alumni_crm_alumni_activity_meta_nonce' );

      // Handle pre-selection from URL for student and opportunity
      $default_student_id = isset( $_GET['student_id'] ) ? absint(
  $_GET['student_id'] ) : '';
      $associated_student_id = get_post_meta( $post->ID,
  '_alumni_crm_alumni_activity_associated_student', true );
      if ( empty( $associated_student_id ) && ! empty(
  $default_student_id ) ) {
          $associated_student_id = $default_student_id;
      }

      $default_opportunity_id = isset( $_GET['opportunity_id'] ) ?
  absint( $_GET['opportunity_id'] ) : '';
      $associated_opportunity_id = get_post_meta( $post->ID,
  '_alumni_crm_alumni_activity_associated_opportunity', true );
      if ( empty( $associated_opportunity_id ) && ! empty(
  $default_opportunity_id ) ) {
          $associated_opportunity_id = $default_opportunity_id;
      }

      // Fetch all possible associations
      $students = get_posts( array('post_type' => 'student',
  'posts_per_page' => -1, 'orderby' => 'title', 'order' => 'ASC') );
      $contacts = get_posts( array('post_type' => 'alumni_contact',
  'posts_per_page' => -1, 'orderby' => 'title', 'order' => 'ASC') );
      $opportunities = get_posts( array('post_type' =>
  'alumni_opportunity', 'posts_per_page' => -1, 'orderby' => 'title',
  'order' => 'ASC') );
      ?>
      <p>
          <label
  for="alumni_crm_alumni_activity_associated_student"><?php _e(
  'Associated Student', 'alumni-crm' ); ?></label>
          <select id="alumni_crm_alumni_activity_associated_student"
  name="_alumni_crm_alumni_activity_associated_student"
  class="large-text" style="width: 100%;">
              <option value=""><?php _e( 'Select a Student',
  'alumni-crm' ); ?></option>
              <?php foreach ( $students as $student ) { printf('<option
  value="%s"%s>%s</option>', esc_attr( $student->ID ), selected(
  $associated_student_id, $student->ID, false ), esc_html(
  $student->post_title ) ); } ?>
          </select>
      </p>
      <p>
          <label
  for="alumni_crm_alumni_activity_associated_contact"><?php _e(
  'Associated Contact', 'alumni-crm' ); ?></label>
          <select id="alumni_crm_alumni_activity_associated_contact"
  name="_alumni_crm_alumni_activity_associated_contact"
  class="large-text" style="width: 100%;">
              <option value=""><?php _e( 'Select a Contact',
  'alumni-crm' ); ?></option>
              <?php foreach ( $contacts as $contact ) { printf('<option
  value="%s" %s>%s</option>', esc_attr( $contact->ID ), selected(
  get_post_meta( $post->ID,
  '_alumni_crm_alumni_activity_associated_contact', true ),
  $contact->ID, false ), esc_html( $contact->post_title ) ); } ?>
          </select>
      </p>
      <p>
          <label
  for="alumni_crm_alumni_activity_associated_opportunity"><?php _e(
  'Associated Opportunity', 'alumni-crm' ); ?></label>
          <select id="alumni_crm_alumni_activity_associated_opportunity"
   name="_alumni_crm_alumni_activity_associated_opportunity"
  class="large-text" style="width: 100%;">
              <option value=""><?php _e( 'Select an Opportunity',
  'alumni-crm' ); ?></option>
              <?php foreach ( $opportunities as $opportunity ) {
  printf('<option value="%s" %s>%s</option>', esc_attr( $opportunity->ID
   ), selected( $associated_opportunity_id, $opportunity->ID, false ),
  esc_html( $opportunity->post_title ) ); } ?>
          </select>
      </p>
      <?php
  }


function alumni_crm_render_opportunity_associated_activities_meta_box(
   $post ) {
      // Handle the "associate" link click
      if ( isset( $_GET['associate_activity'] ) && isset(
  $_GET['_wpnonce'] ) ) {
          if ( wp_verify_nonce( $_GET['_wpnonce'], 'associate_activity_'
   . $_GET['associate_activity'] ) ) {
              update_post_meta( absint( $_GET['associate_activity'] ),
  '_alumni_crm_alumni_activity_associated_opportunity', $post->ID );
              wp_safe_redirect( remove_query_arg( array(
  'associate_activity', '_wpnonce' ) ) );
              exit;
          }
      }

      $student_id = get_post_meta( $post->ID,
  '_alumni_crm_alumni_opportunity_associated_student', true );

      // Get activities explicitly linked to this opportunity
      $associated_activities = get_posts( array(
          'post_type'  => 'alumni_activity',
          'posts_per_page' => -1,
          'meta_query' => array(
              array(
                  'key' =>
  '_alumni_crm_alumni_activity_associated_opportunity',
                  'value' => $post->ID,
              )
          )
      ) );

      echo '<h4>' . __( 'Associated Activities', 'alumni-crm' ) .
  '</h4>';
      if ( ! empty( $associated_activities ) ) {
          echo '<ul>';
          foreach ( $associated_activities as $activity ) {
              $edit_link = get_edit_post_link( $activity->ID );
              $activity_type_terms = get_the_terms( $activity->ID,
  'activity_type' );
              $activity_type = 'N/A'; // Default value
              if ( ! is_wp_error( $activity_type_terms ) && ! empty(
  $activity_type_terms ) ) {
                  $activity_type = $activity_type_terms[0]->name;
              }
              $activity_date = get_post_meta( $activity->ID,
  '_alumni_crm_alumni_activity_date', true );
              echo '<li><a href="' . esc_url( $edit_link ) . '">' .
  esc_html( $activity->post_title ) . '</a> (' . esc_html(
  $activity_type ) . ' - ' . esc_html( $activity_date ) . ')</li>';
          }
          echo '</ul>';
      } else {
          echo '<p>' . __( 'No activities are explicitly linked to this
  opportunity.', 'alumni-crm' ) . '</p>';
      }

      // Get unassigned activities for the same student
      if ( $student_id ) {
          $unassigned_activities = get_posts( array(
              'post_type'  => 'alumni_activity',
              'posts_per_page' => -1,
              'meta_query' => array(
                  'relation' => 'AND',
                  array(
                      'key' =>
  '_alumni_crm_alumni_activity_associated_student',
                      'value' => $student_id,
                  ),
                  array(
                      'key' =>
  '_alumni_crm_alumni_activity_associated_opportunity',
                      'compare' => 'NOT EXISTS',
                  ),
              )
          ) );

          if ( ! empty( $unassigned_activities ) ) {
              echo '<hr><h4>' . __( 'Unassigned Student Activities',
  'alumni-crm' ) . '</h4>';
              echo '<ul>';
              foreach ( $unassigned_activities as $activity ) {
                  $edit_link = get_edit_post_link( $activity->ID );
                  $associate_link = wp_nonce_url( add_query_arg(
  'associate_activity', $activity->ID ), 'associate_activity_' .
  $activity->ID );
                  $activity_type_terms = get_the_terms( $activity->ID,
  'activity_type' );
                  $activity_type = 'N/A'; // Default value
                  if ( ! is_wp_error( $activity_type_terms ) && ! empty(
   $activity_type_terms ) ) {
                      $activity_type = $activity_type_terms[0]->name;
                  }
                  $activity_date = get_post_meta( $activity->ID,
  '_alumni_crm_alumni_activity_date', true );
                  echo '<li><a href="' . esc_url( $edit_link ) . '">' .
  esc_html( $activity->post_title ) . '</a> (' . esc_html(
  $activity_type ) . ' - ' . esc_html( $activity_date ) . ') <a href="'
  . esc_url( $associate_link ) . '" style="color:#0073aa;">[' . __(
  'Associate', 'alumni-crm' ) . ']</a></li>';
              }
              echo '</ul>';
          }
      }

      $add_new_link = admin_url(
  'post-new.php?post_type=alumni_activity&opportunity_id=' . $post->ID .
   '&student_id=' . $student_id );
      echo '<a href="' . esc_url( $add_new_link ) . '" class="button">'
  . __( 'Add New Activity', 'alumni-crm' ) . '</a>';
  }

// Opportunity
function alumni_crm_render_alumni_opportunity_details_meta_box( $post ) {
    wp_nonce_field( 'alumni_crm_save_alumni_opportunity_meta', 'alumni_crm_alumni_opportunity_meta_nonce' );
    $expected_impact_value = get_post_meta( $post->ID, '_alumni_crm_alumni_opportunity_expected_impact_value', true );
    $close_date = get_post_meta( $post->ID, '_alumni_crm_alumni_opportunity_close_date', true );
    $stage = get_post_meta( $post->ID, '_alumni_crm_alumni_opportunity_stage', true );
    $probability = get_post_meta( $post->ID, '_alumni_crm_alumni_opportunity_probability', true );
    $stages = array('Identified' => __( 'Identified', 'alumni-crm' ), 'Discussing' => __( 'Discussing', 'alumni-crm' ), 'Confirmed' => __( 'Confirmed', 'alumni-crm' ), 'Completed' => __( 'Completed', 'alumni-crm' ));
    ?>
    <p><label for="alumni_crm_alumni_opportunity_expected_impact_value"><?php _e( 'Expected Impact/Value', 'alumni-crm' ); ?></label><input type="text" id="alumni_crm_alumni_opportunity_expected_impact_value" name="_alumni_crm_alumni_opportunity_expected_impact_value" value="<?php echo esc_attr( $expected_impact_value ); ?>" class="large-text" /></p>
    <p><label for="alumni_crm_alumni_opportunity_close_date"><?php _e( 'Close Date', 'alumni-crm' ); ?></label><input type="date" id="alumni_crm_alumni_opportunity_close_date" name="_alumni_crm_alumni_opportunity_close_date" value="<?php echo esc_attr( $close_date ); ?>" class="large-text" /></p>
    <p><label for="alumni_crm_alumni_opportunity_stage"><?php _e( 'Stage', 'alumni-crm' ); ?></label><select id="alumni_crm_alumni_opportunity_stage" name="_alumni_crm_alumni_opportunity_stage" class="large-text"><option value=""><?php _e( 'Select Stage', 'alumni-crm' ); ?></option><?php foreach ( $stages as $value => $label ) { echo '<option value="' . esc_attr( $value ) . '" ' . selected( $stage, $value, false ) . '>' . esc_html( $label ) . '</option>'; } ?></select></p>
    <p><label for="alumni_crm_alumni_opportunity_probability"><?php _e( 'Probability (0-100)', 'alumni-crm' ); ?></label><input type="number" id="alumni_crm_alumni_opportunity_probability" name="_alumni_crm_alumni_opportunity_probability" value="<?php echo esc_attr( $probability ); ?>" class="large-text" min="0" max="100" /></p>
    <?php
}

function alumni_crm_render_alumni_opportunity_associations_meta_box( $post ) {
    wp_nonce_field( 'alumni_crm_save_alumni_opportunity_meta', 'alumni_crm_alumni_opportunity_meta_nonce' );
    $student_id_from_url = isset( $_GET['student_id'] ) ? absint( $_GET['student_id'] ) : null;
    $associated_student_id = get_post_meta( $post->ID, '_alumni_crm_alumni_opportunity_associated_student', true );
    if ( ! $associated_student_id && $student_id_from_url ) { $associated_student_id = $student_id_from_url; }

    echo '<p><label>' . __('Associated Student', 'alumni-crm') . '</label><br/>';
    if ( $associated_student_id ) {
        echo '<strong>' . esc_html( get_the_title( $associated_student_id ) ) . '</strong>';
        echo '<input type="hidden" name="_alumni_crm_alumni_opportunity_associated_student" value="' . esc_attr( $associated_student_id ) . '" />';
    } else {
        $students = get_posts( array('post_type' => 'student', 'posts_per_page' => -1, 'orderby' => 'title', 'order' => 'ASC') );
        echo '<select id="alumni_crm_alumni_opportunity_associated_student" name="_alumni_crm_alumni_opportunity_associated_student" class="large-text" style="width: 100%;">';
        echo '<option value="">' . __( 'Select a Student', 'alumni-crm' ) . '</option>';
        foreach ( $students as $student ) {
            echo '<option value="' . esc_attr( $student->ID ) . '" ' . selected( $associated_student_id, $student->ID, false ) . '>' . esc_html( $student->post_title ) . '</option>';
        }
        echo '</select>';
    }
    echo '</p>';

    $associated_contact_id = get_post_meta( $post->ID, '_alumni_crm_alumni_opportunity_associated_contact', true );
    $contacts = get_posts( array('post_type' => 'alumni_contact', 'posts_per_page' => -1, 'orderby' => 'title', 'order' => 'ASC') );
    ?>
    <p><label for="alumni_crm_alumni_opportunity_associated_contact"><?php _e( 'Associated Contact', 'alumni-crm' ); ?></label><select id="alumni_crm_alumni_opportunity_associated_contact" name="_alumni_crm_alumni_opportunity_associated_contact" class="large-text"><option value=""><?php _e( 'Select a Contact', 'alumni-crm' ); ?></option><?php foreach ( $contacts as $contact ) { echo '<option value="' . esc_attr( $contact->ID ) . '" ' . selected( $associated_contact_id, $contact->ID, false ) . '>' . esc_html( $contact->post_title ) . '</option>'; } ?></select></p>
    <?php
}


/**
 * =================================================================
 * 3. SAVE META DATA
 * =================================================================
 */

add_action('save_post', 'alumni_crm_save_student_meta', 10, 2);
add_action('save_post', 'alumni_crm_save_alumni_contact_meta', 10, 2);
add_action('save_post', 'alumni_crm_save_alumni_activity_meta', 10, 2);
add_action('save_post', 'alumni_crm_save_alumni_opportunity_meta', 10, 2);

function alumni_crm_save_student_meta($post_id, $post) {
    // Check if our nonce is set.
    if ( ! isset( $_POST['alumni_crm_student_meta_nonce'] ) ) { return; }
    // Verify that the nonce is valid.
    if ( ! wp_verify_nonce( $_POST['alumni_crm_student_meta_nonce'], 'alumni_crm_save_student_meta' ) ) { return; }
    // If this is an autosave, our form has not been submitted, so we don't want to do anything.
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) { return; }
    // Check the user's permissions.
    if ( isset( $_POST['post_type'] ) && 'student' == $_POST['post_type'] ) { if ( ! current_user_can( 'edit_post', $post_id ) ) { return; } }

    // Sanitize and save the data.
    $first_name = isset( $_POST['_alumni_crm_student_first_name'] ) ? sanitize_text_field( $_POST['_alumni_crm_student_first_name'] ) : '';
    $last_name = isset( $_POST['_alumni_crm_student_last_name'] ) ? sanitize_text_field( $_POST['_alumni_crm_student_last_name'] ) : '';
    update_post_meta( $post_id, '_alumni_crm_student_first_name', $first_name );
    update_post_meta( $post_id, '_alumni_crm_student_last_name', $last_name );
    if ( isset( $_POST['_alumni_crm_student_email'] ) ) { update_post_meta( $post_id, '_alumni_crm_student_email', sanitize_email( $_POST['_alumni_crm_student_email'] ) ); }
    if ( isset( $_POST['_alumni_crm_student_phone'] ) ) { update_post_meta( $post_id, '_alumni_crm_student_phone', sanitize_text_field( $_POST['_alumni_crm_student_phone'] ) ); }
    if ( isset( $_POST['_alumni_crm_student_address'] ) ) { update_post_meta( $post_id, '_alumni_crm_student_address', sanitize_textarea_field( $_POST['_alumni_crm_student_address'] ) ); }
    if ( isset( $_POST['_alumni_crm_student_year_of_entry'] ) ) { update_post_meta( $post_id, '_alumni_crm_student_year_of_entry', absint( $_POST['_alumni_crm_student_year_of_entry'] ) ); }
    if ( isset( $_POST['_alumni_crm_student_year_of_graduation'] ) ) { update_post_meta( $post_id, '_alumni_crm_student_year_of_graduation', absint( $_POST['_alumni_crm_student_year_of_graduation'] ) ); }
    if ( isset( $_POST['_alumni_crm_student_class_of'] ) ) { update_post_meta( $post_id, '_alumni_crm_student_class_of', sanitize_text_field( $_POST['_alumni_crm_student_class_of'] ) ); }
    if ( isset( $_POST['_alumni_crm_student_hobbies'] ) ) { update_post_meta( $post_id, '_alumni_crm_student_hobbies', sanitize_textarea_field( $_POST['_alumni_crm_student_hobbies'] ) ); }
    if ( isset( $_POST['_alumni_crm_student_sports_teams'] ) ) { update_post_meta( $post_id, '_alumni_crm_student_sports_teams', sanitize_textarea_field( $_POST['_alumni_crm_student_sports_teams'] ) ); }
    if ( isset( $_POST['_alumni_crm_student_education_history'] ) ) { update_post_meta( $post_id, '_alumni_crm_student_education_history', sanitize_textarea_field( $_POST['_alumni_crm_student_education_history'] ) ); }
    if ( isset( $_POST['_alumni_crm_student_employment_history'] ) ) { update_post_meta( $post_id, '_alumni_crm_student_employment_history', sanitize_textarea_field( $_POST['_alumni_crm_student_employment_history'] ) ); }

    $full_name = trim( $first_name . ' ' . $last_name );
    if ( ! empty( $full_name ) ) {
        remove_action( 'save_post', 'alumni_crm_save_student_meta' );
        wp_update_post( array( 'ID' => $post_id, 'post_title' => $full_name ) );
        add_action( 'save_post', 'alumni_crm_save_student_meta' );
    }
}

function alumni_crm_save_alumni_contact_meta($post_id, $post) {
    // Check if our nonce is set.
    if ( ! isset( $_POST['alumni_crm_alumni_contact_meta_nonce'] ) ) { return; }
    // Verify that the nonce is valid.
    if ( ! wp_verify_nonce( $_POST['alumni_crm_alumni_contact_meta_nonce'], 'alumni_crm_save_alumni_contact_meta' ) ) { return; }
    // If this is an autosave, our form has not been submitted, so we don't want to do anything.
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) { return; }
    // Check the user's permissions.
    if ( isset( $_POST['post_type'] ) && 'alumni_contact' == $_POST['post_type'] ) { if ( ! current_user_can( 'edit_post', $post_id ) ) { return; } }

    // Sanitize and save the data.
    if ( isset( $_POST['_alumni_crm_alumni_contact_first_name'] ) ) { update_post_meta( $post_id, '_alumni_crm_alumni_contact_first_name', sanitize_text_field( $_POST['_alumni_crm_alumni_contact_first_name'] ) ); }
    if ( isset( $_POST['_alumni_crm_alumni_contact_last_name'] ) ) { update_post_meta( $post_id, '_alumni_crm_alumni_contact_last_name', sanitize_text_field( $_POST['_alumni_crm_alumni_contact_last_name'] ) ); }
    if ( isset( $_POST['_alumni_crm_alumni_contact_email'] ) ) { update_post_meta( $post_id, '_alumni_crm_alumni_contact_email', sanitize_email( $_POST['_alumni_crm_alumni_contact_email'] ) ); }
    if ( isset( $_POST['_alumni_crm_alumni_contact_phone'] ) ) { update_post_meta( $post_id, '_alumni_crm_alumni_contact_phone', sanitize_text_field( $_POST['_alumni_crm_alumni_contact_phone'] ) ); }
    if ( isset( $_POST['_alumni_crm_alumni_contact_title'] ) ) { update_post_meta( $post_id, '_alumni_crm_alumni_contact_title', sanitize_text_field( $_POST['_alumni_crm_alumni_contact_title'] ) ); }
    if ( isset( $_POST['_alumni_crm_alumni_contact_department'] ) ) { update_post_meta( $post_id, '_alumni_crm_alumni_contact_department', sanitize_text_field( $_POST['_alumni_crm_alumni_contact_department'] ) ); }
    if ( isset( $_POST['_alumni_crm_alumni_contact_associated_student'] ) ) { update_post_meta( $post_id, '_alumni_crm_alumni_contact_associated_student', absint( $_POST['_alumni_crm_alumni_contact_associated_student'] ) ); }
}

function alumni_crm_save_alumni_activity_meta($post_id, $post) {
    // Check if our nonce is set.
    if ( ! isset( $_POST['alumni_crm_alumni_activity_meta_nonce'] ) ) { return; }
    // Verify that the nonce is valid.
    if ( ! wp_verify_nonce( $_POST['alumni_crm_alumni_activity_meta_nonce'], 'alumni_crm_save_alumni_activity_meta' ) ) { return; }
    // If this is an autosave, our form has not been submitted, so we don't want to do anything.
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) { return; }
    // Check the user's permissions.
    if ( isset( $_POST['post_type'] ) && 'alumni_activity' == $_POST['post_type'] ) { if ( ! current_user_can( 'edit_post', $post_id ) ) { return; } }

    // Sanitize and save the data.
    if ( isset( $_POST['_alumni_crm_alumni_activity_date'] ) ) { update_post_meta( $post_id, '_alumni_crm_alumni_activity_date', sanitize_text_field( $_POST['_alumni_crm_alumni_activity_date'] ) ); }
    if ( isset( $_POST['_alumni_crm_alumni_activity_associated_student'] ) ) { update_post_meta( $post_id, '_alumni_crm_alumni_activity_associated_student', absint( $_POST['_alumni_crm_alumni_activity_associated_student'] ) ); }
    if ( isset( $_POST['_alumni_crm_alumni_activity_associated_contact'] ) ) { update_post_meta( $post_id, '_alumni_crm_alumni_activity_associated_contact', absint( $_POST['_alumni_crm_alumni_activity_associated_contact'] ) ); }
    if ( isset( $_POST['_alumni_crm_alumni_activity_associated_opportunity'] ) ) { update_post_meta( $post_id, '_alumni_crm_alumni_activity_associated_opportunity', absint( $_POST['_alumni_crm_alumni_activity_associated_opportunity'] ) ); }
}

function alumni_crm_save_alumni_opportunity_meta($post_id, $post) {
    // Display error notice if validation fails
    if ( get_transient( get_current_user_id() . '_opportunity_error' ) ) {
        add_action( 'admin_notices', function() {
            $error = get_transient( get_current_user_id() . '_opportunity_error' );
            echo '<div class="notice notice-error is-dismissible"><p>' . esc_html( $error ) . '</p></div>';
            delete_transient( get_current_user_id() . '_opportunity_error' );
        });
    }

    if ( ! isset( $_POST['alumni_crm_alumni_opportunity_meta_nonce'] ) || ! wp_verify_nonce( $_POST['alumni_crm_alumni_opportunity_meta_nonce'], 'alumni_crm_save_alumni_opportunity_meta' ) ) { return; }

    // Make sure a student is associated
    if ( empty( $_POST['_alumni_crm_alumni_opportunity_associated_student'] ) ) {
        set_transient( get_current_user_id() . '_opportunity_error', 'An Opportunity must be associated with a Student.' );
        remove_action( 'save_post', 'alumni_crm_save_alumni_opportunity_meta' );
        wp_update_post( array( 'ID' => $post_id, 'post_status' => 'draft' ) );
        add_action( 'save_post', 'alumni_crm_save_alumni_opportunity_meta' );
        return;
    }

    // If this is an autosave, our form has not been submitted, so we don't want to do anything.
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) { return; }

    // Check the user's permissions.
    if ( isset( $_POST['post_type'] ) && 'alumni_opportunity' == $_POST['post_type'] ) { if ( ! current_user_can( 'edit_post', $post_id ) ) { return; } }

    // Sanitize and save the data.
    if ( isset( $_POST['_alumni_crm_alumni_opportunity_expected_impact_value'] ) ) { update_post_meta( $post_id, '_alumni_crm_alumni_opportunity_expected_impact_value', sanitize_text_field( $_POST['_alumni_crm_alumni_opportunity_expected_impact_value'] ) ); }
    if ( isset( $_POST['_alumni_crm_alumni_opportunity_close_date'] ) ) { update_post_meta( $post_id, '_alumni_crm_alumni_opportunity_close_date', sanitize_text_field( $_POST['_alumni_crm_alumni_opportunity_close_date'] ) ); }
    if ( isset( $_POST['_alumni_crm_alumni_opportunity_stage'] ) ) { update_post_meta( $post_id, '_alumni_crm_alumni_opportunity_stage', sanitize_text_field( $_POST['_alumni_crm_alumni_opportunity_stage'] ) ); }
    if ( isset( $_POST['_alumni_crm_alumni_opportunity_probability'] ) ) { update_post_meta( $post_id, '_alumni_crm_alumni_opportunity_probability', absint( $_POST['_alumni_crm_alumni_opportunity_probability'] ) ); }
    if ( isset( $_POST['_alumni_crm_alumni_opportunity_associated_student'] ) ) { update_post_meta( $post_id, '_alumni_crm_alumni_opportunity_associated_student', absint( $_POST['_alumni_crm_alumni_opportunity_associated_student'] ) ); }
    if ( isset( $_POST['_alumni_crm_alumni_opportunity_associated_contact'] ) ) { update_post_meta( $post_id, '_alumni_crm_alumni_opportunity_associated_contact', absint( $_POST['_alumni_crm_alumni_opportunity_associated_contact'] ) ); }
}

/**
 * =================================================================
 * 4. ADMIN UI ENHANCEMENTS
 * =================================================================
 */

add_action( 'admin_enqueue_scripts', 'alumni_crm_enqueue_admin_scripts'
  );
  function alumni_crm_enqueue_admin_scripts( $hook ) {
      $screen = get_current_screen();

      // Load on the activities list page, OR on any add/edit page for
      // alumni_activity or alumni_opportunity.
      if (
          ( 'edit.php' == $hook && 'alumni_activity' ==
  $screen->post_type ) || // Activities list page
          ( in_array( $hook, array('post.php', 'post-new.php') ) &&
  in_array( $screen->post_type, array('alumni_activity',
  'alumni_opportunity') ) ) // Add/Edit pages for Activity orOpportunity
      ) {
          $plugin_url = plugin_dir_url( __FILE__ );

          wp_enqueue_style( 'select2', $plugin_url .
  'assets/css/select2.min.css', array(), '4.1.0-rc.0' );
          wp_enqueue_script( 'select2', $plugin_url .
  'assets/js/select2.min.js', array( 'jquery' ), '4.1.0-rc.0', true );

          $js = 'jQuery(document).ready(function($){
              $("#student_filter").select2({ dropdownParent:
  $("#student_filter").parent() });

  $("#alumni_crm_alumni_opportunity_associated_student").select2({
  dropdownParent:
  $("#alumni_crm_alumni_opportunity_associated_student").parent() });

  $("#alumni_crm_alumni_contact_associated_student").select2({
  dropdownParent:
  $("#alumni_crm_alumni_contact_associated_student").parent() });

  $("#alumni_crm_alumni_activity_associated_student").select2({
  dropdownParent:
  $("#alumni_crm_alumni_activity_associated_student").parent() });

  $("#alumni_crm_alumni_activity_associated_contact").select2({
  dropdownParent:
  $("#alumni_crm_alumni_activity_associated_contact").parent() });

  $("#alumni_crm_alumni_activity_associated_opportunity").select2({
  dropdownParent:
  $("#alumni_crm_alumni_activity_associated_opportunity").parent() });
          });';
          wp_add_inline_script( 'select2', $js );

          // Add a CSS fix to ensure the dropdown appears on top ofother elements.
          $css = '.select2-dropdown { z-index: 99999 !important; }';
          wp_add_inline_style( 'select2', $css );
      }
  }




/**
 * =================================================================
 * 5. WP-CLI COMMANDS
 * =================================================================
 */

if ( defined( 'WP_CLI' ) && WP_CLI ) {
    class Alumni_CRM_CLI_Command extends WP_CLI_Command {
        public function import_students( $args, $assoc_args ) {
            list( $file ) = $args;
            if ( ! file_exists( $file ) ) { WP_CLI::error( 'File not found: ' . $file ); }
            $handle = fopen( $file, 'r' );
            if ( false === $handle ) { WP_CLI::error( 'Could not open file: ' . $file ); }
            fgetcsv( $handle ); // Skip header row
            $imported = 0; $skipped = 0;
            while ( ( $row = fgetcsv( $handle ) ) !== false ) {
                $first_name = ! empty( $row[0] ) ? trim( $row[0] ) : '';
                $last_name = ! empty( $row[1] ) ? trim( $row[1] ) : '';
                $email = ! empty( $row[2] ) ? trim( $row[2] ) : '';
                $phone = ! empty( $row[3] ) ? trim( $row[3] ) : '';
                $profession = ! empty( $row[5] ) ? trim( $row[5] ) : '';
                $company = ! empty( $row[6] ) ? trim( $row[6] ) : '';
                if ( empty( $email ) ) { WP_CLI::warning( 'Skipping row with empty email address.' ); $skipped++; continue; }
                $existing_student = get_posts( array('post_type' => 'student', 'meta_key' => '_alumni_crm_student_email', 'meta_value' => $email, 'posts_per_page' => 1,)
                );
                if ( ! empty( $existing_student ) ) { WP_CLI::line( 'Skipped (already exists): ' . $email ); $skipped++; continue; }
                $full_name = trim( $first_name . ' ' . $last_name );
                if ( empty( $full_name ) ) { WP_CLI::warning( 'Skipping row with empty name.' ); $skipped++; continue; }
                $employment_history = '';
                if ( ! empty( $profession ) ) { $employment_history .= "Profession: " . $profession . "\n"; }
                if ( ! empty( $company ) ) { $employment_history .= "Company: " . $company;
                }
                $student_data = array('post_title' => $full_name, 'post_type' => 'student', 'post_status' => 'publish',);
                $post_id = wp_insert_post( $student_data );
                if ( is_wp_error( $post_id ) ) { WP_CLI::warning( 'Failed to import: ' . $full_name . ' (' . $post_id->get_error_message() . ')' ); $skipped++; continue; }
                update_post_meta( $post_id, '_alumni_crm_student_first_name', sanitize_text_field( $first_name ) );
                update_post_meta( $post_id, '_alumni_crm_student_last_name', sanitize_text_field( $last_name ) );
                update_post_meta( $post_id, '_alumni_crm_student_email', sanitize_email( $email ) );
                update_post_meta( $post_id, '_alumni_crm_student_phone', sanitize_text_field( $phone ) );
                update_post_meta( $post_id, '_alumni_crm_student_employment_history', sanitize_textarea_field( $employment_history ) );
                WP_CLI::line( 'Imported: ' . $full_name );
                $imported++;
            }
            fclose( $handle );
            WP_CLI::success( "Import complete. Imported: {$imported}, Skipped: {$skipped}" );
        }
        public function migrate_activity_types( $args, $assoc_args ) {
            $activities = get_posts(array('post_type' => 'alumni_activity', 'posts_per_page' => -1));
            foreach ($activities as $activity) {
                $old_type = get_post_meta($activity->ID, '_alumni_crm_alumni_activity_type', true);
                if (!empty($old_type)) {
                    wp_set_object_terms($activity->ID, $old_type, 'activity_type', false);
                    delete_post_meta($activity->ID, '_alumni_crm_alumni_activity_type');
                }
            }
            WP_CLI::success('Activity types migrated.');
        }
    }
    WP_CLI::add_command( 'alumni', 'Alumni_CRM_CLI_Command' );
}

  add_action( 'admin_footer',
  'alumni_crm_add_back_to_opportunity_link_js' );
  function alumni_crm_add_back_to_opportunity_link_js() {
      global $pagenow;

      if ( $pagenow == 'post-new.php' && isset( $_GET['post_type'] ) &&
  $_GET['post_type'] == 'alumni_activity' && isset(
  $_GET['opportunity_id'] ) ) {

          $opportunity_id = absint( $_GET['opportunity_id'] );
          $opportunity_title = get_the_title( $opportunity_id );
          $opportunity_link = get_edit_post_link( $opportunity_id );

          if ( ! $opportunity_link ) {
              return;
          }

          $link_html = '<div class="notice notice-info inline"
  style="margin-bottom: 15px;"><p><a href="' . esc_url(
  $opportunity_link ) . '"><strong>&laquo; Back to Opportunity: ' .
  esc_html( $opportunity_title ) . '</strong></a></p></div>';

          ?>
          <script type="text/javascript">
              jQuery(document).ready(function($) {
                  $('.wrap').prepend(<?php echo json_encode( $link_html
  ); ?>);
              });
          </script>
          <?php
      }
  }




/**
 * =================================================================
 * 6. ACTIVATION / DEACTIVATION
 * =================================================================
 */

register_activation_hook( __FILE__, 'alumni_crm_activate' );
function alumni_crm_activate() {
    alumni_crm_register_all_cpts_and_taxonomies();
    flush_rewrite_rules();
}

register_deactivation_hook( __FILE__, 'alumni_crm_deactivate' );
function alumni_crm_deactivate() {
    flush_rewrite_rules();
}

