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
	'ISAAC_SB_TITLE'                  => 'Shoutbox',
	'ISAAC_SB_PLACEHOLDER'            => 'Tulis pesan...',
	'ISAAC_SB_GUEST_NOTICE'           => 'Selamat datang di obrolan langsung! Masuk atau daftar untuk bergabung dalam percakapan secara waktu nyata.',
	'ISAAC_SB_NO_PERMISSION'          => 'Anda tidak memiliki izin untuk melakukan tindakan ini.',
	'ISAAC_SB_AJAX_ONLY'              => 'Titik akhir ini hanya menerima permintaan AJAX.',
	'ISAAC_SB_EMPTY_MESSAGE'          => 'Silakan masukkan pesan sebelum mengirim.',
	'ISAAC_SB_TOO_LONG'               => 'Pesan Anda terlalu panjang (maksimum %d karakter).',
	'ISAAC_SB_FLOOD_ERROR'            => 'Harap tunggu %d detik sebelum mengirim pesan lain.',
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
	'ISAAC_SB_QUOTE'                  => 'Kutip pesan',
	'ISAAC_SB_BBCODE_BOLD'            => 'Tebal',
	'ISAAC_SB_BBCODE_ITALIC'          => 'Miring',
	'ISAAC_SB_BBCODE_UNDERLINE'       => 'Garis bawah',
	'ISAAC_SB_BBCODE_URL'             => 'URL',
	'ISAAC_SB_SMILIES'                => 'Smiley',
	'ISAAC_SB_TOGGLE_ROOMS'           => 'Alihkan daftar ruang',
	'ISAAC_SB_TOGGLE_ONLINE'          => 'Alihkan daftar pengguna daring',
	'ISAAC_SB_LOBBY'                  => 'Lobi',
	'ISAAC_SB_LOBBY_DESC'             => 'Indeks forum · Obrolan langsung utama',
	'ISAAC_SB_SELECT_FORUM'           => 'Pilih forum...',
	'ISAAC_SB_NO_TOPICS'              => 'Tidak ada topik ditemukan di forum ini.',
	'ISAAC_SB_TOPIC_NOT_FOUND'        => 'Ruang topik yang dipilih tidak dapat ditemukan.',
	'ISAAC_SB_SOUND_ON'               => 'Peringatan suara aktif (klik untuk membisukan)',
	'ISAAC_SB_SOUND_OFF'              => 'Peringatan suara dibisukan (klik untuk membunyikan)',
	'ISAAC_SB_FULL_PAGE'              => 'Buka shoutbox halaman penuh',
	'ISAAC_SB_MOBILE_PAGE'            => 'Buka shoutbox seluler',
	'ISAAC_SB_FULLSCREEN_ENTER'       => 'Masuk ke layar penuh',
	'ISAAC_SB_FULLSCREEN_EXIT'        => 'Keluar dari layar penuh',
	'ISAAC_SB_FULLSCREEN_ACTIVE'      => 'Sudah berjalan dalam mode layar penuh',
	'ISAAC_SB_IOS_FS_TITLE'           => 'Layar penuh di iPhone',
	'ISAAC_SB_IOS_FS_BODY'            => 'iOS Safari memblokir layar penuh peramban. Untuk mengaktifkan layar penuh:<br />1. Ketuk tombol <strong>Bagikan</strong> di bagian bawah peramban Anda.<br />2. Pilih <strong>“Tambah ke Layar Utama”</strong>.<br />3. Buka ikon baru dari layar utama Anda.',
	'ISAAC_SB_BACK_TO_FORUM'          => 'Kembali ke indeks forum',
	'ISAAC_SB_ONLINE_LABEL'           => 'Daring di obrolan',
	'ISAAC_SB_ONLINE_MORE'            => '+%d lainnya...',
	'ISAAC_SB_GROUP_ADMINS'           => 'Administrator',
	'ISAAC_SB_GROUP_MODS'             => 'Moderator global',
	'ISAAC_SB_GROUP_BOTS'             => 'Bot',
	'ISAAC_SB_GROUP_ONLINE'           => 'Daring',
	'ISAAC_SB_STATUS_ONLINE'          => 'Daring',
	'ISAAC_SB_STATUS_IDLE'            => 'Diam',
	'ISAAC_SB_STATUS_DND'             => 'Jangan Ganggu',
	'ISAAC_SB_STATUS_DND_DESC'        => 'Anda tidak akan menerima pemberitahuan suara',
	'ISAAC_SB_STATUS_INVISIBLE'       => 'Tak Terlihat',
	'ISAAC_SB_STATUS_INVISIBLE_DESC'  => 'Anda tidak akan terlihat oleh orang lain',
	'ISAAC_SB_DURATION_15M'           => 'Selama 15 menit',
	'ISAAC_SB_DURATION_1H'            => 'Selama 1 jam',
	'ISAAC_SB_DURATION_8H'            => 'Selama 8 jam',
	'ISAAC_SB_DURATION_24H'           => 'Selama 24 jam',
	'ISAAC_SB_DURATION_3D'            => 'Selama 3 hari',
	'ISAAC_SB_DURATION_FOREVER'       => 'Selamanya',
	'ISAAC_SB_TYPING_ONE'             => '%s sedang mengetik...',
	'ISAAC_SB_TYPING_TWO'             => '%1$s dan %2$s sedang mengetik...',
	'ISAAC_SB_TYPING_MANY'            => 'Beberapa pengguna sedang mengetik...',
	'ISAAC_SB_USER_DATEFORMAT'        => 'Format tanggal shoutbox',
	'ISAAC_SB_USER_DATEFORMAT_EXP'    => 'Pilih format tanggal khusus untuk shoutbox.',
	'ISAAC_SB_PROFILE_POSTS'          => 'Postingan',
	'ISAAC_SB_PROFILE_JOINED'         => 'Bergabung',
	'ISAAC_SB_PROFILE_VIEW'           => 'Lihat profil',
	'ISAAC_SB_PROFILE_PM'             => 'Kirim pesan pribadi',
	'ISAAC_SB_PROFILE_LIVE_DM'        => 'Obrolan Langsung',
	'ISAAC_SB_PROFILE_LOADING'        => 'Memuat profil...',
	'ISAAC_SB_ADD_REACTION'           => 'Tambah reaksi',
	'ISAAC_SB_INVALID_REACTION'       => 'Emoji reaksi tidak valid.',
	'ISAAC_SB_DM_HEADER'              => 'Pesan Langsung',
	'ISAAC_SB_DM_NEW'                 => 'Pesan Langsung Baru',
	'ISAAC_SB_DM_SEARCH_PLACEHOLDER'  => 'Cari pengguna untuk mengobrol...',
	'ISAAC_SB_DM_ROOM_DESC'           => 'Percakapan pribadi · Disinkronkan dengan PM phpBB',
	'ISAAC_SB_DM_SUBJECT'             => 'Obrolan Langsung Shoutbox',
	'ISAAC_SB_DM_EMPTY'               => 'Belum ada pesan dalam percakapan ini. Sapa sekarang!',
	'ISAAC_SB_NOTIFICATION_MENTION'   => 'Seseorang menyebut Anda di Shoutbox',
	'ISAAC_SB_NOTIFY_MENTION_LOBBY'   => '%s menyebut Anda di Shoutbox',
	'ISAAC_SB_NOTIFY_MENTION_TOPIC'   => '%1$s menyebut Anda di "%2$s"',
));
