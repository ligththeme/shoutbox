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

class m5_reactions extends \phpbb\db\migration\migration
{
	public static function depends_on()
	{
		return array('\isaac\shoutbox\migrations\v10x\m4_status_until');
	}

	public function effectively_installed()
	{
		return $this->db_tools->sql_table_exists($this->table_prefix . 'isaac_shoutbox_reactions')
			&& isset($this->config['isaac_sb_reactions']);
	}

	public function update_schema()
	{
		return array(
			'add_tables' => array(
				$this->table_prefix . 'isaac_shoutbox_reactions' => array(
					'COLUMNS' => array(
						'reaction_id' => array('UINT', null, 'auto_increment'),
						'target_type' => array('TINT:1', 0),
						'target_id'   => array('UINT', 0),
						'user_id'     => array('UINT', 0),
						'emoji'       => array('VCHAR:64', ''),
						'created_at'  => array('TIMESTAMP', 0),
					),
					'PRIMARY_KEY' => 'reaction_id',
					'KEYS' => array(
						'target_idx' => array('INDEX', array('target_type', 'target_id')),
						'user_idx'   => array('INDEX', array('user_id')),
					),
				),
			),
		);
	}

	public function revert_schema()
	{
		return array(
			'drop_tables' => array(
				$this->table_prefix . 'isaac_shoutbox_reactions',
			),
		);
	}

	public function update_data()
	{
		return array(
			array('config.add', array('isaac_sb_reactions', '1f44d 2764-fe0f 1f602 1f62e 1f622 1f525 1f44f 1f44e')),
		);
	}
}
