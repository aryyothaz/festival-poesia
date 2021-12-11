<?php get_header();    ?>

<div id="libreria" class="content container-top">
    <?php
    $user_id = wp_get_current_user()->ID;
    if (false) {
        echo $home->mantenimiento();
    } else {
        echo $libros->libros();
    }
    ?>
</div>

<?php get_footer(); ?>