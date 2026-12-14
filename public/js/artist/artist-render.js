(function (window) {
    "use strict";

    var STUDIO_TABS = [
        ["overview", "home", "Vue d’ensemble"],
        ["songs", "lib", "Mes titres"],
        ["posts", "msg", "Publications"],
        ["profile", "user", "Mon profil"]
    ];

    function render(context) {
        var S = context.state;
        var esc = context.escape;
        var ic = context.icon;
        var postH = context.renderPost;

        var u = S.user;
        var name = esc(u.name);
        var initial = esc(u.name.charAt(0).toUpperCase());

        if (S.artistTab === "songs") {
            return '<div class="studio-page">' +
                '<span class="studio-kicker">CATALOGUE MUSICAL</span>' +
                '<h1>Mes titres</h1>' +
                '<p class="studio-lead">Gère tes sorties musicales et partage tes créations avec les auditeurs de Haguina.</p>' +
                '<div class="studio-panel">' +
                    '<div class="studio-panel-icon">' + ic("lib", 28) + '</div>' +
                    '<h2>Publier une nouvelle sortie</h2>' +
                    '<p>Ajoute un titre à ton catalogue musical.</p>' +
                    '<button class="btn" data-act="publish-song">' +
                        ic("plus", 18) + ' Publier un titre' +
                    '</button>' +
                '</div>' +
                '<div class="studio-empty">' +
                    '<div class="studio-empty-icon">' + ic("lib", 30) + '</div>' +
                    '<h3>Gestion du catalogue</h3>' +
                    '<p>La liste de tes titres enregistrés sera affichée ici lorsque nous aurons connecté la récupération des sorties depuis Laravel.</p>' +
                '</div>' +
            '</div>';
        }

        if (S.artistTab === "posts") {
            var ownPosts = S.posts.filter(function (p) {
                return p.a === u.name;
            }).slice().reverse();

            return '<div class="studio-page">' +
                '<span class="studio-kicker">COMMUNICATION</span>' +
                '<div class="studio-heading-row">' +
                    '<div><h1>Publications</h1>' +
                    '<p class="studio-lead">Communique avec ton public et partage tes actualités.</p></div>' +
                    '<button class="btn" data-act="cmp" data-v="post">' +
                        ic("plus", 18) + ' Publier' +
                    '</button>' +
                '</div>' +
                (ownPosts.length
                    ? ownPosts.map(function (p) {
                        return postH(p, 1);
                    }).join("")
                    : '<div class="studio-empty">' +
                        '<div class="studio-empty-icon">' + ic("msg", 30) + '</div>' +
                        '<h3>Aucune publication personnelle</h3>' +
                        '<p>Tes publications apparaîtront dans cet espace.</p>' +
                      '</div>') +
            '</div>';
        }

        if (S.artistTab === "profile") {
            return '<div class="studio-page">' +
                '<span class="studio-kicker">ESPACE PERSONNEL</span>' +
                '<h1>Mon profil</h1>' +
                '<p class="studio-lead">Informations de ton compte artiste.</p>' +
                '<div class="studio-profile">' +
                    '<div class="av">' + initial + '</div>' +
                    '<div><h2>' + name + '</h2>' +
                    '<p>' + esc(u.email || "") + '</p>' +
                    '<span class="studio-role">Compte artiste</span></div>' +
                '</div>' +
                '<div class="studio-panel">' +
                    '<h3>Compte Haguina</h3>' +
                    '<p>Tu es connecté à ton espace artiste.</p>' +
                    '<button class="btn alt" data-act="logout">Se déconnecter</button>' +
                '</div>' +
            '</div>';
        }

        return '<div class="studio-page">' +
            '<section class="studio-hero">' +
                '<div class="studio-hero-content">' +
                    '<span class="studio-kicker">NHR STUDIO / ESPACE ARTISTE</span>' +
                    '<h1>Bonjour, ' + name + '</h1>' +
                    '<p>Bienvenue dans ton studio. Prépare tes sorties, partage tes actualités et développe ta présence sur Haguina.</p>' +
                    '<div class="studio-actions">' +
                        '<button class="btn" data-act="publish-song">' +
                            ic("plus", 18) + ' Publier un titre' +
                        '</button>' +
                        '<button class="btn alt" data-act="studio-tab" data-v="posts">Mes publications</button>' +
                    '</div>' +
                '</div>' +
                '<div class="studio-hero-mark"><span>NHR</span><small>STUDIO</small></div>' +
            '</section>' +

            '<div class="studio-section-head">' +
                '<div><span class="studio-kicker">TON ESPACE DE TRAVAIL</span>' +
                '<h2>Gestion artistique</h2></div>' +
            '</div>' +

            '<div class="studio-grid">' +
                '<button class="studio-card" data-act="studio-tab" data-v="songs">' +
                    '<span class="studio-card-icon">' + ic("lib", 25) + '</span>' +
                    '<strong>Mes titres</strong>' +
                    '<span>Publier et gérer tes sorties musicales</span>' +
                    '<span class="studio-card-arrow">→</span>' +
                '</button>' +
                '<button class="studio-card" data-act="studio-tab" data-v="posts">' +
                    '<span class="studio-card-icon">' + ic("msg", 25) + '</span>' +
                    '<strong>Publications</strong>' +
                    '<span>Partager tes actualités avec ton public</span>' +
                    '<span class="studio-card-arrow">→</span>' +
                '</button>' +
                '<button class="studio-card" data-act="studio-tab" data-v="profile">' +
                    '<span class="studio-card-icon">' + ic("user", 25) + '</span>' +
                    '<strong>Mon profil</strong>' +
                    '<span>Consulter les informations de ton compte</span>' +
                    '<span class="studio-card-arrow">→</span>' +
                '</button>' +
            '</div>' +

            '<div class="studio-activity">' +
                '<span class="studio-kicker">ACTIVITÉ</span>' +
                '<h2>Ton activité récente</h2>' +
                '<p>Les statistiques d’écoute, les revenus et les abonnés seront affichés ici après la connexion des données analytiques réelles.</p>' +
            '</div>' +
        '</div>';
    }

    window.HaguinaArtistRender = {
        render: render,
        tabs: STUDIO_TABS
    };

})(window);
