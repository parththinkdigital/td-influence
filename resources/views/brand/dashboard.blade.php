@extends('layouts.brand')
@section('title', 'Brand Dashboard | HypeMarket')
@section('content')
<div class="space-y-6 sm:space-y-8">
    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-[#E2F163] border-2 border-[#181528] text-[10px] font-mono font-bold uppercase tracking-[0.18em] shadow-[2px_2px_0_#181528] mb-3">Brand Command Center</div>
            <h1 class="text-3xl sm:text-4xl font-display font-extrabold tracking-tight text-[#181528] leading-[0.95]">{{ auth()->user()->brandProfile->company_name ?? auth()->user()->name }} <span class="text-[#7EC4FB]">Dashboard</span></h1>
            <p class="text-[#524B66] text-sm sm:text-base mt-2 font-medium max-w-2xl">Campaign briefs, creator proposals, contract escrow, and tax invoices - all in one bold workspace.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('influencers.public') }}" class="hm-btn inline-flex items-center justify-center rounded-full bg-white text-[#181528] text-xs font-black px-4 py-2.5 gap-2"><i class="fa-solid fa-magnifying-glass"></i><span>Search Creators</span></a>
            <a href="{{ route('brand.campaigns.create') }}" class="hm-btn inline-flex items-center justify-center rounded-full bg-[#181528] text-[#E2F163] text-xs font-black px-5 py-2.5">+ Post Requirement</a>
        </div>
    </div>

    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
        @php
        $metricCards = [
            ['label'=>'Active Campaigns','value'=>$stats['active_campaigns'],'sub'=>'View live briefs','subUrl'=>route('brand.campaigns'),'accent'=>'#7EC4FB','icon'=>'fa-briefcase'],
            ['label'=>'Pitches Received','value'=>$stats['total_applications'],'sub'=>$stats['shortlisted_applications'].' shortlisted','subClass'=>'text-[#10B981]','accent'=>'#E2F163','icon'=>'fa-inbox'],
            ['label'=>'In Admin Review','value'=>$stats['pending_campaigns'],'sub'=>'Platform QA','accent'=>'#F59E0B','icon'=>'fa-clock'],
            ['label'=>'Needs Review','value'=>$stats['pending_applications'],'sub'=>'Review pitches','subUrl'=>route('brand.campaigns'),'subClass'=>'text-[#FF3E14]','accent'=>'#FF3E14','icon'=>'fa-bolt'],
        ];
        @endphp
        @foreach($metricCards as $card)
        <div class="hm-card p-5 bg-white hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[2px_2px_0_#181528] transition-all">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-[10px] font-mono uppercase tracking-[0.16em] font-bold text-[#827B96]">{{ $card['label'] }}</p>
                    <div class="mt-2 text-3xl font-display font-extrabold text-[#181528]" style="color: {{ $card['accent'] === '#181528' ? '#181528' : $card['accent'] }}; {{ in_array($card['accent'],['#E2F163']) ? 'text-shadow: 1px 1px 0 #181528;' : '' }}">{{ $card['value'] }}</div>
                </div>
                <div class="w-10 h-10 rounded-xl border-2 border-[#181528] flex items-center justify-center shadow-[2px_2px_0_#181528]" style="background: {{ $card['accent'] }}20"><i class="fa-solid {{ $card['icon'] }} text-[#181528]"></i></div>
            </div>
            <div class="mt-3 text-xs font-bold {{ $card['subClass'] ?? 'text-[#524B66]' }}">
                @if(!empty($card['subUrl']))<a href="{{ $card['subUrl'] }}" class="hover:underline">{{ $card['sub'] }} &rarr;</a>@else{{ $card['sub'] }}@endif
            </div>
        </div>
        @endforeach
    </div>

    <div class="grid gap-4 lg:gap-6 xl:grid-cols-7">
        <div class="hm-card bg-white xl:col-span-4 overflow-hidden flex flex-col">
            <div class="p-5 sm:p-6 border-b-2 border-[#181528]/10 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-[#FAF5EC]/60">
                <div>
                    <h3 class="font-display font-extrabold text-lg text-[#181528]">Recent Creator Pitches</h3>
                    <p class="text-xs text-[#524B66] font-medium mt-0.5">Pitches submitted by creators for your open campaign briefs.</p>
                </div>
                <a href="{{ route('brand.campaigns') }}" class="hm-btn inline-flex items-center justify-center rounded-full bg-white text-[#181528] text-xs font-black px-4 py-2">All Campaigns</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-[#FAF5EC] text-[#827B96] text-[10px] uppercase font-mono tracking-wider border-b-2 border-[#181528]/10">
                        <tr><th class="px-5 py-3 font-bold">Creator</th><th class="px-4 py-3 font-bold">Campaign</th><th class="px-4 py-3 font-bold text-right">Quoted Fee</th><th class="px-5 py-3 font-bold text-right">Action</th></tr>
                    </thead>
                    <tbody class="divide-y divide-[#181528]/10">
                        @forelse($recentApplications as $app)
                        <tr class="hover:bg-[#FAF5EC]/70 transition">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <img src="{{ ($app->talentProfile->profile_image ?? $app->influencerProfile->profile_image ?? '') ?: 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=100&h=100&fit=crop' }}" class="w-9 h-9 rounded-full object-cover border-2 border-[#181528] bg-[#FAF5EC]">
                                    <div class="min-w-0">
                                        <div class="font-extrabold text-[#181528] truncate">{{ $app->talentProfile->display_name ?? $app->influencerProfile->display_name ?? 'Creator' }}</div>
                                        <div class="text-[11px] text-[#827B96] font-mono">@ {{ $app->talentProfile->username ?? 'talent' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-4 text-[#524B66] font-semibold text-xs"><span class="line-clamp-1">{{ $app->campaign->name ?? $app->campaign->title ?? 'N/A' }}</span></td>
                            <td class="px-4 py-4 text-right font-display font-extrabold text-[#181528] tabular-nums">₹{{ number_format($app->quoted_price) }}</td>
                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('brand.chat', $app->id) }}" class="hm-btn inline-flex items-center justify-center rounded-full bg-white text-[#181528] px-3 py-1.5 text-[11px] font-black">Chat</a>
                                    <form method="POST" action="{{ route('brand.applications.status', $app->id) }}" class="inline-flex">@csrf
                                        @if($app->status !== 'selected')
                                            <button type="submit" name="status" value="selected" class="hm-btn inline-flex items-center justify-center rounded-full bg-[#E2F163] text-[#181528] px-3 py-1.5 text-[11px] font-black">Hire</button>
                                        @endif
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="px-6 py-12 text-center"><div class="inline-flex flex-col items-center gap-2"><div class="w-12 h-12 rounded-full bg-[#FAF5EC] border-2 border-[#181528] flex items-center justify-center shadow-[2px_2px_0_#181528]"><i class="fa-solid fa-inbox text-[#827B96]"></i></div><p class="text-sm font-bold text-[#524B66]">No applications received yet.</p><p class="text-xs text-[#827B96]">Post a brief or invite talent directly.</p></div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-5 border-t-2 border-[#181528]/10 flex items-center justify-between text-xs font-bold text-[#524B66] bg-[#FAF5EC]/40 mt-auto">
                <span>Showing recent incoming pitches</span>
                <a href="{{ route('brand.messages') }}" class="text-[#181528] hover:text-[#7EC4FB]">Open Inbox &rarr;</a>
            </div>
        </div>

        <div class="hm-card bg-white xl:col-span-3 flex flex-col overflow-hidden">
            <div class="p-5 sm:p-6 border-b-2 border-[#181528]/10 bg-[#FAF5EC]/60">
                <h3 class="font-display font-extrabold text-lg text-[#181528]">Talent Rosters & Shortlists</h3>
                <p class="text-xs text-[#524B66] font-medium mt-0.5">Saved creators and direct collaboration hub.</p>
            </div>
            <div class="p-5 sm:p-6 space-y-4">
                @php
                $hubItems = [
                    ['icon'=>'fa-clipboard-list','bg'=>'#7EC4FB','title'=>'Custom Talent Rosters','desc'=>'Organize creators by campaign tier','url'=>route('brand.lists.index'),'cta'=>'Open','dark'=>true],
                    ['icon'=>'fa-comments','bg'=>'#E2F163','title'=>'Messages & Inquiries','desc'=>'Real-time negotiations & agreements','url'=>route('brand.messages'),'cta'=>'Inbox','dark'=>false],
                    ['icon'=>'fa-receipt','bg'=>'#BDB0FC','title'=>'Tax Invoices & Billing','desc'=>'GST-compliant disbursements','url'=>route('brand.invoices'),'cta'=>'Ledger','dark'=>false],
                ];
                @endphp
                @foreach($hubItems as $item)
                <div class="flex items-center justify-between gap-3 p-3 rounded-2xl border-2 border-[#181528]/10 hover:border-[#181528] hover:bg-[#FAF5EC]/60 transition">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-10 h-10 rounded-xl border-2 border-[#181528] flex items-center justify-center shadow-[2px_2px_0_#181528] flex-shrink-0" style="background: {{ $item['bg'] }}33"><i class="fa-solid {{ $item['icon'] }} text-[#181528]"></i></div>
                        <div class="min-w-0"><p class="text-sm font-extrabold text-[#181528] leading-tight">{{ $item['title'] }}</p><p class="text-[11px] text-[#524B66] font-medium mt-0.5">{{ $item['desc'] }}</p></div>
                    </div>
                    <a href="{{ $item['url'] }}" class="hm-btn inline-flex items-center justify-center rounded-full px-3 py-1.5 text-[11px] font-black flex-shrink-0 {{ $item['dark'] ? 'bg-[#181528] text-[#E2F163]' : 'bg-white text-[#181528]' }}">{{ $item['cta'] }}</a>
                </div>
                @endforeach
            </div>
            <div class="p-5 border-t-2 border-[#181528]/10 bg-[#FAF5EC]/60 mt-auto">
                <div class="flex items-center justify-between text-xs font-bold">
                    <span class="text-[#524B66]">Enterprise Status</span>
                    <span class="inline-flex items-center gap-1.5 text-[#181528] px-2.5 py-1 rounded-full bg-[#7EC4FB]/20 border border-[#181528]"><span class="w-2 h-2 rounded-full bg-[#10B981]"></span> Verified Client</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
