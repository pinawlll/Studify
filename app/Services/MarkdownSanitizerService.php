<?php

namespace App\Services;

use Illuminate\Support\Str;

class MarkdownSanitizerService
{
    /**
     * Render Markdown menjadi HTML yang aman dan bebas XSS.
     */
    public function toSafeHtml(?string $markdown): string
    {
        if ($markdown === null || trim($markdown) === '') {
            return '';
        }

        // Konversi callout ala Notion (> [!NOTE] ...) sebelum atau sesudah parse
        $html = Str::markdown($markdown, [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
            'max_nesting_level' => 10,
        ]);

        // Pastikan tidak ada event handler atau skema berbahaya yang lolos
        $html = preg_replace('/\son[a-z]+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $html) ?? $html;
        $html = preg_replace('/href\s*=\s*(["\'])\s*(?:javascript|data|vbscript):.*?\1/i', 'href="#"', $html) ?? $html;

        // Tambahkan rel="noopener noreferrer" pada tautan eksternal
        $html = preg_replace(
            '/<a\s+([^>]*href=["\']https?:\/\/[^"\']+["\'][^>]*)>/i',
            '<a $1 target="_blank" rel="noopener noreferrer">',
            $html
        ) ?? $html;

        // Format checklist Markdown (- [ ] / - [x]) menjadi tampilan rapi
        $html = str_replace(
            ['<li>[ ] ', '<li>[x] ', '<li>[X] '],
            [
                '<li class="list-none flex items-start gap-2"><span class="mt-1 inline-block h-3.5 w-3.5 shrink-0 rounded border border-border-subtle dark:border-dark-border-subtle"></span><span>',
                '<li class="list-none flex items-start gap-2"><span class="mt-1 inline-flex h-3.5 w-3.5 shrink-0 items-center justify-center rounded bg-accent-campus text-[10px] text-white">✓</span><span class="line-through opacity-75">',
                '<li class="list-none flex items-start gap-2"><span class="mt-1 inline-flex h-3.5 w-3.5 shrink-0 items-center justify-center rounded bg-accent-campus text-[10px] text-white">✓</span><span class="line-through opacity-75">',
            ],
            $html
        );

        return $html;
    }
}
