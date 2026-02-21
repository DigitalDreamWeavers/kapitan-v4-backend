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

echo "Testing connection to primex-storage:\n";
print_r($config);

$s3 = new S3Client($config);
$bucket = 'primex-storage';

try {
    echo "Attempting to list objects in bucket: $bucket\n";
    $result = $s3->listObjects([
        'Bucket' => $bucket,
        'MaxKeys' => 5
    ]);
    
    echo "Connection SUCCESS!\n";
    if (isset($result['Contents'])) {
        foreach ($result['Contents'] as $object) {
            echo " - " . $object['Key'] . "\n";
        }
    } else {
        echo "Bucket is empty or no objects found.\n";
    }

} catch (AwsException $e) {
    echo "Connection FAILED: " . $e->getMessage() . "\n";
}
