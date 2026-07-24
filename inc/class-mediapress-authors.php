<?php

declare( strict_types = 1 );

namespace MediaPress_Config;

/**
 * Customisations for the MediaPress Authors Package.
 */
class Mediapress_Authors {
	/**
	 * Author Instagram Meta Key
	 *
	 * @var string
	 */
	public const AUTHOR_INSTAGRAM = 'mediapress_authors_instagram_url';

	/**
	 * Author Facebook Meta Key
	 *
	 * @var string
	 */
	public const AUTHOR_LINKEDIN = 'mediapress_authors_linkedin_url';

	/**
	 * Author X Meta Key
	 *
	 * @var string
	 */
	public const AUTHOR_X = 'mediapress_authors_x_url';

	/**
	 * Cached taxonomy slug from MediaPress Authors package.
	 *
	 * @var string|null
	 */
	private ?string $tax_slug = null;

	/**
	 * Determines whether the MediaPress Authors package is available.
	 *
	 * Uses a per-request cache so the check is only performed once.
	 *
	 * @return bool
	 */
	private function is_authors_package_available(): bool {
		if ( null !== $this->tax_slug ) {
			return true;
		}

		if ( ! class_exists( '\MediaPress\Authors\Authors' ) ) {
			return false;
		}

		if ( ! defined( '\MediaPress\Authors\Authors::TAX_SLUG' ) ) {
			return false;
		}

		$this->tax_slug = \MediaPress\Authors\Authors::TAX_SLUG;

		return true;
	}

	/**
	 * Get the taxonomy slug.
	 *
	 * @return string
	 */
	private function get_tax_slug(): string {
		if ( ! $this->is_authors_package_available() ) {
			return '';
		}

		return $this->tax_slug;
	}

	/**
	 * Init constructor.
	 */
	public function __construct() {
		if ( ! $this->is_authors_package_available() ) {
			return;
		}

		// MediaPress Author term meta.
		add_action( 'init', [ $this, 'register_additional_author_term_meta' ] );

		// MediaPress Author term meta fields.
		add_action( $this->get_tax_slug() . '_edit_form_fields', [ $this, 'render_additional_author_edit_term_fields' ], 10, 2 );

		// MediaPress Author term meta saving.
		add_action( 'edited_' . $this->get_tax_slug(), [ $this, 'edit_additional_author_meta' ], 10, 1 );
	}

	/**
	 * Ensure custom meta is saved when editing an author term.
	 *
	 * @param int $term_id The term ID.
	 */
	public function edit_additional_author_meta( int $term_id ): void {
		if ( ! $this->is_authors_package_available() ) {
			return;
		}

		$nonce = isset( $_POST['_wpnonce'] ) ? sanitize_text_field( wp_unslash( $_POST['_wpnonce'] ) ) : '';

		if ( ! $nonce ) {
			return;
		}

		if ( ! wp_verify_nonce( $nonce, 'update-tag_' . $term_id ) ) {
			return;
		}

		if ( ! current_user_can( 'edit_term', $term_id, $this->get_tax_slug() ) ) {
			return;
		}

		$meta_keys = [
			self::AUTHOR_INSTAGRAM,
			self::AUTHOR_LINKEDIN,
			self::AUTHOR_X,
		];

		foreach ( $meta_keys as $key ) {
			if ( ! isset( $_POST[ $key ] ) ) {
				continue;
			}

			if ( in_array( $key, [ self::AUTHOR_INSTAGRAM, self::AUTHOR_LINKEDIN, self::AUTHOR_X ], true ) ) {
				$value = sanitize_url( wp_unslash( $_POST[ $key ] ) );
			} else {
				$value = sanitize_text_field( wp_unslash( $_POST[ $key ] ) );
			}

			update_term_meta( $term_id, $key, $value );
		}
	}

	/**
	 * Register term meta for this taxonomy.
	 *
	 * @return void
	 */
	public function register_additional_author_term_meta(): void {
		if ( ! $this->is_authors_package_available() ) {
			return;
		}

		$meta_keys = [
			self::AUTHOR_INSTAGRAM,
			self::AUTHOR_LINKEDIN,
			self::AUTHOR_X,
		];

		foreach ( $meta_keys as $key ) {
			register_meta(
				'term',
				$key,
				[
					'type'         => 'string',
					'single'       => true,
					'show_in_rest' => true,
				]
			);
		}
	}

	/**
	 * Render edit term fields.
	 *
	 * @param \WP_Term $term     The term currently being edited.
	 * @param string   $taxonomy The taxonomy slug.
	 *
	 * @return void
	 */
	public function render_additional_author_edit_term_fields( \WP_Term $term, string $taxonomy ): void {
		if ( ! $this->is_authors_package_available() ) {
			return;
		}

		if ( $this->get_tax_slug() !== $taxonomy ) {
			return;
		}

		$fields = [
			[
				'key'         => self::AUTHOR_INSTAGRAM,
				'type'        => 'url',
				'label'       => __( 'Instagram URL', 'mediapress-config' ),
				'description' => __( 'Enter Instagram profile URL. Leave blank to hide.', 'mediapress-config' ),
				'name'        => self::AUTHOR_INSTAGRAM,
			],
			[
				'key'         => self::AUTHOR_LINKEDIN,
				'type'        => 'url',
				'label'       => __( 'LinkedIn URL', 'mediapress-config' ),
				'description' => __( 'Enter LinkedIn profile URL. Leave blank to hide.', 'mediapress-config' ),
				'name'        => self::AUTHOR_LINKEDIN,
			],
			[
				'key'         => self::AUTHOR_X,
				'type'        => 'url',
				'label'       => __( 'X URL', 'mediapress-config' ),
				'description' => __( 'Enter X (formerly Twitter) profile URL. Leave blank to hide.', 'mediapress-config' ),
				'name'        => self::AUTHOR_X,
			],
		];

		foreach ( $fields as $field ) {
			$value = get_term_meta( $term->term_id, $field['key'], true );
			?>
		<tr class="form-field">
			<th><label for="<?php echo esc_attr( $field['name'] ); ?>"><?php echo esc_html( $field['label'] ); ?></label></th>
			<td>
				<?php echo $this->render_author_field_by_type( $field, $value ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Contents already escaped ?>
				<p class="description"><?php echo esc_html( $field['description'] ); ?></p>
			</td>
		</tr>
			<?php
		}
	}

	/**
	 * Render field markup based on field type.
	 *
	 * @param array<mixed> $field The field configuration array.
	 * @param string       $value The current field value.
	 *
	 * @return string The rendered field HTML.
	 */
	public function render_author_field_by_type( array $field, string $value ): string {
		$method_name = 'render_' . $field['type'] . '_field';

		if ( method_exists( $this, $method_name ) ) {
			return $this->$method_name( $field, $value );
		}

		return $this->render_default_field( $field, $value );
	}

	/**
	 * Render default input field.
	 *
	 * @param array<mixed> $field The field configuration.
	 * @param string       $value The current value.
	 *
	 * @return string The input field HTML.
	 */
	public function render_default_field( array $field, string $value ): string {
		return sprintf(
			'<input type="%1$s" name="%2$s" id="%3$s" value="%4$s" />',
			esc_attr( $field['type'] ),
			esc_attr( $field['name'] ),
			esc_attr( $field['name'] ),
			esc_attr( $value )
		);
	}

	/**
	 * Render email field.
	 *
	 * @param array<mixed> $field The field configuration.
	 * @param string       $value The current value.
	 *
	 * @return string The email input HTML.
	 */
	public function render_email_field( array $field, string $value ): string {
		return $this->render_default_field( $field, $value );
	}

	/**
	 * Render URL field.
	 *
	 * @param array<mixed> $field The field configuration.
	 * @param string       $value The current value.
	 *
	 * @return string The URL input HTML.
	 */
	public function render_url_field( array $field, string $value ): string {
		return $this->render_default_field( $field, $value );
	}

	/**
	 * Render text field.
	 *
	 * @param array<mixed> $field The field configuration.
	 * @param string       $value The current value.
	 *
	 * @return string The text input HTML.
	 */
	public function render_text_field( array $field, string $value ): string {
		return $this->render_default_field( $field, $value );
	}
}
