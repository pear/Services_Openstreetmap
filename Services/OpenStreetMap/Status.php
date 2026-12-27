<?php
/**
 * Status.php
 * 26-Dec-2026
 *
 * PHP Version 5
 *
 * @category Status
 * @package  Status
 * @author   Ken Guest <ken@linux.ie>
 * @license  GPL (see http://www.gnu.org/licenses/gpl.txt)
 * @version  CVS: <cvs_id>
 * @link     Status.php
 * @todo
*/

enum Services_OpenStreetMap_Status: string
{
    case offline = 'offline';
    case online = 'online';
    case readonly = 'readonly';
}
