<?php
if (have_posts()) {
    the_post();
}
get_header();
?>
<div class="content container-top d-flex flex-column">
    <?php
    $user_id = wp_get_current_user()->ID;
    if (false) {
        echo $home->mantenimiento();
    } else {
        echo $poesia->single();
    }
    ?>
</div>

<?php get_footer(); ?>