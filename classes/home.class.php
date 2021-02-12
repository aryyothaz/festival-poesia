<?php

class Home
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
            array($this, 'home_css')
        );
        add_action(
            'template_redirect',
            array($this, 'home_js')
        );
    }

    function imagenes_carousel()
    {
        global $wpdb;
        // CATEGORIA 2 ES LA DE IMAGENES DE INICIO
        $term_query = $this->term_query(2);
        $imagenes = $wpdb->get_results($wpdb->prepare(
            "SELECT ID
			FROM " . $term_query . "
			WHERE post_type = 'post'
			AND post_status='publish'",
            0
        ));
        return $imagenes;
    }

    function imagenes_afiches()
    {
        global $wpdb;
        // CATEGORIA 3 ES LA DE AFICHES
        $term_query = $this->term_query(3);
        $imagenes = $wpdb->get_results($wpdb->prepare(
            "SELECT ID, post_title
			FROM " . $term_query . "
			WHERE post_type = 'post'
            AND post_status='publish'
            ORDER BY post_title DESC",
            0
        ));
        return $imagenes;
    }

    function term_query($term)
    {
        global $wpdb;
        $pre = $wpdb->prefix;
        $term_query = $pre . 'posts';
        if ($term != 0) {
            $term_query = "(SELECT * FROM " . $pre . "posts
			JOIN " . $pre . "term_relationships
			ON " . $pre . "term_relationships.object_id = " . $pre . "posts.ID
			WHERE " . $pre . "term_relationships.term_taxonomy_id = " . $term . ") posts";
        }
        return $term_query;
    }

    function colores()
    {
        $colores = array(
            "942d53",
            "b8376a",
            "c0351c",
            "cb651d"
        );
        return $colores;
    }

    function afiches()
    {
        $items = $this->imagenes_afiches();
        $colores = $this->colores();
        $carousel = '<div class="scrollable-carousel d-flex">
						<div id="afiches" class="scrollable-carousel-container posts-carousel d-flex align-items-center flex-grow-1">
							<div class="scrollable-carousel-scrollable d-flex">';
        $indice = 0;
        foreach ($items as $key => $post) {
            $color = $colores[$indice % count($colores)];
            if ($key === array_key_last($items))
                $carousel .= $this->imagen_scroll($post, true, $color);
            else
                $carousel .= $this->imagen_scroll($post, false, $color);
            $indice++;
        }

        return $carousel . $this->afiches_controls();
    }

    function afiches_controls()
    {
        $carousel_controls = '</div></div>
								<span draggable="false" class="scrollable-carousel-control scrollable-carousel-back align-items-center justify-content-center" data-scroll-modifier="-1" data-carousel="#afiches">
                                    <i class="fas fa-chevron-left d-flex align-items-center justify-content-center"></i>
								</span>
								<span draggable="false" class="scrollable-carousel-control scrollable-carousel-forward align-items-center justify-content-center" data-scroll-modifier="1" data-carousel="#afiches">
							    	<i class="fas fa-chevron-right d-flex align-items-center justify-content-center"></i>
							    </span>
				            </div>';
        return $carousel_controls;
    }
    function imagen_scroll($post_id, $ultima, $color)
    {
        $año = get_the_title($post_id->ID);
        $imagen = get_the_post_thumbnail_url($post_id);
        if (!$ultima) {
            $linea = '<line x1="15" y1="16" x2="202" y2="16" stroke="#' . $color . '" stroke-width="3" />';
        }
        $imagen_scroll = '<div class="scroll-item d-flex flex-column align-items-center">
                            <div class="imagen-scroll-wrapper">
                                <a href="' . $imagen . '" data-lightbox="imagen-' . $post_id->ID . '">
                                <img class="imagen-scroll" src= "' . $imagen . '"/>
                                </a>
                            </div>
                            <svg class="circulinea" width="202" height="32">
                                <circle cx="9" cy="16" r="6" stroke="#' . $color . '" stroke-width="3" fill="none" />
                                ' . $linea . '
                            </svg>
                            <span class="año" style="color:#' . $color . ';">' . $año . '</span>
                        </div>';
        return $imagen_scroll;
    }

    function imagen_bootstrap($post_id, $active)
    {
        $imagen = get_the_post_thumbnail_url($post_id);
        $imagen_scroll = '<div class="carousel-item ' . $active . '">
                            <div class="imagen-wrapper">
						    	<div class="imagen-ratio-wrapper">
                                    <img class="imagen-bootstrap d-block w-100" src= "' . $imagen . '">
						    	</div>
						    </div>
                        </div>';
        return $imagen_scroll;
    }

    function bootstrap_carousel()
    {
        $items = $this->imagenes_carousel();
        $carousel = '<div id="imagenes-principales" class="carousel slide seccion" data-ride="carousel">
                        <div class="carousel-inner">';
        foreach ($items as $key => $post) {
            if ($key === array_key_first($items))
                $carousel .= $this->imagen_bootstrap($post, 'active');
            else
                $carousel .= $this->imagen_bootstrap($post, '');
        }
        return $carousel . '</div> </div>';
    }

    function texto_inicial()
    {
        $texto = '<div class="texto-inicial">
                    <p class="texto-principal primera-letra-grande">
                        Este año el <span class="texto-resaltado">Festival de Poesía Latinoamericana de Bahía Blanca 
                        cumple su décimo aniversario</span>. Como todos sabemos, pensar en este 
                        contexto en un evento que trae 14 invitados de distintos países 
                        y que consiste en reuniones con público, comidas compartidas, 
                        actividades en Museos y espacios de UNS, es imposible. Por 
                        este motivo, replanteamos los objetivos para este 2020, para 
                        que los 10 años del festival sigan siendo un evento destacado 
                        para la cultura de la ciudad.
                    </p>
                    <p class="texto-principal">
                        Desde su primera edición el festival se realizó con el apoyo 
                        del Instituto Cultural de Bahía Blanca y la Universidad Nacional 
                        del Sur, además del apoyo del Consulado de Chile, la Cooperativa 
                        Obrera, y distintos programas de los países de Latinoamérica que 
                        nos permiten contar con los invitados internacionales. 
                    </p>
                    <h2 class="titulo-principal">
                        Para continuar por ese camino nos proponemos
                    </h2>
                    <div class="puntos-principales">
                        <div class="punto-principal">
                            <span class="punto-principal-numero">
                                1
                            </span>
                            <p class="punto-principal-texto">
                                Continuar con el programa de Poesía en las Escuelas que se 
                                realiza a través de Extensión Universitaria de manera virtual, 
                                apoyando en este momento tan complejo al trabajo de docentes 
                                facilitando material en video para trabajar en clase. 
                            </p>
                        </div>
                        <div class="punto-principal">
                            <span class="punto-principal-numero">
                                2
                            </span>
                            <p class="punto-principal-texto">
                                Sostener la presencia de autores de Latinoamérica, invitando 
                                a realizar actividades virtuales a escritores que por razones 
                                de distancia o falta de fondos no pudimos invitar en ediciones 
                                anteriores (como sucedió en 2018 con la participación de 
                                Ernesto Cardenal, que no podía viajar por cuestiones de salud 
                                y nos envió su lectura en video).
                            </p>
                        </div>
                        <div class="punto-principal">
                            <span class="punto-principal-numero">
                                3
                            </span>
                            <p class="punto-principal-texto">
                                Mantener relación con los Museos Municipales planificando 
                                actividades en conjunto.
                            </p>
                        </div>
                        <div class="punto-principal">
                            <span class="punto-principal-numero">
                                4
                            </span>
                            <p class="punto-principal-texto">
                                Recapitular estos diez años 
                                pidiéndole que participen virtualmente a nuestros invitados 
                                más destacados de estos diez años, tanto poetas como músicos; 
                                además los últimos cuatro años realizamos un registro audiovisual 
                                del festival que pretendemos volcarlo en un pequeño documental.
                            </p>
                        </div>
                        <div class="punto-principal">
                            <span class="punto-principal-numero">
                                5
                            </span>
                            <p class="punto-principal-texto">
                                Por último, aprovechar los 10 años para lanzar la página web del 
                                festival, proyecto que nunca pudimos concretar hasta el momento. 
                                Esto sería de gran importancia porque nos permitiría conformar 
                                un archivo donde esté disponible toda la información de los 
                                invitados que pasaron por la ciudad, las antologías que publicamos, 
                                los registros fotográficos, los programas, los videos, etc.
                            </p>
                        </div>
                    </div>
                </div>';
        return $texto;
    }

    function video_links()
    {
        global $wpdb;
        // CATEGORIA 4 ES LA DE VIDEOS
        $term_query = $this->term_query(4);
        $videos = $wpdb->get_results($wpdb->prepare(
            "SELECT ID, post_date, post_title
			FROM " . $term_query . "
			WHERE post_type = 'post'
            AND post_status='publish'
            ORDER BY post_date DESC",
            0
        ));
        return $videos;
    }

    function videos()
    {
        $video_links = $this->video_links();
        $videos = '<div class="videos-wrapper">
                        <div class="videos">
                            <div class="video">
                                <iframe width="560" height="315" src="https://www.youtube.com/embed/' . $video_links[0]->post_title . '" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                            </div>
                            <div class="video">
                                <iframe width="560" height="315" src="https://www.youtube.com/embed/' . $video_links[1]->post_title . '" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                            </div>
                        </div>
                        <div class="d-flex justify-content-center">
                            <a class="barra-link naranja" href="' . get_site_url(null, '/videos') . '">+ Videos</a>
                        </div>
                    </div>';
        return $videos;
    }

    function home_js()
    {
        wp_enqueue_script(
            'home_js',
            get_template_directory_uri() . '/js/home.js',
            array('jquery'),
            hash_file('md5', get_template_directory_uri() . '/js/home.js'),
            true
        );
        wp_localize_script('home_js', 'settings', array(
            'ajaxurl' => admin_url('admin-ajax.php')
        ));
        wp_enqueue_script(
            'lightbox_js',
            get_template_directory_uri() . '/js/lightbox.min.js',
            array('jquery'),
            hash_file('md5', get_template_directory_uri() . '/js/lightbox.min.js'),
            true
        );
    }

    function home_css()
    {
        wp_enqueue_style(
            'home_css',
            get_template_directory_uri() . '/css/home.css',
            array(),
            hash_file('md5', get_template_directory_uri() . '/css/home.css')
        );
        wp_enqueue_style(
            'lightbox_css',
            get_template_directory_uri() . '/css/lightbox.min.css',
            array(),
            hash_file('md5', get_template_directory_uri() . '/css/lightbox.min.css')
        );
    }
}
