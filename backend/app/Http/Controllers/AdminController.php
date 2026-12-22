<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Princesse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function loginForm()
    {
        return view('admin.login');
    }

    public function login(Request $r)
    {
        $data = $r->validate(['email' => 'required|email', 'password' => 'required']);
        if (Auth::attempt($data)) {
            $r->session()->regenerate();
            return redirect('/admin');
        }
        return back()->withErrors(['email' => 'Identifiants incorrects.'])->withInput($r->only('email'));
    }

    public function logout(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect('/admin/login');
    }

    public function index()
    {
        return view('admin.dashboard', [
            'princesses' => Princesse::withCount('votes')->orderBy('id')->get(),
            'posts' => Post::latest()->get(),
        ]);
    }

    // ---------- Princesses ----------
    public function store(Request $r)
    {
        $data = $r->validate([
            'name' => 'required|string|max:100',
            'age' => 'nullable|integer|min:5|max:20',
            'school' => 'nullable|string|max:100',
            'photo' => 'nullable|image|max:4096',
        ]);
        if ($r->hasFile('photo')) {
            $data['photo'] = $r->file('photo')->store('princesses', 'public');
        }
        Princesse::create($data);
        return back()->with('ok', 'Princesse ajoutée.');
    }

    public function destroy(Princesse $princesse)
    {
        if ($princesse->photo) {
            Storage::disk('public')->delete($princesse->photo);
        }
        $princesse->delete();
        return back()->with('ok', 'Princesse supprimée.');
    }

    // ---------- Actualités ----------
    public function storePost(Request $r)
    {
        $data = $r->validate([
            'type' => 'required|in:video,action,ensemble',
            'title' => 'required|string|max:150',
            'text' => 'nullable|string|max:1000',
            'video_url' => 'nullable|url|max:255',
            'image' => 'nullable|image|max:4096',
            'video_file' => 'nullable|file|mimes:mp4,mov,webm|max:102400', // 100 Mo
        ]);

        if (!empty($data['video_url']) && $r->hasFile('video_file')) {
            return back()->withErrors(['video_file' => 'Choisissez un lien YouTube ou un fichier vidéo, pas les deux.'])->withInput();
        }
        if (!empty($data['video_url']) && !Post::youtubeId($data['video_url'])) {
            return back()->withErrors(['video_url' => 'Collez un lien YouTube valide.'])->withInput();
        }
        if ($r->hasFile('image')) {
            $data['image'] = $r->file('image')->store('posts', 'public');
        }
        if ($r->hasFile('video_file')) {
            $data['video_file'] = $r->file('video_file')->store('videos', 'public');
        }
        Post::create($data);
        return back()->with('ok', 'Actualité publiée.');
    }

    public function destroyPost(Post $post)
    {
        foreach ([$post->image, $post->video_file] as $f) {
            if ($f) {
                Storage::disk('public')->delete($f);
            }
        }
        $post->delete();
        return back()->with('ok', 'Actualité supprimée.');
    }

    // ---------- Modifier ----------
    public function editPrincesse(Princesse $princesse)
    {
        return view('admin.edit-princesse', ['p' => $princesse]);
    }

    public function updatePrincesse(Request $r, Princesse $princesse)
    {
        $data = $r->validate([
            'name' => 'required|string|max:100',
            'age' => 'nullable|integer|min:5|max:20',
            'school' => 'nullable|string|max:100',
            'photo' => 'nullable|image|max:4096',
        ]);
        unset($data['photo']);
        if ($r->hasFile('photo')) {
            if ($princesse->photo) {
                Storage::disk('public')->delete($princesse->photo);
            }
            $data['photo'] = $r->file('photo')->store('princesses', 'public');
        }
        $princesse->update($data);
        return redirect('/admin')->with('ok', 'Princesse modifiée.');
    }

    public function editPost(Post $post)
    {
        return view('admin.edit-post', ['a' => $post]);
    }

    public function updatePost(Request $r, Post $post)
    {
        $data = $r->validate([
            'type' => 'required|in:video,action,ensemble',
            'title' => 'required|string|max:150',
            'text' => 'nullable|string|max:1000',
            'video_url' => 'nullable|url|max:255',
            'image' => 'nullable|image|max:4096',
            'video_file' => 'nullable|file|mimes:mp4,mov,webm|max:102400',
        ]);
        unset($data['image'], $data['video_file']);

        if (!empty($data['video_url']) && !Post::youtubeId($data['video_url'])) {
            return back()->withErrors(['video_url' => 'Collez un lien YouTube valide.'])->withInput();
        }
        if (!empty($data['video_url']) && $r->hasFile('video_file')) {
            return back()->withErrors(['video_file' => 'Choisissez un lien YouTube ou un fichier vidéo, pas les deux.'])->withInput();
        }
        if ($r->hasFile('video_file')) {
            if ($post->video_file) {
                Storage::disk('public')->delete($post->video_file);
            }
            $data['video_file'] = $r->file('video_file')->store('videos', 'public');
            $data['video_url'] = null;
        } elseif (!empty($data['video_url']) && $post->video_file) {
            Storage::disk('public')->delete($post->video_file);
            $data['video_file'] = null;
        }
        if ($r->hasFile('image')) {
            if ($post->image) {
                Storage::disk('public')->delete($post->image);
            }
            $data['image'] = $r->file('image')->store('posts', 'public');
        }
        $post->update($data);
        return redirect('/admin')->with('ok', 'Actualité modifiée.');
    }
}