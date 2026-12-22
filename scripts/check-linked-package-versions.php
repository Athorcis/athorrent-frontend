<?php

function readPackageJson(string $path)
{
    return json_decode(file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);
}

$root = readPackageJson('package.json');
$vendor = readPackageJson('vendor/symfony/ux-translator/assets/package.json');

if ($root['dependencies']['@symfony/ux-translator'] !== $vendor['version']) {
    throw new RuntimeException('@symfony/ux-translator version should be change in package.json to ' . $vendor['version']);
}

echo "OK\n";
