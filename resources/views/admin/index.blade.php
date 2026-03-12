
<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Role') }}
            </h2>
        </div>
    </x-slot>

<body>
    <div class="feed-container">
        <!-- Page header -->
        <div>
            <h2 class="flex justify-center items-center text-lg font-bold text-4xl">Victim Post</h2>
            {{-- <span style="background: #fff; padding: 6px 12px; border-radius: 30px; font-size: 14px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                <i class="fas fa-shield-alt" style="color: #1877f2;"></i> Admin view
            </span> --}}
        </div>
        @foreach ($posts as $post)
            <div class="post">
                <div class="post-header">
                    <div class="avatar" style="background-color: #3498db; color: white; font-size: 20px;">AL</div>
                    <div class="author-info">
                        <span class="author-name">{{ $post->fullname }}</span>
                        <div class="post-time">{{ $post->created_at }} <i class="fas fa-globe"></i></div>
                    </div>
                </div>
                <div class="post-content">
                    {{ $post->descripition }}
                </div>
                @foreach ($post->documents as $document)
                    <img src="{{ asset('storage/' . $document) }}" alt="Upload Images" class="post-image">
                @endforeach
                <!-- Admin Actions -->
                <div class="post-actions">
                    <form method="POST" action="{{ route('admin.approve', $post) }}">
                        @csrf
                        <input hidden name="status" value="approved">
                        <button
                            class="flex-1 flex items-center justify-center gap-2 py-2 rounded-lg font-semibold bg-green-100 text-green-800 hover:bg-green-200 transition">
                            <i class="fas fa-check-circle"></i>Approve </button>
                    </form>
                    <form method="POST" action="{{ route('admin.approve', $post) }}">
                        @csrf
                        <input hidden name="status" value="declined">
                        <button
                            class="flex-1 flex items-center justify-center gap-2 py-2 rounded-lg font-semibold bg-green-100 text-green-800 hover:bg-green-200 transition">
                            <i class="fas fa-check-circle"></i> Decline
                        </button>
                    </form>
                </div>


            </div>
        @endforeach

        {{-- <!-- Simple note -->
        <hr>
        <p style="text-align: center; color: #65676b; font-size: 13px; padding: 20px 0;">
            <i class="fas fa-mouse-pointer"></i> Buttons are static – demo only
        </p> --}}
    </div>
</body>
</x-app-layout>

</html>
