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
	'ACL_U_ISAAC_SB_VIEW'   => 'Kann die Shoutbox sehen',
	'ACL_U_ISAAC_SB_POST'   => 'Kann Nachrichten in der Shoutbox senden',
	'ACL_U_ISAAC_SB_QUOTE'  => 'Kann Benutzer in der Shoutbox erwähnen',
	'ACL_U_ISAAC_SB_BBCODE' => 'Kann BBCode in der Shoutbox verwenden',
	'ACL_U_ISAAC_SB_EDIT'   => 'Kann eigene Nachrichten in der Shoutbox bearbeiten',
	'ACL_U_ISAAC_SB_DELETE' => 'Kann eigene Nachrichten in der Shoutbox löschen',
	'ACL_M_ISAAC_SB_EDIT'   => 'Kann beliebige Nachrichten in der Shoutbox bearbeiten',
	'ACL_M_ISAAC_SB_DELETE' => 'Kann beliebige Nachrichten in der Shoutbox löschen',
]);
