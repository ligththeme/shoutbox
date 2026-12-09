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
	'ACP_ISAAC_SB_SETTINGS'               => 'シャウトボックス設定',
	'ACP_ISAAC_SB_SETTINGS_EXPLAIN'       => 'ここでは、表示方法、更新間隔、連続投稿防止（フラッド対策）、メッセージの自動削除を設定できます。',

	'ACP_ISAAC_SB_DISPLAY_SECTION'        => '表示および更新設定',
	'ACP_ISAAC_SB_POSITION'               => 'インデックスページでの表示位置',
	'ACP_ISAAC_SB_POSITION_EXPLAIN'       => '掲示板のトップページでシャウトボックスを表示する場所を選択してください。',
	'ACP_ISAAC_SB_POS_TOP'                => '上部（フォーラム一覧の上）',
	'ACP_ISAAC_SB_POS_BOTTOM'             => '下部（フォーラム一覧の下）',
	'ACP_ISAAC_SB_HEIGHT'                 => 'メッセージウィンドウの高さ（ピクセル）',
	'ACP_ISAAC_SB_HEIGHT_EXPLAIN'         => 'メッセージスクロール領域の高さをピクセル単位で指定します（120〜800、デフォルト: 250）。',
	'ACP_ISAAC_SB_REFRESH'                => '自動更新間隔（秒）',
	'ACP_ISAAC_SB_REFRESH_EXPLAIN'        => '新しいメッセージを確認する間隔を秒単位で指定します（2〜60秒、デフォルト: 5）。',
	'ACP_ISAAC_SB_DATEFORMAT'             => 'デフォルトの日時フォーマット',
	'ACP_ISAAC_SB_DATEFORMAT_EXPLAIN'     => '各メッセージの横に表示される日時のフォーマットです。',

	'ACP_ISAAC_SB_SECURITY_SECTION'       => '連続投稿防止と制限',
	'ACP_ISAAC_SB_FLOOD_INTERVAL'         => '連続投稿の待機時間（秒）',
	'ACP_ISAAC_SB_FLOOD_INTERVAL_EXPLAIN' => '同じユーザーが次のメッセージを送信するまでの最小待機時間（0で無効化）。',
	'ACP_ISAAC_SB_MAX_LENGTH'             => 'メッセージの最大文字数',
	'ACP_ISAAC_SB_MAX_LENGTH_EXPLAIN'     => '1つのメッセージに許可される最大文字数（50〜5000、デフォルト: 500）。',

	'ACP_ISAAC_SB_PRUNE_SECTION'          => '自動および手動でのメッセージ削除',
	'ACP_ISAAC_SB_PRUNE_ENABLE'           => '古いメッセージの自動削除を有効にする',
	'ACP_ISAAC_SB_PRUNE_DAYS'             => '指定日数より古いメッセージを削除（日）',
	'ACP_ISAAC_SB_PURGE_NOW'              => 'すべてのメッセージを今すぐ削除',
	'ACP_ISAAC_SB_PURGE_NOW_EXPLAIN'      => 'この操作を実行すると、シャウトボックス内の既存のメッセージがすべて完全に削除されます。',
	'ACP_ISAAC_SB_PURGE_NOW_BTN'          => 'すべてのメッセージを今すぐ削除',
	'ACP_ISAAC_SB_PURGE_CONFIRM'          => 'シャウトボックス内のすべてのメッセージを完全に削除してもよろしいですか？',
	'ACP_ISAAC_SB_PURGED_SUCCESS'         => 'シャウトボックスから %d 件のメッセージを削除しました。',
]);
