<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Connexion admin</title>
  <style>
    body{font-family:sans-serif;background:#f7f8fb;display:grid;place-items:center;min-height:100vh;margin:0}
    form{background:#fff;padding:32px;border-radius:16px;width:min(360px,90vw);display:grid;gap:14px;box-shadow:0 8px 30px #0f1c3f1a}
    h1{color:#0f1c3f;font-size:1.4rem;margin:0}
    input{padding:12px;border:1px solid #d9e0ec;border-radius:10px;font:inherit}
    button{padding:12px;border:0;border-radius:999px;background:#d4a132;color:#0f1c3f;font-weight:700;cursor:pointer}
    .err{color:#b3261e;font-size:.9rem}
  </style>
</head>
<body>
  <form method="POST" action="/admin/login">
    @csrf
    <h1>Espace admin</h1>
    @error('email')<div class="err">{{ $message }}</div>@enderror
    <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
    <input type="password" name="password" placeholder="Mot de passe" required>
    <button>Se connecter</button>
  </form>
</body>
</html>