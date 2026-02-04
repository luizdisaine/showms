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
	'key' => 'group_679e16daed794',
	'title' => 'Orientação do stream',
	'fields' => array(
		array(
			'key' => 'field_679e16db023a1',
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
				'270deg' => '90º (Anti-horário)',
			),
			'default_value' => '',
			'return_format' => 'value',
			'allow_null' => 0,
			'other_choice' => 0,
			'layout' => 'vertical',
			'save_other_choice' => 0,
		),
	),
	'location' => array(
		array(
			array(
				'param' => 'options_page',
				'operator' => '==',
				'value' => 'configuracoes-do-stream',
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
	'page_title' => 'Configurações do stream',
	'menu_slug' => 'configuracoes-do-stream',
	'position' => '',
	'redirect' => false,
) );
} );
?>
