<?php
/**
 * ACF block render: Opening hours.
 *
 * @package Rise_&_Flour
 *
 * @var array $block The block settings and attributes.
 */

// Blocks saved before the switch existed read null: treat that as on.
$rf_show_holiday = get_field( 'show_holiday' );
$rf_show_holiday = ( null === $rf_show_holiday ) ? true : (bool) $rf_show_holiday;

get_template_part(
	'template-parts/blocks/hours',
	null,
	array(
		'heading'      => get_field( 'heading' ),
		'tag'          => get_field( 'tag' ) ? get_field( 'tag' ) : 'h2',
		'note'         => get_field( 'note' ),
		'style'        => get_field( 'style' ) ? get_field( 'style' ) : 'framed',
		'holiday'      => $rf_show_holiday,
		'holiday_only' => (bool) get_field( 'holiday_only' ),
		'classes'      => rise_and_flour_block_classes( $block ),
		'anchor'       => rise_and_flour_block_anchor( $block ),
	)
);
