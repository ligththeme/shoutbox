<?php
/**
 *
 * Isaac Shoutbox extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2026 Isaac Mor
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace isaac\shoutbox\acp;

class main_info
{
	public function module()
	{
		return [
			'filename' => '\isaac\shoutbox\acp\main_module',
			'title'    => 'ACP_ISAAC_SB_TITLE',
			'modes'    => [
				'settings' => [
					'title' => 'ACP_ISAAC_SB_SETTINGS',
					'auth'  => 'ext_isaac/shoutbox && acl_a_board',
					'cat'   => ['ACP_ISAAC_SB_TITLE'],
				],
			],
		];
	}
}
