<?php

use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;

define('FACEBOOK', 'facebook');
define('YOUTUBE', 'youtube');
define('CURRENCY_SYMBOL', '৳');
define('CURRENCY_NAME', 'BDT');

if (!function_exists('apiResponse')) {
    function apiResponse(object|array $data, string|null $message = null, int $statusCode = 200) {
        $response['status'] = true;

        if (isset($message)) $response['message'] = $message;
        if (!empty($data)) $response['data'] = $data;

        return response()->json($response, $statusCode);
    }
}

if (!function_exists('successResponse')) {
    function successResponse(string $message, int $statusCode = 200) {
        $response['status'] = true;

        if (isset($message)) $response['message'] = $message;

        return response()->json($response, $statusCode);
    }
}

if (!function_exists('errorResponse')) {
    function errorResponse(string $message, int $statusCode = 400) {
        return response()->json([
            'status' => false,
            'message' => $message ?? 'Something went wrong!',
        ], $statusCode);
    }
}

if (!function_exists('apiResourceResponse')) {
    function apiResourceResponse(object $collection, string|null $message = null, array $extraData = [], int $statusCode = 200) {
        $response['status'] = true;
        if (isset($message)) $response['message'] = $message;
        if (!empty($extraData)) $response['extraData'] = $extraData;
        if (!empty($collection)) {
            $collection = $collection->additional($response)->response()->getData();
        }

        return response()->json($collection, $statusCode);
    }
}

if (!function_exists('str_slug')) {
    function str_slug($title) {
        return Str::slug($title);
    }
}

if (!function_exists('sendValidationError')) {
    function sendValidationError($errors) {
        return response()->json([
            'status' => false,
            'message' => $errors->first()
        ], 422);
    }
}

if (!function_exists('validateRequest')) {
    function validateRequest(Request $request, array $rules) {
        return Validator::make($request->all(), $rules);
    }
}

if (!function_exists('generateFileName')) {
    function generateFileName($file) {
        return time() . rand(1, 9999) . '.'.$file->extension();
    }
}

if(!function_exists('upload_file')) {
    function upload_file($file, $directory, $disk='public') {
        if (!Storage::disk($disk)->exists($directory)) {
            Storage::disk($disk)->makeDirectory($directory);
        }

        $fileName =  time() . rand(1, 9999) . '.'.$file->extension();
        $path = $directory . '/' . $fileName;
        Storage::disk($disk)->put($path, File::get($file));

        return $path;
    }
}

if (!function_exists('storage_url')) {
    function storage_url($file, $disk='public') {
        return Storage::disk($disk)->url($file);
    }
}

if(!function_exists('delete_file')) {
    function delete_file($file) {
        Storage::disk('public')->delete($file);
    }
}

if (!function_exists('formatFriendlyDate')) {
    function formatFriendlyDate($date = null)
    {
        if (!$date) {
            return null;
        }

        $date = $date instanceof Carbon ? $date : Carbon::parse($date);

        if ($date->isToday()) {
            return 'Today at ' . $date->format('h:i A');
        } elseif ($date->isTomorrow()) {
            return 'Tomorrow at ' . $date->format('h:i A');
        } elseif ($date->isYesterday()) {
            return 'Yesterday at ' . $date->format('h:i A');
        } else {
            return $date->format('F j, Y \a\t h:i A');
        }
    }
}

if(!function_exists('settings')) {
    function settings() : \App\Models\Setting {
        return Cache::remember('settings', 3600, function(){
            return \App\Models\Setting::first();
        });
    }
}

if(!function_exists('categories')) {
    function categories() {
        return Cache::remember('categories', 120, function(){
            return \App\Models\ContentCategory::get();
        });
    }
}
if(!function_exists('camelCase')) {
    function camelCase($string) {
        $string = str_replace(' ', '',
            ucwords(str_replace(['-', '_'],
            ' ', $string))
        );
        return $string;
    }
}

if(!function_exists('currency')) {
    function currency($key)
    {
        $currency = array(
            'name' => 'BDT',
            'symbol' => '৳',
        );

        return $currency[$key];
    }
}

if(!function_exists('money')) {
    function money($amount, $currencyType='symbol')
    {
        $money = number_format($amount, 2);
        $decimal = explode('.', $money);
        if($decimal[1] == '00') {
            $money = str_replace('.00', '', $money);
        }
        return $money . ' ' . currency($currencyType);
    }
}

if(!function_exists('moneyFormat')) {
    function moneyFormat($amount=null) {
        if(is_null($amount)) return "";
        return number_format($amount) . ' ' . CURRENCY_NAME;
    }
}

if (!function_exists('format_number')) {
    /**
     * Format numbers to a short format (e.g., 10K, 1M, 1B).
     *
     * @param int|float $number The number to format.
     * @param int $precision The decimal precision.
     * @return string
     */
    function format_number($number, $precision = 1)
    {
        if ($number >= 1000000000) {
            return number_format($number / 1000000000, $precision) . 'B';
        } elseif ($number >= 1000000) {
            return number_format($number / 1000000, $precision) . 'M';
        } elseif ($number >= 1000) {
            return number_format($number / 1000, $precision) . 'K';
        }

        return (string) $number;
    }
}

if(!function_exists('notify')) {
    function notify($user_id, $title, $body, $url=null)
    {
        \App\Models\Notification::create([
            'user_id' => $user_id,
            'title' => $title,
            'body' => $body,
            'url' => $url,
        ]);
        \App\Models\Notification::clearCache($user_id);
    }
}

if(!function_exists('str_mask')) {
    function str_mask($string, $character, $index, $length=null)
    {
        return Str::mask($string, $character, $index);
    }
}

if(!function_exists('calculateVcr')) {
    function calculateVcr($totalViews, $completeViews)
    {
        if($totalViews == 0 || $completeViews == 0) return 0;

        return number_format(($completeViews / $totalViews) * 100, 2);
    }
}

if(!function_exists('calculateHookRate')) {
    function calculateHookRate($threeSecondsViews, $impressions)
    {
        if($threeSecondsViews == 0 || $impressions == 0) return 0;

        return number_format(($threeSecondsViews / $impressions) * 100, 2);
    }
}

if(!function_exists('calculateHoldRate')) {
    function calculateHoldRate($fifteenSecondsViews, $threeSecondsViews)
    {
        if($fifteenSecondsViews == 0 || $threeSecondsViews == 0) return 0;

        return number_format($fifteenSecondsViews / $threeSecondsViews, 2);
    }
}


if(!function_exists('getApkLink')) {
    function getApkLink()
    {
       $apks = Storage::disk('public')->files('apk');

       $url = $apks[count($apks) -1] ?? null;

       return is_null($url) ? null : storage_url($url);
    }
}

?>
