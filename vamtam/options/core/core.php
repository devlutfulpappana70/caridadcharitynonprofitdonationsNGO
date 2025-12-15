<?php

/**
 * Controls attached to core sections
 *
 * @package vamtam/caridad
 */


return array(
	array(
		'label'     => esc_html__( 'Header Logo Type', 'caridad' ),
		'id'        => 'header-logo-type',
		'type'      => 'switch',
		'transport' => 'postMessage',
		'section'   => 'title_tagline',
		'choices'   => array(
			'image'      => esc_html__( 'Image', 'caridad' ),
			'site-title' => esc_html__( 'Site Title', 'caridad' ),
		),
		'priority' => 8,
	),
);


