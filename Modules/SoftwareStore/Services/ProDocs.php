<?php

namespace Modules\SoftwareStore\Services;

use Illuminate\Support\Str;

/**
 * The buyer documentation of a PRO system: Markdown chapters in resources/pro-docs/{system}/{locale}/NN-slug.md.
 * Each file starts with "# Title" and a one-paragraph summary. The folder is set by config('pro_systems_docs.path').
 */
class ProDocs
{
    /** @return array<int, array{slug: string, title: string, summary: string}> */
    public function chapters(string $system, string $locale): array
    {
        $files = glob($this->folder($system, $locale).'/[0-9][0-9]-*.md') ?: [];
        sort($files);

        return array_map(fn (string $file) => ['slug' => $this->slugOf($file)] + $this->heading(file_get_contents($file)), $files);
    }

    public function has(string $system, string $locale): bool
    {
        return $this->chapters($system, $locale) !== [];
    }

    /** @return array{title: string, summary: string, html: string, sections: array<int, array{id: string, title: string}>}|null */
    public function chapter(string $system, string $locale, string $slug): ?array
    {
        $files = glob($this->folder($system, $locale).'/[0-9][0-9]-'.$slug.'.md') ?: [];
        if (count($files) !== 1) {
            return null;
        }

        $markdown = file_get_contents($files[0]);
        [$html, $sections] = $this->withSectionIds($this->render($this->bodyOf($markdown)));

        return $this->heading($markdown) + ['html' => $html, 'sections' => $sections];
    }

    private function folder(string $system, string $locale): string
    {
        $locale = $locale === 'ar' ? 'ar' : 'en';

        return rtrim((string) config('pro_systems_docs.path', resource_path('pro-docs')), '/\\')."/{$system}/{$locale}";
    }

    private function slugOf(string $file): string
    {
        return substr(basename($file, '.md'), 3);
    }

    /** @return array{title: string, summary: string} */
    private function heading(string $markdown): array
    {
        preg_match('/^#\s+(.+)$/m', $markdown, $title);
        $afterTitle = trim(preg_replace('/^#\s+.+$/m', '', $markdown, 1) ?? '');
        $summary = trim(strtok($afterTitle, "\n") ?: '');

        return ['title' => trim($title[1] ?? ''), 'summary' => str_starts_with($summary, '#') ? '' : $summary];
    }

    /** The chapter without its "# Title" line; the page shows the title itself. */
    private function bodyOf(string $markdown): string
    {
        return preg_replace('/^#\s+.+$/m', '', $markdown, 1) ?? $markdown;
    }

    private function render(string $markdown): string
    {
        return Str::markdown($markdown, ['html_input' => 'escape', 'allow_unsafe_links' => false]);
    }

    /** Gives each h2 an id so the page can list and link its sections. @return array{0: string, 1: array<int, array{id: string, title: string}>} */
    private function withSectionIds(string $html): array
    {
        $sections = [];
        $html = preg_replace_callback('/<h2>(.*?)<\/h2>/s', function (array $match) use (&$sections) {
            $id = 's-'.(count($sections) + 1);
            $sections[] = ['id' => $id, 'title' => html_entity_decode(strip_tags($match[1]))];

            return '<h2 id="'.$id.'">'.$match[1].'</h2>';
        }, $html) ?? $html;

        return [$html, $sections];
    }
}
