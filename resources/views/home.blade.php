<x-layout title="Career Readiness Assessment">
    {{-- Hero --}}
    <section class="gradient-hero">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 py-24 lg:py-36 text-center">
            <div class="inline-flex items-center gap-2 bg-white bg-opacity-10 text-indigo-200 text-xs font-semibold px-4 py-1.5 rounded-full mb-6">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                Free Assessment — No Login Required
            </div>
            <h1 class="text-4xl lg:text-6xl font-extrabold text-white leading-tight mb-6">
                How ready are you for<br>
                <span class="text-indigo-300">your next career move?</span>
            </h1>
            <p class="text-indigo-200 text-lg lg:text-xl max-w-2xl mx-auto mb-10 leading-relaxed">Take our 3-minute assessment and get an instant score with personalized recommendations to strengthen your career position.</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('assess') }}" class="bg-white text-indigo-700 font-semibold px-8 py-4 rounded-xl hover:bg-indigo-50 transition-colors text-lg">Start Free Assessment</a>
                <a href="{{ route('pricing') }}" class="border border-indigo-400 text-indigo-200 font-medium px-8 py-4 rounded-xl hover:bg-white hover:bg-opacity-10 transition-colors">View Premium Plans</a>
            </div>
            <p class="text-indigo-300 text-sm mt-6">12 questions &middot; Score 0–100 &middot; Instant results</p>
        </div>
    </section>

    {{-- How it works --}}
    <section class="py-20 lg:py-28">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl lg:text-4xl font-bold text-gray-900">How CareerScope Works</h2>
                <p class="text-gray-500 mt-3">Three steps to career clarity</p>
            </div>
            <div class="grid md:grid-cols-3 gap-8">
                @foreach([
                    ['step' => '1', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4', 'title' => 'Take the Assessment', 'desc' => 'Answer 12 questions across 6 career categories. No login required, completely free.'],
                    ['step' => '2', 'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z', 'title' => 'Get Your Score', 'desc' => 'Receive an instant career readiness score (0-100) with risk status and personalized suggestions.'],
                    ['step' => '3', 'icon' => 'M13 7h8m0 0v8m0-8l-8 8-4-4-6 6', 'title' => 'Take Action', 'desc' => 'Upgrade to Premium for detailed breakdowns, action plans, cover letter tools, and application tracking.'],
                ] as $step)
                <div class="text-center">
                    <div class="w-16 h-16 bg-indigo-50 rounded-2xl flex items-center justify-center mx-auto mb-5">
                        <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $step['icon'] }}"/></svg>
                    </div>
                    <div class="text-xs font-bold text-indigo-600 mb-2">STEP {{ $step['step'] }}</div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">{{ $step['title'] }}</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">{{ $step['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Categories --}}
    <section class="bg-white py-20 lg:py-28">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl lg:text-4xl font-bold text-gray-900">6 Categories We Assess</h2>
                <p class="text-gray-500 mt-3">A comprehensive view of your career readiness</p>
            </div>
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach([
                    ['icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z', 'title' => 'Resume & CV', 'desc' => 'Is your resume updated, achievement-focused, and competitive?'],
                    ['icon' => 'M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9', 'title' => 'Online Presence', 'desc' => 'LinkedIn, portfolio, and digital footprint that attracts recruiters.'],
                    ['icon' => 'M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z', 'title' => 'Skills & Development', 'desc' => 'Certifications, continuous learning, and in-demand skill alignment.'],
                    ['icon' => 'M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z', 'title' => 'Job Search Strategy', 'desc' => 'Targeted applications, job board usage, and search effectiveness.'],
                    ['icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z', 'title' => 'Networking', 'desc' => 'Professional connections, industry engagement, and relationship building.'],
                    ['icon' => 'M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z', 'title' => 'Interview Readiness', 'desc' => 'Behavioral responses, elevator pitch, and interview confidence.'],
                ] as $cat)
                <div class="gradient-card rounded-xl p-6 border border-indigo-100">
                    <div class="w-10 h-10 bg-indigo-100 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $cat['icon'] }}"/></svg>
                    </div>
                    <h3 class="font-bold text-gray-900 mb-1">{{ $cat['title'] }}</h3>
                    <p class="text-gray-500 text-sm">{{ $cat['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="gradient-hero">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 py-20 text-center">
            <h2 class="text-3xl font-bold text-white mb-4">Ready to find out where you stand?</h2>
            <p class="text-indigo-200 text-lg mb-8">It takes 3 minutes. No login. Completely free.</p>
            <a href="{{ route('assess') }}" class="inline-block bg-white text-indigo-700 font-semibold px-10 py-4 rounded-xl hover:bg-indigo-50 transition-colors text-lg">Start Your Assessment</a>
        </div>
    </section>
</x-layout>
