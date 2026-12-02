/* eslint-disable @wordpress/no-unsafe-wp-apis */
import {
	InspectorControls,
	__experimentalColorGradientSettingsDropdown as ColorGradientSettingsDropdown,
	__experimentalUseMultipleOriginColorsAndGradients as useMultipleOriginColorsAndGradients,
} from '@wordpress/block-editor';
/* eslint-enable @wordpress/no-unsafe-wp-apis */
import { __ } from '@wordpress/i18n';

/**
 * Renders the colour controls in the block's Styles tab.
 *
 * @param {Object}   props                     Component props.
 * @param {string}   props.clientId            Block client ID (used as the ToolsPanel panelId).
 * @param {Object}   props.maxStarColour       Max stars colour object from withColors.
 * @param {Function} props.setMaxStarColour    Sets the max stars colour.
 * @param {Object}   props.ratingStarColour    Rating stars colour object from withColors.
 * @param {Function} props.setRatingStarColour Sets the rating stars colour.
 *
 * @return {JSX.Element} Rendered inspector controls.
 */
export default function Settings({
	clientId,
	maxStarColour,
	setMaxStarColour,
	ratingStarColour,
	setRatingStarColour,
}) {
	const colorGradientSettings = useMultipleOriginColorsAndGradients();

	const colourSettings = [
		{
			label: __('Max Stars', 'mediapress-config'),
			colorValue: maxStarColour?.color,
			onColorChange: setMaxStarColour,
			isShownByDefault: true,
			resetAllFilter: () => ({
				maxStarColour: undefined,
				customMaxStarColour: undefined,
			}),
		},
		{
			label: __('Rating', 'mediapress-config'),
			colorValue: ratingStarColour?.color,
			onColorChange: setRatingStarColour,
			isShownByDefault: true,
			resetAllFilter: () => ({
				ratingStarColour: undefined,
				customRatingStarColour: undefined,
			}),
		},
	];

	return (
		<InspectorControls group="color">
			<ColorGradientSettingsDropdown
				__experimentalIsRenderedInSidebar
				settings={colourSettings}
				panelId={clientId}
				{...colorGradientSettings}
			/>
		</InspectorControls>
	);
}
