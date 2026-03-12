<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aid Request Form</title>
    <!-- Tailwind + Font Awesome -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100 flex items-center justify-center min-h-screen p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg p-8 transition-all hover:shadow-3xl">
        <!-- Header with icon -->
        <div class="flex items-center gap-3 mb-8">
            <div class="p-3 bg-indigo-100 rounded-full">
                <i class="fas fa-hand-holding-heart text-indigo-600 text-2xl"></i>
            </div>
            <h2 class="text-3xl font-bold text-gray-800">Fill the Form</h2>
        </div>

        <form action="{{ route('posts.store') }}" method="post" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <!-- Full Name -->
            <div>
                <label for="fullname" class="flex items-center gap-2 text-sm font-medium text-gray-700 mb-1">
                    <i class="fas fa-user-circle text-gray-400"></i> Full Name <span class="text-red-500">*</span>
                </label>
                <input type="text" id="fullname" name="fullname" placeholder="e.g. Aashish Dong" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400 outline-none transition">
            </div>

            <!-- Address -->
            <div>
                <label for="address" class="flex items-center gap-2 text-sm font-medium text-gray-700 mb-1">
                    <i class="fas fa-map-marker-alt text-gray-400"></i> Address <span class="text-red-500">*</span>
                </label>
                <input type="text" id="address" name="address" placeholder="Street, city, etc." required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400 outline-none transition">
            </div>

            <!-- Phone Number -->
            <div>
                <label for="number" class="flex items-center gap-2 text-sm font-medium text-gray-700 mb-1">
                    <i class="fas fa-phone-alt text-gray-400"></i> Phone Number <span class="text-red-500">*</span>
                </label>
                <input type="tel" id="number" name="number" placeholder="9702787416" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400 outline-none transition">
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="flex items-center gap-2 text-sm font-medium text-gray-700 mb-1">
                    <i class="fas fa-envelope text-gray-400"></i> Email <span class="text-red-500">*</span>
                </label>
                <input type="email" id="email" name="email" placeholder="you@example.com" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400 outline-none transition">
            </div>

            <!-- Description -->
            <div>
                <label for="description" class="flex items-center gap-2 text-sm font-medium text-gray-700 mb-1">
                    <i class="fas fa-pencil-alt text-gray-400"></i> Description <span class="text-red-500">*</span>
                </label>
                <textarea id="description" name="description" rows="4" placeholder="Why do you need this aid?" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400 outline-none transition resize-none"></textarea>
            </div>

            <!-- Documents (Multiple) -->
            <div>
                <label for="documents" class="flex items-center gap-2 text-sm font-medium text-gray-700 mb-1">
                    <i class="fas fa-paperclip text-gray-400"></i> Supporting Documents
                </label>
                <input type="file" id="documents" name="documents[]" multiple
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 transition">
                <p class="text-xs text-gray-500 mt-1"><i class="far fa-images mr-1"></i> You can select multiple files (images, PDFs, etc.)</p>
            </div>

            <!-- Submit Button -->
            <button type="submit"
                class="w-full bg-gradient-to-r from-indigo-600 to-blue-600 text-white font-semibold py-3 px-4 rounded-lg hover:from-indigo-700 hover:to-blue-700 focus:ring-4 focus:ring-indigo-300 transition-all flex items-center justify-center gap-2 shadow-md hover:shadow-lg">
                <i class="fas fa-paper-plane"></i> Submit Request
            </button>
        </form>

        <!-- Footer note -->
        <p class="text-xs text-gray-400 text-center mt-6">
            <i class="far fa-clock"></i> Your information is secure and will only be used for processing your request.
        </p>
    </div>
</body>
</html>
