<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Haguina – la musique du Tchad</title>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;800&family=Figtree:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/haguina.css') }}">
<link rel="stylesheet" href="{{ asset('css/artist.css') }}">
<meta name="csrf-token" content="{{ csrf_token() }}">

</head>
<body>

<div id="auth" class="hide"><div class="wrap">
  <div id="alogo"></div>
  <h1 id="ah"></h1>
  <p class="mute">Écoute et soutiens les artistes du Tchad.</p>
  <div class="chips" id="roleSeg" style="padding-top:6px"></div>
  <div id="aform" style="margin-top:14px"></div>
  <button class="btn alt wide" data-act="guest">Commencer à écouter</button>
  <p class="note">Démonstration : le compte reste sur cet appareil, aucun mot de passe n’est enregistré.</p>
</div></div>

<div id="shell" class="hide">
<header><div class="wrap" id="hdr"></div></header>
<main><div class="wrap" id="view"></div></main>
<div id="mini" class="hide" data-act="np"><div class="mrow"><div id="mcov"></div><div class="meta"><div class="t" id="pt"></div><div class="a" id="pa"></div></div><button class="mb" id="mheart" data-act="likecur" aria-label="J’aime"></button><button class="mb dsk" id="mpv" data-act="prev" aria-label="Précédent"></button><button class="mb" id="pp" data-act="toggle" aria-label="Lecture"></button><button class="mb dsk" id="mnx" data-act="next" aria-label="Suivant"></button><div class="dseek"><span id="mcur">0:00</span><input type="range" id="mseek" min="0" max="100" value="0" aria-label="Position"><span id="mtot">0:00</span></div></div><div class="prog"><i id="pg"></i></div></div>
<nav><div class="wrap" id="nav"></div></nav>
</div>

<div id="np" class="hide"><div class="wrap">
  <div class="nph"><button class="ib" data-act="npc" aria-label="Fermer le lecteur" id="npx"></button><div class="t">En lecture</div><span style="width:40px"></span></div>
  <div id="ncov"></div>
  <div class="nm"><div class="meta"><div class="nt" id="nt"></div><div class="a lnk" id="na" data-act="artistcur" role="link" tabindex="0"></div></div><button class="heart" id="nheart" data-act="likecur" aria-label="J’aime"></button></div>
  <input type="range" id="seek" min="0" max="100" value="0" aria-label="Position">
  <div class="nb"><span id="cur">0:00</span><span id="tot">0:00</span></div>
  <div class="nc"><button data-act="prev" id="npv" aria-label="Précédent"></button><button class="big" id="npp" data-act="toggle" aria-label="Lecture"></button><button data-act="next" id="nnx" aria-label="Suivant"></button></div>
  <div id="nbuy" style="text-align:center"></div>
  <div id="nx"></div>
  <div class="cmf"><input id="cmi" maxlength="300" placeholder="Écrire un commentaire" aria-label="Écrire un commentaire"><button class="btn" data-act="cmsend">Envoyer</button></div>
</div></div>
<div id="stv" class="hide"></div>
<div id="sheet" class="hide"></div>
<div id="toast" class="hide" role="status"></div>


<script src="{{ asset('js/artist/artist-render.js') }}" defer></script>
<script src="{{ asset('js/artist/artist-api.js') }}" defer></script>
<script src="{{ asset('js/haguina.js') }}" defer></script>

<script src="{{ asset('js/artist/artist-events.js') }}" defer></script>
<script src="{{ asset('js/artist/artist-studio.js') }}" defer></script>

</body>
</html>
