<?php
/**
* @package phpBB Extension - LMDI Multilinks
* @copyright (c) 2017-2022 Pierre Duhem - LMDI
* @license http://opensource.org/licenses/gpl-2.0.php GNU General Public License v2
*
*/

namespace lmdi\multilinks\acp;

use lmdi\multilinks\core\schedule;

class multilinks_module
{

	public $u_action;
	protected $ext_path;
	protected $table;
	protected $page_title;


	public function main ($id, $mode)
	{
		global $language, $db, $template, $request, $phpbb_container, $table_prefix, $user;

		$this->ext_path = $phpbb_container->get('lmdi.multilinks.multilinks_path_helper')->get_ext_path_web ();

		$form_name = 'acp_multilinks';
		$this->table = $table_prefix . 'lmdi_multilinks';

		$language->add_lang ('acp_multilinks', 'lmdi/multilinks');
		$this->tpl_name = 'acp_multilinks_body';
		$this->page_title = $language->lang('ACP_MULTILINKS_TITLE');

		$ppap = $request->variable ('ppap', 0); // false = prepend, true = append

		$action = $request->variable ('action', '');

		// Deletion cancelled => plain display of data
		if ($action == 'delete' && $request->is_set_post('cancel'))
		{
			$action = '';
		}

		if ($request->is_set_post('submit'))
		{
			switch ($action)
			{
				case 'add' :
				case 'edit' :
					$action = 'save';
				break;
			}
		}

		if ($action)
		{
			switch ($action)
			{
				// Item transfer into the other table
				case 'transfer' :
					$token = $request->variable ('hash', '');
					if (check_link_hash ($token, $form_name))
					{
						$uid = (int) $request->variable('uid', -1);
						$var_ppap = (int) !$ppap;
						$sql = "UPDATE " . $this->table . " SET ppap = $var_ppap WHERE sort = $uid";
						$db->sql_query($sql);
						trigger_error($language->lang('MULTILINK_CONFIG_UPDATED') . adm_back_link($this->u_action));
					}
					else
					{
						trigger_error($language->lang('FORM_INVALID') . adm_back_link($this->u_action));
					}
					break;
				// Item deletion
				case 'delete' :
					if (confirm_box(true))
					{
						$uid = (int) $request->variable('uid', -1);
						$sql = "DELETE FROM " . $this->table . " WHERE sort = $uid";
						$db->sql_query($sql);
						trigger_error($language->lang('MULTILINK_CONFIG_UPDATED') . adm_back_link($this->u_action));
					}
					else
					{
						$uid = $request->variable('uid', -1);
						confirm_box(false, $language->lang('CONFIRM_OPERATION'), build_hidden_fields(array(
							'i' => $id,
							'mode' => $mode,
							'action' => $action,
							'uid' => $uid,
							))
						);
					}
					break;
				// Item edition
				case 'edit' :
					$uid = $request->variable('uid', -1);
					$sql = "SELECT * FROM " . $this->table . " WHERE sort = $uid";
					$result = $db->sql_query($sql);
					$row = $db->sql_fetchrow($result);
					$timezone = $this->link_timezone ($row['time_zone']);
					phpbb_timezone_select ($template, $user, $timezone->getName(), true);
					$template->assign_vars(array(
						'URL_ID'		=> $uid,
						'ANCHOR'		=> $row['anchor'],
						'TITLE'		=> $row['title'],
						'URL'		=> $row['url'],
						'ENABLED'		=> $row['enabled']==true ? 'CHECKED' : '',
						'GUESTS'		=> $row['guests']==true ? 'CHECKED' : '',
						'BLANK'		=> $row['blank']==true ? 'CHECKED' : '',
						'MLICON'		=> $row['icon'],
						'MLFILE'		=> $row['pict'],
						'ICON_YES'	=> $row['usicon']==true ? 'CHECKED' : '',
						'ICON_NO'		=> $row['usicon']==false ? 'CHECKED' : '',
						'FILE_YES'	=> $row['usfile']==true ? 'CHECKED' : '',
						'FILE_NO'		=> $row['usfile']==false ? 'CHECKED' : '',
						'PP_ACTION'	=> $this->u_action . '&amp;action=edit&amp;ppap='.$ppap,
						'S_ED_URL'	=> true,
						'S_ED_PP'	=> $ppap == 'pp' ? true : false,
						));
					$template->assign_vars($this->schedule_form_vars ($row, $timezone));
					$this->assign_date_options ();
					$db->sql_freeresult($result);
					break;
				// New item creation
				case 'add' :
					phpbb_timezone_select ($template, $user, $user->timezone->getName(), true);
					$template->assign_vars(array(
						'URL_ID'		=> -1,
						'ANCHOR'		=> '',
						'TITLE'		=> '',
						'URL'		=> '',
						'ENABLED'		=> '',
						'GUESTS'		=> '',
						'BLANK'		=> '',
						'MLICON'		=> '',
						'MLFILE'		=> '',
						'ICON_YES'	=> 'CHECKED',
						'ICON_NO'		=> '',
						'FILE_YES'	=> '',
						'FILE_NO'		=> 'CHECKED',
						'PP_ACTION'	=> $this->u_action . '&amp;action=add&amp;ppap='.$ppap,
						'S_ADD_URL'	=> true,
						'S_ADD_PP'	=> $ppap == 'pp' ? true : false,
						));
					$template->assign_vars($this->schedule_form_vars (array(
						'recur' => schedule::ONCE, 'start_time' => 0, 'end_time' => 0, 'recur_start' => '', 'recur_end' => '',
						), $user->timezone));
					$this->assign_date_options ();
					break;
				// Saving the new or edited item
				case 'save' :
					if (!check_form_key($form_name))
					{
						trigger_error($language->lang('FORM_INVALID') . adm_back_link($this->u_action));
					}
					$this->validation_data ($ppap);
					break;
				// Moving records up and down
				case 'move_up':
					$uid = $request->variable ('uid', 0);
					$pid = $request->variable ('pid', 0);
					$sql1 = "UPDATE " . $this->table . " SET sort = 0 WHERE sort = $uid";
					$sql2 = "UPDATE " . $this->table . " SET sort = $uid WHERE sort = $pid";
					$sql3 = "UPDATE " . $this->table . " SET sort = $pid WHERE sort = 0";
					$db->sql_query($sql1);
					$db->sql_query($sql2);
					$db->sql_query($sql3);
					// Message with link back to the main ACP page
					trigger_error($language->lang('MULTILINK_CONFIG_UPDATED') . adm_back_link($this->u_action));
					break;
				case 'move_down':
					$uid = $request->variable ('uid', 0);
					$nid = $request->variable ('nid', 0);
					$sql1 = "UPDATE " . $this->table . " SET sort = 0 WHERE sort = $uid";
					$sql2 = "UPDATE " . $this->table . " SET sort = $uid WHERE sort = $nid";
					$sql3 = "UPDATE " . $this->table . " SET sort = $nid WHERE sort = 0";
					$db->sql_query($sql1);
					$db->sql_query($sql2);
					$db->sql_query($sql3);
					trigger_error($language->lang('MULTILINK_CONFIG_UPDATED') . adm_back_link($this->u_action));
					break;
			}
		}
		// Default action = display
		else
		{
			$this->assign_block_vars ('mlpp', 0 /* _PP_ */, $form_name);
			$this->assign_block_vars ('mlap', 1 /* _AP_ */, $form_name);
			$pict = $this->ext_path . 'adm/style/icon_trans.gif';
			$pict_no = $this->ext_path . 'adm/style/icon_trans_disabled.gif';
			$alt_str = $language->lang('ACP_ML_TRANSFER');
			$template->assign_vars(array(
				'PP_ACTION'		=> $this->u_action . '&amp;action=add&amp;ppap=0', // _PP_
				'AP_ACTION'		=> $this->u_action . '&amp;action=add&amp;ppap=1', // _AP_
				'S_CONFIG_PAGE'	=> true,
				'U_ACTION'		=> $this->u_action,
				'ICON_ML_TRANSFER'	=> "<img src=\"$pict\" alt=\"$alt_str\" title=\"$alt_str\" />",
				'ICON_ML_TRANSNO'	=> "<img src=\"$pict_no\" alt=\"$alt_str\" title=\"$alt_str\" />",
				));
		}
		add_form_key ($form_name);
	}


	private function assign_block_vars ($block, $ppap, $form_name)
	{
		global $template, $db;

		$sql = "SELECT * FROM " . $this->table . " WHERE ppap = $ppap ORDER BY enabled DESC, sort";
		$result = $db->sql_query($sql);
		// Compute the set of ids
		$idset = array();
		while ($row = $db->sql_fetchrow($result))
		{
			$uid = $row['sort'];
			$idset[] = $uid;
		}
		// Rewind the result
		$db->sql_rowseek (0, $result);
		// Compute the table lines
		$cpteur = 0;
		$nb = count ($idset);
		$idset[] = -1;
		while ($row = $db->sql_fetchrow($result))
		{
			$uid = $row['sort'];
			$str_pid = "&amp;pid=";
			$str_nid = "&amp;nid=";
			if ($cpteur)
			{
				$pid = $idset[$cpteur - 1];
				$str_pid .= $pid;
			}
			if ($cpteur < $nb)
			{
				$nid = $idset[$cpteur + 1];
				$str_nid .= $nid;
			}
			$str_checked = "<input type='checkbox' name='enabled' checked disabled>";
			$str_unchecked = "<input type='checkbox' name='enabled' disabled>";
			$template->assign_block_vars($block, array(
				'NAME'			=> $row['anchor'],
				'TITLE'			=> $row['title'],
				'URL'			=> $row['url'],
				'ENABLED'			=> $row['enabled'] ? $str_checked : $str_unchecked,
				'GUESTS'			=> $row['guests'] ? $str_checked : $str_unchecked,
				'BLANK'			=> $row['blank'] ? $str_checked : $str_unchecked,
				'SCHEDULE'		=> $this->schedule_text ($row),
				'SCHEDULE_STATE'	=> $this->schedule_state ($row),
				'U_ML_MOVE_UP'		=> $this->u_action . "&amp;action=move_up&amp;ppap=$ppap&amp;uid=$uid$str_pid&amp;hash=" . generate_link_hash($form_name),
				'U_ML_MOVE_DOWN'	=> $this->u_action . "&amp;action=move_down&amp;ppap=$ppap&amp;uid=$uid$str_nid&amp;hash=" . generate_link_hash($form_name),
				'U_ML_EDIT'		=> $this->u_action . "&amp;action=edit&amp;ppap=$ppap&amp;uid=$uid",
				'U_ML_DELETE'		=> $this->u_action . "&amp;action=delete&amp;ppap=$ppap&amp;uid=$uid",
				'U_ML_TRANSFER'	=> $this->u_action . "&amp;action=transfer&amp;ppap=$ppap&amp;uid=$uid&amp;hash=" . generate_link_hash($form_name),
				'U_ML_TRANSNO'		=> '',
				));
			$cpteur ++;
		}
		$db->sql_freeresult($result);
	}


	private function sanity_check ($var, $length)
	{
		global $db;
		$var = trim ($var);
		$var = substr ($var, 0, $length);
		$var = $db->sql_escape ($var);
		return ($var);
	}


	/**
	* Timezone a link's times were entered in: the one stored with the link,
	* or the admin's own if there is none (or it is no longer known to PHP).
	*/
	private function link_timezone ($tz_name)
	{
		global $user;

		return schedule::timezone ($tz_name, $user->timezone);
	}


	/**
	* Timezone of a repeating link that has no usable one: the board's, as on the board itself.
	*/
	private function board_timezone ()
	{
		global $config;

		return schedule::timezone (isset($config['board_timezone']) ? $config['board_timezone'] : '', new \DateTimeZone('UTC'));
	}


	/**
	* Form values for a link's schedule: the repeat mode, and for each side a date (once),
	* or a day and month (every year) or a day (every month), and a time.
	*/
	private function schedule_form_vars (array $row, \DateTimeZone $timezone)
	{
		$recur = (int) $row['recur'];
		$vars = array('RECUR' => $recur);
		foreach (array('START' => array('start_time', 'recur_start'), 'END' => array('end_time', 'recur_end')) as $side => $columns)
		{
			$vars[$side . '_DATE'] = '';
			$vars[$side . '_TIME'] = '';
			$vars[$side . '_DAY'] = '';
			$vars[$side . '_MONTH'] = '';
			$is_end = $side == 'END';
			if ($recur == schedule::ONCE)
			{
				$time = (int) $row[$columns[0]];
				$whole_day = $time && $this->time_to_input ($time, $timezone, 'H:i') === '00:00';
				if ($whole_day && $is_end)
				{
					// Ends at midnight: shown through the day before
					$date = new \DateTime('@' . $time);
					$date->setTimezone($timezone);
					$date->modify('-1 day');
					$time = $date->getTimestamp();
				}
				$vars[$side . '_DATE'] = $this->time_to_input ($time, $timezone, 'Y-m-d');
				$vars[$side . '_TIME'] = $whole_day ? '' : $this->time_to_input ($time, $timezone, 'H:i');
			}
			else if (($point = schedule::parse_point ($recur, $row[$columns[1]])) !== false)
			{
				$vars[$side . '_MONTH'] = $point[0] ? $point[0] : '';
				$vars[$side . '_DAY'] = $point[1];
				$vars[$side . '_TIME'] = $this->is_whole_day ($point, $is_end) ? '' : sprintf('%02d:%02d', $point[2], $point[3]);
			}
		}
		return $vars;
	}


	/**
	* Options of the day and month lists, with the board's month names.
	*/
	private function assign_date_options ()
	{
		global $template;

		for ($month = 1; $month <= 12; $month++)
		{
			$template->assign_block_vars('ml_months', array('VALUE' => $month, 'LABEL' => $this->month_name ($month)));
		}
		for ($day = 1; $day <= 31; $day++)
		{
			$template->assign_block_vars('ml_days', array('VALUE' => $day));
		}
	}


	private function month_name ($month)
	{
		global $language;

		return $language->lang(array('datetime', gmdate('F', gmmktime(0, 0, 0, (int) $month, 1, 2024))));
	}


	/**
	* A time input's value => array(hour, minute). Empty means midnight; false if it is not a time.
	*/
	private function parse_time_input ($time)
	{
		$time = trim ($time);
		if ($time === '')
		{
			return array(0, 0);
		}
		if (!preg_match('/^(\d{1,2}):(\d{2})(?::\d{2})?$/', $time, $m) || (int) $m[1] > 23 || (int) $m[2] > 59)
		{
			return false;
		}
		return array((int) $m[1], (int) $m[2]);
	}


	/**
	* A point of a repeating schedule, e.g. "1 December, 00:00" or "day 3, 00:00".
	*/
	private function point_text ($recur, array $point, $is_end)
	{
		global $language;

		$time = sprintf('%02d:%02d', $point[2], $point[3]);
		$whole_day = $this->is_whole_day ($point, $is_end);
		if ($recur == schedule::YEARLY)
		{
			return $whole_day ? $language->lang('ML_SCHEDULE_DAY_MONTH', $point[1], $this->month_name ($point[0]))
				: $language->lang('ML_SCHEDULE_DAY_MONTH_TIME', $point[1], $this->month_name ($point[0]), $time);
		}
		return $whole_day ? $language->lang('ML_SCHEDULE_DAY_OF_MONTH', $point[1])
			: $language->lang('ML_SCHEDULE_DAY_OF_MONTH_TIME', $point[1], $time);
	}


	/**
	* A start at 00:00 or an end at 24:00 covers the whole day, so it is shown as just the date.
	*/
	private function is_whole_day (array $point, $is_end)
	{
		return $is_end ? ($point[2] == 24 && $point[3] == 0) : ($point[2] == 0 && $point[3] == 0);
	}


	/**
	* A moment of a link shown once: the date alone for a start at midnight, or for an end at
	* midnight the day before (the last day shown); otherwise date and time.
	*/
	private function once_text ($time, \DateTimeZone $timezone, $is_end)
	{
		global $user, $language;

		$date = $user->create_datetime('@' . (int) $time);
		$date->setTimezone($timezone);
		if ($date->format('H:i', true) !== '00:00')
		{
			return $date->format('', true);
		}
		if ($is_end)
		{
			$date->modify('-1 day');
		}
		return $date->format($language->lang('ML_SCHEDULE_DATE_FORMAT'), true);
	}


	/**
	* Unix timestamp => value of a date input ('Y-m-d') or a time input ('H:i'), in the given timezone.
	* 0 (no limit) gives an empty field.
	*/
	private function time_to_input ($time, \DateTimeZone $timezone, $format)
	{
		$time = (int) $time;
		if (!$time)
		{
			return '';
		}
		$date = new \DateTime('@' . $time);
		$date->setTimezone($timezone);
		return $date->format($format);
	}


	/**
	* Value of a datetime-local input, in the given timezone => Unix timestamp.
	* Returns 0 for an empty field (no limit) and false if the value is not a valid date.
	* Also accepts a space instead of the "T", for browsers which show a plain text field.
	*/
	private function input_to_time ($value, \DateTimeZone $timezone)
	{
		$value = trim ($value);
		if ($value === '')
		{
			return 0;
		}
		$value = str_replace (' ', 'T', $value);
		foreach (array('Y-m-d\TH:i:s', 'Y-m-d\TH:i') as $format)
		{
			$date = \DateTime::createFromFormat('!' . $format, $value, $timezone);
			// The round trip rejects overflowing values such as 2027-02-31
			if ($date !== false && $date->format($format) === $value)
			{
				return $date->getTimestamp();
			}
		}
		return false;
	}


	/**
	* Values of a date input and a time input, in the given timezone => Unix timestamp.
	* An empty time means the start of the day, or for an end the end of the day (the next midnight),
	* so the end date is included. Returns 0 when both are empty (no limit), null for a time without
	* a date, and false if they do not make a valid date and time.
	*/
	private function inputs_to_time ($date, $time, \DateTimeZone $timezone, $is_end = false)
	{
		$date = trim ($date);
		$time = trim ($time);
		if ($date === '' && $time === '')
		{
			return 0;
		}
		if ($date === '')
		{
			return null;
		}
		// Only a date and a time each: a date field holding a time as well is refused
		if (strpos ($date, ' ') !== false || strpos ($date, 'T') !== false || strpos ($time, ' ') !== false)
		{
			return false;
		}
		$result = $this->input_to_time ($date . 'T' . ($time === '' ? '00:00' : $time), $timezone);
		if ($result !== false && $time === '' && $is_end)
		{
			$end = new \DateTime('@' . $result);
			$end->setTimezone($timezone);
			$end->modify('+1 day');
			$result = $end->getTimestamp();
		}
		return $result;
	}


	/**
	* Display window for the list of links, in the link's timezone,
	* e.g. "From 1 Feb 2027 until 1 May 2027 (America/New_York)".
	*/
	private function schedule_text (array $row)
	{
		global $language;

		$recur = (int) $row['recur'];
		if ($recur != schedule::ONCE)
		{
			$start = schedule::parse_point ($recur, $row['recur_start']);
			$end = schedule::parse_point ($recur, $row['recur_end']);
			if ($start === false || $end === false)
			{
				return $language->lang('ML_SCHEDULE_INVALID');
			}
			$text = $language->lang($recur == schedule::YEARLY ? 'ML_SCHEDULE_YEARLY' : 'ML_SCHEDULE_MONTHLY',
				$this->point_text ($recur, $start, false), $this->point_text ($recur, $end, true));
			return $language->lang('ML_SCHEDULE_IN_TIMEZONE', $text, schedule::timezone ($row['time_zone'], $this->board_timezone ())->getName());
		}

		$start = (int) $row['start_time'];
		$end = (int) $row['end_time'];
		$timezone = $this->link_timezone ($row['time_zone']);
		if ($start && $end)
		{
			$text = $language->lang('ML_SCHEDULE_BETWEEN', $this->once_text ($start, $timezone, false), $this->once_text ($end, $timezone, true));
		}
		else if ($start)
		{
			$text = $language->lang('ML_SCHEDULE_FROM', $this->once_text ($start, $timezone, false));
		}
		else if ($end)
		{
			$text = $language->lang('ML_SCHEDULE_UNTIL', $this->once_text ($end, $timezone, true));
		}
		else
		{
			return $language->lang('ML_SCHEDULE_ALWAYS');
		}
		return $language->lang('ML_SCHEDULE_IN_TIMEZONE', $text, $timezone->getName());
	}


	/**
	* Where the link stands in its display window right now: '' (inside it), or for a link
	* shown once the "not yet" or "ended" text, and for a repeating one the "not now" text.
	*/
	private function schedule_state (array $row)
	{
		global $language;

		$now = time();
		if ((int) $row['recur'] != schedule::ONCE)
		{
			return schedule::is_shown ($row, $now, $this->board_timezone ()) ? '' : $language->lang('ML_SCHEDULE_OFF_NOW');
		}
		$start = (int) $row['start_time'];
		$end = (int) $row['end_time'];
		if ($end && $end <= $now)
		{
			return $language->lang('ML_SCHEDULE_ENDED');
		}
		if ($start > $now)
		{
			return $language->lang('ML_SCHEDULE_UPCOMING');
		}
		return '';
	}


	private function validation_data ($ppap)
	{
		global $request, $db, $language;

		$uid = $request->variable('uid', -1);
		$anchor = $request->variable ('ml_anchor', '', true);
		$anchor = $this->sanity_check ($anchor, 32);
		$title = $request->variable ('ml_title', '', true);
		$title = $this->sanity_check ($title, 64);
		$icon = $request->variable ('ml_icon', '', true);
		$icon = $this->sanity_check ($icon, 32);
		$pict = $request->variable ('ml_file', '', true);
		$pict = $this->sanity_check ($pict, 512);
		$url = $request->variable ('ml_url', '', true);
		$url = $this->sanity_check ($url, 512);
		$enabled = (int) $request->variable('ml_enabled', false);
		$guests = (int) $request->variable('ml_guests', false);
		$blank = (int) $request->variable('ml_blank', false);
		$use_icon = (int) $request->variable('use_icon', false);
		$use_file = (int) $request->variable('use_file', false);
		$tz_name = $request->variable('ml_timezone', '');
		if (!schedule::valid_timezone ($tz_name))
		{
			trigger_error($language->lang('ACP_ML_TIMEZONE_INVALID') . adm_back_link($this->u_action), E_USER_WARNING);
		}
		$timezone = new \DateTimeZone($tz_name);
		$tz_name = $db->sql_escape ($tz_name);
		$sort = $uid;
		$recur = (int) $request->variable('ml_recur', schedule::ONCE);
		if (!in_array ($recur, array(schedule::ONCE, schedule::YEARLY, schedule::MONTHLY), true))
		{
			$recur = schedule::ONCE;
		}
		$sides = array('ml_start' => 'ACP_MULTILINK_START', 'ml_end' => 'ACP_MULTILINK_END');
		$times = array('ml_start' => 0, 'ml_end' => 0);
		$points = array('ml_start' => '', 'ml_end' => '');
		// Every year / every month: a day (and month) and an optional time (midnight) on both sides
		foreach ($recur == schedule::ONCE ? array() : $sides as $field => $label)
		{
			$day = (int) $request->variable($field . '_day', 0);
			$month = $recur == schedule::YEARLY ? (int) $request->variable($field . '_month', 0) : 0;
			if (!$day || ($recur == schedule::YEARLY && !$month))
			{
				trigger_error($language->lang($recur == schedule::YEARLY ? 'ACP_ML_RECUR_NEED_DAY_MONTH' : 'ACP_ML_RECUR_NEED_DAY', $language->lang($label)) . adm_back_link($this->u_action), E_USER_WARNING);
			}
			$time = $request->variable($field . '_time', '', true);
			// No time: from the start of the day, or until the end of it (24:00)
			$hour_minute = (trim ($time) === '' && $field == 'ml_end') ? array(24, 0) : $this->parse_time_input ($time);
			if ($hour_minute === false)
			{
				trigger_error($language->lang('ACP_ML_TIME_INVALID', $time) . adm_back_link($this->u_action), E_USER_WARNING);
			}
			$points[$field] = schedule::format_point ($recur, $month, $day, $hour_minute[0], $hour_minute[1]);
			if (schedule::parse_point ($recur, $points[$field]) === false)
			{
				trigger_error($language->lang('ACP_ML_DAY_INVALID', $day . ' ' . $this->month_name ($month)) . adm_back_link($this->u_action), E_USER_WARNING);
			}
		}
		if ($recur != schedule::ONCE && $points['ml_start'] === $points['ml_end'])
		{
			trigger_error($language->lang('ACP_ML_RECUR_SAME') . adm_back_link($this->u_action), E_USER_WARNING);
		}
		// Once: a date (and optional time, midnight by default) that parses, and the end after the start
		foreach ($recur == schedule::ONCE ? $sides : array() as $field => $label)
		{
			$date = $request->variable($field . '_date', '', true);
			$time = $request->variable($field . '_time', '', true);
			$times[$field] = $this->inputs_to_time ($date, $time, $timezone, $field == 'ml_end');
			if ($times[$field] === null)
			{
				trigger_error($language->lang('ACP_ML_TIME_WITHOUT_DATE', $language->lang($label)) . adm_back_link($this->u_action), E_USER_WARNING);
			}
			if ($times[$field] === false)
			{
				trigger_error($language->lang('ACP_ML_DATE_INVALID', trim ($date . ' ' . $time)) . adm_back_link($this->u_action), E_USER_WARNING);
			}
		}
		$start_time = $times['ml_start'];
		$end_time = $times['ml_end'];
		$recur_start = $db->sql_escape ($points['ml_start']);
		$recur_end = $db->sql_escape ($points['ml_end']);
		if ($start_time && $end_time && $end_time <= $start_time)
		{
			trigger_error($language->lang('ACP_ML_END_BEFORE_START') . adm_back_link($this->u_action), E_USER_WARNING);
		}
		// Using icon by default
		if (!$use_file && !$use_icon)
		{
			$use_icon = 1;
		}
		// Default icons if empty
		if (empty ($icon))
		{
			$icon = 'fa-external-link';
		}
		// FA icon without the 'fa-' prefix
		if (!empty ($icon))
		{
			if (substr ($icon, 0, 3) != 'fa-')
			{
				$icon = 'fa-' . $icon;
			}
		}
		if ($uid == -1)
		{
			$sql = "INSERT INTO ". $this->table ."
				(anchor, title, icon, pict, url, ppap, enabled, blank, usicon, usfile, guests, start_time, end_time, time_zone, recur, recur_start, recur_end)
				VALUES ('$anchor', '$title', '$icon', '$pict', '$url', $ppap, $enabled, $blank, $use_icon, $use_file, $guests, $start_time, $end_time, '$tz_name', $recur, '$recur_start', '$recur_end')";
			$db->sql_query($sql);
			$uid = $db->sql_nextid();
			$sql = "UPDATE " . $this->table . " SET sort = $uid WHERE item_id = $uid";
			$db->sql_query($sql);
		}
		else
		{
			$sql  = "UPDATE ". $this->table ." SET
				anchor = '$anchor',
				title = '$title',
				icon = '$icon',
				pict = '$pict',
				url = '$url',
				ppap = '$ppap',
				enabled = $enabled,
				blank = $blank,
				usicon = $use_icon,
				usfile = $use_file,
				guests = $guests,
				start_time = $start_time,
				end_time = $end_time,
				time_zone = '$tz_name',
				recur = $recur,
				recur_start = '$recur_start',
				recur_end = '$recur_end'
				WHERE sort = $uid";
			$db->sql_query($sql);
		}
		trigger_error($language->lang('MULTILINK_CONFIG_UPDATED') . adm_back_link($this->u_action));
	}
}
