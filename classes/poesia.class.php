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
