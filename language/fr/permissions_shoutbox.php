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
	'ACL_U_ISAAC_SB_VIEW'   => 'Peut voir la shoutbox',
	'ACL_U_ISAAC_SB_POST'   => 'Peut publier des messages dans la shoutbox',
	'ACL_U_ISAAC_SB_QUOTE'  => 'Peut utiliser les boutons de mention rapide dans la shoutbox',
	'ACL_U_ISAAC_SB_BBCODE' => 'Peut utiliser le BBCode dans la shoutbox',
	'ACL_U_ISAAC_SB_EDIT'   => 'Peut modifier ses propres messages dans la shoutbox',
	'ACL_U_ISAAC_SB_DELETE' => 'Peut supprimer ses propres messages dans la shoutbox',
	'ACL_M_ISAAC_SB_EDIT'   => 'Peut modifier n’importe quel message dans la shoutbox',
	'ACL_M_ISAAC_SB_DELETE' => 'Peut supprimer n’importe quel message dans la shoutbox',
));

