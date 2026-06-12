<?php

declare( strict_types = 1 );

namespace MediaPress_Config;

use WP_CLI;
use WP_Error;
use WP_Post;
use WP_Term;

/**
 * WP-CLI command: scaffold dummy content for the MediaPress demo home page.
 *
 * Creates categories, authors (mediapress_author taxonomy terms), and posts
 * with featured images sideloaded from Picsum / Pravatar. Idempotent — re-running
 * skips items whose slugs already exist. Every scaffolded term/post is tagged
 * with the SCAFFOLD_MARKER so --reset can clean up without touching anything else.
 *
 * Usage:
 *   wp mediapress-config scaffold-content [--skip-images] [--reset --yes]
 */
class Scaffold_Content_CLI {

	private const COMMAND        = 'mediapress-config scaffold-content';
	private const AUTHOR_TAX     = 'mediapress_author';
	private const SCAFFOLD_MARKER = '_mediapress_config_scaffolded';
	private const PICSUM_BASE    = 'https://picsum.photos/seed';
	private const PRAVATAR_BASE  = 'https://i.pravatar.cc/400';

	public function __construct() {
		if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
			return;
		}

		WP_CLI::add_command( self::COMMAND, [ $this, 'run' ] );
	}

	/**
	 * Scaffold demo content. Idempotent.
	 *
	 * ## OPTIONS
	 *
	 * [--skip-images]
	 * : Skip featured-image and avatar downloads (much faster, for testing).
	 *
	 * [--reset]
	 * : Delete every previously-scaffolded post, author term, and category before scaffolding.
	 *   Only removes content tagged with the scaffold marker — your other content is untouched.
	 *   Requires --yes for confirmation.
	 *
	 * [--yes]
	 * : Skip the --reset confirmation prompt.
	 *
	 * @param array<int,string>       $args        Positional args (unused).
	 * @param array<string,bool|string> $assoc_args  Associative flags.
	 */
	public function run( array $args, array $assoc_args ): void {
		$skip_images = isset( $assoc_args['skip-images'] );
		$reset       = isset( $assoc_args['reset'] );

		if ( ! taxonomy_exists( self::AUTHOR_TAX ) ) {
			WP_CLI::error( sprintf( 'Taxonomy %s is not registered. Is the mediapress-core plugin (authors package) active?', self::AUTHOR_TAX ) );
		}

		if ( $reset ) {
			if ( empty( $assoc_args['yes'] ) ) {
				WP_CLI::confirm( 'This will permanently delete every previously-scaffolded post, author, and category. Continue?' );
			}
			$this->reset();
		}

		$data = $this->load_data();

		$cat_map    = $this->scaffold_categories( $data['categories'] );
		$author_map = $this->scaffold_authors( $data['authors'], $skip_images );
		$this->scaffold_posts( $data['posts'], $cat_map, $author_map, $skip_images );

		WP_CLI::success( 'Scaffold complete.' );
	}

	/**
	 * @return array{categories: array<int,array<string,string>>, authors: array<int,array<string,string>>, posts: array<int,array<string,mixed>>}
	 */
	private function load_data(): array {
		$path = Plugin::get_dir() . '/config/dummy-content.php';

		if ( ! file_exists( $path ) ) {
			WP_CLI::error( "Data file not found: $path" );
		}

		$data = require $path;

		if ( ! is_array( $data ) || ! isset( $data['categories'], $data['authors'], $data['posts'] ) ) {
			WP_CLI::error( 'Data file must return an array with keys: categories, authors, posts.' );
		}

		return $data;
	}

	// =========================================================================
	// Categories
	// =========================================================================

	/**
	 * @param array<int,array<string,string>> $categories
	 *
	 * @return array<string,int> slug => term_id
	 */
	private function scaffold_categories( array $categories ): array {
		$map      = [];
		$progress = WP_CLI\Utils\make_progress_bar( 'Categories', count( $categories ) );

		foreach ( $categories as $cat ) {
			$existing = get_term_by( 'slug', $cat['slug'], 'category' );

			if ( $existing instanceof WP_Term ) {
				$map[ $cat['slug'] ] = (int) $existing->term_id;
				$progress->tick();
				continue;
			}

			$result = wp_insert_term( $cat['name'], 'category', [ 'slug' => $cat['slug'] ] );

			if ( is_wp_error( $result ) ) {
				WP_CLI::warning( "Skipping category '{$cat['slug']}': " . $result->get_error_message() );
				$progress->tick();
				continue;
			}

			$term_id = (int) $result['term_id'];
			update_term_meta( $term_id, self::SCAFFOLD_MARKER, 1 );
			$map[ $cat['slug'] ] = $term_id;
			$progress->tick();
		}

		$progress->finish();
		return $map;
	}

	// =========================================================================
	// Authors (mediapress_author taxonomy)
	// =========================================================================

	/**
	 * @param array<int,array<string,string>> $authors
	 *
	 * @return array<string,int> slug => term_id
	 */
	private function scaffold_authors( array $authors, bool $skip_images ): array {
		$map      = [];
		$progress = WP_CLI\Utils\make_progress_bar( 'Authors', count( $authors ) );

		foreach ( $authors as $author ) {
			$existing = get_term_by( 'slug', $author['slug'], self::AUTHOR_TAX );

			if ( $existing instanceof WP_Term ) {
				$map[ $author['slug'] ] = (int) $existing->term_id;
				$progress->tick();
				continue;
			}

			$result = wp_insert_term(
				$author['name'],
				self::AUTHOR_TAX,
				[ 'slug' => $author['slug'] ]
			);

			if ( is_wp_error( $result ) ) {
				WP_CLI::warning( "Skipping author '{$author['slug']}': " . $result->get_error_message() );
				$progress->tick();
				continue;
			}

			$term_id = (int) $result['term_id'];

			update_term_meta( $term_id, self::SCAFFOLD_MARKER, 1 );

			if ( ! empty( $author['title'] ) ) {
				update_term_meta( $term_id, 'mediapress_authors_title', $author['title'] );
			}
			if ( ! empty( $author['prefix'] ) ) {
				update_term_meta( $term_id, 'mediapress_authors_prefix', $author['prefix'] );
			}

			if ( ! $skip_images ) {
				$avatar_id = $this->sideload_image(
					self::PRAVATAR_BASE . '?u=' . rawurlencode( $author['slug'] ),
					sprintf( 'Avatar — %s', $author['name'] )
				);
				if ( $avatar_id ) {
					update_term_meta( $term_id, 'mediapress_authors_avatar', $avatar_id );
					update_post_meta( $avatar_id, self::SCAFFOLD_MARKER, 1 );
				}
			}

			$map[ $author['slug'] ] = $term_id;
			$progress->tick();
		}

		$progress->finish();
		return $map;
	}

	// =========================================================================
	// Posts
	// =========================================================================

	/**
	 * @param array<int,array<string,mixed>> $posts
	 * @param array<string,int>              $cat_map
	 * @param array<string,int>              $author_map
	 */
	private function scaffold_posts( array $posts, array $cat_map, array $author_map, bool $skip_images ): void {
		$progress = WP_CLI\Utils\make_progress_bar( 'Posts', count( $posts ) );

		foreach ( $posts as $post ) {
			$existing = get_page_by_path( $post['slug'], OBJECT, 'post' );
			if ( $existing instanceof WP_Post ) {
				$progress->tick();
				continue;
			}

			$timestamp = strtotime( (string) $post['date'] ) ?: time();

			$post_id = wp_insert_post(
				[
					'post_type'     => 'post',
					'post_status'   => 'publish',
					'post_title'    => (string) $post['title'],
					'post_name'     => (string) $post['slug'],
					'post_excerpt'  => (string) $post['excerpt'],
					'post_content'  => $this->build_body( (string) $post['excerpt'] ),
					'post_date'     => gmdate( 'Y-m-d H:i:s', $timestamp ),
					'post_date_gmt' => gmdate( 'Y-m-d H:i:s', $timestamp ),
				],
				true
			);

			if ( is_wp_error( $post_id ) ) {
				WP_CLI::warning( "Skipping post '{$post['slug']}': " . $post_id->get_error_message() );
				$progress->tick();
				continue;
			}

			update_post_meta( $post_id, self::SCAFFOLD_MARKER, 1 );

			// Categories.
			$cat_ids = [];
			foreach ( (array) $post['categories'] as $slug ) {
				if ( isset( $cat_map[ $slug ] ) ) {
					$cat_ids[] = $cat_map[ $slug ];
				}
			}
			if ( $cat_ids ) {
				wp_set_post_terms( $post_id, $cat_ids, 'category' );
			}

			// Authors (mediapress_author + byline meta the theme's blocks consume).
			if ( ! empty( $post['author'] ) && isset( $author_map[ $post['author'] ] ) ) {
				$author_term_id = $author_map[ $post['author'] ];
				wp_set_post_terms( $post_id, [ $author_term_id ], self::AUTHOR_TAX );
				update_post_meta(
					$post_id,
					'mediapress_authors_byline',
					[
						[
							'id'     => $author_term_id,
							'prefix' => '',
							'suffix' => '',
						],
					]
				);
			}

			// Featured quote (consumed by the theme's content-quote-card pattern + binding).
			if ( ! empty( $post['featured_quote'] ) ) {
				update_post_meta( $post_id, 'mediapress_theme_featured_quote', (string) $post['featured_quote'] );
				update_post_meta( $post_id, 'mediapress_config_featured_quote', (string) $post['featured_quote'] );
			}

			// Featured image.
			if ( ! $skip_images && ! empty( $post['image_seed'] ) ) {
				$dims = $post['image_dims'] ?? '1600/1000';
				$url  = self::PICSUM_BASE . '/' . rawurlencode( (string) $post['image_seed'] ) . '/' . $dims;
				$attachment_id = $this->sideload_image( $url, (string) $post['title'], $post_id );
				if ( $attachment_id ) {
					set_post_thumbnail( $post_id, $attachment_id );
					update_post_meta( $attachment_id, self::SCAFFOLD_MARKER, 1 );
					if ( ! empty( $post['image_caption'] ) ) {
						update_post_meta( $post_id, 'featured_image_caption_override', (string) $post['image_caption'] );
					}
				}
			}

			$progress->tick();
		}

		$progress->finish();
	}

	// =========================================================================
	// Reset
	// =========================================================================

	private function reset(): void {
		// Posts (and their attached attachments).
		$post_ids = get_posts(
			[
				'post_type'      => [ 'post', 'attachment' ],
				'post_status'    => 'any',
				'numberposts'    => -1,
				'fields'         => 'ids',
				// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- one-off CLI cleanup.
				'meta_query'     => [
					[
						'key'     => self::SCAFFOLD_MARKER,
						'compare' => 'EXISTS',
					],
				],
			]
		);

		foreach ( $post_ids as $post_id ) {
			wp_delete_post( (int) $post_id, true );
		}

		// Terms in both taxonomies.
		foreach ( [ 'category', self::AUTHOR_TAX ] as $taxonomy ) {
			$terms = get_terms(
				[
					'taxonomy'   => $taxonomy,
					'hide_empty' => false,
					// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- one-off CLI cleanup.
					'meta_query' => [
						[
							'key'     => self::SCAFFOLD_MARKER,
							'compare' => 'EXISTS',
						],
					],
					'fields'     => 'ids',
				]
			);

			if ( is_wp_error( $terms ) ) {
				continue;
			}

			foreach ( $terms as $term_id ) {
				wp_delete_term( (int) $term_id, $taxonomy );
			}
		}

		WP_CLI::log( sprintf( 'Reset removed %d posts/attachments and any tagged terms.', count( $post_ids ) ) );
	}

	// =========================================================================
	// Helpers
	// =========================================================================

	private function build_body( string $excerpt ): string {
		return sprintf(
			"<!-- wp:paragraph -->\n<p>%s</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>%s</p>\n<!-- /wp:paragraph -->",
			esc_html( $excerpt ),
			esc_html( 'Continue reading — the full article will go here once an editor adds the body copy. This stub paragraph keeps the layout from collapsing on single-post views.' )
		);
	}

	/**
	 * Download an image and create an attachment. Returns attachment ID or 0.
	 */
	private function sideload_image( string $url, string $description, int $post_id = 0 ): int {
		if ( ! function_exists( 'media_handle_sideload' ) ) {
			require_once ABSPATH . 'wp-admin/includes/media.php';
			require_once ABSPATH . 'wp-admin/includes/file.php';
			require_once ABSPATH . 'wp-admin/includes/image.php';
		}

		$tmp = download_url( $url, 30 );

		if ( $tmp instanceof WP_Error ) {
			WP_CLI::warning( "Image download failed ($url): " . $tmp->get_error_message() );
			return 0;
		}

		$file_array = [
			'name'     => sanitize_file_name( basename( wp_parse_url( $url, PHP_URL_PATH ) ?: 'image.jpg' ) ) ?: 'image.jpg',
			'tmp_name' => $tmp,
		];

		// Ensure the filename has an extension; download_url often produces extensionless tmp files.
		if ( ! preg_match( '/\.(jpe?g|png|webp|gif)$/i', $file_array['name'] ) ) {
			$file_array['name'] .= '.jpg';
		}

		$attachment_id = media_handle_sideload( $file_array, $post_id, $description );

		if ( $attachment_id instanceof WP_Error ) {
			@unlink( $tmp );
			WP_CLI::warning( "Sideload failed ($url): " . $attachment_id->get_error_message() );
			return 0;
		}

		return (int) $attachment_id;
	}
}
