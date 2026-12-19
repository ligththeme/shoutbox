(function($) {
	'use strict';

	$(document).ready(function() {
		$('#isaac_sb_dateformat_select').on('change', function() {
			var $inp = $('#isaac_sb_dateformat');
			if ($(this).val() === 'custom') {
				$inp.css('display', 'inline-block').focus();
			} else {
				$inp.hide().val($(this).val());
			}
		});

		$('#isaac_sb_purge_now').on('click', function(e) {
			var msg = $(this).data('confirm-msg');
			if (msg && !window.confirm(msg)) {
				e.preventDefault();
			}
		});
	});
})(jQuery);
