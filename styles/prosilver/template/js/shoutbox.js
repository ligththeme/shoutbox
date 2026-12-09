(function($) {
	'use strict';

	var $wrapper = $('#isaac_sb_wrapper');
	if (!$wrapper.length) {
		return;
	}

	var cfg = {
		fetchUrl: $wrapper.data('fetch-url'),
		fetchNewUrl: $wrapper.data('fetch-new-url'),
		fetchOldUrl: $wrapper.data('fetch-old-url'),
		sendUrl: $wrapper.data('send-url'),
		editUrl: $wrapper.data('edit-url'),
		deleteUrl: $wrapper.data('delete-url'),
		smiliesUrl: $wrapper.data('smilies-url'),
		statusUrl: $wrapper.data('status-url'),
		userStatus: $wrapper.data('user-status') || 'online',
		statusRemaining: parseInt($wrapper.data('status-remaining'), 10) || 0,
		statusTime: $wrapper.data('status-time') || 0,
		statusToken: $wrapper.data('status-token') || '',
		refreshMs: parseInt($wrapper.data('refresh-ms'), 10) || 5000,
		maxLength: parseInt($wrapper.data('max-length'), 10) || 500,
		canQuote: parseInt($wrapper.data('can-quote'), 10) === 1,
		mentionTitle: $wrapper.data('mention-title') || 'Mention user',
		groupAdmins: $wrapper.data('group-admins') || 'Administrators',
		groupMods: $wrapper.data('group-mods') || 'Global moderators',
		groupOnline: $wrapper.data('group-online') || 'Online',
		errorTitle: $wrapper.data('error-title') || 'Error',
		confirmTitle: $wrapper.data('confirm-title') || 'Confirm',
		deleteConfirm: $wrapper.data('delete-confirm') || 'Are you sure?',
		yesLabel: $wrapper.data('yes-label') || 'Yes',
		noLabel: $wrapper.data('no-label') || 'No'
	};

	var pollTimer = null;
	var firstMsgId = 0;
	var lastMsgId = 0;
	var isLoadingOld = false;
	var hasMoreOld = true;
	var smiliesLoaded = false;

	var currentStatus = cfg.userStatus;
	var statusEndAt = (cfg.userStatus !== 'online' && cfg.statusRemaining > 0)
		? (Date.now() + (cfg.statusRemaining * 1000))
		: 0;
	var countdownTimer = null;

	var soundEnabled = localStorage.getItem('isaac_sb_sound') !== '0';
	var baseTitle = document.title;
	var unreadCount = 0;
	var windowFocused = true;

	$(window).on('focus', function() {
		windowFocused = true;
		unreadCount = 0;
		document.title = baseTitle;
	}).on('blur', function() {
		windowFocused = false;
	});

	function buildIdUrl(templateUrl, idValue) {
		return String(templateUrl).replace(/\/0(\?|$)/, '/' + String(idValue) + '$1');
	}

	function playBeep() {
		if (!soundEnabled || currentStatus === 'dnd') {
			return;
		}
		try {
			var AudioCtx = window.AudioContext || window.webkitAudioContext;
			if (!AudioCtx) {
				return;
			}
			var ctx = new AudioCtx();
			var osc = ctx.createOscillator();
			var gain = ctx.createGain();
			osc.type = 'sine';
			osc.frequency.setValueAtTime(660, ctx.currentTime);
			gain.gain.setValueAtTime(0.07, ctx.currentTime);
			gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.16);
			osc.connect(gain);
			gain.connect(ctx.destination);
			osc.start();
			osc.stop(ctx.currentTime + 0.16);
		} catch (e) {}
	}

	function syncSoundButton() {
		var $btn = $('#isaac_sb_sound_btn');
		var effectivelyMuted = (!soundEnabled || currentStatus === 'dnd');
		if (!effectivelyMuted) {
			$btn.html('<i class="icon fa-volume-up fa-fw" aria-hidden="true"></i>')
				.attr('title', $btn.data('on-title'));
		} else {
			$btn.html('<i class="icon fa-volume-off fa-fw" aria-hidden="true"></i>')
				.attr('title', $btn.data('off-title'));
		}
	}

	function formatCountdown(totalSec) {
		var sec = Math.max(0, Math.floor(totalSec));
		var days = Math.floor(sec / 86400);
		sec %= 86400;
		var hours = Math.floor(sec / 3600);
		sec %= 3600;
		var mins = Math.floor(sec / 60);
		var secs = sec % 60;

		var mm = (mins < 10 ? '0' : '') + mins;
		var ss = (secs < 10 ? '0' : '') + secs;

		if (days > 0) {
			var hh = (hours < 10 ? '0' : '') + hours;
			return days + 'd ' + hh + ':' + mm + ':' + ss;
		}
		if (hours > 0) {
			var hhOnly = (hours < 10 ? '0' : '') + hours;
			return hhOnly + ':' + mm + ':' + ss;
		}
		return mm + ':' + ss;
	}

	function updateCountdownDisplay() {
		var $timer = $('#isaac_sb_status_btn_timer');
		if (!$timer.length) {
			return;
		}

		if (currentStatus === 'online' || statusEndAt <= 0) {
			$timer.hide().text('');
			return;
		}

		var remainingMs = statusEndAt - Date.now();
		if (remainingMs <= 0) {
			statusEndAt = 0;
			$timer.hide().text('');
			syncStatusButton('online', 0);
			pollNewMessages();
			return;
		}

		$timer.text('(' + formatCountdown(remainingMs / 1000) + ')').show();
	}

	function syncStatusButton(status, remainingSec) {
		currentStatus = status || 'online';
		if (typeof remainingSec !== 'undefined') {
			statusEndAt = (currentStatus !== 'online' && remainingSec > 0)
				? (Date.now() + (remainingSec * 1000))
				: 0;
		}

		var $opt = $('#isaac_sb_status_menu .isaac-sb-status-opt[data-status="' + currentStatus + '"]');
		var label = $opt.length ? $opt.data('label') : currentStatus;

		$('#isaac_sb_status_btn_dot')
			.removeClass('is-online is-idle is-dnd is-invisible')
			.addClass('is-' + currentStatus);
		$('#isaac_sb_status_btn_label').text(label);
		syncSoundButton();

		clearInterval(countdownTimer);
		updateCountdownDisplay();
		if (currentStatus !== 'online' && statusEndAt > 0) {
			countdownTimer = setInterval(updateCountdownDisplay, 1000);
		}
	}

	function renderOnlineUsers(users, count) {
		var total = typeof count !== 'undefined' ? count : (users ? users.length : 0);
		$('#isaac_sb_online_count').text(total);

		if (!Array.isArray(users)) {
			return;
		}

		var groups = {
			admin: { label: cfg.groupAdmins, items: [] },
			mod: { label: cfg.groupMods, items: [] },
			user: { label: cfg.groupOnline, items: [] }
		};

		$.each(users, function(_, u) {
			if (u.role === 'admin') {
				groups.admin.items.push(u);
			} else if (u.role === 'mod') {
				groups.mod.items.push(u);
			} else {
				groups.user.items.push(u);
			}
		});

		var crownSvg = '<svg class="isaac-sb-role-crown" viewBox="0 0 24 24" width="14" height="14" aria-hidden="true"><path fill="currentColor" d="M2 19h20v2H2v-2zm1-11l5 4 4-7 4 7 5-4-2 9H5L3 8z"/></svg>';
		var $list = $('#isaac_sb_online_list').empty();

		$.each(['admin', 'mod', 'user'], function(_, key) {
			var grp = groups[key];
			if (!grp.items.length) {
				return;
			}

			$('<li class="isaac-sb-group-header"></li>')
				.text(grp.label + ' - ' + grp.items.length)
				.appendTo($list);

			$.each(grp.items, function(__, u) {
				var $li = $('<li class="isaac-sb-online-item"></li>');
				var $avatarWrap = $('<div class="isaac-sb-online-avatar-wrap"></div>');

				if (u.avatar) {
					$avatarWrap.html(u.avatar);
				} else {
					$avatarWrap.html('<div class="isaac-sb-online-avatar-fallback"><i class="icon fa-user fa-fw" aria-hidden="true"></i></div>');
				}

				var st = u.status || 'online';
				var dotClass = 'isaac-sb-status-dot is-' + st;
				$avatarWrap.append('<span class="' + dotClass + '" aria-hidden="true"></span>');
				$li.append($avatarWrap);

				$li.append($('<span class="isaac-sb-online-name"></span>').html(u.user_html));

				if (u.role === 'admin') {
					$li.append('<span class="isaac-sb-role-badge is-admin" aria-hidden="true">' + crownSvg + '</span>');
				} else if (u.role === 'mod') {
					$li.append('<span class="isaac-sb-role-badge is-mod" aria-hidden="true"><i class="icon fa-shield fa-fw"></i></span>');
				}

				if (cfg.canQuote && u.username) {
					$('<button type="button" class="isaac-sb-act-btn isaac-sb-online-mention"></button>')
						.attr('title', cfg.mentionTitle)
						.html('<i class="icon fa-at fa-fw" aria-hidden="true"></i>')
						.on('click', function() {
							insertAtCursor('@' + u.username + ' ');
						})
						.appendTo($li);
				}

				$list.append($li);
			});
		});
	}

	function updateCharCounter() {
		var $input = $('#isaac_sb_input');
		if (!$input.length) {
			return;
		}
		var len = $input.val().length;
		var $counter = $('#isaac_sb_counter');
		$counter.text(len + ' / ' + cfg.maxLength);
		$counter.toggleClass('is-near-limit', len >= cfg.maxLength * 0.9);
	}

	function insertAtCursor(text) {
		var el = document.getElementById('isaac_sb_input');
		if (!el) {
			return;
		}
		var start = el.selectionStart || 0;
		var end = el.selectionEnd || 0;
		var val = el.value;
		el.value = val.substring(0, start) + text + val.substring(end);
		el.selectionStart = el.selectionEnd = start + text.length;
		el.focus();
		updateCharCounter();
	}

	function wrapSelection(openTag, closeTag) {
		var el = document.getElementById('isaac_sb_input');
		if (!el) {
			return;
		}
		var start = el.selectionStart || 0;
		var end = el.selectionEnd || 0;
		var val = el.value;
		var selected = val.substring(start, end);
		el.value = val.substring(0, start) + openTag + selected + closeTag + val.substring(end);
		el.selectionStart = start + openTag.length;
		el.selectionEnd = start + openTag.length + selected.length;
		el.focus();
		updateCharCounter();
	}

	function scrollToBottom(force) {
		var $box = $('#isaac_sb_scroll');
		if (!$box.length) {
			return;
		}
		var el = $box[0];
		var nearBottom = (el.scrollHeight - el.scrollTop - el.clientHeight) < 80;
		if (force || nearBottom) {
			el.scrollTop = el.scrollHeight;
		}
	}

	function handleAjaxError(xhr) {
		var msg = cfg.errorTitle;
		if (xhr.responseJSON && xhr.responseJSON.message) {
			msg = xhr.responseJSON.message;
		}
		phpbb.alert(cfg.errorTitle, msg);
	}

	function buildMessageElement(msg) {
		var $row = $('#isaac_sb_row_tpl').clone();
		$row.attr('id', 'isaac_sb_msg_' + msg.id).data('msg', msg);

		$row.find('[data-slot="avatar"]').html(msg.avatar || '');
		$row.find('[data-slot="user"]').html(msg.user_html);
		$row.find('[data-slot="date"]').text(msg.date);
		$row.find('[data-slot="message"]').html(msg.message);

		var $mentionBtn = $row.find('[data-action="mention"]');
		if ($mentionBtn.length && msg.username) {
			$mentionBtn.show().on('click', function() {
				insertAtCursor('@' + msg.username + ' ');
			});
		}

		var $editBtn = $row.find('[data-action="edit"]');
		if (msg.can_edit) {
			$editBtn.show().on('click', function() {
				openInlineEdit($row);
			});
		}

		var $delBtn = $row.find('[data-action="delete"]');
		if (msg.can_delete) {
			$delBtn.show().on('click', function() {
				confirmDelete($row);
			});
		}

		return $row;
	}

	function openInlineEdit($row) {
		var msg = $row.data('msg');
		var $textSlot = $row.find('[data-slot="message"]');
		var $editBox = $row.find('[data-slot="edit-box"]');
		var $editInput = $editBox.find('.isaac-sb-edit-input');

		$editInput.val(msg.raw);
		$textSlot.hide();
		$editBox.show();
		$editInput.focus();

		$editBox.find('.isaac-sb-edit-cancel').off('click').on('click', function() {
			$editBox.hide();
			$textSlot.show();
		});

		$editInput.off('keydown').on('keydown', function(e) {
			if (e.key === 'Enter') {
				e.preventDefault();
				$editBox.find('.isaac-sb-edit-save').trigger('click');
			} else if (e.key === 'Escape') {
				$editBox.find('.isaac-sb-edit-cancel').trigger('click');
			}
		});

		$editBox.find('.isaac-sb-edit-save').off('click').on('click', function() {
			var updatedText = $.trim($editInput.val());
			if (!updatedText) {
				return;
			}
			var $saveBtn = $(this).prop('disabled', true);

			$.ajax({
				url: cfg.editUrl,
				method: 'POST',
				data: {
					id: msg.id,
					message: updatedText,
					creation_time: msg.creation_time,
					form_token: msg.edit_token
				}
			}).done(function(res) {
				if (res.status === 'ok') {
					msg.raw = res.raw;
					msg.message = res.message;
					$row.data('msg', msg);
					$textSlot.html(res.message);
					$editBox.hide();
					$textSlot.show();
				}
			}).fail(handleAjaxError).always(function() {
				$saveBtn.prop('disabled', false);
			});
		});
	}

	function confirmDelete($row) {
		var msg = $row.data('msg');
		var $content = $('<div></div>');
		$('<p></p>').text(cfg.deleteConfirm).appendTo($content);

		var $btns = $('<div class="isaac-sb-confirm-btns"></div>').appendTo($content);
		var $yesBtn = $('<button type="button" class="button button-secondary"></button>').text(cfg.yesLabel).appendTo($btns);
		var $noBtn = $('<button type="button" class="button button-secondary"></button>').text(cfg.noLabel).appendTo($btns);

		var $alert = phpbb.alert(cfg.confirmTitle, '');
		$alert.find('.alert_text').empty().append($content);

		$noBtn.on('click', function() {
			$alert.find('.alert_close').trigger('click');
		});

		$yesBtn.on('click', function() {
			$yesBtn.prop('disabled', true);
			$.ajax({
				url: cfg.deleteUrl,
				method: 'POST',
				data: {
					id: msg.id,
					creation_time: msg.creation_time,
					form_token: msg.delete_token
				}
			}).done(function(res) {
				$alert.find('.alert_close').trigger('click');
				if (res.status === 'ok') {
					$row.fadeOut(180, function() {
						$(this).remove();
					});
				}
			}).fail(function(xhr) {
				$alert.find('.alert_close').trigger('click');
				handleAjaxError(xhr);
			});
		});
	}

	function renderBatch(messages, mode) {
		var $list = $('#isaac_sb_list');
		var addedCount = 0;

		$.each(messages, function(_, msg) {
			if ($('#isaac_sb_msg_' + msg.id).length) {
				return;
			}
			var $el = buildMessageElement(msg);

			if (mode === 'prepend') {
				$list.prepend($el);
				$el.show();
			} else {
				$list.append($el);
				$el.fadeIn(150);
			}

			if (firstMsgId === 0 || msg.id < firstMsgId) {
				firstMsgId = msg.id;
			}
			if (msg.id > lastMsgId) {
				lastMsgId = msg.id;
			}
			addedCount++;
		});

		return addedCount;
	}

	function scheduleNextPoll() {
		clearTimeout(pollTimer);
		pollTimer = setTimeout(pollNewMessages, cfg.refreshMs);
	}

	function loadInitialMessages() {
		$.getJSON(cfg.fetchUrl).done(function(res) {
			if (res.user_status) {
				syncStatusButton(res.user_status, res.status_remaining || 0);
			}
			renderOnlineUsers(res.online_users, res.online_count);
			renderBatch(res.messages || [], 'append');
			scrollToBottom(true);
		}).always(scheduleNextPoll);
	}

	function pollNewMessages() {
		clearTimeout(pollTimer);
		if (lastMsgId === 0) {
			loadInitialMessages();
			return;
		}

		var url = buildIdUrl(cfg.fetchNewUrl, lastMsgId);
		$.getJSON(url).done(function(res) {
			if (res.user_status) {
				syncStatusButton(res.user_status, res.status_remaining || 0);
			}
			renderOnlineUsers(res.online_users, res.online_count);
			var added = renderBatch(res.messages || [], 'append');
			if (added > 0) {
				scrollToBottom(false);
				playBeep();
				if (!windowFocused) {
					unreadCount += added;
					document.title = '(' + unreadCount + ') ' + baseTitle;
				}
			}
		}).always(scheduleNextPoll);
	}

	function loadOlderMessages() {
		if (isLoadingOld || !hasMoreOld || firstMsgId === 0) {
			return;
		}
		isLoadingOld = true;
		$('#isaac_sb_loader_old').show();

		var $box = $('#isaac_sb_scroll');
		var prevHeight = $box[0].scrollHeight;
		var url = buildIdUrl(cfg.fetchOldUrl, firstMsgId);

		$.getJSON(url).done(function(res) {
			var msgs = res.messages || [];
			if (!msgs.length) {
				hasMoreOld = false;
				return;
			}
			renderBatch(msgs, 'prepend');
			$box[0].scrollTop = $box[0].scrollHeight - prevHeight;
		}).always(function() {
			isLoadingOld = false;
			$('#isaac_sb_loader_old').hide();
		});
	}

	function initSidebarResizer() {
		var $resizer = $('#isaac_sb_resizer');
		var $sidebar = $('#isaac_sb_sidebar');
		if (!$resizer.length || !$sidebar.length) {
			return;
		}

		var minWidth = 120;
		var maxWidth = 420;
		var defaultWidth = 200;

		var savedWidth = parseInt(localStorage.getItem('isaac_sb_sidebar_width'), 10);
		if (savedWidth >= minWidth && savedWidth <= maxWidth) {
			$sidebar.css('width', savedWidth + 'px');
		}

		$resizer.on('dblclick', function() {
			$sidebar.css('width', defaultWidth + 'px');
			localStorage.setItem('isaac_sb_sidebar_width', String(defaultWidth));
		});

		$resizer.on('mousedown', function(e) {
			e.preventDefault();
			var startX = e.clientX;
			var startWidth = $sidebar.outerWidth();
			var isRtl = ($wrapper.css('direction') === 'rtl');

			$wrapper.addClass('is-resizing');

			$(document).on('mousemove.isaacSbResize', function(ev) {
				var delta = ev.clientX - startX;
				var newWidth = isRtl ? (startWidth + delta) : (startWidth - delta);
				newWidth = Math.max(minWidth, Math.min(maxWidth, newWidth));
				$sidebar.css('width', newWidth + 'px');
			});

			$(document).on('mouseup.isaacSbResize', function() {
				$(document).off('.isaacSbResize');
				$wrapper.removeClass('is-resizing');
				localStorage.setItem('isaac_sb_sidebar_width', String(Math.round($sidebar.outerWidth())));
			});
		});
	}

	function initStatusMenu() {
		var $btn = $('#isaac_sb_status_btn');
		var $menu = $('#isaac_sb_status_menu');
		if (!$btn.length || !$menu.length) {
			return;
		}

		$menu.appendTo('body');
		syncStatusButton(cfg.userStatus, cfg.statusRemaining);

		function positionStatusMenu() {
			var rect = $btn[0].getBoundingClientRect();
			var menuWidth = $menu.outerWidth() || 245;
			var leftPos = rect.right - menuWidth;
			if (leftPos < 8) {
				leftPos = rect.left;
			}
			$menu.css({
				top: (rect.bottom + 4) + 'px',
				left: leftPos + 'px'
			});

			var isRtl = ($('html').attr('dir') === 'rtl' || $('body').hasClass('rtl'));
			$menu.find('.isaac-sb-status-submenu').each(function() {
				var $sub = $(this);
				$sub.removeClass('open-opposite');
				if (!isRtl && leftPos < 170) {
					$sub.addClass('open-opposite');
				} else if (isRtl && (leftPos + menuWidth + 170) > window.innerWidth) {
					$sub.addClass('open-opposite');
				}
			});
		}

		function closeMenu() {
			$menu.hide();
			$menu.find('.isaac-sb-status-item').removeClass('is-sub-open');
			$btn.attr('aria-expanded', 'false');
		}

		$btn.on('click', function(e) {
			e.stopPropagation();
			if ($menu.is(':visible')) {
				closeMenu();
			} else {
				positionStatusMenu();
				$menu.css('display', 'flex');
				$btn.attr('aria-expanded', 'true');
			}
		});

		$(window).on('resize.isaacSbStatus scroll.isaacSbStatus', function() {
			if ($menu.is(':visible')) {
				positionStatusMenu();
			}
		});

		$(document).on('click.isaacSbStatus', function(e) {
			if (!$(e.target).closest('#isaac_sb_status_btn, #isaac_sb_status_menu').length) {
				closeMenu();
			}
		});

		function submitStatus(newStatus, duration) {
			closeMenu();
			syncStatusButton(newStatus, duration);

			$.ajax({
				url: cfg.statusUrl,
				method: 'POST',
				data: {
					status: newStatus,
					duration: duration,
					creation_time: cfg.statusTime,
					form_token: cfg.statusToken
				}
			}).done(function(res) {
				if (res.status === 'ok') {
					syncStatusButton(res.user_status, res.status_remaining || 0);
					renderOnlineUsers(res.online_users, res.online_count);
				}
			}).fail(handleAjaxError);
		}

		$menu.find('.isaac-sb-status-opt').on('click', function() {
			var newStatus = $(this).data('status');
			submitStatus(newStatus, 0);
		});

		$menu.find('.isaac-sb-duration-opt').on('click', function(e) {
			e.stopPropagation();
			var newStatus = $(this).data('status');
			var duration = parseInt($(this).data('duration'), 10) || 0;
			submitStatus(newStatus, duration);
		});
	}

	$(document).ready(function() {
		if (localStorage.getItem('isaac_sb_hide_sidebar') === '1') {
			$wrapper.addClass('is-sidebar-hidden');
		}

		initStatusMenu();
		initSidebarResizer();
		syncSoundButton();
		updateCharCounter();
		loadInitialMessages();

		$('#isaac_sb_toggle_online_btn').on('click', function() {
			$wrapper.toggleClass('is-sidebar-hidden');
			localStorage.setItem('isaac_sb_hide_sidebar', $wrapper.hasClass('is-sidebar-hidden') ? '1' : '0');
		});

		$('#isaac_sb_popup_btn').on('click', function(e) {
			e.preventDefault();
			window.open(this.href, 'isaac_sb_popup', 'width=850,height=600,resizable=yes,scrollbars=yes');
		});

		$('#isaac_sb_input').on('input keyup', updateCharCounter);

		$('#isaac_sb_sound_btn').on('click', function() {
			soundEnabled = !soundEnabled;
			localStorage.setItem('isaac_sb_sound', soundEnabled ? '1' : '0');
			syncSoundButton();
		});

		$('.isaac-sb-bbcode').on('click', function() {
			var tag = $(this).data('tag');
			wrapSelection('[' + tag + ']', '[/' + tag + ']');
		});

		$('#isaac_sb_smilies_btn').on('click', function() {
			var $panel = $('#isaac_sb_smilies_panel');
			$panel.slideToggle(150);

			if (!smiliesLoaded) {
				smiliesLoaded = true;
				$.getJSON(cfg.smiliesUrl).done(function(smilies) {
					$panel.empty();
					$.each(smilies, function(_, s) {
						$('<img>').attr({
							src: s.url,
							alt: s.code,
							title: s.emotion || s.code
						}).on('click', function() {
							insertAtCursor(' ' + s.code + ' ');
						}).appendTo($panel);
					});
				});
			}
		});

		$('#isaac_sb_scroll').on('scroll', function() {
			if (this.scrollTop <= 20) {
				loadOlderMessages();
			}
		});

		$('#isaac_sb_form').on('submit', function(e) {
			e.preventDefault();
			var $form = $(this);
			var $input = $('#isaac_sb_input');
			var text = $.trim($input.val());

			if (!text) {
				return;
			}

			var $btn = $('#isaac_sb_submit').prop('disabled', true);
			clearTimeout(pollTimer);

			$.ajax({
				url: cfg.sendUrl,
				method: 'POST',
				data: $form.serialize()
			}).done(function(res) {
				if (res.status === 'ok') {
					$input.val('');
					updateCharCounter();
					pollNewMessages();
				}
			}).fail(function(xhr) {
				handleAjaxError(xhr);
				scheduleNextPoll();
			}).always(function() {
				$btn.prop('disabled', false);
				$input.focus();
			});
		});
	});
})(jQuery);



