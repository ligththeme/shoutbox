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
	'ACP_ISAAC_SB_TITLE'       => 'Shoutbox',
	'ACP_ISAAC_SB_SETTINGS'    => 'Pengaturan Shoutbox',
	'LOG_ISAAC_SB_SETTINGS_UPDATED'    => '<strong>Pengaturan Shoutbox diperbarui</strong>',
	'LOG_ISAAC_SB_PURGED'      => '<strong>Semua pesan Shoutbox dihapus</strong><br />» %d pesan dihapus',
	'LOG_ISAAC_SB_PRUNED'      => '<strong>Pesan lama Shoutbox dibersihkan secara otomatis</strong><br />» %d pesan dihapus',
]);
