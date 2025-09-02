<?php

namespace App\Services;

/**
 * This class parses and generates date and time formats 
 */
class DateHelper
{
    // Creates a new \DateTimeImmutable object using a value, a format string and a timezone
    public static function createDateTime(string $format, string $value, \DateTimeZone $timezone): \DateTimeImmutable
    {
        $result = \DateTimeImmutable::createFromFormat($format, $value, $timezone);

        // Check for errors
        $err = \DateTimeImmutable::getLastErrors();

        if ( false === $result || $err['warning_count'] > 0 ) {
            throw new \InvalidArgumentException('Error building DateTimeImmutable object');
        }

        return $result;
    }

    // Creates a DateTime object from a ISO8601 string coming from the frontend
    public static function frontEndToDateTime(string $str, ?\DateTimeZone $tz = null): \DateTimeImmutable
    {
        $format = 'Y-m-d\TH:i:s.u\Z';

        $result = self::createDateTime($format, $str, new \DateTimeZone('UTC'));
        if ($tz !== null) {
            $result = $result->setTimezone($tz);
        }

        return $result;
    }

    // Creates a DateTime object from a date formatted by FullCalendar events
    public static function fullcalendarToDateTime(string $input, \DateTimeZone $timezone): \DateTimeImmutable
    {
        $format = 'Y-m-d\THis';
        $input .= 'T000000';

        $result = self::createDateTime($format, $input, $timezone);

        return $result;
    }

    // Adds (or subtracts) an amount of minutes to a \DateTime object. Modifies original object
    public static function addMinutesTo(\DateTimeImmutable $datetime, string|int $minutes): \DateTimeImmutable
    {
        return $datetime->modify($minutes . ' minutes');
    }

    // Returns a new \DateTimeImmutable based on an existing \DateTimeImmutable, with a different
    // timezone but keeping the same date and time.
    public static function switchTimeZone(\DateTimeImmutable $datetime, \DateTimeZone $timezone): \DateTimeImmutable
    {
        $result = self::createDateTime('YmdHis', $datetime->format('YmdHis'), $timezone);

        return $result;
    }

    // Converts a \DateTimeImmutable from a timed event to a \DateTimeImmutable in UTC starting at
    // 0:00:00 on the same date as the original one
    public static function getStartOfDayUTC(\DateTimeImmutable $datetime): \DateTimeImmutable
    {
        $result = $datetime->setTime(0, 0, 0);
        $result = self::switchTimeZone($result, new \DateTimeZone('UTC'));

        return $result;
    }

    // Returns an array of timezone names
    public static function getAllTimeZones(): array
    {
        $timezones = \DateTimeZone::listIdentifiers();

        // Builds a new array using timezone identifiers as both key and value
        return array_combine($timezones, $timezones);
    }
}
