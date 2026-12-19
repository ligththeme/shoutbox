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
	'ISAAC_SB_TITLE'                  => 'Мини-чат',
	'ISAAC_SB_PLACEHOLDER'            => 'Напишите сообщение...',
	'ISAAC_SB_GUEST_NOTICE'           => 'Добро пожаловать в живой чат! Войдите или зарегистрируйтесь, чтобы присоединиться к беседе в реальном времени.',
	'ISAAC_SB_NO_PERMISSION'          => 'У вас нет прав для выполнения этого действия.',
	'ISAAC_SB_AJAX_ONLY'              => 'Эта точка доступа принимает только AJAX-запросы.',
	'ISAAC_SB_EMPTY_MESSAGE'          => 'Пожалуйста, введите сообщение перед отправкой.',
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
	'ISAAC_SB_BBCODE_BOLD'            => 'Полужирный',
	'ISAAC_SB_BBCODE_ITALIC'          => 'Курсив',
	'ISAAC_SB_BBCODE_UNDERLINE'       => 'Подчёркнутый',
	'ISAAC_SB_BBCODE_URL'             => 'Ссылка',
	'ISAAC_SB_SMILIES'                => 'Смайлики',
	'ISAAC_SB_TOGGLE_ROOMS'           => 'Показать/скрыть список комнат',
	'ISAAC_SB_TOGGLE_ONLINE'          => 'Показать/скрыть список пользователей онлайн',
	'ISAAC_SB_LOBBY'                  => 'Лобби',
	'ISAAC_SB_LOBBY_DESC'             => 'Главная форума · Основной живой чат',
	'ISAAC_SB_SELECT_FORUM'           => 'Выберите форум...',
	'ISAAC_SB_NO_TOPICS'              => 'В этом форуме тем не найдено.',
	'ISAAC_SB_TOPIC_NOT_FOUND'        => 'Выбранная комната темы не найдена.',
	'ISAAC_SB_SOUND_ON'               => 'Звуковые оповещения включены (нажмите, чтобы отключить)',
	'ISAAC_SB_SOUND_OFF'              => 'Звуковые оповещения отключены (нажмите, чтобы включить)',
	'ISAAC_SB_FULL_PAGE'              => 'Открыть мини-чат на всю страницу',
	'ISAAC_SB_MOBILE_PAGE'            => 'Открыть мобильный мини-чат',
	'ISAAC_SB_FULLSCREEN_ENTER'       => 'Полноэкранный режим',
	'ISAAC_SB_FULLSCREEN_EXIT'        => 'Выйти из полноэкранного режима',
	'ISAAC_SB_FULLSCREEN_ACTIVE'      => 'Уже запущено в полноэкранном режиме',
	'ISAAC_SB_IOS_FS_TITLE'           => 'Полноэкранный режим на iPhone',
	'ISAAC_SB_IOS_FS_BODY'            => 'Safari на iOS блокирует полноэкранный режим браузера. Чтобы включить его:<br />1. Нажмите кнопку <strong>Поделиться</strong> в нижней части браузера.<br />2. Выберите <strong>«На экран „Домой“»</strong>.<br />3. Откройте новый значок с главного экрана.',
	'ISAAC_SB_BACK_TO_FORUM'          => 'Вернуться на главную форума',
	'ISAAC_SB_ONLINE_LABEL'           => 'В чате онлайн',
	'ISAAC_SB_GROUP_ADMINS'           => 'Администраторы',
	'ISAAC_SB_GROUP_MODS'             => 'Супермодераторы',
	'ISAAC_SB_GROUP_BOTS'             => 'Боты',
	'ISAAC_SB_GROUP_ONLINE'           => 'В сети',
	'ISAAC_SB_STATUS_ONLINE'          => 'В сети',
	'ISAAC_SB_STATUS_IDLE'            => 'Не активен',
	'ISAAC_SB_STATUS_DND'             => 'Не беспокоить',
	'ISAAC_SB_STATUS_DND_DESC'        => 'Вы не будете получать звуковые уведомления',
	'ISAAC_SB_STATUS_INVISIBLE'       => 'Невидимый',
	'ISAAC_SB_STATUS_INVISIBLE_DESC'  => 'Вы не будете видны другим пользователям',
	'ISAAC_SB_DURATION_15M'           => 'На 15 минут',
	'ISAAC_SB_DURATION_1H'            => 'На 1 час',
	'ISAAC_SB_DURATION_8H'            => 'На 8 часов',
	'ISAAC_SB_DURATION_24H'           => 'На 24 часа',
	'ISAAC_SB_DURATION_3D'            => 'На 3 дня',
	'ISAAC_SB_DURATION_FOREVER'       => 'Навсегда',
	'ISAAC_SB_TYPING_ONE'             => '%s печатает...',
	'ISAAC_SB_TYPING_TWO'             => '%1$s и %2$s печатают...',
	'ISAAC_SB_TYPING_MANY'            => 'Несколько пользователей печатают...',
	'ISAAC_SB_USER_DATEFORMAT'        => 'Формат даты мини-чата',
	'ISAAC_SB_USER_DATEFORMAT_EXP'    => 'Выберите собственный формат даты специально для мини-чата.',
	'ISAAC_SB_PROFILE_POSTS'          => 'Сообщений',
	'ISAAC_SB_PROFILE_JOINED'         => 'Зарегистрирован',
	'ISAAC_SB_PROFILE_VIEW'           => 'Просмотреть профиль',
	'ISAAC_SB_PROFILE_PM'             => 'Отправить личное сообщение',
	'ISAAC_SB_PROFILE_LOADING'        => 'Загрузка профиля...',
));
