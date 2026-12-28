<?php

/** Format a byte count for display in a page footer. */
function format_file_size(int|float $bytes): string
{
    $units = ['B', 'KB', 'MB', 'GB'];
    $size = (float) $bytes;
    $unit = 0;

    while ($size >= 1000 && $unit < count($units) - 1) {
        $size /= 1000;
        $unit++;
    }

    $precision = $unit === 0 ? 0 : ($size < 10 ? 2 : 1);
    return number_format($size, $precision, '.', '') . ' ' . $units[$unit];
}

/** Replace the contents of the first element whose id is "page-size". */
function inject_page_size(string $html, string $size): string
{
    $escapedSize = htmlspecialchars($size, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

    return preg_replace_callback(
        '/(<([a-z][a-z0-9:-]*)\b[^>]*\bid=["\']page-size["\'][^>]*>).*?(<\/\2>)/is',
        function (array $matches) use ($escapedSize): string {
            return $matches[1] . $escapedSize . $matches[3];
        },
        $html,
        1
    );
}

/** Calculate the HTML size plus all local files referenced by the page. */
function calculate_page_size(string $html, string $outputPath): int
{
    $files = [];
    $visitedCss = [];

    preg_match_all('/<link\b[^>]*\bhref\s*=\s*["\']([^"\']+)["\'][^>]*>/i', $html, $links);
    preg_match_all(
        '/<(?:img|script|iframe|audio|video|source|track)\b[^>]*\bsrc\s*=\s*["\']([^"\']+)["\'][^>]*>/i',
        $html,
        $sources
    );
    preg_match_all(
        '/<(?:img|source)\b[^>]*\bsrcset\s*=\s*["\']([^"\']+)["\'][^>]*>/i',
        $html,
        $sourceSets
    );

    foreach (array_merge($links[1], $sources[1]) as $url) {
        page_size_collect_resource($url, $outputPath, $files, $visitedCss);
    }

    foreach ($sourceSets[1] as $sourceSet) {
        foreach (explode(',', $sourceSet) as $candidate) {
            $parts = preg_split('/\s+/', trim($candidate));
            page_size_collect_resource($parts[0] ?? '', $outputPath, $files, $visitedCss);
        }
    }

    $total = strlen($html);
    foreach (array_keys($files) as $file) {
        $total += filesize($file);
    }

    return $total;
}

/**
 * Insert a stable, formatted page size. Pages without a placeholder are left
 * untouched and do not pay the cost of scanning their resources.
 */
function add_page_size(string $html, string $outputPath): string
{
    if (!preg_match('/\bid=["\']page-size["\']/i', $html)) {
        return $html;
    }

    $output = $html;
    $displaySize = null;

    for ($attempt = 0; $attempt < 5; $attempt++) {
        $nextSize = format_file_size(calculate_page_size($output, $outputPath));
        if ($nextSize === $displaySize) {
            break;
        }

        $displaySize = $nextSize;
        $output = inject_page_size($html, $displaySize);
    }

    return $output;
}

/** Add a local resource and recursively collect resources referenced by CSS. */
function page_size_collect_resource(string $url, string $basePath, array &$files, array &$visitedCss): void
{
    $resource = page_size_resolve_resource($url, $basePath);
    if ($resource === null) {
        return;
    }

    if (strtolower(pathinfo($resource, PATHINFO_EXTENSION)) === 'css') {
        page_size_collect_css_resources($resource, $files, $visitedCss);
        return;
    }

    $files[$resource] = true;
}

/** Collect a stylesheet and the local files referenced by @import and url(). */
function page_size_collect_css_resources(string $path, array &$files, array &$visited): void
{
    if (isset($visited[$path])) {
        return;
    }

    $visited[$path] = true;
    $files[$path] = true;
    $css = (string) file_get_contents($path);

    preg_match_all(
        '/@import\s+(?:url\(\s*)?["\']?([^"\')\s]+)["\']?\s*\)?/i',
        $css,
        $imports
    );
    preg_match_all('/url\(\s*["\']?([^"\')]+)["\']?\s*\)/i', $css, $urls);

    foreach (array_merge($imports[1], $urls[1]) as $url) {
        page_size_collect_resource($url, $path, $files, $visited);
    }
}

/** Resolve a public URL to a real local file inside src or dist. */
function page_size_resolve_resource(string $url, string $basePath): ?string
{
    $url = trim($url);
    if ($url === '' || preg_match('/^(?:[a-z][a-z0-9+.-]*:|\/\/|#)/i', $url)) {
        return null;
    }

    $url = preg_split('/[?#]/', $url, 2)[0];
    $url = rawurldecode($url);
    if ($url === '') {
        return null;
    }

    if ($url[0] === '/') {
        $relativePath = ltrim($url, '/');
        $candidates = [
            DIST_DIR . '/' . $relativePath,
            SRC_DIR . '/' . $relativePath,
        ];
    } else {
        $candidate = dirname($basePath) . '/' . $url;
        $candidates = [$candidate];

        $distPath = page_size_normalize_path($candidate);
        if (page_size_path_is_inside($distPath, DIST_DIR)) {
            $distRoot = page_size_normalize_path(DIST_DIR);
            $relativePath = ltrim(substr($distPath, strlen($distRoot)), '/');
            $candidates[] = SRC_DIR . '/' . $relativePath;
        }
    }

    foreach ($candidates as $candidate) {
        $file = page_size_allowed_file($candidate);
        if ($file !== null) {
            return $file;
        }
    }

    return null;
}

/** Return the canonical file path only when it remains inside src or dist. */
function page_size_allowed_file(string $path): ?string
{
    $normalized = page_size_normalize_path($path);
    if (!page_size_path_is_inside($normalized, SRC_DIR)
        && !page_size_path_is_inside($normalized, DIST_DIR)) {
        return null;
    }
    if (!is_file($normalized)) {
        return null;
    }

    $realPath = realpath($normalized);
    if ($realPath === false) {
        return null;
    }
    if (!page_size_path_is_inside($realPath, SRC_DIR)
        && !page_size_path_is_inside($realPath, DIST_DIR)) {
        return null;
    }

    return $realPath;
}

/** Lexically normalize an absolute path without requiring it to exist. */
function page_size_normalize_path(string $path): string
{
    $parts = [];
    foreach (explode('/', str_replace('\\', '/', $path)) as $part) {
        if ($part === '' || $part === '.') {
            continue;
        }
        if ($part === '..') {
            array_pop($parts);
            continue;
        }
        $parts[] = $part;
    }

    return '/' . implode('/', $parts);
}

function page_size_path_is_inside(string $path, string $directory): bool
{
    $path = page_size_normalize_path($path);
    $directory = rtrim(page_size_normalize_path($directory), '/');

    return $path === $directory || str_starts_with($path, $directory . '/');
}
