<?php
/**
*
* @package phpBB Extension - LMDI Multilinks
* @copyright (c) 2017-2022 Pierre Duhem - LMDI
* @license http://opensource.org/licenses/gpl-2.0.php GNU General Public License v2
*
*/

namespace lmdi\multilinks\core;

/**
* When a link is shown: once, between two moments (start_time / end_time, Unix timestamps, 0 = no limit),
* or every year or every month, between two points (recur_start / recur_end) in the link's timezone.
*
* A point is "MM-DD HH:MM" every year and "DD HH:MM" every month. The window may wrap past the end
* of the year or month (1 December to 6 January, the 28th to the 3rd). A day the month does not have
* (the 31st, or 29 February outside leap years) means the month's last day. A time of 24:00 means the
* end of that day: an end date without a time is stored that way, so the end date is included.
*/
class schedule
{
	const ONCE = 0;
	const YEARLY = 1;
	const MONTHLY = 2;


	/**
	* Is this a timezone identifier PHP knows, such as "America/New_York"?
	*/
	public static function valid_timezone ($tz_name)
	{
		return is_string ($tz_name) && $tz_name !== ''
			&& in_array ($tz_name, \DateTimeZone::listIdentifiers(\DateTimeZone::ALL_WITH_BC), true);
	}


	/**
	* The link's timezone, or the fallback if it has none (or one PHP no longer knows).
	*/
	public static function timezone ($tz_name, \DateTimeZone $fallback)
	{
		return self::valid_timezone ($tz_name) ? new \DateTimeZone($tz_name) : $fallback;
	}


	/**
	* "MM-DD HH:MM" (every year) or "DD HH:MM" (every month) => array(month, day, hour, minute),
	* month 0 every month. False if it is not a valid point, e.g. 31 April.
	*/
	public static function parse_point ($recur, $point)
	{
		$recur = (int) $recur;
		if ($recur == self::YEARLY && preg_match('/^(\d{2})-(\d{2}) (\d{2}):(\d{2})$/', (string) $point, $m))
		{
			$parts = array((int) $m[1], (int) $m[2], (int) $m[3], (int) $m[4]);
			// Leap year, so 29 February is allowed
			if ($parts[0] < 1 || $parts[0] > 12 || $parts[1] > self::days_in_month($parts[0], 2024))
			{
				return false;
			}
		}
		else if ($recur == self::MONTHLY && preg_match('/^(\d{2}) (\d{2}):(\d{2})$/', (string) $point, $m))
		{
			$parts = array(0, (int) $m[1], (int) $m[2], (int) $m[3]);
		}
		else
		{
			return false;
		}
		if ($parts[1] < 1 || $parts[1] > 31 || $parts[2] > 24 || $parts[3] > 59 || ($parts[2] == 24 && $parts[3] != 0))
		{
			return false;
		}
		return $parts;
	}


	public static function format_point ($recur, $month, $day, $hour, $minute)
	{
		if ((int) $recur == self::YEARLY)
		{
			return sprintf('%02d-%02d %02d:%02d', $month, $day, $hour, $minute);
		}
		return sprintf('%02d %02d:%02d', $day, $hour, $minute);
	}


	/**
	* Is the link shown at $now? $row holds the link's start_time, end_time, recur, recur_start,
	* recur_end and time_zone; $fallback is the timezone for a repeating link without a usable one.
	*/
	public static function is_shown (array $row, $now, \DateTimeZone $fallback)
	{
		$recur = isset($row['recur']) ? (int) $row['recur'] : self::ONCE;
		if ($recur == self::ONCE)
		{
			$start = (int) $row['start_time'];
			$end = (int) $row['end_time'];
			return (!$start || $start <= $now) && (!$end || $end > $now);
		}

		$start = self::parse_point($recur, $row['recur_start']);
		$end = self::parse_point($recur, $row['recur_end']);
		if ($start === false || $end === false)
		{
			return false;
		}
		$timezone = self::timezone($row['time_zone'], $fallback);
		$local = new \DateTime('@' . (int) $now);
		$local->setTimezone($timezone);
		$year = (int) $local->format('Y');
		$month = (int) $local->format('n');

		// The two points in the current year (or month)
		$from = self::occurrence($recur, $start, $year, $month, $timezone);
		$until = self::occurrence($recur, $end, $year, $month, $timezone);
		$start_key = self::key($start);
		$end_key = self::key($end);
		if ($start_key < $end_key)
		{
			return $from <= $now && $now < $until;
		}
		if ($start_key > $end_key)
		{
			// Wraps past the end of the year (or month)
			return $now >= $from || $now < $until;
		}
		return false;
	}


	/**
	* Unix timestamp of a point in the given year (and month, every month), in the timezone.
	*/
	private static function occurrence ($recur, array $point, $year, $month, \DateTimeZone $timezone)
	{
		if ($recur == self::YEARLY)
		{
			$month = $point[0];
		}
		$day = min($point[1], self::days_in_month($month, $year));
		$date = new \DateTime('now', $timezone);
		$date->setDate($year, $month, $day);
		// 24:00 rolls over to the next day's midnight
		$date->setTime($point[2], $point[3], 0);
		return $date->getTimestamp();
	}


	/**
	* Sortable number for a point, to tell whether a window wraps.
	*/
	private static function key (array $point)
	{
		return (($point[0] * 100 + $point[1]) * 100 + $point[2]) * 100 + $point[3];
	}


	private static function days_in_month ($month, $year)
	{
		return (int) gmdate('t', gmmktime(0, 0, 0, $month, 1, $year));
	}
}
