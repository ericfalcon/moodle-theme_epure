Pré-audit RGAA de référence d'Épure 1.52.0 (23 novembre 2026), sur les 106 critères, refait sur Épure 1.59.5 le 22 décembre 2026 (corrections dans la 1.59.6), puis sur un cours en Section tabs avec Épure 1.59.6 le 23 décembre 2026 (corrections dans la 1.59.7). Pré-audit continu d'Épure 0.56.2 (31 octobre 2026), étendu aux widgets de Moodle en 1.17.0 (12 novembre 2026), aux couleurs jaune sur noir et crème et au texte à 200 % en 1.36.0, et complété par les défauts de Moodle relevés par un audit RGAA d'une plateforme Moodle en 1.43.0 (19 novembre 2026). Il s'agit d'un **contrôle automatisé et de vérifications au clavier**, pas d'un audit RGAA complet : il prépare l'audit manuel, qui reste nécessaire avant de déclarer la conformité. Il remplace le pré-audit de la 0.21.0 (5 octobre 2026), qui ne valait plus pour la version courante.

## Pré-audit combiné Épure et Section tabs (1.59.6, corrigé en 1.59.7)

Le 23 décembre 2026, sur un Moodle 4.5.17 et un Moodle 5.3.2 avec le contenu de la démo, Épure 1.59.6 et Section tabs 1.4.6, toutes ses options activées (onglets, menu latéral, sous-onglets, reprise, progression, barre des sections précédente et suivante).

**Échantillon** : le cours « First aid » en Section tabs : sa page, la page de chacune de ses cinq sections et ses quatre activités (page, glossaire, leçon, test), en apprenant et en enseignant en mode édition.

**Contrôles** : axe (WCAG 2.0 à 2.2, A et AA), les débordements de côté, la taille des cibles du format (onglets, menu latéral, sous-onglets, barre de navigation, reprise) ; avec Épure, dans les six affichages à 1300 et à 390 pixels réels, en clair et en sombre à 320 pixels, et en clair, sombre et contraste renforcé à 320 pixels avec le texte à 200 % : 680 contrôles. Avec Boost : en clair sur Moodle 4.5, en clair et en **mode sombre de Boost** (Moodle 5.3, `theme_boost/enablecolourmodes`), à 1300, 390 et 320 pixels : 180 contrôles. Puis un parcours au clavier des onglets sur téléphone, avec Épure et avec Boost.

**Section tabs** : aucune erreur d'axe, avec Épure comme avec Boost, en clair comme en sombre ; aucun débordement à 320 pixels, même avec le texte à 200 % ; toutes ses cibles font 24 pixels au moins. Sur téléphone, sa barre d'onglets défile de côté, comme prévu ; au clavier, un onglet qui reçoit le focus peut y rester en partie caché (le défilement s'aligne sur le début des onglets) : le focus reste visible (WCAG 2.4.11, AA), mais pas en entier (2.4.12, AAA). À corriger dans Section tabs.

**Épure**, avec Section tabs et en mode édition, corrigé dans la 1.59.7 :

| Défaut | Critère | Où | Correction |
|---|---|---|---|
| Sections précédente et suivante affichées deux fois : la barre du format, puis les cartes d'Épure | Navigation (RGAA 12) | Page d'une section en Section tabs | Avec la barre de Section tabs, Épure ne montre que l'activité suivante |
| « Ajouter une section » en gris fixe, illisible en mode sombre (2,1:1) | 1.4.3 | Fin du cours en mode édition, Moodle 5.3 | Couleurs de « Ajouter une section » de Moodle 4.5 |
| Zone sous le résumé d'une section en gris clair fixe : une bande blanche en mode sombre | 1.4.3 | Sections en mode édition, Moodle 5.3 | Surface du thème |
| Mode de groupe d'une activité (« Groupes séparés ») dans la couleur fixe du texte de Boost, illisible en mode sombre (1,1:1) | 1.4.3 | Téléphone en mode édition, Moodle 4.5 | Couleur du texte du thème |
| Crayon pour renommer une activité de 20 pixels de haut (Boost compris) | 2.5.8 | Téléphone en mode édition | 24 pixels au moins |
| Logo de l'en-tête rétréci à un lien de 11 pixels pour laisser la place à l'interrupteur du mode édition | 2.5.8 | Téléphone de 320 pixels, enseignant, Moodle 4.5 | Sous 24 pixels, le logo quitte l'en-tête |
| Barre de modification groupée masquée par Moodle pendant le défilement, sous la barre de navigation d'Épure, mais encore atteinte au clavier (Boost compris, sous l'écran) | 2.4.11 | Téléphone, modification groupée | Hors d'atteinte tant qu'elle est masquée |

**Boost en mode sombre (Moodle 5.3)** : le contrôle demandé, impossible en 5.2 dont Boost n'a pas de mode sombre. Avec Section tabs, aucune erreur d'axe ; seul le crayon de Moodle pour renommer une activité est sous 24 pixels à 320 pixels, en clair comme en sombre (vient de Moodle).

## Pré-audit de référence de décembre (1.59.5, corrigé en 1.59.6)

Le 22 décembre 2026, sur un Moodle 4.5.17 et un Moodle 5.3.2 neufs avec le contenu de la démo, sans Section tabs, avec Épure 1.59.5.

**Échantillon (66 pages)** : celui de novembre, plus ce qui est arrivé depuis : tableau de bord de gestion, guide « Accessibilité du cours », vocabulaire, entités, nouveautés, pense-bête, écran de notation d'un devoir, sondage, feedback et sa page de réponse.

**Contrôles** : axe (WCAG 2.0 à 2.2, A et AA) et le script RGAA de novembre sur chaque page ; en 5.3, dans les six affichages (clair, sombre, jaune sur noir, crème, contraste renforcé en clair et en sombre), 396 contrôles ; en 4.5, en clair et en sombre, 132 contrôles ; puis chaque page à **320 pixels réels**, en taille normale et avec le texte à 200 %, dans Chromium (Playwright).

**Ce que le pré-audit a montré du pré-audit continu.** Ses contrôles « sur téléphone » se faisaient en réalité à 500 pixels : Chrome, dans la fenêtre de Selenium, ne descend pas plus bas, et les images de référence du test visuel sur téléphone faisaient 500 pixels de large au lieu de 390. Depuis la 1.59.6, sous la largeur de la fenêtre, les tests fixent la largeur de la page par les outils de développement de Chrome, comme un téléphone, et la vérifient avant chaque contrôle. Avec Firefox, qui ne le permet pas, les contrôles sur téléphone sont sautés plutôt que faits plus larges. Les contrôles « 390 et 320 pixels » des versions antérieures à la 1.59.6 valent donc pour 500 pixels.

**Résultat en couleurs et au clavier** : aucune erreur d'axe imputable à Épure dans les six affichages. Le script RGAA a relevé trois défauts, tous corrigés dans la 1.59.6 :

| Défaut | Critère | Où | Correction |
|---|---|---|---|
| Pas de titre de niveau 1 (vient de Moodle, Boost compris) | RGAA 9.1 | Écran de notation d'un devoir | Titre « Notation : » et le nom du devoir, pour les lecteurs d'écran |
| Même identifiant pour la liste « Choisir la licence » de chaque gestionnaire de fichiers ; à partir du deuxième, la liste n'a plus d'étiquette (vient de Moodle, Boost compris) | RGAA 8.2, 11.1 | Pages et formulaires avec plusieurs gestionnaires de fichiers | Un identifiant par liste, et son étiquette |
| Trois choix pour marquer un tableau, de 13 pixels, trop serrés (Moodle 4.5) | 2.5.8 | Guide « Accessibilité du cours » | 24 pixels |

**Résultat à 320 pixels réels.** En taille normale : l'en-tête avec un logo mettait le menu utilisateur hors de l'écran, et la barre d'enregistrement du guide « Accessibilité du cours » dépassait de 8 pixels. Avec le texte à 200 %, une douzaine de pages défilaient de côté : titres des sections des formulaires, noms des sections du cours, catégories du catalogue, frise chronologique, navigation entre discussions, dates de Ma synthèse, boutons « Déplacer » de la gestion des cours, actions des questions d'un test et filtres de la banque de questions (Moodle 4.5). La première intégration continue à la vraie largeur a trouvé en plus, sur son propre contenu : les boutons des notifications et des messages de l'en-tête sous 24 pixels sur téléphone (19 avec le texte à 200 %), « Vous en êtes ici », la position de l'activité et les mois du calendrier sur une ligne à 200 %, et la barre de menus de l'éditeur de Moodle 5.3 qui défile de côté sous 480 pixels sans que le clavier puisse la faire défiler (WCAG 2.1.1, Boost compris). Tout est corrigé dans la 1.59.6 : seul le carnet de notes, un tableau à deux dimensions, défile encore de côté (exception admise par WCAG 1.4.10).

**Trouvé en chemin** : sur la page de connexion, Moodle redessine le champ du mot de passe (le bouton qui affiche le mot de passe) sans sa valeur ; ce qui était tapé pendant le chargement de la page, ou rempli par un gestionnaire de mots de passe, était perdu (Moodle 4.5 à 6.0, Boost compris). Épure garde la valeur depuis la 1.59.6.

**La grille des 106 critères** de novembre reste valable : **80 conformes, 0 non conforme, 9 à vérifier, 17 non applicables**. Les défauts ci-dessus touchaient des critères conformes sur l'échantillon de novembre (9.1, 8.2, 11.1, 2.5.8 et 1.4.10 hors de ses pages ou hors de sa largeur réelle) ; corrigés, ils le restent.

## Pré-audit RGAA de référence (1.52.0)

Le 23 novembre 2026, critère par critère sur les **106 critères du RGAA 4.1.2**, sur un Moodle 4.5.15 et un Moodle 5.3.1 avec Épure 1.52.0 et un cours rédigé avec soin. C'est une **estimation**, jamais l'audit qui fonde une déclaration d'accessibilité : celui-ci se fait sur le site réel, avec ses contenus et ses plugins, par un auditeur.

**Échantillon (44 pages en 4.5, 49 en 5.3)**, celui que le RGAA impose, plus les pages représentatives d'une plateforme de formation :

- visiteur : connexion, accueil, déclaration d'accessibilité, contact, mot de passe oublié, fiche « Quel profil choisir ? », pense-bête « Rendre mes cours accessibles » ;
- apprenant : tableau de bord, mes cours, catalogue, cours, page, forum, test, devoir et sa remise, leçon, base de données, wiki, atelier, H5P, feedback, calendrier, notes (vue d'ensemble et rapport du cours), profil, préférences, messagerie, contact, déclaration, résumé des données personnelles, Ma synthèse, badges, recherche ;
- formateur : cours, participants, carnet de notes, évaluation d'un devoir, paramètres du cours et d'une activité, rapport d'un test, guide « Accessibilité du cours », banque de questions.

**Méthode.** Sur chaque page : l'audit axe (WCAG 2.0 à 2.2, A et AA), et un script qui relève ce qu'axe ne voit pas et que le RGAA demande : identifiants en double (8.2), langue (8.3), titre (8.5), balises et attributs de présentation (8.9, 10.1), cadres et leur titre (2.1), images et SVG (1.1, 1.2), titres de niveau 1 (9.1), régions et navigations nommées (12.6), lien d'évitement (12.7), ordre de tabulation (12.8). Les autres critères sont jugés sur le code de Moodle et d'Épure, et sur les contrôles du pré-audit continu ci-dessous (sept affichages, clavier, 320 px, texte à 200 %).

**Moodle 5.3.1.** Le même échantillon (34 pages de l'apprenant, 9 du formateur, 6 du visiteur, dont glossaire et livre en plus) a été contrôlé dans les six affichages, clair, sombre, jaune sur noir, crème et contraste renforcé en clair et en sombre : 264 contrôles, aucune erreur une fois corrigés trois défauts propres à 5.3 (ci-dessous).

**Dans toutes les couleurs.** Les 16 pages touchées par la 1.52.0 (grilles des trois référentiels, forum, remise d'un devoir, notes et rapport de l'utilisateur, messagerie, résumé des données personnelles, profil, test, calendrier, déclaration, tableau de bord) ont été repassées à axe en sombre, jaune sur noir, crème et contraste renforcé (clair et sombre) : aucune erreur. En contraste renforcé, les liens et les textes indicatifs dépassent 7:1.

**Résultat.** **80 conformes, 0 non conforme, 9 à vérifier, 17 non applicables** : 100 % des critères vérifiés, au moins 89 % si tous ceux à vérifier se révélaient non conformes. La page « Ce que couvre Épure » donne la grille entière, téléchargeable, avec qui répond à chaque critère et pourquoi.

**À vérifier** (un script ne peut pas trancher) :

- 4.8, 4.9, 4.12, 4.13 : contenus H5P, SCORM et IMS, dont l'accessibilité dépend de leur bibliothèque ou de leur outil auteur ;
- 7.3, 11.6 : le sélecteur de fichiers de Moodle (YUI), son arbre de dossiers au clavier et les groupes de son formulaire d'envoi ;
- 8.2 : la validité de tout le code, à passer au validateur sur les pages du site ;
- 8.9 : les icônes de Moodle dessinées avec l'élément `i`, masqué aux lecteurs d'écran : certains auditeurs l'acceptent, d'autres non ;
- 10.11 : la barre d'outils de l'éditeur TinyMCE à 320 px.

**Non applicables** sur un cours sans média ni CAPTCHA : médias temporels (4.1 à 4.7), CAPTCHA (1.4, 1.5), descriptions détaillées et légendes (1.6, 1.7, 1.9), sens de lecture (8.10), citations (9.4), plan du site (12.3, 12.4 : les menus et la recherche sont les deux systèmes de navigation), mouvement de l'appareil (13.12). Un site qui en a les évalue.

**Défauts trouvés pendant ce pré-audit et corrigés dans Épure 1.52.0** :

- page de connexion : le texte d'accompagnement, sur la couleur de marque, avec une transparence qui le faisait passer sous 4,5:1 (4,1:1) ;
- éditeur TinyMCE : ses icônes lues par les lecteurs d'écran (1.2), le chemin de l'élément, une navigation sans nom (12.6), l'attribut `frameborder` de son cadre (10.1) ;
- notes : l'attribut `cellspacing` du tableau de la vue d'ensemble (10.1) ;
- messagerie : douze identifiants répétés par le tiroir des messages caché (8.2) ;
- résumé des données personnelles : le titre de chaque tableau dans une cellule d'en-tête au lieu d'un titre, les bases légales en cellules de données (5.4, 5.6) ;
- rapport de l'utilisateur du carnet de notes, un tableau complexe sans titre ni résumé (5.1, 5.4) ;
- mot de passe oublié : pas de titre de niveau 1 (9.1) ;
- Moodle 5.3 : le cadre de l'éditeur TinyMCE 7 sans titre (2.1), il reçoit l'étiquette de son champ ;
- Moodle 5.3 : le nom de chaque banque de questions, un lien seulement coloré à côté du nombre de questions (10.6), souligné ;
- en mode développeur, les textes des réparations dépassaient la taille au-delà de laquelle Moodle écrit un message avant la page, qui perdait son type de document (l'éditeur ne démarrait plus) : le module est lancé autrement.

## Ce qui est contrôlé, et où

Le pré-audit fait partie des tests du thème : chaque modification le refait, à l'identique, sur toutes les versions de l'intégration continue.

| | Moodle | IOMAD |
|---|---|---|
| Versions | 4.5, 5.0, 5.1, 5.2, 5.3 | 4.5, 5.0, 5.1, 5.2 |
| PHP | 8.1 (4.5), 8.3, 8.4 (5.3) | 8.3 |
| Bases de données | PostgreSQL, et MariaDB pour 4.5 et 5.3 | PostgreSQL |
| Pages | 53 | les 53 pages de Moodle et 24 pages d'IOMAD |
| Contrôles par version | 371 | 539 |

Chaque page est contrôlée dans **sept affichages** : clair, sombre, jaune sur noir et crème (les couleurs de « Aa ») sur ordinateur (1300 px), clair sur téléphone (390 et 320 px), et texte à 200 % sur le plus petit téléphone (320 px). Avant la 1.59.6, les affichages sur téléphone étaient en réalité mesurés à 500 px (voir le pré-audit de décembre). Chaque contrôle :

- passe l'audit **axe-core** de Moodle, règles WCAG 2.0, 2.1 et 2.2, niveaux A et AA ; en crème, une surcouche qu'axe ne voit pas, le contraste de chaque texte est mesuré tel que la surcouche le dessine ;
- sur téléphone, vérifie que la page **ne défile pas de côté** (WCAG 1.4.10). Seuls le carnet de notes et l'aperçu de l'achèvement d'IOMAD, des tableaux à deux dimensions, peuvent défiler de côté.

**Pages de Moodle (53).**

- **Visiteur** : connexion, déclaration d'accessibilité, fiche « Quel profil choisir ? ».
- **Apprenant** :
  - accueil : tableau de bord, mes cours, catalogue, page d'inscription, recherche ;
  - le cours et ses activités : page de cours, page, devoir, forum, test, livre, leçon, glossaire ;
  - le suivi : calendrier, notes (vue d'ensemble et rapport du cours), badges ;
  - le compte : profil, préférences, messagerie ;
  - les pages d'Épure : déclaration d'accessibilité, Ma synthèse.
- **Formateur** : mes cours, page de cours, participants, carnet de notes, évaluation d'un devoir, paramètres du cours et d'une activité.
- **Widgets** (depuis la 1.17.0) :
  - apprenant : une tentative de test avec les types de questions courants (vrai/faux, choix unique et multiple, appariement, réponse courte, numérique, glisser-déposer dans le texte, composition), son récapitulatif, l'éditeur d'un devoir, une discussion et un nouveau message de forum, le formulaire du profil ;
  - formateur : l'évaluation d'un devoir (écran de notation), la configuration du carnet de notes, la modification et le rapport d'un test, un forum, le calendrier des événements à venir.
- **Administrateur** :
  - tableau de bord et recherche de l'administration ;
  - réglages : Apparence, réglages du thème, réglages HTML ;
  - gestion : utilisateurs, gestion des cours ;
  - pages d'Épure : déclaration pas à pas, modèle d'attestation.

**Pages d'IOMAD (24).**

- **Apprenant d'une entreprise** : tableau de bord, mes cours, page de cours et activité, profil, préférences, Ma synthèse.
- **Gestionnaire d'entreprise** : tableau de bord IOMAD, utilisateurs, création d'un utilisateur, départements, inscriptions, licences, et les rapports (utilisateurs, connexions, aperçu de l'achèvement).
- **Administrateur** : tableau de bord IOMAD, entreprises, gestionnaires, fiche de l'entreprise, rapports des entreprises, des licences et des e-mails.

**Clavier**, contrôlé sur Moodle 4.5, Moodle 5.3 et IOMAD 4.5 :

- le lien d'évitement est en premier et mène au contenu ;
- Alt + A ouvre le panneau Aa et y place le focus ; il ne s'active pas pendant la saisie dans un champ ;
- Échap ferme le panneau et rend le focus au bouton ;
- Ctrl+K ouvre la recherche rapide, Échap la ferme ;
- le focus est visible sur les 60 premiers éléments de la page ;
- les préférences changées très vite sont gardées au rechargement.

Tous ces contrôles clavier sont conformes.

## Résultats

Sur la version 0.56.2, **les 11 configurations de l'intégration continue passent tous les contrôles**, avec les mêmes pages partout. En local, le même pré-audit a été passé, page par page, sur Moodle 4.5, 5.0, 5.1 et 5.3 et sur IOMAD 4.5 et 5.1.

Pendant le pré-audit, chaque défaut trouvé a été corrigé dans le thème, puis contrôlé de nouveau partout.

## Défauts trouvés et corrigés

| Défaut | Critère | Où | Correction |
|---|---|---|---|
| Texte sur la couleur de marque à 4,3:1 pour certaines couleurs, et sous 4,5:1 au survol pour beaucoup | 1.4.3 | Boutons, en-tête, badges (toutes versions) | Couleur de remplissage ajustée au plus juste ; tests qui balaient les couleurs (0.56.1) |
| Page en cours dans l'index du cours en blanc sur la couleur de marque | 1.4.3 | Index du cours | Texte de la couleur lisible sur la marque |
| Activités masquées ou verrouillées pâles au survol | 1.4.3 | Index du cours | Gris plus foncé |
| Retards, notes réussies et échouées, dates des activités, jours du calendrier, « Tout replier », lien « Connexion » illisibles en sombre | 1.4.3 | Mode sombre | Couleurs du mode sombre du thème |
| Champs de la page de connexion blancs en sombre | 1.4.3 | Moodle 5.2 et 5.3 | Fond sombre des champs |
| Système de design de Moodle 5.3 (onglets, interrupteur du mode édition) en couleurs claires en sombre | 1.4.3 | Moodle 5.3 | Variables `--mds-…` reliées aux couleurs sombres du thème |
| Aperçu de l'achèvement d'IOMAD blanc en sombre | 1.4.3 | IOMAD | Fond sombre du tableau |
| 155 champs sans nom | 1.3.1, 4.1.2 | Réglage des émoticônes | Chaque champ nommé par l'en-tête de sa colonne |
| Rôle `combobox` refusé (attribut `list` invalide) | 4.1.2 | Champs à suggestions (toutes versions) | Attribut retiré |
| Élément d'arbre d'une sous-section sans groupe parent | 1.3.1, 4.1.2 | Index du cours, Moodle 5.0 | Corrigé comme dans Moodle 5.1 |
| `aria-hidden="1"`, `aria-controls` vers des éléments absents, liste des départements sans nom | 4.1.2 | IOMAD | Script de réparation du thème |
| Page plus large que le téléphone | 1.4.10 | Rangées, listes de choix, champs, boutons, groupes de champs, barre d'actions de Moodle 5.3, en-tête à 320 px, mots longs, jours du week-end, Ma synthèse | Tout reste dans la largeur de l'écran ; les grands tableaux défilent dans leur cadre |
| Exemples des réglages qui défilent dans un cadre inaccessible au clavier | 2.1.1 | Aide des réglages | Les exemples passent à la ligne |
| Cibles de moins de 24 px | 2.5.8 | Cases à cocher de l'administration, noms des catégories, boutons d'action des tableaux (IOMAD), « Télécharger dans des dossiers », réinitialisation des tableaux | 24 px, ou 20 px espacés |
| Lien distingué seulement par sa couleur | 1.4.1 | Encadrés d'information | Lien souligné |
| Bouton « ? » qui couvre un lien du pied de page | 2.4.11 | À partir de 1200 px | Espace sous le pied de page (0.56.1) |
| Alt + A qui empêche d'écrire « å » sur Mac | 2.1.4 | Panneau Aa | Raccourci ignoré pendant la saisie |
| Préférences changées vite : un ancien choix pouvait être enregistré en dernier | — | Panneau Aa | Enregistrements faits l'un après l'autre |

### Widgets de Moodle (1.17.0)

| Défaut | Critère | Où | Correction |
|---|---|---|---|
| La touche Tab reste sur la première réponse tant qu'aucune n'est choisie : le reste de la page est hors d'atteinte au clavier vers l'avant | 2.1.1, 2.4.3 | Questions à choix unique (vient de Moodle, Boost compris) | Le choix caché « Effacer mon choix » est inerte tant qu'il est caché |
| Liste des éléments choisis vide sans option | 1.3.1, 4.1.2 | Champs à suggestions (tags, groupes), dont le nouveau message de forum | « Aucune sélection » masqué aux lecteurs d'écran, la liste vide le dit |
| Page sans titre de niveau 1 | RGAA 9.1 | Messagerie (Moodle masque tout l'en-tête) | L'en-tête n'est masqué qu'à l'écran |
| Deux navigations sans nom | RGAA 12.6 | Menus du site et de la page | « Menu du site », « Menu de la page » |
| Contenus hors des zones de la page | RGAA 12.6 | Bandeau des activités, bannière du cours, barre du mode édition d'Épure | Une navigation et des régions nommées |
| Cibles de moins de 24 px | 2.5.8 | Écran de notation des devoirs : lien du devoir, case « Notifier l'étudiant » et son aide | 24 px |
| Texte clair sur fond clair en mode sombre | 1.4.3 | Étiquettes à glisser, configuration du carnet de notes, modification et rapports des tests, relecture d'une tentative | Couleurs du mode sombre |

### Défauts de Moodle relevés par un audit RGAA (1.43.0)

Un audit RGAA d'une plateforme Moodle (sans Épure) a relevé des défauts de Moodle lui-même. Épure les répare dans la page (`amd/src/aria_repair.js`), de nouveau quand Moodle affiche quelque chose de nouveau.

| Défaut | Critère | Où | Correction |
|---|---|---|---|
| Tableau du mois sans titre, en-têtes de jours sans portée | RGAA 5.4, 5.7 | Calendrier (page et blocs) | Le mois comme titre du tableau, masqué à l'écran ; en-têtes `scope="col"` |
| Liens faits boutons (`role="button"`) qui n'obéissent qu'à Entrée | RGAA 7.3 | Sections à replier, notifications, menus | La touche Espace les actionne aussi, une seule fois |
| Champ obligatoire signalé par une seule icône, masquée aux lecteurs d'écran | RGAA 11.10 | Formulaires de Moodle | « (obligatoire) » dans le texte du libellé, de la couleur du libellé ; la note qui explique la marque est lue |
| Navigations sans nom | RGAA 12.6 | Lettres des participants, choix de la page, index du cours | « Prénom », « Nom », « Choix de la page », « Index du cours » |
| Libellé de la recherche réservé aux lecteurs d'écran | RGAA 11.2 | « Mes cours » d'Épure | Libellé visible au-dessus du champ |

## Limites connues

- **Barres fixes.** Quand une barre collée en bas de l'écran (enregistrement d'un formulaire long, « Continuer ») passe sur un champ, axe signale ce champ comme masqué. Pour l'utilisateur, la page défile et le champ reçu au clavier est toujours dégagé (script `focus_clear`).
- **Défauts d'IOMAD hors du thème.** La liste des gestionnaires d'une entreprise sans étiquette, la page des rapports des entreprises sans titre et la liste d'autocomplétion vide sans option viennent du code d'IOMAD ou de Moodle, et apparaissent selon les données de la plateforme. Ils sont signalés pour correction en amont.
- **Pages en erreur.** Les pages qui renvoient une erreur, faute de droits par exemple, ne sont pas contrôlées.

## Limites de Moodle, à mentionner dans la déclaration d'accessibilité

Le thème peut corriger l'apparence, le balisage de ses pages et réparer quelques attributs par script. Il ne peut pas changer le fonctionnement des composants de Moodle ou de bibliothèques tierces. Ces limites relèvent de Moodle ; elles peuvent figurer dans la partie « Contenus non accessibles » de la déclaration, avec leur alternative :

- **Sélecteur d'activités** (mode édition) : chaque activité est un élément de menu qui contient un lien et deux boutons (favori, information), ce que les lecteurs d'écran annoncent mal (WCAG 4.1.2). Corrigé dans Moodle 5.2.7, 5.3.3 et 6.0 ([MDL-90601](https://moodle.atlassian.net/browse/MDL-90601)) : la limite ne vaut plus qu'avant ces versions. *Alternative :* le lien « Ajouter une activité » de chaque section ouvre le même choix, et l'activité se crée aussi depuis le formulaire.
- **Questions glisser-déposer sur une image et marqueurs** : le placement dépend de la vue ; le clavier les déplace, mais sans repère pour un utilisateur non voyant (WCAG 1.1.1, 1.3.1). *Alternative :* proposer une question équivalente d'un autre type (appariement, choix multiple), ou une dérogation.
- **Rapport de l'évaluateur** (carnet de notes) : un grand tableau à deux dimensions, éditable, long à parcourir au lecteur d'écran ; il défile de côté sur téléphone (exception admise par WCAG 1.4.10). *Alternative :* l'écran de notation d'un devoir, le rapport de l'utilisateur, l'export des notes.
- **Éditeur de texte TinyMCE** : un composant tiers, avec ses propres raccourcis (Alt+F9 pour le menu, Alt+F10 pour la barre d'outils) ; ses boîtes de dialogue suivent ses propres règles.
- **Contenus H5P** : chaque type de contenu a son accessibilité, très variable (glisser-déposer, points sensibles…), affichée dans un cadre ; le thème n'y applique que ses couleurs.
- **Tests chronométrés** (WCAG 2.2.1) : Moodle ne propose pas à l'apprenant d'allonger lui-même le temps. *Alternative :* une dérogation de l'utilisateur, ou du groupe, donne le temps supplémentaire.
- **Messages d'erreur des formulaires** : affichés sous chaque champ et annoncés par Moodle, sans récapitulatif en haut du formulaire (RGAA 11.10, selon la lecture de l'auditeur).

## Défauts signalés à Moodle

Les défauts de Moodle trouvés par le pré-audit sont signalés au suivi de Moodle (moodle.atlassian.net), avec un correctif quand le défaut existe encore dans la version de développement (branches `MDL-…-main` du dépôt <https://github.com/ericfalcon/moodle>). Épure les contourne en attendant. Quand un correctif est intégré à Moodle, le contournement peut être retiré pour les versions qui l'incluent.

| Ticket | Défaut | Contournement dans Épure | État (13 novembre 2026) |
|---|---|---|---|
| [MDL-90599](https://moodle.atlassian.net/browse/MDL-90599) | Questions à choix unique : la touche Tab reste sur la première réponse tant qu'aucune n'est choisie | `amd/src/aria_repair.js` (`clearChoices`) | Correctif proposé |
| [MDL-90600](https://moodle.atlassian.net/browse/MDL-90600) | Champs à suggestions : la liste vide des éléments choisis n'a pas d'option | `amd/src/aria_repair.js` (`emptySelections`) | Correctif proposé |
| [MDL-90601](https://moodle.atlassian.net/browse/MDL-90601) | Sélecteur d'activités : éléments de menu qui contiennent un lien et des boutons | Aucun (limite de Moodle, citée plus haut) | Corrigé dans Moodle 5.2.7, 5.3.3 et 6.0 (chaque activité devient un bouton radio d'un groupe) ; reste avant ces versions |
| [MDL-90602](https://moodle.atlassian.net/browse/MDL-90602) | Messagerie : pas de titre de niveau 1 | `scss/epure/_people.scss` (`#page-message-index #page-header`) | Repris par Moodle, titre « Messages » visible ; relu, en attente d'intégration |
| [MDL-90603](https://moodle.atlassian.net/browse/MDL-90603) | Menus du site et de la page sans nom | `amd/src/aria_repair.js` (`nameMenus`) | Corrigé dans Moodle 5.3 ; reste en 4.5 à 5.2 |
| [MDL-90604](https://moodle.atlassian.net/browse/MDL-90604) | Forum : champ de réponse rapide nommé seulement par son titre | Aucun (bonne pratique, pas un critère WCAG du pré-audit) | Correctif proposé |
| [MDL-90605](https://moodle.atlassian.net/browse/MDL-90605) | Page de cours qu'on ne peut plus faire défiler sans styles (index du cours) | `amd/src/courseindex_scroll.js` (1.15.2) | Correctif proposé |
| [MDL-91075](https://moodle.atlassian.net/browse/MDL-91075) | Connexion : le mot de passe tapé pendant le chargement de la page, ou rempli par un gestionnaire de mots de passe, est perdu (`core/togglesensitive` redessine le champ sans sa valeur) | `amd/src/aria_repair.js` (`keepPasswords`, 1.59.6) | Signalé le 23 décembre 2026 |
| [MDL-91076](https://moodle.atlassian.net/browse/MDL-91076) | Gestionnaire de fichiers : la liste « Choisir la licence » a le même identifiant dans chaque gestionnaire de la page ; à partir du deuxième, elle n'a plus d'étiquette | `amd/src/aria_repair.js` (`licenceLists`, 1.59.6) | Signalé le 23 décembre 2026 |
| [MDL-91077](https://moodle.atlassian.net/browse/MDL-91077) | TinyMCE 8 (Moodle 5.3 et suivants) : sous 480 pixels, la barre de menus défile de côté sans que le clavier puisse la faire défiler | `scss/epure/_reflow.scss` (barre de menus sur deux lignes, 1.59.6) | Signalé le 23 décembre 2026 |

Sans ticket : la poignée de redimensionnement de TinyMCE sans rôle, propre à la version de TinyMCE de Moodle 5.0 (les versions suivantes lui donnent son rôle), contournée par `amd/src/aria_repair.js` (`resizeHandles`).

## Ce que le pré-audit ne couvre pas

Un outil automatique ne contrôle qu'une partie des critères. Restent à vérifier par un auditeur, sur un échantillon de pages représentatif de votre plateforme :

- la pertinence des alternatives des images et des intitulés de liens et de boutons ;
- la hiérarchie des titres et la structure des contenus de cours ;
- la restitution par les lecteurs d'écran (NVDA, JAWS, VoiceOver) des composants interactifs : menus, tiroirs, éditeur de texte, tests, carnet de notes ;
- les contenus des cours (documents, vidéos, activités tierces), qui ne dépendent pas du thème ;
- les plugins tiers installés sur la plateforme ;
- les critères RGAA propres aux médias, aux formulaires complexes et aux délais (sessions, tests chronométrés).

Les résultats de l'audit manuel se reportent dans la déclaration d'accessibilité (onglet Accessibilité des réglages du thème).

## Reproduire le pré-audit

Les scénarios sont dans le thème : `tests/behat/preaudit.feature` pour Moodle, `tests/behat/preaudit_iomad.feature` pour IOMAD. L'étape « the following pages should meet accessibility standards in the four displays » passe chaque page dans les quatre affichages et liste tous les défauts avant d'échouer.

```
vendor/bin/behat --config <behat_dataroot>/behatrun/behat/behat.yml --tags @theme_epure_preaudit
```

## Régression visuelle

Depuis la 1.17.0, `tests/behat/visual.feature` compare 16 pages (clair, sombre, téléphone ; visiteur, apprenant, formateur) à leurs images de référence (`tests/behat/visual/`), pixel par pixel, sur un job de l'intégration continue (Moodle 4.5, PHP 8.3, PostgreSQL) : les polices et le navigateur y sont les mêmes d'une fois à l'autre. Les animations et le curseur de saisie sont arrêtés ; ce qui change d'un passage à l'autre est masqué : les dates et les heures (« Dernière modification » des ressources, champs de date des formulaires), l'année du pied de page et l'image de la bannière d'un cours, que Moodle génère d'après l'identifiant du cours quand il n'en a pas.

Une page sans référence, ou qui diffère, est enregistrée dans l'artefact « visual » du job, avec ses différences en rouge. Une modification des styles qui change une page par erreur fait échouer les tests ; une modification voulue se valide en remplaçant l'image de référence par celle de l'artefact.

Ailleurs, l'étape est ignorée ; pour la passer en local, la variable d'environnement `EPURE_VISUAL` nomme le dossier des images (les références de la CI ne valent que pour sa machine).
