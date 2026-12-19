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
	'ACL_U_ISAAC_SB_VIEW'   => 'Может просматривать мини-чат',
	'ACL_U_ISAAC_SB_POST'   => 'Может отправлять сообщения в мини-чат',
	'ACL_U_ISAAC_SB_QUOTE'  => 'Может использовать кнопки быстрого упоминания в мини-чате',
	'ACL_U_ISAAC_SB_BBCODE' => 'Может использовать BBCode в мини-чате',
	'ACL_U_ISAAC_SB_EDIT'   => 'Может редактировать собственные сообщения в мини-чате',
	'ACL_U_ISAAC_SB_DELETE' => 'Может удалять собственные сообщения в мини-чате',
	'ACL_M_ISAAC_SB_EDIT'   => 'Может редактировать любые сообщения в мини-чате',
	'ACL_M_ISAAC_SB_DELETE' => 'Может удалять любые сообщения в мини-чате',
));
