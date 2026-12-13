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
* Optional display window for each link.
* start_time and end_time hold Unix timestamps; 0 means "no limit".
* time_zone is the timezone the admin entered them in, so the form shows them back the same way.
*/
class migration_4 extends \phpbb\db\migration\migration
{

	public function effectively_installed()
	{
		return $this->db_tools->sql_column_exists($this->table_prefix . 'lmdi_multilinks', 'start_time');
	}


	public static function depends_on()
	{
		return array('\lmdi\multilinks\migrations\migration_3');
	}


	public function update_schema()
	{
		return array(
			'add_columns' => array(
				$this->table_prefix . 'lmdi_multilinks' => array(
					'start_time'	=> array('TIMESTAMP', 0),	// Shown from (0 = no start)
					'end_time'	=> array('TIMESTAMP', 0),	// Hidden from (0 = no end)
					'time_zone'	=> array('VCHAR:100', ''),	// Timezone the times were entered in
				),
			),
		);
	}


	public function revert_schema()
	{
		return array(
			'drop_columns' => array(
				$this->table_prefix . 'lmdi_multilinks' => array('start_time', 'end_time', 'time_zone'),
				),
		);
	}
}
