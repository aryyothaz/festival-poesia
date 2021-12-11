<?php get_header();    ?>

<div id="inicio" class="content container-top">
    <?php
    $user_id = wp_get_current_user()->ID;
    if (false) {
        echo $home->mantenimiento();
    } else {
        echo $home->bootstrap_carousel();
        echo $home->afiches();
        echo $home->texto_inicial();
        echo $home->videos();
    }

    ?>
</div>

<?php get_footer(); ?>