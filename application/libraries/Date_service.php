<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Date_service
{
    private $CI;

    public function __construct()
    {
        $this->CI =& get_instance();
        $this->CI->load->library('Global_lib');
    }

    public function parse($value, $type = 'start')
    {
        if ($value === null) {
            return 0;
        }

        $value = trim((string) $value);
        if ($value === '' || $value === '0' || $value === '0000-00-00') {
            return 0;
        }

        if (is_numeric($value)) {
            $numeric = (float) $value;
            if ($numeric >= 20000 && $numeric <= 80000) {
                return $this->withDayBoundary((int) round(($numeric - 25569) * 86400), $type);
            }
            return $this->withDayBoundary((int) $numeric, $type);
        }

        $timestamp = $this->parseFormatted($value, $type);
        if ($timestamp > 0) {
            return $timestamp;
        }

        $timestamp = strtotime($value);
        return $timestamp ? $this->withDayBoundary($timestamp, $type) : 0;
    }

    public function format($value, $fallback = '-')
    {
        $timestamp = $this->parse($value);
        if ($timestamp <= 0) {
            return $fallback;
        }
        return $this->CI->global_lib->get_default_date('', $timestamp);
    }

    public function today($type = 'start')
    {
        return $this->withDayBoundary(time(), $type);
    }

    private function parseFormatted($value, $type)
    {
        if (preg_match('/^(\d{4})-(\d{1,2})-(\d{1,2})$/', $value, $m)) {
            return $this->makeTimestamp((int) $m[2], (int) $m[3], (int) $m[1], $type);
        }

        if (!preg_match('/^(\d{1,2})\/(\d{1,2})\/(\d{2,4})$/', $value, $m)) {
            return 0;
        }

        $first = (int) $m[1];
        $second = (int) $m[2];
        $year = (int) $m[3];
        if ($year < 100) {
            $year += 2000;
        }

        $format = $this->CI->global_lib->get_default_date_format();
        if ($first > 12 || $format === 'dd/mm/yyyy') {
            return $this->makeTimestamp($second, $first, $year, $type);
        }

        return $this->makeTimestamp($first, $second, $year, $type);
    }

    private function makeTimestamp($month, $day, $year, $type)
    {
        if (!checkdate($month, $day, $year)) {
            return 0;
        }

        if ($type === 'end') {
            return mktime(23, 59, 59, $month, $day, $year);
        }

        return mktime(0, 0, 0, $month, $day, $year);
    }

    private function withDayBoundary($timestamp, $type)
    {
        if ($timestamp <= 0) {
            return 0;
        }

        if ($type === 'end') {
            return mktime(23, 59, 59, (int) date('m', $timestamp), (int) date('d', $timestamp), (int) date('Y', $timestamp));
        }

        return mktime(0, 0, 0, (int) date('m', $timestamp), (int) date('d', $timestamp), (int) date('Y', $timestamp));
    }
}
