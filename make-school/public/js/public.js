/* MAKE SCHOOL — Public JS */
(function ($) {
	'use strict';

	function ajaxPost(action, data) {
		var payload = $.extend({ action: action, nonce: MakeSchool.nonce }, data || {});
		return $.post(MakeSchool.ajaxUrl, payload);
	}

	// Section dropdowns linked to a class dropdown.
	function bindSectionLookup(scope) {
		var $scope = scope ? $(scope) : $(document);
		$scope.on('change', '.ms-class-select', function () {
			var $form    = $(this).closest('form');
			var $section = $form.find('.ms-section-select');
			if (!$section.length) {
				$section = $(this).siblings('.ms-section-select');
			}
			if (!$section.length) {
				$section = $('.ms-section-select').first();
			}
			var classId = parseInt($(this).val(), 10) || 0;
			$section.html('<option value="0">…</option>');
			ajaxPost('make_school_get_sections', { class_id: classId }).done(function (res) {
				if (!res || !res.success) { $section.html('<option value="0">—</option>'); return; }
				var html = '<option value="0">' + (MakeSchool.i18n.allSections || 'All') + '</option>';
				res.data.forEach(function (s) {
					html += '<option value="' + s.id + '">' + $('<div/>').text(s.name).html() + '</option>';
				});
				$section.html(html);
			});
		});
	}

	// Tabs.
	function bindTabs() {
		$(document).on('click', '.ms-tabs .ms-tab-nav a', function (e) {
			e.preventDefault();
			var key   = $(this).data('tab');
			var $wrap = $(this).closest('.ms-tabs');
			$wrap.find('.ms-tab-nav a').removeClass('active');
			$(this).addClass('active');
			$wrap.find('.ms-tab-pane').removeClass('active');
			$wrap.find('[data-pane="' + key + '"]').addClass('active');
		});
	}

	// Teacher attendance flow.
	function bindTeacherAttendance() {
		var $form = $('#ms-attendance-filter');
		if (!$form.length) { return; }

		$form.on('submit', function (e) {
			e.preventDefault();
			var classId   = parseInt($form.find('.ms-class-select').val(), 10) || 0;
			var sectionId = parseInt($form.find('.ms-section-select').val(), 10) || 0;
			var date      = $form.find('.ms-att-date').val();

			if (!classId || !sectionId) {
				alert('Please pick class and section.');
				return;
			}
			$('#ms-attendance-grid').html('<p class="ms-muted">Loading…</p>');

			ajaxPost('make_school_get_roster', { class_id: classId, section_id: sectionId, date: date }).done(function (res) {
				if (!res || !res.success) {
					$('#ms-attendance-grid').html('<div class="ms-notice ms-notice-error">Could not load roster.</div>');
					return;
				}
				var rows = res.data.students;
				if (!rows.length) {
					$('#ms-attendance-grid').html('<p class="ms-muted">' + MakeSchool.i18n.noStudents + '</p>');
					return;
				}
				var html = '<form id="ms-attendance-save"><table class="ms-roster-table"><thead><tr>'
					+ '<th>' + MakeSchool.i18n.rollNo + '</th><th>' + MakeSchool.i18n.name + '</th><th>' + MakeSchool.i18n.status + '</th>'
					+ '</tr></thead><tbody>';
				rows.forEach(function (r) {
					html += '<tr><td>' + $('<div/>').text(r.roll_no).html() + '</td>'
						+ '<td>' + $('<div/>').text(r.full_name).html() + '</td><td>'
						+ '<label class="ms-att-radio"><input type="radio" name="r_' + r.id + '" value="present" ' + (r.status === 'present' ? 'checked' : '') + ' /> ' + MakeSchool.i18n.present + '</label>'
						+ '<label class="ms-att-radio"><input type="radio" name="r_' + r.id + '" value="late" ' + (r.status === 'late' ? 'checked' : '') + ' /> ' + MakeSchool.i18n.late + '</label>'
						+ '<label class="ms-att-radio"><input type="radio" name="r_' + r.id + '" value="absent" ' + (r.status === 'absent' ? 'checked' : '') + ' /> ' + MakeSchool.i18n.absent + '</label>'
						+ '</td></tr>';
				});
				html += '</tbody></table><p style="margin-top:12px"><button type="submit" class="ms-btn ms-btn-primary">' + (MakeSchool.i18n.save || 'Save') + '</button></p>'
					+ '<input type="hidden" name="class_id" value="' + classId + '" />'
					+ '<input type="hidden" name="section_id" value="' + sectionId + '" />'
					+ '<input type="hidden" name="date" value="' + date + '" /></form>';
				$('#ms-attendance-grid').html(html);
			});
		});

		$(document).on('submit', '#ms-attendance-save', function (e) {
			e.preventDefault();
			var rows = {};
			$(this).find('input[type=radio]:checked').each(function () {
				var name = $(this).attr('name');
				var id   = name.replace('r_', '');
				rows[id] = $(this).val();
			});
			ajaxPost('make_school_save_attendance', {
				class_id:   $(this).find('[name=class_id]').val(),
				section_id: $(this).find('[name=section_id]').val(),
				date:       $(this).find('[name=date]').val(),
				rows:       rows
			}).done(function (res) {
				if (res && res.success) {
					alert(MakeSchool.i18n.saved + ' (' + res.data.saved + ')');
				} else {
					alert(MakeSchool.i18n.saveFailed);
				}
			}).fail(function () {
				alert(MakeSchool.i18n.saveFailed);
			});
		});
	}

	$(function () {
		bindSectionLookup();
		bindTabs();
		bindTeacherAttendance();
	});
})(jQuery);
