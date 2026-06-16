<?php

declare( strict_types = 1 );

namespace MediaPress_Config;

/**
 * Class Utils
 */
class Utils {
	/**
	 * Adds SVG support to be used with `wp_kses`
	 *
	 * @param array<mixed> $allowed_tags The existing tags.
	 *
	 * @return array<mixed> The updated allowed tags.
	 */
	public static function include_svg_in_allowed_tags( array $allowed_tags ): array {
		$allowed_tags['svg'] = [
			'width'           => true,
			'height'          => true,
			'viewbox'         => true,
			'style'           => true,
			'xmlns'           => true,
			'class'           => true,
			'id'              => true,
			'fill'            => true,
			'stroke'          => true,
			'stroke-width'    => true,
			'stroke-linecap'  => true,
			'stroke-linejoin' => true,
			'opacity'         => true,
			'transform'       => true,
			'x'               => true,
			'y'               => true,
			'rx'              => true,
			'ry'              => true,
			'cx'              => true,
			'cy'              => true,
			'r'               => true,
			'd'               => true,
			'points'          => true,
			'role'            => true,
			'aria-hidden'     => true,
			'aria-label'      => true,
			'focusable'       => true,
		];

		$allowed_tags['path'] = [
			'd'            => true,
			'fill'         => true,
			'stroke'       => true,
			'stroke-width' => true,
			'class'        => true,
			'id'           => true,
		];

		$allowed_tags['g'] = [
			'class'     => true,
			'id'        => true,
			'transform' => true,
			'fill'      => true,
			'stroke'    => true,
		];

		$allowed_tags['circle'] = [
			'cx'     => true,
			'cy'     => true,
			'r'      => true,
			'fill'   => true,
			'stroke' => true,
			'class'  => true,
			'id'     => true,
		];

		$allowed_tags['rect'] = [
			'x'      => true,
			'y'      => true,
			'width'  => true,
			'height' => true,
			'rx'     => true,
			'ry'     => true,
			'fill'   => true,
			'stroke' => true,
			'class'  => true,
			'id'     => true,
		];

		return $allowed_tags;
	}
}
