import './styles/styles.scss';

import { registerBlockBindingsSource } from '@wordpress/blocks';
import { __ } from '@wordpress/i18n';
import { store as coreDataStore } from '@wordpress/core-data';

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
