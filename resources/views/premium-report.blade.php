<x-layout title="Premium Report">
    <section class="py-12 lg:py-16">
        <div class="max-w-4xl mx-auto px-6 lg:px-8">
            {{-- Header --}}
            <div class="bg-white rounded-2xl border border-gray-100 p-8 lg:p-12 mb-8 shadow-sm">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <div class="inline-flex items-center gap-2 bg-indigo-50 text-indigo-700 text-xs font-semibold px-3 py-1.5 rounded-full mb-3">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                            Premium Report
                        </div>
                        <h1 class="text-2xl font-bold text-gray-900">Career Readiness Analysis</h1>
                        <p class="text-gray-500 text-sm mt-1">Generated {{ $assessment->created_at->format('F j, Y') }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-5xl font-extrabold {{ $assessment->risk_status === 'safe' ? 'text-green-600' : ($assessment->risk_status === 'needs_improvement' ? 'text-yellow-600' : 'text-red-600') }}">{{ $assessment->score }}</p>
                        <p class="text-sm text-gray-400">out of 100</p>
                    </div>
                </div>
            </div>

            {{-- Detailed breakdown --}}
            <div class="bg-white rounded-2xl border border-gray-100 p-8 mb-8 shadow-sm">
                <h2 class="text-lg font-bold text-gray-900 mb-6">Detailed Category Breakdown</h2>
                <div class="grid sm:grid-cols-2 gap-6">
                    @foreach($assessment->breakdown ?? [] as $category => $score)
                    <div class="p-5 rounded-xl {{ $score >= 70 ? 'bg-green-50 border border-green-100' : ($score >= 40 ? 'bg-yellow-50 border border-yellow-100' : 'bg-red-50 border border-red-100') }}">
                        <div class="flex items-center justify-between mb-3">
                            <h3 class="font-semibold text-gray-900 text-sm">{{ $category }}</h3>
                            <span class="text-2xl font-bold {{ $score >= 70 ? 'text-green-600' : ($score >= 40 ? 'text-yellow-600' : 'text-red-600') }}">{{ $score }}%</span>
                        </div>
                        <div class="h-2 bg-white bg-opacity-60 rounded-full overflow-hidden">
                            <div class="h-full rounded-full {{ $score >= 70 ? 'bg-green-500' : ($score >= 40 ? 'bg-yellow-500' : 'bg-red-500') }}" style="width: {{ $score }}%"></div>
                        </div>
                        <p class="text-xs mt-2 {{ $score >= 70 ? 'text-green-700' : ($score >= 40 ? 'text-yellow-700' : 'text-red-700') }}">
                            {{ $score >= 70 ? 'Strong — keep it up' : ($score >= 40 ? 'Room for improvement' : 'Needs immediate attention') }}
                        </p>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Gap analysis --}}
            <div class="bg-white rounded-2xl border border-gray-100 p-8 mb-8 shadow-sm">
                <h2 class="text-lg font-bold text-gray-900 mb-6">Gap Analysis</h2>
                <div class="space-y-4">
                    @foreach($assessment->gap_analysis ?? [] as $gap)
                    <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-xl">
                        <div class="w-12 h-12 rounded-xl flex items-center justify-center flex-shrink-0 {{ $gap['priority'] === 'critical' ? 'bg-red-100' : ($gap['priority'] === 'moderate' ? 'bg-yellow-100' : 'bg-green-100') }}">
                            <span class="text-lg font-bold {{ $gap['priority'] === 'critical' ? 'text-red-600' : ($gap['priority'] === 'moderate' ? 'text-yellow-600' : 'text-green-600') }}">{{ $gap['gap'] }}</span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between">
                                <h3 class="font-semibold text-gray-900 text-sm">{{ $gap['category'] }}</h3>
                                <span class="text-xs font-semibold px-2 py-0.5 rounded-full {{ $gap['priority'] === 'critical' ? 'bg-red-50 text-red-700' : ($gap['priority'] === 'moderate' ? 'bg-yellow-50 text-yellow-700' : 'bg-green-50 text-green-700') }}">{{ ucfirst($gap['priority']) }}</span>
                            </div>
                            <p class="text-xs text-gray-400 mt-0.5">Current: {{ $gap['current_score'] }}% &rarr; Target: {{ $gap['target_score'] }}%</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Action plan --}}
            <div class="bg-white rounded-2xl border border-gray-100 p-8 mb-8 shadow-sm">
                <h2 class="text-lg font-bold text-gray-900 mb-6">Step-by-Step Action Plan</h2>
                <div class="space-y-6">
                    @foreach($assessment->action_plan ?? [] as $phase)
                    <div class="border-l-2 {{ $phase['score'] >= 70 ? 'border-green-300' : ($phase['score'] >= 40 ? 'border-yellow-300' : 'border-red-300') }} pl-6">
                        <div class="flex items-center gap-3 mb-3">
                            <span class="text-xs font-bold bg-gray-100 text-gray-600 px-2.5 py-1 rounded-full">{{ $phase['week'] }}</span>
                            <h3 class="font-semibold text-gray-900">{{ $phase['category'] }}</h3>
                            <span class="text-xs text-gray-400">Current: {{ $phase['score'] }}%</span>
                        </div>
                        <ul class="space-y-2">
                            @foreach($phase['actions'] as $action)
                            <li class="flex items-start gap-3 text-sm text-gray-600">
                                <svg class="w-4 h-4 text-indigo-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                {{ $action }}
                            </li>
                            @endforeach
                        </ul>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- CTA --}}
            <div class="text-center">
                <a href="{{ route('assess') }}" class="inline-block bg-indigo-600 text-white font-semibold px-8 py-3 rounded-xl hover:bg-indigo-700 transition-colors">Take Another Assessment</a>
            </div>
        </div>
    </section>
</x-layout>
