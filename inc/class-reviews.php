<?php

declare( strict_types = 1 );

namespace MediaPress_Config;

/**
 * Handles the Reviews post type and meta fields.
 */
class Reviews {

	/**
	 * The enabled hook contexts in which to attach the Review Stars block.
	 */
	public const REVIEW_STARS_ANCHOR_CONTEXTS = [
		'mediapress-theme/layout-full-post-featured-image',
		'mediapress-theme/hidden-post-header',
	];

	/**
	 * The default maximum value for the review stars bindings.
	 *
	 * @var int|null
	 */
	private ?int $reviews_max_value = null;

	/**
	 * Cached value for whether review features are enabled.
	 *
	 * @var bool|null
	 */
	private ?bool $reviews_enabled = null;

	/**
	 * Constructor
	 */
	public function __construct() {
		add_action( 'init', [ $this, 'register_reviews' ] );
		add_filter( 'mediapress_fields_config', [ $this, 'register_mediapress_fields' ] );
		add_filter( 'block_bindings_supported_attributes_mediapress-config/review-stars', [ $this, 'register_review_stars_binding_attributes' ] );
		add_filter( 'hooked_block_types', [ $this, 'block_hook_review_stars_to_main_post_title' ], 10, 4 );
		add_filter( 'hooked_block_mediapress-config/review-stars', [ $this, 'modify_hooked_review_stars_block' ], 10, 5 );
		add_filter( 'mediapress_authors_supported_post_types', [ $this, 'support_mediapress_authors_reviews' ], 20 );
		add_action( 'wp_head', [ $this, 'output_reviews_structured_data' ], 20 );
		add_filter( 'wpseo_schema_graph', [ $this, 'apply_reviews_structured_data' ], 20 );
	}

	/**
	 * Determines whether Reviews features are enabled.
	 *
	 * Uses a per-request cache so the filter is only applied once.
	 *
	 * @return bool
	 */
	private function is_reviews_enabled(): bool {
		if ( null !== $this->reviews_enabled ) {
			return $this->reviews_enabled;
		}

		/**
		 * Filter to enable / disable Reviews features.
		 *
		 * @param bool $enable_reviews Whether to enable Reviews features. Default true.
		 */
		$this->reviews_enabled = (bool) apply_filters( 'mediapress_config_enable_reviews_features', true );

		return $this->reviews_enabled;
	}

	/**
	 * Set the default maximum value and offer a filter to adjust.
	 *
	 * Uses a per-request cache so the filter is only applied once.
	 *
	 * @return int
	 */
	private function set_reviews_maximum_value(): int {
		if ( null !== $this->reviews_max_value ) {
			return $this->reviews_max_value;
		}

		/**
		 * Filter to set the maximum value for the review stars blocks leveraging block bindings.
		 *
		 * @param int $max_review_value The maximum value for review stars. Default 5.
		 */
		$this->reviews_max_value = (int) apply_filters( 'mediapress_config_reviews_max_default_binding_value', 5 );

		return $this->reviews_max_value;
	}

	/**
	 * Register the Reviews post type and meta
	 *
	 * @return void
	 */
	public function register_reviews(): void {
		if ( ! $this->is_reviews_enabled() ) {
			return;
		}

		$this->set_reviews_maximum_value();
		$this->register_reviews_post_type();
		$this->register_reviews_meta();
		$this->register_review_stars_binding_source();
		$this->register_reviews_block_pattern_categories();
	}

	/**
	 * Register the Reviews post type
	 *
	 * @return void
	 */
	public function register_reviews_post_type(): void {
		$singular = __( 'Review', 'mediapress-config' );
		$plural   = __( 'Reviews', 'mediapress-config' );
		$slug     = 'reviews';

		$labels = [
			'name'                       => $plural,
			'singular_name'              => $singular,
			/* translators: %s: post type name */
			'search_items'               => sprintf( __( 'Search %s', 'mediapress-config' ), $plural ),
			/* translators: %s: post type name */
			'popular_items'              => sprintf( __( 'Popular %s', 'mediapress-config' ), $plural ),
			/* translators: %s: post type name */
			'all_items'                  => sprintf( __( 'All %s', 'mediapress-config' ), $plural ),
			/* translators: %s: post type name */
			'parent_item'                => sprintf( __( 'Parent %s', 'mediapress-config' ), $singular ),
			/* translators: %s: post type name */
			'parent_item_colon'          => sprintf( __( 'Parent %s:', 'mediapress-config' ), $singular ),
			/* translators: %s: post type name */
			'edit_item'                  => sprintf( __( 'Edit %s', 'mediapress-config' ), $singular ),
			/* translators: %s: post type name */
			'update_item'                => sprintf( __( 'Update %s', 'mediapress-config' ), $singular ),
			/* translators: %s: post type name */
			'add_new_item'               => sprintf( __( 'Add New %s', 'mediapress-config' ), $singular ),
			/* translators: %s: post type name */
			'new_item_name'              => sprintf( __( 'New %s Name', 'mediapress-config' ), $singular ),
			/* translators: %s: post type name */
			'template_name'              => sprintf( __( '%s Archives', 'mediapress-config' ), $singular ),
			/* translators: %s: post type name */
			'separate_items_with_commas' => sprintf( __( 'Separate %s with commas', 'mediapress-config' ), $plural ),
			/* translators: %s: post type name */
			'add_or_remove_items'        => sprintf( __( 'Add or remove %s', 'mediapress-config' ), $plural ),
			/* translators: %s: post type name */
			'choose_from_most_used'      => sprintf( __( 'Choose from most used %s', 'mediapress-config' ), $plural ),
			/* translators: %s: post type name */
			'not_found'                  => sprintf( __( 'No %s found', 'mediapress-config' ), $plural ),
			/* translators: %s: post type name */
			'no_terms'                   => sprintf( __( 'No %s', 'mediapress-config' ), $plural ),
			/* translators: %s: post type name */
			'back_to_items'              => sprintf( __( 'Go to %s', 'mediapress-config' ), $plural ),
			/* translators: %s: post type name */
			'item_link'                  => sprintf( __( '%s Link', 'mediapress-config' ), $singular ),
			/* translators: %s: post type name */
			'item_link_description'      => sprintf( __( 'A link to a %s', 'mediapress-config' ), $singular ),
			'menu_name'                  => $plural,
		];

		$args = [
			'menu_icon'         => 'data:image/svg+xml;base64,PD94bWwgdmVyc2lvbj0iMS4wIiBlbmNvZGluZz0iVVRGLTgiIHN0YW5kYWxvbmU9Im5vIj8+CjwhRE9DVFlQRSBzdmcgUFVCTElDICItLy9XM0MvL0RURCBTVkcgMS4xLy9FTiIgImh0dHA6Ly93d3cudzMub3JnL0dyYXBoaWNzL1NWRy8xLjEvRFREL3N2ZzExLmR0ZCI+Cjxzdmcgd2lkdGg9IjEwMCUiIGhlaWdodD0iMTAwJSIgdmlld0JveD0iMCAwIDgwMCA4MDAiIHZlcnNpb249IjEuMSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIiB4bWxuczp4bGluaz0iaHR0cDovL3d3dy53My5vcmcvMTk5OS94bGluayIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSIgeG1sbnM6c2VyaWY9Imh0dHA6Ly93d3cuc2VyaWYuY29tLyIgc3R5bGU9ImZpbGwtcnVsZTpldmVub2RkO2NsaXAtcnVsZTpldmVub2RkO3N0cm9rZS1saW5lam9pbjpyb3VuZDtzdHJva2UtbWl0ZXJsaW1pdDoyOyI+CiAgICA8ZyBpZD0iU1ZHUmVwb19pY29uQ2FycmllciIgdHJhbnNmb3JtPSJtYXRyaXgoMC43ODEyNSwwLDAsMC43ODEyNSwwLDApIj4KICAgICAgICA8cGF0aCBkPSJNNjQsNTEyQzY0LDI2Ni4yMzQgMjY2LjIzNCw2NCA1MTIsNjRDNzU3Ljc2Niw2NCA5NjAsMjY2LjIzNCA5NjAsNTEyQzk2MCw3NTcuNzY2IDc1Ny43NjYsOTYwIDUxMiw5NjBDMjY2LjIzNCw5NjAgNjQsNzU3Ljc2NiA2NCw1MTJaTTUxMiwyMzQuNjY3TDQyOC44LDQwMy4yTDI0My4yLDQzMC45MzNMMzc3LjYsNTYxLjA2N0wzNDUuNiw3NDYuNjY3TDUxMiw2NTkuMkw2NzguNCw3NDYuNjY3TDY0Ni40LDU2MS4wNjdMNzgwLjgsNDMwLjkzM0w1OTUuMiw0MDMuMkw1MTIsMjM0LjY2N1oiLz4KICAgIDwvZz4KPC9zdmc+Cg==',
			'labels'            => $labels,
			'description'       => __( 'Concise reviews of media, products, and experiences.', 'mediapress-config' ),
			'show_ui'           => true,
			'show_admin_column' => true,
			'query_var'         => true,
			'show_in_rest'      => true,
			'public'            => true,
			'has_archive'       => $slug,
			'supports'          => [ 'title', 'editor', 'excerpt', 'thumbnail', 'custom-fields', 'revisions' ],
			'rewrite'           => [
				'slug'       => $slug,
				'with_front' => false,
			],
			'taxonomies'        => [ 'category' ],
		];

		register_post_type(
			$slug,
			$args
		);
	}

	/**
	 * Register Reviews Block Pattern Categories.
	 *
	 * @return void
	 */
	public function register_reviews_block_pattern_categories(): void {

		$block_pattern_categories = array(
			'reviews' => array(
				'label' => __( 'Reviews', 'mediapress-theme' ),
			),
		);

		foreach ( $block_pattern_categories as $name => $properties ) {
			register_block_pattern_category( $name, $properties );
		}
	}

	/**
	 * Register Reviews meta
	 *
	 * @return void
	 */
	public function register_reviews_meta(): void {
		/**
		 * Review rating meta.
		 */
		register_meta(
			'post',
			'mediapress_config_reviews_content_rating',
			[
				'single'            => true,
				'default'           => 3,
				'show_in_rest'      => true,
				'type'              => 'integer',
				'sanitize_callback' => 'absint',
				'label'             => __( 'Content Rating', 'mediapress-config' ),
				'object_subtype'    => 'reviews',
			]
		);
	}

	/**
	 * Register additional fields and field groups for MediaPress Fields.
	 *
	 * @param array{'fieldGroups'?: array<mixed>, 'fields'?: array<mixed>} $config The current fields config.
	 *
	 * @return array{'fieldGroups': array<mixed>, 'fields': array<mixed>} The new config with byline field added.
	 */
	public function register_mediapress_fields( $config ): array {
		if ( ! $this->is_reviews_enabled() ) {
			return $config;
		}

		if ( ! isset( $config['fieldGroups'] ) ) {
			$config['fieldGroups'] = [];
		}

		if ( ! isset( $config['fields'] ) ) {
			$config['fields'] = [];
		}

		$config['fieldGroups'][] = [
			'name'    => 'mediapress_config_review_details',
			'label'   => __( 'Review Details', 'mediapress-config' ),
			'context' => [
				'type' => 'postType',
				'key'  => [ 'reviews' ],
			],
			'fields'  => [
				'mediapress_config_reviews_content_rating',
			],
		];

		$config['fields'][] = [
			'name'        => 'mediapress_config_reviews_content_rating',
			'type'        => 'number',
			'label'       => __( 'Content Rating', 'mediapress-config' ),
			'description' => __( 'The rating for the reviewed content', 'mediapress-config' ),
			'source'      => [
				'type' => 'postMeta',
				'key'  => 'mediapress_config_reviews_content_rating',
			],
		];

		return $config;
	}

	/**
	 * Register Reviews block binding sources
	 *
	 * @return void
	 */
	public function register_review_stars_binding_source(): void {
		if ( ! function_exists( 'register_block_bindings_source' ) ) {
			return;
		}

		register_block_bindings_source(
			'mediapress-config/review-rating',
			[
				'label'              => __( 'MediaPress Review Rating', 'mediapress-config' ),
				'get_value_callback' => [ $this, 'handle_block_binding_review_stars_values' ],
				'uses_context'       => [ 'postType', 'postId' ],
			]
		);
	}

	/**
	 * Register supported binding attributes for the review-stars block.
	 *
	 * @param array<int, string> $supported_attributes Supported attributes for this block type.
	 *
	 * @return array<int, string>
	 */
	public function register_review_stars_binding_attributes( array $supported_attributes ): array {
		$supported_attributes[] = 'starRating';
		$supported_attributes[] = 'maxStarRating';

		return array_values( array_unique( $supported_attributes ) );
	}

	/**
	 * Resolves review stars block binding values in Query Loop/post context.
	 *
	 * @param array     $source_args    Block binding source arguments.
	 * @param \WP_Block $block_instance The block instance.
	 *
	 * @return mixed The relevant value of the meta field to be used for block binding.
	 */
	public function handle_block_binding_review_stars_values( array $source_args, \WP_Block $block_instance ): mixed {
		$post_id = isset( $block_instance->context['postId'] ) ? absint( $block_instance->context['postId'] ) : 0;

		if ( $post_id <= 0 ) {
			return null;
		}

		$binding_key = isset( $source_args['key'] ) ? (string) $source_args['key'] : '';

		switch ( $binding_key ) {
			case 'mediapress_config_reviews_content_rating':
				$review_stars_value = (int) get_post_meta( $post_id, $binding_key, true );
				return $review_stars_value;

			case 'mediapress_config_reviews_content_max_rating':
				return $this->reviews_max_value;

			default:
				return null;
		}
	}

	/**
	 * Returns the normalized hook context slug when available.
	 *
	 * @param mixed $context Parsed template context.
	 *
	 * @return string
	 */
	private function get_hook_context_slug( $context ): string {
		if ( is_array( $context ) && isset( $context['slug'] ) && is_string( $context['slug'] ) ) {
			return $context['slug'];
		}

		if ( is_object( $context ) && isset( $context->slug ) && is_string( $context->slug ) ) {
			return $context->slug;
		}

		return '';
	}

	/**
	 * Hooks Review Stars block before Post Title on singular front-end views.
	 *
	 * @param mixed $hooked_block_types Existing block types to hook.
	 * @param mixed $relative_position  Relative position for the current anchor.
	 * @param mixed $anchor_block_type  Anchor block type being processed.
	 * @param mixed $context            Parsed template context.
	 *
	 * @return array<string>
	 */
	public function block_hook_review_stars_to_main_post_title( $hooked_block_types, $relative_position, $anchor_block_type, $context ) {
		if ( ! $this->is_reviews_enabled() || ! is_singular( 'reviews' ) ) {
			return $hooked_block_types;
		}

		$context_slug = $this->get_hook_context_slug( $context );

		if ( 'before' === $relative_position && 'core/post-title' === $anchor_block_type && '' !== $context_slug && in_array( $context_slug, self::REVIEW_STARS_ANCHOR_CONTEXTS, true ) ) {
			$hooked_block_types[] = 'mediapress-config/review-stars';
		}

		return $hooked_block_types;
	}

	/**
	 * Modifies the hooked post-terms block attributes.
	 *
	 * @param mixed $parsed_hooked_block The hooked anchor block contents.
	 * @param mixed $_hooked_block_type  The name of the hooked block type.
	 * @param mixed $relative_position   Relative position for the current anchor.
	 * @param mixed $parsed_anchor_block The parsed anchor block contents.
	 * @param mixed $context             Parsed template context.
	 *
	 * @return array<string>
	 */
	public function modify_hooked_review_stars_block( $parsed_hooked_block, $_hooked_block_type, $relative_position, $parsed_anchor_block, $context ) {
		if ( ! $this->is_reviews_enabled() ) {
			return $parsed_hooked_block;
		}

		$context_slug = $this->get_hook_context_slug( $context );

		// Has the hooked block been suppressed by a previous filter?
		if ( is_null( $parsed_hooked_block ) ) {
			return $parsed_hooked_block;
		}

		// Only apply the updated attributes if the block is hooked before a Post Title block.
		if ( 'core/post-title' === ( $parsed_anchor_block['blockName'] ?? '' ) && 'before' === $relative_position && '' !== $context_slug ) {

			$hooked_block_attrs = is_array( $parsed_hooked_block['attrs'] ?? null ) ? $parsed_hooked_block['attrs'] : [];

			if ( 'mediapress-theme/hidden-post-header' === $context_slug ) {
				$hooked_block_attrs['layout']       = [
					'type'           => 'flex',
					'justifyContent' => 'center',
					'flexWrap'       => 'nowrap',
				];
				$hooked_block_attrs['metadata']     = [
					'bindings' => [
						'starRating'    => [
							'source' => 'mediapress-config/review-rating',
							'args'   => [
								'key' => 'mediapress_config_reviews_content_rating',
							],
						],
						'maxStarRating' => [
							'source' => 'mediapress-config/review-rating',
							'args'   => [
								'key' => 'mediapress_config_reviews_content_max_rating',
							],
						],
					],
				];
				$hooked_block_attrs['style']        = isset( $hooked_block_attrs['style'] ) && is_array( $hooked_block_attrs['style'] ) ? $hooked_block_attrs['style'] : [];
				$hooked_block_attrs['style']['css'] = '--mediapress-review-stars-icon-block-size: var(--wp--preset--font-size--x-large); --mediapress-review-stars-icon-inline-size: var(--wp--preset--font-size--x-large);';
			}

			if ( 'mediapress-theme/layout-full-post-featured-image' === $context_slug ) {
				$hooked_block_attrs['style']        = isset( $hooked_block_attrs['style'] ) && is_array( $hooked_block_attrs['style'] ) ? $hooked_block_attrs['style'] : [];
				$hooked_block_attrs['style']['css'] = '--mediapress-review-stars-icon-block-size: var(--wp--preset--font-size--xx-large); --mediapress-review-stars-icon-inline-size: var(--wp--preset--font-size--xx-large);';
			}

			$parsed_hooked_block['attrs'] = $hooked_block_attrs;
		}

		return $parsed_hooked_block;
	}

	/**
	 * Add the Reviews post type to support MediaPress Authors.
	 *
	 * @param array $post_types The currently supported post types.
	 *
	 * @return array The updated post types.
	 */
	public static function support_mediapress_authors_reviews( array $post_types ): array {
		if ( ! in_array( 'reviews', $post_types, true ) ) {
			$post_types[] = 'reviews';
		}

		return $post_types;
	}

	/**
	 * Outputs Review schema on singular Review entries when Yoast is inactive.
	 *
	 * @return void
	 */
	public function output_reviews_structured_data(): void {
		// Limit the output of the structured data. Allow Yoast SEO to replace manual output.
		if ( ! $this->is_reviews_enabled() || ! is_singular( 'reviews' ) || defined( 'WPSEO_VERSION' ) ) {
			return;
		}

		$post_id       = get_queried_object_id();
		$review_schema = $this->build_review_schema_data( $post_id );

		if ( [] === $review_schema ) {
			return;
		}

		echo '<script type="application/ld+json" class="mediapress-config-schema-review">';
		echo wp_json_encode( $review_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE );
		echo '</script>';
	}

	/**
	 * Builds Review schema data for a Review post.
	 *
	 * @param int $post_id The current post ID.
	 *
	 * @return array<string, mixed> The schema data.
	 */
	private function build_review_schema_data( int $post_id ): array {
		if ( $post_id <= 0 || 'reviews' !== get_post_type( $post_id ) ) {
			return [];
		}

		$rating_value = (int) get_post_meta( $post_id, 'mediapress_config_reviews_content_rating', true );
		if ( $rating_value <= 0 ) {
			$rating_value = 3;
		}

		if ( class_exists( 'MediaPress\Authors\Authors' ) ) {
			$mediapress_author = \MediaPress\Authors\Authors::get( $post_id );
			if ( ! empty( $mediapress_author ) && is_array( $mediapress_author ) && isset( $mediapress_author[0] ) ) {
				$mediapress_author_name = $mediapress_author[0]->name;
			}
		}

		$post_url = get_permalink( $post_id );

		return [
			'@context'      => 'https://schema.org',
			'@type'         => 'Review',
			'@id'           => $post_url . '#/schema/review',
			'url'           => $post_url,
			'name'          => get_the_title( $post_id ),
			'reviewBody'    => wp_strip_all_tags( (string) get_the_excerpt( $post_id ) ),
			'datePublished' => get_post_time( 'c', true, $post_id ),
			'dateModified'  => get_post_modified_time( 'c', true, $post_id ),
			'author'        => [
				'@type' => 'Person',
				'name'  => isset( $mediapress_author_name ) ? $mediapress_author_name : get_the_author_meta( 'display_name' ),
			],
			'itemReviewed'  => [
				'@type' => 'CreativeWork',
				'name'  => get_the_title( $post_id ),
			],
			'reviewRating'  => [
				'@type'       => 'Rating',
				'ratingValue' => $rating_value,
				'bestRating'  => $this->reviews_max_value,
				'worstRating' => 0,
			],
		];
	}

	/**
	 * Appends Review schema to Yoast's graph for singular Review entries.
	 *
	 * @param array $graph The current schema graph.
	 *
	 * @return array The updated schema graph.
	 */
	public function apply_reviews_structured_data( array $graph ): array {
		if ( ! $this->is_reviews_enabled() || ! is_singular( 'reviews' ) ) {
			return $graph;
		}

		$post_id       = get_queried_object_id();
		$review_schema = $this->build_review_schema_data( $post_id );

		if ( [] === $review_schema ) {
			return $graph;
		}

		// Avoid duplication of Review schema if already present.
		foreach ( $graph as $graph_piece ) {
			if ( ! is_array( $graph_piece ) ) {
				continue;
			}

			$types = $graph_piece['@type'] ?? null;
			if ( is_string( $types ) && 'Review' === $types ) {
				return $graph;
			}

			if ( is_array( $types ) && in_array( 'Review', $types, true ) ) {
				return $graph;
			}
		}

		$graph[] = $review_schema;

		return $graph;
	}
}
