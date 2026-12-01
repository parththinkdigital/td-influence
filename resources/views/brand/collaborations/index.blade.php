@extends('layouts.brand')

@section('title', 'Collaborations & Submissions | Brand')

@section('content')
    <div class="space-y-8">
        <div>
            <h1 class="text-3xl font-display font-extrabold text-[#181528]">Active Collaborations & Submissions</h1>
            <p class="text-[#524B66] text-sm mt-1">Review content deliverable links submitted by creators.</p>
        </div>

        <div class="hm-card bg-white p-6">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-[#181528]">
                    <thead class="bg-linen text-[#524B66] text-xs uppercase font-semibold">
                        <tr>
                            <th class="p-4 rounded-l-xl">Campaign Title</th>
                            <th class="p-4">Creator</th>
                            <th class="p-4">Submissions</th>
                            <th class="p-4">Status</th>
                            <th class="p-4 rounded-r-xl text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#181528]/10">
                        @forelse($collaborations as $collab)
                            <tr>
                                <td class="p-4 font-bold text-[#181528]">{{ $collab->campaign->name ?? 'N/A' }}</td>
                                <td class="p-4 text-[#FF3E14] font-semibold">@ {{ $collab->influencerProfile->username ?? 'Creator' }}</td>
                                <td class="p-4 font-bold text-[#181528]">{{ $collab->contentSubmissions->count() }} Deliverable Links</td>
                                <td class="p-4">
                                    <span class="px-2.5 py-1 bg-[#10B981]/15 text-[#065F46] border border-[#181528]/15 rounded-full text-xs font-bold">
                                        {{ ucfirst($collab->status) }}
                                    </span>
                                </td>
                                <td class="p-4 text-right">
                                    <a href="{{ route('brand.collaborations.show', $collab->id) }}" class="hm-btn inline-flex px-4 py-2 bg-[#181528] text-[#E2F163] text-xs font-black rounded-full transition">
                                        Review Submissions &rarr;
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-8 text-center text-[#524B66]">No active collaborations. Select a creator from campaign applicants to start a collaboration.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
