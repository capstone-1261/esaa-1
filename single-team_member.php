
<?php get_header(); ?>

<main class="team-member-page">

    <?php while (have_posts()) : the_post(); ?>

        <div class="team-member-profile">

            <div class="team-member-photo">
                <?php
                if (has_post_thumbnail()) {
                    the_post_thumbnail('large');
                }
                ?>
            </div>

            <div class="team-member-info">

                <h1><?php the_title(); ?></h1>

                <p class="team-member-position">
                    <?php the_field('position'); ?>
                </p>

                <p class="team-member-school">
                    <?php the_field('school'); ?>
                </p>

                <div class="team-member-bio">
                    <?php the_content(); ?>
                </div>

            </div>

        </div>

    <?php endwhile; ?>

</main>

<?php get_footer(); ?>
