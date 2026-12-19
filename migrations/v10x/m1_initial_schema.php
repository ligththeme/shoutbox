<?php
/**
 *
 * Isaac Shoutbox extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2026 Isaac Mor
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace isaac\shoutbox\migrations\v10x;

class m1_initial_schema extends \phpbb\db\migration\migration
{
	public function effectively_installed()
	{
		return $this->db_tools->sql_table_exists($this->table_prefix . 'isaac_shoutbox_messages')
			&& $this->db_tools->sql_column_exists($this->table_prefix . 'users', 'user_isaac_sb_dateformat');
	}

	public static function depends_on()
	{
		return ['\phpbb\db\migration\data\v330\v330'];
	}

	public function update_schema()
	{
		return [
			'add_tables' => [
				$this->table_prefix . 'isaac_shoutbox_messages' => [
					'COLUMNS' => [
						'msg_id'          => ['UINT', null, 'auto_increment'],
						'user_id'         => ['UINT', 0],
						'created_at'      => ['TIMESTAMP', 0],
						'message_text'    => ['MTEXT_UNI', ''],
						'bbcode_uid'      => ['VCHAR:8', ''],
						'bbcode_bitfield' => ['VCHAR:255', ''],
						'bbcode_options'  => ['UINT:11', 7],
					],
					'PRIMARY_KEY' => 'msg_id',
					'KEYS'        => [
						'created_at' => ['INDEX', 'created_at'],
						'user_id'    => ['INDEX', 'user_id'],
					],
				],
			],
			'add_columns' => [
				$this->table_prefix . 'users' => [
					'user_isaac_sb_dateformat' => ['VCHAR:30', ''],
				],
			],
		];
	}

	public function revert_schema()
	{
		return [
			'drop_columns' => [
				$this->table_prefix . 'users' => [
					'user_isaac_sb_dateformat',
				],
			],
			'drop_tables' => [
				$this->table_prefix . 'isaac_shoutbox_messages',
			],
		];
	}
}
