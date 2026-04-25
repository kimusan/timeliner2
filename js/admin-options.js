(function($) {
	'use strict';

	function activateTab(tab) {
		var $tabs = $('.timeliner-options-tabs .nav-tab');
		var $panels = $('.timeliner-options-panel');

		$tabs.removeClass('nav-tab-active');
		$tabs.filter('[data-tab="' + tab + '"]').addClass('nav-tab-active');

		$panels.hide();
		$panels.filter('[data-tab="' + tab + '"]').show();
	}

	function getInitialTab() {
		var hash = window.location.hash || '';
		if (hash.indexOf('#timeliner-tab-') === 0) {
			return hash.replace('#timeliner-tab-', '');
		}

		var storedTab = window.localStorage ? window.localStorage.getItem('timelinerSettingsActiveTab') : '';
		if (storedTab && $('.timeliner-options-tabs .nav-tab[data-tab="' + storedTab + '"]').length) {
			return storedTab;
		}

		var firstTab = $('.timeliner-options-tabs .nav-tab').first().data('tab');
		return firstTab || '';
	}

	function initTabs() {
		var initialTab = getInitialTab();
		if (initialTab) {
			activateTab(initialTab);
		}

		$('.timeliner-options-tabs .nav-tab').on('click', function(e) {
			e.preventDefault();
			var tab = $(this).data('tab');
			activateTab(tab);

			if (window.localStorage) {
				window.localStorage.setItem('timelinerSettingsActiveTab', tab);
			}

			if (window.history && window.history.replaceState) {
				window.history.replaceState({}, '', '#timeliner-tab-' + tab);
			} else {
				window.location.hash = 'timeliner-tab-' + tab;
			}
		});
	}

	function updateMediaPreview($field) {
		var $input = $field.find('.timeliner-media-url');
		var $preview = $field.find('.timeliner-media-preview');
		var $image = $preview.find('img');
		var value = $input.val();

		if (!value) {
			$image.attr('src', '');
			$preview.hide();
			return;
		}

		$image.attr('src', value);
		$preview.show();
	}

	function initMediaFields() {
		$('.timeliner-media-field').each(function() {
			var $field = $(this);
			var frame;

			updateMediaPreview($field);

			$field.find('.timeliner-media-select').on('click', function(e) {
				e.preventDefault();

				if (frame) {
					frame.open();
					return;
				}

				frame = wp.media({
					title: (window.timelinerOptionsUi && window.timelinerOptionsUi.mediaTitle) || 'Select or Upload Image',
					button: {
						text: (window.timelinerOptionsUi && window.timelinerOptionsUi.mediaButton) || 'Use This Image'
					},
					library: {
						type: 'image'
					},
					multiple: false
				});

				frame.on('select', function() {
					var attachment = frame.state().get('selection').first().toJSON();
					var previewUrl = attachment.url;
					if (attachment.sizes && attachment.sizes.thumbnail) {
						previewUrl = attachment.sizes.thumbnail.url;
					}

					$field.find('.timeliner-media-url').val(attachment.url).trigger('change');
					$field.find('.timeliner-media-preview img').attr('src', previewUrl);
					$field.find('.timeliner-media-preview').show();
				});

				frame.open();
			});

			$field.find('.timeliner-media-remove').on('click', function(e) {
				e.preventDefault();
				$field.find('.timeliner-media-url').val('');
				updateMediaPreview($field);
			});

			$field.find('.timeliner-media-url').on('change keyup', function() {
				updateMediaPreview($field);
			});
		});
	}

	function initColorPickers() {
		$('.timeliner-color-field').wpColorPicker();
	}

	$(function() {
		initTabs();
		initMediaFields();
		initColorPickers();
	});
})(jQuery);
