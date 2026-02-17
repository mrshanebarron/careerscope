<x-layout title="Dashboard">
    <section class="py-12 lg:py-16">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
                    <p class="text-gray-500 text-sm">Your career readiness overview</p>
                </div>
                <a href="{{ route('assess') }}" class="bg-indigo-600 text-white text-sm font-medium px-5 py-2.5 rounded-lg hover:bg-indigo-700 transition-colors">New Assessment</a>
            </div>

            {{-- Score overview --}}
            <div class="grid lg:grid-cols-3 gap-6 mb-8">
                <div class="bg-white rounded-2xl border border-gray-100 p-6">
                    <p class="text-sm text-gray-500 mb-2">Current Score</p>
                    <div class="flex items-end gap-2">
                        <span class="text-4xl font-extrabold text-gray-900">{{ $assessment->score }}</span>
                        <span class="text-sm text-gray-400 mb-1">/100</span>
                    </div>
                    <div class="mt-3 inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold
                        {{ $assessment->risk_status === 'safe' ? 'bg-green-50 text-green-700' : ($assessment->risk_status === 'needs_improvement' ? 'bg-yellow-50 text-yellow-700' : 'bg-red-50 text-red-700') }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ $assessment->risk_status === 'safe' ? 'bg-green-500' : ($assessment->risk_status === 'needs_improvement' ? 'bg-yellow-500' : 'bg-red-500') }}"></span>
                        {{ $assessment->risk_label }}
                    </div>
                </div>
                <div class="bg-white rounded-2xl border border-gray-100 p-6">
                    <p class="text-sm text-gray-500 mb-2">Strongest Area</p>
                    @php $best = collect($assessment->breakdown)->sortDesc()->first(); $bestCat = collect($assessment->breakdown)->sortDesc()->keys()->first(); @endphp
                    <p class="text-xl font-bold text-gray-900">{{ $bestCat }}</p>
                    <p class="text-green-600 font-semibold mt-1">{{ $best }}%</p>
                </div>
                <div class="bg-white rounded-2xl border border-gray-100 p-6">
                    <p class="text-sm text-gray-500 mb-2">Needs Most Work</p>
                    @php $worst = collect($assessment->breakdown)->sort()->first(); $worstCat = collect($assessment->breakdown)->sort()->keys()->first(); @endphp
                    <p class="text-xl font-bold text-gray-900">{{ $worstCat }}</p>
                    <p class="text-red-600 font-semibold mt-1">{{ $worst }}%</p>
                </div>
            </div>

            {{-- Category breakdown --}}
            <div class="grid lg:grid-cols-2 gap-6 mb-8">
                <div class="bg-white rounded-2xl border border-gray-100 p-6">
                    <h2 class="font-bold text-gray-900 mb-4">Score Breakdown</h2>
                    <div class="space-y-4">
                        @foreach($assessment->breakdown ?? [] as $category => $score)
                        <div>
                            <div class="flex justify-between text-sm mb-1.5">
                                <span class="font-medium text-gray-700">{{ $category }}</span>
                                <span class="font-bold {{ $score >= 70 ? 'text-green-600' : ($score >= 40 ? 'text-yellow-600' : 'text-red-600') }}">{{ $score }}%</span>
                            </div>
                            <div class="h-3 bg-gray-100 rounded-full overflow-hidden">
                                <div class="h-full rounded-full transition-all {{ $score >= 70 ? 'bg-green-500' : ($score >= 40 ? 'bg-yellow-500' : 'bg-red-500') }}" style="width: {{ $score }}%"></div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-gray-100 p-6">
                    <h2 class="font-bold text-gray-900 mb-4">Quick Actions</h2>
                    <div class="space-y-3">
                        @foreach($assessment->suggestions as $i => $suggestion)
                        <div class="flex gap-3 p-3 bg-gray-50 rounded-xl">
                            <div class="w-6 h-6 bg-indigo-100 rounded-full flex items-center justify-center flex-shrink-0">
                                <span class="text-xs font-bold text-indigo-600">{{ $i + 1 }}</span>
                            </div>
                            <p class="text-sm text-gray-600">{{ $suggestion }}</p>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Premium tools grid --}}
            <h2 class="font-bold text-gray-900 text-lg mb-4">Premium Tools</h2>
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                @foreach([
                    ['icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z', 'title' => 'Cover Letter Generator', 'desc' => 'AI-powered cover letters'],
                    ['icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01', 'title' => 'Document Checklist', 'desc' => 'Track your application docs'],
                    ['icon' => 'M4 6h16M4 10h16M4 14h16M4 18h16', 'title' => 'Application Tracker', 'desc' => 'Manage all applications'],
                    ['icon' => 'M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z', 'title' => 'PDF Reports', 'desc' => 'Download branded reports'],
                ] as $tool)
                <div class="bg-white rounded-xl border border-gray-100 p-5 hover:shadow-md transition-shadow">
                    <div class="w-10 h-10 bg-indigo-50 rounded-lg flex items-center justify-center mb-3">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $tool['icon'] }}"/></svg>
                    </div>
                    <h3 class="font-semibold text-gray-900 text-sm">{{ $tool['title'] }}</h3>
                    <p class="text-gray-400 text-xs mt-1">{{ $tool['desc'] }}</p>
                </div>
                @endforeach
            </div>

            {{-- Gap analysis --}}
            <div class="bg-white rounded-2xl border border-gray-100 p-6">
                <h2 class="font-bold text-gray-900 mb-4">Gap Analysis</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="bg-gray-50 text-left">
                                <th class="px-4 py-3 font-medium text-gray-500">Category</th>
                                <th class="px-4 py-3 font-medium text-gray-500">Current</th>
                                <th class="px-4 py-3 font-medium text-gray-500">Target</th>
                                <th class="px-4 py-3 font-medium text-gray-500">Gap</th>
                                <th class="px-4 py-3 font-medium text-gray-500">Priority</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($assessment->gap_analysis ?? [] as $gap)
                            <tr class="border-b border-gray-50">
                                <td class="px-4 py-3 font-medium text-gray-900">{{ $gap['category'] }}</td>
                                <td class="px-4 py-3 text-gray-600">{{ $gap['current_score'] }}%</td>
                                <td class="px-4 py-3 text-gray-600">{{ $gap['target_score'] }}%</td>
                                <td class="px-4 py-3 font-semibold {{ $gap['gap'] >= 60 ? 'text-red-600' : ($gap['gap'] >= 30 ? 'text-yellow-600' : 'text-green-600') }}">{{ $gap['gap'] }}pts</td>
                                <td class="px-4 py-3">
                                    <span class="text-xs font-semibold px-2.5 py-1 rounded-full {{ $gap['priority'] === 'critical' ? 'bg-red-50 text-red-700' : ($gap['priority'] === 'moderate' ? 'bg-yellow-50 text-yellow-700' : 'bg-green-50 text-green-700') }}">
                                        {{ ucfirst($gap['priority']) }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</x-layout>
