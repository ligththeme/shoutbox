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
	'ACL_U_ISAAC_SB_VIEW'   => 'Puede ver el shoutbox',
	'ACL_U_ISAAC_SB_POST'   => 'Puede publicar mensajes en el shoutbox',
	'ACL_U_ISAAC_SB_QUOTE'  => 'Puede usar botones de mención rápida en el shoutbox',
	'ACL_U_ISAAC_SB_BBCODE' => 'Puede usar BBCode en el shoutbox',
	'ACL_U_ISAAC_SB_EDIT'   => 'Puede editar sus propios mensajes en el shoutbox',
	'ACL_U_ISAAC_SB_DELETE' => 'Puede eliminar sus propios mensajes en el shoutbox',
	'ACL_M_ISAAC_SB_EDIT'   => 'Puede editar cualquier mensaje en el shoutbox',
	'ACL_M_ISAAC_SB_DELETE' => 'Puede eliminar cualquier mensaje en el shoutbox',
));

