<?php

use Carbon\Carbon;
use Illuminate\Support\Facades\Session;

if (!function_exists('tr')) {
    /**
     * Translate a string key with optional pluralization.
     *
     * Converts spaces to underscores and lowercases the key if not found.
     * Falls back to a human-readable version if translation is missing.
     *
     * @param string $key   The translation key.
     * @param int    $count Optional. Number used for pluralization. Default is 0.
     * @param array $replace Optional. ['name' => 'Budi']
     * @return string       Translated string or human-readable fallback.
     */
    function tr(string $key, int $count = 0, array $replace = []): string
    {
        $key = strtolower(str_replace(' ', '_', $key));
        $locale = Session::get('app_locale');
        $translated = trans_choice($key, $count, $replace, $locale);

        return $translated !== $key ? $translated : ucfirst(str_replace('_', ' ', $key));
    }
}


if (!function_exists('redirectTo')) {
    /**
     * 
     *
     * @param string $route_name
     * @param string $notification_type ('saved', 'updated', 'deleted', 'error')
     * @param string|null $message
     * @return \Illuminate\Http\RedirectResponse
     */
    function redirectTo(string $route_name, ?string $notification_type = null, ?string $message = null)
    {
        switch ($notification_type) {
            case 'saved':
                toast($message ?? 'Data saved successfully!', 'success');
                break;

            case 'updated':
                toast($message ?? 'Data updated successfully!', 'success');
                break;

            case 'deleted':
                toast($message ?? 'Data deleted successfully!', 'success');
                break;

            case 'error':
                toast($message ?? 'Something went wrong!', 'error');
                break;

            default:
                if ($message) {
                    toast($message, 'info');
                }
                break;
        }

        return redirect()->route($route_name);
    }
}

if (!function_exists('beView')) {
    function beView($view, $data = [], $mergeData = [])
    {
        return view("backend.$view", $data, $mergeData);
    }
}

function getInitialNames()
{
    $names = explode(' ', auth()->user()->name, 2);
    $initials = count($names) > 1 ? substr($names[0], 0, 1) . substr($names[1], 0, 1) : substr($names[0], 0, 1);

    return $initials;
}

function clear_currency($angka)
{
    return preg_replace('/[^0-9.]/', '', $angka);
}

function formatRupiah($val, $prefix = 'Rp ')
{
    return $prefix . number_format($val, 0);
}

function dateFormatter(string $dateTime, $format = 'd F Y, H:i')
{
    return Carbon::parse($dateTime)->format($format);
}

/**
 * Generate SKU from product name with a random number suffix.
 *
 * @param string $productName
 * @return string
 */
function generateSku(string $productName): string
{
    $slug = strtoupper(preg_replace('/[^A-Z0-9]/', '', str_replace(' ', '', $productName)));
    $randomNumber = rand(1000, 9999);
    return $slug . $randomNumber;
}
