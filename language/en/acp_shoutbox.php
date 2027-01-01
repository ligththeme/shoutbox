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
	'ACP_ISAAC_SB_SETTINGS'              => 'Shoutbox Settings',
	'ACP_ISAAC_SB_SETTINGS_EXPLAIN'      => 'Configure display options, refresh rate, anti-flood protection, emoji reactions, and message pruning for the shoutbox.',

	'ACP_ISAAC_SB_DISPLAY_SECTION'       => 'Display & Refresh Settings',
	'ACP_ISAAC_SB_POSITION'              => 'Shoutbox position on index',
	'ACP_ISAAC_SB_POSITION_EXPLAIN'      => 'Select where the shoutbox appears on the board index page.',
	'ACP_ISAAC_SB_POS_TOP'               => 'Top (above forum list)',
	'ACP_ISAAC_SB_POS_BOTTOM'            => 'Bottom (below forum list)',
	'ACP_ISAAC_SB_POS_HIDDEN'            => 'Hidden (do not display on index)',
	'ACP_ISAAC_SB_HEIGHT'                => 'Messages area height (px)',
	'ACP_ISAAC_SB_HEIGHT_EXPLAIN'        => 'Height of the scrollable chat window in pixels (350–850, default: 400).',
	'ACP_ISAAC_SB_REFRESH'               => 'Auto-refresh interval (seconds)',
	'ACP_ISAAC_SB_REFRESH_EXPLAIN'       => 'How often the client checks for new messages (2–60 seconds, default: 5).',
	'ACP_ISAAC_SB_ONLINE_LIMIT'          => 'Maximum displayed online users',
	'ACP_ISAAC_SB_ONLINE_LIMIT_EXPLAIN'  => 'Maximum number of users rendered in the online sidebar (20–500, default: 100). The header counter still displays the full total.',
	'ACP_ISAAC_SB_DATEFORMAT'            => 'Default date format',
	'ACP_ISAAC_SB_DATEFORMAT_EXPLAIN'    => 'Default date and time format displayed next to shoutbox messages.',
	'ACP_ISAAC_SB_REACTIONS'             => 'Allowed emoji reactions',
	'ACP_ISAAC_SB_REACTIONS_EXPLAIN'     => 'Space-separated list of Unicode emojis users can click to react under messages and topic posts (up to 24 emojis). Leave empty to disable reactions.',

	'ACP_ISAAC_SB_SECURITY_SECTION'      => 'Anti-Flood & Limits',
	'ACP_ISAAC_SB_FLOOD_INTERVAL'        => 'Flood interval (seconds)',
	'ACP_ISAAC_SB_FLOOD_INTERVAL_EXPLAIN'=> 'Minimum delay required between consecutive messages from the same user (0 to disable).',
	'ACP_ISAAC_SB_MAX_LENGTH'            => 'Maximum message length',
	'ACP_ISAAC_SB_MAX_LENGTH_EXPLAIN'    => 'Maximum number of characters allowed per message (50–5000, default: 500).',

	'ACP_ISAAC_SB_PRUNE_SECTION'         => 'Automatic & Manual Pruning',
	'ACP_ISAAC_SB_PRUNE_ENABLE'          => 'Enable automatic pruning',
	'ACP_ISAAC_SB_PRUNE_DAYS'            => 'Delete messages older than (days)',
	'ACP_ISAAC_SB_PURGE_NOW'             => 'Purge all shoutbox messages',
	'ACP_ISAAC_SB_PURGE_NOW_EXPLAIN'     => 'Permanently removes every message from the shoutbox database table.',
	'ACP_ISAAC_SB_PURGE_NOW_BTN'         => 'Purge all messages now',
	'ACP_ISAAC_SB_PURGE_CONFIRM'         => 'Are you sure you want to permanently delete all shoutbox messages?',
	'ACP_ISAAC_SB_PURGED_SUCCESS'        => 'Successfully deleted %d shoutbox messages.',
));
