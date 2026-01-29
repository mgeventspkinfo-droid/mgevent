<?php
$output = shell_exec('git ls-files -s');
$lines = explode("\n", trim($output));
$files = [];
foreach ($lines as $line) {
    if (preg_match('/^\d+ [\da-f]+ 0\t(.+)$/', $line, $matches)) {
        $path = $matches[1];
        if (file_exists($path)) {
            $files[$path] = filesize($path);
        }
    }
}
arsort($files);
foreach (array_slice($files, 0, 20) as $path => $size) {
    echo sprintf("%10s MB - %s\n", round($size / 1024 / 1024, 2), $path);
}
echo "Total size: " . round(array_sum($files) / 1024 / 1024, 2) . " MB\n";
