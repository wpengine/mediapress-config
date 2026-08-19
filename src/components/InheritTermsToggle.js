import { Notice, ToggleControl } from '@wordpress/components';
import { __ } from '@wordpress/i18n';

/**
 * Render the inherit-terms-from-template toggle for the Query Loop block.
 *
 * @param {Object}   props               Component props.
 * @param {Object}   props.attributes    The block's attributes.
 * @param {Function} props.setAttributes The block's setAttributes function.
 */
const InheritTermsToggle = ({ attributes, setAttributes }) => {
	const { query } = attributes;

	return (
		<>
			<ToggleControl
				label={__('Inherit terms from template', 'mediapress-config')}
				checked={!!query.inheritTerms}
				onChange={(value) => setAttributes({ query: { ...query, inheritTerms: value } })}
			/>
			{!!query.inheritTerms && (
				<Notice status="warning" isDismissible={false}>
					{__(
						'This setting will not be reflected within the block editor, and will override any filters currently set.',
						'mediapress-config',
					)}
				</Notice>
			)}
		</>
	);
};

export default InheritTermsToggle;
