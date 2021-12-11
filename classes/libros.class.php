<?php

class Libros
{

    private static $instance;

    private function __construct()
    {
        //Constructor
    }

    public static function getInstance()
    {
        if (!self::$instance) {
            self::$instance = new self;
        }

        return self::$instance;
    }

    function setup()
    {
        add_action(
            'template_redirect',
            array($this, 'libros_css')
        );
        add_action(
            'template_redirect',
            array($this, 'libros_js')
        );
    }

    function libros()
    {
        $libros = '<div id="libros">';
        $info_libros = $this->info_libros();
        foreach ($info_libros as $info_libro) {
            $libros .= $this->libro($info_libro);
        }
        return $libros . '</div>';
    }

    function libro($info_libro)
    {
        $imagen = get_the_post_thumbnail_url($info_libro->ID);
        $link = get_field('link', $info_libro->ID);
        $libro = '<div class="libro  d-flex flex-column align-items-center">
                    <div class="imagen-libro-wrapper">
                        <a href="' . esc_url($link) . '" rel="noreferrer noopener" target="_blank">
                        <img class="imagen-libro" src= "' . $imagen . '"/>
                        </a>
                    </div>
                    <span class="titulo">
                        ' . $info_libro->post_title . '
                    </span>
                </div>';
        return $libro;
    }

    function info_libros()
    {
        global $wpdb;
        $info = $wpdb->get_results($wpdb->prepare(
            "SELECT ID, post_title, post_content
			FROM wp_posts
			WHERE post_type = 'libro'
            AND post_status='publish'",
            0
        ));
        return $info;
    }

    function libros_js()
    {
        wp_enqueue_script(
            'libros_js',
            get_template_directory_uri() . '/js/libros.js',
            array('jquery'),
            hash_file('md5', get_template_directory_uri() . '/js/libros.js'),
            true
        );
        wp_localize_script('libros_js', 'settings', array(
            'ajaxurl' => admin_url('admin-ajax.php')
        ));
    }

    function libros_css()
    {
        wp_enqueue_style(
            'libros_css',
            get_template_directory_uri() . '/css/libros.css',
            array(),
            hash_file('md5', get_template_directory_uri() . '/css/libros.css')
        );
    }
}
