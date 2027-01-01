<?php
/**
 *
 * Isaac Shoutbox extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2026 Isaac Mor
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace isaac\shoutbox\cron\task;

use phpbb\config\config;
use phpbb\cron\task\base;
use phpbb\db\driver\driver_interface;
use phpbb\log\log;
use phpbb\user;

class prune_messages extends base
{
	/** @var config */
	protected $config;

	/** @var driver_interface */
	protected $db;

	/** @var log */
	protected $log;

	/** @var user */
	protected $user;

	/** @var string */
	protected $messages_table;

	/** @var string */
	protected $reactions_table;

	public function __construct(
		config $config,
		driver_interface $db,
		log $log,
		user $user,
		$messages_table,
		$reactions_table
	)
	{
		$this->config = $config;
		$this->db = $db;
		$this->log = $log;
		$this->user = $user;
		$this->messages_table = $messages_table;
		$this->reactions_table = $reactions_table;
	}

	public function run()
	{
		$days = max(1, (int) ($this->config['isaac_sb_prune_days'] ?? 7));
		$cutoff = time() - ($days * 86400);

		$sql = 'SELECT msg_id
			FROM ' . $this->messages_table . '
			WHERE created_at < ' . (int) $cutoff;
		$result = $this->db->sql_query($sql);
		$pruned_ids = array();
		while ($row = $this->db->sql_fetchrow($result))
		{
			$pruned_ids[] = (int) $row['msg_id'];
		}
		$this->db->sql_freeresult($result);

		$deleted_count = 0;
		if (!empty($pruned_ids))
		{
			$sql = 'DELETE FROM ' . $this->reactions_table . '
				WHERE target_type = 0
					AND ' . $this->db->sql_in_set('target_id', $pruned_ids);
			$this->db->sql_query($sql);

			$sql = 'DELETE FROM ' . $this->messages_table . '
				WHERE ' . $this->db->sql_in_set('msg_id', $pruned_ids);
			$this->db->sql_query($sql);
			$deleted_count = (int) $this->db->sql_affectedrows();
		}

		if ($deleted_count > 0)
		{
			$this->log->add('admin', $this->user->data['user_id'], $this->user->ip, 'LOG_ISAAC_SB_PRUNED', false, [$deleted_count]);
		}

		$this->config->set('isaac_sb_prune_last_gc', time(), false);
	}

	public function is_runnable()
	{
		return (bool) ($this->config['isaac_sb_prune_enable'] ?? false);
	}

	public function should_run()
	{
		$last_run = (int) ($this->config['isaac_sb_prune_last_gc'] ?? 0);
		$interval = (int) ($this->config['isaac_sb_prune_gc'] ?? 86400);

		return $last_run < (time() - $interval);
	}
}
