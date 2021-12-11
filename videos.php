<?php get_header();    ?>

<div id="cine" class="content container-top">
    <?php
    $user_id = wp_get_current_user()->ID;
    if (false) {
        echo $home->mantenimiento();
    } else {
        echo $videos->videos();
    }
    ?>
</div>

<?php get_footer(); ?>