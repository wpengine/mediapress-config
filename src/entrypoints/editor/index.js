import './styles/styles.scss';

import { InspectorControls } from '@wordpress/block-editor';
import { registerBlockBindingsSource } from '@wordpress/blocks';
import { Notice, PanelBody } from '@wordpress/components';
import { store as coreDataStore } from '@wordpress/core-data';
import { addFilter } from '@wordpress/hooks';
import { __ } from '@wordpress/i18n';

import InheritTermsToggle from '../../components/InheritTermsToggle';

addFilter('editor.BlockEdit', 'mediapress-config/add-query-block-controls', (BlockEdit) => (props) => {
	const { name, attributes, setAttributes } = props;

	if (name !== 'core/query') {
		/* eslint-disable-next-line react/jsx-props-no-spreading */
		return <BlockEdit {...props} />;
	}

	const { query } = attributes;

	return (
		<>
			{/* eslint-disable-next-line react/jsx-props-no-spreading */}
			<BlockEdit {...props} />
			<InspectorControls>
				<PanelBody title={__('Advanced Options', 'mediapress-config')} initialOpen={false}>
					{query.inherit ? (
						<Notice status="warning" isDismissible={false}>
							{__('Advanced options are disabled because the query is inherited.', 'mediapress-config')}
						</Notice>
					) : (
						<InheritTermsToggle attributes={attributes} setAttributes={setAttributes} />
					)}
				</PanelBody>
			</InspectorControls>
		</>
	);
});

registerBlockBindingsSource({
	name: 'mediapress-config/featured-content',
	getValues({ select, context }) {
		const { getEditedEntityRecord, getMedia } = select(coreDataStore);
		if (!context?.postType || !context?.postId) {
			return { url: undefined };
		}
		const post = getEditedEntityRecord(
			'postType',
			context.postType,
			context.postId
		);
		const attachmentId =
			post?.meta?.mediapress_config_featured_quote_avatar;
		if (!attachmentId) {
			return { url: undefined };
		}
		const media = getMedia(attachmentId);

		return { url: media?.source_url };
	},
	setValues({ dispatch, context, bindings }) {
		dispatch(coreDataStore).editEntityRecord(
			'postType',
			context?.postType,
			context?.postId,
			{
				meta: {
					mediapress_config_featured_quote_avatar:
						bindings?.url?.newValue,
				},
			}
		);
	},
	canUserEditValue() {
		return true;
	},
	getFieldsList() {
		return [
			{
				label: __('Featured Quote Avatar', 'mediapress-config'),
				type: 'string',
				args: {
					field: 'mediapress_config_featured_quote_avatar',
				},
			},
		];
	},
});
