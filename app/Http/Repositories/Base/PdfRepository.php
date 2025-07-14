<?php

namespace App\Http\Repositories\Base;

use App\FileStorage;
use App\PrimeXDrive;

class PdfRepository
{
    use FileStorage;

    public function export($file, $filename, $folder = 'test/')
    {
        $path = formPath($folder, $filename);

        $fullPath = $this->saveFile(tenant()->barangay->id, $path, $file, true);

        return getDOAsset($fullPath);
    }

    public function fileName($from, $to, $name, $format = '.pdf')
    {
        $dateFrom = (new \Carbon\Carbon($from))->format('M-d-Y');
        $dateTo = (new \Carbon\Carbon($to))->format('M-d-Y');

        $filename = $name . '-';
        $filename .= $dateFrom . '-' . $dateTo . '-';
        $filename .= time() . $format;

        return $filename;
    }
}
