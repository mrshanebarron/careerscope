<x-layout title="Free Career Assessment">
    <section class="py-12 lg:py-20">
        <div class="max-w-2xl mx-auto px-6 lg:px-8">
            <div class="text-center mb-10">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Career Readiness Assessment</h1>
                <p class="text-gray-500">Answer 12 questions honestly for the most accurate results.</p>
            </div>

            <form action="{{ route('assess.submit') }}" method="POST" x-data="{ current: 0, total: {{ count($questions) }} }" class="space-y-0">
                @csrf

                {{-- Progress bar --}}
                <div class="mb-8">
                    <div class="flex justify-between text-sm text-gray-500 mb-2">
                        <span>Question <span x-text="Math.min(current + 1, total)"></span> of {{ count($questions) }}</span>
                        <span x-text="Math.round((current / total) * 100) + '%'"></span>
                    </div>
                    <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                        <div class="h-full bg-indigo-600 rounded-full transition-all duration-500" :style="'width: ' + (current / total * 100) + '%'"></div>
                    </div>
                </div>

                @foreach($questions as $i => $q)
                <div x-show="current === {{ $i }}" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-4" x-transition:enter-end="opacity-100 translate-x-0">
                    <div class="bg-white rounded-2xl border border-gray-100 p-8 shadow-sm">
                        <div class="text-xs font-semibold text-indigo-600 uppercase tracking-wider mb-3">{{ $q['category'] }}</div>
                        <h2 class="text-xl font-bold text-gray-900 mb-6">{{ $q['question'] }}</h2>
                        <div class="space-y-3">
                            @foreach($q['options'] as $j => $option)
                            <label class="flex items-center gap-4 p-4 rounded-xl border border-gray-100 hover:border-indigo-300 hover:bg-indigo-50 cursor-pointer transition-all group">
                                <input type="radio" name="q{{ $i }}" value="{{ $j + 1 }}" class="w-4 h-4 text-indigo-600" @change="if(current < total - 1) { setTimeout(() => current++, 300) }">
                                <div class="flex items-center gap-3 flex-1">
                                    <span class="w-7 h-7 bg-gray-100 group-hover:bg-indigo-100 rounded-lg flex items-center justify-center text-xs font-semibold text-gray-500 group-hover:text-indigo-600 transition-colors">{{ chr(65 + $j) }}</span>
                                    <span class="text-sm text-gray-700 font-medium">{{ $option }}</span>
                                </div>
                            </label>
                            @endforeach
                        </div>
                        @error("q{$i}") <p class="text-red-500 text-sm mt-3">{{ $message }}</p> @enderror
                    </div>
                </div>
                @endforeach

                {{-- Navigation --}}
                <div class="flex items-center justify-between pt-6">
                    <button type="button" x-show="current > 0" @click="current--" class="text-sm font-medium text-gray-500 hover:text-gray-700 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                        Previous
                    </button>
                    <div x-show="current === 0"></div>

                    <button type="button" x-show="current < total - 1" @click="current++" class="bg-indigo-600 text-white text-sm font-medium px-6 py-2.5 rounded-lg hover:bg-indigo-700 transition-colors flex items-center gap-2">
                        Next
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </button>

                    <button type="submit" x-show="current === total - 1" class="bg-indigo-600 text-white text-sm font-semibold px-8 py-3 rounded-lg hover:bg-indigo-700 transition-colors flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        Get My Score
                    </button>
                </div>
            </form>
        </div>
    </section>
</x-layout>
