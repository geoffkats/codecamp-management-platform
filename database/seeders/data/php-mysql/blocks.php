<?php

use App\Support\LessonBlocks;

return [
    'hero' => fn (string $kicker, string $title, string $tagline): string => LessonBlocks::hero(
        $kicker,
        $title,
        $tagline,
        'Backend Web Development with PHP and MySQL · Code Academy Uganda'
    ),
    'h2' => fn (string $text): string => LessonBlocks::h2($text),
    'h3' => fn (string $text): string => '<h3 style="'.LessonBlocks::H3_STYLE.'">'.$text.'</h3>',
    'box' => fn (string $kind, string $label, string $html): string => LessonBlocks::box($kind, $label, $html),
    'steps' => fn (array $items): string => LessonBlocks::steps($items),
    'table' => fn (array $headers, array $rows): string => LessonBlocks::table($headers, $rows),
    'check' => fn (array $items): string => LessonBlocks::checklist($items),
    'sources' => fn (array $links): string => LessonBlocks::sources($links),
    'pre' => function (string $code): string {
        $safe = htmlspecialchars($code, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

        return '<pre style="background:#0f172a;color:#e2e8f0;border-radius:12px;padding:16px 18px;overflow:auto;font-size:14px;line-height:1.55;"><code>'.$safe.'</code></pre>';
    },
    'plan' => function (array $rows): string {
        return LessonBlocks::h2('Lesson plan').LessonBlocks::table(['Time', 'What we do'], $rows);
    },
    'p' => fn (string $html): string => '<p>'.$html.'</p>',

    /*
     * A left-to-right diagram: each stage is [title, caption, colour]. Rendered as a table so the
     * TipTap lesson editor keeps it as an editable block.
     */
    'flow' => function (array $stages): string {
        $cells = [];
        foreach ($stages as $stage) {
            [$title, $caption, $colour] = $stage + [2 => '#1e3a8a'];
            $cells[] = '<td style="background:'.$colour.';color:#ffffff;border-radius:10px;padding:12px 14px;text-align:center;vertical-align:middle;min-width:110px;">'
                .'<strong>'.$title.'</strong><br><span style="font-size:13px;opacity:.9;">'.$caption.'</span></td>';
        }

        $arrow = '<td style="text-align:center;vertical-align:middle;font-size:22px;color:#f97316;padding:0 6px;">&#10132;</td>';

        return '<table style="width:100%;border-collapse:separate;border-spacing:4px;margin:16px 0;"><tbody><tr>'
            .implode($arrow, $cells)
            .'</tr></tbody></table>';
    },
];
