/**
 * Admin Page Template Metabox Visibility Controller
 */
jQuery(function ($) {
	'use strict';

	function forceShowBox($box) {
		if (!$box.length) {
			return;
		}
		$box.removeClass('hide-if-js hidden closed').css('display', 'block');
		$box.find('.inside').removeClass('hide-if-js hidden').css('display', 'block');
	}

	function toggleTemplateMetaboxes() {
		var $sel = $('#page_template');
		if (!$sel.length) {
			return;
		}

		var val = ($sel.val() || '').toLowerCase();
		var text = ($sel.find('option:selected').text() || '').toLowerCase();

		var isHome = val.indexOf('template-home') !== -1 || val === 'home.php' || val === 'front-page.php';
		var isStaff = val.indexOf('template-staff') !== -1 || val.indexOf('teachers-') !== -1 || val.indexOf('offices-list') !== -1 || val.indexOf('staff-list') !== -1;
		var isResource = val.indexOf('template-resource') !== -1 || val === 'resource.php';
		var isAbout = val.indexOf('template-about') !== -1 || val === 'about.php';
		var isAdmission = val.indexOf('template-admission') !== -1 || val.indexOf('admission') !== -1;
		var isExamRules = val.indexOf('template-exam-rules') !== -1 || val.indexOf('exam-rules') !== -1;
		var isExtra = val.indexOf('template-extra-curricullam') !== -1 || val.indexOf('extra-curricullam') !== -1 || val.indexOf('extra-curriculum') !== -1;
		var isUniform = val.indexOf('template-uniform') !== -1 || val.indexOf('uniform') !== -1;
		var isRules = val.indexOf('template-rules') !== -1 || val === 'rules.php';
		var isSpeech = val.indexOf('template-speech') !== -1 || val === 'speech.php';
		var isMissionVision = val.indexOf('mission-vision') !== -1 || val.indexOf('mission-vission') !== -1;
		var isGoverningBody = val.indexOf('governing-body') !== -1 || val.indexOf('governing_body') !== -1 || text.indexOf('governing body') !== -1;

		$('#devnahian_template_home_metabox').toggle(isHome);
		$('#devnahian_template_staff_directory_metabox').toggle(isStaff);
		$('#devnahian_template_resource_metabox').toggle(isResource);
		$('#devnahian_template_about_metabox').toggle(isAbout);
		$('#devnahian_template_admission_metabox').toggle(isAdmission);
		$('#devnahian_template_exam_rules_metabox').toggle(isExamRules);
		$('#devnahian_template_extra_metabox').toggle(isExtra);
		$('#devnahian_template_uniform_metabox').toggle(isUniform);
		$('#devnahian_template_rules_metabox').toggle(isRules);
		$('#devnahian_template_speech_metabox').toggle(isSpeech);
		$('#devnahian_template_mv_metabox').toggle(isMissionVision);

		if (isGoverningBody) {
			forceShowBox($('#devnahian_template_gb_metabox'));
		} else {
			$('#devnahian_template_gb_metabox').hide();
		}
	}

	toggleTemplateMetaboxes();
	$(window).on('load', toggleTemplateMetaboxes);
	$(document).on('change', '#page_template', toggleTemplateMetaboxes);

	setTimeout(toggleTemplateMetaboxes, 300);
	setTimeout(toggleTemplateMetaboxes, 1000);
});