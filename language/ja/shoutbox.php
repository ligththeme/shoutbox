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
	'ISAAC_SB_TITLE'                  => 'シャウトボックス',
	'ISAAC_SB_PLACEHOLDER'            => 'メッセージを入力...',
	'ISAAC_SB_GUEST_NOTICE'           => 'ライブチャットへようこそ！リアルタイムの会話に参加するには、ログインまたは新規登録してください。',
	'ISAAC_SB_NO_PERMISSION'          => 'この操作を実行する権限がありません。',
	'ISAAC_SB_AJAX_ONLY'              => 'このエンドポイントはAJAXリクエストのみを受け付けます。',
	'ISAAC_SB_EMPTY_MESSAGE'          => '送信する前にメッセージを入力してください。',
	'ISAAC_SB_TOO_LONG'               => 'メッセージが長すぎます（最大 %d 文字）。',
	'ISAAC_SB_FLOOD_ERROR'            => '次のメッセージを送信するまで %d 秒お待ちください。',
	'ISAAC_SB_ERROR_TITLE'            => 'シャウトボックスエラー',
	'ISAAC_SB_CONFIRM_TITLE'          => '操作の確認',
	'ISAAC_SB_MISSING_ID'             => 'メッセージIDが見つかりません。',
	'ISAAC_SB_NOT_FOUND'              => '指定されたメッセージが見つかりませんでした。',
	'ISAAC_SB_DELETE_CONFIRM'         => 'このメッセージを本当に削除してもよろしいですか？',
	'ISAAC_SB_EDIT'                   => '編集',
	'ISAAC_SB_SAVE'                   => '保存',
	'ISAAC_SB_CANCEL'                 => 'キャンセル',
	'ISAAC_SB_DELETE'                 => '削除',
	'ISAAC_SB_MENTION'                => 'ユーザーをメンション',
	'ISAAC_SB_SMILIES'                => 'スマイリー',
	'ISAAC_SB_TOGGLE_ONLINE'          => 'オンラインユーザー一覧の表示/非表示を切り替え',
	'ISAAC_SB_SOUND_ON'               => '通知音オン（クリックでミュート）',
	'ISAAC_SB_SOUND_OFF'              => '通知音ミュート中（クリックでオン）',
	'ISAAC_SB_FULL_PAGE'              => 'シャウトボックスを全画面で開く',
	'ISAAC_SB_POPUP'                  => 'ポップアップウィンドウで開く',
	'ISAAC_SB_ONLINE_LABEL'           => 'チャット参加者',
	'ISAAC_SB_GROUP_ADMINS'           => '管理人',
	'ISAAC_SB_GROUP_MODS'             => 'グローバルモデレーター',
	'ISAAC_SB_GROUP_ONLINE'           => 'オンライン',
	'ISAAC_SB_STATUS_ONLINE'          => 'オンライン',
	'ISAAC_SB_STATUS_IDLE'            => '退席中',
	'ISAAC_SB_STATUS_DND'             => '取り込み中',
	'ISAAC_SB_STATUS_DND_DESC'        => '音声通知を受け取りません',
	'ISAAC_SB_STATUS_INVISIBLE'       => 'オンライン状態を隠す',
	'ISAAC_SB_STATUS_INVISIBLE_DESC'  => '他のユーザーにオンラインとして表示されません',
	'ISAAC_SB_DURATION_15M'           => '15分間',
	'ISAAC_SB_DURATION_1H'            => '1時間',
	'ISAAC_SB_DURATION_8H'            => '8時間',
	'ISAAC_SB_DURATION_24H'           => '24時間',
	'ISAAC_SB_DURATION_3D'            => '3日間',
	'ISAAC_SB_DURATION_FOREVER'       => '無期限',
	'ISAAC_SB_USER_DATEFORMAT'        => 'シャウトボックスの日時フォーマット',
	'ISAAC_SB_USER_DATEFORMAT_EXP'    => 'シャウトボックス専用のカスタム日時フォーマットを選択してください。',
]);
