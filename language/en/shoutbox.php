<?php
/**
 *
 * Isaac Shoutbox extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2026 Isaac Mor
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

if (!defined('IN_PHPBB'))
{
	exit;
}

if (empty($lang) || !is_array($lang))
{
	$lang = array();
}

$lang = array_merge($lang, array(
	'ISAAC_SB_TITLE'                  => 'Shoutbox',
	'ISAAC_SB_PLACEHOLDER'            => 'Write a message...',
	'ISAAC_SB_GUEST_NOTICE'           => 'Welcome to the live chat! Log in or register to join the conversation in real time.',
	'ISAAC_SB_NO_PERMISSION'          => 'You do not have permission to perform this action.',
	'ISAAC_SB_AJAX_ONLY'              => 'This endpoint only accepts AJAX requests.',
	'ISAAC_SB_EMPTY_MESSAGE'          => 'Please enter a message before sending.',
	'ISAAC_SB_TOO_LONG'               => 'Your message is too long (maximum %d characters).',
	'ISAAC_SB_FLOOD_ERROR'            => 'Please wait %d seconds before sending another message.',
	'ISAAC_SB_ERROR_TITLE'            => 'Shoutbox Error',
	'ISAAC_SB_CONFIRM_TITLE'          => 'Confirm action',
	'ISAAC_SB_MISSING_ID'             => 'Message ID is missing.',
	'ISAAC_SB_NOT_FOUND'              => 'The requested message could not be found.',
	'ISAAC_SB_DELETE_CONFIRM'         => 'Are you sure you want to delete this message?',
	'ISAAC_SB_EDIT'                   => 'Edit',
	'ISAAC_SB_SAVE'                   => 'Save',
	'ISAAC_SB_CANCEL'                 => 'Cancel',
	'ISAAC_SB_DELETE'                 => 'Delete',
	'ISAAC_SB_MENTION'                => 'Mention user',
	'ISAAC_SB_QUOTE'                  => 'Quote message',
	'ISAAC_SB_BBCODE_BOLD'            => 'Bold',
	'ISAAC_SB_BBCODE_ITALIC'          => 'Italic',
	'ISAAC_SB_BBCODE_UNDERLINE'       => 'Underline',
	'ISAAC_SB_BBCODE_URL'             => 'URL',
	'ISAAC_SB_SMILIES'                => 'Smilies',
	'ISAAC_SB_TOGGLE_ROOMS'           => 'Toggle rooms list',
	'ISAAC_SB_TOGGLE_ONLINE'          => 'Toggle online users list',
	'ISAAC_SB_LOBBY'                  => 'Lobby',
	'ISAAC_SB_LOBBY_DESC'             => 'Board index · Main live chat',
	'ISAAC_SB_SELECT_FORUM'           => 'Select a forum...',
	'ISAAC_SB_NO_TOPICS'              => 'No topics found in this forum.',
	'ISAAC_SB_TOPIC_NOT_FOUND'        => 'The selected topic room could not be found.',
	'ISAAC_SB_SOUND_ON'               => 'Sound alerts on (click to mute)',
	'ISAAC_SB_SOUND_OFF'              => 'Sound alerts muted (click to unmute)',
	'ISAAC_SB_FULL_PAGE'              => 'Open full-page shoutbox',
	'ISAAC_SB_MOBILE_PAGE'            => 'Open mobile shoutbox',
	'ISAAC_SB_FULLSCREEN_ENTER'       => 'Enter fullscreen',
	'ISAAC_SB_FULLSCREEN_EXIT'        => 'Exit fullscreen',
	'ISAAC_SB_FULLSCREEN_ACTIVE'      => 'Already running in fullscreen mode',
	'ISAAC_SB_IOS_FS_TITLE'           => 'Fullscreen on iPhone',
	'ISAAC_SB_IOS_FS_BODY'            => 'iOS Safari blocks browser fullscreen. To enable fullscreen:<br />1. Tap the <strong>Share</strong> button at the bottom of your browser.<br />2. Select <strong>“Add to Home Screen”</strong>.<br />3. Open the new icon from your home screen.',
	'ISAAC_SB_BACK_TO_FORUM'          => 'Back to board index',
	'ISAAC_SB_ONLINE_LABEL'           => 'Online in chat',
	'ISAAC_SB_ONLINE_MORE'            => '+%d more...',
	'ISAAC_SB_GROUP_ADMINS'           => 'Administrators',
	'ISAAC_SB_GROUP_MODS'             => 'Global moderators',
	'ISAAC_SB_GROUP_BOTS'             => 'Bots',
	'ISAAC_SB_GROUP_ONLINE'           => 'Online',
	'ISAAC_SB_STATUS_ONLINE'          => 'Online',
	'ISAAC_SB_STATUS_IDLE'            => 'Idle',
	'ISAAC_SB_STATUS_DND'             => 'Do Not Disturb',
	'ISAAC_SB_STATUS_DND_DESC'        => 'You will not receive sound notifications',
	'ISAAC_SB_STATUS_INVISIBLE'       => 'Invisible',
	'ISAAC_SB_STATUS_INVISIBLE_DESC'  => 'You will not appear visible to others',
	'ISAAC_SB_DURATION_15M'           => 'For 15 minutes',
	'ISAAC_SB_DURATION_1H'            => 'For 1 hour',
	'ISAAC_SB_DURATION_8H'            => 'For 8 hours',
	'ISAAC_SB_DURATION_24H'           => 'For 24 hours',
	'ISAAC_SB_DURATION_3D'            => 'For 3 days',
	'ISAAC_SB_DURATION_FOREVER'       => 'Forever',
	'ISAAC_SB_TYPING_ONE'             => '%s is typing...',
	'ISAAC_SB_TYPING_TWO'             => '%1$s and %2$s are typing...',
	'ISAAC_SB_TYPING_MANY'            => 'Several users are typing...',
	'ISAAC_SB_USER_DATEFORMAT'        => 'Shoutbox date format',
	'ISAAC_SB_USER_DATEFORMAT_EXP'    => 'Choose a custom date format specifically for the shoutbox.',
	'ISAAC_SB_PROFILE_POSTS'          => 'Posts',
	'ISAAC_SB_PROFILE_JOINED'         => 'Joined',
	'ISAAC_SB_PROFILE_VIEW'           => 'View profile',
	'ISAAC_SB_PROFILE_PM'             => 'Send private message',
	'ISAAC_SB_PROFILE_LIVE_DM'        => 'Live Chat',
	'ISAAC_SB_PROFILE_LOADING'        => 'Loading profile...',
	'ISAAC_SB_ADD_REACTION'           => 'Add reaction',
	'ISAAC_SB_INVALID_REACTION'       => 'Invalid reaction emoji.',
	'ISAAC_SB_DM_HEADER'              => 'Direct Messages',
	'ISAAC_SB_DM_NEW'                 => 'New Direct Message',
	'ISAAC_SB_DM_SEARCH_PLACEHOLDER'  => 'Search user to chat...',
	'ISAAC_SB_DM_ROOM_DESC'           => 'Private conversation · Synced with phpBB PMs',
	'ISAAC_SB_DM_SUBJECT'             => 'Shoutbox Live Chat',
	'ISAAC_SB_DM_EMPTY'               => 'No messages in this conversation yet. Say hi!',
	'ISAAC_SB_NOTIFICATION_MENTION'   => 'Someone mentions you in the Shoutbox',
	'ISAAC_SB_NOTIFY_MENTION_LOBBY'   => '%s mentioned you in the Shoutbox',
	'ISAAC_SB_NOTIFY_MENTION_TOPIC'   => '%1$s mentioned you in "%2$s"',
));
