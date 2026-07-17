<?php
/**
 * Query Filter: Date Range block render.
 *
 * @package MediaPress_Config
 */

wp_enqueue_script_module( '@wordpress/interactivity-router' );

$label     = ! empty( $attributes['label'] ) ? $attributes['label'] : __( 'Date range', 'mediapress-config' );
$query_id  = $block->context['queryId'] ?? null;
$is_scoped = $query_id !== null && empty( $block->context['query']['inherit'] );
$prefix    = $is_scoped ? 'query-' . $query_id . '-' : '';

// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
$date_from = isset( $_GET[ $prefix . 'date_from' ] ) ? sanitize_text_field( wp_unslash( $_GET[ $prefix . 'date_from' ] ) ) : '';
// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
$date_to = isset( $_GET[ $prefix . 'date_to' ] ) ? sanitize_text_field( wp_unslash( $_GET[ $prefix . 'date_to' ] ) ) : '';

if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date_from ) ) {
	$date_from = '';
}
if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date_to ) ) {
	$date_to = '';
}

$today = gmdate( 'Y-m-d' );

$presets = [
	'today'         => [
		'label' => __( 'Today', 'mediapress-config' ),
		'from'  => $today,
		'to'    => $today,
	],
	'yesterday'     => [
		'label' => __( 'Yesterday', 'mediapress-config' ),
		'from'  => gmdate( 'Y-m-d', strtotime( '-1 day' ) ),
		'to'    => gmdate( 'Y-m-d', strtotime( '-1 day' ) ),
	],
	'last_7_days'   => [
		'label' => __( 'Last 7 days', 'mediapress-config' ),
		'from'  => gmdate( 'Y-m-d', strtotime( '-6 days' ) ),
		'to'    => $today,
	],
	'last_30_days'  => [
		'label' => __( 'Last 30 days', 'mediapress-config' ),
		'from'  => gmdate( 'Y-m-d', strtotime( '-29 days' ) ),
		'to'    => $today,
	],
	'this_month'    => [
		'label' => __( 'This month', 'mediapress-config' ),
		'from'  => gmdate( 'Y-m-01' ),
		'to'    => $today,
	],
	'last_3_months' => [
		'label' => __( 'Last 3 months', 'mediapress-config' ),
		'from'  => gmdate( 'Y-m-d', strtotime( '-89 days' ) ),
		'to'    => $today,
	],
	'this_year'     => [
		'label' => __( 'This year', 'mediapress-config' ),
		'from'  => gmdate( 'Y-01-01' ),
		'to'    => $today,
	],
];

$active_preset = null;
foreach ( $presets as $key => $preset ) {
	if ( $date_from === $preset['from'] && $date_to === $preset['to'] ) {
		$active_preset = $key;
		break;
	}
}

$is_any_date      = '' === $date_from && '' === $date_to;
$has_custom_dates = ! $is_any_date && null === $active_preset;

if ( null !== $active_preset ) {
	$trigger_label = $presets[ $active_preset ]['label'];
} elseif ( $has_custom_dates ) {
	$parts         = array_filter( [ $date_from, $date_to ] );
	$trigger_label = implode( ' – ', $parts );
} else {
	$trigger_label = $label;
}

$block_id = 'query-filter-date-range' . ( $is_scoped ? '-' . $query_id : '' );

$context = wp_json_encode(
	[
		'queryId'           => $is_scoped ? $query_id : null,
		'showCustomRange'   => false,
		'customRangeActive' => $has_custom_dates,
		'triggerLabel'      => $trigger_label,
		'filterLabel'       => $label,
	]
);

$wrapper_attributes = get_block_wrapper_attributes(
	[
		'class'                        => 'mediapress-query-filter',
		'data-wp-interactive'          => 'mediapress-config/query-filter-date-range',
		'data-wp-context'              => $context,
		'data-wp-on-document--keydown' => 'mediapress-config/query-filter::actions.handleKeyDown',
	]
);
?>
<div <?php echo wp_kses_data( $wrapper_attributes ); ?>>
	<div class="mediapress-query-filter__options-outer">
		<button
			type="button"
			id="<?php echo esc_attr( $block_id ); ?>"
			class="mediapress-query-filter__trigger"
			aria-expanded="false"
			aria-haspopup="listbox"
			aria-controls="<?php echo esc_attr( $block_id ); ?>-options"
			data-wp-on--click="mediapress-config/query-filter::actions.toggleOptionsDisplay"
			data-wp-on-document--click="mediapress-config/query-filter::actions.clickOutsideTrigger"
			data-wp-text="context.triggerLabel"
		>
			<?php echo esc_html( $trigger_label ); ?>
		</button>
		<div
			class="mediapress-query-filter__options"
			id="<?php echo esc_attr( $block_id ); ?>-options"
			aria-hidden="true"
		>
			<fieldset class="mediapress-query-filter__fieldset">
				<label class="mediapress-query-filter__option" data-preset-from="" data-preset-to="" data-preset-label="<?php echo esc_attr( $label ); ?>">
					<input
						type="radio"
						name="date_range_preset"
						value="any"
						<?php checked( $is_any_date ); ?>
						data-wp-on--click="actions.applyPreset"
					/>
					<?php esc_html_e( 'Any date', 'mediapress-config' ); ?>
				</label>
				<?php foreach ( $presets as $key => $preset ) : ?>
					<label
						class="mediapress-query-filter__option"
						data-preset-from="<?php echo esc_attr( $preset['from'] ); ?>"
						data-preset-to="<?php echo esc_attr( $preset['to'] ); ?>"
						data-preset-label="<?php echo esc_attr( $preset['label'] ); ?>"
					>
						<input
							type="radio"
							name="date_range_preset"
							value="<?php echo esc_attr( $key ); ?>"
							<?php checked( $active_preset, $key ); ?>
							data-wp-on--click="actions.applyPreset"
						/>
						<?php echo esc_html( $preset['label'] ); ?>
					</label>
				<?php endforeach; ?>
				<label class="mediapress-query-filter__option">
					<input
						type="radio"
						name="date_range_preset"
						value="custom"
						<?php checked( $has_custom_dates ); ?>
						data-wp-on--click="actions.showCustomRange"
					/>
					<?php esc_html_e( 'Custom range', 'mediapress-config' ); ?>
				</label>
			</fieldset>
			<div
				class="mediapress-query-filter__custom-range"
				data-wp-bind--hidden="!context.showCustomRange"
			>
				<button class="mediapress-query-filter__custom-range-close" data-wp-on--click="actions.hideCustomRange"><?php esc_html_e( 'Back', 'mediapress-config' ); ?></button>
				<div class="mediapress-query-filter__custom-range-labels">
					<label class="mediapress-query-filter__custom-range-label">
						<span><?php esc_html_e( 'From', 'mediapress-config' ); ?></span>
						<input
							class="mediapress-query-filter__date-input"
							type="date"
							name="date_from"
							value="<?php echo '' !== $date_from ? esc_attr( $date_from ) : ''; ?>"
							max="<?php echo esc_attr( $today ); ?>"
						/>
					</label>
					<label class="mediapress-query-filter__custom-range-label">
						<span><?php esc_html_e( 'To', 'mediapress-config' ); ?></span>
						<input
							class="mediapress-query-filter__date-input"
							type="date"
							name="date_to"
							value="<?php echo '' !== $date_to ? esc_attr( $date_to ) : ''; ?>"
							max="<?php echo esc_attr( $today ); ?>"
							data-wp-on--change="actions.applyCustomRange"
						/>
					</label>
				</div>
				<button
					type="button"
					class="mediapress-query-filter__apply"
					data-wp-on--click="actions.applyCustomRange"
				>
					<?php esc_html_e( 'Apply', 'mediapress-config' ); ?>
				</button>
			</div>
		</div>
	</div>
</div>
