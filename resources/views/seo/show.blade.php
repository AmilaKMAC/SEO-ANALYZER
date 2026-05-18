<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SEO Report - {{ $score->url }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen p-4 md:p-8">
    <div class="max-w-4xl mx-auto bg-white p-6 rounded-xl shadow-md border border-gray-200">

        <!-- Back Link -->
        <div class="mb-6">
            <a href="{{ route('seo.index') }}" class="inline-flex items-center text-sm font-medium text-gray-500 hover:text-gray-800 hover:underline transition-colors">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Back to Dashboard
            </a>
        </div>

        <!-- Header -->
        <div class="border-b border-gray-200 pb-6 mb-6">
            <span class="text-xs font-bold uppercase tracking-widest text-indigo-500 bg-indigo-50 border border-indigo-100 px-2.5 py-1 rounded">Audit Review</span>
            <h1 class="text-2xl md:text-3xl font-black text-gray-900 mt-3 break-all select-all">{{ $score->url }}</h1>
            <p class="text-xs text-gray-400 mt-2">
                Score ID: #{{ $score->id }}
                &bull;
                Scan Run: #{{ $score->seo_scan_id }}
                &bull;
                {{ $score->created_at ? \Carbon\Carbon::parse($score->created_at)->toDayDateTimeString() : 'N/A' }}
            </p>
        </div>

        <!-- Overall Score -->
        @php
            $s         = $score->score ?? 0;
            $cardBg    = $s >= 80 ? 'bg-green-50 border-green-200'  : ($s >= 50 ? 'bg-yellow-50 border-yellow-200'  : 'bg-red-50 border-red-200');
            $textClass = $s >= 80 ? 'text-green-700' : ($s >= 50 ? 'text-yellow-700' : 'text-red-700');
        @endphp
        <div class="mb-8 p-5 rounded-xl border flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 {{ $cardBg }}">
            <div>
                <p class="text-xs font-bold uppercase text-gray-500 tracking-wider">Overall Page Health</p>
                <h2 class="text-5xl font-black mt-1 {{ $textClass }}">{{ $s }}%</h2>
            </div>
            <div class="text-xs max-w-sm text-gray-600 bg-white/70 p-3 rounded-lg border border-white/20">
                <span class="font-bold block mb-1">Score breakdown:</span>
                Based on {{ $allChecks->count() }} checks covering metadata, technical standards, and document structure.
            </div>
        </div>

        <!-- Checks List -->
        <h3 class="text-lg font-bold mb-4 text-gray-800 tracking-tight">Crawler Checklist Breakdown</h3>

        <div class="space-y-3">
            @forelse($allChecks as $check)
                @php
                    $passed    = $check['passed'] ?? false;
                    // 'title' is on the check class; fall back to class basename
                    $title     = $check['title']
                                 ?? trim(preg_replace('/(?<=[a-z])([A-Z])/', ' $1',
                                        basename(str_replace('\\', '/', $check['name'] ?? $check['class'] ?? 'SEO Check'))
                                    ));
                    $message   = $check['failureReason'] ?? $check['message'] ?? null;
                    $timeToFix = $check['timeToFix'] ?? null;
                    $rowBg     = $passed ? 'bg-green-50/60 border-green-200' : 'bg-red-50/60 border-red-200';
                    $badgeBg   = $passed ? 'bg-green-200 text-green-900'     : 'bg-red-200 text-red-900';
                @endphp
                <div class="p-4 rounded-lg border flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 hover:shadow-sm transition-shadow {{ $rowBg }}">
                    <div class="max-w-xl">
                        <h4 class="font-bold text-gray-900 text-sm sm:text-base">{{ $title }}</h4>
                        @if(!$passed && $message)
                            <p class="text-xs text-gray-600 mt-1 bg-white/50 p-1.5 rounded border border-black/5">
                                {{ $message }}
                                @if($timeToFix)
                                    <span class="text-gray-400 ml-1">· ~{{ $timeToFix }} min to fix</span>
                                @endif
                            </p>
                        @endif
                    </div>
                    <span class="shrink-0 px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider {{ $badgeBg }}">
                        {{ $passed ? 'Passed' : 'Failed' }}
                    </span>
                </div>
            @empty
                <div class="p-10 text-center bg-gray-50 border border-gray-200 rounded-xl">
                    <p class="text-gray-500 font-medium text-sm">No check details recorded for this scan.</p>
                </div>
            @endforelse
        </div>
    </div>
</body>
</html>