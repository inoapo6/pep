<?php
use Carbon\Carbon;
use SoulDoit\SetEnv\Facades\Env;
function getTimezoneDropdown()
{
    $timezones = [];
    $html = '';
    foreach (\DateTimeZone::listIdentifiers() as $timezone) {
        $tz       = new \DateTimeZone($timezone);
        $now      = Carbon::now($tz);
        $offset   = $tz->getOffset($now) / 3600;
        $hours    = (int) $offset;
        $minutes  = ($offset - $hours) * 60;
        $sign     = $offset >= 0 ? '+' : '-';
        $formattedOffset = sprintf("%s%02d:%02d", $sign, abs($hours), abs($minutes));
        $now = Carbon::now($timezone)->format('h:i A');
        $html .= '<option data-name="'.$timezone.'" value="' . $formattedOffset . '">' . $timezone . ' (' . $now . ')</option>';
    }
    return $html;
}
if (!function_exists('getTimezoneFromOffset')) {
    function getTimezoneFromOffset(string $offset, string $preferred = null): ?string
    {
        // Convert "+06:00" → seconds
        if (!preg_match('/^([+-])(\d{2}):(\d{2})$/', $offset, $matches)) {
            return null; // invalid format
        }

        $sign    = $matches[1] === '-' ? -1 : 1;
        $hours   = (int) $matches[2];
        $minutes = (int) $matches[3];
        $seconds = $sign * (($hours * 3600) + ($minutes * 60));

        foreach (\DateTimeZone::listIdentifiers() as $tzName) {
            $tz = new \DateTimeZone($tzName);
            $now = Carbon::now($tz);
            if ($tz->getOffset($now) === $seconds) {
                // If a preferred timezone is passed and matches, return it
                if ($preferred && str_contains($tzName, $preferred)) {
                    return $tzName;
                }
                return $tzName; // first match
            }
        }

        return null; // not found
    }
}
function getAgentName()
{
    return Env::get('AGENT_NAME');
}
function getAgentSlug()
{
    return Env::get('AGENT_SLUG');
}
