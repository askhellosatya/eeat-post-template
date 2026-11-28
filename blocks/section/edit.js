/**
 * Editor view: pick the part in the sidebar; a live preview of the current
 * post is rendered by render.php. In a template there is no post yet, so a
 * placeholder is shown instead.
 */
import { __ } from '@wordpress/i18n';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import { PanelBody, Placeholder, SelectControl } from '@wordpress/components';
import ServerSideRender from '@wordpress/server-side-render';

import metadata from './block.json';

const PARTS = [
	{ value: 'all', label: __( 'Everything', 'hs-eeat-single-post-template' ) },
	{
		value: 'header',
		label: __(
			'Header: title, summary, author and featured image',
			'hs-eeat-single-post-template'
		),
	},
	{
		value: 'top',
		label: __(
			'Before the content: summary, author, contents, disclosure',
			'hs-eeat-single-post-template'
		),
	},
	{
		value: 'after-content',
		label: __(
			'After the content: FAQ, sources, author box',
			'hs-eeat-single-post-template'
		),
	},
	{
		value: 'bottom',
		label: __(
			'After the content, with share buttons and related posts',
			'hs-eeat-single-post-template'
		),
	},
	{
		value: 'sidebar',
		label: __(
			'Sidebar: contents, share buttons, related posts',
			'hs-eeat-single-post-template'
		),
	},
	{
		value: 'summary',
		label: __( 'Summary', 'hs-eeat-single-post-template' ),
	},
	{
		value: 'byline',
		label: __( 'Author and dates', 'hs-eeat-single-post-template' ),
	},
	{
		value: 'toc',
		label: __( 'Table of contents', 'hs-eeat-single-post-template' ),
	},
	{
		value: 'disclosure',
		label: __( 'Disclosure', 'hs-eeat-single-post-template' ),
	},
	{ value: 'faq', label: __( 'FAQ', 'hs-eeat-single-post-template' ) },
	{
		value: 'sources',
		label: __( 'Sources', 'hs-eeat-single-post-template' ),
	},
	{
		value: 'author',
		label: __( 'Author box', 'hs-eeat-single-post-template' ),
	},
	{
		value: 'share',
		label: __( 'Share buttons', 'hs-eeat-single-post-template' ),
	},
	{
		value: 'related',
		label: __( 'Related posts', 'hs-eeat-single-post-template' ),
	},
];

export default function Edit( { attributes, setAttributes, context } ) {
	const { part } = attributes;
	const { postId } = context;
	const current = PARTS.find( ( item ) => item.value === part );

	return (
		<div { ...useBlockProps() }>
			<InspectorControls>
				<PanelBody
					title={ __( 'Settings', 'hs-eeat-single-post-template' ) }
				>
					<SelectControl
						label={ __( 'Show', 'hs-eeat-single-post-template' ) }
						value={ part }
						options={ PARTS }
						onChange={ ( value ) =>
							setAttributes( { part: value } )
						}
						__nextHasNoMarginBottom
					/>
				</PanelBody>
			</InspectorControls>
			{ postId ? (
				<ServerSideRender
					block={ metadata.name }
					attributes={ attributes }
					urlQueryArgs={ { post_id: postId } }
				/>
			) : (
				<Placeholder
					icon="id-alt"
					label={ __(
						'E-E-A-T section',
						'hs-eeat-single-post-template'
					) }
					instructions={ current ? current.label : '' }
				/>
			) }
		</div>
	);
}
