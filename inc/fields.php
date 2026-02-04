<?php

add_action( 'acf/include_fields', function() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group( array(
	'key' => 'group_64d3caebb462e',
	'title' => 'Arquivos de mídia',
	'fields' => array(
		array(
			'key' => 'field_64d3caeb5fb51',
			'label' => 'Arquivo de mídia',
			'name' => 'media_file',
			'aria-label' => '',
			'type' => 'file',
			'instructions' => '',
			'required' => 1,
			'conditional_logic' => 0,
			'wrapper' => array(
				'width' => '100',
				'class' => '',
				'id' => '',
			),
			'return_format' => 'array',
			'library' => 'all',
			'min_size' => '',
			'max_size' => '',
			'mime_types' => 'mp4, jpg, png, avi, webM, webP, ogv',
		),
		array(
			'key' => 'field_64d3cc076a8ed',
			'label' => 'Duração',
			'name' => 'duracao',
			'aria-label' => '',
			'type' => 'range',
			'instructions' => 'Defina a duração da exibição do slide.',
			'required' => 0,
			'conditional_logic' => array(
				array(
					array(
						'field' => 'field_64d3caeb5fb51',
						'operator' => '!=empty',
					),
				),
			),
			'wrapper' => array(
				'width' => '',
				'class' => '',
				'id' => '',
			),
			'default_value' => 10,
			'min' => 10,
			'max' => 180,
			'step' => '',
			'prepend' => '',
			'append' => 'segundos',
		),
		array(
			'key' => 'field_65453c04f10e2',
			'label' => 'Player',
			'name' => 'player',
			'aria-label' => '',
			'type' => 'relationship',
			'instructions' => '',
			'required' => 0,
			'conditional_logic' => 0,
			'wrapper' => array(
				'width' => '',
				'class' => '',
				'id' => '',
			),
			'post_type' => array(
				0 => 'player',
			),
			'post_status' => array(
				0 => 'publish',
			),
			'taxonomy' => '',
			'filters' => array(
				0 => 'post_type',
			),
			'return_format' => 'id',
			'min' => '',
			'max' => '',
			'elements' => '',
			'bidirectional' => 0,
			'bidirectional_target' => array(
			),
		),
	),
	'location' => array(
		array(
			array(
				'param' => 'post_type',
				'operator' => '==',
				'value' => 'post',
			),
		),
	),
	'menu_order' => 0,
	'position' => 'normal',
	'style' => 'default',
	'label_placement' => 'top',
	'instruction_placement' => 'label',
	'hide_on_screen' => '',
	'active' => true,
	'description' => '',
	'show_in_rest' => 0,
) );

	acf_add_local_field_group( array(
	'key' => 'group_654536b946139',
	'title' => 'Configurações do player',
	'fields' => array(
		array(
			'key' => 'field_654536b94d104',
			'label' => 'Orientação',
			'name' => 'orientacao',
			'aria-label' => '',
			'type' => 'radio',
			'instructions' => '',
			'required' => 0,
			'conditional_logic' => 0,
			'wrapper' => array(
				'width' => '',
				'class' => '',
				'id' => '',
			),
			'choices' => array(
				'horizontal' => 'Horizontal',
				'90deg' => '90º',
				'270deg' => '270º',
			),
			'default_value' => '',
			'return_format' => 'array',
			'allow_null' => 0,
			'other_choice' => 0,
			'layout' => 'vertical',
			'save_other_choice' => 0,
		),
		array(
			'key' => 'field_6773e0af499b2',
			'label' => 'Feeds RSS',
			'name' => 'feeds_rss',
			'aria-label' => '',
			'type' => 'repeater',
			'instructions' => '',
			'required' => 0,
			'conditional_logic' => 0,
			'wrapper' => array(
				'width' => '',
				'class' => '',
				'id' => '',
			),
			'layout' => 'row',
			'pagination' => 0,
			'min' => 0,
			'max' => 0,
			'collapsed' => '',
			'button_label' => 'Adicionar linha',
			'rows_per_page' => 20,
			'sub_fields' => array(
				array(
					'key' => 'field_6773e0e7499b3',
					'label' => 'URL do feed',
					'name' => 'feed_url',
					'aria-label' => '',
					'type' => 'url',
					'instructions' => '',
					'required' => 0,
					'conditional_logic' => 0,
					'wrapper' => array(
						'width' => '',
						'class' => '',
						'id' => '',
					),
					'default_value' => '',
					'placeholder' => '',
					'parent_repeater' => 'field_6773e0af499b2',
				),
				array(
					'key' => 'field_6773e119499b4',
					'label' => 'Items',
					'name' => 'feed_items',
					'aria-label' => '',
					'type' => 'number',
					'instructions' => '',
					'required' => 0,
					'conditional_logic' => array(
						array(
							array(
								'field' => 'field_6773e0e7499b3',
								'operator' => '!=empty',
							),
						),
					),
					'wrapper' => array(
						'width' => '',
						'class' => '',
						'id' => '',
					),
					'default_value' => '',
					'min' => 1,
					'max' => 5,
					'placeholder' => '',
					'step' => '',
					'prepend' => '',
					'append' => '',
					'parent_repeater' => 'field_6773e0af499b2',
				),
			),
		),
	),
	'location' => array(
		array(
			array(
				'param' => 'post_type',
				'operator' => '==',
				'value' => 'player',
			),
		),
	),
	'menu_order' => 0,
	'position' => 'normal',
	'style' => 'default',
	'label_placement' => 'top',
	'instruction_placement' => 'label',
	'hide_on_screen' => '',
	'active' => true,
	'description' => '',
	'show_in_rest' => 0,
) );
} );

add_action( 'acf/init', function() {
	acf_add_options_page( array(
	'page_title' => 'Configurações da instalação',
	'menu_slug' => 'configuracoes-da-instalacao',
	'position' => '',
	'redirect' => false,
) );
} );

?>