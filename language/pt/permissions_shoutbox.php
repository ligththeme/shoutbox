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
	'ACL_U_ISAAC_SB_VIEW'   => 'Pode ver a shoutbox',
	'ACL_U_ISAAC_SB_POST'   => 'Pode publicar mensagens na shoutbox',
	'ACL_U_ISAAC_SB_QUOTE'  => 'Pode usar botões de menção rápida na shoutbox',
	'ACL_U_ISAAC_SB_BBCODE' => 'Pode usar BBCode na shoutbox',
	'ACL_U_ISAAC_SB_EDIT'   => 'Pode editar as suas próprias mensagens na shoutbox',
	'ACL_U_ISAAC_SB_DELETE' => 'Pode eliminar as suas próprias mensagens na shoutbox',
	'ACL_M_ISAAC_SB_EDIT'   => 'Pode editar qualquer mensagem na shoutbox',
	'ACL_M_ISAAC_SB_DELETE' => 'Pode eliminar qualquer mensagem na shoutbox',
));


