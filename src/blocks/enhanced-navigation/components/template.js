import { __ } from '@wordpress/i18n';

export const enhancedMenuTemplate = [
	[
		'core/list',
		{
			className: 'has-contrast-color has-text-color has-link-color',
			style: {
				elements: {
					link: {
						color: {
							text: 'var:preset|color|contrast',
						},
					},
				},
			},
			textColor: 'contrast',
		},
		[
			[
				'core/list-item',
				{
					className: '',
					content: `<a href="/">${__('Home', 'mediapress-config')}</a>`,
					style: {
						spacing: {
							blockGap: '0',
							padding: {
								top: 'var:preset|spacing|small',
								bottom: 'var:preset|spacing|small',
								left: 'var:preset|spacing|small',
								right: 'var:preset|spacing|small',
							},
						},
						typography: {
							fontWeight: '400',
						},
					},
				},
			],
			[
				'core/list-item',
				{
					className: '',
					content: `<a href="#">${__('Page Link One', 'mediapress-config')}</a>`,
					style: {
						border: {
							top: {
								color: 'var:preset|color|shade-1',
								width: '1px',
							},
						},
						spacing: {
							blockGap: '0',
							padding: {
								top: 'var:preset|spacing|small',
								bottom: 'var:preset|spacing|small',
								left: 'var:preset|spacing|small',
								right: 'var:preset|spacing|small',
							},
						},
						typography: {
							fontWeight: '400',
						},
					},
				},
			],
		],
	],
	[
		'core/details',
		{
			className:
				'is-style-menu-expand has-contrast-color has-text-color has-link-color',
			showContent: false,
			open: false,
			summary: __('Expandable Menu One', 'mediapress-config'),
			style: {
				elements: {
					link: {
						color: {
							text: 'var:preset|color|contrast',
						},
					},
				},
			},
			textColor: 'contrast',
		},
		[
			[
				'core/list',
				{
					className: 'is-style-menu-sub-list',
				},
				[
					[
						'core/list-item',
						{
							content: `<a href="#">${__('Child link one', 'mediapress-config')}</a>`,
						},
					],
					[
						'core/list-item',
						{
							content: `<a href="#">${__('Child link two', 'mediapress-config')}</a>`,
						},
					],
					[
						'core/list-item',
						{
							content: `<a href="#">${__('Child link three', 'mediapress-config')}</a>`,
						},
					],
				],
			],
		],
	],
	[
		'core/details',
		{
			className:
				'is-style-menu-expand has-contrast-color has-text-color has-link-color',
			showContent: false,
			open: false,
			summary: __('Expandable Menu Two', 'mediapress-config'),
			style: {
				elements: {
					link: {
						color: {
							text: 'var:preset|color|contrast',
						},
					},
				},
			},
			textColor: 'contrast',
		},
		[
			[
				'core/list',
				{
					className: 'is-style-menu-sub-list',
				},
				[
					[
						'core/list-item',
						{
							content: `<a href="#">${__('Child link one', 'mediapress-config')}</a>`,
						},
					],
					[
						'core/list-item',
						{
							content: `<a href="#">${__('Child link two', 'mediapress-config')}</a>`,
						},
					],
					[
						'core/list-item',
						{
							content: `<a href="#">${__('Child link three', 'mediapress-config')}</a>`,
						},
					],
				],
			],
		],
	],
	[
		'core/details',
		{
			className:
				'is-style-menu-expand has-contrast-color has-text-color has-link-color',
			showContent: false,
			open: false,
			summary: __('Expandable Menu Three', 'mediapress-config'),
			style: {
				elements: {
					link: {
						color: {
							text: 'var:preset|color|contrast',
						},
					},
				},
			},
			textColor: 'contrast',
		},
		[
			[
				'core/list',
				{
					className: 'is-style-menu-sub-list',
				},
				[
					[
						'core/list-item',
						{
							content: `<a href="#">${__('Child link one', 'mediapress-config')}</a>`,
						},
					],
					[
						'core/list-item',
						{
							content: `<a href="#">${__('Child link two', 'mediapress-config')}</a>`,
						},
					],
					[
						'core/list-item',
						{
							content: `<a href="#">${__('Child link three', 'mediapress-config')}</a>`,
						},
					],
				],
			],
		],
	],
	[
		'core/details',
		{
			className:
				'is-style-menu-expand has-contrast-color has-text-color has-link-color',
			showContent: false,
			open: false,
			summary: __('Expandable Menu Four', 'mediapress-config'),
			style: {
				elements: {
					link: {
						color: {
							text: 'var:preset|color|contrast',
						},
					},
				},
			},
			textColor: 'contrast',
		},
		[
			[
				'core/list',
				{
					className: 'is-style-menu-sub-list',
				},
				[
					[
						'core/list-item',
						{
							content: `<a href="#">${__('Child link one', 'mediapress-config')}</a>`,
						},
					],
					[
						'core/list-item',
						{
							content: `<a href="#">${__('Child link two', 'mediapress-config')}</a>`,
						},
					],
					[
						'core/list-item',
						{
							content: `<a href="#">${__('Child link three', 'mediapress-config')}</a>`,
						},
					],
				],
			],
		],
	],
	[
		'core/list',
		{
			className: 'has-contrast-color has-text-color has-link-color',
			style: {
				elements: {
					link: {
						color: {
							text: 'var:preset|color|contrast',
						},
					},
				},
			},
			textColor: 'contrast',
		},
		[
			[
				'core/list-item',
				{
					className: '',
					content: `<a href="#">${__('Page Link Two', 'mediapress-config')}</a>`,
					style: {
						border: {
							top: {
								color: 'var:preset|color|shade-1',
								width: '1px',
							},
						},
						spacing: {
							blockGap: '0',
							padding: {
								top: 'var:preset|spacing|small',
								bottom: 'var:preset|spacing|small',
								left: 'var:preset|spacing|small',
								right: 'var:preset|spacing|small',
							},
						},
						typography: {
							fontWeight: '400',
						},
					},
				},
			],
			[
				'core/list-item',
				{
					className: '',
					content: `<a href="#">${__('Page Link Three', 'mediapress-config')}</a>`,
					style: {
						border: {
							top: {
								color: 'var:preset|color|shade-1',
								width: '1px',
							},
						},
						spacing: {
							blockGap: '0',
							padding: {
								top: 'var:preset|spacing|small',
								bottom: 'var:preset|spacing|small',
								left: 'var:preset|spacing|small',
								right: 'var:preset|spacing|small',
							},
						},
						typography: {
							fontWeight: '400',
						},
					},
				},
			],
		],
	],
	[
		'core/details',
		{
			className:
				'is-style-menu-panel has-contrast-color has-text-color has-link-color',
			showContent: false,
			open: false,
			summary: __('Panel Menu One', 'mediapress-config'),
			style: {
				elements: {
					link: {
						color: {
							text: 'var:preset|color|contrast',
						},
					},
				},
			},
			textColor: 'contrast',
		},
		[
			[
				'core/list',
				{},
				[
					[
						'core/list-item',
						{
							className: 'is-style-menu-list-item-back',
							content: `<a href="/">${__('Close Panel', 'mediapress-config')}</a>`,
							style: {
								spacing: {
									blockGap: '0',
									padding: {
										top: 'var:preset|spacing|small',
										bottom: 'var:preset|spacing|small',
										left: 'var:preset|spacing|small',
										right: 'var:preset|spacing|small',
									},
								},
								typography: {
									fontWeight: '400',
								},
							},
						},
					],
					[
						'core/list-item',
						{
							className: '',
							content: `<a href="/">${__('Child Link Two', 'mediapress-config')}</a>`,
							style: {
								border: {
									top: {
										color: 'var:preset|color|shade-1',
										width: '1px',
									},
								},
								spacing: {
									blockGap: '0',
									padding: {
										top: 'var:preset|spacing|small',
										bottom: 'var:preset|spacing|small',
										left: 'var:preset|spacing|small',
										right: 'var:preset|spacing|small',
									},
								},
								typography: {
									fontWeight: '400',
								},
							},
						},
					],
					[
						'core/list-item',
						{
							className: '',
							content: `<a href="/">${__('Child Link Three', 'mediapress-config')}</a>`,
							style: {
								border: {
									top: {
										color: 'var:preset|color|shade-1',
										width: '1px',
									},
								},
								spacing: {
									blockGap: '0',
									padding: {
										top: 'var:preset|spacing|small',
										bottom: 'var:preset|spacing|small',
										left: 'var:preset|spacing|small',
										right: 'var:preset|spacing|small',
									},
								},
								typography: {
									fontWeight: '400',
								},
							},
						},
					],
				],
			],
		],
	],
	[
		'core/group',
		{
			className: 'burger-social-links',
			style: {
				border: {
					top: {
						color: 'var:preset|color|shade-1',
						width: '1px',
					},
					bottom: {
						color: 'var:preset|color|shade-1',
						width: '1px',
					},
				},
				spacing: {
					padding: {
						top: 'var:preset|spacing|small',
						bottom: 'var:preset|spacing|small',
						right: 'var:preset|spacing|small',
						left: 'var:preset|spacing|small',
					},
				},
			},
			layout: {
				type: 'flex',
				flexWrap: 'wrap',
				justifyContent: 'left',
			},
		},
		[
			[
				'core/paragraph',
				{
					style: {
						elements: {
							link: {
								color: {
									text: 'var:preset|color|contrast',
								},
							},
						},
						typography: {
							textTransform: 'uppercase',
							fontStyle: 'normal',
							fontWeight: '400',
						},
					},
					textColor: 'contrast',
					fontSize: 'small',
					content: __('Follow on', 'mediapress-config'),
				},
			],
			[
				'core/social-links',
				{
					iconColor: 'contrast',
					iconColorValue: '#000000',
					openInNewTab: true,
					className: 'is-style-logos-only',
					layout: {
						type: 'flex',
						flexWrap: 'wrap',
					},
				},
				[
					[
						'core/social-link',
						{
							url: 'https://www.facebook.com/',
							service: 'facebook',
						},
					],
					[
						'core/social-link',
						{
							url: 'https://x.com/',
							service: 'x',
						},
					],
					[
						'core/social-link',
						{
							url: 'https://www.instagram.com/',
							service: 'instagram',
						},
					],
					[
						'core/social-link',
						{
							url: 'https://www.youtube.com/',
							service: 'youtube',
						},
					],
				],
			],
		],
	],
	[
		'core/list',
		{
			className:
				'is-style-menu-list has-shade-2-color has-text-color has-link-color',
			style: {
				elements: {
					link: {
						color: {
							text: 'var:preset|color|shade-2',
						},
					},
				},
			},
			textColor: 'shade-2',
		},
		[
			[
				'core/list-item',
				{
					content: `<a href="/terms">${__('Terms & Conditions', 'mediapress-config')}</a>`,
				},
			],
			[
				'core/list-item',
				{
					content: `<a href="/privacy-policy">${__('Privacy Policy', 'mediapress-config')}</a>`,
				},
			],
			[
				'core/list-item',
				{
					content: `<a href="#">${__('Accessibility', 'mediapress-config')}</a>`,
				},
			],
			[
				'core/list-item',
				{
					content: `<a href="#">${__('Sitemap', 'mediapress-config')}</a>`,
				},
			],
			[
				'core/list-item',
				{
					content: `<a href="#">${__('Cookies', 'mediapress-config')}</a>`,
				},
			],
		],
	],
];
