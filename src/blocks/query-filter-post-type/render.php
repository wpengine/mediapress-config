<?php
/**
 * Query Filter: Post Type block render.
 *
 * @package MediaPress_Config
 */

wp_enqueue_script_module( '@wordpress/interactivity-router' );

$label         = ! empty( $attributes['label'] ) ? $attributes['label'] : __( 'Type', 'mediapress-config' );
$include_all   = isset( $attributes['includeAll'] ) ? (bool) $attributes['includeAll'] : true;
$allowed_types = ! empty( $attributes['allowedTypes'] ) ? (array) $attributes['allowedTypes'] : [];
$display_type  = ! empty( $attributes['optionDisplayType'] ) ? $attributes['optionDisplayType'] : 'checkbox';

$post_types = get_post_types(
	[
		'public'   => true,
		'_builtin' => false,
	],
	'objects'
);

$builtin_included = [ 'post', 'page' ];

foreach ( $builtin_included as $slug ) {
	$type = get_post_type_object( $slug );
	if ( $type ) {
		$post_types[ $slug ] = $type;
	}
}

ksort( $post_types );

if ( ! empty( $allowed_types ) ) {
	$post_types = array_filter(
		$post_types,
		function( $type ) use ( $allowed_types ) {
			return in_array( $type->name, $allowed_types, true );
		}
	);
}

$post_types = array_filter(
	$post_types,
	function( $type ) {
		return $type->name !== 'attachment';
	}
);

if ( empty( $post_types ) ) {
	return;
}

$query_id  = $block->context['queryId'] ?? null;
$is_custom = $query_id !== null && empty( $block->context['query']['inherit'] );
$prefix    = $is_custom ? 'query-' . $query_id . '-' : '';

// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
$raw_types     = isset( $_GET[ $prefix . 'post_type' ] ) ? (array) $_GET[ $prefix . 'post_type' ] : [];
$current_types = array_map( 'sanitize_key', $raw_types );

if ( ! $include_all && empty( $current_types ) ) {
	$first_type    = reset( $post_types );
	$current_types = [ $first_type->name ];
}

$context = wp_json_encode( [ 'param' => 'post_type', 'queryId' => $is_custom ? $query_id : null ] );

$wrapper_attributes = get_block_wrapper_attributes(
	[
		'class'               => 'mediapress-query-filter',
		'data-wp-interactive' => 'mediapress-config/query-filter-post-type',
		'data-wp-context'     => $context,
	]
);

?>
<div <?php echo wp_kses_data($wrapper_attributes); ?>>
	<div class="mediapress-query-filter__options-outer">
		<button
			type="button"
			id="query-filter-post-type"
			class="mediapress-query-filter__trigger"
			aria-expanded="false"
			aria-haspopup="listbox"
			aria-controls="query-filter-post-type-options"
			data-wp-on--click="mediapress-config/query-filter::actions.toggleOptionsDisplay"
			data-wp-on-document--click="mediapress-config/query-filter::actions.clickOutsideTrigger">
			<?php echo esc_html($label); ?>
		</button>
		<div class="mediapress-query-filter__options" id="query-filter-post-type-options" aria-hidden="true">
			<?php if ('button' === $display_type) : ?>
			<div class="mediapress-query-filter__fieldset">
				<button
						type="button"
						class="mediapress-query-filter__option"
						aria-pressed="<?php echo empty( $current_types ) ? 'true' : 'false' ; ?>"
						data-name="post_type[]"
						data-value="all"
						data-wp-on--click="actions.applyFilter"
					>
						<?php esc_html_e( 'All types', 'mediapress-config' ); ?>
					</button>
				<?php foreach ( $post_types as $option ) : ?>
					<button
						type="button"
						class="mediapress-query-filter__option"
						aria-pressed="<?php echo in_array( $option->name, $current_types, true ) ? 'true' : 'false' ; ?>"
						data-name="post_type[]"
						data-value="<?php echo esc_attr( $option->name ); ?>"
						data-wp-on--click="actions.applyFilter"
					>
						<?php echo esc_html( $option->label ); ?>
					</button>
				<?php endforeach; ?>
			</div>
			<?php else : ?>
			<fieldset class="mediapress-query-filter__fieldset">
				<?php if ( $include_all ) : ?>
					<label class="mediapress-query-filter__option">
						<input
							type="<?php echo esc_html( $display_type ); ?>"
							name="post_type[]"
							value="all"
							<?php checked( empty( $current_types ) ); ?>
							data-wp-on--change="actions.applyFilter"
						/>
						<?php esc_html_e( 'All types', 'mediapress-config' ); ?>
					</label>
				<?php endif; ?>
				<?php foreach ( $post_types as $option ) : ?>
					<label class="mediapress-query-filter__option">
						<input
							type="<?php echo esc_html( $display_type ); ?>"
							name="post_type[]"
							value="<?php echo esc_attr( $option->name ); ?>"
							<?php checked( in_array( $option->name, $current_types, true ) ); ?>
							data-wp-on--change="actions.applyFilter"
						/>
						<?php echo esc_html( $option->label ); ?>
					</label>
				<?php endforeach; ?>
			</fieldset>
			<?php endif; ?>
		</div>
	</div>
</div>
