/**
 * "Color scheme" panel for Text & Media sections.
 *
 * Adds a panel to the top of the Group block sidebar when the block is a
 * Text & Media section (.tm-section). Each option is a two-tone swatch drawn
 * like the Figma "Color Variations" component (background 77% / accent 23%).
 * Choosing one swaps the section style class (is-style-section-*), the same
 * class the Styles panel uses, so the two stay in sync.
 *
 * Plain ES5 + wp globals: no build step.
 */
( function ( wp, config ) {
	if ( ! wp || ! config || ! config.schemes ) {
		return;
	}

	var el = wp.element.createElement;
	var Fragment = wp.element.Fragment;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var PanelBody = wp.components.PanelBody;
	var createHOC = wp.compose.createHigherOrderComponent;
	var __ = wp.i18n.__;

	var STYLE_RE = /(^|\s)is-style-section-[a-z0-9-]+/g;

	function classList( className ) {
		return ( className || '' ).split( /\s+/ ).filter( Boolean );
	}

	function isSection( className ) {
		return classList( className ).indexOf( 'tm-section' ) !== -1;
	}

	function currentScheme( className ) {
		var match = ( className || '' ).match( /is-style-section-([a-z0-9-]+)/ );
		return match ? match[ 1 ] : config.defaultScheme;
	}

	function withScheme( className, slug ) {
		var rest = ( className || '' ).replace( STYLE_RE, ' ' ).trim();
		return ( rest + ' is-style-section-' + slug ).trim();
	}

	function Swatch( props ) {
		var scheme = props.scheme;
		var selected = props.selected;

		return el(
			'button',
			{
				type: 'button',
				className: 'guten-claude-scheme' + ( selected ? ' is-selected' : '' ),
				'aria-pressed': selected,
				'aria-label': scheme.label,
				title: scheme.label,
				onClick: props.onSelect,
				style: {
					display: 'flex',
					flexDirection: 'column',
					gap: '6px',
					padding: '4px',
					border: 0,
					borderRadius: '6px',
					background: 'transparent',
					cursor: 'pointer',
					boxShadow: selected
						? '0 0 0 2px var(--wp-admin-theme-color, #3858e9)'
						: '0 0 0 1px rgba(0,0,0,.1)',
					textAlign: 'left',
				},
			},
			el(
				'span',
				{
					'aria-hidden': true,
					style: {
						display: 'flex',
						width: '100%',
						height: '44px',
						borderRadius: '3px',
						overflow: 'hidden',
					},
				},
				el( 'span', { style: { flex: '0 0 77%', background: scheme.background } } ),
				el( 'span', { style: { flex: '1 1 auto', background: scheme.accent } } )
			),
			el(
				'span',
				{ style: { fontSize: '12px', lineHeight: 1.3, color: '#1e1e1e', padding: '0 2px 2px' } },
				scheme.label
			)
		);
	}

	var withColorSchemePanel = createHOC( function ( BlockEdit ) {
		return function ( props ) {
			if ( props.name !== 'core/group' || ! isSection( props.attributes.className ) ) {
				return el( BlockEdit, props );
			}

			var active = currentScheme( props.attributes.className );

			return el(
				Fragment,
				null,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: __( 'Color scheme', 'guten-claude' ), initialOpen: true },
						el(
							'div',
							{
								style: {
									display: 'grid',
									gridTemplateColumns: 'repeat(2, minmax(0, 1fr))',
									gap: '8px',
								},
							},
							config.schemes.map( function ( scheme ) {
								return el( Swatch, {
									key: scheme.slug,
									scheme: scheme,
									selected: scheme.slug === active,
									onSelect: function () {
										props.setAttributes( {
											className: withScheme( props.attributes.className, scheme.slug ),
										} );
									},
								} );
							} )
						),
						el(
							'p',
							{ style: { margin: '12px 0 0', fontSize: '12px', color: '#757575' } },
							__( 'From the Figma “Color Variations” component. Sets the section background, accent shapes, text and button colors.', 'guten-claude' )
						)
					)
				),
				el( BlockEdit, props )
			);
		};
	}, 'withColorSchemePanel' );

	wp.hooks.addFilter( 'editor.BlockEdit', 'guten-claude/color-scheme', withColorSchemePanel );
} )( window.wp, window.gutenClaudeColorSchemes );
