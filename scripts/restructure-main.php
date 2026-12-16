<?php
// Restructure the main landmark (v1.1.0 corrective pass).
// The shared header must not open <main> inside a table cell: the parser closes it
// at the cell boundary and the page content falls outside the landmark.
// This moves the header include to just after <body> and opens <main id="cp-main">
// there, wrapping the page's real content. Exactly one </main> is kept, before
// </body> (or before </html> when the page has no body end tag).
$root = dirname(__DIR__);
$include = '<?php include("headerParcel.php"); ?>';
$changed = array();
foreach (glob($root . '/public/*.php') as $file) {
    $src = file_get_contents($file);
    if (strpos($src, $include) === false) continue;
    $orig = $src;

    // 1. Remove every copy of the include line.
    $src = preg_replace('~[ \t]*<\?php include\("headerParcel\.php"\); \?>[ \t]*\r?\n?~', '', $src);

    // 2. Drop any pre-existing main wrappers so exactly one is inserted.
    $src = preg_replace('~[ \t]*<main[^>]*>\r?\n?~', '', $src);
    $src = preg_replace('~[ \t]*</main>\r?\n?~', '', $src);

    // 3. Insert header + main right after <body>.
    $src = preg_replace('~(<body[^>]*>)\r?\n?~', "$1\n" . $include . "\n<main id=\"cp-main\" tabindex=\"-1\">\n", $src, 1);

    // 4. Close main before </body>, or before </html> if there is no body end.
    if (preg_match('~</body>~', $src)) {
        $src = preg_replace('~</body>~', "</main>\n</body>", $src, 1);
    } else {
        $src = preg_replace('~</html>~', "</main>\n</body>\n</html>", $src, 1);
    }
    // 5. A page without any end tag still gets the close.
    if (strpos($src, '</main>') === false) {
        $src .= "\n</main>\n</body>\n</html>\n";
    }

    if ($src !== $orig) {
        file_put_contents($file, $src);
        $changed[] = basename($file);
    }
}
echo count($changed) . " files:\n" . implode(' ', $changed) . "\n";
