<?php

class Barra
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
            array($this, 'barra_css')
        );
        add_action(
            'template_redirect',
            array($this, 'barra_js')
        );
    }

    function barra()
    {
        $barra = '<nav id= "barra" class="container fixed-top navbar navbar-expand-lg navbar-light">
                    <a  href="' .  get_site_url() . '"> 
                        <img class="logo" src= "' . get_theme_file_uri("/images/logo.png") . '"/>
                    </a>
                    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse d-flex justify-content-end" id="navbarNav">
                        <ul class="navbar-nav">
                            <li class="nav-item active">
                                <a class="barra-link fucsia" href="' . get_site_url() . '">Inicio</a>
                            </li>
                            <li class="nav-item">
                                <a class="barra-link verde" href="' . get_site_url(null, '/libros') . '">Los libros del FPLBB</a>
                            </li>
                            <li class="nav-item">
                                <a class="barra-link violeta" href="' . get_site_url(null, '/videos') . '">Videos</a>
                            </li>
                            <li class="nav-item">
                                <a class="barra-link naranja" href="' . get_site_url(null, '/blog') . '">Invitados</a>
                            </li>
                            <li class="nav-item">
                                <a class="barra-link fucsia" href="' . get_site_url(null, '/programacion') . '">Programación</a>
                            </li>
                            <li class="nav-item">
                                <a class="barra-link violeta" href="' . get_site_url(null, '/blog') . '">Blog</a>
                            </li>
                        </ul>
                    </div>
                </nav>';

        return $barra;
    }

    function barra_js()
    {
        wp_enqueue_script(
            'barra_js',
            get_template_directory_uri() . '/js/barra.js',
            array('jquery'),
            hash_file('md5', get_template_directory_uri() . '/js/barra.js'),
            true
        );
        wp_localize_script('barra_js', 'settings', array(
            'ajaxurl' => admin_url('admin-ajax.php')
        ));
    }

    function barra_css()
    {
        wp_enqueue_style(
            'barra_css',
            get_template_directory_uri() . '/css/barra.css',
            array(),
            hash_file('md5', get_template_directory_uri() . '/css/barra.css')
        );
    }
}
