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
	'ACP_ISAAC_SB_SETTINGS'              => 'Pengaturan Shoutbox',
	'ACP_ISAAC_SB_SETTINGS_EXPLAIN'      => 'Atur opsi tampilan, kecepatan penyegaran, perlindungan anti-flood, dan pembersihan pesan untuk shoutbox.',

	'ACP_ISAAC_SB_DISPLAY_SECTION'       => 'Pengaturan Tampilan & Penyegaran',
	'ACP_ISAAC_SB_POSITION'              => 'Posisi shoutbox di halaman indeks',
	'ACP_ISAAC_SB_POSITION_EXPLAIN'      => 'Pilih di mana shoutbox akan ditampilkan pada halaman utama forum.',
	'ACP_ISAAC_SB_POS_TOP'               => 'Atas (di atas daftar forum)',
	'ACP_ISAAC_SB_POS_BOTTOM'            => 'Bawah (di bawah daftar forum)',
	'ACP_ISAAC_SB_HEIGHT'                => 'Tinggi area pesan (px)',
	'ACP_ISAAC_SB_HEIGHT_EXPLAIN'        => 'Tinggi jendela obrolan yang dapat digulir dalam piksel (120–800, default: 350).',
	'ACP_ISAAC_SB_REFRESH'               => 'Interval penyegaran otomatis (detik)',
	'ACP_ISAAC_SB_REFRESH_EXPLAIN'       => 'Seberapa sering klien memeriksa pesan baru (2–60 detik, default: 5).',
	'ACP_ISAAC_SB_DATEFORMAT'            => 'Format tanggal default',
	'ACP_ISAAC_SB_DATEFORMAT_EXPLAIN'    => 'Format tanggal dan waktu default yang ditampilkan di samping pesan shoutbox.',

	'ACP_ISAAC_SB_SECURITY_SECTION'      => 'Anti-Flood & Batasan',
	'ACP_ISAAC_SB_FLOOD_INTERVAL'        => 'Interval flood (detik)',
	'ACP_ISAAC_SB_FLOOD_INTERVAL_EXPLAIN'=> 'Jeda minimum yang diperlukan antar pesan berturut-turut dari pengguna yang sama (0 untuk menonaktifkan).',
	'ACP_ISAAC_SB_MAX_LENGTH'            => 'Panjang pesan maksimum',
	'ACP_ISAAC_SB_MAX_LENGTH_EXPLAIN'    => 'Jumlah maksimum karakter yang diizinkan per pesan (50–5000, default: 500).',

	'ACP_ISAAC_SB_PRUNE_SECTION'         => 'Pembersihan Otomatis & Manual',
	'ACP_ISAAC_SB_PRUNE_ENABLE'          => 'Aktifkan pembersihan otomatis',
	'ACP_ISAAC_SB_PRUNE_DAYS'            => 'Hapus pesan yang lebih lama dari (hari)',
	'ACP_ISAAC_SB_PURGE_NOW'             => 'Hapus semua pesan shoutbox',
	'ACP_ISAAC_SB_PURGE_NOW_EXPLAIN'     => 'Menghapus secara permanen setiap pesan dari tabel shoutbox di basis data.',
	'ACP_ISAAC_SB_PURGE_NOW_BTN'         => 'Hapus semua pesan sekarang',
	'ACP_ISAAC_SB_PURGE_CONFIRM'         => 'Apakah Anda yakin ingin menghapus semua pesan shoutbox secara permanen?',
	'ACP_ISAAC_SB_PURGED_SUCCESS'        => 'Berhasil menghapus %d pesan shoutbox.',
]);

