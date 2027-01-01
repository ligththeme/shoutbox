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
	'ACP_ISAAC_SB_SETTINGS'              => 'Pengaturan Shoutbox',
	'ACP_ISAAC_SB_SETTINGS_EXPLAIN'      => 'Konfigurasikan opsi tampilan, kecepatan penyegaran, perlindungan anti-banjir pesan, reaksi emoji, dan pembersihan pesan untuk shoutbox.',

	'ACP_ISAAC_SB_DISPLAY_SECTION'       => 'Pengaturan Tampilan & Penyegaran',
	'ACP_ISAAC_SB_POSITION'              => 'Posisi shoutbox di halaman indeks',
	'ACP_ISAAC_SB_POSITION_EXPLAIN'      => 'Pilih di mana shoutbox ditampilkan pada halaman indeks forum.',
	'ACP_ISAAC_SB_POS_TOP'               => 'Atas (di atas daftar forum)',
	'ACP_ISAAC_SB_POS_BOTTOM'            => 'Bawah (di bawah daftar forum)',
	'ACP_ISAAC_SB_POS_HIDDEN'            => 'Tersembunyi (jangan tampilkan di halaman indeks)',
	'ACP_ISAAC_SB_HEIGHT'                => 'Tinggi area pesan (px)',
	'ACP_ISAAC_SB_HEIGHT_EXPLAIN'        => 'Tinggi jendela obrolan yang dapat digulir dalam piksel (350–850, bawaan: 400).',
	'ACP_ISAAC_SB_REFRESH'               => 'Interval penyegaran otomatis (detik)',
	'ACP_ISAAC_SB_REFRESH_EXPLAIN'       => 'Seberapa sering klien memeriksa pesan baru (2–60 detik, bawaan: 5).',
	'ACP_ISAAC_SB_ONLINE_LIMIT'          => 'Maksimum pengguna daring yang ditampilkan',
	'ACP_ISAAC_SB_ONLINE_LIMIT_EXPLAIN'  => 'Jumlah maksimum pengguna yang ditampilkan di bilah sisi daring (20–500, bawaan: 100). Penghitung di tajuk tetap menampilkan jumlah total.',
	'ACP_ISAAC_SB_DATEFORMAT'            => 'Format tanggal bawaan',
	'ACP_ISAAC_SB_DATEFORMAT_EXPLAIN'    => 'Format tanggal dan waktu bawaan yang ditampilkan di samping pesan shoutbox.',
	'ACP_ISAAC_SB_REACTIONS'             => 'Reaksi emoji yang diizinkan',
	'ACP_ISAAC_SB_REACTIONS_EXPLAIN'     => 'Daftar emoji Unicode yang dipisahkan spasi yang dapat diklik pengguna untuk bereaksi di bawah pesan dan postingan topik (hingga 24 emoji). Biarkan kosong untuk menonaktifkan reaksi.',

	'ACP_ISAAC_SB_SECURITY_SECTION'      => 'Anti-Banjir Pesan & Batasan',
	'ACP_ISAAC_SB_FLOOD_INTERVAL'        => 'Interval anti-banjir pesan (detik)',
	'ACP_ISAAC_SB_FLOOD_INTERVAL_EXPLAIN'=> 'Jeda minimum yang diperlukan antara pesan berurutan dari pengguna yang sama (0 untuk menonaktifkan).',
	'ACP_ISAAC_SB_MAX_LENGTH'            => 'Panjang maksimum pesan',
	'ACP_ISAAC_SB_MAX_LENGTH_EXPLAIN'    => 'Jumlah maksimum karakter yang diizinkan per pesan (50–5000, bawaan: 500).',

	'ACP_ISAAC_SB_PRUNE_SECTION'         => 'Pembersihan Otomatis & Manual',
	'ACP_ISAAC_SB_PRUNE_ENABLE'          => 'Aktifkan pembersihan otomatis',
	'ACP_ISAAC_SB_PRUNE_DAYS'            => 'Hapus pesan yang lebih lama dari (hari)',
	'ACP_ISAAC_SB_PURGE_NOW'             => 'Hapus semua pesan shoutbox',
	'ACP_ISAAC_SB_PURGE_NOW_EXPLAIN'     => 'Menghapus secara permanen setiap pesan dari tabel basis data shoutbox.',
	'ACP_ISAAC_SB_PURGE_NOW_BTN'         => 'Hapus semua pesan sekarang',
	'ACP_ISAAC_SB_PURGE_CONFIRM'         => 'Apakah Anda yakin ingin menghapus semua pesan shoutbox secara permanen?',
	'ACP_ISAAC_SB_PURGED_SUCCESS'        => 'Berhasil menghapus %d pesan shoutbox.',
));
