<?php
/**
 *
 * Isaac Shoutbox extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2026 Isaac Mor
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace isaac\shoutbox\notification\type;

use phpbb\controller\helper;
use phpbb\notification\type\base;
use phpbb\user_loader;

class mention extends base
{
	/** @var helper */
	protected $helper;

	/** @var user_loader */
	protected $user_loader;

	public function set_controller_helper(helper $helper)
	{
		$this->helper = $helper;
	}

	public function set_user_loader(user_loader $user_loader)
	{
		$this->user_loader = $user_loader;
	}

	public function get_type()
	{
		return 'isaac.shoutbox.notification.type.mention';
	}

	public static $notification_option = array(
		'lang'  => 'ISAAC_SB_NOTIFICATION_MENTION',
		'group' => 'NOTIFICATION_GROUP_MISCELLANEOUS',
	);

	public function is_available()
	{
		return $this->auth->acl_get('u_isaac_sb_view');
	}

	public static function get_item_id($data)
	{
		return (int) $data['item_id'];
	}

	public static function get_item_parent_id($data)
	{
		return (int) ($data['topic_id'] ?? 0);
	}

	public function find_users_for_notification($data, $options = array())
	{
		$options = array_merge(array(
			'ignore_users' => array(),
		), $options);

		$users = array();
		$target_ids = !empty($data['user_ids']) ? array_map('intval', (array) $data['user_ids']) : array();
		foreach ($target_ids as $uid)
		{
			if ($uid > 0 && $uid !== ANONYMOUS && $uid !== (int) $data['sender_id'])
			{
				$users[$uid] = $this->notification_manager->get_default_methods();
			}
		}

		return $this->check_user_notification_options(array_keys($users), $options);
	}

	public function users_to_query()
	{
		return array((int) $this->get_data('sender_id'));
	}

	public function get_avatar()
	{
		return $this->user_loader ? $this->user_loader->get_avatar((int) $this->get_data('sender_id'), false, true) : '';
	}

	public function get_title()
	{
		$this->language->add_lang('shoutbox', 'isaac/shoutbox');

		$sender_id = (int) $this->get_data('sender_id');
		$username = $this->user_loader ? $this->user_loader->get_username($sender_id, 'no_profile') : '';

		if (!empty($this->get_data('topic_title')))
		{
			return $this->language->lang(
				'ISAAC_SB_NOTIFY_MENTION_TOPIC',
				$username,
				(string) $this->get_data('topic_title')
			);
		}

		return $this->language->lang('ISAAC_SB_NOTIFY_MENTION_LOBBY', $username);
	}

	public function get_url()
	{
		$topic_id = (int) $this->get_data('topic_id');
		$post_id = (int) $this->get_data('post_id');
		if ($topic_id > 0 && $post_id > 0)
		{
			return append_sid("{$this->phpbb_root_path}viewtopic.{$this->php_ext}", "t={$topic_id}&p={$post_id}#p{$post_id}");
		}

		return $this->helper->route('isaac_shoutbox_page');
	}

	public function get_email_template()
	{
		return false;
	}

	public function get_email_template_variables()
	{
		return array();
	}

	public function create_insert_array($data, $pre_create_data = array())
	{
		$this->set_data('sender_id', (int) $data['sender_id']);
		$this->set_data('topic_id', (int) ($data['topic_id'] ?? 0));
		$this->set_data('post_id', (int) ($data['post_id'] ?? 0));
		$this->set_data('topic_title', (string) ($data['topic_title'] ?? ''));

		parent::create_insert_array($data, $pre_create_data);
	}
}
