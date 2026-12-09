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
	'ACL_U_ISAAC_SB_VIEW'   => 'Peut voir la Shoutbox',
	'ACL_U_ISAAC_SB_POST'   => 'Peut envoyer des messages dans la Shoutbox',
	'ACL_U_ISAAC_SB_QUOTE'  => 'Peut mentionner des utilisateurs dans la Shoutbox',
	'ACL_U_ISAAC_SB_BBCODE' => 'Peut utiliser le BBCode dans la Shoutbox',
	'ACL_U_ISAAC_SB_EDIT'   => 'Peut modifier ses propres messages dans la Shoutbox',
	'ACL_U_ISAAC_SB_DELETE' => 'Peut supprimer ses propres messages dans la Shoutbox',
	'ACL_M_ISAAC_SB_EDIT'   => 'Peut modifier n’importe quel message dans la Shoutbox',
	'ACL_M_ISAAC_SB_DELETE' => 'Peut supprimer n’importe quel message dans la Shoutbox',
]);
