import {
	useBlockProps,
	InspectorControls,
	withColors,
} from '@wordpress/block-editor';
import {
	PanelBody,
	/* eslint-disable-next-line @wordpress/no-unsafe-wp-apis */
	__experimentalNumberControl as NumberControl,
} from '@wordpress/components';
import { __, sprintf } from '@wordpress/i18n';

import Settings from './components/Settings';

/**
 * Edit function for the Reviews stars block
 *
 * @param {Object}   props                     Properties passed to the function.
 * @param {Object}   props.attributes          Available block attributes.
 * @param {Function} props.setAttributes       Function that updates individual attributes.
 * @param {string}   props.clientId            The block ID.
 * @param {Object}   props.maxStarColour       Max stars colour object from withColors.
 * @param {Function} props.setMaxStarColour    Sets the max stars colour.
 * @param {Object}   props.ratingStarColour    Rating stars colour object from withColors.
 * @param {Function} props.setRatingStarColour Sets the rating stars colour.
 *
 * @return {JSX.Element} The rendered component.
 */
function Edit({
	attributes,
	setAttributes,
	clientId,
	maxStarColour,
	setMaxStarColour,
	ratingStarColour,
	setRatingStarColour,
}) {
	const { starRating, maxStarRating } = attributes;

	const bindingsPresent = attributes?.metadata?.bindings;

	const toNumber = (value) => {
		if (value === '' || value === null || value === undefined) {
			return undefined;
		}

		const parsedValue = Number(value);

		return Number.isNaN(parsedValue) ? undefined : parsedValue;
	};

	const customStyles = {
		'--mediapress-review-stars-rating-value': bindingsPresent
			? 3
			: starRating,
		'--mediapress-review-stars-rating-max': bindingsPresent
			? 5
			: maxStarRating,
		// Only set when a colour is chosen, otherwise theme.json / CSS defaults apply.
		'--mediapress-review-stars-max-color':
			maxStarColour?.color || undefined,
		'--mediapress-review-stars-value-color':
			ratingStarColour?.color || undefined,
	};

	const blockProps = useBlockProps({
		style: customStyles,
	});

	return (
		<div {...blockProps}>
			<Settings
				clientId={clientId}
				maxStarColour={maxStarColour}
				setMaxStarColour={setMaxStarColour}
				ratingStarColour={ratingStarColour}
				setRatingStarColour={setRatingStarColour}
			/>
			<InspectorControls>
				<PanelBody title={__('Settings', 'mediapress-config')}>
					<NumberControl
						label={__('Review Rating', 'mediapress-config')}
						help={__(
							'The rating review for this content.',
							'mediapress-config'
						)}
						onChange={(value) => {
							const parsedValue = toNumber(value);

							if (parsedValue !== undefined) {
								setAttributes({ starRating: parsedValue });
							}
						}}
						min={0}
						max={maxStarRating}
						value={starRating}
					/>
					<NumberControl
						label={__('Max Review Rating', 'mediapress-config')}
						help={__(
							'The maximum rating review for this content.',
							'mediapress-config'
						)}
						onChange={(value) => {
							const parsedValue = toNumber(value);

							if (parsedValue !== undefined) {
								setAttributes({ maxStarRating: parsedValue });
							}
						}}
						min={0}
						value={maxStarRating}
					/>
				</PanelBody>
			</InspectorControls>
			<span className="wp-block-mediapress-config-review-stars__label">
				{sprintf(
					/* translators: %s: the rating number */
					__('Reviewed at %s stars.', 'mediapress-config'),
					starRating ? `${starRating}` : '3'
				)}
			</span>
			<span className="wp-block-mediapress-config-review-stars__rating"></span>
		</div>
	);
}

export default withColors(
	{ maxStarColour: 'max-star-colour' },
	{ ratingStarColour: 'rating-star-colour' }
)(Edit);
