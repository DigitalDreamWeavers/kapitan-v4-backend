<?php
require __DIR__ . '/vendor/autoload.php';

use Aws\S3\S3Client;
use Aws\Exception\AwsException;

$config = [
    'version' => 'latest',
    'region'  => 'sgp1',
    'endpoint' => 'https://sgp1.digitaloceanspaces.com',
    'credentials' => [
        'key'    => 'DO801FHR8TAY7VF77YQ4',
        'secret' => 'Sqp/CkPRMaA7Sd2ro80Uiu4TTUgZ9l8eOshRHYWfe3M',
    ],
];

$s3 = new S3Client($config);
$bucket = 'primex-storage';
$key = 'local/36803/logo/barangay2025/07/15/bdnjYRVMnP12jOyi1752623412.png';

echo "Checking existence of $key in $bucket...\n";
try {
    if ($s3->doesObjectExist($bucket, $key)) {
        echo "File EXISTS!\n";
        echo "Public URL: https://primex-storage.sgp1.cdn.digitaloceanspaces.com/" . $key . "\n";
    } else {
        echo "File NOT FOUND.\n";
    }
} catch (AwsException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
