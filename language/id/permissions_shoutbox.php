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
	'ACL_U_ISAAC_SB_VIEW'   => 'Dapat melihat Shoutbox',
	'ACL_U_ISAAC_SB_POST'   => 'Dapat mengirim pesan di Shoutbox',
	'ACL_U_ISAAC_SB_QUOTE'  => 'Dapat menyebut pengguna di Shoutbox',
	'ACL_U_ISAAC_SB_BBCODE' => 'Dapat menggunakan BBCode di Shoutbox',
	'ACL_U_ISAAC_SB_EDIT'   => 'Dapat menyunting pesannya sendiri di Shoutbox',
	'ACL_U_ISAAC_SB_DELETE' => 'Dapat menghapus pesannya sendiri di Shoutbox',
	'ACL_M_ISAAC_SB_EDIT'   => 'Dapat menyunting pesan apa pun di Shoutbox',
	'ACL_M_ISAAC_SB_DELETE' => 'Dapat menghapus pesan apa pun di Shoutbox',
]);
