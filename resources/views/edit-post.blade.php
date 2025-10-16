<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Post</title>
  @vite('resources/css/app.css')
</head>
<body class="min-h-screen bg-gray-100 flex flex-col items-center py-12">

  <div class="w-full max-w-lg bg-white p-8 rounded-2xl shadow-lg">
    <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Edit Post</h1>

    <form action="/edit-post/{{ $post->id }}" method="POST" class="space-y-5">
      @csrf
      @method('PUT')

      <div>
        <label for="title" class="block text-gray-700 font-semibold mb-2">Title</label>
        <input id="title" name="title" type="text"
               value="{{ $post->title }}"
               placeholder="Enter post title"
               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
      </div>

      <div>
        <label for="body" class="block text-gray-700 font-semibold mb-2">Body</label>
        <textarea id="body" name="body"
                  placeholder="Write your post content..."
                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none h-32">{{ $post->body }}</textarea>
      </div>

      <div class="flex justify-between items-center mt-6">
        <a href="/" class="text-blue-600 hover:underline">← Back</a>
        <button type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2 rounded-lg transition duration-200">
          Update Post
        </button>
      </div>
    </form>
  </div>

</body>
</html>
