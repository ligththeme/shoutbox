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
	$lang = [];
}

$lang = array_merge($lang, [
	'ISAAC_SB_TITLE'                  => 'Shoutbox',
	'ISAAC_SB_PLACEHOLDER'            => 'Write a message...',
	'ISAAC_SB_GUEST_NOTICE'           => 'Welcome to the live chat! Log in or register to join the conversation in real time.',
	'ISAAC_SB_NO_PERMISSION'          => 'You do not have permission to perform this action.',
	'ISAAC_SB_AJAX_ONLY'              => 'This endpoint only accepts AJAX requests.',
	'ISAAC_SB_EMPTY_MESSAGE'          => 'Please enter a message before sending.',
	'ISAAC_SB_TOO_LONG'               => 'Your message is too long (maximum %d characters).',
	'ISAAC_SB_FLOOD_ERROR'            => 'Please wait %d seconds before sending another message.',
	'ISAAC_SB_ERROR_TITLE'            => 'Shoutbox Error',
	'ISAAC_SB_CONFIRM_TITLE'          => 'Confirm Action',
	'ISAAC_SB_MISSING_ID'             => 'Message ID is missing.',
	'ISAAC_SB_NOT_FOUND'              => 'The requested message could not be found.',
	'ISAAC_SB_DELETE_CONFIRM'         => 'Are you sure you want to delete this message?',
	'ISAAC_SB_EDIT'                   => 'Edit',
	'ISAAC_SB_SAVE'                   => 'Save',
	'ISAAC_SB_CANCEL'                 => 'Cancel',
	'ISAAC_SB_DELETE'                 => 'Delete',
	'ISAAC_SB_MENTION'                => 'Mention user',
	'ISAAC_SB_SMILIES'                => 'Smilies',
	'ISAAC_SB_TOGGLE_ONLINE'          => 'Toggle online users list',
	'ISAAC_SB_SOUND_ON'               => 'Sound alerts enabled (click to mute)',
	'ISAAC_SB_SOUND_OFF'              => 'Sound alerts muted (click to unmute)',
	'ISAAC_SB_FULL_PAGE'              => 'Open full-page shoutbox',
	'ISAAC_SB_POPUP'                  => 'Open in popup window',
	'ISAAC_SB_ONLINE_LABEL'           => 'Online in chat',
	'ISAAC_SB_GROUP_ADMINS'           => 'Administrators',
	'ISAAC_SB_GROUP_MODS'             => 'Global moderators',
	'ISAAC_SB_GROUP_ONLINE'           => 'Online',
	'ISAAC_SB_STATUS_ONLINE'          => 'Online',
	'ISAAC_SB_STATUS_IDLE'            => 'Idle',
	'ISAAC_SB_STATUS_DND'             => 'Do Not Disturb',
	'ISAAC_SB_STATUS_DND_DESC'        => 'You will not receive sound notifications',
	'ISAAC_SB_STATUS_INVISIBLE'       => 'Invisible',
	'ISAAC_SB_STATUS_INVISIBLE_DESC'  => 'You won\'t appear visible to others',
	'ISAAC_SB_DURATION_15M'           => 'For 15 Minutes',
	'ISAAC_SB_DURATION_1H'            => 'For 1 Hour',
	'ISAAC_SB_DURATION_8H'            => 'For 8 Hours',
	'ISAAC_SB_DURATION_24H'           => 'For 24 Hours',
	'ISAAC_SB_DURATION_3D'            => 'For 3 Days',
	'ISAAC_SB_DURATION_FOREVER'       => 'Forever',
	'ISAAC_SB_USER_DATEFORMAT'        => 'Shoutbox date format',
	'ISAAC_SB_USER_DATEFORMAT_EXP'    => 'Choose a custom date format specifically for the shoutbox.',
]);
