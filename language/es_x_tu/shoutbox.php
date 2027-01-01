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
	'ISAAC_SB_TITLE'                  => 'Shoutbox',
	'ISAAC_SB_PLACEHOLDER'            => 'Escribe un mensaje...',
	'ISAAC_SB_GUEST_NOTICE'           => '¡Bienvenido al chat en vivo! Inicia sesión o regístrate para unirte a la conversación en tiempo real.',
	'ISAAC_SB_NO_PERMISSION'          => 'No tienes permiso para realizar esta acción.',
	'ISAAC_SB_AJAX_ONLY'              => 'Este punto de acceso solo acepta solicitudes AJAX.',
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
	'ISAAC_SB_QUOTE'                  => 'Citar mensaje',
	'ISAAC_SB_BBCODE_BOLD'            => 'Negrita',
	'ISAAC_SB_BBCODE_ITALIC'          => 'Cursiva',
	'ISAAC_SB_BBCODE_UNDERLINE'       => 'Subrayado',
	'ISAAC_SB_BBCODE_URL'             => 'URL',
	'ISAAC_SB_SMILIES'                => 'Emoticonos',
	'ISAAC_SB_TOGGLE_ROOMS'           => 'Mostrar/ocultar lista de salas',
	'ISAAC_SB_TOGGLE_ONLINE'          => 'Mostrar/ocultar usuarios conectados',
	'ISAAC_SB_LOBBY'                  => 'Vestíbulo',
	'ISAAC_SB_LOBBY_DESC'             => 'Índice del foro · Chat principal en vivo',
	'ISAAC_SB_SELECT_FORUM'           => 'Selecciona un foro...',
	'ISAAC_SB_NO_TOPICS'              => 'No se encontraron temas en este foro.',
	'ISAAC_SB_TOPIC_NOT_FOUND'        => 'No se pudo encontrar la sala del tema seleccionada.',
	'ISAAC_SB_SOUND_ON'               => 'Alertas de sonido activadas (haz clic para silenciar)',
	'ISAAC_SB_SOUND_OFF'              => 'Alertas de sonido silenciadas (haz clic para activar)',
	'ISAAC_SB_FULL_PAGE'              => 'Abrir shoutbox a página completa',
	'ISAAC_SB_MOBILE_PAGE'            => 'Abrir shoutbox móvil',
	'ISAAC_SB_FULLSCREEN_ENTER'       => 'Pantalla completa',
	'ISAAC_SB_FULLSCREEN_EXIT'        => 'Salir de pantalla completa',
	'ISAAC_SB_FULLSCREEN_ACTIVE'      => 'Ya se está ejecutando en modo de pantalla completa',
	'ISAAC_SB_IOS_FS_TITLE'           => 'Pantalla completa en iPhone',
	'ISAAC_SB_IOS_FS_BODY'            => 'Safari en iOS bloquea la pantalla completa del navegador. Para activarla:<br />1. Toca el botón <strong>Compartir</strong> en la parte inferior de tu navegador.<br />2. Selecciona <strong>«Añadir a la pantalla de inicio»</strong>.<br />3. Abre el nuevo icono desde tu pantalla de inicio.',
	'ISAAC_SB_BACK_TO_FORUM'          => 'Volver al índice del foro',
	'ISAAC_SB_ONLINE_LABEL'           => 'Conectados en el chat',
	'ISAAC_SB_ONLINE_MORE'            => '+%d más...',
	'ISAAC_SB_GROUP_ADMINS'           => 'Administradores',
	'ISAAC_SB_GROUP_MODS'             => 'Moderadores globales',
	'ISAAC_SB_GROUP_BOTS'             => 'Bots',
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
	'ISAAC_SB_TYPING_ONE'             => '%s está escribiendo...',
	'ISAAC_SB_TYPING_TWO'             => '%1$s y %2$s están escribiendo...',
	'ISAAC_SB_TYPING_MANY'            => 'Varios usuarios están escribiendo...',
	'ISAAC_SB_USER_DATEFORMAT'        => 'Formato de fecha del shoutbox',
	'ISAAC_SB_USER_DATEFORMAT_EXP'    => 'Elige un formato de fecha personalizado específicamente para el shoutbox.',
	'ISAAC_SB_PROFILE_POSTS'          => 'Mensajes',
	'ISAAC_SB_PROFILE_JOINED'         => 'Registrado',
	'ISAAC_SB_PROFILE_VIEW'           => 'Ver perfil',
	'ISAAC_SB_PROFILE_PM'             => 'Enviar mensaje privado',
	'ISAAC_SB_PROFILE_LIVE_DM'        => 'Chat en vivo',
	'ISAAC_SB_PROFILE_LOADING'        => 'Cargando perfil...',
	'ISAAC_SB_ADD_REACTION'           => 'Añadir reacción',
	'ISAAC_SB_INVALID_REACTION'       => 'Emoji de reacción no válido.',
	'ISAAC_SB_DM_HEADER'              => 'Mensajes directos',
	'ISAAC_SB_DM_NEW'                 => 'Nuevo mensaje directo',
	'ISAAC_SB_DM_SEARCH_PLACEHOLDER'  => 'Buscar usuario para chatear...',
	'ISAAC_SB_DM_ROOM_DESC'           => 'Conversación privada · Sincronizada con los MP de phpBB',
	'ISAAC_SB_DM_SUBJECT'             => 'Chat en vivo del Shoutbox',
	'ISAAC_SB_DM_EMPTY'               => 'Aún no hay mensajes en esta conversación. ¡Di hola!',
	'ISAAC_SB_NOTIFICATION_MENTION'   => 'Alguien te menciona en el Shoutbox',
	'ISAAC_SB_NOTIFY_MENTION_LOBBY'   => '%s te mencionó en el Shoutbox',
	'ISAAC_SB_NOTIFY_MENTION_TOPIC'   => '%1$s te mencionó en «%2$s»',
));
