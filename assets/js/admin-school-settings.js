/**
 * Admin School Settings Page Controller.
 */
jQuery(function ($) {
	'use strict';

	const i18n = window.dntSchoolSettingsL10n || {
		mediaTitle: 'Select Image',
		mediaBtn: 'Use Image',
		noImgText: 'No image selected',
		savingText: 'Saving...',
	};

	function applyLanguageModeVisibility() {
		const mode = $('input[name="language_mode"]:checked').val() || 'both';

		if (mode === 'bn_only') {
			$('input[name="default_language"][value="bn"]').prop('checked', true);
			$('input[name="default_language"][value="en"]').prop('disabled', true);
		} else if (mode === 'en_only') {
			$('input[name="default_language"][value="en"]').prop('checked', true);
			$('input[name="default_language"][value="bn"]').prop('disabled', true);
		} else {
			$('input[name="default_language"]').prop('disabled', false);
		}

		$('.dnt-mode-switch-card').removeClass('is-active');
		$('input[name="language_mode"]:checked').closest('.dnt-mode-switch-card').addClass('is-active');

		$('.dnt-default-switch-card').removeClass('is-active');
		$('input[name="default_language"]:checked').closest('.dnt-default-switch-card').addClass('is-active');

		$('.dnt-lang-box-bn').toggleClass('dnt-ss-hidden', mode === 'en_only');
		$('.dnt-lang-box-en').toggleClass('dnt-ss-hidden', mode === 'bn_only');

		$('.dnt-ss-grid-2').each(function () {
			const grid = $(this);
			const bnHidden = grid.children('.dnt-lang-box-bn').hasClass('dnt-ss-hidden');
			const enHidden = grid.children('.dnt-lang-box-en').hasClass('dnt-ss-hidden');
			const hasBothBoxes = grid.children('.dnt-lang-box').length === 2;
			grid.toggleClass('is-single-col', hasBothBoxes && (bnHidden !== enHidden));
		});
	}

	function syncToggleSwitchCards() {
		$('.dnt-ss-switch-card input[type="checkbox"]').each(function () {
			$(this).closest('.dnt-ss-switch-card').toggleClass('is-active', $(this).is(':checked'));
		});
	}

	applyLanguageModeVisibility();
	syncToggleSwitchCards();

	$(document).on('change', 'input[name="language_mode"], input[name="default_language"]', function () {
		applyLanguageModeVisibility();
	});

	$(document).on('change', '.dnt-ss-switch-card input[type="checkbox"]', function () {
		syncToggleSwitchCards();
	});

	$(document).on('click', '.dnt-ss-alert-close', function (e) {
		e.preventDefault();
		$(this).closest('.dnt-ss-alert').fadeOut(180, function () {
			$(this).remove();
		});
	});

	$(document).on('click', '.dnt-ss-tab-btn', function (e) {
		e.preventDefault();
		const tab = $(this).data('tab');
		if (!tab) {
			return;
		}
		$('#dnt_active_tab').val(tab);
		$('.dnt-ss-tab-btn').removeClass('is-active');
		$(this).addClass('is-active');

		$('.dnt-tab-section').addClass('dnt-ss-hidden').hide();
		const targetSection = $('.dnt-tab-section[data-section="' + tab + '"]');
		targetSection.removeClass('dnt-ss-hidden').fadeIn(140, function () {
			applyLanguageModeVisibility();
		});
	});

	$(document).on('click', '.dnt-ss-page-head', function (e) {
		e.preventDefault();
		const head = $(this);
		const body = head.next('.dnt-ss-page-body');
		head.toggleClass('is-open');
		body.toggleClass('is-open').slideToggle(180, function () {
			applyLanguageModeVisibility();
		});
	});

	function prepareAndSubmitSchoolSettings() {
		const form = document.getElementById('dnt-school-settings-form');
		if (!form) {
			return;
		}
		$('.dnt-ss-page-accordion').each(function () {
			const acc = $(this);
			let hasVal = false;
			acc.find('input').each(function () {
				if ($.trim($(this).val()) !== '') {
					hasVal = true;
				}
			});
			if (!hasVal && acc.attr('data-configured') !== '1') {
				acc.find('input').prop('disabled', true);
			}
		});
		$('#dnt_save_settings_btn').prop('disabled', true).find('.dnt-save-btn-label').text(i18n.savingText);
		HTMLFormElement.prototype.submit.call(form);
	}

	$('#dnt_save_settings_btn').on('click', function (e) {
		e.preventDefault();
		prepareAndSubmitSchoolSettings();
	});

	$(document).on('input change', '.dnt-color-picker', function () {
		$($(this).data('hex')).val($(this).val());
	});

	$(document).on('input change', '.dnt-color-hex', function () {
		const val = $(this).val();
		if (/^#[0-9A-Fa-f]{6}$/.test(val)) {
			$($(this).data('picker')).val(val);
		}
	});

	$(document).on('click', '.dnt-media-btn', function (e) {
		e.preventDefault();
		if (typeof wp === 'undefined' || !wp.media) {
			return;
		}
		const btn = $(this);
		const input = $(btn.data('target'));
		const preview = $(btn.data('preview'));
		const removeBtn = $(btn.data('remove'));
		const frame = wp.media({
			title: i18n.mediaTitle,
			button: { text: i18n.mediaBtn },
			library: { type: 'image' },
			multiple: false,
		});
		frame.on('select', function () {
			const att = frame.state().get('selection').first().toJSON();
			if (att && att.url) {
				input.val(att.url);
				const img = document.createElement('img');
				img.src = att.url;
				img.alt = '';
				preview.empty().append(img);
				removeBtn.removeClass('dnt-ss-hidden').css('display', 'inline-flex');
			}
		});
		frame.open();
	});

	$(document).on('click', '.dnt-media-remove-btn', function (e) {
		e.preventDefault();
		const btn = $(this);
		const input = $(btn.data('target'));
		const preview = $(btn.data('preview'));
		input.val('');
		const span = document.createElement('span');
		span.textContent = i18n.noImgText;
		preview.empty().append(span);
		btn.addClass('dnt-ss-hidden').hide();
	});
});