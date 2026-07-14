<?php
/**
 * Injects URL-based filter params into custom Query Loop block queries.
 *
 * @package MediaPress_Config
 */

declare( strict_types = 1 );

namespace MediaPress_Config;

/**
 * Hooks into the Query Loop block render pipeline to apply namespaced
 * filter URL params (e.g. query-2-cat[], query-2-sort) to custom queries.
 * Inherit-mode and non-query blocks are left untouched.
 */
class Query_Loop_Filters {

	public function __construct() {
		add_filter( 'query_loop_block_query_vars', [ $this, 'apply_filter_params' ], 10, 2 );
	}

	/**
	 * Reads namespaced URL params for a custom Query Loop and merges them
	 * into the WP_Query args that the block will execute.
	 *
	 * @param array     $query WP_Query args built from block attributes.
	 * @param \WP_Block $block The Query Loop block being rendered.
	 * @return array Modified WP_Query args.
	 */
	public function apply_filter_params( array $query, \WP_Block $block ): array {
		$query_id = $block->context['queryId'] ?? null;
		$inherit  = $block->context['query']['inherit'] ?? false;

		if ( $query_id === null || $inherit ) {
			return $query;
		}

		$prefix = 'query-' . $query_id . '-';

		$query = $this->apply_taxonomy_filters( $query, $prefix );
		$query = $this->apply_sort_filter( $query, $prefix );
		$query = $this->apply_date_filter( $query, $prefix );

		return $query;
	}

	/**
	 * Applies taxonomy filter params (cat[], tag[], custom taxonomy slugs) to the query.
	 */
	private function apply_taxonomy_filters( array $query, string $prefix ): array {
		$tax_query = $query['tax_query'] ?? [];

		// category uses term IDs; post_tag and custom taxonomies use slugs.
		$cat_key    = $prefix . 'cat';
		$cat_values = isset( $_GET[ $cat_key ] ) // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			? array_values( array_filter( array_map( 'absint', (array) $_GET[ $cat_key ] ) ) ) // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
			: [];

		if ( ! empty( $cat_values ) ) {
			$tax_query[] = [
				'taxonomy' => 'category',
				'field'    => 'term_id',
				'terms'    => $cat_values,
			];
		}

		$tag_key    = $prefix . 'tag';
		$tag_values = isset( $_GET[ $tag_key ] ) // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			? array_values( array_filter( array_map( 'sanitize_key', (array) $_GET[ $tag_key ] ) ) ) // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
			: [];

		if ( ! empty( $tag_values ) ) {
			$tax_query[] = [
				'taxonomy' => 'post_tag',
				'field'    => 'slug',
				'terms'    => $tag_values,
			];
		}

		// Check all registered non-builtin taxonomies.
		foreach ( get_taxonomies( [ '_builtin' => false ] ) as $tax_slug ) {
			$key    = $prefix . $tax_slug;
			$values = isset( $_GET[ $key ] ) // phpcs:ignore WordPress.Security.NonceVerification.Recommended
				? array_values( array_filter( array_map( 'sanitize_key', (array) $_GET[ $key ] ) ) ) // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
				: [];

			if ( ! empty( $values ) ) {
				$tax_query[] = [
					'taxonomy' => $tax_slug,
					'field'    => 'slug',
					'terms'    => $values,
				];
			}
		}

		if ( count( $tax_query ) > ( isset( $query['tax_query'] ) ? count( $query['tax_query'] ) : 0 ) ) {
			$tax_query['relation'] = 'AND';
			$query['tax_query']    = $tax_query;
		}

		return $query;
	}

	/**
	 * Applies sort filter param to the query.
	 */
	private function apply_sort_filter( array $query, string $prefix ): array {
		$sort = isset( $_GET[ $prefix . 'sort' ] ) // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			? sanitize_key( $_GET[ $prefix . 'sort' ] ) // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
			: '';

		if ( 'newest' === $sort ) {
			$query['orderby'] = 'date';
			$query['order']   = 'DESC';
		} elseif ( 'oldest' === $sort ) {
			$query['orderby'] = 'date';
			$query['order']   = 'ASC';
		}

		return $query;
	}

	/**
	 * Applies date range filter params to the query.
	 */
	private function apply_date_filter( array $query, string $prefix ): array {
		$max_year  = (int) gmdate( 'Y' );
		$date_from = isset( $_GET[ $prefix . 'date_from' ] ) ? (int) $_GET[ $prefix . 'date_from' ] : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended, WordPress.Security.ValidatedSanitizedInput
		$date_to   = isset( $_GET[ $prefix . 'date_to' ] ) ? (int) $_GET[ $prefix . 'date_to' ] : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended, WordPress.Security.ValidatedSanitizedInput

		if ( $date_from < 1900 || $date_from > $max_year ) {
			$date_from = 0;
		}
		if ( $date_to < 1900 || $date_to > $max_year ) {
			$date_to = 0;
		}

		if ( $date_from || $date_to ) {
			$date_query = [ 'inclusive' => true ];
			if ( $date_from ) {
				$date_query['after'] = [ 'year' => $date_from ];
			}
			if ( $date_to ) {
				$date_query['before'] = [ 'year' => $date_to ];
			}
			$query['date_query'] = [ $date_query ];
		}

		return $query;
	}
}
