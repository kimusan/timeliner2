jQuery(document).ready(function($){
	"use strict";
	var loaded = false;
	var pageInitTime = Date.now();
	var ajaxUrl = ( window.timelinerData && window.timelinerData.ajaxUrl ) ? window.timelinerData.ajaxUrl : '';
	var ajaxNonce = ( window.timelinerData && window.timelinerData.nonce ) ? window.timelinerData.nonce : '';
	
	function hide_loader(){
		if( !loaded ){
			var revealMode = ( window.timelinerData && window.timelinerData.heroRevealAnimation ) ? window.timelinerData.heroRevealAnimation : 'curtain';
			$('body').css('overflow','visible');
			if( revealMode === 'instant' ){
				$('.spinner-wrap').remove();
			}
			else{
				if( revealMode === 'slide_up' ){
					$(".leftside").stop().animate({width:'0px'}, 1000 );
					$(".rightside").stop().animate({width:'0px'},1000 );
					$('.spinner').stop().animate({top: '-1000px', opacity: 0}, 800);
					$('.spinner-wrap').delay(220).stop().animate({top: '-100%', opacity: 0}, 950, function(){$(this).remove()});
				}
				else if( revealMode === 'slide_down' || revealMode === 'fade' ){
					$('.spinner').stop().animate({top: '1000px', opacity: 0}, 750);
					$('.spinner-wrap').delay(180).stop().animate({top: '100%', opacity: 0}, 900, function(){$(this).remove()});
				}
				else{
					// Default curtain reveal.
					$(".leftside").stop().animate({width:'0px'}, 1000 );
					$(".rightside").stop().animate({width:'0px'},1000 );
					$('.spinner').stop().animate({top: '-1000px'}, 1000);
					$('.spinner-wrap').fadeOut(1000, function(){$(this).remove()});
				}
			}
			loaded = true;
		}
	}
	
	$(window).on('load', function(){
		var elapsed = Date.now() - pageInitTime;
		var minShow = 450;
		if( elapsed < minShow ){
			setTimeout(hide_loader, minShow - elapsed);
		}
		else{
			hide_loader();
		}
	});	
	
	setTimeout(function(){ hide_loader() }, 10000);

	var $timeline_block = $('.cd-timeline-block');

	//hide timeline blocks which are outside the viewport
	$timeline_block.each(function(){
		if( $(this).offset().top > $(window).scrollTop()+$(window).height() * 0.75 ) {
			$(this).find('.cd-timeline-img, .cd-timeline-content').addClass('is-hidden');
		}
	});

	//on scolling, show/animate timeline blocks when enter the viewport
	$(window).on('scroll', function(){		
		if( $(window).scrollTop() > 200 ){
			$('.to_top').fadeIn();
		}
		else{
			$('.to_top').fadeOut();
		}
		$('.cd-timeline-block').each(function(){
			if( $(this).offset().top <= $(window).scrollTop()+$(window).height()*0.75 && $(this).find('.cd-timeline-img').hasClass('is-hidden') ) {
				$(this).find('.cd-timeline-img').removeClass('is-hidden').addClass('bounce-in');
				$(this).find('.cd-timeline-content').animate({
					opacity: 1,
					top: '0px'
				}, 600);
			}
		});
	});
	
	$('.to_top').click(function(e){
		e.preventDefault();
		$("html, body").stop().animate(
			{
				scrollTop: 0
			}, 
			{
				duration: 1200
			}
		);		
	});	
	
	/* RESPONSIVE SLIDES FOR THE GALLERY POST TYPE */
	if( $.isFunction( $.fn.responsiveSlides ) ){
		$('.gallery-slider').responsiveSlides({
			speed: 800,
			auto: false,
			pager: false,
			nav: true,
			prevText: '<i class="fa fa-chevron-left"></i>',
			nextText: '<i class="fa fa-chevron-right"></i>',
		});
	}
	
	/* NAVIGATION */
	function handle_navigation(){
		if ($(window).width() >= 767) {
			$('ul.nav li.dropdown, ul.nav li.dropdown-submenu').hover(function () {
				$(this).addClass('open').find(' > .dropdown-menu').stop(true, true).hide().slideDown(200);
			}, function () {
				$(this).removeClass('open').find(' > .dropdown-menu').stop(true, true).show().slideUp(200);
	
			});
		}
		else{
			$('ul.nav li.dropdown, ul.nav li.dropdown-submenu').unbind('mouseenter mouseleave');
		}
	}
	handle_navigation();
	
	$(window).resize(function(){
		setTimeout(function(){
			handle_navigation();
		}, 200);
	});		

	
	/* PAGINATION */
	$('.load-more').click(function(e){
		e.preventDefault();
		var $this = $(this);
		var $parent = $this.parents( '.load-more-block' );
		var next_link = $this.data('next_link');
		if( !next_link ){
			return;
		}
		$this.find('i').attr( 'class', 'fa fa-spin fa-spinner' );
		var last_class = $('.cd-timeline-block:not(.load-more-block):last').attr('class');
		var counter = 2;		
		if( last_class && last_class.indexOf( 'even' ) !== -1 ){
			counter = 1;
		}
		var last_year = $('.year-block:last h2').text();
		$.ajax({
			url: next_link,
			success: function( response ){
				$(response).find( '.cd-timeline-block:not(.load-more-block)' ).each(function(){
					var $$this = $(this);
					if( $$this.hasClass('year-block') ){
						if( $$this.find('h2').text() != last_year ){
							last_year = $$this.find('h2').text();
							$parent.before( '<div class="cd-timeline-block year-block">' + $(this).html() + '</div>' );
						}
					}
					else{
						$$this.find('.cd-timeline-img, .cd-timeline-content').addClass('is-hidden');
						$parent.before( '<div class="cd-timeline-block '+( counter == 2 ? 'even' : '' )+' is-hidden">' + $$this.html() + '</div>' );
						counter == 2 ? counter = 1 : counter++;
					}
				});
				
				var $link = $(response).find( '.load-more' ).attr( 'data-next_link' );
				
					if( $link != "" ){
						$this.data( 'next_link', $link );
					}
					else{
					$parent.remove();
				}

				start_post_slider();
			},
			complete: function(){
				$this.find('i').attr( 'class', 'fa fa-angle-double-down' );
			}
		})
	});
	
	//GALERY SLIDER
	function start_post_slider(){
		if( $.isFunction( $.fn.responsiveSlides ) ){
			$('.post-slider').responsiveSlides({
				speed: 800,
				auto: false,
				pager: false,
				nav: true,
				prevText: '<i class="fa fa-chevron-left"></i>',
				nextText: '<i class="fa fa-chevron-right"></i>',
			});
		}
	}

	start_post_slider();

	function timelinerEscapeHtml(text){
		return $('<div>').text(text || '').html();
	}

	function initLiveSearchWidgets(){
		var liveSearchI18n = ( window.timelinerData && window.timelinerData.liveSearch ) ? window.timelinerData.liveSearch : {};
		$('.timeliner-live-search').each(function(){
			var $widget = $(this);
			var $input = $widget.find('.timeliner-live-search-input');
			var $results = $widget.find('.timeliner-live-search-results');
			var debounceTimer = null;
			var requestIndex = 0;
			var interactingWithResults = false;
			var minChars = parseInt( $widget.data('min-chars'), 10 ) || 2;
			var limit = parseInt( $widget.data('limit'), 10 ) || 5;
			var postType = $widget.data('post-type') || 'post';
			var isTopMenuMobileWidget = $widget.closest('.timeliner-top-menu-widget-mobile').length > 0;

			function resetMobileFixedResults(){
				$results
					.removeClass('timeliner-live-search-results-fixed')
					.css({
						position: '',
						left: '',
						right: '',
						top: '',
						bottom: '',
						maxHeight: ''
					});
			}

			function applyMobileFixedResultsPosition(){
				if( !isTopMenuMobileWidget || $(window).width() > 768 || !$results.hasClass('is-open') ){
					resetMobileFixedResults();
					return;
				}
				var inputRect = $input.length ? $input[0].getBoundingClientRect() : null;
				if( !inputRect ){
					return;
				}
				var viewportHeight = window.innerHeight || document.documentElement.clientHeight || 640;
				var top = Math.max( 60, Math.round( inputRect.bottom + 8 ) );
				var maxHeight = Math.max( 140, Math.round( viewportHeight - top - 12 ) );
				$results
					.addClass('timeliner-live-search-results-fixed')
					.css({
						position: 'fixed',
						left: '12px',
						right: '12px',
						top: top + 'px',
						bottom: 'auto',
						maxHeight: maxHeight + 'px'
					});
			}

			function clearResults(){
				$results.removeClass('is-open is-loading').empty();
				resetMobileFixedResults();
			}

			function renderResults(items){
				var html = '<ul class="timeliner-live-search-list">';
				$.each(items, function(_, item){
					html += '<li class="timeliner-live-search-item">';
					html += '<a href="' + timelinerEscapeHtml(item.url) + '" class="timeliner-live-search-link">';
					html += '<strong class="timeliner-live-search-title">' + timelinerEscapeHtml(item.title) + '</strong>';
					if( item.date ){
						html += '<small class="timeliner-live-search-date">' + timelinerEscapeHtml(item.date) + '</small>';
					}
					if( item.excerpt ){
						html += '<span class="timeliner-live-search-excerpt">' + timelinerEscapeHtml(item.excerpt) + '</span>';
					}
					html += '</a>';
					html += '</li>';
				});
				html += '</ul>';
				$results.html(html).addClass('is-open').removeClass('is-loading');
				applyMobileFixedResultsPosition();
			}

			function renderMessage(message){
				$results
					.html('<div class="timeliner-live-search-message">' + timelinerEscapeHtml(message) + '</div>')
					.addClass('is-open')
					.removeClass('is-loading');
				applyMobileFixedResultsPosition();
			}

			function performSearch(){
				var query = $.trim( $input.val() || '' );
				requestIndex++;
				var currentRequest = requestIndex;

				if( query.length < minChars ){
					if( query.length === 0 ){
						clearResults();
					}
					else{
						renderMessage( (liveSearchI18n.typeMore || 'Type at least %d characters to search.').replace('%d', minChars) );
					}
					return;
				}

				$results.addClass('is-open is-loading').html('');
				applyMobileFixedResultsPosition();
				$.ajax({
					url: ajaxUrl,
					method: "POST",
					dataType: "JSON",
					data: {
						action: 'timeliner_live_search',
						query: query,
						limit: limit,
						minChars: minChars,
						postType: postType,
						nonce: ajaxNonce
					},
					success: function(response){
						if( currentRequest !== requestIndex ){
							return;
						}
						if( response && $.isArray( response.results ) && response.results.length ){
							renderResults(response.results);
						}
						else{
							renderMessage( liveSearchI18n.noResults || 'No results found.' );
						}
					},
					error: function(){
						if( currentRequest !== requestIndex ){
							return;
						}
						renderMessage( liveSearchI18n.error || 'Search is temporarily unavailable. Please try again.' );
					}
				});
			}

			$input.on('input', function(){
				if( debounceTimer ){
					clearTimeout(debounceTimer);
				}
				debounceTimer = setTimeout(performSearch, 250);
			});

			$input.on('keydown', function(e){
				if( e.key === 'Escape' ){
					clearResults();
				}
			});

			$results.on('touchstart mousedown', function(){
				interactingWithResults = true;
			});

			$results.on('touchend mouseup', function(){
				setTimeout(function(){
					interactingWithResults = false;
				}, 0);
			});

			$widget.on('focusout', function(){
				setTimeout(function(){
					if( !$widget.find(':focus').length && !interactingWithResults ){
						clearResults();
					}
				}, 120);
			});

			$(window).on('resize scroll orientationchange', function(){
				applyMobileFixedResultsPosition();
			});
		});
	}

	initLiveSearchWidgets();

	function initSlideInPopup(){
		var popupData = ( window.timelinerData && window.timelinerData.slideInPopup ) ? window.timelinerData.slideInPopup : null;
		if( !popupData || popupData.enabled !== '1' ){
			return;
		}

		var popup = document.getElementById('timeliner-slidein-popup');
		if( !popup ){
			return;
		}

		var delaySeconds = parseInt( popupData.delaySeconds, 10 );
		if( !delaySeconds || delaySeconds < 1 ){
			delaySeconds = 12;
		}
		var dismissDays = parseInt( popupData.dismissDays, 10 );
		if( !dismissDays || dismissDays < 1 ){
			dismissDays = 30;
		}
		var version = popupData.version || 'v1';
		var triggerMode = popupData.triggerMode || 'delay';
		var deviceTarget = popupData.deviceTarget || 'both';
		var scrollPercent = parseInt( popupData.scrollPercent, 10 ) || 45;
		var desktopWidth = parseInt( popupData.desktopWidth, 10 ) || 360;
		var bgColor = popupData.bgColor || '#000000';
		var borderColor = popupData.borderColor || '#ffffff';
		var textColor = popupData.textColor || '#ffffff';
		var exitIntentSensitivity = parseInt( popupData.exitIntentSensitivity, 10 );
		if( isNaN( exitIntentSensitivity ) ){
			exitIntentSensitivity = 24;
		}
		var storageKey = 'timeliner_slidein_popup_state';
		var now = Date.now();
		var shownOnce = false;

		if( desktopWidth < 260 ){
			desktopWidth = 260;
		}
		if( desktopWidth > 720 ){
			desktopWidth = 720;
		}
		popup.style.setProperty('--timeliner-popup-width', desktopWidth + 'px');
		popup.style.setProperty('--timeliner-popup-bg', bgColor);
		popup.style.setProperty('--timeliner-popup-border', borderColor);
		popup.style.setProperty('--timeliner-popup-text', textColor);

		function readState(){
			try{
				var raw = window.localStorage.getItem(storageKey);
				if( !raw ){
					return null;
				}
				return JSON.parse(raw);
			}
			catch(_e){
				return null;
			}
		}

		function writeState(reason){
			try{
				window.localStorage.setItem(storageKey, JSON.stringify({
					version: version,
					reason: reason || 'dismissed',
					timestamp: Date.now()
				}));
			}
			catch(_e){
				// Ignore storage errors and allow popup to reappear.
			}
		}

		function shouldShowPopup(){
			var state = readState();
			if( !state || !state.timestamp ){
				return true;
			}
			if( state.version !== version ){
				return true;
			}
			var maxAgeMs = dismissDays * 24 * 60 * 60 * 1000;
			return ( now - state.timestamp ) >= maxAgeMs;
		}

		function hidePopup(reason){
			popup.classList.remove('is-visible');
			popup.setAttribute('aria-hidden', 'true');
			popup.setAttribute('hidden', 'hidden');
			writeState(reason || 'closed');
		}

		function showPopup(){
			if( shownOnce ){
				return;
			}
			shownOnce = true;
			popup.removeAttribute('hidden');
			popup.setAttribute('aria-hidden', 'false');
			setTimeout(function(){
				popup.classList.add('is-visible');
			}, 20);
		}

		var closeBtn = popup.querySelector('.timeliner-slidein-popup-close');
		if( closeBtn ){
			closeBtn.addEventListener('click', function(){
				var optOutInput = popup.querySelector('.timeliner-slidein-popup-optout-input');
				hidePopup( optOutInput && optOutInput.checked ? 'optout_close' : 'close_button' );
			});
		}

		$(popup).on('submit', 'form', function(){
			hidePopup('form_submit');
		});

		$(popup).on('click', '.subscribe, .send-contact, .submit_form', function(){
			hidePopup('action_click');
		});

		$(popup).on('change', '.timeliner-slidein-popup-optout-input', function(){
			if( this.checked ){
				hidePopup('optout_checkbox');
			}
		});

		function isDeviceAllowed(){
			var mobile = $(window).width() <= 768;
			if( deviceTarget === 'desktop' && mobile ){
				return false;
			}
			if( deviceTarget === 'mobile' && !mobile ){
				return false;
			}
			return true;
		}

		function bindScrollTrigger(){
			var triggered = false;
			$(window).on('scroll.timelinerPopup', function(){
				if( triggered || shownOnce ){
					return;
				}
				var docHeight = $(document).height() - $(window).height();
				if( docHeight <= 0 ){
					return;
				}
				var current = $(window).scrollTop();
				var currentPercent = ( current / docHeight ) * 100;
				if( currentPercent >= scrollPercent ){
					triggered = true;
					showPopup();
				}
			});
		}

		function bindExitIntentTrigger(){
			var triggered = false;
			$(document).on('mouseleave.timelinerPopup', function(e){
				if( triggered || shownOnce ){
					return;
				}
				if( typeof e.clientY === 'number' && e.clientY <= exitIntentSensitivity ){
					triggered = true;
					showPopup();
				}
			});
		}

		if( shouldShowPopup() && isDeviceAllowed() ){
			if( triggerMode === 'scroll' ){
				bindScrollTrigger();
			}
			else if( triggerMode === 'exit_intent' ){
				bindExitIntentTrigger();
			}
			else{
				setTimeout(showPopup, delaySeconds * 1000);
			}
		}
	}

	initSlideInPopup();

	/* SUBMIT FORMS */
	$('.submit_form').click(function(){
		$(this).parents('form').submit();
	});
	
	
	/* SUBSCRIBE */
	$('.subscribe').click( function(e){
		e.preventDefault();
		var $this = $(this);
		var $parent = $this.parents('.subscribe-form');		
		
		$.ajax({
			url: ajaxUrl,
			method: "POST",
			data: {
				action: 'subscribe',
				email: $parent.find( '.email' ).val(),
				nonce: ajaxNonce
			},
			dataType: "JSON",
			success: function( response ){
				if( !response.error ){
					$parent.find('.sub_result').html( '<div class="alert alert-success" role="alert"><span class="fa fa-check-circle"></span> '+response.success+'</div>' );
				}
				else{
					$parent.find( '.sub_result' ).html( '<div class="alert alert-danger" role="alert"><span class="fa fa-times-circle"></span> '+response.error+'</div>' );
				}
			}
		})
	} );
	
	
	/* handle likes*/
	$('.post-like').click(function(e){
		e.preventDefault();
		var $this = $(this);
		var post_id = $this.data('post_id');
		
		$.ajax({
			url: ajaxUrl,
			method: "POST",
			dataType: "JSON",
			data: {
				action: 'likes',
				post_id: post_id,
				nonce: ajaxNonce
			},
			success: function( response ){
				if( !response.error ){
					$this.find('.like-count').text( response.count );
				}
				else{
					alert( response.error );
				}
			}
		});
	});	
		
	/* contact script */
	$('.contact-form').on('submit', function(e){
		e.preventDefault();
		var $form = $(this);
		var $submit = $form.find('.send-contact');
		$submit.prop('disabled', true).attr('aria-busy', 'true');

		$.ajax({
			url: ajaxUrl,
			method: "POST",
			data: {
				action: 'contact',
				name: $form.find('.name').val(),
				email: $form.find('.email').val(),
				subject: $form.find('.subject').val(),
				message: $form.find('.message').val(),
				nonce: ajaxNonce
			},
			dataType: "JSON",
			success: function( response ){
				if( !response.error ){
					$form.find('.send_result').html( '<div class="alert alert-success" role="alert"><span class="fa fa-check-circle"></span> '+response.success+'</div>' );
				}
				else{
					$form.find('.send_result').html( '<div class="alert alert-danger" role="alert"><span class="fa fa-times-circle"></span> '+response.error+'</div>' );
				}
			},
			complete: function(){
				$submit.prop('disabled', false).removeAttr('aria-busy');
			}
		})
	});
	
	/* MAGNIFIC POPUP FOR THE GALLERY */
	if( $.isFunction( $.fn.magnificPopup ) ){
		$('.gallery').each(function(){
			var $this = $(this);
			$this.magnificPopup({
				type:'image',
				delegate: 'a',
				gallery:{enabled:true},
			});
		});
	}

	/* SET CONTAINERS HEIGHT */
	function calc_height(){
		$('.main-listing-bg, .top-bar').css( 'min-height', $(window).height() );
	}
	calc_height();

	$(window).resize(function(){
		calc_height();
	});

});
