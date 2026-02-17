<x-layout title="Pricing">
    <section class="py-16 lg:py-24">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="text-center mb-16">
                <h1 class="text-3xl lg:text-4xl font-bold text-gray-900 mb-3">Simple, Transparent Pricing</h1>
                <p class="text-gray-500 text-lg max-w-xl mx-auto">Choose the plan that fits your career goals. Start free, upgrade when you are ready.</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8 max-w-5xl mx-auto">
                {{-- Free plan --}}
                <div class="bg-white rounded-2xl border border-gray-100 p-8">
                    <h3 class="font-bold text-gray-900 text-lg">Free</h3>
                    <div class="mt-4 mb-6">
                        <span class="text-4xl font-extrabold text-gray-900">$0</span>
                        <span class="text-gray-400 text-sm">/forever</span>
                    </div>
                    <ul class="space-y-3 mb-8">
                        @foreach(['12-question career assessment', 'Overall readiness score (0-100)', 'Risk status classification', '3 personalized suggestions'] as $feature)
                        <li class="flex items-start gap-3 text-sm text-gray-600">
                            <svg class="w-5 h-5 text-green-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            {{ $feature }}
                        </li>
                        @endforeach
                    </ul>
                    <a href="{{ route('assess') }}" class="block text-center border border-gray-200 text-gray-700 font-medium py-3 rounded-xl hover:bg-gray-50 transition-colors">Start Free Assessment</a>
                </div>

                {{-- Paid plans --}}
                @foreach($plans as $plan)
                <div class="bg-white rounded-2xl border {{ $plan->is_popular ? 'border-indigo-300 ring-2 ring-indigo-100' : 'border-gray-100' }} p-8 relative">
                    @if($plan->is_popular)
                    <div class="absolute -top-3 left-1/2 -translate-x-1/2">
                        <span class="bg-indigo-600 text-white text-xs font-semibold px-4 py-1 rounded-full">Most Popular</span>
                    </div>
                    @endif
                    <h3 class="font-bold text-gray-900 text-lg">{{ $plan->name }}</h3>
                    <div class="mt-4 mb-6">
                        <span class="text-4xl font-extrabold text-gray-900">${{ number_format($plan->price, 0) }}</span>
                        <span class="text-gray-400 text-sm">/{{ $plan->billing_period === 'one_time' ? 'one-time' : $plan->billing_period }}</span>
                    </div>
                    <ul class="space-y-3 mb-8">
                        @foreach($plan->features as $feature)
                        <li class="flex items-start gap-3 text-sm text-gray-600">
                            <svg class="w-5 h-5 text-green-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            {{ $feature }}
                        </li>
                        @endforeach
                    </ul>
                    <button class="block w-full text-center {{ $plan->is_popular ? 'bg-indigo-600 text-white hover:bg-indigo-700' : 'border border-indigo-200 text-indigo-700 hover:bg-indigo-50' }} font-medium py-3 rounded-xl transition-colors">
                        Get {{ $plan->name }}
                    </button>
                </div>
                @endforeach
            </div>
        </div>
    </section>
</x-layout>
