<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aid</title>
    <!-- Tailwind + Font Awesome -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body class="bg-gray-100 flex justify-center p-5">
    <div class="w-full max-w-2xl">
        <!-- Header -->
        <div class="flex items-center justify-between mb-5">
            <h2 class="text-2xl font-bold text-gray-800">Victim Post</h2>
        </div>

        @foreach ($public_posts as $post)
            @php
                $images = $post->documents ?? [];
                $totalImages = count($images);
                // Dummy counts – replace with actual data if available
                $likesCount = $post->likes_count ?? rand(5, 100);
                $commentsCount = $post->comments_count ?? rand(0, 20);
            @endphp

            <div class="bg-white rounded-xl shadow-md hover:shadow-lg transition p-4 mb-5">
                <!-- Header -->
                <div class="flex items-center mb-3">
                <div class="w-12 h-12 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold text-xl mr-3 uppercase">
                    {{ substr($post->fullname, 0, 2) }}
                </div>
                {{-- class="flex-1" --}}
                <div>
                    <div class="font-semibold text-gray-900 flex">{{ $post->fullname }}</div>
                    <i class="fa-solid fa-pen-to-square flex justify-end"></i>

                        <div class="text-xs text-gray-500">
                            {{ $post->created_at }} <i class="fas fa-globe ml-1 text-[10px]"></i>
                        </div>
                    </div>
                </div>

                <!-- Content -->
                <div class="text-base text-gray-900 mb-3">
                    {{ $post->description }}
                </div>

                <!-- Image Grid (clickable) -->
                @if($totalImages > 0)
                    <a href="{{ route('posts.show', $post->id) }}" class="block">
                        <div class="rounded-lg overflow-hidden">
                            @if($totalImages == 1)
                                <div class="aspect-square bg-cover bg-center" style="background-image: url('{{ asset('storage/'.$images[0]) }}');"></div>

                            @elseif($totalImages == 2)
                                <div class="grid grid-cols-2 gap-0.5">
                                    @foreach($images as $img)
                                        <div class="aspect-square bg-cover bg-center" style="background-image: url('{{ asset('storage/'.$img) }}');"></div>
                                    @endforeach
                                </div>

                            @elseif($totalImages == 3)
                                <div class="grid grid-cols-2 gap-0.5">
                                    <div class="aspect-square bg-cover bg-center row-span-2" style="background-image: url('{{ asset('storage/'.$images[0]) }}');"></div>
                                    <div class="aspect-square bg-cover bg-center" style="background-image: url('{{ asset('storage/'.$images[1]) }}');"></div>
                                    <div class="aspect-square bg-cover bg-center" style="background-image: url('{{ asset('storage/'.$images[2]) }}');"></div>
                                </div>

                            @else
                                @php
                                    // Show first 4 images; if total > 4, overlay on the 4th
                                    $display = array_slice($images, 0, 4);
                                    $extra = $totalImages - 3; // images beyond the first three
                                @endphp
                                <div class="grid grid-cols-2 gap-0.5">
                                    @foreach($display as $idx => $img)
                                        <div class="aspect-square bg-cover bg-center relative" style="background-image: url('{{ asset('storage/'.$img) }}');">
                                            @if($idx == 3 && $extra > 1)
                                                <div class="absolute inset-0 bg-black/50 flex items-center justify-center text-white text-2xl font-bold">+{{ $extra }}</div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </a>
                @endif

                <!-- Like & Comment Stats (row) -->
                <div class="flex items-center justify-between text-sm text-gray-500 py-2 border-b border-gray-200">
                    <div class="flex items-center gap-4">
                        <span><i class="fas fa-heart text-red-500 mr-1"></i> {{ $likesCount }}</span>
                        <span><i class="fas fa-comment text-blue-500 mr-1"></i> {{ $commentsCount }}</span>
                    </div>
                    <!-- optional: share / etc -->
                </div>

                <!-- Like & Comment Buttons -->
                <div class="flex gap-2 py-2">
                    <button class="flex-1 flex items-center justify-center gap-2 py-2 rounded-lg hover:bg-gray-100 transition text-gray-700 font-medium">
                        <i class="far fa-heart text-xl"></i> Like
                    </button>
                    <button class="flex-1 flex items-center justify-center gap-2 py-2 rounded-lg hover:bg-gray-100 transition text-gray-700 font-medium">
                        <i class="far fa-comment text-xl"></i> Comment
                    </button>
                </div>


            </div>
        @endforeach
    </div>
</body>
</html>
