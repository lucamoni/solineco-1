<?php
$controls = [];

$controls['titleTypography'] = [
	'label' => esc_html__( 'Title typography', 'bricks' ),
	'type' => 'typography',
	'css' => [
		[
			'property' => 'font',
			'selector' => '.post-title',
		],
	],
	'inline' => true,
	'small' => true,
];

$controls['metaTypography'] = [
	'label' => esc_html__( 'Meta typography', 'bricks' ),
	'type' => 'typography',
	'css' => [
		[
			'property' => 'font',
			'selector' => '.post-meta',
		],
	],
	'inline' => true,
	'small' => true,
];

$controls['excerptTypography'] = [
	'label' => esc_html__( 'Excerpt typography', 'bricks' ),
	'type' => 'typography',
	'css' => [
		[
			'property' => 'font',
			'selector' => '.post-excerpt',
		],
	],
	'inline' => true,
	'small' => true,
];

$controls['contentBackground'] = [
	'label' => esc_html__( 'Content background', 'bricks' ),
	'type' => 'color',
	'css' => [
		[
			'property' => 'background-color',
			'selector' => '.post-content',
		],
	],
	'inline' => true,
	'small' => true,
];

$controls['contentPadding'] = [
	'label' => esc_html__( 'Content padding', 'bricks' ),
	'type' => 'dimensions',
	'css' => [
		[
			'property' => 'padding',
			'selector' => '.post-content',
		],
	],
];

return [
	'name' => 'related-posts',
	'controls' => $controls,
	'cssSelector' => '.bricks-element-related-posts',
];
