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
	'ISAAC_SB_TITLE'                  => 'シャウトボックス',
	'ISAAC_SB_PLACEHOLDER'            => 'メッセージを入力...',
	'ISAAC_SB_GUEST_NOTICE'           => 'ライブチャットへようこそ！リアルタイムの会話に参加するにはログインまたはユーザー登録してください。',
	'ISAAC_SB_NO_PERMISSION'          => 'この操作を実行する権限がありません。',
	'ISAAC_SB_AJAX_ONLY'              => 'このエンドポイントは AJAX リクエストのみを受け付けます。',
	'ISAAC_SB_EMPTY_MESSAGE'          => '送信する前にメッセージを入力してください。',
	'ISAAC_SB_TOO_LONG'               => 'メッセージが長すぎます（最大 %d 文字）。',
	'ISAAC_SB_FLOOD_ERROR'            => '次のメッセージを送信する前に %d 秒お待ちください。',
	'ISAAC_SB_ERROR_TITLE'            => 'シャウトボックスエラー',
	'ISAAC_SB_CONFIRM_TITLE'          => '操作の確認',
	'ISAAC_SB_MISSING_ID'             => 'メッセージ ID が見つかりません。',
	'ISAAC_SB_NOT_FOUND'              => '要求されたメッセージが見つかりませんでした。',
	'ISAAC_SB_DELETE_CONFIRM'         => '本当にこのメッセージを削除しますか？',
	'ISAAC_SB_EDIT'                   => '編集',
	'ISAAC_SB_SAVE'                   => '保存',
	'ISAAC_SB_CANCEL'                 => 'キャンセル',
	'ISAAC_SB_DELETE'                 => '削除',
	'ISAAC_SB_MENTION'                => 'ユーザーをメンション',
	'ISAAC_SB_BBCODE_BOLD'            => '太字',
	'ISAAC_SB_BBCODE_ITALIC'          => '斜体',
	'ISAAC_SB_BBCODE_UNDERLINE'       => '下線',
	'ISAAC_SB_BBCODE_URL'             => 'URL',
	'ISAAC_SB_SMILIES'                => 'スマイリー',
	'ISAAC_SB_TOGGLE_ROOMS'           => 'ルーム一覧の表示/非表示',
	'ISAAC_SB_TOGGLE_ONLINE'          => 'オンラインユーザー一覧の表示/非表示',
	'ISAAC_SB_LOBBY'                  => 'ロビー',
	'ISAAC_SB_LOBBY_DESC'             => '掲示板トップ · メインライブチャット',
	'ISAAC_SB_SELECT_FORUM'           => 'フォーラムを選択...',
	'ISAAC_SB_NO_TOPICS'              => 'このフォーラムにはトピックが見つかりません。',
	'ISAAC_SB_TOPIC_NOT_FOUND'        => '選択されたトピックルームが見つかりませんでした。',
	'ISAAC_SB_SOUND_ON'               => '通知音オン（クリックでミュート）',
	'ISAAC_SB_SOUND_OFF'              => '通知音ミュート中（クリックで解除）',
	'ISAAC_SB_FULL_PAGE'              => 'シャウトボックスを全画面ページで開く',
	'ISAAC_SB_MOBILE_PAGE'            => 'モバイル版シャウトボックスを開く',
	'ISAAC_SB_FULLSCREEN_ENTER'       => '全画面表示',
	'ISAAC_SB_FULLSCREEN_EXIT'        => '全画面表示を終了',
	'ISAAC_SB_FULLSCREEN_ACTIVE'      => 'すでに全画面モードで実行中です',
	'ISAAC_SB_IOS_FS_TITLE'           => 'iPhone での全画面表示',
	'ISAAC_SB_IOS_FS_BODY'            => 'iOS の Safari ではブラウザの全画面表示が制限されています。全画面表示を有効にするには：<br />1. ブラウザ下部の<strong>共有</strong>ボタンをタップします。<br />2. <strong>「ホーム画面に追加」</strong>を選択します。<br />3. ホーム画面に追加された新しいアイコンから開きます。',
	'ISAAC_SB_BACK_TO_FORUM'          => '掲示板トップに戻る',
	'ISAAC_SB_ONLINE_LABEL'           => 'チャットオンライン',
	'ISAAC_SB_GROUP_ADMINS'           => '管理人',
	'ISAAC_SB_GROUP_MODS'             => 'グローバルモデレーター',
	'ISAAC_SB_GROUP_BOTS'             => 'ボット',
	'ISAAC_SB_GROUP_ONLINE'           => 'オンライン',
	'ISAAC_SB_STATUS_ONLINE'          => 'オンライン',
	'ISAAC_SB_STATUS_IDLE'            => '退席中',
	'ISAAC_SB_STATUS_DND'             => '取り込み中',
	'ISAAC_SB_STATUS_DND_DESC'        => '音声通知を受信しません',
	'ISAAC_SB_STATUS_INVISIBLE'       => 'オンライン状態を隠す',
	'ISAAC_SB_STATUS_INVISIBLE_DESC'  => '他のユーザーにオンラインとして表示されません',
	'ISAAC_SB_DURATION_15M'           => '15分間',
	'ISAAC_SB_DURATION_1H'            => '1時間',
	'ISAAC_SB_DURATION_8H'            => '8時間',
	'ISAAC_SB_DURATION_24H'           => '24時間',
	'ISAAC_SB_DURATION_3D'            => '3日間',
	'ISAAC_SB_DURATION_FOREVER'       => '無期限',
	'ISAAC_SB_TYPING_ONE'             => '%s さんが入力中...',
	'ISAAC_SB_TYPING_TWO'             => '%1$s さんと %2$s さんが入力中...',
	'ISAAC_SB_TYPING_MANY'            => '複数のユーザーが入力中...',
	'ISAAC_SB_USER_DATEFORMAT'        => 'シャウトボックスの日時形式',
	'ISAAC_SB_USER_DATEFORMAT_EXP'    => 'シャウトボックス専用の日時形式を選択します。',
	'ISAAC_SB_PROFILE_POSTS'          => '投稿数',
	'ISAAC_SB_PROFILE_JOINED'         => '登録日時',
	'ISAAC_SB_PROFILE_VIEW'           => 'プロフィールを見る',
	'ISAAC_SB_PROFILE_PM'             => 'プライベートメッセージを送信',
	'ISAAC_SB_PROFILE_LOADING'        => 'プロフィールを読み込み中...',
));
