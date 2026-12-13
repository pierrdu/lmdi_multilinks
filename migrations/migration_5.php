<?php
/**
*
* @package phpBB Extension - LMDI Multilinks
* @copyright (c) 2017-2022 Pierre Duhem - LMDI
* @license http://opensource.org/licenses/gpl-2.0.php GNU General Public License v2
*
*/

namespace lmdi\multilinks\migrations;

/**
* Links shown every year or every month.
* recur: 0 = once (start_time / end_time), 1 = every year, 2 = every month.
* recur_start and recur_end: "MM-DD HH:MM" every year, "DD HH:MM" every month, in the link's time_zone.
*/
class migration_5 extends \phpbb\db\migration\migration
{

	public function effectively_installed()
	{
		return $this->db_tools->sql_column_exists($this->table_prefix . 'lmdi_multilinks', 'recur');
	}


	public static function depends_on()
	{
		return array('\lmdi\multilinks\migrations\migration_4');
	}


	public function update_schema()
	{
		return array(
			'add_columns' => array(
				$this->table_prefix . 'lmdi_multilinks' => array(
					'recur'		=> array('TINT:1', 0),
					'recur_start'	=> array('VCHAR:11', ''),
					'recur_end'	=> array('VCHAR:11', ''),
				),
			),
		);
	}


	public function revert_schema()
	{
		return array(
			'drop_columns' => array(
				$this->table_prefix . 'lmdi_multilinks' => array('recur', 'recur_start', 'recur_end'),
				),
		);
	}
}
