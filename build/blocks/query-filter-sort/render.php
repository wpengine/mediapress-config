<?php
/**
 * Query Filter: Sort block render.
 *
 * @package MediaPress_Config
 */

wp_enqueue_script_module( '@wordpress/interactivity-router' );

$label        = ! empty( $attributes['label'] ) ? $attributes['label'] : __( 'Sort by', 'mediapress-config' );
$query_id     = $block->context['queryId'] ?? null;
$is_scoped    = $query_id !== null && empty( $block->context['query']['inherit'] );
$prefix       = $is_scoped ? 'query-' . $query_id . '-' : '';
$current_sort = sanitize_key( isset( $_GET[ $prefix . 'sort' ] ) ? $_GET[ $prefix . 'sort' ] : 'relevance' ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput

$sort_options = [
	'relevance'         => __( 'Relevance', 'mediapress-config' ),
	'newest'            => __( 'Newest first', 'mediapress-config' ),
	'oldest'            => __( 'Oldest first', 'mediapress-config' ),
	'alphabetical_asc'  => __( 'A-Z', 'mediapress-config' ),
	'alphabetical_desc' => __( 'Z-A', 'mediapress-config' ),
];

if ( ! array_key_exists( $current_sort, $sort_options ) ) {
	$current_sort = 'relevance';
}

$block_id = 'query-filter-sort' . ( $is_scoped ? '-' . $query_id : '' );

$context = wp_json_encode(
	[
		'param'        => 'sort',
		'defaultValue' => 'relevance',
		'queryId'      => $is_scoped ? $query_id : null,
	]
);

$wrapper_attributes = get_block_wrapper_attributes(
	[
		'class'               => 'mediapress-query-filter',
		'data-wp-interactive' => 'mediapress-config/query-filter-sort',
		'data-wp-context'     => $context,
	]
);

?>
<div <?php echo wp_kses_data($wrapper_attributes); ?>>
	<div class="mediapress-query-filter__options-outer">
		<button
			type="button"
			id="<?php echo esc_attr( $block_id ); ?>"
			class="mediapress-query-filter__trigger"
			aria-expanded="false"
			aria-haspopup="listbox"
			aria-controls="<?php echo esc_attr( $block_id ); ?>-options"
			data-wp-on--click="mediapress-config/query-filter::actions.toggleOptionsDisplay"
			data-wp-on-document--click="mediapress-config/query-filter::actions.clickOutsideTrigger">
			<?php echo esc_html($label); ?>
		</button>
		<div class="mediapress-query-filter__options" id="<?php echo esc_attr( $block_id ); ?>-options" aria-hidden="true">
			<div class="mediapress-query-filter__fieldset">
				<?php foreach ( $sort_options as $option => $option_label ) : ?>
					<button
						type="button"
						class="mediapress-query-filter__option"
						aria-pressed="<?php echo $current_sort === $option ? 'true' : 'false' ; ?>"
						data-wp-on--click="actions.applyFilter"
						data-value="<?php echo esc_attr( $option ); ?>"
					>
						<?php echo esc_html( $option_label ); ?>
					</button>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</div>
