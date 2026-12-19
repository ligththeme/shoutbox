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

class main_module
{
	public $page_title;
	public $tpl_name;
	public $u_action;

	public function main($id, $mode)
	{
		global $phpbb_container;

		/** @var \isaac\shoutbox\core\acp_helper $acp_helper */
		$acp_helper = $phpbb_container->get('isaac.shoutbox.acp_helper');

		$this->tpl_name = 'acp_shoutbox_settings';
		$this->page_title = $acp_helper->get_page_title();

		$acp_helper->handle_settings($this->u_action);
	}
}
