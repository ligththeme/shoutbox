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
	'ACP_ISAAC_SB_SETTINGS'              => 'Настройки мини-чата',
	'ACP_ISAAC_SB_SETTINGS_EXPLAIN'      => 'Настройка параметров отображения, интервала обновления, защиты от флуда, реакций эмодзи и очистки сообщений мини-чата.',

	'ACP_ISAAC_SB_DISPLAY_SECTION'       => 'Настройки отображения и обновления',
	'ACP_ISAAC_SB_POSITION'              => 'Расположение мини-чата на главной странице',
	'ACP_ISAAC_SB_POSITION_EXPLAIN'      => 'Выберите, где мини-чат будет отображаться на главной странице конференции.',
	'ACP_ISAAC_SB_POS_TOP'               => 'Сверху (над списком форумов)',
	'ACP_ISAAC_SB_POS_BOTTOM'            => 'Снизу (под списком форумов)',
	'ACP_ISAAC_SB_POS_HIDDEN'            => 'Скрыто (не отображать на главной странице)',
	'ACP_ISAAC_SB_HEIGHT'                => 'Высота области сообщений (пикс.)',
	'ACP_ISAAC_SB_HEIGHT_EXPLAIN'        => 'Высота прокручиваемого окна чата в пикселях (350–850, по умолчанию: 400).',
	'ACP_ISAAC_SB_REFRESH'               => 'Интервал автообновления (секунды)',
	'ACP_ISAAC_SB_REFRESH_EXPLAIN'       => 'Как часто клиент проверяет наличие новых сообщений (2–60 секунд, по умолчанию: 5).',
	'ACP_ISAAC_SB_ONLINE_LIMIT'          => 'Максимум отображаемых пользователей онлайн',
	'ACP_ISAAC_SB_ONLINE_LIMIT_EXPLAIN'  => 'Максимальное количество пользователей, отображаемых в боковой панели «В сети» (20–500, по умолчанию: 100). Счётчик в заголовке по-прежнему показывает общее количество.',
	'ACP_ISAAC_SB_DATEFORMAT'            => 'Формат даты по умолчанию',
	'ACP_ISAAC_SB_DATEFORMAT_EXPLAIN'    => 'Формат даты и времени по умолчанию, отображаемый рядом с сообщениями мини-чата.',
	'ACP_ISAAC_SB_REACTIONS'             => 'Разрешённые реакции эмодзи',
	'ACP_ISAAC_SB_REACTIONS_EXPLAIN'     => 'Список эмодзи Unicode через пробел, которыми пользователи могут реагировать на сообщения в чате и посты в темах (до 24 эмодзи). Оставьте пустым, чтобы отключить реакции.',

	'ACP_ISAAC_SB_SECURITY_SECTION'      => 'Защита от флуда и ограничения',
	'ACP_ISAAC_SB_FLOOD_INTERVAL'        => 'Интервал флуда (секунды)',
	'ACP_ISAAC_SB_FLOOD_INTERVAL_EXPLAIN'=> 'Минимальная задержка между последовательными сообщениями от одного пользователя (0 для отключения).',
	'ACP_ISAAC_SB_MAX_LENGTH'            => 'Максимальная длина сообщения',
	'ACP_ISAAC_SB_MAX_LENGTH_EXPLAIN'    => 'Максимально допустимое количество символов в одном сообщении (50–5000, по умолчанию: 500).',

	'ACP_ISAAC_SB_PRUNE_SECTION'         => 'Автоматическая и ручная очистка',
	'ACP_ISAAC_SB_PRUNE_ENABLE'          => 'Включить автоматическую очистку',
	'ACP_ISAAC_SB_PRUNE_DAYS'            => 'Удалять сообщения старше (дней)',
	'ACP_ISAAC_SB_PURGE_NOW'             => 'Очистить все сообщения мини-чата',
	'ACP_ISAAC_SB_PURGE_NOW_EXPLAIN'     => 'Безвозвратно удаляет все сообщения из таблицы мини-чата в базе данных.',
	'ACP_ISAAC_SB_PURGE_NOW_BTN'         => 'Удалить все сообщения сейчас',
	'ACP_ISAAC_SB_PURGE_CONFIRM'         => 'Вы уверены, что хотите безвозвратно удалить все сообщения мини-чата?',
	'ACP_ISAAC_SB_PURGED_SUCCESS'        => 'Успешно удалено сообщений мини-чата: %d.',
));
