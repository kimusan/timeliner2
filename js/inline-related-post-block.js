( function ( blocks, blockEditor, components, element, data, i18n ) {
	var registerBlockType = blocks.registerBlockType;
	var InspectorControls = blockEditor.InspectorControls;
	var useBlockProps = blockEditor.useBlockProps;
	var PanelBody = components.PanelBody;
	var TextControl = components.TextControl;
	var SelectControl = components.SelectControl;
	var ToggleControl = components.ToggleControl;
	var Placeholder = components.Placeholder;
	var Spinner = components.Spinner;
	var createElement = element.createElement;
	var useState = element.useState;
	var __ = i18n.__;
	var sprintf = i18n.sprintf;
	var useSelect = data.useSelect;

	registerBlockType( 'timeliner/inline-related-post', {
		title: __( 'Inline Related Post', 'timeliner' ),
		description: __( 'Insert a styled inline link to another post.', 'timeliner' ),
		icon: 'admin-links',
		category: 'widgets',
		attributes: {
			postId: { type: 'number', default: 0 },
			introText: { type: 'string', default: 'Did you see my post:' },
			linkText: { type: 'string', default: '' },
			showExcerpt: { type: 'boolean', default: false },
			variant: { type: 'string', default: 'card' },
		},
		supports: {
			html: false,
		},
		edit: function ( props ) {
			var attributes = props.attributes;
			var setAttributes = props.setAttributes;
			var _useState = useState( '' );
			var postSearch = _useState[ 0 ];
			var setPostSearch = _useState[ 1 ];

			var posts = useSelect(
				function ( select ) {
					return select( 'core' ).getEntityRecords( 'postType', 'post', {
						per_page: 20,
						search: postSearch || undefined,
						status: 'publish',
						_orderby: 'date',
						order: 'desc',
					} );
				},
				[ postSearch ]
			);

			var selectedPost = useSelect(
				function ( select ) {
					if ( ! attributes.postId ) {
						return null;
					}
					return select( 'core' ).getEntityRecord( 'postType', 'post', attributes.postId );
				},
				[ attributes.postId ]
			);

			var postOptions = [
				{ label: __( 'Select a post…', 'timeliner' ), value: 0 },
			];

			if ( Array.isArray( posts ) ) {
				posts.forEach( function ( post ) {
					var cleanTitle = post && post.title && post.title.rendered ? post.title.rendered.replace( /<[^>]*>/g, '' ) : '';
					postOptions.push( {
						label: cleanTitle || sprintf( __( '(No title) #%d', 'timeliner' ), post.id ),
						value: post.id,
					} );
				} );
			}
			if (
				attributes.postId &&
				selectedPost &&
				! postOptions.some( function ( option ) {
					return Number( option.value ) === Number( attributes.postId );
				} )
			) {
				postOptions.push( {
					label: ( selectedPost.title && selectedPost.title.rendered ? selectedPost.title.rendered.replace( /<[^>]*>/g, '' ) : sprintf( __( '(No title) #%d', 'timeliner' ), selectedPost.id ) ) + ' ' + __( '(currently selected)', 'timeliner' ),
					value: selectedPost.id,
				} );
			}

			var previewTitle = attributes.linkText;
			if ( ! previewTitle && selectedPost && selectedPost.title && selectedPost.title.rendered ) {
				previewTitle = selectedPost.title.rendered.replace( /<[^>]*>/g, '' );
			}

			var introText = attributes.introText || __( 'Did you see my post:', 'timeliner' );
			var blockProps = useBlockProps( {
				className: 'timeliner-inline-related-post timeliner-inline-related-post--' + ( attributes.variant || 'card' ),
			} );

			return createElement(
				element.Fragment,
				null,
				createElement(
					InspectorControls,
					null,
					createElement(
						PanelBody,
						{ title: __( 'Related Post', 'timeliner' ), initialOpen: true },
						createElement( TextControl, {
							label: __( 'Search posts', 'timeliner' ),
							value: postSearch,
							help: __( 'Type to search older posts by title/content.', 'timeliner' ),
							onChange: function ( value ) {
								setPostSearch( value || '' );
							},
						} ),
						createElement( SelectControl, {
							label: __( 'Choose post', 'timeliner' ),
							value: attributes.postId || 0,
							options: postOptions,
							onChange: function ( value ) {
								var id = parseInt( value, 10 ) || 0;
								setAttributes( { postId: id } );
							},
						} ),
						createElement( TextControl, {
							label: __( 'Intro text', 'timeliner' ),
							value: attributes.introText || '',
							help: __( 'Shown above the post link.', 'timeliner' ),
							onChange: function ( value ) {
								setAttributes( { introText: value } );
							},
						} ),
						createElement( TextControl, {
							label: __( 'Custom link text', 'timeliner' ),
							value: attributes.linkText || '',
							help: __( 'Leave empty to use the selected post title.', 'timeliner' ),
							onChange: function ( value ) {
								setAttributes( { linkText: value } );
							},
						} ),
						createElement( ToggleControl, {
							label: __( 'Show excerpt', 'timeliner' ),
							checked: !! attributes.showExcerpt,
							onChange: function ( value ) {
								setAttributes( { showExcerpt: !! value } );
							},
						} ),
						createElement( SelectControl, {
							label: __( 'Style', 'timeliner' ),
							value: attributes.variant || 'card',
							options: [
								{ label: __( 'Card', 'timeliner' ), value: 'card' },
								{ label: __( 'Minimal', 'timeliner' ), value: 'minimal' },
							],
							onChange: function ( value ) {
								setAttributes( { variant: value || 'card' } );
							},
						} )
					)
				),
				attributes.postId
					? createElement(
						'div',
						blockProps,
						createElement( 'p', { className: 'timeliner-inline-related-post__intro' }, introText ),
						createElement( 'p', { className: 'timeliner-inline-related-post__link' }, previewTitle || __( 'Selected post title', 'timeliner' ) ),
						attributes.showExcerpt
							? createElement( 'p', { className: 'timeliner-inline-related-post__excerpt' }, __( 'Excerpt preview appears on the frontend.', 'timeliner' ) )
							: null
					)
					: createElement(
						Placeholder,
						{
							label: __( 'Inline Related Post', 'timeliner' ),
							instructions: __( 'Select a post in block settings to show an inline related-post card.', 'timeliner' ),
						},
						posts === null ? createElement( Spinner ) : null
					)
			);
		},
		save: function () {
			return null;
		},
	} );
} )( window.wp.blocks, window.wp.blockEditor, window.wp.components, window.wp.element, window.wp.data, window.wp.i18n );
