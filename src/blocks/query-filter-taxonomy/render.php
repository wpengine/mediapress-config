<?php
/**
 * Query Filter: Taxonomy block render.
 *
 * @package MediaPress_Config
 */

wp_enqueue_script_module( '@wordpress/interactivity-router' );

$taxonomy_slug = ! empty( $attributes['taxonomy'] ) ? sanitize_key( $attributes['taxonomy'] ) : 'category';
$include_all   = isset( $attributes['includeAll'] ) ? (bool) $attributes['includeAll'] : true;

$taxonomy = get_taxonomy( $taxonomy_slug );
if ( ! $taxonomy ) {
	return;
}

$label = ! empty( $attributes['label'] ) ? $attributes['label'] : $taxonomy->label;

$terms = get_terms(
	[
		'taxonomy'   => $taxonomy_slug,
		'hide_empty' => true,
	]
);

$displayType = ! empty( $attributes['termDisplayType'] ) ? $attributes['termDisplayType'] : 'checkbox';

if ( is_wp_error( $terms ) || empty( $terms ) ) {
	return;
}

$param_map   = [
	'category' => 'cat',
	'post_tag' => 'tag',
];
$query_param = isset( $param_map[ $taxonomy_slug ] ) ? $param_map[ $taxonomy_slug ] : $taxonomy_slug;

// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
$raw_terms = isset( $_GET[ $query_param ] ) ? (array) $_GET[ $query_param ] : [];

if ( in_array( $query_param, [ 'cat' ], true ) ) {
	$current_terms = array_map( 'absint', $raw_terms );
	$current_terms = array_filter( $current_terms );
	$term_value_key = 'term_id';
} else {
	$current_terms = array_map( 'sanitize_text_field', $raw_terms );
	$current_terms = array_filter( $current_terms );
	$term_value_key = 'slug';
}

if ( ! $include_all && empty( $current_terms ) ) {
	$first_term    = reset( $terms );
	$current_terms = [ $first_term->$term_value_key ];
}

$context = wp_json_encode( [ 'param' => $query_param ] );

$wrapper_attributes = get_block_wrapper_attributes(
	[
		'class'               => 'query-filter query-filter--taxonomy',
		'data-wp-interactive' => 'mediapress-config/query-filter-taxonomy',
		'data-wp-context'     => $context,
	]
);

?>
<div <?php echo wp_kses_data($wrapper_attributes); ?>>
	<?php if ($displayType === 'link') { ?>
	<nav class="query-filter__links">
		<?php
			foreach ( $terms as $term ) :
				$term_name = $term->name;
				$term_slug = $term->slug;
				$term_value = $term->term_id;
		?>
		<button
			class="query-filter__link <?php if (in_array( $term_value, $current_terms, true )) { esc_attr_e('query-filter__link--active'); } ?>"
			title="<?php printf( __('Filter by %s'), esc_attr( $term_name )); ?>"
			data-wp-on--click="actions.applyLinkFilter"
			data-value="<?php echo esc_attr( (string) $term_value ); ?>"
		><?php echo esc_attr( $term_name ); ?></button>
		<?php endforeach; ?>
	</nav>
	<?php } else if ($displayType === 'select') { ?>
	<p>Display select menu</p>
	<?php } else { ?>
	<fieldset class="query-filter__fieldset">
		<?php if ( $label ) : ?>
			<legend class="query-filter__legend"><?php echo esc_html( $label ); ?></legend>
		<?php endif; ?>

		<?php if ( $include_all ) : ?>
			<label class="query-filter__option">
				<input
					type="checkbox"
					name="<?php echo esc_attr( $query_param ); ?>[]"
					value="all"
					<?php checked( empty( $current_terms ) ); ?>
					data-wp-on--change="actions.applyCheckboxFilter"
				/>
				<?php
				/* translators: %s: taxonomy label */
				printf( esc_html__( 'All %s', 'mediapress-config' ), esc_html( strtolower( $taxonomy->label ) ) );
				?>
			</label>
		<?php endif; ?>

		<?php foreach ( $terms as $term ) : ?>
			<?php $term_value = $term->$term_value_key; ?>
			<label class="query-filter__option">
				<input
					type="checkbox"
					name="<?php echo esc_attr( $query_param ); ?>[]"
					value="<?php echo esc_attr( (string) $term_value ); ?>"
					<?php checked( in_array( $term_value, $current_terms, true ) ); // phpcs:ignore WordPress.PHP.StrictInArray.FoundNonStrictFalse ?>
					data-wp-on--change="actions.applyCheckboxFilter"
				/>
				<?php echo esc_html( $term->name ); ?>
			</label>
		<?php endforeach; ?>
	</fieldset>
	<?php } ?>
</div>
