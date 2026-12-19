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
	'ACL_U_ISAAC_SB_VIEW'   => 'Dapat melihat shoutbox',
	'ACL_U_ISAAC_SB_POST'   => 'Dapat mengirim pesan di shoutbox',
	'ACL_U_ISAAC_SB_QUOTE'  => 'Dapat menggunakan tombol sebut cepat di shoutbox',
	'ACL_U_ISAAC_SB_BBCODE' => 'Dapat menggunakan BBCode di shoutbox',
	'ACL_U_ISAAC_SB_EDIT'   => 'Dapat mengedit pesan sendiri di shoutbox',
	'ACL_U_ISAAC_SB_DELETE' => 'Dapat menghapus pesan sendiri di shoutbox',
	'ACL_M_ISAAC_SB_EDIT'   => 'Dapat mengedit pesan apa pun di shoutbox',
	'ACL_M_ISAAC_SB_DELETE' => 'Dapat menghapus pesan apa pun di shoutbox',
));

