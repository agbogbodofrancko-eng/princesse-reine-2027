<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin, Princesses</title>
  <style>
    body{font-family:sans-serif;background:#f7f8fb;margin:0;color:#14203a}
    header{background:#0f1c3f;color:#fff;padding:14px 5%;display:flex;justify-content:space-between;align-items:center}
    main{max-width:900px;margin:30px auto;padding:0 20px;display:grid;gap:28px}
    .box{background:#fff;border-radius:16px;padding:24px;box-shadow:0 8px 30px #0f1c3f12}
    form.add{display:grid;gap:12px}
    textarea{resize:vertical}
    small.hint{color:#5d6a85}
    input,select,textarea{padding:12px;border:1px solid #d9e0ec;border-radius:10px;font:inherit}
    button{padding:10px 20px;border:0;border-radius:999px;background:#d4a132;color:#0f1c3f;font-weight:700;cursor:pointer}
    a.edit{padding:10px 18px;border-radius:999px;background:#e9edf5;color:#0f1c3f;font-weight:700;text-decoration:none;font-size:.9rem}
    button.del{background:#fde8e6;color:#b3261e}
    button.out{background:transparent;color:#fff;border:1px solid #fff}
    .ok{background:#e3f4ec;color:#1f7a5a;padding:12px;border-radius:10px}
    .err{color:#b3261e;font-size:.9rem}
    .row{display:flex;align-items:center;gap:14px;padding:12px 0;border-bottom:1px solid #d9e0ec}
    .row img,.ph{width:56px;height:70px;object-fit:cover;border-radius:8px;background:#e9edf5}
    .row div{flex:1}
  </style>
</head>
<body>
  <header>
    <strong>Admin, Princesses</strong>
    <form method="POST" action="/admin/logout">@csrf<button class="out">Déconnexion</button></form>
  </header>
  <main>
    @if(session('ok'))<div class="ok">{{ session('ok') }}</div>@endif
    @if($errors->any())<div class="box">@foreach($errors->all() as $e)<div class="err">{{ $e }}</div>@endforeach</div>@endif

    <div class="box">
      <h2>Ajouter une Princesse</h2>
      <form class="add" method="POST" action="/admin/princesses" enctype="multipart/form-data">
        @csrf
        <input name="name" placeholder="Nom et prénom" value="{{ old('name') }}" required>
        <input name="age" type="number" placeholder="Âge (facultatif)" value="{{ old('age') }}">
        <input name="school" placeholder="École (facultatif)" value="{{ old('school') }}">
        <input name="photo" type="file" accept="image/*">
        <button>Enregistrer</button>
      </form>
    </div>

    <div class="box">
      <h2>{{ $princesses->count() }} Princesse(s)</h2>
      @forelse($princesses as $p)
        <div class="row">
          @if($p->photo)<img src="{{ asset('storage/'.$p->photo) }}" alt="">@else<div class="ph"></div>@endif
          <div><strong>{{ $p->name }}</strong><br><small>{{ $p->votes_count }} vote(s)</small></div>
          <a class="edit" href="/admin/princesses/{{ $p->id }}/edit">Modifier</a>
          <form method="POST" action="/admin/princesses/{{ $p->id }}" onsubmit="return confirm('Supprimer cette Princesse ?')">
            @csrf @method('DELETE')
            <button class="del">Supprimer</button>
          </form>
        </div>
      @empty
        <p>Aucune Princesse pour le moment.</p>
      @endforelse
    </div>

    <div class="box">
      <h2>Publier une actualité</h2>
      <form class="add" method="POST" action="/admin/posts" enctype="multipart/form-data">
        @csrf
        <select name="type" required>
          <option value="video">Vidéo</option>
          <option value="action">Action d'une candidate</option>
          <option value="ensemble">Moment ensemble</option>
        </select>
        <input name="title" placeholder="Titre" required>
        <textarea name="text" rows="3" placeholder="Description (facultatif)"></textarea>
        <input name="video_url" placeholder="Lien YouTube (facultatif)">
        <small class="hint">Ou une vidéo de votre ordinateur (mp4, mov ou webm, 100 Mo maximum)</small>
        <input name="video_file" type="file" accept="video/mp4,video/quicktime,video/webm">
        <small class="hint">Photo (facultatif, utilisée si aucune vidéo)</small>
        <input name="image" type="file" accept="image/*">
        <button>Publier</button>
      </form>
    </div>

    <div class="box">
      <h2>{{ $posts->count() }} actualité(s)</h2>
      @forelse($posts as $a)
        <div class="row">
          @if($a->image)<img src="{{ asset('storage/'.$a->image) }}" alt="">@else<div class="ph"></div>@endif
          <div><strong>{{ $a->title }}</strong><br><small>{{ ['video'=>'Vidéo','action'=>'Action','ensemble'=>'Ensemble'][$a->type] }}{{ $a->video_url ? ' · YouTube' : '' }}{{ $a->video_file ? ' · Fichier vidéo' : '' }}</small></div>
          <a class="edit" href="/admin/posts/{{ $a->id }}/edit">Modifier</a>
          <form method="POST" action="/admin/posts/{{ $a->id }}" onsubmit="return confirm('Supprimer cette actualité ?')">
            @csrf @method('DELETE')
            <button class="del">Supprimer</button>
          </form>
        </div>
      @empty
        <p>Aucune actualité pour le moment.</p>
      @endforelse
    </div>
  </main>
</body>
</html>