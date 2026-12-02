<?php
/**
 * Server Side Render for the Review Stars block.
 *
 * @param array $attributes The block attributes.
 *
 * @see https://github.com/WordPress/gutenberg/blob/trunk/docs/reference-guides/block-api/block-metadata.md#render
 */

/**
 * Resolve a withColors pair (palette slug or custom value) to a CSS colour.
 *
 * @param string|null $slug   Palette slug.
 * @param string|null $custom Custom colour value.
 *
 * @return string Empty string when unset or invalid, so the theme default applies.
 */
$mediapress_resolve_star_color = static function ( $slug, $custom ) {
	if ( ! empty( $slug ) ) {
		return sprintf( 'var(--wp--preset--color--%s)', sanitize_key( $slug ) );
	}
	if ( ! empty( $custom ) && preg_match( '/^(#[0-9a-f]{3,8}|(rgb|hsl)a?\([0-9a-z%.,\s\/-]+\))$/i', $custom ) ) {
		return $custom;
	}
	return '';
};

$star_rating_value = $attributes['starRating'] ?? 3;
$star_rating_max = $attributes['maxStarRating'] ?? 5;

$extra_styles = [];

if ( isset( $attributes['starRating'] ) ) {
	$extra_styles[] = sprintf( '--mediapress-review-stars-rating-value: %s;', $star_rating_value );
}

if ( isset( $attributes['maxStarRating'] ) ) {
	$extra_styles[] = sprintf( '--mediapress-review-stars-rating-max: %s;', $star_rating_max );
}

$max_colour    = $mediapress_resolve_star_color( $attributes['maxStarColour'] ?? null, $attributes['customMaxStarColour'] ?? null );
$rating_colour = $mediapress_resolve_star_color( $attributes['ratingStarColour'] ?? null, $attributes['customRatingStarColour'] ?? null );

if ( $max_colour ) {
	$extra_styles[] = sprintf( '--mediapress-review-stars-max-color: %s;', $max_colour );
}

if ( $rating_colour ) {
	$extra_styles[] = sprintf( '--mediapress-review-stars-value-color: %s;', $rating_colour );
}

$wrapper_attributes = get_block_wrapper_attributes(
	[
		'style' => implode( ' ', $extra_styles ),
	]
);

$star_rating_label = sprintf(__('Reviewed at %s stars', 'mediapress-config'), $star_rating_value);

?>
<div <?php echo wp_kses_data( $wrapper_attributes ); ?>>
	<span class="wp-block-mediapress-config-review-stars__label"><?php echo esc_html($star_rating_label); ?></span>
	<span class="wp-block-mediapress-config-review-stars__rating"></span>
</div>

