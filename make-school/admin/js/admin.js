/* MAKE SCHOOL — Admin JS */
(function ($) {
	'use strict';

	function ajaxPost(action, data) {
		return $.post(MakeSchoolAdmin.ajaxUrl, $.extend({ action: action, nonce: MakeSchoolAdmin.nonce }, data || {}));
	}

	// Confirm before destructive links.
	$(document).on('click', '.ms-confirm', function (e) {
		if (!window.confirm(MakeSchoolAdmin.confirmDelete)) {
			e.preventDefault();
		}
	});

	// Section lookup (linked to .ms-class-select).
	$(document).on('change', '.ms-class-select', function () {
		var $form    = $(this).closest('form, .ms-card, body');
		var $section = $form.find('.ms-section-select');
		if (!$section.length) { return; }
		var classId = parseInt($(this).val(), 10) || 0;
		$section.html('<option value="0">…</option>');
		ajaxPost('make_school_get_sections', { class_id: classId }).done(function (res) {
			var html = '<option value="0">— All sections —</option>';
			if (res && res.success) {
				res.data.forEach(function (s) {
					html += '<option value="' + s.id + '">' + $('<div/>').text(s.name).html() + '</option>';
				});
			}
			$section.html(html);
		});
	});

	// Mode switch on invoice generator (single vs class).
	$(document).on('change', '.ms-mode-switch', function () {
		var v = $(this).val();
		$('.ms-mode-class').toggle(v === 'class');
		$('.ms-mode-student').toggle(v === 'student');
	});

	// Use selected fee type's default amount when amount is blank.
	$(document).on('change', 'select[name=fee_type_id]', function () {
		var amt = $(this).find(':selected').data('amount');
		var $a  = $(this).closest('form').find('input[name=amount]');
		if (!parseFloat($a.val())) { $a.val(amt || ''); }
	});

	// WP media picker.
	$(document).on('click', '.ms-media-pick', function (e) {
		e.preventDefault();
		var $btn   = $(this);
		var $input = $btn.siblings('.ms-media-input');
		if (!window.wp || !window.wp.media) { return; }
		var frame = window.wp.media({
			title:   MakeSchoolAdmin.mediaTitle,
			button:  { text: MakeSchoolAdmin.mediaButton },
			multiple: false
		});
		frame.on('select', function () {
			var att = frame.state().get('selection').first().toJSON();
			$input.val(att.url);
		});
		frame.open();
	});

	// Marks grid loader.
	function loadMarksGrid() {
		var $grid = $('#ms-marks-grid');
		if (!$grid.length) { return; }
		var examId = parseInt($grid.data('exam'), 10) || 0;
		if (!examId) { return; }
		ajaxPost('make_school_get_exam_roster', { exam_id: examId }).done(function (res) {
			if (!res || !res.success) {
				$grid.html('<p>Could not load roster.</p>');
				return;
			}
			var data = res.data;
			if (!data.subjects.length) {
				$grid.html('<p>Add subjects to this exam first.</p>');
				return;
			}
			if (!data.students.length) {
				$grid.html('<p>No students mapped to this class/section.</p>');
				return;
			}
			var html = '<div class="ms-marks-grid"><table><thead><tr><th>#</th><th>Student</th>';
			data.subjects.forEach(function (s) {
				html += '<th>' + $('<div/>').text(s).html() + '<br /><small>(/100)</small></th>';
			});
			html += '</tr></thead><tbody>';
			data.students.forEach(function (st) {
				html += '<tr><td>' + $('<div/>').text(st.roll_no).html() + '</td><td>' + $('<div/>').text(st.full_name).html() + '</td>';
				data.subjects.forEach(function (s) {
					var info = st.marks[s] || { marks: '', max: 100 };
					html += '<td><input type="number" min="0" step="0.01" name="marks[' + st.id + '][' + s + '][marks]" value="' + (info.marks === '' ? '' : info.marks) + '" /><input type="hidden" name="marks[' + st.id + '][' + s + '][max]" value="' + (info.max || 100) + '" /></td>';
				});
				html += '</tr>';
			});
			html += '</tbody></table></div>';
			$grid.html(html);
		});
	}

	$(loadMarksGrid);
})(jQuery);
