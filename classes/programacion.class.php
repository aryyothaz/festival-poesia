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
        $imagen = get_the_post_thumbnail_url($info_programacion->ID);
        $nombre = get_post_meta($info_programacion->ID, 'nombre', true);
        $fecha = get_post_meta($info_programacion->ID, 'fecha', true);
        $frase = get_post_meta($info_programacion->ID, 'frase', true);
        $poetas = get_post_meta($info_programacion->ID, 'poetas', true);
        $actividades = get_post_meta($info_programacion->ID, 'actividades', true);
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
        // CATEGORIA 8 ES LA DE PROGRAMACIONES
        $poesia = Poesia::getInstance();
        $term_query = $poesia->term_query(8);
        $info = $wpdb->get_results($wpdb->prepare(
            "SELECT ID, post_title, post_content
			FROM " . $term_query . "
			WHERE post_type = 'post'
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
