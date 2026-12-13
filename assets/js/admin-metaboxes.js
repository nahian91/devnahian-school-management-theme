/**
 * Shared Admin Metabox Repeater, Icon Picker, Tab & Media Controller.
 */
jQuery(function ($) {
	'use strict';

	const l10n = window.dntMetaboxL10n || {
		selectImage: 'Select Image',
		useImage: 'Use Image',
		noImage: 'No image',
	};

	// Sub-tab switcher for multi-panel metaboxes (e.g., Home metabox).
	$(document).on('click', '.dnt-mb-sub-tab', function (e) {
		e.preventDefault();
		const btn = $(this);
		const wrap = btn.closest('.dnt-mb-wrap');
		const tab = btn.data('tab');
		wrap.find('.dnt-mb-sub-tab').removeClass('is-active');
		btn.addClass('is-active');
		wrap.find('.dnt-mb-sub-panel').hide();
		wrap.find('.dnt-mb-sub-panel[data-panel="' + tab + '"]').show();
	});

	// Live Font Awesome icon preview sync.
	$(document).on('change', '.dnt-mb-icon-select', function () {
		const select = $(this);
		const fallback = select.data('default-icon') || 'fa-solid fa-star';
		const cls = select.val() || fallback;
		select.closest('.dnt-mb-icon-picker').find('.dnt-mb-icon-preview i').attr('class', cls);
	});

	// WordPress Media Uploader for image fields.
	$(document).on('click', '.dnt-mb-upload-btn', function (e) {
		e.preventDefault();
		if (typeof wp === 'undefined' || !wp.media) {
			return;
		}
		const wrap = $(this).closest('.dnt-mb-img-row');
		const input = wrap.find('.dnt-mb-img-input');
		const prev = wrap.find('.dnt-mb-prev');
		const rem = wrap.find('.dnt-mb-remove-btn');

		const frame = wp.media({
			title: l10n.selectImage,
			button: { text: l10n.useImage },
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
				prev.empty().append(img);
				rem.show();
			}
		});

		frame.open();
	});

	$(document).on('click', '.dnt-mb-remove-btn', function (e) {
		e.preventDefault();
		const wrap = $(this).closest('.dnt-mb-img-row');
		wrap.find('.dnt-mb-img-input').val('');
		const span = document.createElement('span');
		span.textContent = l10n.noImage;
		wrap.find('.dnt-mb-prev').empty().append(span);
		$(this).hide();
	});

	// Generic template-based repeater adder.
	$(document).on('click', '.dnt-mb-add-btn', function (e) {
		e.preventDefault();
		const btn = $(this);
		const list = $(btn.data('list'));
		const tplHtml = $(btn.data('tpl')).html();
		if (!list.length || !tplHtml) {
			return;
		}
		const counterKey = btn.data('counter-key') || btn.data('list');
		const currentCount = list.children('.dnt-mb-card').length;
		const nextIdx = Math.max(currentCount, parseInt(btn.data('next-idx') || 0, 10));
		btn.data('next-idx', nextIdx + 1);
		const num = currentCount + 1;
		const rendered = tplHtml
			.replace(/__INDEX__/g, String(nextIdx))
			.replace(/__NUM__/g, String(num));
		list.append(rendered);
		void counterKey;
	});

	// Nested repeater point adder (for Rules nested blocks).
	$(document).on('click', '.dnt-mb-add-nested', function (e) {
		e.preventDefault();
		const btn = $(this);
		const blockEl = btn.closest('.dnt-mb-card');
		const bIdx = parseInt(blockEl.attr('data-block-index'), 10) || 0;
		const pointsList = blockEl.find('.dnt-mb-nested-list');
		const pIdx = pointsList.children('.dnt-mb-nested-row').length;
		const tplHtml = $(btn.data('tpl')).html();
		if (!tplHtml) {
			return;
		}
		const rendered = tplHtml
			.replace(/__B_INDEX__/g, String(bIdx))
			.replace(/__P_INDEX__/g, String(pIdx));
		pointsList.append(rendered);
	});

	// Remove repeater card or nested row.
	$(document).on('click', '.dnt-mb-remove-btn', function (e) {
		e.preventDefault();
		const targetSelector = $(this).data('remove-target') || '.dnt-mb-card, .dnt-mb-nested-row';
		$(this).closest(targetSelector).remove();
	});
});