<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Modifier une actualité</title>
  <style>
    body{font-family:sans-serif;background:#f7f8fb;margin:0;color:#14203a}
    header{background:#0f1c3f;color:#fff;padding:14px 5%}
    header a{color:#fff;text-decoration:none}
    main{max-width:640px;margin:30px auto;padding:0 20px}
    .box{background:#fff;border-radius:16px;padding:24px;box-shadow:0 8px 30px #0f1c3f12}
    form{display:grid;gap:12px}
    input,select,textarea{padding:12px;border:1px solid #d9e0ec;border-radius:10px;font:inherit}
    button{padding:12px 20px;border:0;border-radius:999px;background:#d4a132;color:#0f1c3f;font-weight:700;cursor:pointer}
    .err{color:#b3261e;font-size:.9rem}
    small{color:#5d6a85}
    img,video{max-width:160px;border-radius:10px}
  </style>
</head>
<body>
  <header><a href="/admin">← Retour à l'admin</a></header>
  <main><div class="box">
    <h2>Modifier l'actualité</h2>
    @foreach($errors->all() as $e)<div class="err">{{ $e }}</div>@endforeach
    <form method="POST" action="/admin/posts/{{ $a->id }}" enctype="multipart/form-data">
      @csrf @method('PUT')
      <select name="type" required>
        @foreach(['video'=>'Vidéo','action'=>"Action d'une candidate",'ensemble'=>'Moment ensemble'] as $k=>$l)
          <option value="{{ $k }}" @selected(old('type', $a->type) === $k)>{{ $l }}</option>
        @endforeach
      </select>
      <input name="title" value="{{ old('title', $a->title) }}" placeholder="Titre" required>
      <textarea name="text" rows="3" placeholder="Description (facultatif)">{{ old('text', $a->text) }}</textarea>
      <input name="video_url" value="{{ old('video_url', $a->video_url) }}" placeholder="Lien YouTube (facultatif)">
      @if($a->video_file)<video src="{{ asset('storage/'.$a->video_file) }}" controls></video><small>Vidéo actuelle. Un nouveau fichier ou un lien YouTube la remplace.</small>@endif
      <small>Nouvelle vidéo de votre ordinateur (mp4, mov ou webm, 100 Mo maximum)</small>
      <input name="video_file" type="file" accept="video/mp4,video/quicktime,video/webm">
      @if($a->image)<img src="{{ asset('storage/'.$a->image) }}" alt="">@endif
      <small>Nouvelle photo (laissez vide pour garder l'actuelle)</small>
      <input name="image" type="file" accept="image/*">
      <button>Enregistrer</button>
    </form>
  </div></main>
</body>
</html>