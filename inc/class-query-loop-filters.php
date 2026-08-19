<?php
/**
 * Injects URL-based filter params and template term inheritance into
 * custom Query Loop block queries.
 *
 * @package MediaPress_Config
 */

declare( strict_types = 1 );

namespace MediaPress_Config;

/**
 * Hooks into the Query Loop block render pipeline to apply namespaced
 * filter URL params (e.g. query-2-cat[], query-2-sort) to custom queries,
 * and to merge in the template's taxonomy terms for blocks that opt in via
 * the `inheritTerms` query attribute. Inherit-mode and non-query blocks are
 * left untouched.
 */
class Query_Loop_Filters {

	/**
	 * Constructor.
	 */
	public function __construct() {
		add_filter( 'query_loop_block_query_vars', [ $this, 'apply_filter_params' ], 10, 2 );
		add_filter( 'query_loop_block_query_vars', [ $this, 'inherit_terms_from_template' ], 20, 2 );
		add_action( 'pre_get_posts', [ $this, 'apply_inherit_filters' ] );

		// Hook into WP Engine Smart Search for alphabetical title sorting.
		add_filter( 'wpe_smartsearch/get_order_by', [ $this, 'smart_search_title_sorting' ], 20 );
	}

	/**
	 * Reads namespaced URL params for a custom Query Loop and merges them
	 * into the WP_Query args that the block will execute.
	 *
	 * @param array     $query WP_Query args built from block attributes.
	 * @param \WP_Block $block The Query Loop block being rendered.
	 *
	 * @return array Modified WP_Query args.
	 */
	public function apply_filter_params( array $query, \WP_Block $block ): array {
		$query_id = $block->context['queryId'] ?? null;
		$inherit  = $block->context['query']['inherit'] ?? false;

		if ( null === $query_id ) {
			return $query;
		}

		if ( $inherit ) {
			$query = $this->apply_sort_filter( $query, '' );
			$query = $this->apply_date_filter( $query, '' );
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
	 *
	 * @param array  $query The Query.
	 * @param string $prefix The query ID prefix.
	 *
	 * @retun The modified Query.
	 */
	private function apply_taxonomy_filters( array $query, string $prefix ): array {
		$tax_query = $query['tax_query'] ?? [];

		// category uses term IDs; post_tag and custom taxonomies use slugs.
		$cat_key = $prefix . 'cat';
		// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Reading URL params for public query filtering, no data modification.
		$cat_values = isset( $_GET[ $cat_key ] )
			? array_values( array_filter( array_map( 'absint', (array) $_GET[ $cat_key ] ) ) )
			: [];
		// phpcs:enable WordPress.Security.NonceVerification.Recommended

		if ( ! empty( $cat_values ) ) {
			$tax_query[] = [
				'taxonomy' => 'category',
				'field'    => 'term_id',
				'terms'    => $cat_values,
			];
		}

		$tag_key = $prefix . 'tag';
		// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Reading URL params for public query filtering, no data modification.
		$tag_values = isset( $_GET[ $tag_key ] )
			? array_values( array_filter( array_map( 'sanitize_key', (array) $_GET[ $tag_key ] ) ) )
			: [];
		// phpcs:enable WordPress.Security.NonceVerification.Recommended

		if ( ! empty( $tag_values ) ) {
			$tax_query[] = [
				'taxonomy' => 'post_tag',
				'field'    => 'slug',
				'terms'    => $tag_values,
			];
		}

		// Check all registered non-builtin taxonomies.
		// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Reading URL params for public query filtering, no data modification.
		foreach ( get_taxonomies( [ '_builtin' => false ] ) as $tax_slug ) {
			$key    = $prefix . $tax_slug;
			$values = isset( $_GET[ $key ] )
				? array_values( array_filter( array_map( 'sanitize_key', (array) $_GET[ $key ] ) ) )
				: [];

			if ( ! empty( $values ) ) {
				$tax_query[] = [
					'taxonomy' => $tax_slug,
					'field'    => 'slug',
					'terms'    => $values,
				];
			}
		}
		// phpcs:enable WordPress.Security.NonceVerification.Recommended

		if ( count( $tax_query ) > ( isset( $query['tax_query'] ) ? count( $query['tax_query'] ) : 0 ) ) {
			$tax_query['relation'] = 'AND';
			$query['tax_query']    = $tax_query; // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- Intentional taxonomy filtering for Query Loop blocks.
		}

		return $query;
	}

	/**
	 * Applies sort filter param to the query.
	 *
	 * @param array  $query The Query.
	 * @param string $prefix The query ID prefix.
	 *
	 * @retun The modified Query.
	 */
	private function apply_sort_filter( array $query, string $prefix ): array {
		// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Reading URL params for public query filtering, no data modification.
		$sort = isset( $_GET[ $prefix . 'sort' ] )
			? sanitize_key( $_GET[ $prefix . 'sort' ] )
			: '';
		// phpcs:enable WordPress.Security.NonceVerification.Recommended

		switch ( $sort ) {
			case 'newest':
				$query['orderby'] = 'date';
				$query['order']   = 'DESC';
				break;

			case 'oldest':
				$query['orderby'] = 'date';
				$query['order']   = 'ASC';
				break;

			case 'alphabetical_asc':
				$query['orderby'] = 'title';
				$query['order']   = 'ASC';
				break;

			case 'alphabetical_desc':
				$query['orderby'] = 'title';
				$query['order']   = 'DESC';
				break;

			case 'relevance':
				// For search queries, use relevance scoring.
				if ( ! empty( $query['s'] ) ) {
					$query['orderby'] = 'relevance';
				}
				break;
		}

		return $query;
	}

	/**
	 * Applies date range filter params to a scoped (non-inherit) query.
	 *
	 * @param array  $query The Query.
	 * @param string $prefix The query ID prefix.
	 *
	 * @retun The modified Query.
	 */
	private function apply_date_filter( array $query, string $prefix ): array {
		$date_from = $this->read_date_param( $prefix . 'date_from' );
		$date_to   = $this->read_date_param( $prefix . 'date_to' );

		$clause = $this->build_date_query_clause( $date_from, $date_to );

		if ( $clause ) {
			$query['date_query'] = [ $clause ];
		}

		return $query;
	}

	/**
	 * Applies sort and date filters to the main query via pre_get_posts.
	 * Used for inherit-mode queries and global filtering.
	 *
	 * @param \WP_Query $query The current query object.
	 */
	public function apply_inherit_filters( \WP_Query $query ): void {
		if ( is_admin() || ! $query->is_main_query() ) {
			return;
		}

		// Apply sort filter.
		// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Reading URL params for public query filtering, no data modification.
		$sort = isset( $_GET['sort'] ) ? sanitize_key( $_GET['sort'] ) : '';
		// phpcs:enable WordPress.Security.NonceVerification.Recommended

		switch ( $sort ) {
			case 'newest':
				$query->set( 'orderby', 'date' );
				$query->set( 'order', 'DESC' );
				break;

			case 'oldest':
				$query->set( 'orderby', 'date' );
				$query->set( 'order', 'ASC' );
				break;

			case 'alphabetical_asc':
				$query->set( 'orderby', 'title' );
				$query->set( 'order', 'ASC' );
				break;

			case 'alphabetical_desc':
				$query->set( 'orderby', 'title' );
				$query->set( 'order', 'DESC' );
				break;

			case 'relevance':
				// For search queries, use relevance scoring.
				if ( ! empty( $query->get( 's' ) ) ) {
					$query->set( 'orderby', 'relevance' );
				}
				break;
		}

		// Apply date filter.
		$date_from = $this->read_date_param( 'date_from' );
		$date_to   = $this->read_date_param( 'date_to' );
		$clause    = $this->build_date_query_clause( $date_from, $date_to );

		if ( $clause ) {
			$query->set( 'date_query', [ $clause ] );
		}
	}

	/**
	 * Reads a single date URL param, validates it as an ISO date no later than today.
	 *
	 * @param string $key The $_GET key to read.
	 *
	 * @return string A valid YYYY-MM-DD string, or empty string if invalid.
	 */
	private function read_date_param( string $key ): string {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended, WordPress.Security.ValidatedSanitizedInput
		$raw   = isset( $_GET[ $key ] ) ? $_GET[ $key ] : null;
		$value = null !== $raw ? sanitize_text_field( wp_unslash( $raw ) ) : '';
		$today = gmdate( 'Y-m-d' );

		if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $value ) ) {
			return '';
		}
		if ( $value > $today ) {
			return '';
		}
		return $value;
	}

	/**
	 * Builds a WP date_query clause from validated ISO date strings.
	 *
	 * @param string $date_from YYYY-MM-DD or empty.
	 * @param string $date_to   YYYY-MM-DD or empty.
	 *
	 * @return array|null A date_query clause array, or null if no dates are set.
	 */
	private function build_date_query_clause( string $date_from, string $date_to ): ?array {
		if ( '' === $date_from && '' === $date_to ) {
			return null;
		}

		$clause = [ 'inclusive' => true ];

		if ( '' !== $date_from ) {
			$clause['after'] = $date_from;
		}
		if ( '' !== $date_to ) {
			$clause['before'] = $date_to;
		}

		return $clause;
	}

	/**
	 * Adds the main query's tax query to a Query Loop block's query vars when
	 * it has opted in to inheriting terms from the template.
	 *
	 * @param array     $query The query vars.
	 * @param \WP_Block $block The block instance.
	 *
	 * @return array Modified query vars.
	 */
	public function inherit_terms_from_template( array $query, \WP_Block $block ): array {
		if ( ! apply_filters( 'mediapress_config_inherit_terms_enabled', true ) ) {
			return $query;
		}

		if ( ! isset( $block->context['query'] ) ) {
			return $query;
		}

		$query_attrs = $block->context['query'];

		if ( empty( $query_attrs['inheritTerms'] ) ) {
			return $query;
		}

		global $wp_query;

		$tax_query = $wp_query->tax_query->queries ?? null;

		if ( empty( $tax_query ) ) {
			return $query;
		}

		// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
		$query['tax_query'] = $tax_query;

		return $query;
	}

	/**
	 * Applies alphabetical title sorting for WP Engine Smart Search.
	 *
	 * Smart Search requires the post_title.keyword field for proper
	 * case-insensitive alphabetical sorting.
	 *
	 * @param array $order_by The Smart Search order_by configuration.
	 *
	 * @return array Modified order_by configuration.
	 */
	public function smart_search_title_sorting( array $order_by ): array {
		global $wp_query;

		if ( $wp_query->get( 'orderby' ) === 'title' ) {
			$order = $wp_query->get( 'order' );
			return [
				[
					'field'     => 'post_title.keyword',
					'direction' => strtolower( $order ? $order : 'asc' ),
				],
			];
		}

		return $order_by;
	}
}
