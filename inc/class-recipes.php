<?php

declare( strict_types = 1 );

namespace MediaPress_Config;

/**
 * Handles the Recipes post type and meta fields.
 */
class Recipes {

	/**
	 * Cached value for whether recipes features are enabled.
	 *
	 * @var bool|null
	 */
	private ?bool $recipes_enabled = null;

	/**
	 * Constructor
	 */
	public function __construct() {
		add_action( 'init', [ $this, 'register_recipes' ] );
		add_filter( 'mediapress_fields_config', [ $this, 'register_mediapress_fields' ] );
		add_filter( 'mediapress_authors_supported_post_types', [ $this, 'support_mediapress_authors_recipes' ] );
		add_action( 'wp_head', [ $this, 'output_recipes_structured_data' ], 20 );
		add_filter( 'wpseo_schema_graph', [ $this, 'apply_recipes_structured_data' ], 20 );
	}

	/**
	 * Determines whether Recipes features are enabled.
	 *
	 * Uses a per-request cache so the filter is only applied once.
	 *
	 * @return bool
	 */
	private function is_recipes_enabled(): bool {
		if ( null !== $this->recipes_enabled ) {
			return $this->recipes_enabled;
		}

		/**
		 * Filter to enable / disable Recipes features.
		 *
		 * @param bool $enable_recipes Whether to enable Recipes features. Default true.
		 */
		$this->recipes_enabled = (bool) apply_filters( 'mediapress_config_enable_recipes_features', true );

		return $this->recipes_enabled;
	}

	/**
	 * Register the Recipes post type and meta
	 *
	 * @return void
	 */
	public function register_recipes(): void {
		if ( ! $this->is_recipes_enabled() ) {
			return;
		}

		$this->register_recipes_post_type();
		$this->register_recipes_meta();
		$this->register_recipes_diet_taxonomy();
		$this->register_recipes_block_pattern_categories();
	}

	/**
	 * Register the Recipes post type
	 *
	 * @return void
	 */
	public function register_recipes_post_type(): void {
		$singular = __( 'Recipe', 'mediapress-config' );
		$plural   = __( 'Recipes', 'mediapress-config' );
		$slug     = 'recipes';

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
			'menu_icon'         => 'data:image/svg+xml;base64,PD94bWwgdmVyc2lvbj0iMS4wIiBlbmNvZGluZz0iaXNvLTg4NTktMSI/Pgo8IS0tIFVwbG9hZGVkIHRvOiBTVkcgUmVwbywgd3d3LnN2Z3JlcG8uY29tLCBHZW5lcmF0b3I6IFNWRyBSZXBvIE1peGVyIFRvb2xzIC0tPgo8IURPQ1RZUEUgc3ZnIFBVQkxJQyAiLS8vVzNDLy9EVEQgU1ZHIDEuMS8vRU4iICJodHRwOi8vd3d3LnczLm9yZy9HcmFwaGljcy9TVkcvMS4xL0RURC9zdmcxMS5kdGQiPgo8c3ZnIGZpbGw9IiMwMDAwMDAiIGhlaWdodD0iODAwcHgiIHdpZHRoPSI4MDBweCIgdmVyc2lvbj0iMS4xIiBpZD0iQ2FwYV8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiAKCSB2aWV3Qm94PSIwIDAgMTk2Ljk3OSAxOTYuOTc5IiB4bWw6c3BhY2U9InByZXNlcnZlIj4KPGc+Cgk8cGF0aCBkPSJNNDMuNDgsMEMyOC4xLDAuMDAzLDE1LjU4OCwxMi41MTcsMTUuNTg4LDI3Ljg5NnYxNDEuMTg4YzAsMTUuMzgsMTIuNTEyLDI3Ljg5NCwyNy44OTMsMjcuODk2aDEzMS42NgoJCWMzLjQ1MiwwLDYuMjUtMi43OTgsNi4yNS02LjI1di0yMS42NDZ2LTIxLjY0NlY0OS41NDJWNi4yNWMwLTMuNDUyLTIuNzk4LTYuMjUtNi4yNS02LjI1SDQzLjQ4eiBNNDMuNDgxLDEyLjVoMTI1LjQxdjM3LjA0MgoJCXY5MS42NDVINDMuNDhjLTUuNjg3LDAuMDAxLTEwLjk3OCwxLjcxNi0xNS4zOTIsNC42NDlWMjcuODk2QzI4LjA4OCwxOS40MDgsMzQuOTk0LDEyLjUwMSw0My40ODEsMTIuNXogTTE2OC44OTEsMTg0LjQ3OUg0My40ODIKCQljLTguNDg4LTAuMDAxLTE1LjM5NC02LjkwOC0xNS4zOTQtMTUuMzk2YzAtOC40ODgsNi45MDUtMTUuMzk1LDE1LjM5My0xNS4zOTZoMTI1LjQxdjkuMTQ2aC05OC40MWMtMy40NTIsMC02LjI1LDIuNzk4LTYuMjUsNi4yNQoJCWMwLDMuNDUyLDIuNzk4LDYuMjUsNi4yNSw2LjI1aDk4LjQxVjE4NC40Nzl6Ii8+Cgk8cGF0aCBkPSJNNzMuNDk2LDg3Ljd2MjMuNjY0YzAsMy40NTIsMi43OTgsNi4yNSw2LjI1LDYuMjVoMzcuNDg2YzMuNDUyLDAsNi4yNS0yLjc5OCw2LjI1LTYuMjVWODcuNzAxCgkJYzguMjU4LTMuMzE1LDEzLjk4Mi0xMS40MTMsMTMuOTgyLTIwLjY2OWMwLTExLjkzNS05LjQzNy0yMS43MDYtMjEuMjQtMjIuMjQ0Yy00LjE2MS01LjUwNi0xMC42NDQtOC43OTEtMTcuNzM0LTguNzkxCgkJYy03LjA5MywwLTEzLjU3NSwzLjI4NS0xNy43MzUsOC43OTFjLTExLjgwNCwwLjUzOC0yMS4yNDEsMTAuMzEtMjEuMjQxLDIyLjI0NEM1OS41MTQsNzYuMjg5LDY1LjIzOSw4NC4zODYsNzMuNDk2LDg3Ljd6CgkJIE04MS43ODIsNTcuMjY1YzAuNDczLDAsMC45NTQsMC4wMzUsMS40MzMsMC4xMDVjMi42ODYsMC4zOTcsNS4zMTMtMC45ODYsNi41MTItMy40MThjMS42NjEtMy4zNjQsNS4wMi01LjQ1NSw4Ljc2NS01LjQ1NQoJCWMzLjc0NCwwLDcuMTAzLDIuMDkxLDguNzY2LDUuNDU3YzEuMiwyLjQzMiwzLjgzOSwzLjgxMSw2LjUxMywzLjQxNmMwLjQ3Ni0wLjA3LDAuOTU2LTAuMTA1LDEuNDI5LTAuMTA1CgkJYzUuMzg2LDAsOS43NjgsNC4zODIsOS43NjgsOS43NjhjMCw0LjkwNS0zLjY2Myw5LjA2OS04LjUyLDkuNjg1Yy0zLjEyMiwwLjM5Ni01LjQ2MywzLjA1My01LjQ2Myw2LjJ2MjIuMTk2SDg1Ljk5NlY4My4zMzEKCQljMC0wLjAwNywwLjAwMS0wLjAxNSwwLjAwMS0wLjAyMWMwLjIwNy0zLjI5My0yLjE4Mi02LjE4LTUuNDU1LTYuNTkzYy00Ljg2Mi0wLjYxMy04LjUyOC00Ljc3Ni04LjUyOC05LjY4NQoJCUM3Mi4wMTQsNjEuNjQ2LDc2LjM5Niw1Ny4yNjUsODEuNzgyLDU3LjI2NXoiLz4KPC9nPgo8L3N2Zz4=',
			'labels'            => $labels,
			'description'       => __( 'Step-by-step recipes with ingredients and cooking instructions.', 'mediapress-config' ),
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
	 * Register Recipes Block Pattern Categories.
	 *
	 * @return void
	 */
	public function register_recipes_block_pattern_categories(): void {

		$block_pattern_categories = array(
			'recipes' => array(
				'label' => __( 'Recipes', 'mediapress-theme' ),
			),
		);

		foreach ( $block_pattern_categories as $name => $properties ) {
			register_block_pattern_category( $name, $properties );
		}
	}

	/**
	 * Register Recipes meta
	 *
	 * @return void
	 */
	public function register_recipes_meta(): void {
		/**
		 * Recipe preperation time meta.
		 */
		register_meta(
			'post',
			'mediapress_config_recipes_prep_time',
			[
				'single'            => true,
				'default'           => '',
				'show_in_rest'      => true,
				'type'              => 'string',
				'sanitize_callback' => 'sanitize_text_field',
				'label'             => __( 'Preparation Time', 'mediapress-config' ),
				'object_subtype'    => 'recipes',
			]
		);

		/**
		 * Recipe cooking time meta.
		 */
		register_meta(
			'post',
			'mediapress_config_recipes_cook_time',
			[
				'single'            => true,
				'default'           => '',
				'show_in_rest'      => true,
				'type'              => 'string',
				'sanitize_callback' => 'sanitize_text_field',
				'label'             => __( 'Cooking Time', 'mediapress-config' ),
				'object_subtype'    => 'recipes',
			]
		);

		/**
		 * Recipe number of servings meta.
		 */
		register_meta(
			'post',
			'mediapress_config_recipes_servings',
			[
				'single'            => true,
				'default'           => '',
				'show_in_rest'      => true,
				'type'              => 'string',
				'sanitize_callback' => 'sanitize_text_field',
				'label'             => __( 'Number of Servings', 'mediapress-config' ),
				'object_subtype'    => 'recipes',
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
		if ( ! $this->is_recipes_enabled() ) {
			return $config;
		}

		if ( ! isset( $config['fieldGroups'] ) ) {
			$config['fieldGroups'] = [];
		}

		if ( ! isset( $config['fields'] ) ) {
			$config['fields'] = [];
		}

		$config['fieldGroups'][] = [
			'name'    => 'mediapress_config_recipe_details',
			'label'   => __( 'Recipe Details', 'mediapress-config' ),
			'context' => [
				'type' => 'postType',
				'key'  => [ 'recipes' ],
			],
			'fields'  => [
				'mediapress_config_recipes_prep_time',
				'mediapress_config_recipes_cook_time',
				'mediapress_config_recipes_servings',
			],
		];

		$config['fields'][] = [
			'name'        => 'mediapress_config_recipes_prep_time',
			'type'        => 'text',
			'label'       => __( 'Preparation Time', 'mediapress-config' ),
			'description' => __( 'The preparation time for the recipe', 'mediapress-config' ),
			'source'      => [
				'type' => 'postMeta',
				'key'  => 'mediapress_config_recipes_prep_time',
			],
		];

		$config['fields'][] = [
			'name'        => 'mediapress_config_recipes_cook_time',
			'type'        => 'text',
			'label'       => __( 'Cooking Time', 'mediapress-config' ),
			'description' => __( 'The cooking time for the recipe', 'mediapress-config' ),
			'source'      => [
				'type' => 'postMeta',
				'key'  => 'mediapress_config_recipes_cook_time',
			],
		];

		$config['fields'][] = [
			'name'        => 'mediapress_config_recipes_servings',
			'type'        => 'text',
			'label'       => __( 'Number of Servings', 'mediapress-config' ),
			'description' => __( 'The number of servings the recpie yields', 'mediapress-config' ),
			'source'      => [
				'type' => 'postMeta',
				'key'  => 'mediapress_config_recipes_servings',
			],
		];

		return $config;
	}

	/**
	 * Register Recipes Diet Taxonomy
	 *
	 * @return void
	 */
	public function register_recipes_diet_taxonomy(): void {
		$singular = __( 'Diet', 'mediapress-config' );
		$plural   = __( 'Diets', 'mediapress-config' );

		register_taxonomy(
			'diets',
			[ 'recipes' ],
			[
				'hierarchical'      => true,
				'labels'            => [
					'name'                       => $plural,
					'singular_name'              => $singular,
					/* translators: %s: taxonomy name */
					'search_items'               => sprintf( __( 'Search %s', 'mediapress-config' ), $plural ),
					/* translators: %s: taxonomy name */
					'popular_items'              => sprintf( __( 'Popular %s', 'mediapress-config' ), $plural ),
					/* translators: %s: taxonomy name */
					'all_items'                  => sprintf( __( 'All %s', 'mediapress-config' ), $plural ),
					/* translators: %s: taxonomy name */
					'parent_item'                => sprintf( __( 'Parent %s', 'mediapress-config' ), $singular ),
					/* translators: %s: taxonomy name */
					'parent_item_colon'          => sprintf( __( 'Parent %s:', 'mediapress-config' ), $singular ),
					/* translators: %s: taxonomy name */
					'edit_item'                  => sprintf( __( 'Edit %s', 'mediapress-config' ), $singular ),
					/* translators: %s: taxonomy name */
					'update_item'                => sprintf( __( 'Update %s', 'mediapress-config' ), $singular ),
					/* translators: %s: taxonomy name */
					'add_new_item'               => sprintf( __( 'Add New %s', 'mediapress-config' ), $singular ),
					/* translators: %s: taxonomy name */
					'new_item_name'              => sprintf( __( 'New %s Name', 'mediapress-config' ), $singular ),
					/* translators: %s: taxonomy name */
					'template_name'              => sprintf( __( '%s Archives', 'mediapress-config' ), $singular ),
					/* translators: %s: taxonomy name */
					'separate_items_with_commas' => sprintf( __( 'Separate %s with commas', 'mediapress-config' ), $plural ),
					/* translators: %s: taxonomy name */
					'add_or_remove_items'        => sprintf( __( 'Add or remove %s', 'mediapress-config' ), $plural ),
					/* translators: %s: taxonomy name */
					'choose_from_most_used'      => sprintf( __( 'Choose from most used %s', 'mediapress-config' ), $plural ),
					/* translators: %s: taxonomy name */
					'not_found'                  => sprintf( __( 'No %s found', 'mediapress-config' ), $plural ),
					'menu_name'                  => $plural,
				],
				'show_in_rest'      => true,
				'show_ui'           => true,
				'show_admin_column' => true,
				'query_var'         => true,
				'rewrite'           => [
					'slug' => 'diets',
				],
			]
		);
	}

	/**
	 * Add the Recipes post type to support MediaPress Authors.
	 *
	 * @param array $post_types The currently supported post types.
	 *
	 * @return array The updated post types.
	 */
	public static function support_mediapress_authors_recipes( array $post_types ): array {
		if ( ! in_array( 'recipes', $post_types, true ) ) {
			$post_types[] = 'recipes';
		}

		return $post_types;
	}

	/**
	 * Outputs Recipe schema on singular Recipe entries when Yoast is inactive.
	 *
	 * @return void
	 */
	public function output_recipes_structured_data(): void {
		// Limit the output of the structured data. Allow Yoast SEO to replace manual output.
		if ( ! $this->is_recipes_enabled() || ! is_singular( 'recipes' ) || defined( 'WPSEO_VERSION' ) ) {
			return;
		}

		$post_id       = get_queried_object_id();
		$recipe_schema = $this->build_recipe_schema_data( $post_id );

		if ( [] === $recipe_schema ) {
			return;
		}

		echo '<script type="application/ld+json" class="mediapress-config-schema-recipe">';
		echo wp_json_encode( $recipe_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE );
		echo '</script>';
	}

	/**
	 * Distil supported values from Post assigned Diet term names.
	 *
	 * @param int $post_id The current post ID.
	 *
	 * @return array<string> The supported names of assigned Diet terms.
	 */
	public function distil_diet_term_names( int $post_id ): array {
		$suitable_for_diet_terms = [];

		$term_names = wp_get_post_terms(
			$post_id,
			'diets',
			[ 'fields' => 'names' ]
		);

		foreach ( $term_names as $term_name ) {
			switch ( $term_name ) {
				case 'Healthy':
					$suitable_for_diet_terms[] = 'LowCalorieDiet';
					$suitable_for_diet_terms[] = 'LowFatDiet';
					break;

				case 'Vegetarian':
					$suitable_for_diet_terms[] = 'VegetarianDiet';
					break;

				case 'Vegan':
					$suitable_for_diet_terms[] = 'VeganDiet';
					break;
			}
		}

		return $suitable_for_diet_terms;
	}

	/**
	 * Builds Recipe schema data for a Recipe post.
	 *
	 * @param int $post_id The current post ID.
	 *
	 * @return array<string, mixed> The schema data.
	 */
	private function build_recipe_schema_data( int $post_id ): array {
		if ( $post_id <= 0 || 'recipes' !== get_post_type( $post_id ) ) {
			return [];
		}

		$recipe_prep_time = (int) get_post_meta( $post_id, 'mediapress_config_recipes_prep_time', true );
		if ( $recipe_prep_time <= 0 ) {
			$recipe_prep_time = 30;
		}

		$recipe_cook_time = (int) get_post_meta( $post_id, 'mediapress_config_recipes_cook_time', true );
		if ( $recipe_cook_time <= 0 ) {
			$recipe_cook_time = 30;
		}

		$recipe_serves = (int) get_post_meta( $post_id, 'mediapress_config_recipes_servings', true );
		if ( $recipe_serves <= 0 ) {
			$recipe_serves = 4;
		}

		if ( class_exists( 'MediaPress\Authors\Authors' ) ) {
			$mediapress_author = \MediaPress\Authors\Authors::get( $post_id );
			if ( ! empty( $mediapress_author ) && is_array( $mediapress_author ) && isset( $mediapress_author[0] ) ) {
				$mediapress_author_name = $mediapress_author[0]->name;
			}
		}

		$post_url = get_permalink( $post_id );

		return [
			'@context'        => 'https://schema.org',
			'@type'           => 'Recipe',
			'@id'             => $post_url . '#/schema/recipe',
			'url'             => $post_url,
			'name'            => get_the_title( $post_id ),
			'author'          => [
				'@type' => 'Person',
				'name'  => isset( $mediapress_author_name ) ? $mediapress_author_name : get_the_author_meta( 'display_name' ),
			],
			'datePublished'   => get_post_time( 'c', true, $post_id ),
			'dateModified'    => get_post_modified_time( 'c', true, $post_id ),
			'description'     => get_the_excerpt( $post_id ),
			'prepTime'        => 'PT' . $recipe_prep_time . 'M',
			'cookTime'        => 'PT' . $recipe_cook_time . 'M',
			'totalTime'       => 'PT' . ( $recipe_prep_time + $recipe_cook_time ) . 'M',
			'recipeYield'     => $recipe_serves,
			'suitableForDiet' => $this->distil_diet_term_names( $post_id ),
		];
	}

	/**
	 * Appends Recipe schema to Yoast's graph for singular Recipe entries.
	 *
	 * @param array $graph The current schema graph.
	 *
	 * @return array The updated schema graph.
	 */
	public function apply_recipes_structured_data( array $graph ): array {
		$post_id       = get_queried_object_id();
		$recipe_schema = $this->build_recipe_schema_data( $post_id );

		if ( [] === $recipe_schema ) {
			return $graph;
		}

		// Avoid duplication of Recipe schema if already present.
		foreach ( $graph as $graph_piece ) {
			if ( ! is_array( $graph_piece ) ) {
				continue;
			}

			$types = $graph_piece['@type'] ?? null;
			if ( is_string( $types ) && 'Recipe' === $types ) {
				return $graph;
			}

			if ( is_array( $types ) && in_array( 'Recipe', $types, true ) ) {
				return $graph;
			}
		}

		$graph[] = $recipe_schema;

		return $graph;
	}
}
