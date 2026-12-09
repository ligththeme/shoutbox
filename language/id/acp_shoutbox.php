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
	'ACP_ISAAC_SB_SETTINGS'               => 'Pengaturan Shoutbox',
	'ACP_ISAAC_SB_SETTINGS_EXPLAIN'       => 'Di halaman ini Anda dapat mengatur tampilan, interval pembaruan, perlindungan anti-flood, dan pembersihan pesan otomatis.',

	'ACP_ISAAC_SB_DISPLAY_SECTION'        => 'Pengaturan tampilan dan pembaruan',
	'ACP_ISAAC_SB_POSITION'               => 'Posisi Shoutbox di halaman utama',
	'ACP_ISAAC_SB_POSITION_EXPLAIN'       => 'Pilih di mana Shoutbox akan ditampilkan pada halaman utama forum.',
	'ACP_ISAAC_SB_POS_TOP'                => 'Atas (di atas daftar forum)',
	'ACP_ISAAC_SB_POS_BOTTOM'             => 'Bawah (di bawah daftar forum)',
	'ACP_ISAAC_SB_HEIGHT'                 => 'Tinggi jendela pesan (piksel)',
	'ACP_ISAAC_SB_HEIGHT_EXPLAIN'         => 'Tinggi area gulir pesan dalam piksel (120–800, default: 250).',
	'ACP_ISAAC_SB_REFRESH'                => 'Interval pembaruan otomatis (detik)',
	'ACP_ISAAC_SB_REFRESH_EXPLAIN'        => 'Seberapa sering sistem memeriksa pesan baru dalam detik (2–60 detik, default: 5).',
	'ACP_ISAAC_SB_DATEFORMAT'             => 'Format tanggal default',
	'ACP_ISAAC_SB_DATEFORMAT_EXPLAIN'     => 'Format tanggal dan waktu yang akan ditampilkan di samping setiap pesan.',

	'ACP_ISAAC_SB_SECURITY_SECTION'       => 'Perlindungan anti-flood dan batasan',
	'ACP_ISAAC_SB_FLOOD_INTERVAL'         => 'Jeda anti-flood (detik)',
	'ACP_ISAAC_SB_FLOOD_INTERVAL_EXPLAIN' => 'Waktu tunggu minimum antar pesan dari pengguna yang sama (0 untuk menonaktifkan).',
	'ACP_ISAAC_SB_MAX_LENGTH'             => 'Panjang pesan maksimum (karakter)',
	'ACP_ISAAC_SB_MAX_LENGTH_EXPLAIN'     => 'Jumlah karakter maksimum yang diizinkan per pesan (50–5000, default: 500).',

	'ACP_ISAAC_SB_PRUNE_SECTION'          => 'Pembersihan pesan otomatis dan manual',
	'ACP_ISAAC_SB_PRUNE_ENABLE'           => 'Aktifkan pembersihan pesan otomatis',
	'ACP_ISAAC_SB_PRUNE_DAYS'             => 'Hapus pesan yang lebih lama dari (hari)',
	'ACP_ISAAC_SB_PURGE_NOW'              => 'Hapus semua pesan obrolan sekarang',
	'ACP_ISAAC_SB_PURGE_NOW_EXPLAIN'      => 'Tindakan ini akan menghapus secara permanen semua pesan yang ada di Shoutbox.',
	'ACP_ISAAC_SB_PURGE_NOW_BTN'          => 'Hapus semua pesan sekarang',
	'ACP_ISAAC_SB_PURGE_CONFIRM'          => 'Apakah Anda yakin ingin menghapus semua pesan di Shoutbox secara permanen?',
	'ACP_ISAAC_SB_PURGED_SUCCESS'         => 'Berhasil menghapus %d pesan dari Shoutbox.',
]);
