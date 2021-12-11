<?php get_header();    ?>

<div id="programacion" class="content container-top">
    <?php
    $user_id = wp_get_current_user()->ID;
    if (false) {
        echo $home->mantenimiento();
    } else {
        echo $programacion->programacion();
    }
    ?>
</div>

<?php get_footer(); ?>