<?php
if (have_posts()) {
    the_post();
}
get_header();
?>

<div class="container-fullfull d-flex flex-column">
    <div class="contenedor_articulo d-flex justify-content-center">
        <div class="cuerpo d-flex flex-column">
            <div class="post-content">
                <?php the_content(); ?>
            </div>
        </div>
    </div>
    <div class="contenedor-extras">
        <div class="container d-flex flex-column">
        </div>
    </div>
    <div class="container d-flex flex-column">
    </div>
</div>

<?php get_footer(); ?>