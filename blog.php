<?php get_header();    ?>

<div id="blog" class="content container-top">
    <?php
    echo $blog->invitados();
    echo $blog->blog();
    ?>
</div>

<?php get_footer(); ?>