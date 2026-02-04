<?php

function pmi_enqueue_styles() {
    // Carrega a folha de estilo principal.
    wp_enqueue_style( 'pmi-styles', get_stylesheet_uri());
    // Carrega função para Google Fonts abaixo
    wp_enqueue_style( 'pmi_fonts', 'https://fonts.googleapis.com/css?family=Roboto:300,400,500,700|Roboto+Slab:400,700|Material+Icons', array(), null );
	// Carrega Bootstrap CSS
    wp_enqueue_style( 'b5-styles', get_stylesheet_directory_uri().'/assets/bootstrap/css/bootstrap.min.css', array(), null );
    // Carrega Fontawesome (OTF)
	    
	//Scripts
	wp_deregister_script('jquery');
	wp_enqueue_script('jQ3', get_template_directory_uri().'/js/jquery-3.7.1.min.js', array(), null, false);	
	wp_enqueue_script('fullscreen', get_template_directory_uri().'/js/jquery.fullscreen.min.js', array(), null, false);
	wp_enqueue_script('nosleep', get_template_directory_uri().'/js/NoSleep.min.js', array(), null, false);
	// Carrega Bootstrap JS
	wp_enqueue_script('b5-js', get_template_directory_uri().'/assets/bootstrap/js/bootstrap.min.js', array(), null, false);	

	wp_enqueue_script('video-play', get_template_directory_uri(  ).'/js/jquery.video.min.js', array(), null, false);
	
	wp_enqueue_script('offline', get_template_directory_uri(  ).'/js/offline.min.js', array(), null, false);
	wp_enqueue_script( 'wlock', get_template_directory_uri().'/js/start_lock.min.js', array(), null, true );

	wp_enqueue_script('ajax_js', get_stylesheet_directory_uri() . '/js/ajax.js', array(), null, false);
	wp_localize_script('ajax_js', 'ajax_post', array('ajaxurl' => admin_url('admin-ajax.php')));
    
}
add_action( 'wp_enqueue_scripts', 'pmi_enqueue_styles' );

function wpdocs_selectively_enqueue_admin_script( $hook ) {
    wp_enqueue_script( 'admin', get_template_directory_uri().'/js/admin.js', array(), null, true );
	wp_enqueue_script( 'admin', get_template_directory_uri(  ).'/js/video_duration.js', array(), null, true );
}
add_action( 'admin_enqueue_scripts', 'wpdocs_selectively_enqueue_admin_script' );


/*
	 * Permite que o WP mostre o título do documento*/
	add_theme_support( 'title-tag' );

	// Determina os tamanhos das imagens
    add_theme_support( 'post-thumbnails' );
	set_post_thumbnail_size( 384, 216, true );
	add_image_size('small', 384, 216, true );
	add_image_size( 'sm-pn',230,153,true);


	show_admin_bar(false);
require_once( __DIR__ . '/inc/post-types.php');
require_once( __DIR__ . '/inc/ajax.php');
require_once( __DIR__ . '/inc/preload.php');
require_once( __DIR__ . '/inc/acfields.php');
require_once( __DIR__ . '/inc/client_id.php');

//Remove o menu de criação de páginas
function remove_menus(){
	remove_menu_page( 'edit.php?post_type=page' );
	remove_menu_page( 'edit-comments.php' );                    //Pages
}
add_action( 'admin_menu', 'remove_menus' );

// Proibe comentários em todos os posts
function pmi_remove_comment_support() {
	remove_post_type_support( 'post', 'comments' );
}
add_action( 'init', 'pmi_remove_comment_support', 100 );

?>