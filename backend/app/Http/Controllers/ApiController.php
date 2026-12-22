<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Princesse;
use App\Models\Vote;
use Illuminate\Http\Request;

class ApiController extends Controller
{
    public function index()
    {
        return Princesse::withCount('votes')->orderBy('id')->get()->map(fn ($p, $i) => [
            'id' => $p->id,
            'number' => str_pad($i + 1, 2, '0', STR_PAD_LEFT),
            'name' => $p->name,
            'age' => $p->age,
            'school' => $p->school,
            'photo' => $p->photo ? url('storage/' . $p->photo) : null,
            'votes' => $p->votes_count,
        ]);
    }

    public function posts()
    {
        return Post::latest()->get()->map(fn ($p) => [
            'id' => $p->id,
            'type' => $p->type,
            'title' => $p->title,
            'text' => $p->text,
            'video' => Post::youtubeId($p->video_url),
            'videoFile' => $p->video_file ? url('storage/' . $p->video_file) : null,
            'image' => $p->image ? url('storage/' . $p->image) : null,
            'date' => $p->created_at->format('d/m/Y'),
        ]);
    }

    public function vote(Request $r)
    {
        $d = $r->validate([
            'princesse_id' => 'required|exists:princesses,id',
            'voter_token' => 'required|string|min:16|max:64',
        ]);

        if (Vote::where('voter_token', $d['voter_token'])->exists()) {
            return response()->json(['message' => 'Vous avez déjà voté.'], 409);
        }

        Vote::create($d + ['ip' => $r->ip()]);

        return response()->json(['message' => 'Merci, votre vote est enregistré.'], 201);
    }
}