<?php

$root = dirname(__DIR__, 2);
chdir($root);
exec('git ls-files --cached --others --exclude-standard -z', $output, $status);
if ($status !== 0) {
    fwrite(STDERR, "Unable to enumerate repository files.\n");
    exit(2);
}
$violations = [];
$files = array_unique(explode("\0", implode("\n", $output)));
foreach ($files as $file) {
    if (!is_file($file) || (!in_array(pathinfo($file, PATHINFO_EXTENSION), ['php', 'js', 'ts', 'jsx', 'tsx', 'vue', 'sh'], true) && basename($file) !== 'README.md')) {
        continue;
    }
    $lines = count(file($file));
    if ($lines > 200) {
        $violations[] = sprintf('%4d %s', $lines, $file);
    }
}
sort($violations);
foreach ($violations as $violation) {
    echo $violation, "\n";
}
echo 'Line-limit violations: ', count($violations), "\n";
exit($violations ? 1 : 0);
