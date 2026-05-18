<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SEO Scan History Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen p-4 md:p-8">
    <div class="max-w-6xl mx-auto space-y-6">

        <!-- URL Analyzer Input Card -->
        <div class="bg-white p-6 rounded-xl shadow-md border border-gray-200">
            <h2 class="text-lg font-bold text-gray-800 mb-1">Analyze a New URL</h2>
            <p class="text-sm text-gray-500 mb-4">Enter a full URL to run a fresh SEO audit and add it to the log.</p>

            <form action="{{ route('seo.analyze') }}" method="POST" class="flex flex-col sm:flex-row gap-3">
                @csrf
                <input
                    type="url"
                    name="url"
                    required
                    placeholder="https://example.com"
                    value="{{ old('url') }}"
                    class="flex-1 border border-gray-300 rounded-lg px-4 py-2.5 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition"
                />
                <button
                    type="submit"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold px-6 py-2.5 rounded-lg transition-colors whitespace-nowrap"
                >
                    Run SEO Scan
                </button>
            </form>

            @if($errors->any())
                <p class="text-red-500 text-xs mt-2">{{ $errors->first('url') }}</p>
            @endif
            @if(session('success'))
                <p class="text-green-600 text-xs mt-2 font-medium">✓ {{ session('success') }}</p>
            @endif
            @if(session('error'))
                <p class="text-red-500 text-xs mt-2">✗ {{ session('error') }}</p>
            @endif
        </div>

        <!-- History Table Card -->
        <div class="bg-white p-6 rounded-xl shadow-md border border-gray-200">

            <div class="flex flex-col md:flex-row justify-between items-start md:items-center border-b border-gray-200 pb-6 mb-6 gap-4">
                <div>
                    <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">SEO Analyzer Log</h1>
                    <p class="text-sm text-gray-500 mt-1">Review on-page metrics, technical configurations, and historical score updates.</p>
                </div>
                <div class="bg-indigo-50 border border-indigo-100 rounded-lg p-3 text-center min-w-[140px]">
                    <span class="block text-xs font-bold uppercase tracking-wider text-indigo-600">Total Crawls</span>
                    {{-- seo_scores has one row per page scanned --}}
                    <span class="text-2xl font-black text-indigo-900">{{ $scores->total() }}</span>
                </div>
            </div>

            @if($scores->isEmpty())
                <div class="text-center py-16 border-2 border-dashed border-gray-200 rounded-xl">
                    <p class="text-gray-400 text-lg">No audit history found.</p>
                    <p class="text-sm text-gray-400 mt-1">Use the form above to scan your first URL.</p>
                </div>
            @else
                <div class="overflow-x-auto rounded-lg border border-gray-200">
                    <table class="w-full text-left border-collapse bg-white">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-200 text-xs font-bold uppercase text-gray-600 tracking-wider">
                                <th class="p-4">Target Website Link</th>
                                <th class="p-4 text-center">SEO Score</th>
                                <th class="p-4">Scanned</th>
                                <th class="p-4 text-right">Report</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-sm text-gray-700">
                            @foreach($scores as $row)
                            @php
                                $score      = $row->score ?? 0;
                                $badgeColor = $score >= 80
                                    ? 'bg-green-100 text-green-800 border-green-200'
                                    : ($score >= 50
                                        ? 'bg-yellow-100 text-yellow-800 border-yellow-200'
                                        : 'bg-red-100 text-red-800 border-red-200');
                            @endphp
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="p-4 font-semibold text-blue-600 max-w-xs md:max-w-md truncate">
                                    <a href="{{ $row->url }}" target="_blank" rel="noopener noreferrer" class="hover:underline">
                                        {{ $row->url }}
                                    </a>
                                </td>
                                <td class="p-4 text-center">
                                    <span class="px-3 py-1 font-bold text-xs rounded-full border {{ $badgeColor }}">
                                        {{ $score }}%
                                    </span>
                                </td>
                                <td class="p-4 text-gray-500 text-xs">
                                    {{ $row->created_at ? \Carbon\Carbon::parse($row->created_at)->diffForHumans() : 'Unknown' }}
                                </td>
                                <td class="p-4 text-right">
                                    <a href="{{ route('seo.show', $row->id) }}" class="inline-flex items-center text-xs font-bold text-indigo-600 hover:text-indigo-900 hover:underline">
                                        Full Report
                                        <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                        </svg>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-6 border-t border-gray-100 pt-4">
                    {{ $scores->links() }}
                </div>
            @endif
        </div>
    </div>
</body>
</html>