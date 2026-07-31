<?php
/**
 * Query Filter: Taxonomy block render.
 *
 * @package MediaPress_Config
 */

wp_enqueue_script_module( '@wordpress/interactivity-router' );

$taxonomy_slug = ! empty( $attributes['taxonomy'] ) ? sanitize_key( $attributes['taxonomy'] ) : 'category';
$include_all   = isset( $attributes['includeAll'] ) ? (bool) $attributes['includeAll'] : true;
$show_label    = isset( $attributes['showLabel'] ) ? (bool) $attributes['showLabel'] : true;
$display_type  = ! empty( $attributes['termDisplayType'] ) ? $attributes['termDisplayType'] : 'checkbox';

$taxonomy = get_taxonomy( $taxonomy_slug );
if ( ! $taxonomy ) :
	return;
endif;

$label = ! empty( $attributes['label'] ) ? $attributes['label'] : $taxonomy->label;

$terms = get_terms(
	[
		'taxonomy'   => $taxonomy_slug,
		'hide_empty' => true,
	]
);

if ( is_wp_error( $terms ) || empty( $terms ) ) :
	return;
endif;

$param_map   = [
	'category' => 'cat',
	'post_tag' => 'tag',
];
$query_param = isset( $param_map[ $taxonomy_slug ] ) ? $param_map[ $taxonomy_slug ] : $taxonomy_slug;

$query_id  = $block->context['queryId'] ?? null;
$is_custom = $query_id !== null && empty( $block->context['query']['inherit'] );
$prefix    = $is_custom ? 'query-' . $query_id . '-' : '';
$param_key = $prefix . $query_param;

// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
$raw_terms = isset( $_GET[ $param_key ] ) ? (array) $_GET[ $param_key ] : [];

if ( in_array( $query_param, [ 'cat' ], true ) ) :
	$current_terms = array_map( 'absint', $raw_terms );
	$current_terms = array_filter( $current_terms );
	$term_value_key = 'term_id';
else :
	$current_terms = array_map( 'sanitize_text_field', $raw_terms );
	$current_terms = array_filter( $current_terms );
	$term_value_key = 'slug';
endif;

if ( ! $include_all && empty( $current_terms ) ) :
	$first_term    = reset( $terms );
	$current_terms = [ $first_term->$term_value_key ];
endif;

$context = wp_json_encode( [ 'param' => $query_param, 'queryId' => $is_custom ? $query_id : null ] );

$wrapper_attributes = get_block_wrapper_attributes(
	[
		'class'                        => 'mediapress-query-filter',
		'data-wp-interactive'          => 'mediapress-config/query-filter-taxonomy',
		'data-wp-context'              => $context,
		'data-wp-on-document--keydown' => 'mediapress-config/query-filter::actions.handleKeyDown'
	]
);

?>
<div <?php echo wp_kses_data($wrapper_attributes); ?>>
	<?php if ( $display_type === 'link' ) : ?>
	<?php if ( $show_label ) : ?>
	<p class="mediapress-query-filter__label"><?php echo esc_html( $label ); ?></p>
	<?php endif; ?>
	<nav class="mediapress-query-filter__links">
		<?php if ( $include_all ) : ?>
			<button
				class="mediapress-query-filter__link <?php echo empty( $current_terms ) ? 'mediapress-query-filter__link--active' : ''; ?>"
				title="<?php esc_attr_e( 'Display all entries', 'mediapress-config' ); ?>"
				data-wp-on--click="actions.applyLinkFilter"
				data-value="all"
			>
				<?php esc_html_e( 'All', 'mediapress-config' ); ?>
			</button>
		<?php endif; ?>
		<?php
			foreach ( $terms as $term ) :
				$term_name = $term->name;
				$term_slug = $term->slug;
				$term_value = $term->$term_value_key;
		?>
			<button
				class="mediapress-query-filter__link <?php if (in_array( $term_value, $current_terms, true )) : echo 'mediapress-query-filter__link--active'; endif; ?>"
				title="<?php echo esc_attr( sprintf( __('Filter by %s', 'mediapress-config'), $term_name )); ?>"
				data-wp-on--click="actions.applyLinkFilter"
				data-value="<?php echo esc_attr( (string) $term_value ); ?>"
			>
				<?php echo esc_html( $term_name ); ?>
			</button>
		<?php endforeach; ?>
	</nav>
	<?php else : ?>
	<div class="mediapress-query-filter__options-outer">
		<button
			type="button"
			id="query-filter-<?php echo esc_attr($taxonomy_slug); ?>"
			class="mediapress-query-filter__trigger"
			aria-expanded="false"
			aria-haspopup="listbox"
			aria-controls="query-filter-<?php echo esc_attr($taxonomy_slug); ?>-options"
			data-wp-on--click="mediapress-config/query-filter::actions.toggleOptionsDisplay"
			data-wp-on-document--click="mediapress-config/query-filter::actions.clickOutsideTrigger"
		>
			<?php echo esc_html($label); ?>
		</button>
		<div class="mediapress-query-filter__options" id="query-filter-<?php echo esc_attr($taxonomy_slug); ?>-options" aria-hidden="true">
			<?php if ('button' === $display_type) : ?>
			<div class="mediapress-query-filter__fieldset">
				<button
						type="button"
						class="mediapress-query-filter__option"
						aria-pressed="<?php echo empty( $current_types ) ? 'true' : 'false' ; ?>"
						data-name="<?php echo esc_attr( $query_param ); ?>[]"
						data-value="all"
						data-wp-on--click="actions.applyCheckboxFilter"
					>
						<?php esc_html_e( 'All types', 'mediapress-config' ); ?>
					</button>
				<?php foreach ( $terms as $term ) : ?>
					<?php $term_value = $term->$term_value_key; ?>
					<button
						type="button"
						class="mediapress-query-filter__option"
						aria-pressed="<?php echo in_array( $term_value, $current_terms, true ) ? 'true' : 'false' ; ?>"
						data-name="<?php echo esc_attr( $query_param ); ?>[]"
						data-value="<?php echo esc_attr( (string) $term_value ); ?>"
						data-wp-on--click="actions.applyCheckboxFilter"
					>
						<?php echo esc_html( $term->name ); ?>
					</button>
				<?php endforeach; ?>
			</div>
			<?php else : ?>
			<fieldset class="mediapress-query-filter__fieldset">
				<?php if ( $include_all ) : ?>
					<label class="mediapress-query-filter__option">
						<input
							type="<?php echo esc_attr($display_type); ?>"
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
					<label class="mediapress-query-filter__option">
						<input
							type="<?php echo esc_attr($display_type); ?>"
							name="<?php echo esc_attr( $query_param ); ?>[]"
							value="<?php echo esc_attr( (string) $term_value ); ?>"
							<?php checked( in_array( $term_value, $current_terms, true ) ); // phpcs:ignore WordPress.PHP.StrictInArray.FoundNonStrictFalse ?>
							data-wp-on--change="actions.applyCheckboxFilter"
						/>
						<?php echo esc_html( $term->name ); ?>
					</label>
				<?php endforeach; ?>
			</fieldset>
			<?php endif; ?>
		</div>
	</div>
	<?php endif; ?>
</div>
