@extends('layouts.influencer')

@section('title', 'Talent Dashboard | HypeMarket')

@section('content')
    @php
        $completionScore = 0;
        if (!empty($profile->display_name)) $completionScore += 15;
        if (!empty($profile->bio)) $completionScore += 20;
        if (!empty($profile->city)) $completionScore += 15;
        if (!empty($profile->primary_categories) && count($profile->primary_categories) > 0) $completionScore += 20;
        if ($profile->socialAccounts->count() > 0) $completionScore += 15;
        if ($profile->portfolios->count() > 0) $completionScore += 15;
        $totalFollowers = $profile->socialAccounts->sum('followers');
    @endphp

    <div class="space-y-6 sm:space-y-8" x-data="{ copied: false }">
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-[#F47FA2]/20 border-2 border-[#181528] text-[10px] font-mono font-bold uppercase tracking-[0.18em] shadow-[2px_2px_0_#181528] mb-3">Creator Command Center</div>
                <div class="flex items-center gap-2.5 flex-wrap">
                    <h1 class="text-3xl sm:text-4xl font-display font-extrabold tracking-tight text-[#181528] leading-[0.95]">{{ $profile->display_name ?: auth()->user()->name }} <span class="text-[#F47FA2]">Studio</span></h1>
                    <x-verification-badge :level="$profile->verification_level ?: 1" size="xs" />
                </div>
                <p class="text-[#524B66] text-sm sm:text-base mt-2 font-medium max-w-2xl">Pitch to verified brands, upload licensed deliverables, and track escrow payouts.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5">
                <button type="button" @click="navigator.clipboard.writeText('{{ route('influencers.public.show', $profile->username ?: 'me') }}'); copied = true; setTimeout(() => copied = false, 2500);" class="hm-btn inline-flex items-center justify-center rounded-full bg-white text-[#181528] text-xs font-black px-4 py-2.5 gap-2">
                    <i class="fa-solid fa-share-nodes"></i><span x-text="copied ? 'Copied Media Kit Link' : 'Share Media Kit'"></span>
                </button>
                <a href="{{ route('influencer.campaigns') }}" class="hm-btn inline-flex items-center justify-center rounded-full bg-[#181528] text-[#F47FA2] text-xs font-black px-5 py-2.5">Explore Brand Briefs &rarr;</a>
            </div>
        </div>

        <!-- shadcn dashboard-01 4-Card Top Metric Grid -->
        <div class="grid gap-4 md:grid-cols-2 md:gap-6 lg:grid-cols-4">
            <!-- Total Pitches / Proposals -->
            <div class="rounded-xl border border-[#181528]/15 bg-white text-[#181528] shadow-[3px_3px_0_#181528] hover:border-[#181528]/25 transition">
                <div class="p-6 flex flex-row items-center justify-between space-y-0 pb-2">
                    <h3 class="text-[10px] font-mono uppercase tracking-[0.16em] font-bold text-[#827B96]">Total Pitches</h3>
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" class="h-4 w-4 text-[#827B96]">
                        <rect width="20" height="14" x="2" y="5" rx="2" />
                        <line x1="2" x2="22" y1="10" y2="10" />
                    </svg>
                </div>
                <div class="p-6 pt-0">
                    <div class="text-3xl font-display font-extrabold tabular-nums text-[#F47FA2]">{{ $stats['applications_count'] }}</div>
                    <p class="text-[11px] text-[#524B66] font-medium mt-0.5">
                        <span class="text-emerald-600 font-semibold">{{ $stats['shortlisted_count'] }} Shortlisted</span>
                    </p>
                </div>
            </div>

            <!-- Active Production Contracts -->
            <div class="rounded-xl border border-[#181528]/15 bg-white text-[#181528] shadow-[3px_3px_0_#181528] hover:border-[#181528]/25 transition">
                <div class="p-6 flex flex-row items-center justify-between space-y-0 pb-2">
                    <h3 class="text-[10px] font-mono uppercase tracking-[0.16em] font-bold text-[#827B96]">Active Orders</h3>
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" class="h-4 w-4 text-[#827B96]">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                        <circle cx="9" cy="7" r="4" />
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" />
                    </svg>
                </div>
                <div class="p-6 pt-0">
                    <div class="text-3xl font-display font-extrabold tabular-nums text-indigo-600">{{ $stats['active_bookings'] }}</div>
                    <p class="text-[11px] text-[#524B66] font-medium mt-0.5">
                        <a href="{{ route('influencer.bookings') }}" class="text-indigo-600 font-semibold hover:underline">View Deliverables &rarr;</a>
                    </p>
                </div>
            </div>

            <!-- Completed Jobs & Escrow -->
            <div class="rounded-xl border border-[#181528]/15 bg-white text-[#181528] shadow-[3px_3px_0_#181528] hover:border-[#181528]/25 transition">
                <div class="p-6 flex flex-row items-center justify-between space-y-0 pb-2">
                    <h3 class="text-[10px] font-mono uppercase tracking-[0.16em] font-bold text-[#827B96]">Completed Jobs</h3>
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" class="h-4 w-4 text-[#827B96]">
                        <path d="M22 12h-4l-3 9L9 3l-3 9H2" />
                    </svg>
                </div>
                <div class="p-6 pt-0">
                    <div class="text-3xl font-display font-extrabold tabular-nums text-emerald-600">{{ $stats['completed_jobs'] }}</div>
                    <p class="text-[11px] text-[#524B66] font-medium mt-0.5">100% Escrow Settled</p>
                </div>
            </div>

            <!-- Social Audience Reach -->
            <div class="rounded-xl border border-[#181528]/15 bg-white text-[#181528] shadow-[3px_3px_0_#181528] hover:border-[#181528]/25 transition">
                <div class="p-6 flex flex-row items-center justify-between space-y-0 pb-2">
                    <h3 class="text-[10px] font-mono uppercase tracking-[0.16em] font-bold text-[#827B96]">Social Reach</h3>
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" class="h-4 w-4 text-[#827B96]">
                        <circle cx="12" cy="12" r="10" />
                        <line x1="2" x2="22" y1="12" y2="12" />
                        <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z" />
                    </svg>
                </div>
                <div class="p-6 pt-0">
                    <div class="text-3xl font-display font-extrabold tabular-nums">{{ $totalFollowers > 0 ? number_format($totalFollowers) : '0' }}</div>
                    <p class="text-[11px] text-[#524B66] font-medium mt-0.5">
                        <a href="{{ route('influencer.social') }}" class="text-[#F47FA2] font-semibold hover:underline">{{ $profile->socialAccounts->count() }} Linked Channels &rarr;</a>
                    </p>
                </div>
            </div>
        </div>

        <!-- Profile Strength Banner if Incomplete -->
        @if($completionScore < 100)
            <div class="rounded-xl border border-pink-200 bg-[#F47FA2]/10/30 p-5 shadow-[3px_3px_0_#181528] flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="space-y-1">
                    <div class="flex items-center space-x-2">
                        <span class="font-bold text-[#181528] text-sm">Media Kit Profile Completeness</span>
                        <span class="px-2 py-0.5 bg-[#F47FA2]/20 text-[#181528] text-[10px] font-black rounded-full border border-[#181528]">{{ $completionScore }}%</span>
                    </div>
                    <p class="text-xs text-[#827B96]">Complete missing details to gain Level 3 verification and high-ranking visibility for Nashik & Maharashtra brands.</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    @if(empty($profile->bio))
                        <a href="{{ route('influencer.profile') }}" class="px-3 py-1.5 bg-white hover:bg-slate-100 text-[#524B66] border border-[#181528]/15 rounded-lg text-xs font-semibold transition">+ Bio</a>
                    @endif
                    @if($profile->socialAccounts->count() === 0)
                        <a href="{{ route('influencer.social') }}" class="px-3 py-1.5 bg-white hover:bg-slate-100 text-[#524B66] border border-[#181528]/15 rounded-lg text-xs font-semibold transition">+ Social Handles</a>
                    @endif
                    @if($profile->portfolios->count() === 0)
                        <a href="{{ route('influencer.portfolio') }}" class="px-3 py-1.5 bg-white hover:bg-slate-100 text-[#524B66] border border-[#181528]/15 rounded-lg text-xs font-semibold transition">+ Portfolio</a>
                    @endif
                </div>
            </div>
        @endif

        <!-- shadcn dashboard-01 Main Grid (Open Campaigns Table on Left + Quick Studio Hub on Right) -->
        <div class="grid gap-4 md:gap-6 lg:grid-cols-7">
            <!-- Left Card: Curated Brand Opportunities (4 Cols) -->
            <div class="hm-card bg-white lg:col-span-4 flex flex-col justify-between overflow-hidden">
                <div>
                    <div class="p-5 sm:p-6 flex flex-row items-center justify-between border-b-2 border-[#181528]/10 bg-[#FAF5EC]/60">
                        <div>
                            <h3 class="font-display font-extrabold text-lg">Curated Brand Opportunities</h3>
                            <p class="text-xs text-[#827B96] mt-0.5">Live briefs matching your category and audience demographic.</p>
                        </div>
                        <a href="{{ route('influencer.campaigns') }}" class="hm-btn inline-flex items-center justify-center rounded-full bg-white text-[#181528] text-xs font-black px-4 py-2">
                            View All &rarr;
                        </a>
                    </div>

                    <div class="p-6 space-y-4">
                        @forelse($recommendedCampaigns as $camp)
                            <div class="p-4 rounded-xl border border-[#181528]/15 hover:border-[#181528]/25 hover:bg-[#FAF5EC]/70 transition flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div class="space-y-1 min-w-0">
                                    <div class="flex items-center space-x-2">
                                        <span class="px-2 py-0.5 bg-[#F47FA2]/15 text-[#181528] text-[10px] font-black rounded-md border border-[#181528]/20">
                                            {{ $camp->category->name ?? 'General' }}
                                        </span>
                                        <span class="text-xs text-[#827B96]">By {{ $camp->brandProfile->company_name ?? 'Brand Partner' }}</span>
                                    </div>
                                    <h4 class="font-semibold text-[#181528] text-sm line-clamp-1">{{ $camp->title }}</h4>
                                    <p class="text-xs text-[#827B96] line-clamp-1">{{ $camp->description }}</p>
                                </div>
                                <div class="flex items-center sm:flex-col sm:items-end justify-between sm:justify-center gap-2 flex-shrink-0">
                                    <span class="text-sm font-bold text-[#181528] tabular-nums">
                                        ₹{{ number_format($camp->budget_max ?: $camp->budget_min) }}
                                    </span>
                                    <a href="{{ route('influencer.campaigns.show', $camp->id) }}" class="inline-flex items-center justify-center rounded-lg text-xs font-semibold bg-slate-900 text-white hover:bg-black px-3 py-1.5 transition shadow-2xs">
                                        Pitch &rarr;
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div class="py-10 text-center text-[#827B96] text-xs inline-flex items-center justify-center gap-1.5 w-full">
                                <i data-lucide="megaphone" class="w-4 h-4"></i>
                                <span>No active brand campaigns available right now. Check back soon.</span>
                            </div>
                        @endforelse
                    </div>
                </div>

                <div class="p-5 border-t-2 border-[#181528]/10 flex items-center justify-between text-xs font-bold text-[#524B66] bg-[#FAF5EC]/40 mt-auto">
                    <span>Targeted briefs for Nashik, Pune & Mumbai campaigns</span>
                    <a href="{{ route('influencer.campaigns') }}" class="font-semibold text-[#F47FA2] hover:underline">Explore All Briefs &rarr;</a>
                </div>
            </div>

            <!-- Right Card: Studio Management Shortcuts (3 Cols) -->
            <div class="hm-card bg-white lg:col-span-3 flex flex-col justify-between overflow-hidden">
                <div>
                    <div class="p-5 sm:p-6 border-b-2 border-[#181528]/10 bg-[#FAF5EC]/60">
                        <h3 class="font-display font-extrabold text-lg">Creator Studio Hub</h3>
                        <p class="text-xs text-[#827B96] mt-0.5">Quick access to manage social channels, deliverables & rate cards.</p>
                    </div>

                    <div class="p-6 space-y-6">
                        <!-- Social Channels Item -->
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-4">
                                <div class="w-10 h-10 rounded-xl border-2 border-[#181528] bg-[#F47FA2]/20 text-[#181528] flex items-center justify-center shadow-[2px_2px_0_#181528]">
                                    <i data-lucide="smartphone" class="w-4 h-4"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-extrabold leading-tight text-[#181528]">Connected Channels</p>
                                    <p class="text-[11px] text-[#524B66] font-medium mt-0.5">Instagram & YouTube Live Sync</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <a href="{{ route('influencer.social') }}" class="inline-flex items-center justify-center rounded-lg text-xs font-semibold bg-slate-900 text-white hover:bg-slate-800 px-3 py-1.5 transition">
                                    Manage
                                </a>
                            </div>
                        </div>

                        <!-- Portfolios Item -->
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-4">
                                <div class="w-10 h-10 rounded-xl border-2 border-[#181528] bg-[#BDB0FC]/30 text-[#181528] flex items-center justify-center shadow-[2px_2px_0_#181528]">
                                    <i data-lucide="film" class="w-4 h-4"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-extrabold leading-tight text-[#181528]">Portfolio & Media</p>
                                    <p class="text-[11px] text-[#524B66] font-medium mt-0.5">Photos, Reels & UGC showcase</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <a href="{{ route('influencer.portfolio') }}" class="hm-btn inline-flex items-center justify-center rounded-full bg-white text-[#181528] px-3 py-1.5 text-[11px] font-black">
                                    Upload
                                </a>
                            </div>
                        </div>

                        <!-- Rates & Deliverable Packages Item -->
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-4">
                                <div class="w-10 h-10 rounded-xl border-2 border-[#181528] bg-[#10B981]/20 text-[#181528] flex items-center justify-center shadow-[2px_2px_0_#181528]">
                                    <i data-lucide="tag" class="w-4 h-4"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-extrabold leading-tight text-[#181528]">Deliverables & Rate Cards</p>
                                    <p class="text-[11px] text-[#524B66] font-medium mt-0.5">Gigs, packages & sponsored rates</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <a href="{{ route('influencer.rates') }}" class="hm-btn inline-flex items-center justify-center rounded-full bg-white text-[#181528] px-3 py-1.5 text-[11px] font-black">
                                    Edit Rates
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="p-5 border-t-2 border-[#181528]/10 bg-[#FAF5EC]/60 mt-auto">
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-[#827B96]">Security & Trust</span>
                        <span class="inline-flex items-center gap-1.5 font-semibold text-emerald-600">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Escrow Guarantee Active
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
