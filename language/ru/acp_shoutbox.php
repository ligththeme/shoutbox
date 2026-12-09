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
	'ACP_ISAAC_SB_SETTINGS'               => 'Настройки мини-чата',
	'ACP_ISAAC_SB_SETTINGS_EXPLAIN'       => 'Здесь вы можете настроить отображение, интервал обновления, защиту от флуда и автоматическую очистку сообщений.',

	'ACP_ISAAC_SB_DISPLAY_SECTION'        => 'Настройки отображения и обновления',
	'ACP_ISAAC_SB_POSITION'               => 'Расположение мини-чата на главной странице',
	'ACP_ISAAC_SB_POSITION_EXPLAIN'       => 'Выберите, где будет отображаться мини-чат на главной странице конференции.',
	'ACP_ISAAC_SB_POS_TOP'                => 'Сверху (над списком форумов)',
	'ACP_ISAAC_SB_POS_BOTTOM'             => 'Снизу (под списком форумов)',
	'ACP_ISAAC_SB_HEIGHT'                 => 'Высота окна сообщений (в пикселях)',
	'ACP_ISAAC_SB_HEIGHT_EXPLAIN'         => 'Высота области прокрутки сообщений в пикселях (120–800, по умолчанию: 250).',
	'ACP_ISAAC_SB_REFRESH'                => 'Интервал автообновления (в секундах)',
	'ACP_ISAAC_SB_REFRESH_EXPLAIN'        => 'Как часто проверять наличие новых сообщений (2–60 секунд, по умолчанию: 5).',
	'ACP_ISAAC_SB_DATEFORMAT'             => 'Формат даты по умолчанию',
	'ACP_ISAAC_SB_DATEFORMAT_EXPLAIN'     => 'Формат даты и времени, отображаемый рядом с каждым сообщением.',

	'ACP_ISAAC_SB_SECURITY_SECTION'       => 'Защита от флуда и ограничения',
	'ACP_ISAAC_SB_FLOOD_INTERVAL'         => 'Интервал антифлуда (в секундах)',
	'ACP_ISAAC_SB_FLOOD_INTERVAL_EXPLAIN' => 'Минимальное время ожидания между сообщениями одного пользователя (0 — отключить).',
	'ACP_ISAAC_SB_MAX_LENGTH'             => 'Максимальная длина сообщения (символов)',
	'ACP_ISAAC_SB_MAX_LENGTH_EXPLAIN'     => 'Максимально допустимое количество символов в одном сообщении (50–5000, по умолчанию: 500).',

	'ACP_ISAAC_SB_PRUNE_SECTION'          => 'Автоматическая и ручная очистка',
	'ACP_ISAAC_SB_PRUNE_ENABLE'           => 'Включить автоматическую очистку сообщений',
	'ACP_ISAAC_SB_PRUNE_DAYS'             => 'Удалять сообщения старше (дней)',
	'ACP_ISAAC_SB_PURGE_NOW'              => 'Удалить все сообщения сейчас',
	'ACP_ISAAC_SB_PURGE_NOW_EXPLAIN'      => 'Это действие безвозвратно удалит все существующие сообщения в мини-чате.',
	'ACP_ISAAC_SB_PURGE_NOW_BTN'          => 'Удалить все сообщения сейчас',
	'ACP_ISAAC_SB_PURGE_CONFIRM'          => 'Вы уверены, что хотите безвозвратно удалить все сообщения мини-чата?',
	'ACP_ISAAC_SB_PURGED_SUCCESS'         => 'Успешно удалено сообщений из мини-чата: %d.',
]);
