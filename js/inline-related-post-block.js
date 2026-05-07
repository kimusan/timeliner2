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
	var Button = components.Button;
	var createElement = element.createElement;
	var useState = element.useState;
	var __ = i18n.__;
	var sprintf = i18n.sprintf;
	var useSelect = data.useSelect;
	var useDispatch = data.useDispatch;

	function cleanTitle( post ) {
		if ( post && post.title && post.title.rendered ) {
			return post.title.rendered.replace( /<[^>]*>/g, '' );
		}
		return '';
	}

	registerBlockType( 'timeliner/inline-related-post', {
		title: __( 'Inline Related Post', 'timeliner' ),
		description: __( 'Insert a styled inline link to another post.', 'timeliner' ),
		icon: 'admin-links',
		category: 'widgets',
		attributes: {
			postId: { type: 'number', default: 0 },
			postType: { type: 'string', default: 'post' },
			categoryId: { type: 'number', default: 0 },
			introText: { type: 'string', default: 'Did you see my post:' },
			linkText: { type: 'string', default: '' },
			showExcerpt: { type: 'boolean', default: false },
			showThumbnail: { type: 'boolean', default: false },
			thumbnailSize: { type: 'string', default: 'small' },
			thumbnailPosition: { type: 'string', default: 'top' },
			variant: { type: 'string', default: 'card' },
		},
		supports: {
			html: false,
		},
		edit: function ( props ) {
			var attributes = props.attributes;
			var setAttributes = props.setAttributes;
			var selectBlock = useDispatch( 'core/block-editor' ).selectBlock;
			var _useState = useState( '' );
			var postSearch = _useState[ 0 ];
			var setPostSearch = _useState[ 1 ];

			var selectedPostType = attributes.postType || 'post';
			var selectedCategoryId = parseInt( attributes.categoryId || 0, 10 ) || 0;

			var categoryTerms = useSelect(
				function ( select ) {
					if ( selectedPostType !== 'post' ) {
						return [];
					}
					return select( 'core' ).getEntityRecords( 'taxonomy', 'category', {
						per_page: 100,
						orderby: 'name',
						order: 'asc',
						hide_empty: false,
					} );
				},
				[ selectedPostType ]
			);

			var posts = useSelect(
				function ( select ) {
					var query = {
						per_page: 12,
						search: postSearch || undefined,
						status: 'publish',
						orderby: 'date',
						order: 'desc',
					};
					if ( selectedPostType === 'post' && selectedCategoryId > 0 ) {
						query.categories = [ selectedCategoryId ];
					}
					return select( 'core' ).getEntityRecords( 'postType', selectedPostType, query );
				},
				[ postSearch, selectedPostType, selectedCategoryId ]
			);

			var selectedPost = useSelect(
				function ( select ) {
					if ( ! attributes.postId ) {
						return null;
					}
					return select( 'core' ).getEntityRecord( 'postType', selectedPostType, attributes.postId );
				},
				[ attributes.postId, selectedPostType ]
			);

			var selectedMedia = useSelect(
				function ( select ) {
					if ( ! selectedPost || ! selectedPost.featured_media ) {
						return null;
					}
					return select( 'core' ).getMedia( selectedPost.featured_media );
				},
				[ selectedPost ? selectedPost.featured_media : 0 ]
			);

			var previewTitle = attributes.linkText;
			if ( ! previewTitle && selectedPost ) {
				previewTitle = cleanTitle( selectedPost );
			}

			var introText = attributes.introText || __( 'Did you see my post:', 'timeliner' );
			var thumbSize = attributes.thumbnailSize === 'medium' ? 'medium' : 'small';
			var thumbPosition = attributes.thumbnailPosition === 'left' ? 'left' : 'top';
			var blockProps = useBlockProps( {
				className: 'timeliner-inline-related-post timeliner-inline-related-post--' + ( attributes.variant || 'card' ) + ' timeliner-inline-related-post--thumb-size-' + thumbSize + ' timeliner-inline-related-post--thumb-position-' + thumbPosition,
				onMouseDown: function () {
					selectBlock( props.clientId );
				},
			} );

			var categoryOptions = [
				{ label: __( 'All categories', 'timeliner' ), value: 0 },
			];
			if ( Array.isArray( categoryTerms ) ) {
				categoryTerms.forEach( function ( term ) {
					categoryOptions.push( {
						label: term.name,
						value: term.id,
					} );
				} );
			}

			return createElement(
				element.Fragment,
				null,
				createElement(
					InspectorControls,
					null,
					createElement(
						PanelBody,
						{ title: __( 'Related Post', 'timeliner' ), initialOpen: true },
						createElement( SelectControl, {
							label: __( 'Post type', 'timeliner' ),
							value: selectedPostType,
							options: [
								{ label: __( 'Posts', 'timeliner' ), value: 'post' },
								{ label: __( 'Pages', 'timeliner' ), value: 'page' },
							],
							onChange: function ( value ) {
								var nextType = value || 'post';
								setAttributes( {
									postType: nextType,
									categoryId: 0,
									postId: 0,
								} );
							},
						} ),
						selectedPostType === 'post'
							? createElement( SelectControl, {
								label: __( 'Category filter', 'timeliner' ),
								value: selectedCategoryId,
								options: categoryOptions,
								onChange: function ( value ) {
									setAttributes( { categoryId: parseInt( value, 10 ) || 0 } );
								},
							} )
							: null,
						createElement( TextControl, {
							label: __( 'Search posts', 'timeliner' ),
							value: postSearch,
							help: __( 'Type to search older posts by title/content.', 'timeliner' ),
							onChange: function ( value ) {
								setPostSearch( value || '' );
							},
						} ),
						createElement( 'div', { className: 'timeliner-related-post-typeahead' },
							posts === null
								? createElement( Spinner )
								: ( Array.isArray( posts ) && posts.length > 0
									? posts.map( function ( post ) {
										var title = cleanTitle( post ) || sprintf( __( '(No title) #%d', 'timeliner' ), post.id );
										var isSelected = Number( attributes.postId ) === Number( post.id );
										return createElement(
											Button,
											{
												key: post.id,
												variant: isSelected ? 'primary' : 'secondary',
												className: 'timeliner-related-post-typeahead__item',
												onClick: function () {
													setAttributes( { postId: post.id } );
												},
											},
											title
										);
									} )
									: createElement( 'p', { className: 'timeliner-related-post-typeahead__empty' }, __( 'No matching posts found.', 'timeliner' ) )
								)
						),
						selectedPost
							? createElement( 'p', { className: 'timeliner-related-post-typeahead__selected' },
								sprintf( __( 'Selected: %s', 'timeliner' ), cleanTitle( selectedPost ) || sprintf( __( '(No title) #%d', 'timeliner' ), selectedPost.id ) )
							)
							: null,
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
						createElement( ToggleControl, {
							label: __( 'Show thumbnail', 'timeliner' ),
							checked: !! attributes.showThumbnail,
							onChange: function ( value ) {
								setAttributes( { showThumbnail: !! value } );
							},
						} ),
						attributes.showThumbnail
							? createElement( SelectControl, {
								label: __( 'Thumbnail size', 'timeliner' ),
								value: thumbSize,
								options: [
									{ label: __( 'Small', 'timeliner' ), value: 'small' },
									{ label: __( 'Medium', 'timeliner' ), value: 'medium' },
								],
								onChange: function ( value ) {
									setAttributes( { thumbnailSize: value === 'medium' ? 'medium' : 'small' } );
								},
							} )
							: null,
						attributes.showThumbnail
							? createElement( SelectControl, {
								label: __( 'Thumbnail position', 'timeliner' ),
								value: thumbPosition,
								options: [
									{ label: __( 'Top', 'timeliner' ), value: 'top' },
									{ label: __( 'Left', 'timeliner' ), value: 'left' },
								],
								onChange: function ( value ) {
									setAttributes( { thumbnailPosition: value === 'left' ? 'left' : 'top' } );
								},
							} )
							: null,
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
				createElement(
					'div',
					blockProps,
					attributes.postId
						? createElement(
							element.Fragment,
							null,
							attributes.showThumbnail && selectedMedia && selectedMedia.source_url
								? createElement( 'img', {
									className: 'timeliner-inline-related-post__thumb timeliner-inline-related-post__thumb--' + thumbSize,
									src: selectedMedia.media_details && selectedMedia.media_details.sizes && selectedMedia.media_details.sizes.thumbnail ? selectedMedia.media_details.sizes.thumbnail.source_url : selectedMedia.source_url,
									alt: previewTitle || __( 'Selected post image', 'timeliner' ),
								} )
								: null,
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
				)
			);
		},
		save: function () {
			return null;
		},
	} );
} )( window.wp.blocks, window.wp.blockEditor, window.wp.components, window.wp.element, window.wp.data, window.wp.i18n );
