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
	{ value: 'all', label: __( 'Everything', 'eeat-post-template' ) },
	{
		value: 'header',
		label: __(
			'Header: title, summary, author and featured image',
			'eeat-post-template'
		),
	},
	{
		value: 'top',
		label: __(
			'Before the content: summary, author, contents, disclosure',
			'eeat-post-template'
		),
	},
	{
		value: 'after-content',
		label: __(
			'After the content: FAQ, sources, author box',
			'eeat-post-template'
		),
	},
	{
		value: 'bottom',
		label: __(
			'After the content, with share buttons and related posts',
			'eeat-post-template'
		),
	},
	{
		value: 'sidebar',
		label: __(
			'Sidebar: contents, share buttons, related posts',
			'eeat-post-template'
		),
	},
	{ value: 'summary', label: __( 'Summary', 'eeat-post-template' ) },
	{
		value: 'byline',
		label: __( 'Author and dates', 'eeat-post-template' ),
	},
	{ value: 'toc', label: __( 'Table of contents', 'eeat-post-template' ) },
	{ value: 'disclosure', label: __( 'Disclosure', 'eeat-post-template' ) },
	{ value: 'faq', label: __( 'FAQ', 'eeat-post-template' ) },
	{ value: 'sources', label: __( 'Sources', 'eeat-post-template' ) },
	{ value: 'author', label: __( 'Author box', 'eeat-post-template' ) },
	{ value: 'share', label: __( 'Share buttons', 'eeat-post-template' ) },
	{ value: 'related', label: __( 'Related posts', 'eeat-post-template' ) },
];

export default function Edit( { attributes, setAttributes, context } ) {
	const { part } = attributes;
	const { postId } = context;
	const current = PARTS.find( ( item ) => item.value === part );

	return (
		<div { ...useBlockProps() }>
			<InspectorControls>
				<PanelBody title={ __( 'Settings', 'eeat-post-template' ) }>
					<SelectControl
						label={ __( 'Show', 'eeat-post-template' ) }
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
					label={ __( 'E-E-A-T section', 'eeat-post-template' ) }
					instructions={ current ? current.label : '' }
				/>
			) }
		</div>
	);
}
