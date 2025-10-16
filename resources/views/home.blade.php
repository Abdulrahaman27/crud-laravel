<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Laravel</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 text-gray-900 font-sans">
    <div class="max-w-3xl mx-auto py-10 px-6">

        @auth
            <!-- Header -->
            <div class="flex items-center justify-between bg-white shadow-md rounded-lg px-6 py-4 mb-6">
                <h2 class="text-lg font-semibold text-gray-700">
                    👋 Welcome, <span class="text-indigo-600">{{ auth()->user()->name }}</span>
                </h2>
                <form action="/logout" method="POST">
                    @csrf
                    <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600 transition">
                        Logout
                    </button>
                </form>
            </div>

            <!-- Create Post -->
            <div class="bg-white shadow-md rounded-lg p-6 mb-8">
                <h2 class="text-2xl font-semibold mb-4 text-indigo-600">📝 Create Post</h2>
                <form action="/create-post" method="POST" class="space-y-4">
                    @csrf
                    <input type="text" name="title" placeholder="Post Title"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                    <textarea name="body" placeholder="Write your post..."
                              class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400 h-32"></textarea>
                    <button type="submit"
                            class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition">
                        Create Post
                    </button>
                </form>
            </div>

            <!-- All Posts -->
            <div class="bg-white shadow-md rounded-lg p-6">
                <h2 class="text-2xl font-semibold mb-4 text-indigo-600">📚 All Posts</h2>
                @if(count($posts) > 0)
                    <div class="space-y-4">
                        @foreach ($posts as $post)
                            <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition bg-gray-50">
                                <h3 class="text-lg font-semibold text-gray-800">{{ $post->title }}</h3>
                                <p class="text-gray-600 text-sm mb-2">By <span class="font-medium text-indigo-500">{{ $post->user->name }}</span></p>
                                <p class="text-gray-700 mb-4">{{ $post->body }}</p>
                                <div class="flex items-center space-x-4">
                                    <a href="/edit-post/{{ $post->id }}" class="text-blue-600 hover:underline">Edit</a>
                                    <form action="/delete-post/{{ $post->id }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="text-red-600 hover:underline">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 italic">No posts yet — create one above!</p>
                @endif
            </div>
        @else
            <!-- Register -->
            <div class="bg-white shadow-md rounded-lg p-6 mb-8">
                <h2 class="text-2xl font-semibold mb-4 text-indigo-600">🧾 Register</h2>
                <form action="/register" method="POST" class="space-y-4">
                    @csrf
                    <input placeholder="Full Name" name="name" type="text"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                    <input placeholder="Email Address" name="email" type="email"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                    <input placeholder="Password" name="password" type="password"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                    <button type="submit"
                            class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition">
                        Register
                    </button>
                </form>
            </div>

            <!-- Login -->
            <div class="bg-white shadow-md rounded-lg p-6">
                <h2 class="text-2xl font-semibold mb-4 text-indigo-600">🔑 Login</h2>
                <form action="/login" method="POST" class="space-y-4">
                    @csrf
                    <input placeholder="Name" name="loginname" type="text"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                    <input placeholder="Password" name="loginpassword" type="password"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                    <button type="submit"
                            class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition">
                        Login
                    </button>
                </form>
            </div>
        @endauth

    </div>
</body>
</html>
