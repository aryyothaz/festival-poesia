<?php get_header();    ?>

<div id="blog" class="content container-top">
    <?php
    $user_id = wp_get_current_user()->ID;
    if (false) {
        echo $home->mantenimiento();
    } else {
        echo $blog->invitados();
    }

    ?>
</div>

<?php get_footer(); ?>