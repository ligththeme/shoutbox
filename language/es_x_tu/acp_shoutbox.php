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
	'ACP_ISAAC_SB_SETTINGS'              => 'Ajustes del Shoutbox',
	'ACP_ISAAC_SB_SETTINGS_EXPLAIN'      => 'Configura las opciones de visualización, frecuencia de actualización, protección anti-flood, reacciones con emojis y purga de mensajes para el shoutbox.',

	'ACP_ISAAC_SB_DISPLAY_SECTION'       => 'Ajustes de visualización y actualización',
	'ACP_ISAAC_SB_POSITION'              => 'Posición del shoutbox en el índice',
	'ACP_ISAAC_SB_POSITION_EXPLAIN'      => 'Selecciona dónde aparece el shoutbox en la página principal del foro.',
	'ACP_ISAAC_SB_POS_TOP'               => 'Arriba (encima de la lista de foros)',
	'ACP_ISAAC_SB_POS_BOTTOM'            => 'Abajo (debajo de la lista de foros)',
	'ACP_ISAAC_SB_POS_HIDDEN'            => 'Oculto (no mostrar en el índice)',
	'ACP_ISAAC_SB_HEIGHT'                => 'Altura del área de mensajes (px)',
	'ACP_ISAAC_SB_HEIGHT_EXPLAIN'        => 'Altura de la ventana desplazable del chat en píxeles (350–850, por defecto: 400).',
	'ACP_ISAAC_SB_REFRESH'               => 'Intervalo de actualización automática (segundos)',
	'ACP_ISAAC_SB_REFRESH_EXPLAIN'       => 'Con qué frecuencia el cliente busca nuevos mensajes (2–60 segundos, por defecto: 5).',
	'ACP_ISAAC_SB_ONLINE_LIMIT'          => 'Máximo de usuarios conectados mostrados',
	'ACP_ISAAC_SB_ONLINE_LIMIT_EXPLAIN'  => 'Número máximo de usuarios mostrados en la barra lateral de conectados (20–500, por defecto: 100). El contador del encabezado sigue mostrando el total completo.',
	'ACP_ISAAC_SB_DATEFORMAT'            => 'Formato de fecha predeterminado',
	'ACP_ISAAC_SB_DATEFORMAT_EXPLAIN'    => 'Formato de fecha y hora predeterminado que se muestra junto a los mensajes del shoutbox.',
	'ACP_ISAAC_SB_REACTIONS'             => 'Reacciones con emojis permitidas',
	'ACP_ISAAC_SB_REACTIONS_EXPLAIN'     => 'Lista separada por espacios de emojis Unicode en los que los usuarios pueden hacer clic para reaccionar debajo de mensajes y publicaciones (hasta 24 emojis). Déjalo vacío para desactivar las reacciones.',

	'ACP_ISAAC_SB_SECURITY_SECTION'      => 'Anti-Flood y límites',
	'ACP_ISAAC_SB_FLOOD_INTERVAL'        => 'Intervalo de flood (segundos)',
	'ACP_ISAAC_SB_FLOOD_INTERVAL_EXPLAIN'=> 'Retraso mínimo requerido entre mensajes consecutivos del mismo usuario (0 para desactivar).',
	'ACP_ISAAC_SB_MAX_LENGTH'            => 'Longitud máxima del mensaje',
	'ACP_ISAAC_SB_MAX_LENGTH_EXPLAIN'    => 'Número máximo de caracteres permitidos por mensaje (50–5000, por defecto: 500).',

	'ACP_ISAAC_SB_PRUNE_SECTION'         => 'Purga automática y manual',
	'ACP_ISAAC_SB_PRUNE_ENABLE'          => 'Habilitar purga automática',
	'ACP_ISAAC_SB_PRUNE_DAYS'            => 'Eliminar mensajes anteriores a (días)',
	'ACP_ISAAC_SB_PURGE_NOW'             => 'Purgar todos los mensajes del shoutbox',
	'ACP_ISAAC_SB_PURGE_NOW_EXPLAIN'     => 'Elimina permanentemente todos los mensajes de la tabla del shoutbox en la base de datos.',
	'ACP_ISAAC_SB_PURGE_NOW_BTN'         => 'Purgar todos los mensajes ahora',
	'ACP_ISAAC_SB_PURGE_CONFIRM'         => '¿Estás seguro de que quieres eliminar permanentemente todos los mensajes del shoutbox?',
	'ACP_ISAAC_SB_PURGED_SUCCESS'        => 'Se han eliminado correctamente %d mensajes del shoutbox.',
));
