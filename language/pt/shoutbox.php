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
	'ISAAC_SB_TITLE'                  => 'Shoutbox',
	'ISAAC_SB_PLACEHOLDER'            => 'Escrever uma mensagem...',
	'ISAAC_SB_GUEST_NOTICE'           => 'Bem-vindo ao chat em direto! Inicie sessão ou registe-se para participar na conversa em tempo real.',
	'ISAAC_SB_NO_PERMISSION'          => 'Não tem permissão para realizar esta ação.',
	'ISAAC_SB_AJAX_ONLY'              => 'Este ponto de acesso apenas aceita pedidos AJAX.',
	'ISAAC_SB_EMPTY_MESSAGE'          => 'Por favor, escreva uma mensagem antes de enviar.',
	'ISAAC_SB_TOO_LONG'               => 'A sua mensagem é demasiado longa (máximo de %d caracteres).',
	'ISAAC_SB_FLOOD_ERROR'            => 'Por favor, aguarde %d segundos antes de enviar outra mensagem.',
	'ISAAC_SB_ERROR_TITLE'            => 'Erro da Shoutbox',
	'ISAAC_SB_CONFIRM_TITLE'          => 'Confirmar ação',
	'ISAAC_SB_MISSING_ID'             => 'O ID da mensagem está em falta.',
	'ISAAC_SB_NOT_FOUND'              => 'Não foi possível encontrar a mensagem solicitada.',
	'ISAAC_SB_DELETE_CONFIRM'         => 'Tem a certeza de que pretende eliminar esta mensagem?',
	'ISAAC_SB_EDIT'                   => 'Editar',
	'ISAAC_SB_SAVE'                   => 'Guardar',
	'ISAAC_SB_CANCEL'                 => 'Cancelar',
	'ISAAC_SB_DELETE'                 => 'Eliminar',
	'ISAAC_SB_MENTION'                => 'Mencionar utilizador',
	'ISAAC_SB_SMILIES'                => 'Emojis',
	'ISAAC_SB_TOGGLE_ONLINE'          => 'Mostrar ou ocultar lista de utilizadores online',
	'ISAAC_SB_SOUND_ON'               => 'Alertas sonoros ativados (clique para silenciar)',
	'ISAAC_SB_SOUND_OFF'              => 'Alertas sonoros silenciados (clique para ativar)',
	'ISAAC_SB_FULL_PAGE'              => 'Abrir Shoutbox em ecrã inteiro',
	'ISAAC_SB_POPUP'                  => 'Abrir numa janela pop-up',
	'ISAAC_SB_ONLINE_LABEL'           => 'Online no chat',
	'ISAAC_SB_GROUP_ADMINS'           => 'Administradores',
	'ISAAC_SB_GROUP_MODS'             => 'Moderadores globais',
	'ISAAC_SB_GROUP_ONLINE'           => 'Online',
	'ISAAC_SB_STATUS_ONLINE'          => 'Online',
	'ISAAC_SB_STATUS_IDLE'            => 'Ausente',
	'ISAAC_SB_STATUS_DND'             => 'Não incomodar',
	'ISAAC_SB_STATUS_DND_DESC'        => 'Não receberá notificações sonoras',
	'ISAAC_SB_STATUS_INVISIBLE'       => 'Invisível',
	'ISAAC_SB_STATUS_INVISIBLE_DESC'  => 'Não aparecerá visível para os outros',
	'ISAAC_SB_DURATION_15M'           => 'Durante 15 minutos',
	'ISAAC_SB_DURATION_1H'            => 'Durante 1 hora',
	'ISAAC_SB_DURATION_8H'            => 'Durante 8 horas',
	'ISAAC_SB_DURATION_24H'           => 'Durante 24 horas',
	'ISAAC_SB_DURATION_3D'            => 'Durante 3 dias',
	'ISAAC_SB_DURATION_FOREVER'       => 'Para sempre',
	'ISAAC_SB_USER_DATEFORMAT'        => 'Formato de data da Shoutbox',
	'ISAAC_SB_USER_DATEFORMAT_EXP'    => 'Escolha um formato de data personalizado especificamente para a Shoutbox.',
]);
