<?php

/**
 * Views aur controllers ke English text ko translatable (__()) banata hai,
 * lang/hi.json ke dictionary ke hisaab se.
 *
 *   php tools/translate-views.php            -> dry run: sirf dikhata hai kya badlega
 *   php tools/translate-views.php --write    -> backup lekar files badalta hai
 *   php tools/translate-views.php --report   -> jo text dictionary me nahi mila uski list
 *
 * Project ke root folder se chalayein.
 */

$root = dirname(__DIR__);
$dictFile = $root . '/lang/hi.json';

if (! is_file($dictFile)) {
    fwrite(STDERR, "lang/hi.json nahi mili. Is script ko project root se chalayein.\n");
    exit(1);
}

$dict = json_decode(file_get_contents($dictFile), true);
if (! is_array($dict)) {
    fwrite(STDERR, "lang/hi.json valid JSON nahi hai.\n");
    exit(1);
}

$write = in_array('--write', $argv, true);
$report = in_array('--report', $argv, true);

/** Purani files me jo Hinglish text tha, use pehle English kar do */
const FIXES = [
    'Off rakhne par user ko verification email bheji jayegi.' => 'If off, a verification email will be sent to the user.',
];

/** Report me ye text mat dikhao (translate nahi hone chahiye) */
const IGNORE = ['Ctrl K', 'Esc', 'Enter', 'Product Manager', 'English', 'Laravel'];

function esc(string $s): string
{
    return str_replace(['\\', "'"], ['\\\\', "\\'"], $s);
}

/** Text ka ek tukda: {{ expr }} ko :p0, :p1 bana kar dictionary me dhoondho */
function translateUnit(string $raw, array $echo, array $dict, array &$missing, int &$count): string
{
    $trim = trim($raw);
    if ($trim === '' || str_contains($trim, "\x05")) {
        return $raw;
    }

    $params = [];
    $text = preg_replace_callback('/\x01(\d+)\x02/', function ($m) use (&$params, $echo) {
        $name = 'p' . count($params);
        $params[$name] = trim(substr($echo[(int) $m[1]], 2, -2));

        return ':' . $name;
    }, $trim);

    $key = preg_replace('/\s+/', ' ', html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8'));

    if (! isset($dict[$key])) {
        if (preg_match('/\p{L}{3}/u', $key) && ! in_array($key, IGNORE, true)) {
            $missing[$key] = true;
        }

        return $raw;
    }

    $lead = substr($raw, 0, strlen($raw) - strlen(ltrim($raw)));
    $trail = substr($raw, strlen(rtrim($raw)));

    $args = '';
    if ($params) {
        $pairs = [];
        foreach ($params as $name => $expr) {
            $pairs[] = "'{$name}' => {$expr}";
        }
        $args = ', [' . implode(', ', $pairs) . ']';
    }

    $count++;

    return $lead . "{{ __('" . esc($key) . "'" . $args . ') }}' . $trail;
}

/** 'Exact English text' (Capital se shuru) ko __('...') me lapetna */
function wrapQuoted(string $src, array $dict, int &$count): string
{
    $pattern = '/__\(\s*\'(?:[^\'\\\\\n]|\\\\.)*\'|(?<![\w\\\\$])\'((?:[^\'\\\\\n]|\\\\.)*)\'/';

    return preg_replace_callback($pattern, function ($m) use ($dict, &$count) {
        if (! isset($m[1])) {
            return $m[0]; // pehle se __('...') hai
        }

        $plain = str_replace("\\'", "'", $m[1]);
        if ($plain === '' || ! preg_match('/^[A-Z]/', $plain) || ! isset($dict[$plain])) {
            return $m[0];
        }

        $count++;

        return "__('" . esc($plain) . "')";
    }, $src);
}

/** <script> ke andar ke kuch seedhe patterns */
function processJs(string $js, array $dict, int &$count): string
{
    $simple = function (string $pattern, string $prefix, string $suffix) use (&$js, $dict, &$count) {
        $js = preg_replace_callback($pattern, function ($m) use ($dict, &$count, $prefix, $suffix) {
            $plain = str_replace("\\'", "'", $m[2]);
            if (! isset($dict[$plain])) {
                return $m[0];
            }
            $count++;

            return $m[1] . $prefix . "t('" . esc($plain) . "')" . $suffix;
        }, $js);
    };

    $simple('/(\.textContent\s*=\s*)\'((?:[^\'\\\\\n]|\\\\.)*)\'/', '', '');
    $simple('/(\blabel:\s*)\'((?:[^\'\\\\\n]|\\\\.)*)\'/', '', '');
    $simple('/(\bshowMessage\()\'((?:[^\'\\\\\n]|\\\\.)*)\'/', '', '');

    // confirmDelete(`... ${expr} ...`)
    $js = preg_replace_callback('/confirmDelete\(\s*`((?:[^`\\\\]|\\\\.)*)`/s', function ($m) use ($dict, &$count) {
        $params = [];
        $key = preg_replace_callback('/\$\{([^}]*)\}/', function ($p) use (&$params) {
            $name = 'p' . count($params);
            $params[$name] = trim($p[1]);

            return ':' . $name;
        }, $m[1]);

        if (! isset($dict[$key])) {
            return $m[0];
        }

        $count++;
        $obj = '';
        if ($params) {
            $pairs = [];
            foreach ($params as $name => $expr) {
                $pairs[] = "{$name}: {$expr}";
            }
            $obj = ', { ' . implode(', ', $pairs) . ' }';
        }

        return "confirmDelete(t('" . esc($key) . "'" . $obj . ')';
    }, $js);

    // 'No results for "' + q + '"'
    $before = $js;
    $js = str_replace("'No results for \"' + q + '\"'", "t('No results for \":q\"', { q: q })", $js);
    if ($js !== $before) {
        $count++;
    }

    return $js;
}

function processBlade(string $src, array $dict, array &$missing, int &$count): string
{
    $src = str_replace(array_keys(FIXES), array_values(FIXES), $src);

    // Dates ke mahine Hindi me
    $src = str_replace(["->format('d M", "->format('M Y')"], ["->translatedFormat('d M", "->translatedFormat('M Y')"], $src);

    // 1. Comments, <script>, <style> ko side me rakho
    $blocks = [];
    $src = preg_replace_callback(
        '/\{\{--.*?--\}\}|<script\b.*?<\/script>|<style\b.*?<\/style>/is',
        function ($m) use (&$blocks) {
            $blocks[] = $m[0];

            return "\x05" . (count($blocks) - 1) . "\x06";
        },
        $src
    );

    // 2. @php blocks, {{ }} aur {!! !!}
    $echo = [];
    $dirs = [];
    $src = preg_replace_callback('/@php\b.*?@endphp|\{!!.*?!!\}|\{\{.*?\}\}/s', function ($m) use (&$echo, &$dirs) {
        if ($m[0][0] === '{' && $m[0][1] === '{') {
            $echo[] = $m[0];

            return "\x01" . (count($echo) - 1) . "\x02";
        }
        $dirs[] = $m[0];

        return "\x03" . (count($dirs) - 1) . "\x04";
    }, $src);

    // 3. Blade directives (@if (...), @foreach (...), @selected(...) ...)
    $names = 'elseif|else|endif|if|unless|endunless|forelse|endforelse|empty|endempty|foreach|endforeach|for|endfor|'
        . 'isset|endisset|can|endcan|cannot|endcannot|auth|endauth|guest|endguest|error|enderror|selected|checked|'
        . 'disabled|csrf|method|include|extends|section|endsection|yield|push|endpush|stack|json|class';
    $src = preg_replace_callback(
        '/@(?:' . $names . ')\b(?:[ \t]*\((?:[^()]|\((?:[^()]|\([^()]*\))*\))*\))?/',
        function ($m) use (&$dirs) {
            $dirs[] = $m[0];

            return "\x03" . (count($dirs) - 1) . "\x04";
        },
        $src
    );

    // 4a. Text nodes: >text<
    $src = preg_replace_callback('/>([^<>]+)</', function ($m) use ($echo, $dict, &$missing, &$count) {
        $parts = preg_split('/(\x03\d+\x04)/', $m[1], -1, PREG_SPLIT_DELIM_CAPTURE);
        $out = '';
        foreach ($parts as $part) {
            $out .= str_contains($part, "\x03") ? $part : translateUnit($part, $echo, $dict, $missing, $count);
        }

        return '>' . $out . '<';
    }, $src);

    // 4b. Attributes: placeholder, title, aria-label, alt, data-label, data-text
    $src = preg_replace_callback(
        '/\b(placeholder|title|aria-label|alt|data-label|data-text)=(["\'])((?:(?!\2)[^\n<>])*)\2/u',
        function ($m) use ($echo, $dict, &$count) {
            if (str_contains($m[3], "\x03") || str_contains($m[3], "\x05")) {
                return $m[0];
            }
            $ignored = [];
            $result = translateUnit($m[3], $echo, $dict, $ignored, $count);

            return $result === $m[3] ? $m[0] : $m[1] . '="' . $result . '"';
        },
        $src
    );

    // 5. Tokens wapas
    $restore = function (string $text) use (&$echo, &$dirs): string {
        $text = preg_replace_callback('/\x01(\d+)\x02/', fn ($m) => $echo[(int) $m[1]], $text);

        return preg_replace_callback('/\x03(\d+)\x04/', fn ($m) => $dirs[(int) $m[1]], $text);
    };
    do {
        $before = $src;
        $src = $restore($src);
    } while ($src !== $before);

    // 6. Code ke andar ke 'English text' (array values, ternary, @section ...)
    $src = wrapQuoted($src, $dict, $count);

    // 7. <script> blocks ke patterns, phir blocks wapas
    foreach ($blocks as $i => $block) {
        if (stripos($block, '<script') === 0) {
            $blocks[$i] = processJs($block, $dict, $count);
        }
    }
    do {
        $before = $src;
        $src = preg_replace_callback('/\x05(\d+)\x06/', fn ($m) => $blocks[(int) $m[1]], $src);
    } while ($src !== $before);

    return $src;
}

function processPhp(string $src, array $dict, int &$count): string
{
    $lines = explode("\n", $src);
    foreach ($lines as $i => $line) {
        // Activity log ke text aur role/verified ke labels database me jate hain, unhe English hi rakho
        if (str_contains($line, 'Activity::log(') || str_contains($line, "'role'") || str_contains($line, "'verified'")) {
            continue;
        }
        $lines[$i] = wrapQuoted($line, $dict, $count);
    }

    return implode("\n", $lines);
}

// ---------- Files dhoondho aur chalao ----------
$files = [];
$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root . '/resources/views', FilesystemIterator::SKIP_DOTS));
foreach ($iterator as $file) {
    if (str_ends_with($file->getFilename(), '.blade.php')) {
        $files[] = $file->getPathname();
    }
}
foreach (glob($root . '/app/Http/Controllers/*.php') as $file) {
    $files[] = $file;
}
sort($files);

$backupDir = $root . '/storage/i18n-backup-' . date('Ymd-His');
$missing = [];
$totalChanged = 0;
$totalCount = 0;

foreach ($files as $file) {
    $rel = ltrim(substr($file, strlen($root)), '/');
    $original = file_get_contents($file);
    $count = 0;

    $updated = str_ends_with($file, '.blade.php')
        ? processBlade($original, $dict, $missing, $count)
        : processPhp($original, $dict, $count);

    if ($updated === $original) {
        continue;
    }

    $totalChanged++;
    $totalCount += $count;

    if ($report) {
        continue;
    }

    echo sprintf("%-60s %d badlav\n", $rel, $count);

    if ($write) {
        $target = $backupDir . '/' . $rel;
        if (! is_dir(dirname($target))) {
            mkdir(dirname($target), 0775, true);
        }
        copy($file, $target);
        file_put_contents($file, $updated);
    }
}

if ($report) {
    ksort($missing);
    echo "Dictionary me nahi mila (" . count($missing) . "):\n";
    foreach (array_keys($missing) as $text) {
        echo "  - {$text}\n";
    }
    exit(0);
}

echo "\n{$totalChanged} files, {$totalCount} badlav";
echo $write ? "\nBackup: " . substr($backupDir, strlen($root) + 1) . "\n" : "  (dry run: kuch likha nahi gaya, --write lagakar chalayein)\n";
