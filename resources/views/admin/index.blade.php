<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Reports &amp; Victim Posts</h2>
            <span class="text-xs font-medium bg-blue-100 text-blue-700 px-3 py-1 rounded-full">Admin review</span>
        </div>
    </x-slot>

    <div class="max-w-2xl mx-auto py-8 px-4 space-y-4">

        @forelse ($posts as $post)
            <div class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden">

                {{-- Header --}}
                <div class="flex items-center gap-3 px-5 pt-4 pb-2">
                    <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-800 flex items-center justify-center text-sm font-semibold flex-shrink-0">
                        {{ strtoupper(substr($post->fullname, 0, 2)) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="font-medium text-gray-900 text-sm truncate">{{ $post->fullname }}</p>
                        <p class="text-xs text-gray-400 mt-0.5 flex items-center gap-1">
                            {{ $post->created_at->diffForHumans() }}
                            <svg class="w-3 h-3" viewBox="0 0 16 16" fill="none">
                                <circle cx="8" cy="8" r="6.5" stroke="currentColor" stroke-width="1.25"/>
                                <ellipse cx="8" cy="8" rx="2.5" ry="6.5" stroke="currentColor" stroke-width="1.25"/>
                                <line x1="1.5" y1="8" x2="14.5" y2="8" stroke="currentColor" stroke-width="1.25"/>
                            </svg>
                        </p>
                    </div>
                    <span class="text-xs font-medium bg-amber-100 text-amber-700 px-3 py-1 rounded-full whitespace-nowrap">
                        @if($post->status === 'pending') Pending
                        @elseif($post->status === 'approved') Approved
                        @else Declined
                        @endif
                    </span>
                </div>

                {{-- Tags (optional, if your model has them) --}}
                {{-- <div class="px-5 pb-1 flex gap-2">
                    <span class="text-xs bg-gray-100 text-gray-500 px-2.5 py-0.5 rounded-full border border-gray-200">Tag</span>
                </div> --}}

                {{-- Content --}}
                <div class="px-5 pb-3 text-sm text-gray-700 leading-relaxed">
                    {{ $post->descripition }}
                </div>

                {{-- Images --}}
                    <div class="grid grid-cols-2 gap-1.5 px-5 pb-3">
                        @foreach ($post->documents as $document)
                            <img
                                src="{{ asset('storage/' . $document) }}"
                                alt="Evidence"
                                class="w-full h-32 object-cover rounded-lg border border-gray-100"
                            >
                        @endforeach
                    </div>

                {{-- Divider --}}
                <div class="h-px bg-gray-100 mx-5"></div>

                {{-- Actions --}}
                <div class="flex gap-2 px-5 py-3">
                    <form method="POST" action="{{ route('admin.approve', $post) }}" class="flex-1">
                        @csrf
                        <input type="hidden" name="status" value="approved">
                        <button type="submit"
                            class="w-full flex items-center justify-center gap-2 py-2 px-4 rounded-xl text-sm font-medium bg-green-50 text-green-800 hover:bg-green-100 active:scale-95 transition">
                            <svg class="w-4 h-4" viewBox="0 0 16 16" fill="none">
                                <circle cx="8" cy="8" r="7" stroke="currentColor" stroke-width="1.5"/>
                                <polyline points="5,8.5 7,10.5 11,6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            Approve
                        </button>
                    </form>

                    <form method="POST" action="{{ route('admin.approve', $post) }}" class="flex-1">
                        @csrf
                        <input type="hidden" name="status" value="declined">
                        <button type="submit"
                            class="w-full flex items-center justify-center gap-2 py-2 px-4 rounded-xl text-sm font-medium bg-red-50 text-red-800 hover:bg-red-100 active:scale-95 transition">
                            <svg class="w-4 h-4" viewBox="0 0 16 16" fill="none">
                                <circle cx="8" cy="8" r="7" stroke="currentColor" stroke-width="1.5"/>
                                <line x1="5.5" y1="5.5" x2="10.5" y2="10.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                <line x1="10.5" y1="5.5" x2="5.5" y2="10.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                            </svg>
                            Decline
                        </button>
                    </form>
                </div>

            </div>
        @empty
            <div class="text-center py-16 text-gray-400 text-sm">
                No posts pending review.
            </div>
        @endforelse

    </div>
</x-app-layout>
