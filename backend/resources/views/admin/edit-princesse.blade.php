<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Modifier une Princesse</title>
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
    <h2>Modifier la Princesse</h2>
    @foreach($errors->all() as $e)<div class="err">{{ $e }}</div>@endforeach
    <form method="POST" action="/admin/princesses/{{ $p->id }}" enctype="multipart/form-data">
      @csrf @method('PUT')
      <input name="name" value="{{ old('name', $p->name) }}" placeholder="Nom et prénom" required>
      <input name="age" type="number" value="{{ old('age', $p->age) }}" placeholder="Âge (facultatif)">
      <input name="school" value="{{ old('school', $p->school) }}" placeholder="École (facultatif)">
      @if($p->photo)<img src="{{ asset('storage/'.$p->photo) }}" alt="">@endif
      <small>Nouvelle photo (laissez vide pour garder l'actuelle)</small>
      <input name="photo" type="file" accept="image/*">
      <button>Enregistrer</button>
    </form>
  </div></main>
</body>
</html>