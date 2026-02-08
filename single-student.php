<?php
/**
 * The template for displaying a single Student post.
 */

get_header(); ?>

<div id="primary" class="content-area">
    <main id="main" class="site-main" role="main">
        <p><a href="/alumni-directory/">&laquo; Back to Directory</a></p> 
        <?php
        // Start the loop.
        while ( have_posts() ) : the_post();

            $student_id = get_the_ID();
            $first_name = get_post_meta( $student_id, '_alumni_crm_student_first_name', true );
            $last_name = get_post_meta( $student_id, '_alumni_crm_student_last_name', true );
            $email = get_post_meta( $student_id, '_alumni_crm_student_email', true );
            $phone = get_post_meta( $student_id, '_alumni_crm_student_phone', true );
            $address = get_post_meta( $student_id, '_alumni_crm_student_address', true );
            $year_of_entry = get_post_meta( $student_id, '_alumni_crm_student_year_of_entry', true );
            $year_of_graduation = get_post_meta( $student_id, '_alumni_crm_student_year_of_graduation', true );
            $class_of = get_post_meta( $student_id, '_alumni_crm_student_class_of', true );
            $hobbies = get_post_meta( $student_id, '_alumni_crm_student_hobbies', true );
            $sports_teams = get_post_meta( $student_id, '_alumni_crm_student_sports_teams', true );
            $education_history = get_post_meta( $student_id, '_alumni_crm_student_education_history', true );
            $employment_history = get_post_meta( $student_id, '_alumni_crm_student_employment_history', true );
            ?>

            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <header class="entry-header">
                    <?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
                </header>

                <div class="entry-content">
                    <h3>Contact Information</h3>
                    <p><strong>Email:</strong> <?php echo esc_html( $email ); ?></p>
                    <p><strong>Phone:</strong> <?php echo esc_html( $phone ); ?></p>
                    <p><strong>Address:</strong> <?php echo esc_html( $address ); ?></p>

                    <h3>Academic Information</h3>
                    <p><strong>Class Of:</strong> <?php echo esc_html( $class_of ); ?></p>
                    <p><strong>Year of Entry:</strong> <?php echo esc_html( $year_of_entry ); ?></p>
                    <p><strong>Year of Graduation:</strong> <?php echo esc_html( $year_of_graduation ); ?></p>

                    <h3>Personal Information</h3>
                    <p><strong>Hobbies:</strong> <?php echo esc_html( $hobbies ); ?></p>
                    <p><strong>Sports Teams:</strong> <?php echo esc_html( $sports_teams ); ?></p>

                    <h3>History</h3>
                    <div>
                        <h4>Educational History</h4>
                        <?php echo wpautop( esc_html( $education_history ) ); ?>
                    </div>
                    <div>
                        <h4>Employment History</h4>
                        <?php echo wpautop( esc_html( $employment_history ) ); ?>
                    </div>
                </div>
            </article>

        <?php
        // End the loop.
        endwhile;
        ?>
    </main>
</div>

<?php get_sidebar(); ?>
<?php get_footer(); ?>
