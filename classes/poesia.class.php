<?php

class Poesia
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
		//Setup
		add_action(
			'after_switch_theme',
			array($this, 'create_pages_on_theme_activation')
		);
		add_action(
			'wp_enqueue_scripts',
			array($this, 'bootstrap_css')
		);
		add_action(
			'wp_enqueue_scripts',
			array($this, 'bootstrap_js')
		);
		add_action(
			'wp_enqueue_scripts',
			array($this, 'poesia_styles')
		);
		add_action(
			'wp_enqueue_scripts',
			array($this, 'poesia_js')
		);
		add_action(
			'wp_enqueue_scripts',
			array($this, 'poesia_fonts')
		);
		add_action(
			'wp_enqueue_scripts',
			array($this, 'font_awesome_css')
		);
		add_action(
			'after_setup_theme',
			array($this, 'support_setup')
		);
		add_action(
			'template_redirect',
			array($this, 'scroll_carousel_js')
		);
		add_action(
			'template_redirect',
			array($this, 'scroll_carousel_css')
		);
		add_action(
			'init',
			array($this, 'df_disable_admin_bar')
		);
		add_action(
			'admin_init',
			array($this, 'register_facebook_setting')
		);
		add_action(
			'admin_init',
			array($this, 'register_instagram_setting')
		);
		add_action(
			'admin_init',
			array($this, 'add_social_section')
		);
		add_action(
			'admin_init',
			array($this, 'add_facebook_field')
		);
		add_action(
			'admin_init',
			array($this, 'add_instagram_field')
		);

		//IMAGEN TYPE
		add_action(
			'init',
			array($this, 'imagen_type')
		);
		add_filter(
			'manage_imagen_posts_columns',
			array($this, 'set_custom_edit_imagen_columns')
		);
		add_action(
			'manage_imagen_posts_custom_column',
			array($this, 'custom_imagen_column'),
			10,
			2
		);

		//AFICHE TYPE
		add_action(
			'init',
			array($this, 'afiche_type')
		);
		add_filter(
			'manage_afiche_posts_columns',
			array($this, 'set_custom_edit_afiche_columns')
		);
		add_action(
			'manage_afiche_posts_custom_column',
			array($this, 'custom_afiche_column'),
			10,
			2
		);

		//VIDEO TYPE
		add_action(
			'init',
			array($this, 'video_type')
		);
		add_filter(
			'manage_video_posts_columns',
			array($this, 'set_custom_edit_video_columns')
		);
		add_action(
			'manage_video_posts_custom_column',
			array($this, 'custom_video_column'),
			10,
			2
		);

		//LIBRO TYPE
		add_action(
			'init',
			array($this, 'libro_type')
		);
		add_filter(
			'manage_libro_posts_columns',
			array($this, 'set_custom_edit_libro_columns')
		);
		add_action(
			'manage_libro_posts_custom_column',
			array($this, 'custom_libro_column'),
			10,
			2
		);

		//INVITADO TYPE
		add_action(
			'init',
			array($this, 'invitado_type')
		);
		add_filter(
			'manage_invitado_posts_columns',
			array($this, 'set_custom_edit_invitado_columns')
		);
		add_action(
			'manage_invitado_posts_custom_column',
			array($this, 'custom_invitado_column'),
			10,
			2
		);

		//PROGRAMACION TYPE
		add_action(
			'init',
			array($this, 'programacion_type')
		);
		add_filter(
			'manage_programacion_posts_columns',
			array($this, 'set_custom_edit_programacion_columns')
		);
		add_action(
			'manage_programacion_posts_custom_column',
			array($this, 'custom_programacion_column'),
			10,
			2
		);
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

	function create_pages_on_theme_activation()
	{
		$this->create_page('libros');
		$this->create_page('videos');
		$this->create_page('blog');
		$this->create_page('invitados');
		$this->create_page('programacion');
	}

	private function create_page($new_page_title)
	{
		$new_page_template = $new_page_title . '.php';
		$page_check = get_page_by_title($new_page_title); // Check if the page already exists
		// Store the above data in an array
		$new_page = array(
			'post_type'     => 'page',
			'post_title'    => $new_page_title,
			'post_status'   => 'publish',
		);
		// If the page doesn't already exist, create it
		if (!isset($page_check->ID)) {
			$new_page_id = wp_insert_post($new_page);
			if (!empty($new_page_template)) {
				update_post_meta($new_page_id, '_wp_page_template', $new_page_template);
			}
		}
	}

	function imagen_type()
	{
		$args = array(
			'public' => true,
			'exclude_from_search' => true,
			'publicly_queryable' => false,
			'labels' => array(
				'name'                  => __('Imagenes de inicio'),
				'singular_name'         => __('Imagen de inicio'),
				'menu_name'             => __('Imagenes de inicio'),
				'name_admin_bar'        => __('Imagen de inicio'),
				'all_items'             => __('Todas las imagenes de inicio'),
				'add_new_item'          => __('Agregar nueva imagen de inicio'),
				'new_item'              => __('Nueva imagen de inicio'),
				'edit_item'             => __('Editar imagen de inicio'),
				'not_found'				=> __('No se encontraron imagenes de inicio'),
				'update_item'           => __('Actualizar imagen de inicio'),
				'view_item'             => __('Ver imagen de inicio'),
				'view_items'            => __('Ver imagenes de inicio'),
				'search_items'          => __('Buscar imagen de inicio'),
			),
			'menu_icon' => 'dashicons-cover-image',
			'supports' => array(
				'custom-fields',
				'thumbnail'
			)

		);

		register_post_type('imagen', $args);
	}

	function set_custom_edit_imagen_columns($columns)
	{
		unset($columns['date']);
		unset($columns['title']);
		$columns['imagen'] = __('Imagen');

		return $columns;
	}

	function custom_imagen_column($column, $post_id)
	{
		switch ($column) {

			case 'imagen':
				$imagen = get_the_post_thumbnail($post_id, [500, 200]);
				echo $imagen;
				break;
		}
	}

	function afiche_type()
	{
		$args = array(
			'public' => true,
			'exclude_from_search' => true,
			'publicly_queryable' => false,
			'labels' => array(
				'name'                  => __('Afiches'),
				'singular_name'         => __('Afiche'),
				'menu_name'             => __('Afiches'),
				'name_admin_bar'        => __('Afiche'),
				'all_items'             => __('Todas las afiches'),
				'add_new_item'          => __('Agregar nuevo afiche'),
				'new_item'              => __('Nuevo afiche'),
				'edit_item'             => __('Editar afiche'),
				'not_found'				=> __('No se encontraron afiches'),
				'update_item'           => __('Actualizar afiche'),
				'view_item'             => __('Ver afiche'),
				'view_items'            => __('Ver afiches'),
				'search_items'          => __('Buscar afiche'),
			),
			'menu_icon' => 'dashicons-images-alt2',
			'supports' => array(
				'custom-fields',
				'thumbnail'
			)

		);

		register_post_type('afiche', $args);
	}

	function set_custom_edit_afiche_columns($columns)
	{
		unset($columns['date']);
		unset($columns['title']);
		$columns['año'] = __('Año');
		$columns['afiche'] = __('Afiche');

		return $columns;
	}

	function custom_afiche_column($column, $post_id)
	{
		switch ($column) {

			case 'año':
				$año = get_field('año', $post_id);
				echo $año;
				break;

			case 'afiche':
				$afiche = get_the_post_thumbnail($post_id, [200, 200]);
				echo $afiche;
				break;
		}
	}

	function video_type()
	{
		$args = array(
			'public' => true,
			'exclude_from_search' => true,
			'publicly_queryable' => false,
			'labels' => array(
				'name'                  => __('Videos'),
				'singular_name'         => __('Video'),
				'menu_name'             => __('Videos'),
				'name_admin_bar'        => __('Video'),
				'all_items'             => __('Todas las videos'),
				'add_new_item'          => __('Agregar nuevo video'),
				'new_item'              => __('Nuevo video'),
				'edit_item'             => __('Editar video'),
				'not_found'				=> __('No se encontraron videos'),
				'update_item'           => __('Actualizar video'),
				'view_item'             => __('Ver video'),
				'view_items'            => __('Ver videos'),
				'search_items'          => __('Buscar video'),
			),
			'menu_icon' => 'dashicons-video-alt3',
			'supports' => array(
				'custom-fields'
			)

		);

		register_post_type('video', $args);
	}

	function set_custom_edit_video_columns($columns)
	{
		unset($columns['date']);
		unset($columns['title']);
		$columns['video'] = __('Video');

		return $columns;
	}

	function custom_video_column($column, $post_id)
	{
		switch ($column) {
			case 'video':
				$video = get_field('video', $post_id);
				echo $video;
				break;
		}
	}


	function libro_type()
	{
		$args = array(
			'public' => true,
			'exclude_from_search' => true,
			'publicly_queryable' => false,
			'labels' => array(
				'name'                  => __('Libros'),
				'singular_name'         => __('Libro'),
				'menu_name'             => __('Libros'),
				'name_admin_bar'        => __('Libro'),
				'all_items'             => __('Todas las libros'),
				'add_new_item'          => __('Agregar nuevo libro'),
				'new_item'              => __('Nuevo libro'),
				'edit_item'             => __('Editar libro'),
				'not_found'				=> __('No se encontraron libros'),
				'update_item'           => __('Actualizar libro'),
				'view_item'             => __('Ver libro'),
				'view_items'            => __('Ver libros'),
				'search_items'          => __('Buscar libro'),
			),
			'menu_icon' => 'dashicons-book',
			'supports' => array(
				'custom-fields',
				'title',
				'thumbnail'
			)

		);

		register_post_type('libro', $args);
	}

	function set_custom_edit_libro_columns($columns)
	{
		unset($columns['date']);
		$columns['imagen'] = __('Imagen');

		return $columns;
	}

	function custom_libro_column($column, $post_id)
	{
		switch ($column) {
			case 'imagen':
				$imagen = get_the_post_thumbnail($post_id, [200, 200]);
				echo $imagen;
				break;
		}
	}


	function invitado_type()
	{
		$args = array(
			'public' => true,
			'exclude_from_search' => true,
			'publicly_queryable' => false,
			'labels' => array(
				'name'                  => __('Invitados'),
				'singular_name'         => __('Invitado'),
				'menu_name'             => __('Invitados'),
				'name_admin_bar'        => __('Invitado'),
				'all_items'             => __('Todas las invitados'),
				'add_new_item'          => __('Agregar nuevo invitado'),
				'new_item'              => __('Nuevo invitado'),
				'edit_item'             => __('Editar invitado'),
				'not_found'				=> __('No se encontraron invitados'),
				'update_item'           => __('Actualizar invitado'),
				'view_item'             => __('Ver invitado'),
				'view_items'            => __('Ver invitados'),
				'search_items'          => __('Buscar invitado'),
			),
			'menu_icon' => 'dashicons-groups',
			'supports' => array(
				'custom-fields',
				'thumbnail'
			)

		);

		register_post_type('invitado', $args);
	}

	function set_custom_edit_invitado_columns($columns)
	{
		unset($columns['date']);
		unset($columns['title']);
		$columns['nombre'] = __('Nombre');
		$columns['año'] = __('Año');
		$columns['foto'] = __('Foto');

		return $columns;
	}

	function custom_invitado_column($column, $post_id)
	{
		switch ($column) {
			case 'nombre':
				$nombre = get_field('nombre', $post_id);
				echo $nombre;
				break;
			case 'año':
				$año = get_field('año', $post_id);
				echo $año;
				break;
			case 'foto':
				$foto = get_the_post_thumbnail($post_id, [200, 200]);
				echo $foto;
				break;
		}
	}


	function programacion_type()
	{
		$args = array(
			'public' => true,
			'exclude_from_search' => true,
			'publicly_queryable' => false,
			'labels' => array(
				'name'                  => __('Programaciones'),
				'singular_name'         => __('Programacion'),
				'menu_name'             => __('Programaciones'),
				'name_admin_bar'        => __('Programacion'),
				'all_items'             => __('Todas las programaciones'),
				'add_new_item'          => __('Agregar nueva programacion'),
				'new_item'              => __('Nueva programacion'),
				'edit_item'             => __('Editar programacion'),
				'not_found'				=> __('No se encontraron programaciones'),
				'update_item'           => __('Actualizar programacion'),
				'view_item'             => __('Ver programacion'),
				'view_items'            => __('Ver programaciones'),
				'search_items'          => __('Buscar programacion'),
			),
			'menu_icon' => 'dashicons-calendar-alt',
			'supports' => array(
				'custom-fields',
				'thumbnail',
				'editor'
			)

		);

		register_post_type('programacion', $args);
	}

	function set_custom_edit_programacion_columns($columns)
	{
		unset($columns['date']);
		unset($columns['title']);
		$columns['nombre'] = __('Nombre');
		$columns['frase'] = __('Frase');
		$columns['fecha'] = __('Fecha');

		return $columns;
	}

	function custom_programacion_column($column, $post_id)
	{
		switch ($column) {
			case 'nombre':
				$nombre = get_field('nombre', $post_id);
				echo $nombre;
				break;
			case 'frase':
				$frase = get_field('frase', $post_id);
				echo $frase;
				break;
			case 'fecha':
				$fecha = get_field('fecha', $post_id);
				echo $fecha;
				break;
		}
	}


	// Incluir Css
	function poesia_styles()
	{
		wp_enqueue_style(
			'main_styles',
			get_stylesheet_uri(),
			array(),
			hash_file('md5', get_stylesheet_uri())
		);
	}
	// Incluir Bootstrap CSS
	function bootstrap_css()
	{
		wp_enqueue_style(
			'bootstrap_css',
			'https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css',
			array(),
			'4.1.3'
		);
	}
	function bootstrap_js()
	{
		wp_enqueue_script(
			'popper_js',
			'https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js',
			array(),
			'1.14.3',
			true
		);
		wp_enqueue_script(
			'bootstrap_js',
			'https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js',
			array('jquery', 'popper_js'),
			'4.1.3',
			true
		);
	}
	function font_awesome_css()
	{
		wp_enqueue_style('load-fa', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/css/all.min.css');
	}
	function poesia_fonts()
	{
		wp_enqueue_style('poesia_fonts', 'https://fonts.googleapis.com/css?family=Alegreya:400,700,900|Source+Sans+Pro:400,600,700&display=swap');
	}
	//Consola Log
	function console_log($output)
	{
		$js_code = 'console.log(' . json_encode($output, JSON_HEX_TAG) .
			');';
		$js_code = '<script>' . $js_code . '</script>';

		echo $js_code;
	}

	function error_404()
	{
		global $wp_query;
		$wp_query->set_404();
		status_header(404);
		get_template_part(404);
		exit();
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

	function support_setup()
	{
		//Incluir Thumbnails
		add_theme_support('post-thumbnails');
	}

	function df_disable_admin_bar()
	{

		// for the admin page
		remove_action('admin_footer', 'wp_admin_bar_render', 1000);
		// for the front-end
		remove_action('wp_footer', 'wp_admin_bar_render', 1000);

		// css override for the admin page
		function remove_admin_bar_style_backend()
		{
			echo '<style>body.admin-bar #wpcontent, body.admin-bar #adminmenu { padding-top: 0px !important; }</style>';
		}
		add_filter('admin_head', 'remove_admin_bar_style_backend');

		// css override for the frontend
		function remove_admin_bar_style_frontend()
		{
			echo '<style type="text/css" media="screen">
			html { margin-top: 0px !important; }
			* html body { margin-top: 0px !important; }
			</style>';
		}
		add_filter('wp_head', 'remove_admin_bar_style_frontend', 99);
	}

	function register_facebook_setting()
	{
		$args = array(
			'sanitize_callback' => 'sanitize_text_field',
		);
		register_setting('general', 'facebook', $args);
	}
	function register_instagram_setting()
	{
		$args = array(
			'sanitize_callback' => 'sanitize_text_field',
		);
		register_setting('general', 'instagram', $args);
	}
	function add_social_section()
	{
		add_settings_section(
			'social',                   // Section ID
			'Social',  // Section title
			array($this, 'social_description'), // Section callback function
			'general'                          // Settings page slug
		);
	}
	function social_description()
	{
		echo 'Links de redes sociales';
	}
	function add_facebook_field()
	{
		add_settings_field(
			'facebook',       // Field ID
			'Facebook',       // Field title 
			array($this, 'facebook_field'), // Field callback function
			'general',                    // Settings page slug
			'social'               // Section ID
		);
	}
	function add_instagram_field()
	{
		add_settings_field(
			'instagram',       // Field ID
			'Instagram',       // Field title 
			array($this, 'instagram_field'), // Field callback function
			'general',                    // Settings page slug
			'social'               // Section ID
		);
	}
	function facebook_field()
	{
		echo '<label for="facebook">
				<input id="facebook" type="text" style="width: 80%;" name="facebook" value="' . get_option('facebook') . '" placeholder="https://www.facebook.com/festival">
			</label>';
	}
	function instagram_field()
	{
		echo '<label for="instagram">
				<input id="instagram" type="text" style="width: 80%;" name="instagram" value="' . get_option('instagram') . '" placeholder="https://www.instagram.com/festival/">
			</label>';
	}

	function single()
	{
		$blog = Blog::getInstance();
		$single = '<div class="post-header">
						<img class="post-imagen" src="' . get_the_post_thumbnail_url() . '" />
						<div class="post-titulo-wrapper ' . $blog->header_color() . '">
							<h1 class="post-titulo">' . get_the_title() . '</h1>
						</div>
					</div>
					<div class="contenido-post d-flex justify-content-center">
						<div class="post-content">
							' . get_the_content() . '
						</div>
					</div>
					' . $blog->relacionadas(get_the_ID());
		return $single;
	}

	function scroll_carousel_js()
	{
		if (is_home() || is_single()) {
			wp_enqueue_script(
				'scroll_carousel_js',
				get_template_directory_uri() . '/js/scroll_carousel.js',
				array('jquery'),
				hash_file('md5', get_template_directory_uri() . '/js/scroll_carousel.js'),
				true
			);
		}
	}
	function scroll_carousel_css()
	{
		if (is_home() || is_single()) {
			wp_enqueue_style(
				'scroll_carousel_css',
				get_template_directory_uri() . '/css/scroll_carousel.css',
				array(),
				hash_file('md5', get_template_directory_uri() . '/css/scroll_carousel.css')
			);
		}
	}
	function poesia_js()
	{
		wp_enqueue_script(
			'poesia_js',
			get_template_directory_uri() . '/js/poesia.js',
			array('jquery'),
			hash_file('md5', get_template_directory_uri() . '/js/poesia.js'),
			true
		);
	}
}
