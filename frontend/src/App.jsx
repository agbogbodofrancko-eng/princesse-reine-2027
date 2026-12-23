import { useState, useEffect } from "react";
import "./App.css";
import { CONTACTS } from "./data";
import { API, getToken } from "./api";

const wa = (intl, msg) => `https://wa.me/${intl}?text=${encodeURIComponent(msg)}`;
const FILTERS = [["all", "Tout"], ["video", "Vidéos"], ["action", "Actions"], ["ensemble", "Ensemble"]];
const OPTIONS = ["Devenir parrain", "Devenir marraine", "Devenir sponsor", "Faire de la publicité"];

function Photo({ p }) {
  const [broken, setBroken] = useState(!p.photo);
  return broken ? (
    <div className="photo ph"><span>♛</span></div>
  ) : (
    <img className="photo" src={p.photo} alt={p.name} loading="lazy" onError={() => setBroken(true)} />
  );
}

function Count({ n }) {
  const [v, setV] = useState(0);
  useEffect(() => {
    let raf, t0;
    const from = v;
    const tick = (t) => {
      t0 ??= t;
      const k = Math.min((t - t0) / 700, 1);
      setV(Math.round(from + (n - from) * k));
      if (k < 1) raf = requestAnimationFrame(tick);
    };
    raf = requestAnimationFrame(tick);
    return () => cancelAnimationFrame(raf);
  }, [n]);
  return <>{v}</>;
}

function confetti(x, y) {
  const colors = ["#d4a132", "#0f1c3f", "#1f7a5a", "#f3e3b5", "#ffffff"];
  for (let i = 0; i < 40; i++) {
    const s = document.createElement("span");
    s.className = "confetti";
    s.style.cssText = `left:${x}px;top:${y}px;background:${colors[i % 5]};--dx:${(Math.random() - 0.5) * 380}px;--dy:${-90 - Math.random() * 220}px;--r:${Math.random() * 720}deg`;
    document.body.appendChild(s);
    setTimeout(() => s.remove(), 1500);
  }
}

function Title({ title, text }) {
  return (
    <div className="title">
      <h2>{title}</h2>
      {text && <p>{text}</p>}
    </div>
  );
}

export default function App() {
  const [princesses, setPrincesses] = useState([]);
  const [posts, setPosts] = useState([]);
  const [loaded, setLoaded] = useState(false);
  const [voted, setVoted] = useState(() => {
    try { return localStorage.getItem("voted") || ""; } catch { return ""; }
  });
  const [filter, setFilter] = useState("all");
  const [copied, setCopied] = useState("");
  const [choices, setChoices] = useState([]);
  const [form, setForm] = useState({ nom: "", tel: "", msg: "" });
  const [scrolled, setScrolled] = useState(false);
  const [progress, setProgress] = useState(0);

  // Barre de progression et menu qui se réduit au défilement
  useEffect(() => {
    const on = () => {
      const h = document.documentElement;
      setScrolled(h.scrollTop > 20);
      setProgress((h.scrollTop / (h.scrollHeight - h.clientHeight)) * 100 || 0);
    };
    on();
    window.addEventListener("scroll", on, { passive: true });
    return () => window.removeEventListener("scroll", on);
  }, []);

  // Apparition en douceur des éléments quand on arrive dessus
  useEffect(() => {
    if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) return;
    const io = new IntersectionObserver(
      (entries) => entries.forEach((en) => {
        if (en.isIntersecting) { en.target.classList.add("in"); io.unobserve(en.target); }
      }),
      { threshold: 0.12 }
    );
    document.querySelectorAll(".title,.card,.leader,.rank li,.contact,.form,.tabs").forEach((el, i) => {
      if (el.classList.contains("in")) return;
      el.classList.add("reveal");
      el.style.setProperty("--d", `${(i % 4) * 90}ms`);
      io.observe(el);
    });
    return () => io.disconnect();
  }, [princesses, posts, filter, loaded]);

  useEffect(() => {
    try { voted && localStorage.setItem("voted", voted); } catch {}
  }, [voted]);

  const load = () => {
    const get = (path) =>
      fetch(`${API}/${path}`, { headers: { Accept: "application/json" } }).then((r) => {
        if (!r.ok) throw new Error(path);
        return r.json();
      });
    get("princesses").then((d) => Array.isArray(d) && setPrincesses(d)).catch(() => {}).finally(() => setLoaded(true));
    get("posts").then((d) => Array.isArray(d) && setPosts(d)).catch(() => {});
  };

  useEffect(() => {
    load();
    const t = setInterval(load, 30000);
    return () => clearInterval(t);
  }, []);

  const vote = async (id, e) => {
    if (voted) return;
    const x = e?.clientX ?? window.innerWidth / 2;
    const y = e?.clientY ?? window.innerHeight / 2;
    try {
      const r = await fetch(`${API}/votes`, {
        method: "POST",
        headers: { "Content-Type": "application/json", Accept: "application/json" },
        body: JSON.stringify({ princesse_id: id, voter_token: getToken() }),
      });
      if (r.ok) { setVoted(String(id)); confetti(x, y); }
      else if (r.status === 409) { setVoted("deja"); alert("Vous avez déjà voté."); }
      else alert("Le vote a échoué. Réessayez plus tard.");
      load();
    } catch {
      alert("Impossible de joindre le serveur.");
    }
  };

  const copy = async (c) => {
    try { await navigator.clipboard.writeText(c.display); } catch {}
    setCopied(c.intl);
    setTimeout(() => setCopied(""), 2000);
  };

  const toggle = (o) => setChoices((c) => (c.includes(o) ? c.filter((x) => x !== o) : [...c, o]));

  const send = (e) => {
    e.preventDefault();
    if (!choices.length) return alert("Choisissez au moins une option.");
    const msg = `Bonjour, je suis ${form.nom} (${form.tel}). Je souhaite : ${choices.join(", ")}.\n\n${form.msg}`;
    window.open(wa(CONTACTS[0].intl, msg), "_blank");
  };

  const ranking = [...princesses].sort((a, b) => b.votes - a.votes);
  const total = ranking.reduce((s, p) => s + p.votes, 0);
  const tie = ranking.length > 1 && ranking[0].votes === ranking[1].votes;
  const shown = posts.filter((p) => filter === "all" || p.type === filter);

  return (
    <>
      <div className="progress" style={{ width: `${progress}%` }} />
      <header className={"nav" + (scrolled ? " scrolled" : "")}>
        <a href="#accueil" className="brand">♛ Princesse &amp; Reine</a>
        <nav>
          <a href="#princesses">Princesses</a>
          <a href="#classement">Classement</a>
          <a href="#actus">Actualités</a>
          <a href="#soutenir">Soutenir</a>
        </nav>
        <div className="nav-actions">
          <a href={API.replace(/\/api$/, "") + "/admin/login"} className="btn light small">Admin</a>
          <a href="#princesses" className="btn gold small">Voter</a>
        </div>
      </header>

      <section className="hero" id="accueil">
        <div className="wrap hero-grid">
          <div>
            <p className="date">13e édition, samedi 3 avril 2027, 16h00, église d'Adamavo</p>
            <h1>Enfants gardiens de la nature et maîtres des mots</h1>
            <p className="lead">
              Une soirée pour célébrer le talent, l'engagement écologique et la parole
              des jeunes filles d'Adamavo. Découvrez-les, votez pour votre Princesse et
              aidez-nous à faire de cette soirée une réussite.
            </p>
            <div className="row">
              <a href="#princesses" className="btn gold">Voir les Princesses</a>
              <a href="#soutenir" className="btn ghost">Soutenir l'événement</a>
            </div>
          </div>
          <img className="hero-img" src="/photos/hero.jpg" alt="Édition précédente" onError={(e) => (e.target.style.display = "none")} />
        </div>
      </section>

      <section className="section" id="princesses">
        <div className="wrap">
          <Title title="Les Princesses" text="Filles de 12 à 15 ans. Un seul vote par appareil : choisissez bien." />
          {loaded && !princesses.length && <p className="muted" style={{ textAlign: "center" }}>Les Princesses seront bientôt présentées.</p>}
          <div className="grid">
            {princesses.map((p) => (
              <article className="card" key={p.id}>
                <Photo p={p} />
                <div className="body">
                  <span className="num">N° {p.number}</span>
                  <h3>{p.name}</h3>
                  <p className="muted"><Count n={p.votes} /> vote{p.votes > 1 ? "s" : ""}</p>
                  <button
                    className={"btn " + (voted === String(p.id) ? "green" : "gold")}
                    disabled={!!voted && voted !== String(p.id)}
                    onClick={(e) => vote(p.id, e)}
                  >
                    {voted === String(p.id) ? "Vous avez voté" : "Voter"}
                  </button>
                </div>
              </article>
            ))}
          </div>
        </div>
      </section>

      <section className="section alt" id="classement">
        <div className="wrap narrow">
          <Title title="Classement des Princesses" text={total ? `${total} vote${total > 1 ? "s" : ""} enregistré${total > 1 ? "s" : ""}` : "Le classement apparaît dès le premier vote."} />
          {total > 0 && (
            <>
              <div className="leader">
                <div className="leader-photo"><Photo p={ranking[0]} /></div>
                <div>
                  <span className="num">{tie ? "En tête à égalité" : "En tête du classement"}</span>
                  <h3>{tie ? ranking.filter((p) => p.votes === ranking[0].votes).map((p) => p.name).join(" et ") : ranking[0].name}</h3>
                  <p className="muted"><Count n={ranking[0].votes} /> vote{ranking[0].votes > 1 ? "s" : ""}</p>
                </div>
              </div>
              <ol className="rank">
                {ranking.slice(0, 5).map((p, i) => (
                  <li key={p.id}>
                    <b>{i + 1}</b>
                    <div className="avatar"><Photo p={p} /></div>
                    <div className="bar-wrap">
                      <span>{p.name}</span>
                      <div className="bar"><i style={{ width: `${(p.votes / total) * 100}%` }} /></div>
                    </div>
                    <em><Count n={p.votes} /></em>
                  </li>
                ))}
              </ol>
            </>
          )}
        </div>
      </section>

      <section className="section" id="actus">
        <div className="wrap">
          <Title title="Actualités" text="Vidéos, actions des candidates et moments partagés ensemble." />
          <div className="tabs">
            {FILTERS.map(([k, l]) => (
              <button key={k} className={filter === k ? "on" : ""} onClick={() => setFilter(k)}>{l}</button>
            ))}
          </div>
          {loaded && !shown.length && <p className="muted" style={{ textAlign: "center" }}>Aucune actualité pour le moment.</p>}
          <div className="grid">
            {shown.map((p) => (
              <article className="card" key={p.id}>
                {p.videoFile ? (
                  <video className="photo" src={p.videoFile} controls playsInline preload="metadata" />
                ) : p.video ? (
                  <iframe className="photo" src={`https://www.youtube.com/embed/${p.video}`} title={p.title} loading="lazy" allow="accelerometer; encrypted-media; picture-in-picture; fullscreen" allowFullScreen />
                ) : p.image ? (
                  <img className="photo" src={p.image} alt={p.title} />
                ) : (
                  <div className="photo ph"><span>♛</span></div>
                )}
                <div className="body left">
                  <span className="num">{FILTERS.find((f) => f[0] === p.type)[1]} · {p.date}</span>
                  <h3>{p.title}</h3>
                  <p className="muted">{p.text}</p>
                </div>
              </article>
            ))}
          </div>
        </div>
      </section>

      <section className="section alt" id="soutenir">
        <div className="wrap narrow">
          <Title title="Faire un don" text="Votre contribution est volontaire. Écrivez-nous sur WhatsApp ou copiez le numéro." />
          <div className="stack">
            {CONTACTS.map((c) => (
              <div className="contact" key={c.intl}>
                <div><span className="muted">{c.label}</span><strong>{c.display}</strong></div>
                <div className="row">
                  <a className="btn green" href={wa(c.intl, "Bonjour, je souhaite soutenir Princesse & Reine 2027.")} target="_blank" rel="noreferrer">WhatsApp</a>
                  <button className="btn ghost" onClick={() => copy(c)}>{copied === c.intl ? "Copié" : "Copier"}</button>
                </div>
              </div>
            ))}
          </div>
        </div>
      </section>

      <section className="section" id="partenariat">
        <div className="wrap narrow">
          <Title title="Devenir partenaire" text="Parrain, marraine, sponsor ou publicité : dites-nous comment vous voulez participer. Le message s'ouvre dans WhatsApp." />
          <form className="form" onSubmit={send}>
            <div className="opts">
              {OPTIONS.map((o) => (
                <label key={o} className={choices.includes(o) ? "on" : ""}>
                  <input type="checkbox" checked={choices.includes(o)} onChange={() => toggle(o)} /> {o}
                </label>
              ))}
            </div>
            <input required placeholder="Nom et prénom" value={form.nom} onChange={(e) => setForm({ ...form, nom: e.target.value })} />
            <input required type="tel" placeholder="Téléphone" value={form.tel} onChange={(e) => setForm({ ...form, tel: e.target.value })} />
            <textarea rows="4" placeholder="Votre proposition" value={form.msg} onChange={(e) => setForm({ ...form, msg: e.target.value })} />
            <button className="btn green">Envoyer sur WhatsApp</button>
          </form>
        </div>
      </section>

      <footer className="footer">
        <p>Princesse &amp; Reine, 13e édition · Paroisse Sainte-Thérèse de l'Enfant Jésus et de la Sainte Face d'Adamavo</p>
        <p>Tous!unis!-Tous!Frères!.</p>
      </footer>
    </>
  );
}