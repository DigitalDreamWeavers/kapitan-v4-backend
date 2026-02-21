<?php

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Config;

if (!function_exists('randomString')) {
    function randomString($length = 10)
    {
        $characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, $charactersLength - 1)];
        } 
        return $randomString;
    }
}

if (!function_exists('randomNumbers')) {
    function randomNumbers($length = 10)
    {
        $result = '';

        for ($i = 1; $i <= $length; $i++) {
            $result .= mt_rand(1, 9);
        }

        return $result;
    }
}

if (!function_exists('customDateFormat')) {
    function customDateFormat($date, $format = 'MMDDYY')
    {
        $exploded = explode('-', $date);

        $year = $exploded[0];

        $month = $exploded[1];

        $day = $exploded[2];

        $formattedDate = $date;

        switch ($format):

            case 'MMDDYY':

                $formattedDate = $month . $day . $year[2] . $year[3];
                break;

            case 'MMYYYY':

                $formattedDate = $month . $year;

                break;

            default:
                $year = $exploded[0];

                $month = $exploded[1];

                $day = $exploded[2];

                $formattedDate = $month . $day . $year[2] . $year[3];
                break;

        endswitch;

        return $formattedDate;
    }
}

if (!function_exists('generateFilename')) {
    function generateFilename($file, $folder)
    {
        $name = Str::random(16);
        $name .= $name . time();
        $name .= $file->getClientOriginalExtension();

        $path = $folder . '/';
        $path .= $path . now()->format('Y') . '/';
        $path .= $path . now()->format('F') . '/';
        $path .= $path . now()->format('d') . '/';
        $path .= $path . $name;

        return [
            'path' => $path,
            'name' => $name
        ];
    }
}

if (!function_exists('randomFileName')) {
    function randomFileName($extensionName = '.jpg')
    {
        $fileName = Str::random(16);
        $fileName .= $fileName . time();
        $fileName .= $extensionName;

        return $fileName;
    }
}

if (!function_exists('randomFilePath')) {
    function randomFilePath($folder, $fileName)
    {
        $filePath = $folder . '/';
        $filePath .= now()->format('Y') . '/';
        $filePath .= now()->format('F') . '/';
        $filePath .= now()->format('d') . '/';
        $filePath .= $fileName;

        return $filePath;
    }
}

if (!function_exists('leadingZeros')) {
    function leadingZeros($string, $strType = 's', $padChar = 0, $padLength = 4)
    {
        $format = "%{$padChar}{$padLength}{$strType}";

        return sprintf($format, $string);
    }
}

if (!function_exists('formPath')) {
    function formPath($folderName, $name)
    {
        $path = $folderName;
        $path .= now()->format('Y') . '/';
        $path .= now()->format('F') . '/';
        $path .= now()->format('d') . '/';
        $path .= $name;

        return $path;
    }
}

if (!function_exists('formDocumentTable')) {
    function formDocumentTable($table)
    {
        $fields = $table['fields'];
        $values = $table['values'];

        $html = "<div class='ap-content-vehicle'>";
        $html .= "<table class='ap-vehicle-table'>";
        $html .= "<thead>";
        $html .= "<tr>";

        foreach ($fields as $key => $field):
            $html .= "<th><small>{$field['label']}</small></th>";
        endforeach;

        $html .= "</tr>";
        $html .= "</thead>";
        $html .= "<tbody>";

        foreach ($values as $value) {
            $html .= "<tr>";
            foreach ($fields as $field) {
                $cell = $value[$field['key']] ?? '';
                $html .= "<td><small>{$cell}</small></td>";
            }
            $html .= "</tr>";
        }

        $html .= "</tbody></table></div>";

        return $html;
    }
}

if (!function_exists('formatMobileNumber')) {
    function formatMobileNumber($mobile)
    {
        $trim = ltrim($mobile, '0');

        return '+63' . $trim;
    }
}

if (!function_exists('readableFileSize')) {
    function readableFileSize($bytes, $dec = 2)
    {
        $size = ['B', 'kB', 'MB', 'GB', 'TB', 'PB', 'EB', 'ZB', 'YB'];
        $factor = floor((strlen($bytes) - 1) / 3);

        return sprintf("%.{$dec}f %s", $bytes / (1024 ** $factor), $size[$factor]);
    }
}

if (!function_exists('computeMessageCreditCharge')) {
    function computeMessageCreditCharge($message, $chargePerSms, $maxChar = 159)
    {
        if (strlen($message) <= $maxChar):
            $smsCount = 1;
        else:
            if ($maxChar <= 0)
                $maxChar = 159;

            $smsCount = round(strlen($message) / $maxChar);
        endif;

        return $smsCount * $chargePerSms;
    }
}

if (!function_exists('computeNoOfCredit')) {
    function computeNoOfCredit($message, $maxChar = 159)
    {
        if (strlen($message) <= $maxChar):
            $smsCount = 1;
        else:
            $smsCount = round(strlen($message) / $maxChar);
        endif;

        return $smsCount;
    }
}

if (!function_exists('mobileNumberValidator')) {
    function mobileNumberValidator($mobileNumber)
    {
        if (!$mobileNumber || $mobileNumber[0] != '0' || $mobileNumber[1] != '9' || strlen($mobileNumber) != 11)
            return false;

        return true;
    }
}

if (!function_exists('formSmsMessage')) {
    function formSmsMessage($message, $headerName, $footerName, $insertFooter)
    {
        $newMessage = $headerName
            ? $headerName . PHP_EOL
            : '';

        $newMessage .= $message;

        if ($insertFooter):
            $newMessage .= PHP_EOL . PHP_EOL;
            $newMessage .= $footerName;
        endif;

        return $newMessage;
    }
}

if (!function_exists('diafaanMobileNumber')) {
    function diafaanMobileNumber($mobile)
    {
        $trim = ltrim($mobile, '0');

        return '+63' . $trim;
    }
}

if (!function_exists('getDOAsset')) {
    function getDOAsset($path, $fallBack = 'image')
    {
        // Check if using local storage (for localhost development)
        $storageType = config('app.storage_type', 'do_spaces');
        
        if ($storageType === 'local') {
            // For local storage, return URL pointing to Laravel backend storage
            if (!$path) {
                return $fallBack === 'image'
                    ? asset('assets/default_photo.png')
                    : 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVQIW2NkYGD4DwABBAEAzYwL5gAAAABJRU5ErkJggg==';
            }
            
            // Build local storage URL pointing to Laravel backend storage
            // The backend serves files from /storage which maps to storage/app/public
            $backendUrl = rtrim((string) config('app.url'), '/');
            
            // Clean up the path
            $normalizedPath = ltrim($path, '/');
            
            // Files are stored directly in the public disk root
            // e.g., 36803/pdf/documents/2026/February/09/filename.pdf
            return $backendUrl . '/storage/' . $normalizedPath;
        }
        
        if (str_starts_with($path, 'http')) {
            return $path;
        }

        $modifiedPath = $path;

        if (strpos($modifiedPath, 'local/') === 0 || strpos($modifiedPath, 'staging/') === 0) {
            $modifiedPath = $path;
        } elseif (strpos($modifiedPath, 'storage/') !== 0) {
            $modifiedPath = 'storage/' . $path;
        }

        if ($modifiedPath) {
            $spacesConfig = config('filesystems.disks.spaces');

            if (
                empty($spacesConfig['key']) ||
                empty($spacesConfig['secret']) ||
                empty($spacesConfig['region']) ||
                empty($spacesConfig['bucket'])
            ) {
                return $fallBack === 'image'
                    ? asset('assets/default_photo.png')
                    : 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVQIW2NkYGD4DwABBAEAzYwL5gAAAABJRU5ErkJggg==';
            }

            // Just return the CDN URL without checking existence
            // This avoids expensive S3 API calls and potential errors
            $cdn = rtrim(config('app.do_cdn'), '/');
            $normalizedPath = ltrim($modifiedPath, '/');
            
            return $cdn . '/' . $normalizedPath;
        }

        if ($fallBack === 'image') {
            return asset('assets/default_photo.png');
        }

        return 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVQIW2NkYGD4DwABBAEAzYwL5gAAAABJRU5ErkJggg==';
    }
}

if (!function_exists('getDOAssetBase64')) {
    function getDOAssetBase64($path, $fallBack = 'image')
    {
        if (!$path) {
            return $fallBack === 'image'
                ? asset('assets/default_photo.png')
                : 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVQIW2NkYGD4DwABBAEAzYwL5gAAAABJRU5ErkJggg==';
        }

        try {
            // Check if it's already a full URL
            if (str_starts_with($path, 'http')) {
                $content = @file_get_contents($path);
                if ($content === false) {
                    return $path;
                }
                $type = pathinfo($path, PATHINFO_EXTENSION) ?: 'png';
                return 'data:image/' . $type . ';base64,' . base64_encode($content);
            }

            $modifiedPath = $path;
            if (strpos($modifiedPath, 'local/') !== 0 && strpos($modifiedPath, 'staging/') !== 0 && strpos($modifiedPath, 'storage/') !== 0) {
                $modifiedPath = 'storage/' . $path;
            }

            $disk = config('app.storage_type', 'spaces') === 'local' ? 'public' : 'spaces';
            
            if (\Storage::disk($disk)->exists($modifiedPath)) {
                $content = \Storage::disk($disk)->get($modifiedPath);
                $type = pathinfo($modifiedPath, PATHINFO_EXTENSION) ?: 'png';
                return 'data:image/' . $type . ';base64,' . base64_encode($content);
            }

            return getDOAsset($path, $fallBack);
        } catch (\Exception $e) {
            return getDOAsset($path, $fallBack);
        }
    }
}

// if (!function_exists('getDOAsset')) {
//     function getDOAsset($path, $fallBack = 'image')
//     {
//         $modifiedPath = $path;

//         if (strpos($modifiedPath, 'local/') === 0) {
//             $modifiedPath = $path;
//         } elseif (strpos($modifiedPath, 'storage/') !== 0) {
//             $modifiedPath = 'storage/' . $path;
//         }

//         if ($modifiedPath) {
//             $disk = Storage::disk('spaces');

//             if ($disk->exists($modifiedPath)) {
//                 // ✅ Get AWS S3 client properly in Laravel 9+
//                 $client = $disk->getClient();

//                 // Build presigned request
//                 $command = $client->getCommand('GetObject', [
//                     'Bucket' => config('filesystems.disks.spaces.bucket'),
//                     'Key' => $modifiedPath,
//                 ]);

//                 $request = $client->createPresignedRequest($command, '+5 minutes');
//                 $signedUrl = (string) $request->getUri();

//                 // OPTIONAL: swap Spaces origin with CDN domain
//                 $cdn = rtrim(config('app.do_enpoint'), '/');
//                 if ($cdn) {
//                     $signedUrl = preg_replace(
//                         '#^https?://[^/]+/' . config('filesystems.disks.spaces.bucket') . '#',
//                         $cdn,
//                         $signedUrl
//                     );
//                 }

//                 return $signedUrl;
//             }
//         }

//         if ($fallBack === 'image') {
//             return asset('assets/default_photo.png');
//         }

//         return 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVQIW2NkYGD4DwABBAEAzYwL5gAAAABJRU5ErkJggg==';
//     }
// }


if (!function_exists('getFileSizeInMB')) {
    function getFileSizeInMB($request, $fieldName = 'photo')
    {
        if ($request->hasFile($fieldName)) {
            $file = $request->file($fieldName);
            return round($file->getSize() / 1024 / 1024, 2); // Convert bytes to MB
        }
        return 0;
    }
}

if (!function_exists('formatPlaceholder')) {
    function formatPlaceholder($key)
    {
        // Trim whitespace just in case
        $key = trim($key);

        // Check if it already starts with '{{' and ends with '}}'
        if (!str_starts_with($key, '{{') && !str_ends_with($key, '}}')) {
            return '{{' . $key . '}}';
        }

        return $key;
    }
}

if (!function_exists('parseData')) {
    function parseData($data)
    {
        $toParsed = $data;

        // If it's a string, try to decode JSON
        if (is_string($toParsed)) {
            $decoded = json_decode($toParsed, true);
            $toParsed = is_array($decoded) ? $decoded : [];
        }

        return $toParsed;
    }
}

if (!function_exists('hasOption')) {
    function hasOption($data, $key)
    {
        return is_array($data) ? !empty($data[$key])
            : (is_object($data) && !empty($data->$key));
    }
}

if (!function_exists('hasArrayKey')) {
    function hasArrayKey($data, $key)
    {
        return is_array($data) ? !empty($data[$key])
            : (is_object($data) && !empty($data->$key));
    }
}

if (!function_exists('safeUtf8')) {
    function safeUtf8($string)
    {
        return mb_convert_encoding($string, 'UTF-8', 'UTF-8');
    }
}
?>
