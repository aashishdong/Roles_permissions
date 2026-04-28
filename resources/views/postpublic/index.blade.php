<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Victim Posts</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: -apple-system, 'Segoe UI', Roboto, sans-serif; }
        .fb-btn { transition: background 0.15s; }
        .fb-btn:hover { background-color: #f0f2f5; }
        .grid-3 img:first-child { grid-row: span 2; }
    </style>
</head>
<body class="bg-[#f0f2f5] flex justify-center py-5 px-4">
<div class="w-full max-w-[600px] space-y-3">

    @forelse ($public_posts as $post)
        @php
            $images = $post->documents ?? [];
            $total  = count($images);
            $commentsCount = $post->comments_count ?? 0;
        @endphp

        <div class="bg-white rounded-xl overflow-hidden border border-gray-200">

            {{-- Post header --}}
            <div class="flex items-center gap-2.5 px-4 pt-3 pb-2">
                <div class="w-10 h-10 rounded-full bg-blue-500 text-white flex items-center justify-center text-sm font-semibold flex-shrink-0 uppercase">
                    {{ substr($post->fullname, 0, 2) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="font-semibold text-[15px] text-gray-900 leading-tight">{{ $post->fullname }}</p>
                    <p class="text-xs text-gray-500 flex items-center gap-1 mt-0.5">
                        {{ $post->created_at->diffForHumans() }}
                        <svg class="w-3 h-3" viewBox="0 0 14 14" fill="none">
                            <circle cx="7" cy="7" r="6" stroke="currentColor" stroke-width="1.2"/>
                            <ellipse cx="7" cy="7" rx="2.5" ry="6" stroke="currentColor" stroke-width="1.2"/>
                            <line x1="1" y1="7" x2="13" y2="7" stroke="currentColor" stroke-width="1.2"/>
                        </svg>
                    </p>
                </div>
                <button class="w-9 h-9 flex items-center justify-center rounded-full hover:bg-gray-100 text-gray-500">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <circle cx="4" cy="10" r="1.5"/><circle cx="10" cy="10" r="1.5"/><circle cx="16" cy="10" r="1.5"/>
                    </svg>
                </button>
            </div>

            {{-- Content --}}
            <div class="px-4 pb-2 text-[15px] text-gray-900 leading-snug">
                {{ $post->description }}
            </div>

            {{-- Image grid --}}
            @if($total > 0)
                <a href="{{ route('posts.show', $post->id) }}" class="block mt-1">
                    @if($total === 1)
                        <img src="{{ asset('storage/'.$images[0]) }}" alt="Evidence" class="w-full max-h-[500px] object-cover">

                    @elseif($total === 2)
                        <div class="grid grid-cols-2 gap-0.5">
                            @foreach($images as $img)
                                <img src="{{ asset('storage/'.$img) }}" alt="Evidence" class="w-full aspect-square object-cover">
                            @endforeach
                        </div>

                    @elseif($total === 3)
                        <div class="grid grid-cols-2 gap-0.5 grid-3">
                            @foreach($images as $img)
                                <img src="{{ asset('storage/'.$img) }}" alt="Evidence" class="w-full h-full aspect-square object-cover">
                            @endforeach
                        </div>

                    @else
                        @php $extra = $total - 3; @endphp
                        <div class="grid grid-cols-2 gap-0.5">
                            @foreach(array_slice($images, 0, 4) as $idx => $img)
                                <div class="relative aspect-square">
                                    <img src="{{ asset('storage/'.$img) }}" alt="Evidence" class="w-full h-full object-cover">
                                    @if($idx === 3 && $extra > 1)
                                        <div class="absolute inset-0 bg-black/45 flex items-center justify-center text-white text-2xl font-semibold">
                                            +{{ $extra }}
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif
                </a>
            @endif

            {{-- Stats row --}}
            <div class="flex items-center justify-between px-4 py-2 text-sm text-gray-500 border-b border-gray-100">
                <span class="flex items-center gap-1.5">
                    <span class="w-[18px] h-[18px] rounded-full bg-blue-500 flex items-center justify-center">
                        <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 12 12">
                            <polyline points="2,6.5 5,9.5 10,3.5"/>
                        </svg>
                    </span>
                    {{ $post->supports_count ?? 0 }} supports
                </span>
                <span>{{ $commentsCount }} comments</span>
            </div>

            {{-- Action buttons (no Like) --}}
            <div class="flex divide-x divide-gray-100">
                <a href="{{ route('postpublic.show', $post->id) }}"
                   class="fb-btn flex-1 flex items-center justify-center gap-2 py-2.5 text-sm font-semibold text-gray-600 rounded-none">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 20 20">
                        <path d="M2 10.5C2 10.5 5 4 10 4s8 6.5 8 6.5S15 17 10 17 2 10.5 2 10.5z"/>
                        <circle cx="10" cy="10.5" r="2.5"/>
                    </svg>
                    View
                </a>
                <a href="{{ route('posts.show', $post->id) }}#comments"
                   class="fb-btn flex-1 flex items-center justify-center gap-2 py-2.5 text-sm font-semibold text-gray-600 rounded-none">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 20 20">
                        <path d="M18 13.5a2 2 0 01-2 2H6l-4 3V5a2 2 0 012-2h12a2 2 0 012 2v8.5z"/>
                    </svg>
                    Comment
                </a>
                <button class="fb-btn flex-1 flex items-center justify-center gap-2 py-2.5 text-sm font-semibold text-gray-600 rounded-none">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 20 20">
                        <path d="M15 8l-5-5-5 5M10 3v12M3 17h14"/>
                    </svg>
                    Share
                </button>
            </div>

        </div>
    @empty
        <div class="bg-white rounded-xl p-10 text-center text-gray-400 text-sm">
            No posts yet.
        </div>
    @endforelse

</div>
</body>
</html>
