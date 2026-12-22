// En développement : l'adresse du serveur Laravel est déduite de l'adresse du site.
//   - sur l'ordinateur (localhost)       -> http://localhost:8000/api
//   - sur le téléphone (192.168.x.x)     -> http://192.168.x.x:8000/api
// En ligne : définissez VITE_API_URL dans le fichier .env.production
//   exemple : VITE_API_URL=https://api.votredomaine.com/api
export const API =
  import.meta.env.VITE_API_URL ?? `http://${window.location.hostname}:8000/api`;

// Identifiant anonyme de l'appareil, utilisé pour limiter à un vote par appareil
export function getToken() {
  try {
    let t = localStorage.getItem("voter_token");
    if (!t) {
      t = (crypto.randomUUID?.() ?? Math.random().toString(36).slice(2) + Date.now().toString(36))
        .replace(/-/g, "");
      localStorage.setItem("voter_token", t);
    }
    return t;
  } catch {
    return Math.random().toString(36).slice(2) + Date.now().toString(36);
  }
}