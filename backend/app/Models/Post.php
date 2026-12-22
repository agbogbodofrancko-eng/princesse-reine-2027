<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = ['type', 'title', 'text', 'video_url', 'video_file', 'image'];

    // Extrait l'identifiant d'une vidéo YouTube depuis un lien (watch, youtu.be, shorts, embed)
    public static function youtubeId(?string $url): ?string
    {
        if (!$url) {
            return null;
        }
        if (preg_match('~(?:youtu\.be/|v=|embed/|shorts/)([A-Za-z0-9_-]{11})~', $url, $m)) {
            return $m[1];
        }
        return null;
    }
}