<?php
/**
 * Format.php
 * 27-Dec-2026
 *
 * PHP Version 5
 *
 * @category Format
 * @package  Format
 * @author   Ken Guest <ken@linux.ie>
 * @license  GPL (see http://www.gnu.org/licenses/gpl.txt)
 * @version  CVS: <cvs_id>
 * @link     Format.php
 * @todo
*/

enum Services_OpenStreetMap_Nominatim_Format: string
{
        case html = 'html';
        case json = 'json';
        case jsonv2 = 'jsonv2';
        case xml = 'xml';
}
