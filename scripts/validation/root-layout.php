<?php

$root = dirname(__DIR__, 2);
$files = ['README.md', 'CLAUDE.md', 'AGENTS.md', '.env', '.env.example', '.gitignore', '.gitattributes', '.editorconfig', '.dockerignore', 'LICENSE', 'VERSION'];
$directories = ['client', 'server', 'infrastructure', 'database', 'tests', 'shared-constants', 'scripts', 'docs'];
// Git, CI and environment-owned agent metadata are not application modules.
$metadata = ['.git', '.github', '.agents', '.aws', '.codex'];
$unexpected = [];
foreach (new DirectoryIterator($root) as $entry) {
    if ($entry->isDot() || in_array($entry->getFilename(), $metadata, true)) {
        continue;
    }
    $allowed = $entry->isDir() ? $directories : $files;
    if (!in_array($entry->getFilename(), $allowed, true)) {
        $unexpected[] = $entry->getFilename();
    }
}
if ($unexpected) {
    fwrite(STDERR, 'Unexpected root entries: '.implode(', ', $unexpected)."\n");
    exit(1);
}
echo "Root layout matches the modular architecture.\n";
