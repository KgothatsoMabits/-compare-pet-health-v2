/**
 * Compare Pet Health V2 — Gutenberg Block Editor Script
 *
 * Registers the cph/comparison-table block in the WordPress block editor.
 * This is a dynamic block: it renders server-side via PHP render_callback.
 * The editor shows a styled placeholder so editors can see the block is there.
 *
 * Compatible with WordPress 6.0+ block API.
 *
 * @package ComparePetHealthV2
 */

( function ( blocks, element, blockEditor, components ) {
	const { registerBlockType }     = blocks;
	const { createElement: el, Fragment } = element;
	const { InspectorControls, useBlockProps } = blockEditor;
	const { PanelBody, ToggleControl, RangeControl } = components;

	registerBlockType( 'cph/comparison-table', {
		title:       'Pet Insurance Comparison Table',
		description: 'Displays the interactive pet insurance comparison table with filters.',
		category:    'widgets',
		icon: el( 'svg', {
			viewBox: '0 0 24 24',
			width:   24,
			height:  24,
			fill:    '#00B2A9',
		},
			el( 'path', { d: 'M19 3H5a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2V5a2 2 0 00-2-2zm-7 3a2 2 0 110 4 2 2 0 010-4zm4 10H8v-1c0-2.2 2.7-3.3 4-3.3s4 1.1 4 3.3v1z' } )
		),
		keywords:    [ 'pet', 'insurance', 'compare', 'petsure', 'table' ],
		supports: {
			html:            false,
			multiple:        false, // Only one instance per page.
			reusable:        false,
		},
		attributes: {
			showHero:     { type: 'boolean', default: true  },
			initialCount: { type: 'number',  default: 10   },
		},

		/**
		 * Editor view — shows a placeholder since the block renders server-side.
		 */
		edit: function ( { attributes, setAttributes } ) {
			const blockProps = useBlockProps( {
				style: {
					border:        '2px dashed #00B2A9',
					borderRadius:  '8px',
					padding:       '24px',
					background:    '#f0fafa',
					textAlign:     'center',
					fontFamily:    'sans-serif',
				},
			} );

			return el( Fragment, null,

				// Inspector / Sidebar controls.
				el( InspectorControls, null,
					el( PanelBody, { title: 'Table Settings', initialOpen: true },

						el( ToggleControl, {
							label:    'Show hero banner',
							checked:  attributes.showHero,
							onChange: val => setAttributes( { showHero: val } ),
							help:     'Display the gradient hero section above the filter bar.',
						} ),

						el( RangeControl, {
							label:    'Initial products shown',
							value:    attributes.initialCount,
							onChange: val => setAttributes( { initialCount: val } ),
							min:      1,
							max:      50,
							help:     'Number of rows visible before "Load more" is clicked.',
						} ),
					)
				),

				// Editor placeholder.
				el( 'div', blockProps,
					el( 'svg', {
						width:   48,
						height:  48,
						viewBox: '0 0 24 24',
						fill:    '#00B2A9',
						style:   { marginBottom: '12px' },
					},
						el( 'path', { d: 'M3 3h18v2H3zm0 4h18v2H3zm0 4h12v2H3zm0 4h12v2H3z' } )
					),
					el( 'h3', { style: { margin: '0 0 8px', color: '#1B2B5E', fontSize: '1.1rem' } },
						'Pet Insurance Comparison Table'
					),
					el( 'p', { style: { margin: '0', color: '#6c757d', fontSize: '.85rem' } },
						`Showing ${ attributes.initialCount } products initially · Hero: ${ attributes.showHero ? 'On' : 'Off' }`
					),
					el( 'p', { style: { margin: '8px 0 0', color: '#adb5bd', fontSize: '.75rem' } },
						'This block renders on the frontend. Preview in the site editor or visit the page.'
					)
				)
			);
		},

		/**
		 * Save: null because this is a dynamic (server-rendered) block.
		 */
		save: function () {
			return null;
		},
	} );

} )(
	window.wp.blocks,
	window.wp.element,
	window.wp.blockEditor,
	window.wp.components
);
