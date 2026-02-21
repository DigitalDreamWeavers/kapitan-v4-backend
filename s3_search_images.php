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

echo "Searching for 'storage/' prefix in $bucket...\n";
try {
    $result = $s3->listObjects([
        'Bucket' => $bucket,
        'Prefix' => 'storage/',
        'MaxKeys' => 5
    ]);
    
    if (isset($result['Contents'])) {
        foreach ($result['Contents'] as $object) {
            echo "Found: " . $object['Key'] . "\n";
        }
    } else {
        echo "No objects found with prefix 'storage/'\n";
    }

} catch (AwsException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

echo "\nSearching for 'local/' prefix in $bucket...\n";
try {
    $result = $s3->listObjects([
        'Bucket' => $bucket,
        'Prefix' => 'local/',
        'MaxKeys' => 5
    ]);
    
    if (isset($result['Contents'])) {
        foreach ($result['Contents'] as $object) {
            echo "Found: " . $object['Key'] . "\n";
        }
    } else {
        echo "No objects found with prefix 'local/'\n";
    }

} catch (AwsException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
