@extends('layouts.brand')

@section('title', 'Review Submissions | Brand')

@section('content')
    <div class="space-y-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-display font-extrabold text-[#181528]">Content Deliverables Review</h1>
                <p class="text-[#524B66] text-sm mt-1">Campaign: <strong class="text-[#181528]">{{ $collaboration->campaign->name }}</strong> &bull; Creator: <strong class="text-[#FF3E14]">@ {{ $collaboration->influencerProfile->username }}</strong></p>
            </div>
            <a href="{{ route('brand.collaborations') }}" class="px-4 py-2 bg-linen hover:bg-warmgray text-[#181528] text-xs font-semibold rounded-xl border border-warmgray">
                &larr; Back to Collaborations
            </a>
        </div>

        <div class="hm-card bg-white p-6">
            <h3 class="text-lg font-bold text-[#181528] mb-4">Submitted Content Items ({{ $collaboration->contentSubmissions->count() }})</h3>

            <div class="space-y-5">
                @forelse($collaboration->contentSubmissions as $sub)
                    <div class="bg-[#FAF5EC] border-2 border-[#181528]/15 p-5 rounded-2xl space-y-3">
                        <div class="flex items-center justify-between">
                            <div>
                                <span class="text-xs font-bold text-[#524B66] uppercase block">Deliverable</span>
                                <span class="font-bold text-[#181528] text-base">{{ $sub->deliverable->name ?? 'General Deliverable' }}</span>
                            </div>
                            <div>
                                @if($sub->status === 'approved')
                                    <span class="px-3 py-1 bg-[#10B981]/15 text-[#065F46] border border-[#181528]/15 rounded-full text-xs font-bold">Approved</span>
                                @elseif($sub->status === 'changes_requested')
                                    <span class="px-3 py-1 bg-sand/30 text-[#181528] border border-sand/50 rounded-full text-xs font-bold">Changes Requested</span>
                                @else
                                    <span class="px-3 py-1 bg-linen text-[#524B66] rounded-full text-xs font-bold">Pending Review</span>
                                @endif
                            </div>
                        </div>

                        <div class="bg-white p-4 rounded-xl text-xs space-y-1.5 border-2 border-[#181528]/10">
                            <div><span class="text-[#524B66]">Live Content Link:</span> <a href="{{ $sub->content_url }}" target="_blank" class="text-[#FF3E14] font-bold hover:underline break-all">{{ $sub->content_url }} &rarr;</a></div>
                            @if($sub->caption)
                                <div><span class="text-[#524B66]">Caption:</span> <span class="text-[#181528]">{{ $sub->caption }}</span></div>
                            @endif
                            @if($sub->notes)
                                <div><span class="text-[#524B66]">Creator Notes:</span> <span class="text-[#524B66] italic">{{ $sub->notes }}</span></div>
                            @endif
                        </div>

                        <!-- Brand Review Action Form -->
                        <form method="POST" action="{{ route('brand.submissions.status', $sub->id) }}" class="bg-white p-4 rounded-xl border-2 border-[#181528]/10 space-y-3">
                            @csrf
                            <div>
                                <label class="block text-xs font-bold text-[#181528] mb-1">Feedback / Modification Notes</label>
                                <input type="text" name="admin_notes" value="{{ $sub->admin_notes }}" placeholder="Enter instructions or approval feedback..." class="w-full bg-white border-2 border-[#181528] rounded-lg px-3 py-2 text-[#181528] text-xs focus:outline-none focus:border-[#FF3E14] focus:ring-1 focus:ring-[#FF3E14]">
                            </div>

                            <div class="flex items-center space-x-2">
                                <button type="submit" name="status" value="approved" class="hm-btn px-4 py-2 bg-[#10B981] text-white text-xs font-black rounded-full transition inline-flex items-center gap-1">
                                    <i data-lucide="check" class="w-3.5 h-3.5"></i> Approve Content
                                </button>
                                <button type="submit" name="status" value="changes_requested" class="px-4 py-2 bg-linen text-[#181528] border border-warmgray text-xs font-semibold rounded-lg hover:bg-warmgray transition inline-flex items-center gap-1">
                                    <i data-lucide="edit-3" class="w-3.5 h-3.5"></i> Request Revision
                                </button>
                            </div>
                        </form>
                    </div>
                @empty
                    <p class="text-[#524B66] text-sm py-4">No content items submitted by creator yet.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
