<?php

declare (strict_types=1);
require_once __DIR__ . '/docs/render-document.php';
require __DIR__ . '/../server/vendor/autoload.php';
use League\CommonMark\GithubFlavoredMarkdownConverter;
$projectRoot = \dirname(__DIR__);
$outputDir = $projectRoot . '/docs/guide';
$version = \trim((string) \file_get_contents($projectRoot . '/VERSION'));
$releaseNotesPath = $projectRoot . '/docs/release-notes/v' . $version . '.md';
$documents = [['source' => $projectRoot . '/README.md', 'output' => $outputDir . '/overview.html', 'label' => 'Overview'], ['source' => $projectRoot . '/docs/installation.md', 'output' => $outputDir . '/installation-guide.html', 'label' => 'Installation Guide'], ['source' => $projectRoot . '/docs/upgrade.md', 'output' => $outputDir . '/upgrade-guide.html', 'label' => 'Upgrade Guide'], ['source' => \resolveChangelogSource($projectRoot, $releaseNotesPath, $version), 'output' => $outputDir . '/changelog.html', 'label' => 'Changelog'], ['source' => $projectRoot . '/docs/plugin-development.md', 'output' => $outputDir . '/plugin-development.html', 'label' => 'Plugin Development'], ['source' => $projectRoot . '/docs/credits.md', 'output' => $outputDir . '/credits.html', 'label' => 'Credits']];
$converter = new \League\CommonMark\GithubFlavoredMarkdownConverter(['html_input' => 'strip', 'allow_unsafe_links' => \false]);
if (!\is_dir($outputDir) && !\mkdir($outputDir, 0777, \true) && !\is_dir($outputDir)) {
    throw new \RuntimeException('Unable to create docs/guide output directory.');
}
foreach ($documents as $document) {
    $markdown = \file_get_contents($document['source']);
    if ($markdown === \false) {
        throw new \RuntimeException('Unable to read ' . $document['source']);
    }
    \preg_match('/^#\s+(.+)$/m', $markdown, $matches);
    $title = $matches[1] ?? $document['label'];
    $htmlBody = (string) $converter->convert($markdown);
    $htmlBody = \strtr($htmlBody, ['href="docs/installation.md' => 'href="installation-guide.html', 'href="installation.md' => 'href="installation-guide.html', 'href="docs/upgrade.md' => 'href="upgrade-guide.html', 'href="upgrade.md' => 'href="upgrade-guide.html', 'href="docs/changelog.md' => 'href="changelog.html', 'href="changelog.md' => 'href="changelog.html', 'href="docs/credits.md' => 'href="credits.html', 'href="credits.md' => 'href="credits.html', 'href="docs/roadmap.md' => 'href="../roadmap.md', 'href="LICENSE"' => 'href="../../LICENSE"', 'href=".env.example"' => 'href="../../.env.example"', 'href=".github/CONTRIBUTING.md"' => 'href="../../.github/CONTRIBUTING.md"', 'href="docs/' => 'href="../']);
    $navigation = \buildNavigation($documents, \basename($document['output']));
    $fullHtml = \renderDocument($title, $navigation, $htmlBody);
    if (\file_put_contents($document['output'], $fullHtml) === \false) {
        throw new \RuntimeException('Unable to write ' . $document['output']);
    }
}
$indexHtml = \renderDocument('Documentation', \buildNavigation($documents, ''), '<h1>RRRGroupCRM Documentation</h1><p>Use the links in the sidebar to browse the documentation included with this release.</p>');
if (\file_put_contents($outputDir . '/index.html', $indexHtml) === \false) {
    throw new \RuntimeException('Unable to write documentation index.');
}
function resolveChangelogSource(string $projectRoot, string $releaseNotesPath, string $version): string
{
    if (\is_file($releaseNotesPath)) {
        return $releaseNotesPath;
    }
    $changelogPath = $projectRoot . '/docs/changelog.md';
    $markdown = \file_get_contents($changelogPath);
    if ($markdown === \false) {
        throw new \RuntimeException('Unable to read ' . $changelogPath);
    }
    $pattern = '/^##\s+' . \preg_quote($version, '/') . '\b.*?(?=^##\s+\S|\z)/ms';
    if (\preg_match($pattern, $markdown, $matches) === 1) {
        $content = "# Changelog\n\n" . \trim($matches[0]) . "\n";
        $tempPath = $projectRoot . '/server/storage/framework/cache/data/changelog-' . $version . '.md';
        $dir = \dirname($tempPath);
        if (!\is_dir($dir) && !\mkdir($dir, 0777, \true) && !\is_dir($dir)) {
            throw new \RuntimeException('Unable to create changelog cache directory.');
        }
        if (\file_put_contents($tempPath, $content) === \false) {
            throw new \RuntimeException('Unable to write temporary changelog file.');
        }
        return $tempPath;
    }
    return $changelogPath;
}
function buildNavigation(array $documents, string $activeFile): string
{
    $items = [];
    $items[] = \sprintf('<li><a href="%s"%s>%s</a></li>', \htmlspecialchars('index.html', \ENT_QUOTES, 'UTF-8'), $activeFile === '' ? ' class="active"' : '', \htmlspecialchars('Documentation Home', \ENT_QUOTES, 'UTF-8'));
    foreach ($documents as $document) {
        $fileName = \basename($document['output']);
        $items[] = \sprintf('<li><a href="%s"%s>%s</a></li>', \htmlspecialchars($fileName, \ENT_QUOTES, 'UTF-8'), $activeFile === $fileName ? ' class="active"' : '', \htmlspecialchars($document['label'], \ENT_QUOTES, 'UTF-8'));
    }
    return '<ul>' . \implode('', $items) . '</ul>';
}
