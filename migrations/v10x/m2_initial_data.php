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

class m2_initial_data extends \phpbb\db\migration\migration
{
	public static function depends_on()
	{
		return ['\isaac\shoutbox\migrations\v10x\m1_initial_schema'];
	}

	public function update_data()
	{
		$data = [
			['config.add', ['isaac_sb_position', 'bottom']],
			['config.add', ['isaac_sb_height', 250]],
			['config.add', ['isaac_sb_refresh', 5]],
			['config.add', ['isaac_sb_flood_interval', 3]],
			['config.add', ['isaac_sb_max_length', 500]],
			['config.add', ['isaac_sb_dateformat', '|M d Y| H:i']],
			['config.add', ['isaac_sb_prune_enable', 1]],
			['config.add', ['isaac_sb_prune_days', 7]],
			['config.add', ['isaac_sb_prune_last_gc', 0, true]],
			['config.add', ['isaac_sb_prune_gc', 86400]],

			['permission.add', ['u_isaac_sb_view']],
			['permission.add', ['u_isaac_sb_post']],
			['permission.add', ['u_isaac_sb_quote']],
			['permission.add', ['u_isaac_sb_bbcode']],
			['permission.add', ['u_isaac_sb_edit']],
			['permission.add', ['u_isaac_sb_delete']],
			['permission.add', ['m_isaac_sb_edit']],
			['permission.add', ['m_isaac_sb_delete']],

			['module.add', [
				'acp',
				'ACP_CAT_DOT_MODS',
				'ACP_ISAAC_SB_TITLE',
			]],
			['module.add', [
				'acp',
				'ACP_ISAAC_SB_TITLE',
				[
					'module_basename' => '\isaac\shoutbox\acp\main_module',
					'modes'           => ['settings'],
				],
			]],
		];

		$role_permissions = [
			'ROLE_MOD_FULL'       => ['m_isaac_sb_edit', 'm_isaac_sb_delete'],
			'ROLE_MOD_STANDARD'   => ['m_isaac_sb_edit', 'm_isaac_sb_delete'],
			'ROLE_FORUM_FULL'     => ['u_isaac_sb_view', 'u_isaac_sb_post', 'u_isaac_sb_quote', 'u_isaac_sb_bbcode', 'u_isaac_sb_edit', 'u_isaac_sb_delete'],
			'ROLE_FORUM_STANDARD' => ['u_isaac_sb_view', 'u_isaac_sb_post', 'u_isaac_sb_quote', 'u_isaac_sb_bbcode'],
		];

		foreach ($role_permissions as $role => $perms)
		{
			if ($this->role_exists($role))
			{
				foreach ($perms as $perm)
				{
					$data[] = ['permission.permission_set', [$role, $perm]];
				}
			}
		}

		return $data;
	}

	protected function role_exists($role_name)
	{
		$sql = 'SELECT role_id
			FROM ' . ACL_ROLES_TABLE . "
			WHERE role_name = '" . $this->db->sql_escape($role_name) . "'";
		$result = $this->db->sql_query_limit($sql, 1);
		$role_id = (int) $this->db->sql_fetchfield('role_id');
		$this->db->sql_freeresult($result);

		return $role_id > 0;
	}
}
