<?php

class Blog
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
            'wp_ajax_busqueda',
            array($this, 'busqueda')
        );
        add_action(
            'wp_ajax_nopriv_busqueda',
            array($this, 'busqueda')
        );
        add_action(
            'template_redirect',
            array($this, 'blog_css')
        );
        add_action(
            'template_redirect',
            array($this, 'blog_js')
        );
    }

    function info_invitados()
    {
        global $wpdb;
        // CATEGORIA 6 ES LA DE INVITADOS
        $poesia = Poesia::getInstance();
        $term_query = $poesia->term_query(6);
        $info = $wpdb->get_results($wpdb->prepare(
            "SELECT ID
			FROM " . $term_query . "
			WHERE post_type = 'post'
            AND post_status='publish'",
            0
        ));
        return $info;
    }

    function colores()
    {
        $colores = array(
            "942d53",
            "cb651d",
            "b8376a",
            "c0351c"
        );
        return $colores;
    }

    function invitados()
    {
        $info_invitados = $this->info_invitados();
        $colores = $this->colores();
        $invitados = '<div class="invitados">';
        $indice = 0;
        foreach ($info_invitados as $info_invitado) {
            $color = $colores[$indice % count($colores)];
            $direccion = $this->direccion($indice);
            $invitados .= $this->invitado($info_invitado, $color, $direccion);
            $indice++;
        }
        return $invitados . '</div>';
    }

    function direccion($indice)
    {
        if ($indice % 2 != 0)
            $direccion = 'rtl';
        else
            $direccion = 'ltr';
        return $direccion;
    }

    function invitado($info_invitado, $color, $direccion)
    {
        $genero = get_post_meta($info_invitado->ID, 'genero', true);
        $nombre = get_post_meta($info_invitado->ID, 'nombre', true);
        $ciudad = get_post_meta($info_invitado->ID, 'ciudad', true);
        $año = get_post_meta($info_invitado->ID, 'año', true);
        $biografia = get_post_meta($info_invitado->ID, 'biografia', true);
        if ($genero == 'masculino') {
            $invitado_genero = 'Invitado';
        } else {
            $invitado_genero = 'Invitada';
        }
        $imagen = get_the_post_thumbnail_url($info_invitado->ID);
        $invitado = '<div class="invitado-wrapper">
                        <div class="invitado" style="direction:' . $direccion . ';">
                            <div class="invitado-foto">
                                <div class="foto-ratio-wrapper">
                                    <img class="imagen-invitado" src= "' . $imagen . '"/>
                                </div>
                            </div>
                            <div class="invitado-info-wrapper">
                                <div class="invitado-info">
                                    <span class="invitado-genero" style="background-color:#' . $color . ';">' . $invitado_genero . '</span>
                                    <p class="invitado-nombre" style="color:#' . $color . ';">' . $nombre . '</p>
                                    <p class="invitado-nacimiento" style="color:#' . $color . ';">(' . $ciudad . ', ' . $año . ')</p>
                                    <p class="invitado-biografia">' . $biografia . '</div>
                                </div>
                            </div>
                        </div>';
        return $invitado;
    }

    function info_entradas()
    {
        global $wpdb;
        // CATEGORIA 7 ES LA DE ENTRADAS
        $poesia = Poesia::getInstance();
        $term_query = $poesia->term_query(7);
        $info = $wpdb->get_results($wpdb->prepare(
            "SELECT ID, post_content, post_title
			FROM " . $term_query . "
			WHERE post_type = 'post'
            AND post_status='publish'
            LIMIT 10",
            0
        ));
        return $info;
    }

    function entradas($info_entradas)
    {
        $entradas = '<div class="entradas">';
        foreach ($info_entradas as $info_entrada) {
            $entradas .= $this->entrada($info_entrada);
        }
        return $entradas . '</div>';
    }

    function entrada($info_entrada)
    {
        $imagen = get_the_post_thumbnail_url($info_entrada->ID);
        $url = get_post_permalink($info_entrada->ID);
        $content = $info_entrada->post_content;
        $titulo = $info_entrada->post_title;
        $entrada = '<div class="entrada">
                        <a href="' . $url . '" class="entrada-foto">
                            <div class="foto-ratio-wrapper">
                                <img class="imagen-entrada" src= "' . $imagen . '"/>
                            </div>
                        </a>
                        <div class="entrada-content-wrapper">
                                <span class="post-titulo">' . $titulo . '</span>
                                ' . $content . '
                        </div>
                        
                        <a href="' . $url . '" class="leer naranja">Leer +</a>
                    </div>';
        return $entrada;
    }

    function blog()
    {
        $imagen = get_theme_file_uri("/images/blog-logo.png");
        $blog = '<div id="blog-barra" class="d-flex justify-content-between align-items-center">
                    <img class="imagen-blog" src= "' . $imagen . '"/>
                    <div class="busqueda flex-grow-1 d-flex justify-content-center algin-items-center">
                        <input class="barra-busqueda " type="search">
                        <button class="btn-busqueda btn-transparente"><i class="fas fa-search"></i></button>
                    </div>
                </div>';


        $blog .= $this->entradas($this->info_entradas());
        return $blog;
    }

    function busqueda()
    {
        global $wpdb;
        $poesia = Poesia::getInstance();
        $term_query = $poesia->term_query(7);
        $busqueda = $_POST['busqueda'];
        $busqueda = '%' . $busqueda . '%';
        $entradas = $wpdb->get_results($wpdb->prepare(
            "SELECT ID, post_content FROM " . $term_query . "
			WHERE post_title LIKE %s
            OR post_content LIKE %s",
            $busqueda,
            $busqueda
        ));
        if (count($entradas) > 0)
            wp_send_json_success($this->entradas($entradas));
        else
            wp_send_json_success($this->nada_aqui());
    }

    function info_relacionadas($post_id)
    {
        global $wpdb;
        $poesia = Poesia::getInstance();
        $term_query = $poesia->term_query(7);
        $entradas = $wpdb->get_results($wpdb->prepare(
            "SELECT ID, post_title FROM " . $term_query . "
			WHERE ID != %d
            ORDER BY post_date DESC
            LIMIT 8",
            $post_id
        ));
        return $entradas;
    }

    function relacionadas($post_id)
    {
        $entradas = '<div class="relacionadas-wrapper">
        <h2 class="relacionadas-titulo">Notas relacionadas</h2>';
        $entradas .= $this->relacionadas_carousel($post_id);
        return $entradas . '</div>';
    }

    function relacionada($info_relacionada)
    {
        $imagen = get_the_post_thumbnail_url($info_relacionada->ID);
        $url = get_post_permalink($info_relacionada->ID);
        $titulo = $info_relacionada->post_title;
        $relacionada = '<div class="relacionada  d-flex flex-column align-items-center">
                    <div class="imagen-relacionada-wrapper">
                        <a href="' . $url . '">
                        <img class="imagen-relacionada" src= "' . $imagen . '"/>
                        </a>
                    </div>
                    <span class="relacionada-titulo">' . $titulo . '</span>
                </div>';
        return $relacionada;
    }

    function relacionadas_carousel($post_id)
    {
        $info_entradas = $this->info_relacionadas($post_id);
        $carousel = '<div class="scrollable-carousel d-flex">
						<div id="relacionadas" class="scrollable-carousel-container posts-carousel d-flex align-items-center flex-grow-1">
							<div class="scrollable-carousel-scrollable d-flex">';
        foreach ($info_entradas as $info_entrada) {
            $carousel .= $this->relacionada($info_entrada);
        }

        return $carousel . $this->relacionadas_controls();
    }

    function relacionadas_controls()
    {
        $carousel_controls = '</div></div>
								<span draggable="false" class="scrollable-carousel-control scrollable-carousel-back align-items-center justify-content-center" data-scroll-modifier="-1" data-carousel="#relacionadas">
                                    <i class="fas fa-chevron-left d-flex align-items-center justify-content-center"></i>
								</span>
								<span draggable="false" class="scrollable-carousel-control scrollable-carousel-forward align-items-center justify-content-center" data-scroll-modifier="1" data-carousel="#relacionadas">
							    	<i class="fas fa-chevron-right d-flex align-items-center justify-content-center"></i>
							    </span>
				            </div>';
        return $carousel_controls;
    }

    function nada_aqui()
    {
        $nada_aqui = '<div class="entradas nada-aqui">
                        <span class="not-found">No se encontró nada en el blog que coincida con la busqueda.</span>
                    </div>';
        return $nada_aqui;
    }

    function header_color()
    {
        $colores = array(
            "b-magenta",
            "b-fucsia",
            "b-naranja",
            "b-verde"
        );
        return $colores[rand(0, 3)];
    }

    function blog_js()
    {
        wp_enqueue_script(
            'blog_js',
            get_template_directory_uri() . '/js/blog.js',
            array('jquery'),
            hash_file('md5', get_template_directory_uri() . '/js/blog.js'),
            true
        );
        wp_localize_script('blog_js', 'settings', array(
            'ajaxurl' => admin_url('admin-ajax.php')
        ));
    }

    function blog_css()
    {
        wp_enqueue_style(
            'blog_css',
            get_template_directory_uri() . '/css/blog.css',
            array(),
            hash_file('md5', get_template_directory_uri() . '/css/blog.css')
        );
    }
}
