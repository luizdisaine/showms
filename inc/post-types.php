<?php 
add_action( 'init', 'cp_change_post_object' );
// Change dashboard Posts to Slides
function cp_change_post_object() {
    $get_post_type = get_post_type_object('post');
    $labels = $get_post_type->labels;
        $labels->name = 'Slides';
        $labels->singular_name = 'Slide';
        $labels->add_new = 'Adicionar slide';
        $labels->add_new_item = 'Adicionar slide';
        $labels->edit_item = 'Editar slide';
        $labels->new_item = 'Slide';
        $labels->view_item = 'Ver slide';
        $labels->search_items = 'Procurar slide';
        $labels->not_found = 'Nenhum slide encontrado';
        $labels->not_found_in_trash = 'Nenhum slide na lixeira';
        $labels->all_items = 'Todos os slides';
        $labels->menu_name = 'Slides';
        $labels->name_admin_bar = 'Slides';
}

function wpdocs_custom_init() {
	remove_post_type_support( 'post', 'excerpt' );
	remove_post_type_support( 'post', 'editor' );
}
add_action( 'init', 'wpdocs_custom_init' );
