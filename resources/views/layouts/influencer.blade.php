<!DOCTYPE html>
<html lang="en" class="antialiased selection:bg-[#E2F163] selection:text-[#181528]">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Talent Studio | HypeMarket')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'Inter', 'sans-serif'],
                        display: ['"Bricolage Grotesque"', '"Plus Jakarta Sans"', 'sans-serif'],
                        mono: ['"Space Grotesk"', 'monospace'],
                    },
                    colors: {
                        canvas: { DEFAULT: '#FAF5EC', soft: '#F4ECE0', card: '#FFFFFF' },
                        ink: { DEFAULT: '#181528', muted: '#524B66', subtle: '#827B96' },
                        solar: { DEFAULT: '#E2F163', hover: '#D4E64A' },
                        vermilion: { DEFAULT: '#FF3E14' },
                        pinkpop: { DEFAULT: '#F47FA2', soft: '#FCE7EE' },
                        skyblue: { DEFAULT: '#7EC4FB' },
                        lilac: { DEFAULT: '#BDB0FC' },
                    }
                }
            }
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,700;12..96,800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        :root { --hm-bg:#FAF5EC; --hm-ink:#181528; --hm-line:#181528; --hm-lime:#E2F163; --hm-pink:#FF3E14; --hm-pinkpop:#F47FA2; --hm-muted:#524B66; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background:#FAF5EC; color:#181528; }
        [x-cloak] { display:none !important; }
        .noise-bg { background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.8' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.035'/%3E%3C/svg%3E"); }
        .hm-btn { border:2px solid #181528; box-shadow:3px 3px 0 #181528; transition:transform .15s ease, box-shadow .15s ease; }
        .hm-btn:hover { transform:translate(2px,2px); box-shadow:1px 1px 0 #181528; }
        .hm-btn:active { transform:translate(3px,3px); box-shadow:0 0 0 #181528; }
        .hm-card { background:#fff; border:2px solid #181528; box-shadow:4px 4px 0 #181528; border-radius:1.25rem; }
    </style>
    @stack('styles')
</head>
<body class="bg-[#FAF5EC] text-[#181528] min-h-screen flex relative overflow-x-hidden" x-data="{ mobileSidebar: false }">
    <div class="fixed inset-0 pointer-events-none z-0 noise-bg"></div>
    <div class="fixed -top-24 -left-24 w-[28rem] h-[28rem] rounded-full bg-[#F47FA2]/18 blur-[120px] pointer-events-none -z-10"></div>
    <div class="fixed top-1/3 -right-24 w-[24rem] h-[24rem] rounded-full bg-[#E2F163]/20 blur-[120px] pointer-events-none -z-10"></div>

    @include('components.toast-container', ['variant' => 'neo'])
    @include('components.command-palette', ['variant' => 'neo'])
    @include('components.mobile-bottom-nav')

    <div x-show="mobileSidebar" x-cloak class="relative z-[99999] md:hidden" role="dialog" aria-modal="true">
        <div x-show="mobileSidebar" x-transition.opacity @click="mobileSidebar = false" class="fixed inset-0 bg-[#181528]/50 backdrop-blur-sm"></div>
        <div class="fixed inset-0 flex">
            <div x-show="mobileSidebar" x-transition:enter="transition ease-out duration-250 transform" x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in duration-200 transform" x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full" class="relative mr-16 flex w-full max-w-xs flex-1 bg-[#FAF5EC] flex-col justify-between p-5 border-r-2 border-[#181528] shadow-[8px_0_0_#181528]">
                <div>
                    <div class="flex items-center justify-between mb-7">
                        <a href="{{ route('influencer.dashboard') }}" class="flex items-center gap-2.5">
                            <div class="w-10 h-10 rounded-full bg-[#F47FA2] border-2 border-[#181528] flex items-center justify-center font-display font-extrabold text-[#181528] shadow-[2px_2px_0_#181528]">H*</div>
                            <div><div class="font-display font-extrabold text-lg leading-none">Talent <span class="text-[#F47FA2]">Studio</span></div><div class="text-[10px] font-mono uppercase tracking-wider text-[#827B96] font-bold">HypeMarket</div></div>
                        </a>
                        <button type="button" @click="mobileSidebar = false" class="w-9 h-9 rounded-full bg-white border-2 border-[#181528] text-[#181528] hover:bg-[#FF3E14] hover:text-white transition shadow-[2px_2px_0_#181528]"><i class="fa-solid fa-xmark"></i></button>
                    </div>
                    <nav class="space-y-1.5 text-sm font-bold">
                        @php
                        $talentNav = [
                            ['route'=>'influencer.dashboard','label'=>'Dashboard','match'=>'influencer.dashboard'],
                            ['route'=>'influencer.portfolio','label'=>'Portfolio & Work','match'=>'influencer.portfolio*'],
                            ['route'=>'influencer.rates','label'=>'Gigs & Packages','match'=>'influencer.rates*|influencer.gigs*'],
                            ['route'=>'influencer.social','label'=>'Social Accounts','match'=>'influencer.social*'],
                            ['route'=>'influencer.campaigns','label'=>'Open Brand Jobs','match'=>'influencer.campaigns*'],
                            ['route'=>'influencer.applications','label'=>'My Applications','match'=>'influencer.applications*'],
                            ['route'=>'influencer.messages','label'=>'Messages & Offers','match'=>'influencer.messages*|influencer.chat*','badge'=>$unreadTalentMsgs??0,'badgeClass'=>'bg-[#FF3E14] text-white'],
                            ['route'=>'influencer.bookings','label'=>'Bookings & Orders','match'=>'influencer.bookings*'],
                            ['route'=>'influencer.invoices','label'=>'Invoices & Payouts','match'=>'influencer.invoices*'],
                            ['route'=>'influencer.notifications','label'=>'Notifications','match'=>'influencer.notifications*','badge'=>$unreadTalentNotifs??0,'badgeClass'=>'bg-[#E2F163] text-[#181528]'],
                            ['route'=>'influencer.verification','label'=>'Verification & KYC','match'=>'influencer.verification*'],
                        ];
                        @endphp
                        @foreach($talentNav as $item)
                        @php $active = collect(explode('|',$item['match']))->contains(fn($m)=>request()->routeIs($m)); @endphp
                        <a href="{{ route($item['route']) }}" @click="mobileSidebar = false" class="flex items-center justify-between px-4 py-3 rounded-xl border-2 transition {{ $active ? 'bg-[#181528] text-[#F47FA2] border-[#181528] shadow-[3px_3px_0_#F47FA2]' : 'bg-white/70 text-[#524B66] border-transparent hover:border-[#181528] hover:text-[#181528] hover:bg-white' }}">
                            <span class="flex items-center gap-2">@if(($item['route'] ?? '') === 'influencer.verification')<i class="fa-solid fa-shield-halved text-[11px]"></i>@endif{{ $item['label'] }}</span>
                            @if(($item['badge'] ?? 0) > 0)
                                <span class="px-2 py-0.5 text-[10px] font-black rounded-full border border-[#181528] {{ $item['badgeClass'] ?? 'bg-[#E2F163] text-[#181528]' }}">{{ $item['badge'] }}</span>
                            @endif
                        </a>
                        @endforeach
                    </nav>
                </div>
                <div class="pt-5 border-t-2 border-[#181528]/10">
                    <div class="flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <div class="font-extrabold text-sm text-[#181528] truncate">{{ auth()->user()->talentProfile->display_name ?? auth()->user()->name }}</div>
                            <div class="text-[10px] font-mono uppercase tracking-wider text-[#F47FA2] font-bold">Verified Talent</div>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="hm-btn px-3 py-2 rounded-full bg-white text-[#181528] text-xs font-black">Exit</button></form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <aside class="w-72 hidden md:flex flex-col justify-between p-5 flex-shrink-0 sticky top-0 h-screen overflow-y-auto border-r-2 border-[#181528] bg-[#FAF5EC]/95 backdrop-blur-xl z-30">
        <div>
            <a href="{{ route('influencer.dashboard') }}" class="flex items-center gap-3 mb-8 px-2">
                <div class="w-11 h-11 rounded-full bg-[#F47FA2] border-2 border-[#181528] flex items-center justify-center font-display font-extrabold text-[#181528] text-lg shadow-[3px_3px_0_#181528]">H*</div>
                <div>
                    <div class="font-display font-extrabold text-xl leading-none tracking-tight text-[#181528]">Talent <span class="text-[#F47FA2]">Studio</span></div>
                    <div class="text-[10px] font-mono uppercase tracking-[0.18em] text-[#827B96] font-bold mt-0.5">HypeMarket</div>
                </div>
            </a>
            <div class="px-2 mb-3 text-[10px] font-mono uppercase tracking-[0.2em] text-[#827B96] font-bold">Creator Workspace</div>
            <nav class="space-y-1.5 text-sm font-bold">
                @foreach($talentNav as $item)
                @php $active = collect(explode('|',$item['match']))->contains(fn($m)=>request()->routeIs($m)); @endphp
                <a href="{{ route($item['route']) }}" class="flex items-center justify-between px-4 py-3 rounded-xl border-2 transition-all duration-150 {{ $active ? 'bg-[#181528] text-[#F47FA2] border-[#181528] shadow-[3px_3px_0_#F47FA2]' : 'bg-transparent text-[#524B66] border-transparent hover:bg-white hover:border-[#181528] hover:text-[#181528] hover:shadow-[2px_2px_0_#181528]' }}">
                    <span class="flex items-center gap-2">@if(($item['route'] ?? '') === 'influencer.verification')<i class="fa-solid fa-shield-halved text-[11px]"></i>@endif{{ $item['label'] }}</span>
                    @if(($item['badge'] ?? 0) > 0)
                        <span class="px-2 py-0.5 text-[10px] font-black rounded-full border {{ $active ? 'bg-[#F47FA2] text-[#181528] border-[#F47FA2]' : 'border-[#181528] '.($item['badgeClass'] ?? 'bg-[#E2F163] text-[#181528]') }}">{{ $item['badge'] }}</span>
                    @endif
                </a>
                @endforeach
            </nav>
        </div>
        <div class="pt-5 border-t-2 border-[#181528]/10 px-1">
            <div class="hm-card p-4 bg-white">
                <div class="flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <div class="font-extrabold text-sm text-[#181528] truncate">{{ auth()->user()->talentProfile->display_name ?? auth()->user()->name }}</div>
                        <div class="text-[10px] font-mono uppercase tracking-wider text-[#F47FA2] font-bold mt-0.5">Verified Talent</div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="text-[#827B96] hover:text-[#FF3E14] font-bold text-xs">Exit</button></form>
                </div>
            </div>
        </div>
    </aside>

    <div class="flex-grow flex flex-col min-w-0 relative z-10">
        <header class="sticky top-0 z-30 px-4 sm:px-6 md:px-8 py-4">
            <div class="bg-white/85 backdrop-blur-2xl border-2 border-[#181528] rounded-2xl shadow-[4px_4px_0_#181528] px-4 sm:px-5 py-3 flex items-center justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button" @click="mobileSidebar = true" class="md:hidden w-10 h-10 rounded-full bg-[#FAF5EC] border-2 border-[#181528] text-[#181528] flex items-center justify-center shadow-[2px_2px_0_#181528]" title="Open navigation menu"><i class="fa-solid fa-bars"></i></button>
                    <div class="min-w-0">
                        <h2 class="text-sm sm:text-base font-display font-extrabold text-[#181528] truncate">Studio — {{ auth()->user()->talentProfile->display_name ?? auth()->user()->name }}</h2>
                        <div class="hidden sm:flex items-center gap-2 text-[10px] font-mono uppercase tracking-wider text-[#827B96] font-bold"><span class="w-1.5 h-1.5 rounded-full bg-[#F47FA2]"></span><span>Creator Workspace</span></div>
                    </div>
                </div>
                <div class="flex items-center gap-2 sm:gap-2.5" x-data="notificationDropdown('/influencer/notifications')">
                    <button type="button" @click="window.dispatchEvent(new KeyboardEvent('keydown', {'key':'k', 'ctrlKey':true}))" class="hidden lg:flex items-center gap-2 px-3 py-2 bg-[#FAF5EC] hover:bg-white text-[#524B66] rounded-full text-xs font-bold border-2 border-[#181528] shadow-[2px_2px_0_#181528] transition" title="Search anything (Ctrl+K)">
                        <i class="fa-solid fa-magnifying-glass text-[#827B96]"></i><span>Quick Search...</span><kbd class="px-1.5 py-0.5 bg-white text-[#181528] rounded text-[10px] font-mono font-bold border border-[#181528]/20">Ctrl+K</kbd>
                    </button>
                    <a href="{{ route('influencer.messages') }}" class="relative w-10 h-10 flex items-center justify-center rounded-full bg-white border-2 border-[#181528] text-[#181528] hover:bg-[#E2F163] transition shadow-[2px_2px_0_#181528]" title="Direct Messages">
                        <i class="fa-solid fa-message"></i>
                        @if(($unreadTalentMsgs ?? 0) > 0)<span class="absolute -top-1 -right-1 w-4 h-4 bg-[#FF3E14] text-white text-[9px] font-black rounded-full flex items-center justify-center border border-[#181528]">{{ $unreadTalentMsgs > 9 ? '9+' : $unreadTalentMsgs }}</span>@endif
                    </a>
                    <div class="relative" @click.outside="open = false">
                        <button type="button" @click="toggleDropdown()" class="relative w-10 h-10 flex items-center justify-center rounded-full bg-white border-2 border-[#181528] text-[#181528] hover:bg-[#E2F163] transition shadow-[2px_2px_0_#181528]" title="Notifications">
                            <i class="fa-solid fa-bell"></i>
                            <template x-if="count > 0"><span class="absolute -top-1 -right-1 min-w-4 h-4 px-1 bg-[#FF3E14] text-white text-[9px] font-black rounded-full flex items-center justify-center border border-[#181528]" x-text="count > 9 ? '9+' : count"></span></template>
                        </button>
                        <div x-show="open" x-cloak class="absolute right-0 mt-2 w-72 sm:w-96 bg-white border-2 border-[#181528] rounded-2xl shadow-[6px_6px_0_#181528] z-50 overflow-hidden">
                            <div class="p-4 border-b-2 border-[#181528]/10 flex items-center justify-between bg-[#FAF5EC]/70">
                                <div class="flex items-center gap-2"><span class="font-display font-extrabold text-sm text-[#181528]">Notifications</span><template x-if="count > 0"><span class="px-2 py-0.5 bg-[#E2F163] text-[#181528] text-[10px] font-black rounded-full border border-[#181528]" x-text="count + ' New'"></span></template></div>
                                <a href="{{ route('influencer.notifications') }}" class="text-[11px] font-black text-[#524B66] hover:text-[#181528]">View All</a>
                            </div>
                            <div class="max-h-72 overflow-y-auto divide-y divide-[#181528]/10">
                                <template x-for="item in list" :key="item.id">
                                    <a :href="item.action_url || '{{ route('influencer.notifications') }}'" class="p-3.5 block hover:bg-[#FAF5EC] transition" :class="!item.is_read ? 'bg-[#F47FA2]/10' : ''">
                                        <div class="flex items-start gap-3">
                                            <span class="w-2.5 h-2.5 mt-1.5 rounded-full flex-shrink-0 border border-[#181528]" :class="!item.is_read ? 'bg-[#FF3E14]' : 'bg-transparent'"></span>
                                            <div class="min-w-0"><p class="text-xs font-extrabold text-[#181528] truncate" x-text="item.title"></p><p class="text-[11px] text-[#524B66] mt-0.5 line-clamp-2 font-medium" x-text="item.body_short || item.body"></p><span class="text-[10px] text-[#827B96] font-bold block mt-1" x-text="item.time_ago"></span></div>
                                        </div>
                                    </a>
                                </template>
                                <template x-if="list.length === 0"><div class="p-8 text-center text-xs text-[#827B96] font-bold">No new notifications</div></template>
                            </div>
                        </div>
                    </div>
                    <a href="{{ route('influencer.campaigns') }}" class="hm-btn hidden sm:inline-flex items-center gap-1.5 px-4 py-2.5 rounded-full bg-[#181528] text-[#F47FA2] text-xs font-black"><span>Find Open Jobs</span></a>
                    <div class="relative pl-1 sm:pl-2 border-l-2 border-[#181528]/10" x-data="{ profileOpen: false }" @click.outside="profileOpen = false">
                        <button type="button" @click="profileOpen = !profileOpen" class="flex items-center gap-2 p-1 rounded-full hover:bg-[#FAF5EC] transition">
                            <div class="w-9 h-9 rounded-full bg-[#F47FA2] text-[#181528] border-2 border-[#181528] overflow-hidden flex items-center justify-center font-black text-xs shadow-[2px_2px_0_#181528]">
                                @if(auth()->user()->talentProfile && auth()->user()->talentProfile->profile_image)
                                    <img src="{{ auth()->user()->talentProfile->profile_image }}" class="w-full h-full object-cover">
                                @elseif(auth()->user()->avatar)
                                    <img src="{{ auth()->user()->avatar }}" class="w-full h-full object-cover">
                                @else
                                    <span>{{ strtoupper(substr(auth()->user()->talentProfile->display_name ?? auth()->user()->name, 0, 1)) }}</span>
                                @endif
                            </div>
                            <svg class="hidden sm:block w-3.5 h-3.5 text-[#524B66] transition-transform" :class="profileOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div x-show="profileOpen" x-cloak x-transition class="absolute right-0 mt-2 w-64 bg-white border-2 border-[#181528] rounded-2xl shadow-[6px_6px_0_#181528] z-50 overflow-hidden py-1.5 divide-y divide-[#181528]/10">
                            <div class="px-4 py-3 bg-[#FAF5EC]/70"><p class="text-xs font-extrabold text-[#181528] truncate">{{ auth()->user()->talentProfile->display_name ?? auth()->user()->name }}</p><p class="text-[11px] text-[#524B66] truncate font-medium mt-0.5">{{ auth()->user()->email }}</p>@if(auth()->user()->talentProfile && auth()->user()->talentProfile->username)<p class="text-[10px] text-[#F47FA2] font-bold mt-1 font-mono">{{ '@' . auth()->user()->talentProfile->username }}</p>@endif<div class="mt-2 inline-flex items-center px-2 py-0.5 bg-[#F47FA2]/20 text-[#181528] border border-[#181528] text-[10px] font-black rounded-md">Verified Talent</div></div>
                            <div class="py-1">
                                <a href="{{ route('influencer.profile') }}" @click="profileOpen = false" class="flex items-center gap-2.5 px-4 py-2.5 text-xs font-bold text-[#181528] hover:bg-[#FAF5EC]"><i class="fa-solid fa-user-gear text-[#827B96]"></i><span>Edit Profile & Availability</span></a>
                                @if(auth()->user()->talentProfile && auth()->user()->talentProfile->username)
                                    <a href="{{ route('influencers.public.show', auth()->user()->talentProfile->username) }}" target="_blank" @click="profileOpen = false" class="flex items-center gap-2.5 px-4 py-2.5 text-xs font-bold text-[#181528] hover:bg-[#FAF5EC]"><i class="fa-solid fa-arrow-up-right-from-square text-[#827B96]"></i><span>View Live Media Kit</span></a>
                                @endif
                            </div>
                            <div class="py-1"><form method="POST" action="{{ route('logout') }}" class="m-0">@csrf<button type="submit" class="w-full flex items-center gap-2.5 px-4 py-2.5 text-xs font-bold text-[#FF3E14] hover:bg-[#FF3E14]/10 text-left"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></button></form></div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <script>
        function notificationDropdown(endpoint) {
            return {
                open: false,
                count: {{ $unreadTalentNotifs ?? 0 }},
                list: [],
                init() {
                    if (window.location.pathname.includes('/notifications')) { if (typeof window.setNotificationDropdownOpen === 'function') window.setNotificationDropdownOpen(true); }
                    this.$watch('open', (val) => {
                        if (typeof window.setNotificationDropdownOpen === 'function') window.setNotificationDropdownOpen(val); else window.__isNotificationDropdownOpen = val;
                        if (val) this.list.forEach(n => { if (window.recordToastedId) window.recordToastedId(n.id); });
                    });
                    this.poll(true); setInterval(() => this.poll(false), 5000);
                },
                triggerToasts() {
                    if (window.location.pathname.includes('/notifications') || this.open || window.__isNotificationDropdownOpen) return;
                    let delay = 150;
                    this.list.forEach((n) => {
                        if (!n.is_read && !window.hasBeenToasted(n.id) && !window.isCurrentlyViewing(n)) {
                            window.recordToastedId(n.id);
                            setTimeout(() => { window.showToast({ id: n.id, title: n.title, body: n.body, action_url: n.action_url, conversation_id: n.conversation_id, is_read: n.is_read, type: n.type || 'message' }); }, delay);
                            delay += 350;
                        }
                    });
                },
                toggleDropdown() {
                    this.open = !this.open;
                    if (this.open) { this.list.forEach(n => { if (window.recordToastedId) window.recordToastedId(n.id); }); if (typeof window.setNotificationDropdownOpen === 'function') window.setNotificationDropdownOpen(true); }
                    else { if (typeof window.setNotificationDropdownOpen === 'function') window.setNotificationDropdownOpen(false); }
                },
                async poll(isInitial = false) {
                    try {
                        const res = await fetch(endpoint + '/unread-count');
                        if (res.ok) {
                            const data = await res.json(); this.count = data.count; this.list = data.notifications || [];
                            if (isInitial) { this.list.forEach(n => { if (window.recordToastedId) window.recordToastedId(n.id); }); return; }
                            if (window.location.pathname.includes('/notifications') || this.open || window.__isNotificationDropdownOpen) { this.list.forEach(n => { if (window.recordToastedId) window.recordToastedId(n.id); }); }
                            else { this.triggerToasts(); }
                        }
                    } catch (e) {}
                }
            };
        }
        </script>

        <main class="p-4 sm:p-6 md:p-8 pb-24 md:pb-10 flex-grow max-w-7xl w-full mx-auto">
            @yield('content')
        </main>
    </div>

    <script>
        function initFontAwesomeIcons() {
            const iconMap = {
                'instagram':'fa-brands fa-instagram','youtube':'fa-brands fa-youtube','tiktok':'fa-brands fa-tiktok','twitter':'fa-brands fa-x-twitter','facebook':'fa-brands fa-facebook','linkedin':'fa-brands fa-linkedin','whatsapp':'fa-brands fa-whatsapp','google':'fa-brands fa-google',
                'sparkles':'fa-solid fa-wand-magic-sparkles','sparkle':'fa-solid fa-wand-magic-sparkles','shield-check':'fa-solid fa-shield-halved','shield-alert':'fa-solid fa-shield-halved','shield':'fa-solid fa-shield-halved','check':'fa-solid fa-check','check-check':'fa-solid fa-check-double','check-circle':'fa-solid fa-circle-check',
                'alert-triangle':'fa-solid fa-triangle-exclamation','alert-circle':'fa-solid fa-circle-exclamation','clock':'fa-solid fa-clock','user':'fa-solid fa-user','user-cog':'fa-solid fa-user-gear','users':'fa-solid fa-users','lock':'fa-solid fa-lock','key-round':'fa-solid fa-key','key':'fa-solid fa-key',
                'message-circle':'fa-solid fa-message','messages-square':'fa-solid fa-comments','search':'fa-solid fa-magnifying-glass','external-link':'fa-solid fa-arrow-up-right-from-square','calendar':'fa-solid fa-calendar-days','credit-card':'fa-solid fa-credit-card','dollar-sign':'fa-solid fa-dollar-sign','image':'fa-solid fa-image','camera':'fa-solid fa-camera','film':'fa-solid fa-film','video':'fa-solid fa-video','play':'fa-solid fa-play','upload-cloud':'fa-solid fa-cloud-arrow-up','upload':'fa-solid fa-upload','trash-2':'fa-solid fa-trash-can','trash':'fa-solid fa-trash-can','edit':'fa-solid fa-pen-to-square','edit-3':'fa-solid fa-pen-to-square','settings':'fa-solid fa-gear','log-out':'fa-solid fa-right-from-bracket','arrow-right':'fa-solid fa-arrow-right','arrow-left':'fa-solid fa-arrow-left','eye':'fa-solid fa-eye','heart':'fa-solid fa-heart','share-2':'fa-solid fa-share-nodes','share':'fa-solid fa-share-nodes','bookmark':'fa-solid fa-bookmark','zap':'fa-solid fa-bolt','plus':'fa-solid fa-plus','refresh-cw':'fa-solid fa-rotate','building-2':'fa-solid fa-building','briefcase':'fa-solid fa-briefcase','badge-check':'fa-solid fa-certificate','file-badge-2':'fa-solid fa-file-shield','file-check':'fa-solid fa-file-circle-check','file-text':'fa-solid fa-file-lines','globe':'fa-solid fa-globe','car':'fa-solid fa-car','check-square':'fa-solid fa-square-check','send':'fa-solid fa-paper-plane','bell':'fa-solid fa-bell','phone':'fa-solid fa-phone','smartphone':'fa-solid fa-mobile-screen','star':'fa-solid fa-star','x':'fa-solid fa-xmark','menu':'fa-solid fa-bars','chevron-down':'fa-solid fa-chevron-down','chevron-up':'fa-solid fa-chevron-up','chevron-right':'fa-solid fa-chevron-right','chevron-left':'fa-solid fa-chevron-left','trending-up':'fa-solid fa-arrow-trend-up','activity':'fa-solid fa-chart-line','bar-chart-2':'fa-solid fa-chart-simple','pie-chart':'fa-solid fa-chart-pie','award':'fa-solid fa-award','map-pin':'fa-solid fa-location-dot','clipboard-list':'fa-solid fa-clipboard-list','receipt':'fa-solid fa-receipt','megaphone':'fa-solid fa-bullhorn','tag':'fa-solid fa-tag','layout-dashboard':'fa-solid fa-table-columns'
            };
            document.querySelectorAll('[data-lucide]').forEach(el => { const icon = el.getAttribute('data-lucide'); el.className = `${el.className} ${iconMap[icon] || `fa-solid fa-${icon}`}`.trim(); el.removeAttribute('data-lucide'); });
        }
        document.addEventListener('DOMContentLoaded', initFontAwesomeIcons);
        document.addEventListener('alpine:initialized', initFontAwesomeIcons);
        setInterval(initFontAwesomeIcons, 600);
    </script>
    @stack('scripts')
</body>
</html>
