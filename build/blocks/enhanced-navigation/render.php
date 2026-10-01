<?php
/**
 * Server Side Render for the Enhanced Navigation block.
 *
 * @param array $attributes The block attributes.
 * @param string $content The block content.
 * @param \WP_Block $block The block.
 *
 * @see https://github.com/WordPress/gutenberg/blob/trunk/docs/reference-guides/block-api/block-metadata.md#render
 */

use MediaPress_Config\Utils;

$wrapper_attributes = get_block_wrapper_attributes(
	[
		'data-wp-interactive' => 'mediapress-config/enhanced-navigation',
	]
);

$allowed_tags = wp_kses_allowed_html( 'post' );
$allowed_tags = Utils::include_svg_in_allowed_tags( $allowed_tags );

?>
<li <?php echo wp_kses_data( $wrapper_attributes ); ?>>
	<div>
		<?php echo wp_kses( $content, $allowed_tags ); ?>
	</div>
</li>

