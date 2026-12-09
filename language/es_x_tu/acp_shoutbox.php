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
	'ACP_ISAAC_SB_SETTINGS'               => 'Configuración del Shoutbox',
	'ACP_ISAAC_SB_SETTINGS_EXPLAIN'       => 'Aquí puedes configurar la visualización, el intervalo de actualización, la protección anti-flood y la limpieza automática de mensajes.',

	'ACP_ISAAC_SB_DISPLAY_SECTION'        => 'Configuración de visualización y actualización',
	'ACP_ISAAC_SB_POSITION'               => 'Posición del Shoutbox en el índice',
	'ACP_ISAAC_SB_POSITION_EXPLAIN'       => 'Elige dónde aparecerá el Shoutbox en la página principal del foro.',
	'ACP_ISAAC_SB_POS_TOP'                => 'Arriba (encima de la lista de foros)',
	'ACP_ISAAC_SB_POS_BOTTOM'             => 'Abajo (debajo de la lista de foros)',
	'ACP_ISAAC_SB_HEIGHT'                 => 'Altura de la ventana de mensajes (píxeles)',
	'ACP_ISAAC_SB_HEIGHT_EXPLAIN'         => 'Altura del área de desplazamiento de mensajes en píxeles (120–800, por defecto: 250).',
	'ACP_ISAAC_SB_REFRESH'                => 'Intervalo de actualización automática (segundos)',
	'ACP_ISAAC_SB_REFRESH_EXPLAIN'        => 'Cada cuántos segundos se comprobarán mensajes nuevos (2–60 segundos, por defecto: 5).',
	'ACP_ISAAC_SB_DATEFORMAT'             => 'Formato de fecha por defecto',
	'ACP_ISAAC_SB_DATEFORMAT_EXPLAIN'     => 'El formato de fecha y hora que se mostrará junto a cada mensaje.',

	'ACP_ISAAC_SB_SECURITY_SECTION'       => 'Protección anti-flood y límites',
	'ACP_ISAAC_SB_FLOOD_INTERVAL'         => 'Intervalo anti-flood (segundos)',
	'ACP_ISAAC_SB_FLOOD_INTERVAL_EXPLAIN' => 'Tiempo mínimo de espera entre mensajes del mismo usuario (0 para desactivar).',
	'ACP_ISAAC_SB_MAX_LENGTH'             => 'Longitud máxima del mensaje (caracteres)',
	'ACP_ISAAC_SB_MAX_LENGTH_EXPLAIN'     => 'Número máximo de caracteres permitidos por mensaje (50–5000, por defecto: 500).',

	'ACP_ISAAC_SB_PRUNE_SECTION'          => 'Limpieza automática y manual',
	'ACP_ISAAC_SB_PRUNE_ENABLE'           => 'Activar limpieza automática de mensajes',
	'ACP_ISAAC_SB_PRUNE_DAYS'             => 'Eliminar mensajes más antiguos de (días)',
	'ACP_ISAAC_SB_PURGE_NOW'              => 'Eliminar todos los mensajes ahora',
	'ACP_ISAAC_SB_PURGE_NOW_EXPLAIN'      => 'Esta acción eliminará permanentemente todos los mensajes existentes del Shoutbox.',
	'ACP_ISAAC_SB_PURGE_NOW_BTN'          => 'Eliminar todos los mensajes ahora',
	'ACP_ISAAC_SB_PURGE_CONFIRM'          => '¿Estás seguro de que quieres eliminar permanentemente todos los mensajes del Shoutbox?',
	'ACP_ISAAC_SB_PURGED_SUCCESS'         => 'Se han eliminado correctamente %d mensajes del Shoutbox.',
]);
