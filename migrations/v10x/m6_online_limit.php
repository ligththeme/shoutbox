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

class m6_online_limit extends \phpbb\db\migration\migration
{
	public static function depends_on()
	{
		return array('\isaac\shoutbox\migrations\v10x\m5_reactions');
	}

	public function effectively_installed()
	{
		return isset($this->config['isaac_sb_online_limit']);
	}

	public function update_data()
	{
		return array(
			array('config.add', array('isaac_sb_online_limit', 100)),
		);
	}
}
