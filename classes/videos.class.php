<?php

class Videos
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
            array($this, 'videos_css')
        );
        add_action(
            'template_redirect',
            array($this, 'videos_js')
        );
    }

    function video_links()
    {
        global $wpdb;
        $videos = $wpdb->get_results($wpdb->prepare(
            "SELECT ID, post_date, post_title
			FROM wp_posts
			WHERE post_type = 'video'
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
                        <div class="videos">';
        foreach ($video_links as $video) {
            $videos .= $this->video($video);
        }
        return $videos . '</div> </div>';
    }

    function video($video)
    {
        $video_embed = get_field('video', $video->ID);
        $video = '<div class="video">
                ' . $video_embed . '
            </div>';
        return $video;
    }

    function videos_js()
    {
        wp_enqueue_script(
            'videos_js',
            get_template_directory_uri() . '/js/videos.js',
            array('jquery'),
            hash_file('md5', get_template_directory_uri() . '/js/videos.js'),
            true
        );
        wp_localize_script('videos_js', 'settings', array(
            'ajaxurl' => admin_url('admin-ajax.php')
        ));
    }

    function videos_css()
    {
        wp_enqueue_style(
            'videos_css',
            get_template_directory_uri() . '/css/videos.css',
            array(),
            hash_file('md5', get_template_directory_uri() . '/css/videos.css')
        );
    }
}
