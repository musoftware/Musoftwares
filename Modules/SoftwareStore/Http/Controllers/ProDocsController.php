<?php

namespace Modules\SoftwareStore\Http\Controllers;

use App\Http\Controllers\Controller;
use Modules\SoftwareStore\Services\ProDocs;

/** The buyer documentation of each PRO system: a contents page and one page per chapter. */
class ProDocsController extends Controller
{
    public function __construct(private readonly ProDocs $docs) {}

    public function index(string $system)
    {
        $lang = $this->langOf($system);
        $chapters = $this->docs->chapters($system, app()->getLocale());
        abort_if($chapters === [], 404);

        return view('softwarestore::pro-docs.index', compact('system', 'lang', 'chapters'));
    }

    public function show(string $system, string $chapter)
    {
        $lang = $this->langOf($system);
        $page = $this->docs->chapter($system, app()->getLocale(), $chapter);
        abort_if($page === null, 404);

        $chapters = $this->docs->chapters($system, app()->getLocale());
        $position = array_search($chapter, array_column($chapters, 'slug'), true);

        return view('softwarestore::pro-docs.chapter', [
            'system' => $system, 'lang' => $lang, 'chapters' => $chapters, 'slug' => $chapter, 'page' => $page,
            'previous' => $chapters[$position - 1] ?? null, 'next' => $chapters[$position + 1] ?? null,
        ]);
    }

    private function langOf(string $system): string
    {
        $config = config('pro_systems.'.$system);
        abort_unless(is_array($config), 404);

        return $config['lang'];
    }
}
