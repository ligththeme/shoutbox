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

class m5_topic_rooms extends \phpbb\db\migration\migration
{
	public function effectively_installed()
	{
		return $this->db_tools->sql_column_exists($this->table_prefix . 'isaac_shoutbox_messages', 'topic_id');
	}

	public static function depends_on()
	{
		return ['\isaac\shoutbox\migrations\v10x\m4_status_until'];
	}

	public function update_schema()
	{
		return [
			'add_columns' => [
				$this->table_prefix . 'isaac_shoutbox_messages' => [
					'topic_id' => ['UINT', 0],
				],
			],
			'add_index' => [
				$this->table_prefix . 'isaac_shoutbox_messages' => [
					'topic_msg' => ['topic_id', 'msg_id'],
				],
			],
		];
	}

	public function revert_schema()
	{
		return [
			'drop_keys' => [
				$this->table_prefix . 'isaac_shoutbox_messages' => [
					'topic_msg',
				],
			],
			'drop_columns' => [
				$this->table_prefix . 'isaac_shoutbox_messages' => [
					'topic_id',
				],
			],
		];
	}
}
