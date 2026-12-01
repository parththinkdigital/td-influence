@extends('layouts.app')

@section('title', 'Brand Client Sign In | HypeMarket')

@section('content')
    <div class="min-h-[85vh] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="w-full max-w-md space-y-6">
            <div class="bg-white border-2 border-[#181528] rounded-3xl shadow-[6px_6px_0_#181528] p-6 sm:p-8 space-y-6">
                <div class="flex flex-col space-y-3 text-center">
                    <div class="w-12 h-12 rounded-full bg-[#7EC4FB] text-[#181528] font-black flex items-center justify-center mx-auto border-2 border-[#181528] shadow-[2px_2px_0_#181528]">
                        <i data-lucide="building-2" class="w-5 h-5"></i>
                    </div>
                    <h1 class="text-3xl font-display font-extrabold tracking-tight text-[#181528]">Brand Studio Sign In</h1>
                    <p class="text-sm text-[#524B66] font-medium">
                        Access campaign briefs, review creator pitches & manage milestone escrow contracts.
                    </p>
                </div>

                @if($errors->any())
                    <div class="rounded-2xl border-2 border-[#FF3E14]/30 bg-[#FF3E14]/10 p-3 text-xs text-[#181528] font-semibold space-y-1">
                        @foreach($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('brand.login') }}" class="space-y-4">
                    @csrf
                    <div class="space-y-1.5">
                        <label class="text-[10px] font-mono font-bold uppercase tracking-[0.16em] text-[#827B96]">Issued Brand Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" required placeholder="company@brand.com"
                               class="flex h-11 w-full rounded-xl border-2 border-[#181528]/20 bg-[#FAF5EC] px-4 py-2 text-sm font-medium text-[#181528] placeholder:text-[#827B96] focus:outline-none focus:border-[#181528] focus:ring-0">
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-[10px] font-mono font-bold uppercase tracking-[0.16em] text-[#827B96]">Password</label>
                        <input type="password" name="password" required placeholder="••••••••"
                               class="flex h-11 w-full rounded-xl border-2 border-[#181528]/20 bg-[#FAF5EC] px-4 py-2 text-sm font-medium text-[#181528] placeholder:text-[#827B96] focus:outline-none focus:border-[#181528] focus:ring-0">
                    </div>

                    <label class="flex items-center gap-2 cursor-pointer text-xs font-bold text-[#524B66] pt-1">
                        <input type="checkbox" name="remember" class="rounded border-[#181528]/30 text-[#181528] focus:ring-[#E2F163]">
                        <span>Remember company</span>
                    </label>

                    <button type="submit" class="hm-btn w-full inline-flex items-center justify-center rounded-full bg-[#181528] text-[#E2F163] text-sm font-black h-11 px-4">
                        Sign In to Brand Studio
                    </button>
                </form>

                <div class="pt-4 border-t-2 border-[#181528]/10 text-center text-xs text-[#524B66] space-y-1.5 font-medium">
                    <p>Are you an Influencer, Model or UGC Creator?</p>
                    <a href="{{ route('login') }}" class="font-black text-[#F47FA2] hover:underline inline-block">
                        Switch to Talent Sign In &rarr;
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
