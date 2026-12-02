<?php

declare(strict_types=1);

/**
 * Cross-stitch artwork from the command line: stand-alone SVG files of the
 * lettering and motifs the site uses, for covers, slides and print.
 *
 *   php bin/stitch.php list                      motifs, themes and characters
 *   php bin/stitch.php text "HALLO UTRECHT"      lettering; "\n" starts a new line
 *   php bin/stitch.php motif tulip               one motif
 *   php bin/stitch.php sampler --year=2025       the sampler of the home page
 *   php bin/stitch.php grid < drawing.txt        a drawing of your own, see below
 *   php bin/stitch.php sheet                     every motif and the alphabet on one sheet
 *   php bin/stitch.php lint                      check all grids for mistakes
 *
 * Options (all optional):
 *   --theme=paper|linen|dark|delft|mono   thread colours           (paper)
 *   --background                          paint the cloth colour   (transparent)
 *   --padding=N                           empty cells around it    (1)
 *   --cell=N                              pixels per cell          (10)
 *   --weight=N                            thread thickness         (2.3)
 *   --code=r|b|#|o|g                      colour of text           (r)
 *   --align=left|center                   multi-line text          (left)
 *   --greeting=WORD                       word on the sampler      (WELKOM)
 *   --ascii                               print to the terminal instead of SVG
 *
 * The SVG goes to standard output; redirect it to a file.
 *
 * A drawing for "grid" is plain text, one character per cell:
 *   .  empty      #  ink      r  red thread      b  blue      o  bloom      g  leaf
 */

use App\Ascii\Banner;
use App\Ascii\Export;
use App\Ascii\Motif;
use App\Ascii\SamplerFont;
use App\Ascii\Stitch;

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require __DIR__ . '/../app/bootstrap.php';

$options = ['theme' => 'paper', 'padding' => '1', 'cell' => '10', 'weight' => '2.3', 'code' => 'r', 'align' => 'left', 'greeting' => 'WELKOM'];
$arguments = [];
foreach (array_slice($argv, 1) as $argument) {
    if (preg_match('/^--([a-z]+)(?:=(.*))?$/s', $argument, $match) === 1) {
        $options[$match[1]] = $match[2] ?? '1';
    } else {
        $arguments[] = $argument;
    }
}
$command = $arguments[0] ?? 'help';
$subject = $arguments[1] ?? '';

/**
 * @param list<array{grid: list<string>, x?: int, y?: int, class?: string}> $layers
 * @param array<string, string> $options
 */
function output(array $layers, array $options): void
{
    if (isset($options['ascii'])) {
        // Later layers are drawn over earlier ones, as in the SVG.
        $canvas = [];
        foreach ($layers as $layer) {
            if (str_contains($layer['class'] ?? '', 'sails--b')) {
                continue;
            }
            foreach ($layer['grid'] as $rowIndex => $row) {
                foreach (str_split($row) as $column => $code) {
                    if (isset(Stitch::COLOURS[$code])) {
                        $canvas[($layer['y'] ?? 0) + $rowIndex][($layer['x'] ?? 0) + $column] = $code;
                    }
                }
            }
        }
        $height = $canvas === [] ? 0 : max(array_keys($canvas)) + 1;
        $width = $canvas === [] ? 0 : max(array_map(static fn (array $row): int => max(array_keys($row)), $canvas)) + 1;
        $grid = [];
        for ($y = 0; $y < $height; $y++) {
            $line = '';
            for ($x = 0; $x < $width; $x++) {
                $line .= $canvas[$y][$x] ?? '.';
            }
            $grid[] = $line;
        }
        echo Export::terminal($grid);

        return;
    }

    echo Export::svg(
        $layers,
        $options['theme'],
        (int) $options['padding'],
        isset($options['background']),
        max(1, (int) $options['cell']),
        (float) $options['weight']
    );
}

/**
 * Every motif and the alphabet, laid out on one sheet.
 *
 * @return list<array{grid: list<string>, x: int, y: int, class?: string}>
 */
function sheet(): array
{
    $layers = [];
    $x = 0;
    $tallest = 0;
    foreach (Motif::names() as $name) {
        $tallest = max($tallest, count(Motif::layers($name)[0]['grid']));
    }
    foreach (Motif::names() as $name) {
        $motif = Motif::layers($name);
        foreach ($motif as $layer) {
            $layers[] = ['x' => $x, 'y' => $tallest - count($motif[0]['grid'])] + $layer;
        }
        $x += strlen($motif[0]['grid'][0]) + 3;
    }

    $y = $tallest + 3;
    foreach (['ABCDEFGHIJKLM', 'NOPQRSTUVWXYZ', "0123456789 .-!'"] as $line) {
        $layers[] = ['grid' => Banner::grid($line), 'x' => 0, 'y' => $y];
        $y += SamplerFont::HEIGHT + 2;
    }

    return $layers;
}

try {
    switch ($command) {
        case 'list':
            echo 'Motifs:     ' . implode(', ', Motif::names()) . PHP_EOL;
            echo 'Themes:     ' . implode(', ', array_keys(Export::THEMES)) . PHP_EOL;
            echo 'Characters: ' . implode('', array_keys(SamplerFont::glyphs())) . PHP_EOL;
            echo 'Codes:      . empty';
            foreach (Stitch::COLOURS as $code => $name) {
                echo ', ' . $code . ' ' . $name;
            }
            echo PHP_EOL;
            break;

        case 'text':
            if ($subject === '') {
                throw new InvalidArgumentException('Give the text to stitch, for example: text "HALLO"');
            }
            $text = str_replace('\n', "\n", $subject);
            $supported = array_map('strval', array_keys(SamplerFont::glyphs()));
            foreach (array_unique(str_split(strtoupper(to_ascii(str_replace("\n", '', $text))))) as $character) {
                if (!in_array($character, $supported, true)) {
                    fwrite(STDERR, "Note: there is no glyph for \"$character\"; it is left out." . PHP_EOL);
                }
            }
            output([['grid' => Banner::grid($text, $options['align'], $options['code'])]], $options);
            break;

        case 'motif':
            output(Motif::layers($subject), $options);
            break;

        case 'sampler':
            output(Motif::samplerLayers(isset($options['year']) ? (int) $options['year'] : null, $options['greeting']), $options);
            break;

        case 'grid':
            $source = $subject === '' ? stream_get_contents(STDIN) : file_get_contents($subject);
            if ($source === false) {
                throw new InvalidArgumentException("Cannot read '$subject'.");
            }
            $grid = array_values(array_filter(
                preg_split('/\R/', rtrim((string) $source)) ?: [],
                static fn (string $row): bool => !str_starts_with($row, '//')
            ));
            $problems = Export::problems($grid, 'drawing');
            if ($problems !== []) {
                throw new InvalidArgumentException(implode(PHP_EOL, $problems));
            }
            output([['grid' => $grid]], $options);
            break;

        case 'sheet':
            output(sheet(), $options);
            break;

        case 'lint':
            $problems = [];
            foreach (Motif::names() as $name) {
                foreach (Motif::layers($name) as $layer) {
                    array_push($problems, ...Export::problems($layer['grid'], "motif '$name'"));
                }
            }
            foreach (SamplerFont::glyphs() as $character => $glyph) {
                array_push($problems, ...Export::problems($glyph, "glyph '$character'"));
                if (count($glyph) !== SamplerFont::HEIGHT) {
                    $problems[] = "glyph '$character': " . count($glyph) . ' rows instead of ' . SamplerFont::HEIGHT;
                }
            }
            if ($problems !== []) {
                throw new InvalidArgumentException(implode(PHP_EOL, $problems));
            }
            echo count(Motif::names()) . ' motifs and ' . count(SamplerFont::glyphs()) . ' glyphs checked, no problems.' . PHP_EOL;
            break;

        default:
            // The comment at the top of this file is the manual.
            preg_match('#/\*\*(.*?)\*/#s', (string) file_get_contents(__FILE__), $manual);
            echo trim((string) preg_replace('/^ \* ?/m', '', $manual[1])) . PHP_EOL;
            exit($command === 'help' ? 0 : 1);
    }
} catch (InvalidArgumentException $exception) {
    fwrite(STDERR, $exception->getMessage() . PHP_EOL);
    exit(1);
}
