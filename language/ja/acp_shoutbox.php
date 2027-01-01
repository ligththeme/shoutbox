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
	'ACP_ISAAC_SB_SETTINGS'              => 'シャウトボックス設定',
	'ACP_ISAAC_SB_SETTINGS_EXPLAIN'      => 'シャウトボックスの表示オプション、更新間隔、連投防止、絵文字リアクション、メッセージの自動削除を設定します。',

	'ACP_ISAAC_SB_DISPLAY_SECTION'       => '表示と更新の設定',
	'ACP_ISAAC_SB_POSITION'              => 'インデックスページでのシャウトボックスの表示位置',
	'ACP_ISAAC_SB_POSITION_EXPLAIN'      => '掲示板のインデックスページでシャウトボックスを表示する場所を選択します。',
	'ACP_ISAAC_SB_POS_TOP'               => '上部（フォーラムリストの上）',
	'ACP_ISAAC_SB_POS_BOTTOM'            => '下部（フォーラムリストの下）',
	'ACP_ISAAC_SB_POS_HIDDEN'            => '非表示（インデックスページに表示しない）',
	'ACP_ISAAC_SB_HEIGHT'                => 'メッセージエリアの高さ（px）',
	'ACP_ISAAC_SB_HEIGHT_EXPLAIN'        => 'スクロール可能なチャットウィンドウの高さ（ピクセル単位：350〜850、デフォルト：400）。',
	'ACP_ISAAC_SB_REFRESH'               => '自動更新間隔（秒）',
	'ACP_ISAAC_SB_REFRESH_EXPLAIN'       => 'クライアントが新しいメッセージを確認する頻度（2〜60秒、デフォルト：5）。',
	'ACP_ISAAC_SB_ONLINE_LIMIT'          => 'オンラインユーザーの最大表示数',
	'ACP_ISAAC_SB_ONLINE_LIMIT_EXPLAIN'  => 'オンラインサイドバーに表示されるユーザーの最大数（20〜500、デフォルト：100）。ヘッダーのカウンターには引き続き合計数が表示されます。',
	'ACP_ISAAC_SB_DATEFORMAT'            => 'デフォルトの日時形式',
	'ACP_ISAAC_SB_DATEFORMAT_EXPLAIN'    => 'シャウトボックスのメッセージの横に表示されるデフォルトの日時形式。',
	'ACP_ISAAC_SB_REACTIONS'             => '許可される絵文字リアクション',
	'ACP_ISAAC_SB_REACTIONS_EXPLAIN'     => 'ユーザーがメッセージやトピックの投稿の下でクリックしてリアクションできるUnicode絵文字のスペース区切りリスト（最大24個）。リアクションを無効にする場合は空のままにします。',

	'ACP_ISAAC_SB_SECURITY_SECTION'      => '連投防止と制限',
	'ACP_ISAAC_SB_FLOOD_INTERVAL'        => '連投制限間隔（秒）',
	'ACP_ISAAC_SB_FLOOD_INTERVAL_EXPLAIN'=> '同じユーザーが連続してメッセージを送信する際に必要な最小待機時間（0で無効）。',
	'ACP_ISAAC_SB_MAX_LENGTH'            => 'メッセージの最大文字数',
	'ACP_ISAAC_SB_MAX_LENGTH_EXPLAIN'    => '1つのメッセージに許可される最大文字数（50〜5000、デフォルト：500）。',

	'ACP_ISAAC_SB_PRUNE_SECTION'         => '自動削除と手動削除',
	'ACP_ISAAC_SB_PRUNE_ENABLE'          => '自動削除を有効にする',
	'ACP_ISAAC_SB_PRUNE_DAYS'            => '指定日数より古いメッセージを削除（日）',
	'ACP_ISAAC_SB_PURGE_NOW'             => 'すべてのシャウトボックスメッセージを削除',
	'ACP_ISAAC_SB_PURGE_NOW_EXPLAIN'     => 'シャウトボックスのデータベーステーブルからすべてのメッセージを完全に削除します。',
	'ACP_ISAAC_SB_PURGE_NOW_BTN'         => '今すぐすべてのメッセージを削除',
	'ACP_ISAAC_SB_PURGE_CONFIRM'         => '本当にすべてのシャウトボックスメッセージを完全に削除してもよろしいですか？',
	'ACP_ISAAC_SB_PURGED_SUCCESS'        => '%d 件のシャウトボックスメッセージを削除しました。',
));
