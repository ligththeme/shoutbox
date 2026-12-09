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
	'ACL_U_ISAAC_SB_VIEW'   => 'Pode ver a Shoutbox',
	'ACL_U_ISAAC_SB_POST'   => 'Pode enviar mensagens na Shoutbox',
	'ACL_U_ISAAC_SB_QUOTE'  => 'Pode mencionar utilizadores na Shoutbox',
	'ACL_U_ISAAC_SB_BBCODE' => 'Pode usar BBCode na Shoutbox',
	'ACL_U_ISAAC_SB_EDIT'   => 'Pode editar as suas próprias mensagens na Shoutbox',
	'ACL_U_ISAAC_SB_DELETE' => 'Pode eliminar as suas próprias mensagens na Shoutbox',
	'ACL_M_ISAAC_SB_EDIT'   => 'Pode editar qualquer mensagem na Shoutbox',
	'ACL_M_ISAAC_SB_DELETE' => 'Pode eliminar qualquer mensagem na Shoutbox',
]);
