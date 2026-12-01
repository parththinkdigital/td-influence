@extends('layouts.influencer')

@section('title', 'Brand Messages & Negotiation | Talent Portal')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center space-x-2 text-xs font-semibold text-[#827B96] uppercase tracking-wider mb-1">
                <span>Communications</span>
                <span>&bull;</span>
                <span class="text-[#F47FA2]">Client Inquiries & Offers</span>
            </div>
            <h1 class="text-2xl font-black text-[#181528] tracking-tight">Messages & Commercial Offers</h1>
            <p class="text-[#524B66] text-sm mt-1">Chat directly with brands, negotiate commercial terms, and finalize shoot schedules.</p>
        </div>

        <div class="flex items-center space-x-3">
            <a href="{{ route('influencer.applications') }}" class="inline-flex items-center space-x-2 px-4 py-2.5 bg-white border border-[#181528]/15 text-[#524B66] text-xs font-bold rounded-xl hover:bg-slate-50 hover:border-[#181528]/25 transition shadow-sm">
                <svg class="w-4 h-4 text-[#827B96]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                <span>My Applications</span>
            </a>
            <a href="{{ route('influencer.campaigns') }}" class="inline-flex items-center space-x-2 px-4 py-2.5 bg-[#181528] hover:bg-[#2a2545] text-[#E2F163] border-2 border-[#181528] shadow-[2px_2px_0_#7EC4FB] text-xs font-bold rounded-xl transition shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                <span>Browse New Jobs</span>
            </a>
        </div>
    </div>

    <!-- Conversations Grid / List -->
    <div class="bg-white border-2 border-[#181528] rounded-2xl shadow-[3px_3px_0_#181528] shadow-sm overflow-hidden" x-data="{ search: '' }">
        <div class="p-5 border-b border-[#181528]/15 flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-slate-50/50">
            <div class="relative flex-grow max-w-md">
                <svg class="w-4 h-4 absolute left-3.5 top-3.5 text-[#827B96]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                <input type="text" x-model="search" placeholder="Search conversations by brand or campaign..." class="w-full bg-white border border-[#181528]/15 rounded-xl pl-10 pr-4 py-2 text-xs text-[#181528] placeholder:text-[#827B96] focus:outline-none focus:ring-2 focus:ring-indigo-500/10 focus:border-indigo-500 transition">
            </div>
            <div class="text-xs font-semibold text-[#827B96]">
                <span>{{ $conversations->count() }} conversation threads</span>
            </div>
        </div>

        <div class="divide-y divide-slate-100">
            @forelse($conversations as $conv)
                @php
                    $lastMessage = $conv->messages->first();
                    $unreadCount = $conv->messages->where('sender_id', '!=', Auth::id())->whereNull('read_at')->count();
                    $brandProfile = $conv->campaign->brandProfile ?? null;
                    $brandName = $brandProfile->company_name ?? ($conv->brandUser->name ?? 'Brand Client');
                    $logo = $brandProfile->logo_url ?? 'https://images.unsplash.com/photo-1560179707-f14e90ef3623?w=150&auto=format&fit=crop&q=80';
                @endphp
                <div class="p-5 hover:bg-slate-50 transition flex items-center justify-between gap-4"
                     x-show="search === '' || '{{ strtolower($brandName) }}'.includes(search.toLowerCase()) || '{{ strtolower($conv->campaign->title ?? '') }}'.includes(search.toLowerCase())">
                    <div class="flex items-center space-x-4 min-w-0">
                        <div class="relative flex-shrink-0">
                            <img src="{{ $logo }}" alt="{{ $brandName }}" class="w-12 h-12 rounded-xl object-cover border border-[#181528]/15 shadow-sm bg-white p-0.5">
                            @if($unreadCount > 0)
                                <span class="absolute -top-1 -right-1 w-4 h-4 bg-[#181528] text-[#F47FA2] text-[9px] font-black rounded-full flex items-center justify-center ring-2 ring-white">
                                    {{ $unreadCount }}
                                </span>
                            @endif
                        </div>

                        <div class="min-w-0">
                            <div class="flex items-center space-x-2">
                                <h3 class="font-bold text-[#181528] text-sm truncate">{{ $brandName }}</h3>
                                @if($brandProfile && $brandProfile->headquarters)
                                    <span class="px-2 py-0.5 bg-slate-100 text-[#524B66] text-[10px] font-semibold rounded-md">{{ $brandProfile->headquarters }}</span>
                                @endif
                                @if($unreadCount > 0)
                                    <span class="px-2 py-0.5 bg-[#F47FA2]/10 text-pink-700 text-[10px] font-bold rounded-full border border-pink-100">New Message</span>
                                @endif
                            </div>

                            <p class="text-xs text-[#827B96] font-medium truncate mt-0.5">
                                Requirement: <span class="text-[#524B66] font-semibold">{{ $conv->campaign->title ?? 'Campaign' }}</span>
                            </p>

                            <p class="text-xs text-[#524B66] mt-1 truncate max-w-lg">
                                @if($lastMessage)
                                    @if($lastMessage->sender_id === Auth::id())
                                        <span class="font-bold text-[#524B66]">You: </span>
                                    @else
                                        <span class="font-bold text-[#F47FA2]">{{ $brandName }}: </span>
                                    @endif

                                    @if($lastMessage->proposal_price)
                                        <span class="font-bold text-emerald-600 inline-flex items-center gap-1"><i data-lucide="badge-percent" class="w-3.5 h-3.5"></i> Offer Term: ₹{{ number_format($lastMessage->proposal_price) }}</span>
                                    @else
                                        {{ $lastMessage->message_text ?: 'Shared an attachment' }}
                                    @endif
                                @else
                                    <span class="text-[#827B96] italic">No messages yet. Open chat to view requirements.</span>
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center space-x-3 flex-shrink-0">
                        <div class="text-right hidden sm:block">
                            <span class="text-[11px] text-[#827B96] font-medium">
                                {{ $lastMessage ? $lastMessage->created_at->diffForHumans() : $conv->created_at->diffForHumans() }}
                            </span>
                        </div>
                        <a href="{{ $conv->application_id ? route('influencer.chat', $conv->application_id) : route('influencer.chat.conversation', $conv->id) }}" 
                           class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold rounded-xl transition shadow-sm flex items-center space-x-1.5">
                            <span>Open Chat</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </a>
                    </div>
                </div>
            @empty
                <div class="text-center py-16 px-4">
                    <div class="w-16 h-16 bg-slate-100 rounded-2xl flex items-center justify-center mx-auto text-[#827B96] mb-3">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                    </div>
                    <h3 class="text-base font-bold text-[#181528]">No active discussions yet</h3>
                    <p class="text-xs text-[#827B96] max-w-sm mx-auto mt-1">Apply to open brand campaigns in Nashik to start direct commercial discussions with brands.</p>
                    <div class="mt-4">
                        <a href="{{ route('influencer.campaigns') }}" class="inline-flex px-4 py-2 bg-[#181528] hover:bg-[#2a2545] text-[#E2F163] border-2 border-[#181528] shadow-[2px_2px_0_#7EC4FB] text-xs font-bold rounded-xl transition">
                            Explore Open Jobs
                        </a>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
