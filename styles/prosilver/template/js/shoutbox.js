(function($) {
	'use strict';

	var $wrapper = $('#isaac_sb_wrapper');
	if (!$wrapper.length) {
		return;
	}

	var allowedReactions = [];
	try {
		var rawReactions = $wrapper.attr('data-reactions');
		if (rawReactions) {
			var parsedR = JSON.parse(rawReactions);
			if (Array.isArray(parsedR)) {
				allowedReactions = parsedR;
			}
		}
	} catch (e) {}

	var cfg = {
		fetchUrl: $wrapper.data('fetch-url'),
		fetchNewUrl: $wrapper.data('fetch-new-url'),
		fetchOldUrl: $wrapper.data('fetch-old-url'),
		fetchTopicsUrl: $wrapper.data('fetch-topics-url'),
		profileUrl: $wrapper.data('profile-url'),
		sendUrl: $wrapper.data('send-url'),
		editUrl: $wrapper.data('edit-url'),
		deleteUrl: $wrapper.data('delete-url'),
		smiliesUrl: $wrapper.data('smilies-url'),
		statusUrl: $wrapper.data('status-url'),
		typingUrl: $wrapper.data('typing-url'),
		mentionSearchUrl: $wrapper.data('mention-search-url'),
		reactUrl: $wrapper.data('react-url'),
		dmListUrl: $wrapper.data('dm-list-url'),
		isRegistered: parseInt($wrapper.data('registered'), 10) === 1,
		canDm: parseInt($wrapper.data('can-dm'), 10) === 1,
		reactTime: parseInt($wrapper.data('react-time'), 10) || 0,
		reactToken: $wrapper.data('react-token') || '',
		userStatus: $wrapper.data('user-status') || 'online',
		statusRemaining: parseInt($wrapper.data('status-remaining'), 10) || 0,
		statusTime: parseInt($wrapper.data('status-time'), 10) || 0,
		statusToken: $wrapper.data('status-token') || '',
		refreshMs: parseInt($wrapper.data('refresh-ms'), 10) || 5000,
		maxLength: parseInt($wrapper.data('max-length'), 10) || 500,
		canQuote: parseInt($wrapper.data('can-quote'), 10) === 1,
		lobbyLabel: $wrapper.data('lobby-label') || 'Lobby',
		lobbyDesc: $wrapper.data('lobby-desc') || 'Board index · Main live chat',
		noTopicsLabel: $wrapper.data('no-topics') || 'No topics found in this forum.',
		mentionTitle: $wrapper.data('mention-title') || 'Mention user',
		dmTitle: $wrapper.data('dm-title') || 'Live Chat',
		dmRoomDesc: $wrapper.data('dm-room-desc') || 'Private conversation · Synced with phpBB PMs',
		dmEmptyLabel: $wrapper.data('dm-empty') || 'No messages in this conversation yet. Say hi!',
		addReactionTitle: $wrapper.data('add-reaction') || 'Add reaction',
		groupAdmins: $wrapper.data('group-admins') || 'Administrators',
		groupMods: $wrapper.data('group-mods') || 'Global moderators',
		groupBots: $wrapper.data('group-bots') || 'Bots',
		groupOnline: $wrapper.data('group-online') || 'Online',
		onlineMore: $wrapper.data('online-more') || '+%d more...',
		typingOne: $wrapper.data('typing-one') || '%s is typing...',
		typingTwo: $wrapper.data('typing-two') || '%1$s and %2$s are typing...',
		typingMany: $wrapper.data('typing-many') || 'Several users are typing...',
		errorTitle: $wrapper.data('error-title') || 'Error',
		confirmTitle: $wrapper.data('confirm-title') || 'Confirm',
		deleteConfirm: $wrapper.data('delete-confirm') || 'Are you sure?',
		yesLabel: $wrapper.data('yes-label') || 'Yes',
		noLabel: $wrapper.data('no-label') || 'No',
		profilePosts: $wrapper.data('profile-posts') || 'Posts',
		profileJoined: $wrapper.data('profile-joined') || 'Joined',
		profileView: $wrapper.data('profile-view') || 'View profile',
		profilePm: $wrapper.data('profile-pm') || 'Send private message',
		profileLiveDm: $wrapper.data('profile-live-dm') || 'Live Chat',
		profileLoading: $wrapper.data('profile-loading') || 'Loading profile...',
		fsEnter: $wrapper.data('fs-enter') || 'Enter fullscreen',
		fsExit: $wrapper.data('fs-exit') || 'Exit fullscreen',
		fsActive: $wrapper.data('fs-active') || 'Already running in fullscreen mode',
		iosFsTitle: $wrapper.data('ios-fs-title') || 'Fullscreen on iPhone',
		iosFsBody: $wrapper.data('ios-fs-body') || ''
	};

	var latestTokens = {
		post: null,
		edit: null,
		delete: null,
		react: (cfg.reactTime && cfg.reactToken) ? {
			creation_time: cfg.reactTime,
			form_token: cfg.reactToken
		} : null,
		status: (cfg.statusTime && cfg.statusToken) ? {
			creation_time: cfg.statusTime,
			form_token: cfg.statusToken
		} : null
	};

	var pollTimer = null;
	var dmListTimer = null;
	var currentTopicId = 0;
	var currentDmUserId = 0;
	var currentDmUsername = '';
	var firstMsgId = 0;
	var lastMsgId = 0;
	var isLoadingOld = false;
	var hasMoreOld = true;
	var smiliesLoaded = false;
	var profileCache = {};

	var lastTypingSentAt = 0;
	var typingStopTimer = null;

	var mentionMatches = [];
	var mentionSelectedIndex = 0;
	var mentionAnchorStart = -1;
	var mentionSearchTimer = null;
	var dmSearchTimer = null;

	var currentStatus = cfg.userStatus;
	var statusEndAt = (cfg.userStatus !== 'online' && cfg.statusRemaining > 0)
		? (Date.now() + (cfg.statusRemaining * 1000))
		: 0;
	var countdownTimer = null;

	var soundEnabled = localStorage.getItem('isaac_sb_sound') !== '0';
	var baseTitle = document.title;
	var unreadCount = 0;
	var windowFocused = true;
	var initialRoomsHtml = $('#isaac_sb_rooms_list').html() || '';

	function syncPostFormToken(postTokenObj) {
		if (!postTokenObj || !postTokenObj.form_token) {
			return;
		}
		latestTokens.post = postTokenObj;
		var $form = $('#isaac_sb_form');
		if ($form.length) {
			$form.find('input[name="creation_time"]').val(postTokenObj.creation_time);
			$form.find('input[name="form_token"]').val(postTokenObj.form_token);
		}
	}

	function updateLatestTokens(tokens) {
		if (!tokens || typeof tokens !== 'object') {
			return;
		}
		if (tokens.post && tokens.post.form_token) {
			syncPostFormToken(tokens.post);
		}
		if (tokens.edit && tokens.edit.form_token) {
			latestTokens.edit = tokens.edit;
		}
		if (tokens.delete && tokens.delete.form_token) {
			latestTokens.delete = tokens.delete;
		}
		if (tokens.react && tokens.react.form_token) {
			latestTokens.react = tokens.react;
			cfg.reactTime = tokens.react.creation_time;
			cfg.reactToken = tokens.react.form_token;
		}
		if (tokens.status && tokens.status.form_token) {
			latestTokens.status = tokens.status;
			cfg.statusTime = tokens.status.creation_time;
			cfg.statusToken = tokens.status.form_token;
		}
	}

	function isMobileViewport() {
		return window.matchMedia && window.matchMedia('(max-width: 700px)').matches;
	}

	function isTouchDevice() {
		return window.matchMedia && window.matchMedia('(hover: none)').matches;
	}

	$(window).on('focus', function() {
		windowFocused = true;
		unreadCount = 0;
		document.title = baseTitle;
	}).on('blur', function() {
		windowFocused = false;
	});

	$(document).on('visibilitychange', function() {
		if (document.hidden) {
			clearTimeout(pollTimer);
			if (dmListTimer) {
				clearInterval(dmListTimer);
				dmListTimer = null;
			}
		} else {
			windowFocused = true;
			unreadCount = 0;
			document.title = baseTitle;
			pollNewMessages();
			if (cfg.canDm && !dmListTimer) {
				loadDmConversations();
				dmListTimer = setInterval(loadDmConversations, Math.max(15000, cfg.refreshMs * 3));
			}
		}
	});


	function buildIdUrl(templateUrl, idValue) {
		var raw = String(templateUrl);
		var parts = raw.split('?');
		var path = parts[0].replace(/\/0$/, '').replace(/\/+$/, '');
		var query = parts.length > 1 ? '?' + parts.slice(1).join('?') : '';
		return path + '/' + String(idValue) + query;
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
			$btn.html('<i class="icon fa-bell fa-fw" aria-hidden="true"></i>')
				.attr('title', $btn.data('on-title'));
		} else {
			$btn.html('<i class="icon fa-bell-slash fa-fw" aria-hidden="true"></i>')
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

		var $btnDot = $('#isaac_sb_status_btn_dot');
		$btnDot.removeClass('is-online is-idle is-dnd is-invisible')
			.addClass('is-' + currentStatus);
		var $btnIcon = $btnDot.find('.icon');
		if ($btnIcon.length) {
			$btnIcon.removeClass('fa-minus-circle fa-circle-o');
			if (currentStatus === 'invisible') {
				$btnIcon.addClass('fa-circle-o');
			} else {
				$btnIcon.addClass('fa-minus-circle');
			}
		}

		$('#isaac_sb_status_btn_label').text(label);
		syncSoundButton();

		clearInterval(countdownTimer);
		updateCountdownDisplay();
		if (currentStatus !== 'online' && statusEndAt > 0) {
			countdownTimer = setInterval(updateCountdownDisplay, 1000);
		}
	}

	function renderTypingIndicator(typingUsers) {
		var $bar = $('#isaac_sb_typing_bar');
		var $text = $('#isaac_sb_typing_text');
		if (!$bar.length) {
			return;
		}

		if (!Array.isArray(typingUsers) || !typingUsers.length) {
			$bar.removeClass('is-active');
			$text.text('');
			return;
		}

		var label = '';
		if (typingUsers.length === 1) {
			label = String(cfg.typingOne).replace('%s', typingUsers[0]).replace('%1$s', typingUsers[0]);
		} else if (typingUsers.length === 2) {
			label = String(cfg.typingTwo)
				.replace('%1$s', typingUsers[0])
				.replace('%2$s', typingUsers[1]);
		} else {
			label = String(cfg.typingMany);
		}

		$text.text(label);
		$bar.addClass('is-active');
	}

	function sendTypingSignal(isTyping) {
		if (!cfg.typingUrl) {
			return;
		}
		if (isTyping) {
			var now = Date.now();
			if (now - lastTypingSentAt < 3000) {
				return;
			}
			lastTypingSentAt = now;
		} else {
			lastTypingSentAt = 0;
		}

		$.ajax({
			url: cfg.typingUrl,
			method: 'POST',
			data: {
				typing: isTyping ? 1 : 0,
				topic_id: currentTopicId,
				dm_user_id: currentDmUserId
			}
		});
	}

	function renderOnlineUsers(users, count) {
		var total = typeof count !== 'undefined' ? count : (users ? users.length : 0);
		$('#isaac_sb_online_count').text(total);

		if (!Array.isArray(users)) {
			return;
		}

		var groups = {
			admin: { label: cfg.groupAdmins, items: new Array() },
			mod: { label: cfg.groupMods, items: new Array() },
			bot: { label: cfg.groupBots, items: new Array() },
			user: { label: cfg.groupOnline, items: new Array() }
		};

		$.each(users, function(_, u) {
			if (u.role === 'admin') {
				groups.admin.items.push(u);
			} else if (u.role === 'mod') {
				groups.mod.items.push(u);
			} else if (u.role === 'bot') {
				groups.bot.items.push(u);
			} else {
				groups.user.items.push(u);
			}
		});

		var crownSvg = '<svg class="isaac-sb-role-crown" viewBox="0 0 24 24" width="14" height="14" aria-hidden="true"><path fill="currentColor" d="M2 19h20v2H2v-2zm1-11l5 4 4-7 4 7 5-4-2 9H5L3 8z"/></svg>';
		var $list = $('#isaac_sb_online_list').empty();

		$.each(['admin', 'mod', 'bot', 'user'], function(_, key) {
			var grp = groups[key];
			if (!grp.items.length) {
				return;
			}

			$('<li class="isaac-sb-group-header"></li>')
				.text(grp.label + ' - ' + grp.items.length)
				.appendTo($list);

			$.each(grp.items, function(__, u) {
				var uid = parseInt(u.id, 10) || 0;
				var $li = $('<li class="isaac-sb-online-item"></li>');
				var $avatarWrap = $('<div class="isaac-sb-online-avatar-wrap"></div>');

				if (uid > 1) {
					$avatarWrap.addClass('isaac-sb-profile-trigger')
						.attr('data-user-id', uid)
						.attr('data-user-role', u.role || 'user');
				}

				if (u.avatar) {
					$avatarWrap.html(u.avatar);
				} else {
					var fallbackIcon = (u.role === 'bot') ? 'fa-android' : 'fa-user';
					$avatarWrap.html('<div class="isaac-sb-online-avatar-fallback"><i class="icon ' + fallbackIcon + ' fa-fw" aria-hidden="true"></i></div>');
				}

				var st = u.status || 'online';
				if (st === 'online' && u.is_mobile) {
					$avatarWrap.append('<span class="isaac-sb-status-mobile" aria-hidden="true"><i class="icon fa-mobile fa-fw"></i></span>');
				} else if (st === 'dnd') {
					$avatarWrap.append('<span class="isaac-sb-status-dnd" aria-hidden="true"><i class="icon fa-minus-circle fa-fw"></i></span>');
				} else if (st === 'invisible') {
					$avatarWrap.append('<span class="isaac-sb-status-invisible" aria-hidden="true"><i class="icon fa-circle-o fa-fw"></i></span>');
				} else {
					var dotClass = 'isaac-sb-status-dot is-' + st;
					$avatarWrap.append('<span class="' + dotClass + '" aria-hidden="true"></span>');
				}
				$li.append($avatarWrap);
				var $nameSpan = $('<span class="isaac-sb-online-name"></span>').html(u.user_html);
				if (uid > 1) {
					$nameSpan.addClass('isaac-sb-profile-trigger')
						.attr('data-user-id', uid)
						.attr('data-user-role', u.role || 'user');
				}
				$li.append($nameSpan);

				if (u.role === 'admin') {
					$li.append('<span class="isaac-sb-role-badge is-admin" aria-hidden="true">' + crownSvg + '</span>');
				} else if (u.role === 'mod') {
					$li.append('<span class="isaac-sb-role-badge is-mod" aria-hidden="true"><i class="icon fa-shield fa-fw"></i></span>');
				} else if (u.role === 'bot') {
					$li.append('<span class="isaac-sb-role-badge is-bot" aria-hidden="true"><i class="icon fa-android fa-fw"></i></span>');
				}

				var $acts = $('<span class="isaac-sb-online-actions"></span>');
				if (cfg.canQuote && u.username && u.role !== 'bot') {
					$('<button type="button" class="isaac-sb-act-btn"></button>')
						.attr('title', cfg.mentionTitle)
						.html('<i class="icon fa-at fa-fw" aria-hidden="true"></i>')
						.on('click', function() {
							insertAtCursor('@' + u.username + ' ');
							$li.removeClass('is-mention-open');
							if (isMobileViewport() && $wrapper.hasClass('is-mobile-online-open')) {
								$wrapper.removeClass('is-mobile-online-open');
								scrollToBottom(true);
							}
						})
						.appendTo($acts);
				}

				if (cfg.canDm && u.can_dm && u.username) {
					$('<button type="button" class="isaac-sb-act-btn"></button>')
						.attr('title', cfg.dmTitle)
						.html('<i class="icon fa-commenting-o fa-fw" aria-hidden="true"></i>')
						.on('click', function() {
							$li.removeClass('is-mention-open');
							if (isMobileViewport() && $wrapper.hasClass('is-mobile-online-open')) {
								$wrapper.removeClass('is-mobile-online-open');
							}
							switchDmRoom(uid, u.username);
						})
						.appendTo($acts);
				}

				if ($acts.children().length) {
					$li.attr('data-has-mention', '1').append($acts);
				}

				$list.append($li);
			});
		});

		var remainingCount = total - users.length;
		if (remainingCount > 0) {
			$('<li class="isaac-sb-online-more"></li>')
				.text(String(cfg.onlineMore).replace('%d', remainingCount))
				.appendTo($list);
		}
	}

	function renderForumTopics(topics) {
		var $list = $('#isaac_sb_rooms_list');
		var selectedForumId = parseInt($('#isaac_sb_forum_select').val(), 10) || 0;

		if (selectedForumId <= 0 && initialRoomsHtml) {
			$list.removeClass('has-topics').html(initialRoomsHtml);
			$list.find('.isaac-sb-room-item').removeClass('is-active');
			if (currentDmUserId === 0 && currentTopicId === 0) {
				$list.find('.isaac-sb-room-item.is-lobby').addClass('is-active');
			}
			return;
		}

		$list.toggleClass('has-topics', selectedForumId > 0).empty();

		if (!Array.isArray(topics) || !topics.length) {
			if (selectedForumId > 0) {
				$('<li class="isaac-sb-rooms-empty"></li>').text(cfg.noTopicsLabel).appendTo($list);
			}
			return;
		}

		$.each(topics, function(_, t) {
			var tid = parseInt(t.id, 10) || 0;
			var $iconSlot = $('<span class="isaac-sb-room-icon"></span>');
			if (t.icon_url) {
				$('<img>').attr({ src: t.icon_url, alt: '' }).appendTo($iconSlot);
			}

			var $info = $('<span class="isaac-sb-room-info"></span>')
				.append($('<span class="isaac-sb-room-name"></span>').text(t.title));

			if (t.meta_html) {
				$('<span class="isaac-sb-room-meta"></span>').html(t.meta_html).appendTo($info);
			}

			var $item = $('<li class="isaac-sb-room-item"></li>')
				.attr('data-topic-id', tid)
				.attr('data-room-title', t.title)
				.attr('title', t.title)
				.append($iconSlot)
				.append($info);

			if (currentDmUserId === 0 && currentTopicId === tid) {
				$item.addClass('is-active');
			}
			$list.append($item);
		});
	}

	function switchRoom(topicId, roomTitle) {
		topicId = parseInt(topicId, 10) || 0;
		currentDmUserId = 0;
		currentDmUsername = '';
		currentTopicId = topicId;
		$('#isaac_sb_topic_id').val(topicId);
		$('#isaac_sb_dm_user_id').val(0);

		$('#isaac_sb_dm_list .isaac-sb-dm-item').removeClass('is-active');
		$('#isaac_sb_rooms_list .isaac-sb-room-item').removeClass('is-active');
		$('#isaac_sb_rooms_list .isaac-sb-room-item[data-topic-id="' + topicId + '"]').addClass('is-active');

		var $badge = $('#isaac_sb_active_room_badge');
		if (topicId > 0 && roomTitle) {
			$badge.text('/ ' + roomTitle).attr('title', roomTitle).show();
		} else {
			$badge.hide().text('').removeAttr('title');
		}

		clearTimeout(pollTimer);
		firstMsgId = 0;
		lastMsgId = 0;
		hasMoreOld = true;
		isLoadingOld = false;
		$('#isaac_sb_list').empty();
		renderTypingIndicator(new Array());
		closeMentionPopup();

		if (isMobileViewport() && $wrapper.hasClass('is-mobile-rooms-open')) {
			$wrapper.removeClass('is-mobile-rooms-open');
		}

		loadInitialMessages();
	}

	function switchDmRoom(userId, username) {
		userId = parseInt(userId, 10) || 0;
		if (!cfg.canDm || userId <= 0) {
			return;
		}
		currentTopicId = 0;
		currentDmUserId = userId;
		currentDmUsername = username || ('User #' + userId);
		$('#isaac_sb_topic_id').val(0);
		$('#isaac_sb_dm_user_id').val(userId);

		$('#isaac_sb_rooms_list .isaac-sb-room-item').removeClass('is-active');
		$('#isaac_sb_dm_list .isaac-sb-dm-item').removeClass('is-active');
		var $dmItem = $('#isaac_sb_dm_list .isaac-sb-dm-item[data-user-id="' + userId + '"]');
		if ($dmItem.length) {
			$dmItem.addClass('is-active');
			$dmItem.find('.isaac-sb-dm-unread').remove();
		}
		$('#isaac_sb_dm_search_box').hide();

		var $badge = $('#isaac_sb_active_room_badge');
		$badge.text('@ ' + currentDmUsername).attr('title', cfg.dmRoomDesc).show();

		clearTimeout(pollTimer);
		firstMsgId = 0;
		lastMsgId = 0;
		hasMoreOld = true;
		isLoadingOld = false;
		$('#isaac_sb_list').empty();
		renderTypingIndicator(new Array());
		closeMentionPopup();

		if (isMobileViewport() && $wrapper.hasClass('is-mobile-rooms-open')) {
			$wrapper.removeClass('is-mobile-rooms-open');
		}

		loadInitialMessages();
	}

	function loadDmConversations() {
		if (!cfg.canDm || !cfg.dmListUrl) {
			return;
		}
		$.getJSON(cfg.dmListUrl).done(function(res) {
			var convs = (res && Array.isArray(res.conversations)) ? res.conversations : [];
			var $dmList = $('#isaac_sb_dm_list').empty();
			$.each(convs, function(_, c) {
				var uid = parseInt(c.user_id, 10) || 0;
				var $li = $('<li class="isaac-sb-dm-item"></li>')
					.attr('data-user-id', uid)
					.attr('data-username', c.username);
				if (currentDmUserId === uid) {
					$li.addClass('is-active');
				}
				var $left = $('<span class="isaac-sb-dm-item-left"></span>');
				var $av = $('<span class="isaac-sb-dm-avatar"></span>');
				if (c.avatar) {
					$av.html(c.avatar);
				} else {
					$av.html('<i class="icon fa-user fa-fw" aria-hidden="true"></i>');
				}
				var $name = $('<span class="isaac-sb-dm-name"></span>').html(c.user_html);
				if (uid > 1) {
					$av.addClass('isaac-sb-profile-trigger').attr('data-user-id', uid);
					$name.addClass('isaac-sb-profile-trigger').attr('data-user-id', uid);
				}
				$left.append($av);
				$left.append($name);
				$li.append($left);

				if (c.unread > 0 && currentDmUserId !== uid) {
					$li.append($('<span class="isaac-sb-dm-unread"></span>').text(c.unread));
				}
				$dmList.append($li);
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

	function closeMentionPopup() {
		mentionMatches = [];
		mentionSelectedIndex = 0;
		mentionAnchorStart = -1;
		$('#isaac_sb_mention_popup').hide().empty();
	}

	function renderMentionPopup(users) {
		var $popup = $('#isaac_sb_mention_popup');
		mentionMatches = Array.isArray(users) ? users : [];
		mentionSelectedIndex = 0;
		$popup.empty();
		if (!mentionMatches.length) {
			$popup.hide();
			return;
		}
		$.each(mentionMatches, function(idx, u) {
			var $opt = $('<button type="button" class="isaac-sb-mention-opt"></button>')
				.attr('data-idx', idx);
			if (idx === 0) {
				$opt.addClass('is-selected');
			}
			var $av = $('<span class="isaac-sb-mention-opt-avatar"></span>');
			if (u.avatar) {
				$av.html(u.avatar);
			} else {
				$av.html('<i class="icon fa-user fa-fw" aria-hidden="true"></i>');
			}
			$opt.append($av);
			$opt.append($('<span></span>').html(u.user_html));
			$popup.append($opt);
		});
		$popup.show();
	}

	function applyMentionSelection(idx) {
		var user = mentionMatches[idx];
		var el = document.getElementById('isaac_sb_input');
		if (!user || !el || mentionAnchorStart < 0) {
			closeMentionPopup();
			return;
		}
		var val = el.value;
		var cursor = el.selectionStart || val.length;
		var before = val.substring(0, mentionAnchorStart);
		var after = val.substring(cursor);
		var inserted = '@' + user.username + ' ';
		el.value = before + inserted + after;
		var newPos = before.length + inserted.length;
		el.focus();
		el.setSelectionRange(newPos, newPos);
		closeMentionPopup();
		updateCharCounter();
	}

	function checkMentionTrigger() {
		if (!cfg.canQuote || !cfg.mentionSearchUrl || currentDmUserId > 0) {
			closeMentionPopup();
			return;
		}
		var el = document.getElementById('isaac_sb_input');
		if (!el) {
			return;
		}
		var val = el.value;
		var cursor = el.selectionStart || 0;
		var textBefore = val.substring(0, cursor);
		var match = textBefore.match(/(^|\s)@([\p{L}\p{N}_.-]{1,30})$/u);
		if (!match) {
			closeMentionPopup();
			return;
		}
		mentionAnchorStart = cursor - match[2].length - 1;
		var query = match[2];
		if (mentionSearchTimer) {
			clearTimeout(mentionSearchTimer);
		}
		mentionSearchTimer = setTimeout(function() {
			$.getJSON(cfg.mentionSearchUrl, { q: query }).done(function(res) {
				if (mentionAnchorStart >= 0) {
					renderMentionPopup((res && res.users) ? res.users : []);
				}
			});
		}, 150);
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

	function buildDayDivider(dayKey, dayLabel) {
		var $div = $('<li class="isaac-sb-day-divider" role="separator"></li>').attr('data-day', dayKey);
		$('<span></span>').text(dayLabel || dayKey).appendTo($div);
		return $div;
	}

	function syncDayDividers() {
		var $list = $('#isaac_sb_list');
		$list.children('.isaac-sb-day-divider').remove();

		var lastDay = '';
		$list.children('.isaac-sb-row').each(function() {
			var $row = $(this);
			var dayKey = $row.attr('data-day') || '';
			var dayLabel = $row.attr('data-day-label') || dayKey;
			if (dayKey && dayKey !== lastDay) {
				$row.before(buildDayDivider(dayKey, dayLabel));
				lastDay = dayKey;
			}
		});
	}

	function renderReactionsBar($bar, targetType, targetId, reactions) {
		$bar.empty();
		reactions = Array.isArray(reactions) ? reactions : [];

		if (!reactions.length && (!cfg.isRegistered || !allowedReactions.length)) {
			$bar.hide();
			return;
		}

		$.each(reactions, function(_, r) {
			var $pill = $('<button type="button" class="isaac-sb-react-pill"></button>')
				.attr('data-emoji', r.emoji);
			if (r.me) {
				$pill.addClass('is-me');
			}
			if (!cfg.isRegistered) {
				$pill.prop('disabled', true);
			}
			$pill.append($('<span class="isaac-sb-react-emoji"></span>').text(r.emoji));
			$pill.append($('<span class="isaac-sb-react-count"></span>').text(r.count));
			$bar.append($pill);
		});

		if (cfg.isRegistered && allowedReactions.length) {
			var $wrap = $('<div class="isaac-sb-react-add-wrap"></div>');
			var $addBtn = $('<button type="button" class="isaac-sb-react-add-btn"></button>')
				.attr('title', cfg.addReactionTitle)
				.text('+😊');
			var $picker = $('<div class="isaac-sb-react-picker" style="display:none;"></div>');

			$.each(allowedReactions, function(_, emoji) {
				var $opt = $('<button type="button" class="isaac-sb-react-opt"></button>')
					.attr('data-emoji', emoji)
					.text(emoji);
				$picker.append($opt);
			});

			$wrap.append($addBtn).append($picker);
			$bar.append($wrap);
		}

		$bar.show();
	}

	function sendReactionToggle(targetType, targetId, emoji, $bar) {
		if (!cfg.isRegistered || !cfg.reactUrl) {
			return;
		}
		var tokenObj = latestTokens.react || {
			creation_time: cfg.reactTime,
			form_token: cfg.reactToken
		};
		$.ajax({
			url: cfg.reactUrl,
			method: 'POST',
			data: {
				target_type: targetType,
				target_id: targetId,
				emoji: emoji,
				creation_time: tokenObj.creation_time,
				form_token: tokenObj.form_token
			}
		}).done(function(res) {
			if (res && res.status === 'ok') {
				if (res.react_token) {
					updateLatestTokens({ react: res.react_token });
				}
				renderReactionsBar($bar, targetType, targetId, res.reactions || []);
			}
		}).fail(handleAjaxError);
	}

	function buildMessageElement(msg) {
		var $row = $('#isaac_sb_row_tpl').clone();
		var uid = parseInt(msg.user_id, 10) || 0;
		var tid = parseInt(msg.topic_id, 10) || 0;
		var dmUid = parseInt(msg.dm_user_id, 10) || 0;

		$row.attr('id', 'isaac_sb_msg_' + msg.id)
			.attr('data-msg-id', msg.id)
			.attr('data-topic-id', tid)
			.attr('data-dm-user-id', dmUid)
			.attr('data-day', msg.day_key || '')
			.attr('data-day-label', msg.day_label || '')
			.data('msg', msg);

		var avatarHtml = msg.avatar
			? msg.avatar
			: '<div class="isaac-sb-avatar-fallback"><i class="icon fa-user fa-fw" aria-hidden="true"></i></div>';
		var $avatarSlot = $row.find('[data-slot="avatar"]').html(avatarHtml);

		var $userSlot = $row.find('[data-slot="user"]').html(msg.user_html);

		if (uid > 1) {
			$avatarSlot.addClass('isaac-sb-profile-trigger').attr('data-user-id', uid);
			$userSlot.addClass('isaac-sb-profile-trigger').attr('data-user-id', uid);
		}

		$row.find('[data-slot="date"]').text(msg.date);
		$row.find('[data-slot="message"]').html(msg.message);

		var hasAnyAction = false;

		var $mentionBtn = $row.find('[data-action="mention"]');
		if ($mentionBtn.length && msg.username && dmUid === 0) {
			hasAnyAction = true;
			$mentionBtn.show().on('click', function() {
				insertAtCursor('@' + msg.username + ' ');
			});
		}

		var $quoteBtn = $row.find('[data-action="quote"]');
		if ($quoteBtn.length && msg.username && msg.raw) {
			hasAnyAction = true;
			$quoteBtn.show().on('click', function() {
				var cleanRaw = String(msg.raw).replace(/\[quote(?:=[^\]]*)?\][\s\S]*?\[\/quote\]\s*/gi, '').trim();
				if (!cleanRaw) {
					cleanRaw = String(msg.raw).trim();
				}
				var safeUser = String(msg.username).replace(/"/g, '');
				insertAtCursor('[quote="' + safeUser + '"]' + cleanRaw + '[/quote] ');
			});
		}

		var $editBtn = $row.find('[data-action="edit"]');
		if (msg.can_edit) {
			hasAnyAction = true;
			$editBtn.show().on('click', function() {
				openInlineEdit($row);
			});
		}

		var $delBtn = $row.find('[data-action="delete"]');
		if (msg.can_delete) {
			hasAnyAction = true;
			$delBtn.show().on('click', function() {
				confirmDelete($row);
			});
		}

		if (hasAnyAction) {
			$row.attr('data-has-actions', '1');
		}

		var $reactSlot = $row.find('[data-slot="reactions"]');
		if ($reactSlot.length && dmUid === 0) {
			var targetType = (tid > 0) ? 1 : 0;
			$reactSlot.attr('data-target-type', targetType).attr('data-target-id', msg.id);
			renderReactionsBar($reactSlot, targetType, msg.id, msg.reactions || []);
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
			if (e.key === 'Enter' && !e.shiftKey) {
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
			var tokenObj = latestTokens.edit || {
				creation_time: msg.edit_creation_time,
				form_token: msg.edit_token
			};

			$.ajax({
				url: cfg.editUrl,
				method: 'POST',
				data: {
					id: msg.id,
					topic_id: parseInt(msg.topic_id, 10) || 0,
					message: updatedText,
					creation_time: tokenObj.creation_time,
					form_token: tokenObj.form_token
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
		var tokenObj = latestTokens.delete || {
			creation_time: msg.delete_creation_time,
			form_token: msg.delete_token
		};

		var $content = $('<div></div>');
		$('<p></p>').text(cfg.deleteConfirm).appendTo($content);

		var $btns = $('<div class="isaac-sb-confirm-btns"></div>').appendTo($content);
		var $yesBtn = $('<button type="button" class="button button-secondary"></button>').text(cfg.yesLabel).appendTo($btns);
		var $noBtn = $('<button type="button" class="button button-secondary"></button>').text(cfg.noLabel).appendTo($btns);

		var $alert = phpbb.alert(cfg.confirmTitle, '');
		$alert.find('.alert_text').empty().append($content);

		function closeConfirmDialog(callback) {
			$alert.find('.alert_close').trigger('click');
			if (typeof callback === 'function') {
				setTimeout(callback, 220);
			}
		}

		$noBtn.on('click', function() {
			closeConfirmDialog();
		});

		$yesBtn.on('click', function() {
			$yesBtn.prop('disabled', true);
			$.ajax({
				url: cfg.deleteUrl,
				method: 'POST',
				data: {
					id: msg.id,
					topic_id: parseInt(msg.topic_id, 10) || 0,
					creation_time: tokenObj.creation_time,
					form_token: tokenObj.form_token
				}
			}).done(function(res) {
				closeConfirmDialog();
				if (res.status === 'ok') {
					$row.fadeOut(180, function() {
						$(this).remove();
						syncDayDividers();
					});
				}
			}).fail(function(xhr) {
				closeConfirmDialog(function() {
					handleAjaxError(xhr);
				});
			});
		});
	}

	function renderBatch(messages, mode) {
		var $list = $('#isaac_sb_list');
		var addedCount = 0;

		$.each(messages, function(_, msg) {
			var msgTopicId = parseInt(msg.topic_id, 10) || 0;
			var msgDmUid = parseInt(msg.dm_user_id, 10) || 0;
			if (currentDmUserId > 0) {
				if (msgDmUid !== currentDmUserId) {
					return;
				}
			} else if (msgDmUid !== 0 || msgTopicId !== currentTopicId) {
				return;
			}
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

		if (addedCount > 0) {
			syncDayDividers();
		}

		return addedCount;
	}

	function scheduleNextPoll() {
		clearTimeout(pollTimer);
		pollTimer = setTimeout(pollNewMessages, cfg.refreshMs);
	}

	function getVisibleMessageIds() {
		var ids = [];
		$('#isaac_sb_list .isaac-sb-row').each(function() {
			var id = parseInt($(this).attr('data-msg-id'), 10);
			if (id > 0) {
				ids.push(id);
			}
		});
		return ids.slice(-60).join(',');
	}

	function loadInitialMessages() {
		var reqTopicId = currentTopicId;
		var reqDmUserId = currentDmUserId;
		var reqData = {};
		if (reqDmUserId > 0) {
			reqData.dm_user_id = reqDmUserId;
		} else {
			reqData.topic_id = reqTopicId;
		}

		$.getJSON(cfg.fetchUrl, reqData).done(function(res) {
			if (reqTopicId !== currentTopicId || reqDmUserId !== currentDmUserId) {
				return;
			}
			if (res.tokens) {
				updateLatestTokens(res.tokens);
			}
			if (res.user_status) {
				syncStatusButton(res.user_status, res.status_remaining || 0);
			}
			renderOnlineUsers(res.online_users, res.online_count);
			renderTypingIndicator(res.typing_users || new Array());
			var msgs = res.messages || new Array();
			renderBatch(msgs, 'append');
			if (!msgs.length && reqDmUserId > 0) {
				$('<li class="isaac-sb-rooms-empty"></li>').text(cfg.dmEmptyLabel).appendTo('#isaac_sb_list');
			}
			scrollToBottom(true);
		}).always(scheduleNextPoll);
	}

	function pollNewMessages() {
		clearTimeout(pollTimer);
		if (lastMsgId === 0) {
			loadInitialMessages();
			return;
		}

		var reqTopicId = currentTopicId;
		var reqDmUserId = currentDmUserId;
		var url = buildIdUrl(cfg.fetchNewUrl, lastMsgId);
		var reqData = {};
		var visIds = getVisibleMessageIds();
		if (visIds) {
			reqData.visible_ids = visIds;
		}
		if (reqDmUserId > 0) {
			reqData.dm_user_id = reqDmUserId;
		} else {
			reqData.topic_id = reqTopicId;
		}

		$.getJSON(url, reqData).done(function(res) {
			if (reqTopicId !== currentTopicId || reqDmUserId !== currentDmUserId) {
				return;
			}
			if (res.tokens) {
				updateLatestTokens(res.tokens);
			}
			if (res.user_status) {
				syncStatusButton(res.user_status, res.status_remaining || 0);
			}
			renderOnlineUsers(res.online_users, res.online_count);
			renderTypingIndicator(res.typing_users || new Array());

			if (Array.isArray(res.edited_messages) && res.edited_messages.length) {
				$.each(res.edited_messages, function(_, ed) {
					var $existing = $('#isaac_sb_msg_' + ed.id);
					if ($existing.length && !$existing.find('[data-slot="edit-box"]').is(':visible')) {
						$existing.find('[data-slot="message"]').html(ed.message);
					}
				});
			}

			if (Array.isArray(res.deleted_ids) && res.deleted_ids.length) {
				var removedAny = false;
				$.each(res.deleted_ids, function(_, delId) {
					var $existing = $('#isaac_sb_msg_' + delId);
					if ($existing.length) {
						$existing.remove();
						removedAny = true;
					}
				});
				if (removedAny) {
					syncDayDividers();
				}
			}

			if (res.visible_reactions && reqDmUserId === 0) {
				var targetType = (reqTopicId > 0) ? 1 : 0;
				$('#isaac_sb_list .isaac-sb-reactions-bar[data-target-type="' + targetType + '"]').each(function() {
					var $bar = $(this);
					if ($bar.find('.isaac-sb-react-picker:visible').length) {
						return;
					}
					var tid = parseInt($bar.attr('data-target-id'), 10) || 0;
					var list = res.visible_reactions[tid] || res.visible_reactions[String(tid)] || new Array();
					renderReactionsBar($bar, targetType, tid, list);
				});
			}


			var added = renderBatch(res.messages || new Array(), 'append');
			if (added > 0) {
				$('#isaac_sb_list .isaac-sb-rooms-empty').remove();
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

		var reqTopicId = currentTopicId;
		var reqDmUserId = currentDmUserId;
		var $box = $('#isaac_sb_scroll');
		var el = $box[0];
		var prevHeight = el.scrollHeight;
		var prevTop = el.scrollTop;
		var url = buildIdUrl(cfg.fetchOldUrl, firstMsgId);
		var reqData = (reqDmUserId > 0) ? { dm_user_id: reqDmUserId } : { topic_id: reqTopicId };

		$.getJSON(url, reqData).done(function(res) {
			if (reqTopicId !== currentTopicId || reqDmUserId !== currentDmUserId) {
				return;
			}
			var msgs = res.messages || new Array();
			if (!msgs.length) {
				hasMoreOld = false;
				return;
			}
			renderBatch(msgs, 'prepend');
			el.scrollTop = prevTop + (el.scrollHeight - prevHeight);
		}).always(function() {
			isLoadingOld = false;
			$('#isaac_sb_loader_old').hide();
		});
	}

	function initSidebarResizers() {
		var minWidth = 120;
		var maxWidth = 420;
		var defaultWidth = 200;

		var $resizer = $('#isaac_sb_resizer');
		var $sidebar = $('#isaac_sb_sidebar');
		if ($resizer.length && $sidebar.length) {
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

		var $roomsResizer = $('#isaac_sb_rooms_resizer');
		var $roomsSidebar = $('#isaac_sb_rooms_sidebar');
		if ($roomsResizer.length && $roomsSidebar.length) {
			var savedRoomsWidth = parseInt(localStorage.getItem('isaac_sb_rooms_width'), 10);
			if (savedRoomsWidth >= minWidth && savedRoomsWidth <= maxWidth) {
				$roomsSidebar.css('width', savedRoomsWidth + 'px');
			}

			$roomsResizer.on('dblclick', function() {
				$roomsSidebar.css('width', defaultWidth + 'px');
				localStorage.setItem('isaac_sb_rooms_width', String(defaultWidth));
			});

			$roomsResizer.on('mousedown', function(e) {
				e.preventDefault();
				var startX = e.clientX;
				var startWidth = $roomsSidebar.outerWidth();
				var isRtl = ($wrapper.css('direction') === 'rtl');

				$wrapper.addClass('is-resizing');

				$(document).on('mousemove.isaacSbRoomsResize', function(ev) {
					var delta = ev.clientX - startX;
					var newWidth = isRtl ? (startWidth - delta) : (startWidth + delta);
					newWidth = Math.max(minWidth, Math.min(maxWidth, newWidth));
					$roomsSidebar.css('width', newWidth + 'px');
				});

				$(document).on('mouseup.isaacSbRoomsResize', function() {
					$(document).off('.isaacSbRoomsResize');
					$wrapper.removeClass('is-resizing');
					localStorage.setItem('isaac_sb_rooms_width', String(Math.round($roomsSidebar.outerWidth())));
				});
			});
		}
	}

	function initProfileCard() {
		var $card = $('#isaac_sb_profile_card');
		if (!$card.length || !cfg.profileUrl) {
			return;
		}

		$card.appendTo('body');

		var openTimer = null;
		var closeTimer = null;
		var activeUserId = 0;

		function positionCard($trigger) {
			var rect = $trigger[0].getBoundingClientRect();
			var cardW = $card.outerWidth() || 260;
			var cardH = $card.outerHeight() || 240;
			var pad = 8;
			var isRtl = ($('html').attr('dir') === 'rtl' || $('body').hasClass('rtl'));

			var leftPos = isRtl ? (rect.left - cardW - 6) : (rect.right + 6);
			if (leftPos + cardW > window.innerWidth - pad) {
				leftPos = rect.left - cardW - 6;
			}
			if (leftPos < pad) {
				leftPos = Math.max(pad, Math.min(window.innerWidth - cardW - pad, rect.left));
			}

			var topPos = rect.top;
			if (topPos + cardH > window.innerHeight - pad) {
				topPos = Math.max(pad, window.innerHeight - cardH - pad);
			}
			if (topPos < pad) {
				topPos = pad;
			}

			$card.css({
				top: topPos + 'px',
				left: leftPos + 'px'
			});
		}

		function renderCardHtml(p) {
			var $wrap = $('<div class="isaac-sb-pc-inner"></div>');

			var $avatarBox = $('<div class="isaac-sb-pc-avatar"></div>');
			if (p.avatar) {
				$avatarBox.html(p.avatar);
			} else {
				var fallbackIcon = p.is_bot ? 'fa-android' : 'fa-user';
				$avatarBox.html('<div class="isaac-sb-pc-avatar-fallback"><i class="icon ' + fallbackIcon + ' fa-fw" aria-hidden="true"></i></div>');
			}
			$wrap.append($avatarBox);

			$wrap.append($('<div class="isaac-sb-pc-name"></div>').html(p.user_html));

			if (p.rank_title || p.rank_img) {
				var $rank = $('<div class="isaac-sb-pc-rank"></div>');
				if (p.rank_title) {
					$rank.append($('<span class="isaac-sb-pc-rank-title"></span>').text(p.rank_title));
				}
				if (p.rank_img) {
					$rank.append($('<span class="isaac-sb-pc-rank-img"></span>').html(p.rank_img));
				}
				$wrap.append($rank);
			}

			var $stats = $('<div class="isaac-sb-pc-stats"></div>');
			$('<div class="isaac-sb-pc-stat"></div>')
				.append($('<span class="isaac-sb-pc-stat-label"></span>').text(cfg.profilePosts))
				.append($('<strong class="isaac-sb-pc-stat-val"></strong>').text(p.posts))
				.appendTo($stats);
			$('<div class="isaac-sb-pc-stat"></div>')
				.append($('<span class="isaac-sb-pc-stat-label"></span>').text(cfg.profileJoined))
				.append($('<strong class="isaac-sb-pc-stat-val"></strong>').text(p.joined))
				.appendTo($stats);
			$wrap.append($stats);

			var $actions = $('<div class="isaac-sb-pc-actions"></div>');
			$('<a></a>')
				.attr('href', p.profile_url)
				.addClass('button button-secondary isaac-sb-pc-btn')
				.html('<i class="icon fa-user fa-fw" aria-hidden="true"></i> <span>' + $('<div></div>').text(cfg.profileView).html() + '</span>')
				.appendTo($actions);

			if (p.pm_url) {
				$('<a></a>')
					.attr('href', p.pm_url)
					.addClass('button button-secondary isaac-sb-pc-btn')
					.html('<i class="icon fa-envelope fa-fw" aria-hidden="true"></i> <span>' + $('<div></div>').text(cfg.profilePm).html() + '</span>')
					.appendTo($actions);
			}

			if (cfg.canDm && p.can_live_dm) {
				$('<button type="button" class="button button-secondary isaac-sb-pc-btn"></button>')
					.html('<i class="icon fa-commenting-o fa-fw" aria-hidden="true"></i> <span>' + $('<div></div>').text(cfg.profileLiveDm).html() + '</span>')
					.on('click', function() {
						hideCard();
						switchDmRoom(p.id, p.username);
					})
					.appendTo($actions);
			}

			$wrap.append($actions);

			return $wrap;
		}

		function hideCard() {
			clearTimeout(openTimer);
			clearTimeout(closeTimer);
			activeUserId = 0;
			$card.hide().attr('aria-hidden', 'true');
		}

		function showCardForTrigger($trigger) {
			var uid = parseInt($trigger.attr('data-user-id'), 10) || 0;
			if (uid <= 1) {
				return;
			}
			activeUserId = uid;

			if (profileCache[uid]) {
				$card.empty().append(renderCardHtml(profileCache[uid])).show().attr('aria-hidden', 'false');
				positionCard($trigger);
				return;
			}

			$card.html('<div class="isaac-sb-pc-loading"><i class="icon fa-spinner fa-spin fa-fw" aria-hidden="true"></i> ' + $('<div></div>').text(cfg.profileLoading).html() + '</div>')
				.show()
				.attr('aria-hidden', 'false');
			positionCard($trigger);

			var url = buildIdUrl(cfg.profileUrl, uid);
			$.getJSON(url).done(function(res) {
				if (res.status === 'ok' && res.profile) {
					profileCache[uid] = res.profile;
					if (activeUserId === uid && $card.is(':visible')) {
						$card.empty().append(renderCardHtml(res.profile));
						positionCard($trigger);
					}
				}
			}).fail(function() {
				if (activeUserId === uid) {
					hideCard();
				}
			});
		}

		$(document).on('mouseenter', '#isaac_sb_wrapper .isaac-sb-profile-trigger', function() {
			if (isTouchDevice()) {
				return;
			}
			var $trigger = $(this);
			clearTimeout(closeTimer);
			clearTimeout(openTimer);
			openTimer = setTimeout(function() {
				showCardForTrigger($trigger);
			}, 260);
		}).on('mouseleave', '#isaac_sb_wrapper .isaac-sb-profile-trigger', function() {
			if (isTouchDevice()) {
				return;
			}
			clearTimeout(openTimer);
			closeTimer = setTimeout(hideCard, 220);
		});

		$card.on('mouseenter', function() {
			if (!isTouchDevice()) {
				clearTimeout(closeTimer);
			}
		}).on('mouseleave', function() {
			if (!isTouchDevice()) {
				closeTimer = setTimeout(hideCard, 220);
			}
		});

		$(document).on('click', '#isaac_sb_wrapper .isaac-sb-profile-trigger', function(e) {
			if (!isTouchDevice()) {
				return;
			}
			e.preventDefault();
			e.stopPropagation();
			var $trigger = $(this);
			var uid = parseInt($trigger.attr('data-user-id'), 10) || 0;
			if ($card.is(':visible') && activeUserId === uid) {
				hideCard();
			} else {
				showCardForTrigger($trigger);
			}
		});

		$(document).on('click.isaacSbProfile', function(e) {
			if (!$(e.target).closest('#isaac_sb_profile_card, #isaac_sb_wrapper .isaac-sb-profile-trigger').length) {
				hideCard();
			}
		});

		$(window).on('resize.isaacSbProfile scroll.isaacSbProfile', function() {
			if ($card.is(':visible')) {
				hideCard();
			}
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
			var wrapRect = $wrapper[0].getBoundingClientRect();
			var menuWidth = $menu.outerWidth() || 145;
			var menuHeight = $menu.outerHeight() || 210;

			var minLeft = Math.max(4, wrapRect.left + 4);
			var maxLeft = Math.min(window.innerWidth - menuWidth - 4, wrapRect.right - menuWidth - 4);
			var leftPos = rect.left;
			if (leftPos > maxLeft) {
				leftPos = Math.max(minLeft, maxLeft);
			}
			if (leftPos < minLeft) {
				leftPos = minLeft;
			}

			var minTop = Math.max(4, wrapRect.top + 4);
			var maxTop = Math.min(window.innerHeight - menuHeight - 4, wrapRect.bottom - menuHeight - 4);
			var topPos = rect.top - menuHeight - 4;
			if (topPos < minTop) {
				topPos = Math.min(maxTop, rect.bottom + 4);
			}
			if (topPos < minTop) {
				topPos = minTop;
			}

			$menu.css({
				top: topPos + 'px',
				left: leftPos + 'px'
			});

			var isRtl = ($('html').attr('dir') === 'rtl' || $('body').hasClass('rtl'));
			var subWidth = 115;
			var subHeight = 195;

			$menu.find('.isaac-sb-status-submenu').each(function() {
				var $sub = $(this);
				var $item = $sub.closest('.isaac-sb-status-item');
				var itemRect = $item[0].getBoundingClientRect();

				$sub.removeClass('open-opposite open-upwards');

				if (isRtl) {
					if ((leftPos + menuWidth + subWidth) > (wrapRect.right - 4)) {
						$sub.addClass('open-opposite');
					}
				} else {
					if ((leftPos - subWidth) < (wrapRect.left + 4)) {
						$sub.addClass('open-opposite');
					}
				}

				if ((itemRect.top + subHeight) > (wrapRect.bottom - 4)) {
					$sub.addClass('open-upwards');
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
				positionStatusMenu();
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

			var tokenObj = latestTokens.status || {
				creation_time: cfg.statusTime,
				form_token: cfg.statusToken
			};

			$.ajax({
				url: cfg.statusUrl,
				method: 'POST',
				data: {
					status: newStatus,
					duration: duration,
					creation_time: tokenObj.creation_time,
					form_token: tokenObj.form_token
				}
			}).done(function(res) {
				if (res.status === 'ok') {
					if (res.status_time && res.status_token) {
						updateLatestTokens({
							status: {
								creation_time: res.status_time,
								form_token: res.status_token
							}
						});
					}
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

	function initFullscreenButton() {
		var $btn = $('#isaac_sb_fullscreen_btn');
		if (!$btn.length) {
			return;
		}

		var isStandalone = (window.matchMedia && window.matchMedia('(display-mode: standalone)').matches)
			|| window.navigator.standalone === true;

		function isFullscreenActive() {
			return Boolean(
				isStandalone
				|| document.fullscreenElement
				|| document.webkitFullscreenElement
				|| document.mozFullScreenElement
				|| document.msFullscreenElement
			);
		}

		function syncFullscreenBtn() {
			var $icon = $btn.find('.icon');
			if (isFullscreenActive()) {
				$icon.removeClass('fa-arrows-alt').addClass('fa-compress');
				$btn.attr('title', isStandalone ? cfg.fsActive : cfg.fsExit)
					.addClass('is-fullscreen-active');
			} else {
				$icon.removeClass('fa-compress').addClass('fa-arrows-alt');
				$btn.attr('title', cfg.fsEnter)
					.removeClass('is-fullscreen-active');
			}
		}

		function showIosGuide() {
			if (!cfg.iosFsBody) {
				return;
			}
			var $alert = phpbb.alert(cfg.iosFsTitle, '');
			$alert.find('.alert_text').html('<div class="isaac-sb-ios-guide">' + cfg.iosFsBody + '</div>');
		}

		syncFullscreenBtn();

		$btn.on('click', function() {
			if (isStandalone) {
				return;
			}

			var docEl = document.documentElement;
			var requestFull = docEl.requestFullscreen
				|| docEl.webkitRequestFullscreen
				|| docEl.mozRequestFullScreen
				|| docEl.msRequestFullscreen;
			var exitFull = document.exitFullscreen
				|| document.webkitExitFullscreen
				|| document.mozCancelFullScreen
				|| document.msExitFullscreen;

			if (!isFullscreenActive()) {
				if (requestFull) {
					try {
						var promise = requestFull.call(docEl);
						if (promise && typeof promise.catch === 'function') {
							promise.catch(showIosGuide);
						}
					} catch (e) {
						showIosGuide();
					}
				} else {
					showIosGuide();
				}
			} else if (exitFull) {
				try {
					exitFull.call(document);
				} catch (e) {}
			}
		});

		$(document).on('fullscreenchange webkitfullscreenchange mozfullscreenchange MSFullscreenChange', syncFullscreenBtn);
	}

	$(document).ready(function() {
		if (!isMobileViewport()) {
			if (localStorage.getItem('isaac_sb_hide_sidebar') === '1') {
				$wrapper.addClass('is-sidebar-hidden');
			}
			if (localStorage.getItem('isaac_sb_hide_rooms') === '1') {
				$wrapper.addClass('is-rooms-hidden');
			}
		}

		initFullscreenButton();
		initStatusMenu();
		initProfileCard();
		initSidebarResizers();
		syncSoundButton();
		updateCharCounter();
		loadInitialMessages();

		if (cfg.canDm) {
			loadDmConversations();
			dmListTimer = setInterval(loadDmConversations, Math.max(15000, cfg.refreshMs * 3));

			$('#isaac_sb_dm_new_btn').on('click', function(e) {
				e.stopPropagation();
				var $box = $('#isaac_sb_dm_search_box');
				$box.toggle();
				if ($box.is(':visible')) {
					$('#isaac_sb_dm_search_input').val('').focus();
					$('#isaac_sb_dm_search_results').empty().hide();
				}
			});

			$('#isaac_sb_dm_search_input').on('input', function() {
				var q = $.trim($(this).val());
				var $resBox = $('#isaac_sb_dm_search_results');
				if (dmSearchTimer) {
					clearTimeout(dmSearchTimer);
				}
				if (!q) {
					$resBox.empty().hide();
					return;
				}
				dmSearchTimer = setTimeout(function() {
					$.getJSON(cfg.mentionSearchUrl, { q: q, dm: 1 }).done(function(res) {
						var users = (res && Array.isArray(res.users)) ? res.users : [];
						$resBox.empty();
						if (!users.length) {
							$resBox.hide();
							return;
						}
						$.each(users, function(_, u) {
							var $opt = $('<button type="button" class="isaac-sb-dm-search-item"></button>')
								.attr('data-user-id', u.id)
								.attr('data-username', u.username);
							var $av = $('<span class="isaac-sb-dm-avatar"></span>');
							if (u.avatar) {
								$av.html(u.avatar);
							} else {
								$av.html('<i class="icon fa-user fa-fw" aria-hidden="true"></i>');
							}
							$opt.append($av);
							$opt.append($('<span></span>').html(u.user_html));
							$resBox.append($opt);
						});
						$resBox.show();
					});
				}, 180);
			});

			$(document).on('click', '#isaac_sb_dm_search_results .isaac-sb-dm-search-item', function() {
				var uid = parseInt($(this).attr('data-user-id'), 10) || 0;
				var uname = $(this).attr('data-username');
				$('#isaac_sb_dm_search_box').hide();
				switchDmRoom(uid, uname);
			});

			$(document).on('click', '#isaac_sb_dm_list .isaac-sb-dm-item', function() {
				var uid = parseInt($(this).attr('data-user-id'), 10) || 0;
				var uname = $(this).attr('data-username');
				switchDmRoom(uid, uname);
			});
		}

		$('#isaac_sb_forum_select').on('change', function() {
			var forumId = parseInt($(this).val(), 10) || 0;
			if (forumId <= 0) {
				renderForumTopics(new Array());
				if (currentDmUserId !== 0 || currentTopicId !== 0) {
					switchRoom(0, cfg.lobbyLabel);
				}
				return;
			}

			var url = buildIdUrl(cfg.fetchTopicsUrl, forumId);
			$.getJSON(url).done(function(res) {
				renderForumTopics(res.topics || new Array());
			}).fail(handleAjaxError);
		});

		$(document).on('click', '#isaac_sb_rooms_list .isaac-sb-room-item', function(e) {
			if ($(e.target).closest('a').length) {
				return;
			}
			var $item = $(this);
			var topicId = parseInt($item.attr('data-topic-id'), 10) || 0;
			var roomTitle = $item.attr('data-room-title') || cfg.lobbyLabel;
			switchRoom(topicId, roomTitle);
		});

		$(document).on('click', '#isaac_sb_list .isaac-sb-react-add-btn', function(e) {
			e.stopPropagation();
			var $picker = $(this).siblings('.isaac-sb-react-picker');
			$('#isaac_sb_list .isaac-sb-react-picker').not($picker).hide();
			if ($picker.is(':visible')) {
				$picker.hide();
			} else {
				$picker.css('display', 'flex');
			}
		});

		$(document).on('click', '#isaac_sb_list .isaac-sb-react-opt', function(e) {
			e.stopPropagation();
			var emoji = $(this).attr('data-emoji');
			var $bar = $(this).closest('.isaac-sb-reactions-bar');
			var targetType = parseInt($bar.attr('data-target-type'), 10) || 0;
			var targetId = parseInt($bar.attr('data-target-id'), 10) || 0;
			$(this).closest('.isaac-sb-react-picker').hide();
			sendReactionToggle(targetType, targetId, emoji, $bar);
		});

		$(document).on('click', '#isaac_sb_list .isaac-sb-react-pill', function(e) {
			e.stopPropagation();
			if ($(this).prop('disabled')) {
				return;
			}
			var emoji = $(this).attr('data-emoji');
			var $bar = $(this).closest('.isaac-sb-reactions-bar');
			var targetType = parseInt($bar.attr('data-target-type'), 10) || 0;
			var targetId = parseInt($bar.attr('data-target-id'), 10) || 0;
			sendReactionToggle(targetType, targetId, emoji, $bar);
		});

		$('#isaac_sb_toggle_rooms_btn').on('click', function() {
			if (isMobileViewport()) {
				$wrapper.removeClass('is-rooms-hidden is-mobile-online-open');
				$wrapper.toggleClass('is-mobile-rooms-open');
				if (!$wrapper.hasClass('is-mobile-rooms-open')) {
					scrollToBottom(true);
				}
			} else {
				$wrapper.removeClass('is-mobile-rooms-open');
				$wrapper.toggleClass('is-rooms-hidden');
				localStorage.setItem('isaac_sb_hide_rooms', $wrapper.hasClass('is-rooms-hidden') ? '1' : '0');
			}
		});

		$('#isaac_sb_toggle_online_btn').on('click', function() {
			if (isMobileViewport()) {
				$wrapper.removeClass('is-sidebar-hidden is-mobile-rooms-open');
				$wrapper.toggleClass('is-mobile-online-open');
				if (!$wrapper.hasClass('is-mobile-online-open')) {
					scrollToBottom(true);
				}
			} else {
				$wrapper.removeClass('is-mobile-online-open');
				$wrapper.toggleClass('is-sidebar-hidden');
				localStorage.setItem('isaac_sb_hide_sidebar', $wrapper.hasClass('is-sidebar-hidden') ? '1' : '0');
			}
		});

		$(document).on('click', '#isaac_sb_list .isaac-sb-row', function(e) {
			if (!isTouchDevice()) {
				return;
			}
			if ($(e.target).closest('a, button, textarea, input, .isaac-sb-inline-edit, .isaac-sb-profile-trigger, .isaac-sb-reactions-bar').length) {
				return;
			}
			var $row = $(this);
			if (!$row.attr('data-has-actions')) {
				$('#isaac_sb_list .isaac-sb-row.is-actions-open').removeClass('is-actions-open');
				return;
			}
			var wasOpen = $row.hasClass('is-actions-open');
			$('#isaac_sb_list .isaac-sb-row.is-actions-open').removeClass('is-actions-open');
			if (!wasOpen) {
				$row.addClass('is-actions-open');
			}
		});

		$(document).on('click', '#isaac_sb_online_list .isaac-sb-online-item', function(e) {
			if (!isTouchDevice()) {
				return;
			}
			if ($(e.target).closest('a, button, .isaac-sb-profile-trigger').length) {
				return;
			}
			var $item = $(this);
			if (!$item.attr('data-has-mention')) {
				$('#isaac_sb_online_list .isaac-sb-online-item.is-mention-open').removeClass('is-mention-open');
				return;
			}
			var wasOpen = $item.hasClass('is-mention-open');
			$('#isaac_sb_online_list .isaac-sb-online-item.is-mention-open').removeClass('is-mention-open');
			if (!wasOpen) {
				$item.addClass('is-mention-open');
			}
		});

		$(document).on('click', function(e) {
			if (!$(e.target).closest('#isaac_sb_list .isaac-sb-row').length) {
				$('#isaac_sb_list .isaac-sb-row.is-actions-open').removeClass('is-actions-open');
			}
			if (!$(e.target).closest('#isaac_sb_online_list .isaac-sb-online-item').length) {
				$('#isaac_sb_online_list .isaac-sb-online-item.is-mention-open').removeClass('is-mention-open');
			}
			if (!$(e.target).closest('#isaac_sb_list .isaac-sb-react-add-wrap').length) {
				$('#isaac_sb_list .isaac-sb-react-picker').hide();
			}
		});

		$(document).on('mousedown', '#isaac_sb_mention_popup .isaac-sb-mention-opt', function(e) {
			e.preventDefault();
			var idx = parseInt($(this).attr('data-idx'), 10) || 0;
			applyMentionSelection(idx);
		});

		$('#isaac_sb_input').on('input keyup', function() {
			updateCharCounter();
			checkMentionTrigger();
			var val = $.trim($(this).val());
			clearTimeout(typingStopTimer);
			if (val.length > 0) {
				sendTypingSignal(true);
				typingStopTimer = setTimeout(function() {
					sendTypingSignal(false);
				}, 4000);
			} else {
				sendTypingSignal(false);
			}
		}).on('keydown', function(e) {
			var $popup = $('#isaac_sb_mention_popup');
			if ($popup.is(':visible') && mentionMatches.length) {
				if (e.key === 'ArrowDown') {
					e.preventDefault();
					mentionSelectedIndex = (mentionSelectedIndex + 1) % mentionMatches.length;
					$popup.find('.isaac-sb-mention-opt').removeClass('is-selected').eq(mentionSelectedIndex).addClass('is-selected');
					return;
				}
				if (e.key === 'ArrowUp') {
					e.preventDefault();
					mentionSelectedIndex = (mentionSelectedIndex - 1 + mentionMatches.length) % mentionMatches.length;
					$popup.find('.isaac-sb-mention-opt').removeClass('is-selected').eq(mentionSelectedIndex).addClass('is-selected');
					return;
				}
				if (e.key === 'Enter' || e.key === 'Tab') {
					e.preventDefault();
					applyMentionSelection(mentionSelectedIndex);
					return;
				}
				if (e.key === 'Escape') {
					e.preventDefault();
					closeMentionPopup();
					return;
				}
			}
		}).on('blur', function() {
			clearTimeout(typingStopTimer);
			sendTypingSignal(false);
			setTimeout(closeMentionPopup, 150);
		});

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

			clearTimeout(typingStopTimer);
			closeMentionPopup();
			lastTypingSentAt = 0;

			if (isMobileViewport()) {
				$wrapper.removeClass('is-mobile-online-open is-mobile-rooms-open');
			}

			var $btn = $('#isaac_sb_submit').prop('disabled', true);
			clearTimeout(pollTimer);

			$.ajax({
				url: cfg.sendUrl,
				method: 'POST',
				data: $form.serialize()
			}).done(function(res) {
				if (res.post_token) {
					syncPostFormToken(res.post_token);
				}
				if (res.status === 'ok') {
					$input.val('');
					updateCharCounter();
					if (res.needs_approval && res.approval_message) {
						phpbb.alert(cfg.confirmTitle, res.approval_message);
					}
					pollNewMessages();
					if (currentDmUserId > 0) {
						loadDmConversations();
					}
				}
			}).fail(function(xhr) {
				handleAjaxError(xhr);
				scheduleNextPoll();
			}).always(function() {
				$btn.prop('disabled', false);
				$input.focus();
			});
		});

		$(window).on('beforeunload', function() {
			clearTimeout(pollTimer);
			if (dmListTimer) {
				clearInterval(dmListTimer);
			}
			clearInterval(countdownTimer);
		});
	});
})(jQuery);
