<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Http\Request;
use Illuminate\Routing\Route as RoutingRoute;
use Illuminate\Support\Facades\Route;
use Throwable;

/**
 * Opens every page that has no parameters, as the admin, inside this application and on THIS database, and lists the
 * ones that fail. The tests run on a throw-away database; this finds what only the real one shows (a column a
 * migration never added, a table that is missing, a setting that is empty). Reads only: it never sends a POST, it
 * skips addresses that download, export, log out, impersonate or act on a webhook, and every page is opened inside a
 * database transaction that is rolled back, with mail and queued jobs switched off and outside web calls faked, so
 * a page that writes something when opened leaves nothing behind.
 */
class SiteSmoke extends Command
{
    protected $signature = 'site:smoke {--user= : the admin\'s email (default: the first admin)} {--only= : only addresses starting with this} {--json : print the result as JSON}';

    protected $description = 'Open every parameter-free GET page as the admin on the real database and list the ones that fail';

    /** Addresses that do something when opened, or that are not meant for a browser. */
    private const SKIP = '#(logout|impersonate|export|download|webhook|callback|oauth|socialite|stream|broadcasting|sanctum|telescope|horizon|pulse|storage/|_ignition|up$|livewire|file/|print|pdf|backup|cron|schedule|run|sync|send|clear|cache)#i';

    public function handle(): int
    {
        $admin = $this->option('user')
            ? User::where('email', $this->option('user'))->first()
            : User::role('admin')->orderBy('id')->first();
        if ($admin === null) {
            $this->error('No admin user to open the pages as.');

            return self::FAILURE;
        }

        // nothing leaves this process: no mail, no queued jobs, no calls to other sites
        config(['mail.default' => 'array', 'queue.default' => 'null', 'broadcasting.default' => 'null']);
        \Illuminate\Support\Facades\Http::fake();

        $kernel = app(\Illuminate\Contracts\Http\Kernel::class);
        $failed = [];
        $opened = 0;
        $started = microtime(true);

        $routes = collect(Route::getRoutes()->getRoutes())
            ->filter(fn (RoutingRoute $route) => in_array('GET', $route->methods(), true) && ! str_contains($route->uri(), '{'))
            ->filter(fn (RoutingRoute $route) => ! preg_match(self::SKIP, $route->uri()))
            ->filter(fn (RoutingRoute $route) => ! $this->option('only') || str_starts_with($route->uri(), ltrim((string) $this->option('only'), '/')))
            ->sortBy(fn (RoutingRoute $route) => $route->uri());

        foreach ($routes as $route) {
            $uri = '/'.ltrim($route->uri(), '/');
            \Illuminate\Support\Facades\DB::beginTransaction();
            try {
                auth()->setUser($admin);
                $request = Request::create($uri, 'GET', [], [], [], ['HTTP_ACCEPT' => 'text/html', 'HTTP_USER_AGENT' => 'site-smoke']);
                $request->setUserResolver(fn () => $admin);
                $response = $kernel->handle($request);
                $status = $response->getStatusCode();
                $opened++;
                if ($status >= 500) {
                    $failed[] = ['uri' => $uri, 'status' => $status, 'error' => $this->reason($response)];
                }
                $kernel->terminate($request, $response);
            } catch (Throwable $e) {
                $opened++;
                $failed[] = ['uri' => $uri, 'status' => 500, 'error' => get_class($e).': '.mb_substr($e->getMessage(), 0, 300)];
            } finally {
                // whatever the page wrote is undone; a failed query may have left no open transaction, so count first
                while (\Illuminate\Support\Facades\DB::transactionLevel() > 0) {
                    \Illuminate\Support\Facades\DB::rollBack();
                }
            }
        }

        $seconds = round(microtime(true) - $started, 1);
        if ($this->option('json')) {
            $this->line(json_encode(['opened' => $opened, 'failed' => $failed, 'seconds' => $seconds], JSON_UNESCAPED_UNICODE));
        } else {
            $this->info("Opened {$opened} pages in {$seconds}s; ".count($failed).' failed.');
            foreach ($failed as $one) {
                $this->line("  {$one['status']}  {$one['uri']}  {$one['error']}");
            }
        }

        return $failed === [] ? self::SUCCESS : self::FAILURE;
    }

    private function reason($response): string
    {
        $exception = $response->exception ?? null;

        return $exception instanceof Throwable ? get_class($exception).': '.mb_substr($exception->getMessage(), 0, 300) : 'HTTP '.$response->getStatusCode();
    }
}
