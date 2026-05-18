<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Backstage\Seo\Facades\Seo;
use Backstage\Seo\Models\SeoScan;

class SeoDashboardController extends Controller
{
    public function index()
    {
        $scores = DB::table('seo_scores')
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('seo.dashboard', compact('scores'));
    }

    public function show($id)
    {
        $score = DB::table('seo_scores')->where('id', $id)->firstOrFail();

        $checks = json_decode($score->checks, true);

        $passed = collect($checks['successful'] ?? [])
            ->map(fn ($c) => array_merge((array) $c, ['passed' => true]));

        $failed = collect($checks['failed'] ?? [])
            ->map(fn ($c) => array_merge((array) $c, ['passed' => false]));

        $allChecks = $failed->merge($passed);

        return view('seo.show', compact('score', 'allChecks'));
    }

    public function analyze(Request $request)
    {
        $request->validate([
            'url' => ['required', 'url', 'max:2048'],
        ]);

        $url = $request->input('url');

        // Give the scan up to 3 minutes — scanning an external URL is slow
        set_time_limit(180);

        try {
            $scan = SeoScan::create([
                'total_checks' => 0,
                'started_at'   => now(),
            ]);

            $seo = Seo::check($url, null, false);

            DB::table('seo_scores')->insert([
                'seo_scan_id' => $scan->id,
                'url'         => $url,
                'model_type'  => null,
                'model_id'    => null,
                'score'       => $seo->getScore(),
                'checks'      => json_encode([
                    'failed'     => $seo->getFailedChecks(),
                    'successful' => $seo->getSuccessfulChecks(),
                ]),
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);

            $scan->update([
                'pages'         => 1,
                'total_checks'  => $seo->getFailedChecks()->count() + $seo->getSuccessfulChecks()->count(),
                'failed_checks' => json_encode(
                    $seo->getFailedChecks()->map(fn ($c) => get_class($c))->values()->all()
                ),
                'finished_at'   => now(),
            ]);

            $scoreId = DB::table('seo_scores')
                ->where('seo_scan_id', $scan->id)
                ->value('id');

            return redirect()
                ->route('seo.show', $scoreId)
                ->with('success', "Scan complete for: {$url}");

        } catch (\Throwable $e) {
            return redirect()
                ->route('seo.index')
                ->withInput()
                ->with('error', 'Scan failed: ' . $e->getMessage());
        }
    }
}