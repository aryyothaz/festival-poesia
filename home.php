<?php get_header();    ?>

<div id="inicio" class="content container-top">
    <?php
    echo $home->bootstrap_carousel();
    echo $home->afiches();
    echo $home->texto_inicial();
    echo $home->videos();
    ?>
</div>

<?php get_footer(); ?>