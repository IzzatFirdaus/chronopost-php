<?php
// Bind adjacent table-cell label text to form controls (v1.1.0 accessibility pass).
// Pattern converted:
//   <td class="...">Some label: [*]</td> ... <input|select|textarea ... id="x" ...>
// becomes
//   <td class="..."><label for="x">Some label:</label> [*]</td> ...
// Only the label text is wrapped; nothing moves, so the table structure is preserved.
// Usage: php scripts/bind-labels.php [--write] file1.php file2.php ...
$write = in_array('--write', $argv, true);
$files = array_values(array_filter(array_slice($argv, 1), fn($a) => $a !== '--write'));
$total = 0;

foreach ($files as $file) {
    $lines = file($file);
    $changed = 0;
    foreach ($lines as $i => $line) {
        if (stripos($line, '<label') !== false) continue;
        if (!preg_match('~<td([^>]*)>(\s*)([^<>]+?)\s*(\*?)\s*</td>~', $line, $m)) continue;
        if (trim(str_replace('&nbsp;', '', $m[3])) === '') continue; // spacer cell

        for ($j = $i + 1; $j < min($i + 6, count($lines)); $j++) {
            if (preg_match('~</tr>~i', $lines[$j])) break;
            if (!preg_match('~<(input|select|textarea)[^>]*>~i', $lines[$j], $control)) continue;
            if (preg_match('~type="(submit|hidden|button|reset)"~i', $control[0])) continue;
            if (preg_match('~id="([^"]+)"~', $control[0], $idm)) {
                $id = $idm[1];
            } elseif (preg_match('~name="([^"]+)"~', $control[0], $nm)) {
                $id = $nm[1];
            } else {
                continue;
            }
            $label = '<label for="' . htmlspecialchars($id) . '">' . $m[3] . '</label>';
            $newCell = $m[1] !== '' ? '<td' . $m[1] . '>' : '<td>';
            $newCell .= $m[2] . $label . ($m[4] !== '' ? ' ' . $m[4] : '') . '</td>';
            $lines[$i] = str_replace($m[0], $newCell, $line);
            $changed++;
            break;
        }
    }
    echo basename($file) . ": $changed labels\n";
    if ($write && $changed) file_put_contents($file, implode('', $lines));
    $total += $changed;
}
echo "total: $total\n";
