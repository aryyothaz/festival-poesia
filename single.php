<?php
if (have_posts()) {
    the_post();
}
get_header();

?>

<div class="content container-top d-flex flex-column">
    <div class="post-header">
        <img class="post-imagen" src="<?php echo the_post_thumbnail_url() ?>" />
        <div class="post-titulo-wrapper <?php echo $blog->header_color() ?>">
            <h1 class="post-titulo"><?php echo get_the_title() ?></h1>
        </div>
    </div>
    <div class="contenido-post d-flex justify-content-center">
        <div class="post-content">
            <?php the_content(); ?>
        </div>
    </div>
    <?php echo $blog->relacionadas(get_the_ID()) ?>
</div>

<?php get_footer(); ?>