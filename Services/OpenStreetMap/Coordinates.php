<?php
/**
 * Coordinates.php
 * 26-Dec-2026
 *
 * PHP Version 8.4
 *
 * @category   Services
 * @package    Services_OpenStreetMap
 * @subpackage Services_OpenStreetMap_Coordinates
 * @author     Ken Guest <kguest@php.net>
 * @license    BSD http://www.opensource.org/licenses/bsd-license.php
 * @version    Release: @package_version@
 * @link       Coordinates.php
 */

/**
 * Services_OpenStreetMap_Coordinates
 *
 * @category   Services
 * @package    Services_OpenStreetMap
 * @subpackage Services_OpenStreetMap_Coordinates
 * @author     Ken Guest <kguest@php.net>
 * @license    BSD http://www.opensource.org/licenses/bsd-license.php
 * @link       Coordinates.php
 */
class Services_OpenStreetMap_Coordinates extends Services_OpenStreetMap_Object
{
    public float $latitude {
        set {
            if (!is_finite($value) || $value < -90 || $value > 90) {
                throw new Services_OpenStreetMap_InvalidArgumentException(
                    'Invalid latitude'
                );
            }

            $this->latitude = $value;
        }
    }

    public float $longitude {
        set {
            if (!is_finite($value) || $value < -180 || $value > 180) {
                throw new Services_OpenStreetMap_InvalidArgumentException(
                    'Invalid longitude'
                );
            }

            $this->longitude = $value;
        }
    }

    public function __construct(
        float $latitude,
        float $longitude,
    ) {
        $this->latitude = $latitude;
        $this->longitude = $longitude;
    }
}
