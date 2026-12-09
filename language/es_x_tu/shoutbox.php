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
	'ISAAC_SB_PLACEHOLDER'            => 'Escribe un mensaje...',
	'ISAAC_SB_GUEST_NOTICE'           => '¡Bienvenido al chat en vivo! Inicia sesión o regístrate para unirte a la conversación en tiempo real.',
	'ISAAC_SB_NO_PERMISSION'          => 'No tienes permiso para realizar esta acción.',
	'ISAAC_SB_AJAX_ONLY'              => 'Este punto de acceso solo acepta peticiones AJAX.',
	'ISAAC_SB_EMPTY_MESSAGE'          => 'Por favor, escribe un mensaje antes de enviarlo.',
	'ISAAC_SB_TOO_LONG'               => 'Tu mensaje es demasiado largo (máximo %d caracteres).',
	'ISAAC_SB_FLOOD_ERROR'            => 'Por favor, espera %d segundos antes de enviar otro mensaje.',
	'ISAAC_SB_ERROR_TITLE'            => 'Error del Shoutbox',
	'ISAAC_SB_CONFIRM_TITLE'          => 'Confirmar acción',
	'ISAAC_SB_MISSING_ID'             => 'Falta el ID del mensaje.',
	'ISAAC_SB_NOT_FOUND'              => 'No se pudo encontrar el mensaje solicitado.',
	'ISAAC_SB_DELETE_CONFIRM'         => '¿Estás seguro de que quieres eliminar este mensaje?',
	'ISAAC_SB_EDIT'                   => 'Editar',
	'ISAAC_SB_SAVE'                   => 'Guardar',
	'ISAAC_SB_CANCEL'                 => 'Cancelar',
	'ISAAC_SB_DELETE'                 => 'Eliminar',
	'ISAAC_SB_MENTION'                => 'Mencionar usuario',
	'ISAAC_SB_SMILIES'                => 'Emoticonos',
	'ISAAC_SB_TOGGLE_ONLINE'          => 'Mostrar u ocultar lista de conectados',
	'ISAAC_SB_SOUND_ON'               => 'Alertas de sonido activadas (clic para silenciar)',
	'ISAAC_SB_SOUND_OFF'              => 'Alertas de sonido silenciadas (clic para activar)',
	'ISAAC_SB_FULL_PAGE'              => 'Abrir Shoutbox a pantalla completa',
	'ISAAC_SB_POPUP'                  => 'Abrir en ventana emergente',
	'ISAAC_SB_ONLINE_LABEL'           => 'Conectados en el chat',
	'ISAAC_SB_GROUP_ADMINS'           => 'Administradores',
	'ISAAC_SB_GROUP_MODS'             => 'Moderadores globales',
	'ISAAC_SB_GROUP_ONLINE'           => 'Conectados',
	'ISAAC_SB_STATUS_ONLINE'          => 'Conectado',
	'ISAAC_SB_STATUS_IDLE'            => 'Ausente',
	'ISAAC_SB_STATUS_DND'             => 'No molestar',
	'ISAAC_SB_STATUS_DND_DESC'        => 'No recibirás notificaciones de sonido',
	'ISAAC_SB_STATUS_INVISIBLE'       => 'Invisible',
	'ISAAC_SB_STATUS_INVISIBLE_DESC'  => 'No aparecerás visible para los demás',
	'ISAAC_SB_DURATION_15M'           => 'Durante 15 minutos',
	'ISAAC_SB_DURATION_1H'            => 'Durante 1 hora',
	'ISAAC_SB_DURATION_8H'            => 'Durante 8 horas',
	'ISAAC_SB_DURATION_24H'           => 'Durante 24 horas',
	'ISAAC_SB_DURATION_3D'            => 'Durante 3 días',
	'ISAAC_SB_DURATION_FOREVER'       => 'Para siempre',
	'ISAAC_SB_USER_DATEFORMAT'        => 'Formato de fecha del Shoutbox',
	'ISAAC_SB_USER_DATEFORMAT_EXP'    => 'Elige un formato de fecha personalizado específicamente para el Shoutbox.',
]);
