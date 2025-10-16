<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;    

class PostController extends Controller
{
        public function deletePost(Post $post){
            if(Auth::id() !== $post->user_id){
                return redirect('/')->with('error', 'You do not have permission to delete this post.');
            }
            $post->delete();
            return redirect('/')->with('success', 'Post deleted successfully!');
        }
    public function actuallyUpdatePost(Request $request, Post $post){
        if(Auth::id() !== $post->user_id){
            return redirect('/')->with('error', 'You do not have permission to edit this post.');
        }
        $incomingFields  = $request->validate([
            'title' => 'required|max:255',
            'body' => 'required'
        ]);

        $incomingFields['title'] = strip_tags($incomingFields['title']);
        $incomingFields['body'] = strip_tags($incomingFields['body']);
        $post->update($incomingFields);
        return redirect('/')->with('success', 'Post updated successfully!');
    }
    public function showEditScreen(Post $post){
        if(Auth::id() !== $post->user_id){
            return redirect('/')->with('error', 'You do not have permission to edit this post.');
        }
        return view('edit-post', ['post' => $post]);
    }
    public function createPost(Request $request){
        $incomingFields  = $request->validate([
            'title' => 'required|max:255',
            'body' => 'required'
        ]);

        $incomingFields['title'] = strip_tags($incomingFields['title']);
        $incomingFields['body'] = strip_tags($incomingFields['body']);
        $incomingFields['user_id'] = Auth::id();
        Post::create($incomingFields);
        return redirect('/')->with('success', 'Post created successfully!');

    }
}
