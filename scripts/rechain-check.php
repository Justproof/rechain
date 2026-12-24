<?php

/**
 * The mechanical half of the causal-chain checks, for the before and draft
 * HTML of one article. Run it directly or through an adapter's wrapper.
 *
 *   php scripts/rechain-check.php BEFORE.html DRAFT.html [checks|first-words|closes|british] [--banned=FILE]
 *
 * "checks" prints the invariant counts a rechain must not change, the label
 * test from docs/causal-chain.md, the banned-phrase scan, and the British
 * spellings the house style bans. The last line is the verdict (exit 1 on
 * stop). "first-words" prints the first clause of every paragraph under each
 * H2, which is the first-words test laid out for reading. "closes" prints the
 * last two sentences of each section with the words that widen a claim marked, which
 * is the scope test from docs/premise.md laid out for reading. "british" scans
 * DRAFT alone (a wrapper passes the hero alt text this way). The swap test
 * stays a reading.
 *
 * --banned=FILE reads the project's own ban list: a Markdown file with fenced
 * banned-hard, banned-once and banned-allow blocks (format in README.md).
 * Hard entries stop at one hit, once entries at two, allow entries are
 * removed before matching. Without it, a built-in hard list stands in. Em
 * dashes stop either way.
 */
$args = array_slice($argv, 1);
$bannedFile = null;
foreach ($args as $i => $arg) {
    if (str_starts_with($arg, '--banned=')) {
        $bannedFile = substr($arg, 9);
        unset($args[$i]);
    }
}
[$before, $draft, $mode] = [...array_values($args), null, null, null];
$mode ??= 'checks';

if (! $before || ! $draft || ! is_file($before) || ! is_file($draft)) {
    fwrite(STDERR, "usage: rechain-check.php BEFORE.html DRAFT.html [checks|first-words|closes|british] [--banned=FILE]\n");
    exit(2);
}

/**
 * The built-in hard list, used only when no --banned file is given. Same
 * entry syntax as a banned-hard block.
 *
 * @var list<string>
 */
const BUILT_IN_HARD = [
    'honest', 'honestly', 'honesty', 'quietly', 'genuinely', 'landscape',
    're:\bdeep[- ]dive\b',
    'the good news', 'the math', 'bottom line', 'under the hood',
    're:\b(?:lands|landed)\b',
    're:\blanding\b(?!\s+(?:pages?|zones?|gear))',
    're:\bunlock(?:s|ing)?\b(?!\s+(?:(?:the|your|a)\s+)?(?:domain|door|account|phone|device|screen|file|laptop)s?\b)',
    're:\bleverag(?:es|ed|ing)\b',
    're:\belevat(?:e|es|ed|ing)\b(?!\s+(?:privileges?|permissions?|access|rights))',
];

/**
 * Stands in the scanned text where a block element (paragraph, heading, list
 * item, cell) opened or closed. Stripped from the hits that are printed.
 */
const BLOCK_EDGE = "\u{00B6}";

/**
 * Parses a ban-list file. A since:STAMP prefix is dropped: it exists to spare
 * old shipped copy, and a draft is new copy.
 *
 * @return array{hard: list<string>, once: list<string>, allow: list<string>}
 */
function bannedRules(string $markdown): array
{
    preg_match_all('/```banned-(hard|once|allow)\R(.*?)```/s', $markdown, $blocks, PREG_SET_ORDER);
    $rules = ['hard' => [], 'once' => [], 'allow' => []];
    foreach ($blocks as [, $tier, $body]) {
        foreach (preg_split('/\R/', $body) ?: [] as $line) {
            $line = trim($line);
            if ($line === '' || str_starts_with($line, '#')) {
                continue;
            }
            $rules[$tier][] = preg_replace('/^since:\d{4}_\d{2}_\d{2}_\d{6}\s+/', '', $line) ?? $line;
        }
    }

    return $rules;
}

/** A literal entry matches as whole words, any whitespace between them; re: is a PCRE body. */
function bannedPattern(string $entry): string
{
    if (str_starts_with($entry, 're:')) {
        return '~'.substr($entry, 3).'~iu';
    }

    return '~\b'.preg_replace('/\s+/', '\s+', preg_quote($entry, '~')).'\b~iu';
}

if ($bannedFile !== null) {
    if (! is_file($bannedFile)) {
        fwrite(STDERR, "rechain-check: no ban list at {$bannedFile}\n");
        exit(2);
    }
    $bannedRules = bannedRules((string) file_get_contents($bannedFile));
    if ($bannedRules['hard'] === [] && $bannedRules['once'] === []) {
        fwrite(STDERR, "rechain-check: {$bannedFile} has no banned-hard or banned-once block\n");
        exit(2);
    }
    foreach ([...$bannedRules['hard'], ...$bannedRules['once']] as $entry) {
        if (@preg_match(bannedPattern($entry), '') === false) {
            fwrite(STDERR, "rechain-check: invalid pattern in {$bannedFile}: {$entry}\n");
            exit(2);
        }
    }
} else {
    $bannedRules = ['hard' => BUILT_IN_HARD, 'once' => [], 'allow' => []];
}

$british = '~\b\w*(?:centre|colour|favour|behaviour|neighbour|honour|labour|organis|analys(?:e|ed|ing)\b|licence|programme|grey|fibre|metre|litre|defence|offence|catalogue|optimis|recognis|realis(?!t)|minimis|maximis|prioritis|summaris|standardis|utilis|customis|labell|modell|travell|cancell|judgement|towards|whilst|amongst|cheque|tyre|kerb|aluminium|manoeuvre)\w*~i';

/**
 * A CamelCase token (OKCountyRecords, a brand or a domain) is a proper noun, and
 * a stem found across its case join ("CountyRecords" holds "tyre") is not a
 * spelling. All-caps and lowercase words are still scanned.
 */
$isWord = static fn (string $token): bool => preg_match('~[a-z][A-Z]~', $token) !== 1;

$b = (string) file_get_contents($before);
$d = (string) file_get_contents($draft);

function text(string $html): string
{
    $html = preg_replace('~<(script|style)\b.*?</\1>~is', '', $html) ?? $html;
    $html = preg_replace('~</(p|li|h[1-6]|td|th|dd|dt|summary|figcaption)>~i', "\n", $html) ?? $html;

    return html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5);
}

function wordCount(string $html): int
{
    $html = preg_replace('~<details.*?</details>~s', '', $html) ?? $html;

    return str_word_count(text($html));
}

/**
 * @param  (callable(string): bool)|null  $keep  drops a match when it returns false
 * @return list<string> lines of "context" for every match of $re in $text
 */
function hits(string $text, string $re, ?callable $keep = null): array
{
    preg_match_all($re, $text, $m, PREG_OFFSET_CAPTURE);
    $out = [];
    foreach ($m[0] as [$match, $offset]) {
        if ($keep !== null && ! $keep($match)) {
            continue;
        }
        $start = max(0, $offset - 45);
        $snippet = substr($text, $start, strlen($match) + 90);
        $snippet = trim(preg_replace('~\s+~', ' ', str_replace(BLOCK_EDGE, ' ', $snippet)) ?? $snippet, " \xC2\xB6");
        $match = trim(preg_replace('~\s+~', ' ', str_replace(BLOCK_EDGE, ' ', $match)) ?? $match);
        $out[] = sprintf('"%s"  ...%s...', $match, $snippet);
    }

    return $out;
}

if ($mode === 'british') {
    $britishHits = hits(text($d), $british, $isWord);
    echo $britishHits === [] ? "none\n" : '  '.implode("\n  ", $britishHits)."\n";
    exit($britishHits === [] ? 0 : 1);
}

if ($mode === 'first-words') {
    $sections = preg_split('~(?=<h2\b)~i', $d) ?: [$d];
    foreach ($sections as $i => $section) {
        $heading = 'Opening (before the first H2)';
        if (preg_match('~<h2\b[^>]*>(.*?)</h2>~is', $section, $h)) {
            $heading = trim(text($h[1]));
        }
        echo "\n## {$heading}\n";
        $blocks = [];
        preg_match_all('~<(p|li)\b[^>]*>(.*?)</\1>~is', $section, $m, PREG_SET_ORDER);
        foreach ($m as $block) {
            $t = trim(preg_replace('~\s+~', ' ', text($block[2])) ?? '');
            if ($t === '') {
                continue;
            }
            $isList = strtolower($block[1]) === 'li';
            if ($isList && $i !== 0 && stripos($heading, 'TL;DR') === false) {
                continue; // list items are parallel inside; only the TL;DR and opening lists are chained
            }
            preg_match('~^(.{12,}?)(?:[,.;:]|\s(?:so|but|because|which|and)\s)~u', $t.' ', $c);
            $clause = isset($c[1]) ? $c[1] : mb_substr($t, 0, 90);
            $blocks[] = ($isList ? '  - ' : '  ').mb_substr(trim($clause), 0, 110);
        }
        echo implode("\n", $blocks), "\n";
    }
    echo "\nRead each section top to bottom: it should read as a short argument, not a table of contents.\n";
    exit(0);
}

/**
 * Words that widen a claim (docs/premise.md, the scope test). Marked for a
 * reading, never counted as a fault: "each" and "will" are often right.
 */
const WIDENERS = '~\b(either way|the next|no one|will|every|all|any|each|none|most|anyone|whoever|whenever)\b~iu';

/**
 * The sentences of a paragraph, in order. Abbreviations, initials, decimals
 * and clock times ("2:20 a.m. ET") do not end a sentence.
 *
 * @return list<string>
 */
function sentences(string $paragraph): array
{
    $guard = "\u{2024}";
    $text = preg_replace_callback(
        '~\b(?:[A-Za-z]\.){2,}|\b(?:v|vs|Mr|Mrs|Ms|Dr|St|No|Inc|Ltd|Co|Corp|Jr|Sr|etc|approx|Fig)\.~u',
        fn (array $m): string => str_replace('.', $guard, $m[0]),
        $paragraph,
    ) ?? $paragraph;
    $parts = preg_split('~(?<=[.!?])["\'\x{201D}\x{2019})\]]*\K\s+(?=["\'\x{201C}\x{2018}(\[]*[A-Z0-9])~u', $text) ?: [$text];

    return array_values(array_filter(array_map(
        fn (string $part): string => trim(str_replace($guard, '.', $part)),
        $parts,
    ), fn (string $part): bool => $part !== ''));
}

/**
 * The prose paragraphs of one section, with everything that is not the
 * section's own argument removed: figures, accordions, quotes and their
 * attributions, button rows, tables, lists, and a "Sources:" line.
 *
 * @return list<string>
 */
function proseParagraphs(string $sectionHtml): array
{
    $dom = new DOMDocument;
    @$dom->loadHTML('<?xml encoding="UTF-8"><div>'.$sectionHtml.'</div>', LIBXML_NOERROR | LIBXML_NOWARNING);
    $xpath = new DOMXPath($dom);
    $drop = '//figure|//details|//blockquote|//table|//ul|//ol|//script|//style|//h2'
        .'|//*[@data-callout="actions" or @data-callout="quote" or @data-callout="quote-with-image"]';
    foreach (iterator_to_array($xpath->query($drop) ?: []) as $node) {
        $node->parentNode?->removeChild($node);
    }
    $paragraphs = [];
    foreach ($xpath->query('//p') ?: [] as $p) {
        $t = trim(preg_replace('~\s+~u', ' ', $p->textContent) ?? '');
        if ($t === '' || preg_match('~^Sources?:~i', $t)) {
            continue;
        }
        $paragraphs[] = $t;
    }

    return $paragraphs;
}

if ($mode === 'closes') {
    $sections = preg_split('~(?=<h2\b)~i', $d) ?: [$d];
    foreach ($sections as $section) {
        $heading = 'Opening (before the first H2)';
        if (preg_match('~<h2\b[^>]*>(.*?)</h2>~is', $section, $h)) {
            $heading = trim(preg_replace('~\s+~', ' ', text($h[1])) ?? '');
        }
        if (preg_match('~TL;?DR|FAQ|Frequently Asked|Key Takeaways|^Sources\b|^About\b|^Related\b~i', $heading)) {
            continue;
        }
        $paragraphs = proseParagraphs($section);
        if ($paragraphs === []) {
            continue;
        }
        $tail = sentences(end($paragraphs));
        if (count($tail) < 2 && count($paragraphs) > 1) {
            $tail = [...array_slice(sentences($paragraphs[count($paragraphs) - 2]), -1), ...$tail];
        }
        $tail = array_slice($tail, -2);
        $close = (string) array_pop($tail);
        echo "\n## {$heading}\n";
        foreach ($tail as $lead) {
            echo '  before: ', preg_replace(WIDENERS, '[[$1]]', $lead), "\n";
        }
        echo '  close:  ', preg_replace(WIDENERS, '[[$1]]', $close), "\n";
    }
    echo "\nRead each close against its section: is the reason on the page, does the close cover more than the case shown, and is it worded past its weakest premise? A [[marked]] word widens a claim; it is a prompt to look, not a fault.\n";
    exit(0);
}

$stops = [];
$warns = [];

echo "== invariants (before -> draft) ==\n";
$invariants = [
    'secai-term spans' => ['~<span class="secai-term"~', 'stop'],
    'links' => ['~<a\s~i', 'stop'],
    'images' => ['~<img\s~i', 'stop'],
    'blockquotes' => ['~<blockquote\b~i', 'warn'],
    'h2 headings' => ['~<h2\b~i', 'warn'],
    'tables' => ['~<table\b~i', 'warn'],
    'details' => ['~<details\b~i', 'warn'],
    'paragraphs' => ['~<p[\s>]~i', 'info'],
];
foreach ($invariants as $label => [$re, $tier]) {
    $nb = preg_match_all($re, $b);
    $nd = preg_match_all($re, $d);
    $state = $nb === $nd ? 'same' : 'CHANGED';
    printf("%-18s %4d -> %4d  %s\n", $label, $nb, $nd, $state);
    if ($nb !== $nd && $tier === 'stop') {
        $stops[] = "{$label} changed ({$nb} -> {$nd}); a rechain moves joints, not facts";
    } elseif ($nb !== $nd && $tier === 'warn') {
        $warns[] = "{$label} changed ({$nb} -> {$nd}); say why in the migration summary";
    }
}
printf("%-18s %4d -> %4d  (details stripped)\n", 'words', wordCount($b), wordCount($d));

$plain = text($d);

echo "\n== label test ==\n";
$labels = [
    'Therefore' => '~\bTherefore\b~',
    'This happened' => '~\bThis happened\b~i',
    'So: / But: / And then' => '~(?:^|[\s>])(?:So|But|Then):|\bAnd then\b~im',
];
$labelHits = 0;
foreach ($labels as $name => $re) {
    $found = hits($plain, $re);
    if ($found === []) {
        continue;
    }
    $labelHits++;
    echo "{$name} x".count($found)."\n  ".implode("\n  ", $found)."\n";
    if ($name === 'Therefore') {
        if (count($found) > 2) {
            $stops[] = 'more than two literal "Therefore"';
        } else {
            $warns[] = count($found).' literal "Therefore" (one or two survive, no more)';
        }
    } else {
        $stops[] = "label \"{$name}\" showing";
    }
}
if ($labelHits === 0) {
    echo "none\n";
}

echo "\n== paragraph openers (vary them; a repeated connective is a tic) ==\n";
preg_match_all('~<p\b[^>]*>(.*?)</p>~is', $d, $ps);
$openers = ['So ' => 0, 'But ' => 0, 'That leaves' => 0, 'That is why' => 0, 'Which is why' => 0, 'Because ' => 0, 'Once ' => 0, 'Put ' => 0];
foreach ($ps[1] as $p) {
    $t = ltrim(text($p));
    foreach ($openers as $word => $_) {
        if (str_starts_with($t, $word)) {
            $openers[$word]++;
        }
    }
}
foreach ($openers as $word => $n) {
    if ($n > 0) {
        printf("%-13s %d\n", trim($word), $n);
        if ($n >= 4) {
            $warns[] = "{$n} paragraphs open with \"".trim($word).'"';
        }
    }
}

echo "\n== banned phrases (".($bannedFile !== null ? $bannedFile : 'built-in hard list; pass --banned=FILE for the project\'s own').") ==\n";
// Quotes, code and citations are someone else's words, so they are not scanned.
$scannable = preg_replace('~<(script|style|pre|code|blockquote|q|cite)\b[^>]*>.*?</\1>~is', ' ', $d) ?? $d;
// A block tag leaves a mark, so an entry can put the mark in a class to match the
// start of a paragraph or list item. A heading has no closing punctuation, and
// without the mark the paragraph after it would read as mid-sentence.
$scannable = preg_replace('~</?(?:p|li|ul|ol|h[1-6]|div|section|article|table|tr|td|th|dt|dd|figcaption|figure|summary|details|br)\b[^>]*>~i', ' '.BLOCK_EDGE.' ', $scannable) ?? $scannable;
$scannable = preg_replace('~<[^>]*>~', ' ', $scannable) ?? $scannable;
$scannable = html_entity_decode($scannable, ENT_QUOTES | ENT_HTML5, 'UTF-8');
$scannable = str_replace(["\u{2019}", "\u{2018}", "\u{00A0}"], ["'", "'", ' '], $scannable);
$scannable = preg_replace('~\s+~u', ' ', $scannable) ?? $scannable;
foreach ($bannedRules['allow'] as $entry) {
    $scannable = str_ireplace($entry, ' ', $scannable);
}
$bannedReport = [];
$hardHits = 0;
foreach ($bannedRules['hard'] as $entry) {
    foreach (hits($scannable, bannedPattern($entry)) as $hit) {
        $bannedReport[] = "hard  {$hit}";
        $hardHits++;
    }
}
foreach (hits($scannable, '~—~u') as $hit) {
    $bannedReport[] = "hard  {$hit}";
    $hardHits++;
}
$onceOver = 0;
foreach ($bannedRules['once'] as $entry) {
    $found = hits($scannable, bannedPattern($entry));
    if (count($found) > 1) {
        $onceOver++;
        $bannedReport[] = 'once  '.count($found)." hits, one allowed: {$entry}";
        foreach ($found as $hit) {
            $bannedReport[] = "        {$hit}";
        }
    }
}
if ($bannedReport === []) {
    echo "none\n";
} else {
    echo '  '.implode("\n  ", $bannedReport)."\n";
}
if ($hardHits > 0) {
    $stops[] = "{$hardHits} hard-banned phrase(s) or em dash(es)";
}
if ($onceOver > 0) {
    $stops[] = "{$onceOver} once-per-piece phrase(s) used more than once";
}

echo "\n== British spellings (house style is US English, alt text included) ==\n";
$noUrls = preg_replace('~\b(?:href|src|srcset|data-term)="[^"]*"~i', '', $d) ?? $d;
$altText = preg_match_all('~\b(?:alt|title)="([^"]*)"~i', $d, $altMatches) ? implode(' ', $altMatches[1]) : '';
$britishHits = hits(text($noUrls).' '.$altText, $british, $isWord);
if ($britishHits === []) {
    echo "none\n";
} else {
    echo '  '.implode("\n  ", $britishHits)."\n";
    $stops[] = count($britishHits).' British spelling(s); a proper noun (BBC "Today programme" is still "program" here) needs the owner\'s word to stay';
}

echo "\n";
foreach ($warns as $w) {
    echo "warn: {$w}\n";
}
if ($stops === []) {
    echo "verdict: ready\n";
    exit(0);
}
echo 'verdict: stop: '.implode('; ', $stops)."\n";
exit(1);
