<!-- Mobile Bottom Ergonomic Navigation Bar -->
@if(auth()->check() && (auth()->user()->role === 'talent' || auth()->user()->role === 'influencer'))
    @php
        $unreadTalentMsgs = \App\Models\Message::whereHas('conversation', function($q) {
            $q->where('talent_user_id', Auth::id());
        })->where('sender_id', '!=', Auth::id())->whereNull('read_at')->count();
    @endphp
    <div class="fixed bottom-3 inset-x-3 bg-white/95 backdrop-blur-xl border-2 border-[#181528] z-40 md:hidden px-2 py-2 shadow-[4px_4px_0_#181528] rounded-2xl">
        <div class="grid grid-cols-5 text-center text-[10px] font-extrabold text-[#524B66]">
            <a href="{{ route('influencer.dashboard') }}" class="flex flex-col items-center py-1.5 rounded-xl {{ request()->routeIs('influencer.dashboard') ? 'bg-[#181528] text-[#F47FA2]' : 'hover:text-[#181528]' }}">
                <i class="fa-solid fa-house text-sm mb-0.5"></i><span>Home</span>
            </a>
            <a href="{{ route('influencer.campaigns') }}" class="flex flex-col items-center py-1.5 rounded-xl {{ request()->routeIs('influencer.campaigns*') ? 'bg-[#181528] text-[#F47FA2]' : 'hover:text-[#181528]' }}">
                <i class="fa-solid fa-briefcase text-sm mb-0.5"></i><span>Jobs</span>
            </a>
            <a href="{{ route('influencer.messages') }}" class="flex flex-col items-center py-1.5 rounded-xl relative {{ request()->routeIs('influencer.messages*') || request()->routeIs('influencer.chat*') ? 'bg-[#181528] text-[#F47FA2]' : 'hover:text-[#181528]' }}">
                <i class="fa-solid fa-message text-sm mb-0.5"></i><span>Chat</span>
                @if($unreadTalentMsgs > 0)
                    <span class="absolute top-1 right-3 w-2.5 h-2.5 bg-[#FF3E14] rounded-full border border-[#181528]"></span>
                @endif
            </a>
            <a href="{{ route('influencer.bookings') }}" class="flex flex-col items-center py-1.5 rounded-xl {{ request()->routeIs('influencer.bookings*') ? 'bg-[#181528] text-[#F47FA2]' : 'hover:text-[#181528]' }}">
                <i class="fa-solid fa-clipboard-list text-sm mb-0.5"></i><span>Orders</span>
            </a>
            <a href="{{ route('influencer.invoices') }}" class="flex flex-col items-center py-1.5 rounded-xl {{ request()->routeIs('influencer.invoices*') ? 'bg-[#181528] text-[#F47FA2]' : 'hover:text-[#181528]' }}">
                <i class="fa-solid fa-receipt text-sm mb-0.5"></i><span>Payouts</span>
            </a>
        </div>
    </div>
@elseif(auth()->check() && auth()->user()->role === 'brand')
    @php
        $unreadBrandMsgs = \App\Models\Message::whereHas('conversation', function($q) {
            $q->where('brand_user_id', Auth::id());
        })->where('sender_id', '!=', Auth::id())->whereNull('read_at')->count();
    @endphp
    <div class="fixed bottom-3 inset-x-3 bg-white/95 backdrop-blur-xl border-2 border-[#181528] z-40 md:hidden px-2 py-2 shadow-[4px_4px_0_#181528] rounded-2xl">
        <div class="grid grid-cols-5 text-center text-[10px] font-extrabold text-[#524B66]">
            <a href="{{ route('brand.dashboard') }}" class="flex flex-col items-center py-1.5 rounded-xl {{ request()->routeIs('brand.dashboard') ? 'bg-[#181528] text-[#E2F163]' : 'hover:text-[#181528]' }}">
                <i class="fa-solid fa-house text-sm mb-0.5"></i><span>Studio</span>
            </a>
            <a href="{{ route('brand.campaigns') }}" class="flex flex-col items-center py-1.5 rounded-xl {{ request()->routeIs('brand.campaigns*') ? 'bg-[#181528] text-[#E2F163]' : 'hover:text-[#181528]' }}">
                <i class="fa-solid fa-briefcase text-sm mb-0.5"></i><span>Jobs</span>
            </a>
            <a href="{{ route('influencers.public') }}" class="flex flex-col items-center py-1.5 rounded-xl {{ request()->routeIs('influencers.public*') ? 'bg-[#181528] text-[#E2F163]' : 'hover:text-[#181528]' }}">
                <i class="fa-solid fa-magnifying-glass text-sm mb-0.5"></i><span>Talent</span>
            </a>
            <a href="{{ route('brand.messages') }}" class="flex flex-col items-center py-1.5 rounded-xl relative {{ request()->routeIs('brand.messages*') || request()->routeIs('brand.chat*') ? 'bg-[#181528] text-[#E2F163]' : 'hover:text-[#181528]' }}">
                <i class="fa-solid fa-message text-sm mb-0.5"></i><span>Chat</span>
                @if($unreadBrandMsgs > 0)
                    <span class="absolute top-1 right-3 w-2.5 h-2.5 bg-[#FF3E14] rounded-full border border-[#181528]"></span>
                @endif
            </a>
            <a href="{{ route('brand.bookings') }}" class="flex flex-col items-center py-1.5 rounded-xl {{ request()->routeIs('brand.bookings*') || request()->routeIs('brand.invoices*') ? 'bg-[#181528] text-[#E2F163]' : 'hover:text-[#181528]' }}">
                <i class="fa-solid fa-clipboard-list text-sm mb-0.5"></i><span>Orders</span>
            </a>
        </div>
    </div>
@endif
