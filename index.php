<?php get_header(); ?>
<main class="container py-5 mt-5">
    <h1 class="text-white">Welcome to MindSmart AI</h1>
    <div class="row">
        <div class="col-md-8">
            <div class="text-muted">
                <?php
                if ( have_posts() ) :
                    while ( have_posts() ) : the_post();
                        the_content();
                    endwhile;
                else :
                    echo '<p>No content found.</p>';
                endif;
                ?>
            </div>
        </div>
    </div>
</main>
<?php get_footer(); ?>
