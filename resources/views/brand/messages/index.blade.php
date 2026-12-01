@extends('layouts.brand')

@section('title', 'Messages & Offers | HypeMarket')

@section('content')
<div class="space-y-6 sm:space-y-8">
    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-[#7EC4FB]/20 border-2 border-[#181528] text-[10px] font-mono font-bold uppercase tracking-[0.18em] shadow-[2px_2px_0_#181528] mb-3">Communications Hub &bull; <span class="text-[#181528]">Active Negotiations</span></div>
            <h1 class="text-3xl sm:text-4xl font-display font-extrabold tracking-tight text-[#181528] leading-[0.95]">Direct Messages <span class="text-[#7EC4FB]">& Offers</span></h1>
            <p class="text-[#524B66] text-sm sm:text-base mt-2 font-medium max-w-2xl">Communicate directly with shortlisted and applied creators, negotiate deliverables, and finalize commercial terms.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('brand.campaigns') }}" class="hm-btn inline-flex items-center justify-center rounded-full bg-white text-[#181528] text-xs font-black px-4 py-2.5 gap-2"><i class="fa-solid fa-briefcase"></i><span>Campaigns</span></a>
            <a href="{{ route('influencers.public') }}" class="hm-btn inline-flex items-center justify-center rounded-full bg-[#181528] text-[#E2F163] text-xs font-black px-5 py-2.5 gap-2"><i class="fa-solid fa-magnifying-glass"></i><span>Find More Talent</span></a>
        </div>
    </div>

    <div class="hm-card bg-white overflow-hidden" x-data="{ search: '' }">
        <div class="p-5 border-b-2 border-[#181528]/10 flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-[#FAF5EC]/60">
            <div class="relative w-full sm:flex-grow sm:max-w-md">
                <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-[#827B96] text-xs"></i>
                <input type="text" x-model="search" placeholder="Search conversations by creator or campaign..." class="w-full bg-white border-2 border-[#181528]/15 rounded-xl shadow-[2px_2px_0_#181528] pl-10 pr-4 py-2.5 text-xs font-medium text-[#181528] placeholder:text-[#827B96] focus:outline-none focus:border-[#181528] focus:ring-0 transition">
            </div>
            <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-[#E2F163] border-2 border-[#181528] text-[10px] font-mono font-bold uppercase tracking-[0.16em] shadow-[2px_2px_0_#181528]">
                <span class="w-2 h-2 rounded-full bg-[#10B981] border border-[#181528]"></span>
                <span>{{ $conversations->count() }} active discussions</span>
            </div>
        </div>

        <div class="divide-y divide-[#181528]/10">
            @forelse($conversations as $conv)
                @php
                    $lastMessage = $conv->messages->first();
                    $unreadCount = $conv->messages->where('sender_id', '!=', Auth::id())->whereNull('read_at')->count();
                    $talentProfile = $conv->talentUser->talentProfile;
                    $creatorName = $talentProfile->display_name ?? $conv->talentUser->name;
                    $avatar = $talentProfile->profile_photo_url ?? 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=150&auto=format&fit=crop&q=80';
                @endphp
                <div class="p-5 hover:bg-[#FAF5EC]/70 transition flex items-center justify-between gap-4"
                     x-show="search === '' || '{{ strtolower($creatorName) }}'.includes(search.toLowerCase()) || '{{ strtolower($conv->campaign->title ?? '') }}'.includes(search.toLowerCase())">
                    <div class="flex items-center gap-4 min-w-0">
                        <div class="relative flex-shrink-0">
                            <img src="{{ $avatar }}" alt="{{ $creatorName }}" class="w-12 h-12 rounded-xl object-cover border-2 border-[#181528] bg-[#FAF5EC] shadow-[2px_2px_0_#181528]">
                            @if($unreadCount > 0)
                                <span class="absolute -top-1.5 -right-1.5 min-w-[1.15rem] h-[1.15rem] px-1 bg-[#FF3E14] text-white text-[9px] font-black rounded-full flex items-center justify-center border-2 border-[#181528]">
                                    {{ $unreadCount }}
                                </span>
                            @endif
                        </div>

                        <div class="min-w-0">
                            <div class="flex items-center gap-2 flex-wrap">
                                <h3 class="font-display font-extrabold text-[#181528] text-base truncate">{{ $creatorName }}</h3>
                                @if($talentProfile && $talentProfile->city)
                                    <span class="px-2 py-0.5 bg-[#FAF5EC] text-[#524B66] border-2 border-[#181528]/15 text-[10px] font-bold rounded-md">{{ $talentProfile->city }}</span>
                                @endif
                                @if($unreadCount > 0)
                                    <span class="px-2 py-0.5 bg-[#E2F163] text-[#181528] text-[10px] font-black rounded-full border-2 border-[#181528]">New Message</span>
                                @endif
                            </div>

                            <p class="text-[11px] text-[#827B96] font-mono font-bold truncate mt-1">
                                CAMPAIGN: <span class="text-[#524B66]">{{ $conv->campaign->title ?? 'Campaign' }}</span>
                            </p>

                            <p class="text-xs text-[#524B66] mt-1.5 truncate max-w-lg font-medium">
                                @if($lastMessage)
                                    @if($lastMessage->sender_id === Auth::id())
                                        <span class="font-black text-[#524B66]">You: </span>
                                    @else
                                        <span class="font-black text-[#FF3E14]">{{ $creatorName }}: </span>
                                    @endif

                                    @if($lastMessage->proposal_price)
                                        <span class="font-black text-[#181528] bg-[#E2F163]/25 border-2 border-[#181528] px-2 py-0.5 rounded-full inline-flex items-center gap-1"><i class="fa-solid fa-tag text-[10px]"></i> Commercial Offer: ₹{{ number_format($lastMessage->proposal_price) }}</span>
                                    @else
                                        {{ $lastMessage->message_text ?: 'Shared an attachment' }}
                                    @endif
                                @else
                                    <span class="text-[#827B96] italic">No messages yet. Open chat to begin negotiation.</span>
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 flex-shrink-0">
                        <div class="text-right hidden sm:block">
                            <span class="text-[11px] text-[#827B96] font-mono font-bold">
                                {{ $lastMessage ? $lastMessage->created_at->diffForHumans() : $conv->created_at->diffForHumans() }}
                            </span>
                        </div>
                        <a href="{{ $conv->application_id ? route('brand.chat', $conv->application_id) : route('brand.chat.conversation', $conv->id) }}" class="hm-btn inline-flex items-center gap-2 px-4 py-2 rounded-full bg-[#181528] text-[#E2F163] text-xs font-black">
                            <span>Open Chat</span>
                            <i class="fa-solid fa-arrow-right text-[10px]"></i>
                        </a>
                    </div>
                </div>
            @empty
                <div class="text-center py-16 px-4">
                    <div class="w-16 h-16 rounded-2xl bg-[#E2F163]/20 border-2 border-[#181528] shadow-[3px_3px_0_#181528] flex items-center justify-center mx-auto text-[#181528] mb-4">
                        <i class="fa-solid fa-comment-dots fa-2xl"></i>
                    </div>
                    <h3 class="font-display font-extrabold text-lg text-[#181528]">No active discussions yet</h3>
                    <p class="text-xs text-[#524B66] max-w-md mx-auto mt-2 font-medium">Start by browsing applicants in your campaigns or discover talent in Nashik and click "Start Discussion".</p>
                    <div class="mt-5">
                        <a href="{{ route('brand.campaigns') }}" class="hm-btn inline-flex items-center justify-center rounded-full bg-[#181528] text-[#E2F163] text-xs font-black px-5 py-2.5">View Campaign Applicants</a>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
