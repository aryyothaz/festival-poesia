<?php

class Programacion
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
            array($this, 'programacion_css')
        );
        add_action(
            'template_redirect',
            array($this, 'programacion_js')
        );
    }

    function programacion()
    {
        $info_programacion = $this->info_programacion();
        $post_id = $info_programacion->ID;
        $imagen = get_the_post_thumbnail_url($post_id);
        $nombre = get_field('nombre', $post_id);
        $fecha = get_field('fecha', $post_id);
        $frase = get_field('frase', $post_id);
        $poetas = get_field('poetas', $post_id);
        $actividades = get_field('actividades', $post_id);
        $programacion = '<div class="header">
                            <img class="imagen-header" src= "' . $imagen . '"/>
                            <div class="info-header">
                                <p class="gacetilla header-item">Gacetilla + Programación</p>
                                <p class="nombre-festival header-item">' . $nombre . '</p>
                                <p class="fecha-festival header-item">' . $fecha . '</p>
                                <p class="frase-festival header-item">' . $frase . '</p>
                                <p class="poetas-festival header-item">' . $poetas . '</p>
                                <p class="actividades-festival header-item">' . $actividades . '</p>
                            </div>
                        </div>
                        <div class="contenido-programacion">
                            ' . $info_programacion->post_content . '
                        </div>';

        return $programacion;
    }

    function info_programacion()
    {
        global $wpdb;
        $info = $wpdb->get_results($wpdb->prepare(
            "SELECT ID, post_content
			FROM wp_posts
			WHERE post_type = 'programacion'
            AND post_status='publish'",
            0
        ));
        return $info[0];
    }

    function programacion_js()
    {
        wp_enqueue_script(
            'programacion_js',
            get_template_directory_uri() . '/js/programacion.js',
            array('jquery'),
            hash_file('md5', get_template_directory_uri() . '/js/programacion.js'),
            true
        );
        wp_localize_script('programacion_js', 'settings', array(
            'ajaxurl' => admin_url('admin-ajax.php')
        ));
    }

    function programacion_css()
    {
        wp_enqueue_style(
            'programacion_css',
            get_template_directory_uri() . '/css/programacion.css',
            array(),
            hash_file('md5', get_template_directory_uri() . '/css/programacion.css')
        );
    }
}
