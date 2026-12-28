<?php
require_once __DIR__ . "/constants.php";
require_once __DIR__ . "/vendor/php-markdown-lib-9.1/Michelf/MarkdownExtra.inc.php";
require_once __DIR__ . "/page_size.php";

use Michelf\MarkdownExtra;

/**
 * Parse the small, scalar-only frontmatter format used by this project.
 */
function parse_frontmatter($source)
{
    $lineBreak = '(?:\r\n|\r|\n)';
    $pattern = '/\A(?:\xEF\xBB\xBF)?---[ \t]*' . $lineBreak
        . '(.*?)' . $lineBreak . '---[ \t]*(?:' . $lineBreak . '|\z)/s';

    if (!preg_match($pattern, $source, $matches)) {
        return [[], $source];
    }

    $page = [];
    foreach (preg_split('/\r\n|\r|\n/', $matches[1]) as $line) {
        if (!preg_match('/^[ \t]*([A-Za-z0-9_-]+)[ \t]*:[ \t]*(.*?)[ \t]*$/', $line, $fields)) {
            continue;
        }

        $value = trim($fields[2]);
        if (strlen($value) >= 2) {
            $first = $value[0];
            $last = $value[strlen($value) - 1];
            if (($first === '"' && $last === '"') || ($first === "'" && $last === "'")) {
                $value = substr($value, 1, -1);
            }
        }
        $page[$fields[1]] = $value;
    }

    return [$page, substr($source, strlen($matches[0]))];
}

function escape_html($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Convert Markdown links to paths relative to the rendered HTML page.
 * Relative output works at a domain root, under a GitHub Pages repository
 * path, and when the dist directory is opened by another static server.
 */
function rewrite_internal_links($html, $pagePath, $sourcePath = null)
{
    return preg_replace_callback(
        '/(<a\b[^>]*\bhref\s*=\s*)(["\'])([^"\']*\.md(?:[?#][^"\']*)?)\2/i',
        function ($matches) use ($pagePath, $sourcePath) {
            $target = $matches[3];
            if (preg_match('/^\s*(?:[a-z][a-z0-9+.-]*:|\/\/|#)/i', $target)
                || preg_match('/\.php(?:\/|$)/i', $target)) {
                return $matches[0];
            }

            preg_match('/^([^?#]*)(.*)$/', $target, $parts);
            $targetPath = preg_replace('/\.md$/i', '.html', $parts[1]);
            $outputPagePath = preg_replace('/\.md$/i', '.html', $pagePath);
            $pageDirectory = trim(dirname($outputPagePath), '/');
            $sourceDirectory = trim(dirname($sourcePath ?? $pagePath), '/');
            $targetSegments = explode('/', trim($targetPath, '/'));

            if (!str_starts_with($parts[1], '/')) {
                $targetSegments = array_merge(
                    $sourceDirectory === '' ? [] : explode('/', $sourceDirectory),
                    $targetSegments
                );
            }

            $resolved = [];
            foreach ($targetSegments as $segment) {
                if ($segment === '' || $segment === '.') {
                    continue;
                }
                if ($segment === '..') {
                    array_pop($resolved);
                } else {
                    $resolved[] = $segment;
                }
            }

            $baseSegments = $pageDirectory === '' ? [] : explode('/', $pageDirectory);
            while ($baseSegments !== [] && $resolved !== [] && $baseSegments[0] === $resolved[0]) {
                array_shift($baseSegments);
                array_shift($resolved);
            }

            $relativePath = str_repeat('../', count($baseSegments)) . implode('/', $resolved);
            return $matches[1] . $matches[2] . $relativePath . $parts[2] . $matches[2];
        },
        $html
    );
}

/**
 * Rewrite public asset URLs relative to the rendered page depth.
 */
function rewrite_asset_links($html, $pagePath)
{
    $outputPagePath = preg_replace('/\.md$/i', '.html', $pagePath);
    $pageDirectory = trim(dirname($outputPagePath), '/');
    $assetPrefix = str_repeat('../', $pageDirectory === '' ? 0 : count(explode('/', $pageDirectory)));

    return preg_replace_callback(
        '/(\b(?:href|src|srcset)\s*=\s*)(["\'])(.*?)\2/is',
        function ($matches) use ($assetPrefix) {
            $value = preg_replace(
                '~(^|[\s,(])/(?:page/)?assets/~',
                '$1' . $assetPrefix . 'assets/',
                $matches[3]
            );
            return $matches[1] . $matches[2] . $value . $matches[2];
        },
        $html
    );
}

function resolve_layout($page)
{
    $name = $page['layout'] ?? '';
    if (is_string($name) && preg_match('/^[A-Za-z0-9_-]+$/', $name)) {
        $path = LAYOUT_DIR . '/' . $name . '.php';
        if (is_file($path)) {
            return $path;
        }
    }

    return LAYOUT_DIR . '/default.php';
}


/**
 *   render_func takes in
 *   - path: a string path to the markdown file to be rendered
 *   - ext: a string of the file extension (.md)
 *   - _src: an open file handle for the file
 *
 *   and it returns a string of the HTML file rendered from that markdown file,
 *   with appropriate headers and title
 *
 */
function render_func($path, $ext, $_src = "")
{
    $page = [];

    // Render the source after removing optional page frontmatter.
    if ($ext === "md") {
        [$page, $source] = parse_frontmatter(stream_get_contents($_src));
        $body = markdown_to_html($source);
    } else if ($ext === "html" || $ext === "htm") {
        //Source is HTML anyway
        $body = stream_get_contents($_src);
    }
    fclose($_src);

    // Handle header and footer
    $header = null;
    $footer = null;
    $editingHeader = strpos($path, 'header.md') !== false;
    $editingFooter = strpos($path, 'footer.md') !== false;
    $editingHtml = $ext === 'html' || $ext === 'htm';

    // if rendering header or footer, they should be rendered in their correct layout-position,
    if ($editingHeader) {
        $header = $body;
        $body = "";
        $footer = "";
    } else if ($editingFooter) {
        $footer = $body;
        $header = "";
        $body = "";
        // if html is being editied, header or footer should not be displayed
    } else if ($editingHtml) {
        $header = "";
        $footer = "";
    } else {
        $header = render_flexible_layout("header.md", $path);
        $footer = render_flexible_layout("footer.md", $path);
    }

    $title = ($page['title'] ?? '') !== ''
        ? escape_html($page['title'])
        : null;
    $description = ($page['description'] ?? '') !== ''
        ? escape_html($page['description'])
        : null;
    $layoutPath = resolve_layout($page);

    ob_start();
    include $layoutPath;
    $output = ob_get_clean();
    $output = rewrite_internal_links($output, $path);
    return rewrite_asset_links($output, $path);
}

/*
 *   If the inputted file is a .md file, then it renders it and then saves the render to dist
 *   assets are copied to dist, while other files are linked to their source
 */
function save_dist($relative_src_path)
{
    $ext = pathinfo($relative_src_path, PATHINFO_EXTENSION);
    if ($ext == "md") {
        $_md_src = fopen(SRC_DIR . $relative_src_path, "r") or die("File not found: " . $relative_src_path);
        $output = render_func($relative_src_path, $ext, $_md_src);
        $output_dest_path = DIST_DIR . preg_replace('"\.md$"', '.html', $relative_src_path);
        $output = add_page_size($output, $output_dest_path);
    } else {
        $output_dest_path = DIST_DIR . $relative_src_path;
    }
    $directoryPath = dirname($output_dest_path);
    // check if the directory exists that will contain the rendered html file
    if (!is_dir($directoryPath)) {
        mkdir($directoryPath, 0755, true);
    }
    // if its a markdown source file, then copy the actual html over there
    if ($ext == "md") {
        file_put_contents($output_dest_path, $output);
    }
    // Copy assets into dist so the build output is self-contained.
    else if (str_starts_with($relative_src_path, '/assets/')) {
        // Replace symlinks left by builds from older versions.
        if (is_link($output_dest_path)) {
            unlink($output_dest_path);
        }
        copy(SRC_DIR . $relative_src_path, $output_dest_path);
    }
    // otherwise just create a symlink back to the source file (in order to save space)
    else {
        $targetPath = $output_dest_path;
        $absoluteSrcPath = SRC_DIR . $relative_src_path;
        @symlink($absoluteSrcPath, $targetPath);
    }
}

function save_all_to_dist($dir)
{
    // RecursiveDirectoryIterator to iterate through the directory
    $iterator = new RecursiveIteratorIterator(
        new RecursiveCallbackFilterIterator(
            new RecursiveDirectoryIterator($dir, RecursiveDirectoryIterator::SKIP_DOTS),
            function ($current, $key, $iterator) {
                // Skip directories that should not be included in the build output.
                $skipDirs = ['layout', 'cms', 'dist', 'update'];
                if ($current->isDir() && in_array($current->getBasename(), $skipDirs)) {
                    return false;  // Skip this directory
                }
                return true;  // Otherwise, include this file/directory
            }
        ),
        RecursiveIteratorIterator::LEAVES_ONLY // Only return files, not directories
    );
    foreach ($iterator as $file) {

        // process only regular files (not directories)
        if ($file->isFile()) {
            $absolutePath = $file->getRealPath();
            $relativePath = "/" . str_replace(SRC_DIR . DIRECTORY_SEPARATOR, '', $absolutePath);
            save_dist($relativePath); // save_dist on the file
        }
    }
}


/* Takes in a markdown file and renders it to HTML using MarkdownExtra. */
function markdown_to_html($file)
{
    if (is_resource($file)) {
        $source = stream_get_contents($file);
    } else {
        $source = (string) $file;
    }

    return MarkdownExtra::defaultTransform($source);
}

function delTree($dir)
{
    $files = array_diff(scandir($dir), array('.', '..'));
    foreach ($files as $file) {
        $path = "$dir/$file";

        // If it's a symlink, just unlink it (do not follow into it)
        if (is_link($path)) {
            unlink($path);

            // If it's a directory (and not a symlink), recurse
        } elseif (is_dir($path)) {
            delTree($path);

            // Otherwise, regular file — delete it
        } else {
            unlink($path);
        }
    }
    return rmdir($dir);
}

function render_file($path, $pagePath = null, $sourcePath = null)
{
    $src = fopen($path, 'r');
    $rendered = markdown_to_html($src);
    fclose($src);
    return $pagePath === null
        ? $rendered
        : rewrite_internal_links($rendered, $pagePath, $sourcePath);
}
/*
 *  Recursively look for $fileName to render in $targetURI dir. If not found in $targetURI dir, then look in parent folder(s).
 *  This feauture allows for flexible use of e.g. header/footer, where a folder can have its own header/footer. 
 *  This is useful for localisation (l10n). Make your site in another language by making a new folder e.g. /en/ and make a header.md and footer.md
 */
function render_flexible_layout($fileName, $targetURI, $pagePath = null){
    $pagePath ??= $targetURI;
    $parent = dirname($targetURI);
    $filePath = SRC_DIR . $parent . "/" . $fileName;
    if (file_exists($filePath)) {
        return render_file($filePath, $pagePath, $parent . "/" . $fileName);
    }
    elseif ($parent == "/"){
        return "";
    }
    else {
        return render_flexible_layout($fileName, $parent, $pagePath);
    }
}
