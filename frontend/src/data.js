// ========= MODIFIEZ SEULEMENT CE FICHIER POUR AJOUTER DES PROFILS / POSTS =========
// Photos : mettez-les dans public/photos/ (ex : public/photos/princesse-01.jpg)

export const CONTACTS = [
  { label: "Contribution 1", display: "+228 92 74 98 92", intl: "22892749892" },
  { label: "Contribution 2", display: "+228 97 65 56 49", intl: "22897655649" },
];

// Une ligne par participante. Ajoutez/supprimez librement.
const pad = (n) => String(n).padStart(2, "0");
const build = (cat, noms) =>
  noms.map((name, i) => ({
    id: `${cat}-${pad(i + 1)}`,
    number: pad(i + 1),
    name,
    age: "",
    ecole: "",
    photo: `/photos/${cat}-${pad(i + 1)}.jpg`,
  }));

export const princesses = build("princesse", [
  "Princesse 1", "Princesse 2", "Princesse 3", "Princesse 4",
  "Princesse 5", "Princesse 6", "Princesse 7", "Princesse 8",
]); // 12–15 ans : les votes concernent uniquement ce groupe