<?php

declare( strict_types = 1 );

namespace MediaPress_Config;

/**
 * Customisations for MediaPress Core.
 */
class MediaPress {

	/**
	 * Settings constructor.
	 */
	public function __construct() {
		add_filter( 'mediapress_fields_config', [ $this, 'register_mediapress_fields' ] );
	}

	/**
	 * Register additional fields and field groups for MediaPress Fields.
	 *
	 * @param array{'fieldGroups'?: array<mixed>, 'fields'?: array<mixed>} $config The current fields config.
	 *
	 * @return array{'fieldGroups': array<mixed>, 'fields': array<mixed>} The new config with byline field added.
	 */
	public function register_mediapress_fields( $config ): array {
		if ( ! isset( $config['fieldGroups'] ) ) {
			$config['fieldGroups'] = [];
		}

		if ( ! isset( $config['fields'] ) ) {
			$config['fields'] = [];
		}

		// Register the Featured Content field group for Posts and assign contained fields.
		$config['fieldGroups'][] = [
			'name'    => 'featured_content',
			'label'   => __( 'Featured Content', 'mediapress' ),
			'context' => [
				'type' => 'postType',
				'key'  => [ 'post' ],
			],
			'fields'  => [
				'mediapress_config_featured_quote',
				'mediapress_config_featured_quote_avatar',
			],
		];

		// Register the Featured Quote field.
		$config['fields'][] = [
			'name'        => 'mediapress_config_featured_quote',
			'type'        => 'textarea',
			'label'       => __( 'Featured Quote', 'mediapress' ),
			'description' => __( 'The featured quote of this article', 'mediapress' ),
			'source'      => [
				'type' => 'postMeta',
				'key'  => 'mediapress_config_featured_quote',
			],
		];

		// Register the Featured Quote Avatar field.
		$config['fields'][] = [
			'name'        => 'mediapress_config_featured_quote_avatar',
			'type'        => 'image',
			'label'       => __( 'Featured Quote Avatar', 'mediapress' ),
			'description' => __( 'The featured quote avatar of this article', 'mediapress' ),
			'returnType'  => 'url',
			'source'      => [
				'type' => 'postMeta',
				'key'  => 'mediapress_config_featured_quote_avatar',
			],
		];

		return $config;
	}
}
