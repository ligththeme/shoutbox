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
	'ISAAC_SB_TITLE'                  => 'Мини-чат',
	'ISAAC_SB_PLACEHOLDER'            => 'Напишите сообщение...',
	'ISAAC_SB_GUEST_NOTICE'           => 'Добро пожаловать в онлайн-чат! Войдите или зарегистрируйтесь, чтобы присоединиться к беседе в реальном времени.',
	'ISAAC_SB_NO_PERMISSION'          => 'У вас нет прав для выполнения этого действия.',
	'ISAAC_SB_AJAX_ONLY'              => 'Эта точка доступа принимает только AJAX-запросы.',
	'ISAAC_SB_EMPTY_MESSAGE'          => 'Пожалуйста, введите текст сообщения перед отправкой.',
	'ISAAC_SB_TOO_LONG'               => 'Ваше сообщение слишком длинное (максимум %d символов).',
	'ISAAC_SB_FLOOD_ERROR'            => 'Пожалуйста, подождите %d сек. перед отправкой следующего сообщения.',
	'ISAAC_SB_ERROR_TITLE'            => 'Ошибка мини-чата',
	'ISAAC_SB_CONFIRM_TITLE'          => 'Подтвердите действие',
	'ISAAC_SB_MISSING_ID'             => 'Отсутствует ID сообщения.',
	'ISAAC_SB_NOT_FOUND'              => 'Запрошенное сообщение не найдено.',
	'ISAAC_SB_DELETE_CONFIRM'         => 'Вы уверены, что хотите удалить это сообщение?',
	'ISAAC_SB_EDIT'                   => 'Редактировать',
	'ISAAC_SB_SAVE'                   => 'Сохранить',
	'ISAAC_SB_CANCEL'                 => 'Отмена',
	'ISAAC_SB_DELETE'                 => 'Удалить',
	'ISAAC_SB_MENTION'                => 'Упомянуть пользователя',
	'ISAAC_SB_SMILIES'                => 'Смайлики',
	'ISAAC_SB_TOGGLE_ONLINE'          => 'Показать или скрыть список пользователей онлайн',
	'ISAAC_SB_SOUND_ON'               => 'Звуковые уведомления включены (нажмите, чтобы отключить)',
	'ISAAC_SB_SOUND_OFF'              => 'Звуковые уведомления отключены (нажмите, чтобы включить)',
	'ISAAC_SB_FULL_PAGE'              => 'Открыть мини-чат на весь экран',
	'ISAAC_SB_POPUP'                  => 'Открыть во всплывающем окне',
	'ISAAC_SB_ONLINE_LABEL'           => 'В чате',
	'ISAAC_SB_GROUP_ADMINS'           => 'Администраторы',
	'ISAAC_SB_GROUP_MODS'             => 'Супермодераторы',
	'ISAAC_SB_GROUP_ONLINE'           => 'В сети',
	'ISAAC_SB_STATUS_ONLINE'          => 'В сети',
	'ISAAC_SB_STATUS_IDLE'            => 'Не активен',
	'ISAAC_SB_STATUS_DND'             => 'Не беспокоить',
	'ISAAC_SB_STATUS_DND_DESC'        => 'Вы не будете получать звуковые уведомления',
	'ISAAC_SB_STATUS_INVISIBLE'       => 'Невидимый',
	'ISAAC_SB_STATUS_INVISIBLE_DESC'  => 'Вы не будете отображаться в списке онлайн для других',
	'ISAAC_SB_DURATION_15M'           => 'На 15 минут',
	'ISAAC_SB_DURATION_1H'            => 'На 1 час',
	'ISAAC_SB_DURATION_8H'            => 'На 8 часов',
	'ISAAC_SB_DURATION_24H'           => 'На 24 часа',
	'ISAAC_SB_DURATION_3D'            => 'На 3 дня',
	'ISAAC_SB_DURATION_FOREVER'       => 'Навсегда',
	'ISAAC_SB_USER_DATEFORMAT'        => 'Формат даты в мини-чате',
	'ISAAC_SB_USER_DATEFORMAT_EXP'    => 'Выберите собственный формат даты специально для мини-чата.',
]);
