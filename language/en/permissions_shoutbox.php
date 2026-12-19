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
	'ACL_U_ISAAC_SB_VIEW'   => 'Can view shoutbox',
	'ACL_U_ISAAC_SB_POST'   => 'Can post messages in shoutbox',
	'ACL_U_ISAAC_SB_QUOTE'  => 'Can use quick-mention buttons in shoutbox',
	'ACL_U_ISAAC_SB_BBCODE' => 'Can use BBCode in shoutbox',
	'ACL_U_ISAAC_SB_EDIT'   => 'Can edit own messages in shoutbox',
	'ACL_U_ISAAC_SB_DELETE' => 'Can delete own messages in shoutbox',
	'ACL_M_ISAAC_SB_EDIT'   => 'Can edit any message in shoutbox',
	'ACL_M_ISAAC_SB_DELETE' => 'Can delete any message in shoutbox',
));
