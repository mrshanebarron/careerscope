<x-layout title="Your Results">
    <section class="py-12 lg:py-20">
        <div class="max-w-3xl mx-auto px-6 lg:px-8">
            {{-- Score card --}}
            <div class="bg-white rounded-2xl border border-gray-100 p-8 lg:p-12 shadow-sm text-center mb-8">
                <p class="text-sm font-semibold text-indigo-600 uppercase tracking-wider mb-4">Your Career Readiness Score</p>

                {{-- Circular score display --}}
                <div class="relative w-40 h-40 mx-auto mb-6">
                    <svg class="w-40 h-40 -rotate-90" viewBox="0 0 160 160">
                        <circle cx="80" cy="80" r="70" fill="none" stroke="#f3f4f6" stroke-width="10"/>
                        <circle cx="80" cy="80" r="70" fill="none"
                            stroke="{{ $assessment->risk_status === 'safe' ? '#10b981' : ($assessment->risk_status === 'needs_improvement' ? '#f59e0b' : '#ef4444') }}"
                            stroke-width="10"
                            stroke-dasharray="{{ 2 * 3.14159 * 70 }}"
                            stroke-dashoffset="{{ 2 * 3.14159 * 70 * (1 - $assessment->score / 100) }}"
                            stroke-linecap="round"/>
                    </svg>
                    <div class="absolute inset-0 flex flex-col items-center justify-center">
                        <span class="text-4xl font-extrabold text-gray-900">{{ $assessment->score }}</span>
                        <span class="text-sm text-gray-400">out of 100</span>
                    </div>
                </div>

                {{-- Risk badge --}}
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-sm font-semibold
                    {{ $assessment->risk_status === 'safe' ? 'bg-green-50 text-green-700' : ($assessment->risk_status === 'needs_improvement' ? 'bg-yellow-50 text-yellow-700' : 'bg-red-50 text-red-700') }}">
                    <span class="w-2 h-2 rounded-full
                        {{ $assessment->risk_status === 'safe' ? 'bg-green-500' : ($assessment->risk_status === 'needs_improvement' ? 'bg-yellow-500' : 'bg-red-500') }}"></span>
                    {{ $assessment->risk_label }}
                </div>
            </div>

            {{-- Suggestions --}}
            <div class="bg-white rounded-2xl border border-gray-100 p-8 shadow-sm mb-8">
                <h2 class="text-lg font-bold text-gray-900 mb-4">Personalized Recommendations</h2>
                <div class="space-y-4">
                    @foreach($assessment->suggestions as $i => $suggestion)
                    <div class="flex gap-4 p-4 bg-gray-50 rounded-xl">
                        <div class="w-8 h-8 bg-indigo-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <span class="text-sm font-bold text-indigo-600">{{ $i + 1 }}</span>
                        </div>
                        <p class="text-sm text-gray-600 leading-relaxed">{{ $suggestion }}</p>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Category breakdown (blurred for non-premium) --}}
            <div class="bg-white rounded-2xl border border-gray-100 p-8 shadow-sm mb-8 relative overflow-hidden">
                <h2 class="text-lg font-bold text-gray-900 mb-4">Category Breakdown</h2>
                <div class="space-y-4 {{ !$assessment->is_premium ? 'filter blur-sm' : '' }}">
                    @foreach($assessment->breakdown ?? [] as $category => $score)
                    <div>
                        <div class="flex justify-between text-sm mb-1">
                            <span class="font-medium text-gray-700">{{ $category }}</span>
                            <span class="font-semibold {{ $score >= 70 ? 'text-green-600' : ($score >= 40 ? 'text-yellow-600' : 'text-red-600') }}">{{ $score }}%</span>
                        </div>
                        <div class="h-2.5 bg-gray-100 rounded-full overflow-hidden">
                            <div class="h-full rounded-full {{ $score >= 70 ? 'bg-green-500' : ($score >= 40 ? 'bg-yellow-500' : 'bg-red-500') }}" style="width: {{ $score }}%"></div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @unless($assessment->is_premium)
                <div class="absolute inset-0 flex items-center justify-center bg-white bg-opacity-60">
                    <div class="text-center">
                        <svg class="w-8 h-8 text-indigo-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        <p class="font-semibold text-gray-900 text-sm">Premium Feature</p>
                        <p class="text-gray-500 text-xs mt-1">Upgrade to see detailed breakdowns</p>
                    </div>
                </div>
                @endunless
            </div>

            {{-- Upgrade CTA --}}
            <div class="gradient-hero rounded-2xl p-8 lg:p-12 text-center">
                <h2 class="text-2xl font-bold text-white mb-3">Unlock Your Full Report</h2>
                <p class="text-indigo-200 mb-6 max-w-lg mx-auto">Get detailed breakdowns, gap analysis, a personalized action plan, cover letter generator, and application tracking tools.</p>
                <div class="flex flex-col sm:flex-row gap-3 justify-center">
                    <a href="{{ route('pricing') }}" class="bg-white text-indigo-700 font-semibold px-8 py-3 rounded-xl hover:bg-indigo-50 transition-colors">Upgrade to Premium</a>
                    <a href="{{ route('premium-report', $assessment->session_token) }}" class="border border-indigo-400 text-indigo-200 font-medium px-8 py-3 rounded-xl hover:bg-white hover:bg-opacity-10 transition-colors">Preview Premium Report</a>
                </div>
            </div>
        </div>
    </section>
</x-layout>
