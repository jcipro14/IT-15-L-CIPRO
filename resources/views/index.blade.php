<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Posts</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800 font-sans p-8 md:p-12">

    <div class="max-w-3xl mx-auto">
        <h1 class="text-4xl font-extrabold text-center text-gray-900 mb-10">Blog Posts</h1>

        @foreach($posts as $post)
            <div class="bg-white rounded-xl shadow-sm p-6 mb-6 border-l-4 border-blue-500 transition-all duration-200 hover:-translate-y-1 hover:shadow-md">
                <h2 class="text-2xl font-bold text-gray-900 mb-2">{{ $post->title }}</h2>
                <p class="text-gray-600 leading-relaxed">{{ $post->content }}</p>
                
                <div class="mt-5 pt-4 border-t border-gray-100">
                    <small class="text-sm text-gray-400 font-medium">Posted on: {{ $post->created_at->format('M d, Y') }}</small>
                </div>
            </div>
        @endforeach
    </div>

</body>
</html>