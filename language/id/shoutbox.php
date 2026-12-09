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
	'ISAAC_SB_TITLE'                  => 'Shoutbox',
	'ISAAC_SB_PLACEHOLDER'            => 'Tulis pesan...',
	'ISAAC_SB_GUEST_NOTICE'           => 'Selamat datang di obrolan langsung! Masuk atau daftar untuk bergabung dalam percakapan secara waktu nyata.',
	'ISAAC_SB_NO_PERMISSION'          => 'Anda tidak memiliki izin untuk melakukan tindakan ini.',
	'ISAAC_SB_AJAX_ONLY'              => 'Titik akses ini hanya menerima permintaan AJAX.',
	'ISAAC_SB_EMPTY_MESSAGE'          => 'Silakan masukkan pesan sebelum mengirim.',
	'ISAAC_SB_TOO_LONG'               => 'Pesan Anda terlalu panjang (maksimum %d karakter).',
	'ISAAC_SB_FLOOD_ERROR'            => 'Silakan tunggu %d detik sebelum mengirim pesan lain.',
	'ISAAC_SB_ERROR_TITLE'            => 'Kesalahan Shoutbox',
	'ISAAC_SB_CONFIRM_TITLE'          => 'Konfirmasi tindakan',
	'ISAAC_SB_MISSING_ID'             => 'ID pesan tidak ditemukan.',
	'ISAAC_SB_NOT_FOUND'              => 'Pesan yang diminta tidak dapat ditemukan.',
	'ISAAC_SB_DELETE_CONFIRM'         => 'Apakah Anda yakin ingin menghapus pesan ini?',
	'ISAAC_SB_EDIT'                   => 'Sunting',
	'ISAAC_SB_SAVE'                   => 'Simpan',
	'ISAAC_SB_CANCEL'                 => 'Batal',
	'ISAAC_SB_DELETE'                 => 'Hapus',
	'ISAAC_SB_MENTION'                => 'Sebut pengguna',
	'ISAAC_SB_SMILIES'                => 'Emotikon',
	'ISAAC_SB_TOGGLE_ONLINE'          => 'Tampilkan atau sembunyikan daftar pengguna online',
	'ISAAC_SB_SOUND_ON'               => 'Notifikasi suara aktif (klik untuk membisukan)',
	'ISAAC_SB_SOUND_OFF'              => 'Notifikasi suara dibisukan (klik untuk mengaktifkan)',
	'ISAAC_SB_FULL_PAGE'              => 'Buka Shoutbox layar penuh',
	'ISAAC_SB_POPUP'                  => 'Buka di jendela sembul',
	'ISAAC_SB_ONLINE_LABEL'           => 'Online di obrolan',
	'ISAAC_SB_GROUP_ADMINS'           => 'Administrator',
	'ISAAC_SB_GROUP_MODS'             => 'Moderator global',
	'ISAAC_SB_GROUP_ONLINE'           => 'Online',
	'ISAAC_SB_STATUS_ONLINE'          => 'Online',
	'ISAAC_SB_STATUS_IDLE'            => 'Diam',
	'ISAAC_SB_STATUS_DND'             => 'Jangan ganggu',
	'ISAAC_SB_STATUS_DND_DESC'        => 'Anda tidak akan menerima notifikasi suara',
	'ISAAC_SB_STATUS_INVISIBLE'       => 'Tak terlihat',
	'ISAAC_SB_STATUS_INVISIBLE_DESC'  => 'Anda tidak akan terlihat online oleh orang lain',
	'ISAAC_SB_DURATION_15M'           => 'Selama 15 menit',
	'ISAAC_SB_DURATION_1H'            => 'Selama 1 jam',
	'ISAAC_SB_DURATION_8H'            => 'Selama 8 jam',
	'ISAAC_SB_DURATION_24H'           => 'Selama 24 jam',
	'ISAAC_SB_DURATION_3D'            => 'Selama 3 hari',
	'ISAAC_SB_DURATION_FOREVER'       => 'Selamanya',
	'ISAAC_SB_USER_DATEFORMAT'        => 'Format tanggal Shoutbox',
	'ISAAC_SB_USER_DATEFORMAT_EXP'    => 'Pilih format tanggal khusus untuk Shoutbox.',
]);
