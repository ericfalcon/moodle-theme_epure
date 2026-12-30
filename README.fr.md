# Épure (theme_epure)

Thème moderne, sobre et accessible pour **Moodle 4.5 LTS à 5.3**, prêt pour **Moodle 6.0** (testé chaque semaine sur sa version de développement), et **IOMAD 4.5 à 5.2**. Enfant de Boost, il garde les pages de Moodle et ajoute ce qui manque aux apprenants, aux formateurs et aux administrateurs, avec trois petites tables à lui (les chaînes écrites par le vocabulaire, les documents « Ma synthèse » émis, les points d'accessibilité confirmés par les enseignants).

## En trois promesses

- **Une couleur suffit.** Donnez la couleur de votre marque, ou cliquez-en une de votre logo : le thème en tire toute la palette, lisible à 4,5:1 en mode clair et sombre, quelle que soit la couleur.
- **L'accessibilité intégrée.** Des préférences d'affichage pour tous (« Aa » : taille du texte, polices pour la dyslexie, contraste, lecture à voix haute), une déclaration d'accessibilité remplie pas à pas, et un guide qui aide les formateurs à rendre leurs cours accessibles, en corrigeant pour eux ce qui peut l'être.
- **L'apprenant guidé.** Où reprendre, ce qui est à rendre cette semaine, ce qui est en retard, ce qui reste dans chaque cours : sur le tableau de bord, dans Mes cours et sur chaque cours, sans avoir à le chercher.

Le détail suit.

## Présentation

![Le tableau de bord de l'apprenant : où reprendre, la progression, ce qui est en retard, les formations en cours](screenshots/learner-dashboard.webp)

### Une couleur, une palette accessible

Choisissez une couleur de marque (ou cliquez sur une couleur de votre logo), et si vous le voulez une couleur d'accent : le thème en tire toute la palette et l'ajuste pour que le texte se lise à 4,5:1 au moins, en clair et en sombre, quelles que soient les couleurs. La palette calculée s'affiche sous les réglages, chaque couleur avec son code. L'en-tête peut être blanc, de la couleur de marque ou en dégradé de la couleur de marque à la couleur d'accent ; un en-tête peint par un SCSS personnalisé est repéré et son texte adapté pour rester lisible. Avec IOMAD, chaque entreprise garde ses couleurs, son logo, sa police et son vocabulaire.

![Le réglage de la couleur de marque : les couleurs du logo proposées, le contraste affiché](screenshots/brand-colour.webp)

### L'accessibilité intégrée

- Des préférences d'affichage pour chaque utilisateur, visiteurs compris (bouton « Aa », Alt + A) : texte jusqu'à 200 %, Atkinson Hyperlegible, OpenDyslexic ou Lexend, espacement du texte, lignes plus courtes, contraste renforcé, liens soulignés, focus clavier renforcé, animations réduites, images figées, une règle ou un masque de lecture, la lecture à voix haute avec les voix de l'appareil, affichage clair, sombre, jaune sur noir ou crème. Des profils en un clic (Dyslexie, Basse vision, Concentration, Sans clignotement), avec une fiche « Quel profil choisir ? » à imprimer. Gardées dans le profil ; le bouton indique quand l'affichage est celui de l'utilisateur.

  ![Le panneau « Aa » des préférences d'affichage, en mode clair](screenshots/display-preferences-light.webp)
  ![La même page en mode sombre](screenshots/display-preferences-dark.webp)
  ![Le tableau de bord de l'apprenant en mode sombre](screenshots/dashboard-dark.webp)

- Des pages qui s'adaptent aux téléphones jusqu'à 320 px, un focus toujours visible et jamais caché sous une barre fixe, des cibles de 24 px, une même durée pour toutes les micro-interactions, et aucune quand les animations sont réduites.
- Des raccourcis clavier listés dans une aide ouverte par « ? », que chacun peut désactiver.
- Une déclaration d'accessibilité remplie pas à pas, sur le modèle du pays du site (France : RGAA ; Union européenne : EN 301 549 ; ailleurs : WCAG 2.1 AA), mentionnée sur chaque page ; avec IOMAD, chaque entreprise peut publier la sienne.
- Un vérificateur de contenu pour les formateurs : pendant la saisie, une ligne sous chaque éditeur signale les images sans alternative, les images servant de lien, les liens qui ne disent rien, les tableaux sans en-têtes, les niveaux de titres sautés et les textes longs sans titre, avec un bouton pour montrer chacun ; avant l'enregistrement, il les liste de nouveau. Rien n'est jamais bloqué. Il accompagne le guide « Accessibilité du cours », désactivé par défaut.
- Un guide « Accessibilité du cours » pour les formateurs (désactivé par défaut, pour les organismes tenus aux WCAG 2.1 AA : RGAA en France, EN 301 549 en Europe) :
  - toutes les activités et ressources de Moodle sont lues, en HTML ou en Markdown : pages, devoirs, tests, livres, leçons, ateliers, glossaires, feedbacks, bases de données, contenus H5P… ;
  - les 47 modules d'activité d'autres plugins les plus installés sont connus (Questionnaire, Unilabel, Content Pages, Interactive Video, Booking, Lightbox Gallery, Learning map…), et tout plugin peut donner son contenu au guide par une seule fonction ;
  - les documents déposés dans le cours sont vérifiés (Word, PowerPoint, Excel, LibreOffice, PDF : images sans texte alternatif, documents sans titre ou sans langue, PDF numérisés…) ;
  - les textes dont la couleur ne ressort pas assez sur leur fond, et les passages dans une autre langue sans leur langue indiquée, dans les textes comme dans les documents Word, PowerPoint et LibreOffice Writer ;
  - ce qu'il faut corriger, chaque erreur avec le lien vers son emplacement et sa gravité (bloquante, gênante, mineure), ce qu'il faut confirmer (vidéos, paquets, outils externes) ; un score du cours sur 100 % et ce qu'il faut corriger d'abord ; les images décrites et bien des erreurs corrigées sur place, depuis le guide ; le bilan imprimé ou téléchargé (CSV, Excel, PDF…) ; mis à jour dès qu'une activité change ;
  - les scores de tous les cours sur le tableau de bord de gestion (par catégorie, semaine après semaine, dans un fichier), dans le tableau « Mes cours » des formateurs et dans la barre du mode édition.
  - sans Épure, le même guide existe en plugin local pour n'importe quel thème (Boost, Classic, Boost Union, Moove…) : [local_epurea11y](https://github.com/ericfalcon/moodle-local_epurea11y), sur le [Moodle Marketplace](https://marketplace.moodle.com/plugins/local_epurea11y), avec le même numéro de version qu'Épure. Le thème et le plugin se recopient les points confirmés et les scores : passer de l'un à l'autre ne perd rien.
- Des défauts de Moodle lui-même réparés dans la page, là où un thème le peut : le mois du calendrier avec son titre et ses en-têtes de colonnes, la touche Espace sur les liens faits boutons, « (obligatoire) » dans le libellé d'un champ obligatoire, un nom pour chaque navigation, le choix caché du test tenu hors du clavier… (relevés entre autres par un audit RGAA d'une plateforme Moodle).
- Testé à chaque modification : un pré-audit automatisé (axe-core, WCAG 2.2 A et AA) de 40 pages de Moodle et 24 pages d'IOMAD, chacune en clair, en sombre et sur deux largeurs de téléphone, et une matrice qui croise couleurs de marque, préférences d'affichage, usage au clavier et couleurs des entreprises IOMAD.

### Pour les apprenants

- Un tableau de bord qui montre où reprendre, ce qui est à faire cette semaine et ce qui est terminé.
- « Mes cours » par rôle, un catalogue avec une page de présentation des cours, la progression par section, l'activité précédente et suivante sur chaque activité, section précédente et suivante sur la page d'une section, un mode lecture.
- « Ma synthèse » : une page imprimable de leurs cours, progression, activités terminées, notes et attestations, ou un PDF balisé pour les lecteurs d'écran (PDF/UA, avec PHP 8.2 et plus) avec un code de vérification que le destinataire contrôle sur la plateforme. L'apprenant voit ce que verra le destinataire, choisit combien de temps le document est vérifiable, et peut le révoquer ou le supprimer.
- L'aperçu des fichiers du cours (PDF, images, vidéos, documents Word ou PowerPoint) sans quitter la page du cours.
- Une barre de navigation en bas de l'écran sur téléphone, et une application web installable.

![« Mes cours » : les formations en cours avec leur progression et la prochaine activité à faire](screenshots/my-courses.webp)

![Le catalogue des formations : filtres par catégorie, recherche, cartes des cours](screenshots/catalogue.webp)

![Un cours côté apprenant : progression, activités en retard, la prochaine à faire et le bouton Continuer](screenshots/course-learner.webp)

![Une page d'activité : sa place dans le cours, la progression, le mode lecture, les activités précédente et suivante](screenshots/activity-navigation.webp)

<img src="screenshots/phone-dashboard.webp" width="320" alt="Le tableau de bord sur téléphone, avec la barre de navigation en bas de l'écran"> <img src="screenshots/phone-course.webp" width="320" alt="Un cours sur téléphone : la progression, la prochaine activité et le bouton Continuer">

![Les préférences de l'utilisateur, rangées en cartes](screenshots/preferences.webp)

![La page de connexion aux couleurs de la marque](screenshots/login.webp)

### Pour les formateurs et les administrateurs

- Une recherche rapide (Ctrl+K / ⌘K) dans les menus, les cours, les activités et les pages d'administration, les résultats les plus pertinents d'abord, avec une page de tous les résultats ; pour les visiteurs, dans le catalogue, les catégories et les pages publiques.
- Une mise en route proposée à l'administrateur : nom et logo, couleurs, page de connexion à partir d'un modèle par secteur, pied de page, puis déclaration d'accessibilité.
- Des réglages rangés en onglets, un accueil de l'administration plus clair, des formulaires longs avec la liste de leurs sections, les boutons d'enregistrement toujours visibles et l'état de l'enregistrement.
- Un tableau de bord de gestion (Administration du site › Rapports, et pour chaque entreprise IOMAD) : l'activité des 30 derniers jours, les cours les plus suivis, leur achèvement, l'accessibilité des cours.
- Un en-tête de cours pour les formateurs : participants, actifs cette semaine, à corriger, avec des raccourcis, et le mode édition à portée de main sur téléphone.
- Des e-mails aux couleurs de la marque, un modèle d'attestation aux couleurs de la marque pour le plugin Certificate (tool_certificate), utilisable avec l'activité Attestation de formation.

![Un cours côté formateur : participants, actifs cette semaine, à corriger](screenshots/course-teacher.webp)

![Les paramètres d'un cours : ses sections listées sur le côté, les boutons d'enregistrement toujours visibles](screenshots/course-settings.webp)

![L'accueil de l'administration : les tâches courantes en cartes, puis les onglets de l'administration](screenshots/administration.webp)

### Avec IOMAD

Chaque entreprise a ses couleurs, son logo, sa police et son vocabulaire (ici « parcours » pour les cours), sur sa page de connexion, son tableau de bord, ses cours et le tableau de bord IOMAD.

![La page de connexion d'une entreprise, dans sa couleur et sa police](screenshots/iomad-login.webp)

![Le tableau de bord d'un apprenant de l'entreprise](screenshots/iomad-dashboard.webp)

<img src="screenshots/iomad-phone-dashboard.webp" width="320" alt="Le tableau de bord de l'entreprise sur téléphone">

![Un cours de l'entreprise côté formateur](screenshots/iomad-course-teacher.webp)

![Le tableau de bord IOMAD : l'entreprise, ses chiffres et ses tâches en cartes](screenshots/iomad-company-dashboard.webp)

![L'apparence d'une entreprise, par étapes comme les réglages du thème : thème, identité, couleurs](screenshots/iomad-company-appearance.webp)

![Le formulaire d'une entreprise : ses sections listées sur le côté, les boutons d'enregistrement toujours visibles](screenshots/iomad-company-edit.webp)

![La création d'un utilisateur de l'entreprise, avec la même mise en page des formulaires longs](screenshots/iomad-create-user.webp)

### Plusieurs entités, sans IOMAD

Une université ou un groupe sur un Moodle sans IOMAD donne à chaque composante, école ou filiale son apparence : couleurs, logo, en-tête, pages et pied de page. L'entité est une catégorie de cours : ses cours et ses sous-catégories la prennent, comme avec un thème de catégorie ; hors des cours (tableau de bord, Mes cours, profil), les membres de ses cohortes la prennent, comme avec un thème de cohorte. Un utilisateur des cohortes de plusieurs entités choisit la sienne (« Mon entité », dans ses préférences), sinon celle de plus haute priorité ; d'aucune, il voit le site. Il n'y a qu'un Épure pour tout le site : aucune copie du thème à maintenir.

- **Son vocabulaire** : ses mots pour les cours, les étudiants et les enseignants, pour les membres de ses cohortes, partout dans Moodle ; ils suivent l'utilisateur, pas la page, pour que les mots d'une page ne se mélangent jamais.
- **Créer une entité** : dans les paramètres de la catégorie, « Apparence de l'entité » (il faut pouvoir gérer la catégorie). Chaque champ laissé « Comme le site » garde le réglage du site ; un aperçu en direct montre les couleurs pendant la saisie. Le SCSS personnalisé reste celui du site, complété par un CSS par entité que seuls les administrateurs du site modifient.
- **E-mails et page de connexion** : les e-mails aux membres de ses cohortes prennent sa couleur, son logo et son pied de page ; sa page de connexion (`/login/index.php?entity=…`) montre son apparence et ses textes avant la connexion.
- **Le geste habituel marche aussi** : une catégorie dont le thème est Épure devient une entité à compléter, et ses cours s'affichent avec Épure même sur un site sous un autre thème ; une cohorte dont le thème est Épure, dans la catégorie d'une entité, y mène. Épure signale quand « Autoriser les thèmes de catégorie » ou « de cohorte » manque.
- **Page « Entités »** (Présentation › Thèmes) : les entités, les catégories sous Épure sans apparence, et les catégories sous un autre thème (souvent une copie de Boost), avec la création de leur entité à partir de la couleur de leur thème, pour s'en passer.

Avec IOMAD, les entreprises sont les entités : les entités par catégorie n'y sont pas proposées. Détails : [Entités par catégorie et cohorte](docs/Entités-par-catégorie-et-cohorte.md).

### Compatibilité

- Moodle 4.5 à 5.3, IOMAD 4.5 à 5.2, PHP 8.1 à 8.4, PostgreSQL et MariaDB : tous testés en intégration continue (PHPUnit, Behat, contrôles du code). Moodle 6.0 : sa version de développement est testée aussi, chaque semaine, et sur un site. Dès Moodle 5.3, la barre des activités précédente et suivante de Moodle est reprise sur les pages des activités. Formats de cours, activités et autres plugins vérifiés avec Épure, et ce qu'il corrige pour chacun : [docs/Plugins-compatibles.md](docs/Plugins-compatibles.md).
- Facultatif : tool_certificate et mod_coursecertificate pour les attestations.
- Données personnelles : les préférences des utilisateurs, les documents « Ma synthèse » émis et les points d'accessibilité confirmés par les enseignants, exportés et supprimés par l'API de confidentialité (et à la suppression d'un utilisateur) ; les points d'accessibilité confirmés dans un cours sont sauvegardés et restaurés avec lui. Aucun service externe n'est appelé ; les polices sont fournies avec le thème (licence SIL Open Font). Un cookie : `theme_epure_a11y`, les préférences d'affichage « Aa » d'un visiteur non connecté (un an, dans son seul navigateur, rien sur le serveur) ; posé seulement quand le visiteur choisit une préférence, c'est un cookie d'un service qu'il a demandé, exempté de consentement (selon la CNIL), à citer dans la mention des cookies du site.

### À savoir

Un pré-audit automatisé ne remplace pas un audit d'accessibilité manuel : les résultats de votre audit se reportent dans la déclaration d'accessibilité de votre site. Épure est un projet indépendant, sans lien avec Moodle HQ ni IOMAD.

- Documentation : [docs](docs/README.md) ; feuille de route : [ROADMAP.md](ROADMAP.md)
- Changements de chaque version : [CHANGES.md](CHANGES.md) ; quoi faire lors d'une mise à jour : [Mise à jour](#mise-à-jour)
- Support et sécurité : ce qui est pris en charge, comment les versions sont publiées, ce que le thème embarque au-delà de l'apparence et ce qu'il ouvre sans connexion, [docs/Support-et-sécurité.md](docs/Support-et-s%C3%A9curit%C3%A9.md) ; politique de sécurité : [SECURITY.md](SECURITY.md)
- Signaler un problème : <https://github.com/ericfalcon/moodle-theme_epure/issues>

## Installation

1. Copiez le dossier `epure` dans le dossier `theme` de votre Moodle (`public/theme` à partir de Moodle 5.1).
2. Connectez-vous en administrateur et lancez la mise à jour de la base de données.
3. Choisissez Épure dans Administration du site › Apparence › Thèmes.

## Mise à jour

Remplacez le dossier `epure` par celui de la nouvelle version, puis lancez la mise à jour de la base de données (Administration du site › Notifications). Les réglages sont conservés. Pour une plateforme en service (sauvegardes, mode maintenance, ordre des réglages, retour en arrière, plugins tiers, caches et performance), voir [docs/Mise-en-production.md](docs/Mise-en-production.md).

Après chaque mise à jour de Moodle, d'un paquet de langue ou d'Épure :

1. lancez la mise à jour de la base de données, si Moodle la demande ;
2. appliquez à nouveau le vocabulaire (Administration du site › Présentation › Thèmes › Épure : vocabulaire), pour que les nouvelles chaînes de Moodle prennent vos mots ;
3. avec IOMAD, vérifiez que `config.php` ne définit pas un autre gestionnaire de chaînes (`$CFG->customstringmanager`) : il couperait les mots des entreprises. Les réglages du thème et la page du vocabulaire le signalent.

La même liste s'affiche sur la page du vocabulaire et dans l'onglet Identité des réglages du thème.

### Notes de mise à jour

Ce qui change pour un site existant, version par version (tous les changements sont dans [CHANGES.md](CHANGES.md), en anglais) :

- **1.59.13** : aucun nouveau réglage. Le choix des couleurs de « Aa » s'appelle « Couleurs » (c'était « Affichage ») ; en mode édition, un bouton « Accessibilité du cours » au-dessus du contenu du cours ; dans l'application Moodle, le guide de lecture de « Aa », les libellés plus coupés à 200 %, et jaune sur noir partout (sur le site, l'icône du menu et des tiroirs sur téléphone ; la catégorie d'un cours lisible, les textes, icônes et choix des listes restés blancs ou gris en jaune).
- **1.59.12** : aucun nouveau réglage. Dans l'application Moodle, les choix de « Préférences d'affichage » s'appliquent tout de suite, sans le message « n'a pas pu être enregistré ».
- **1.59.11** : aucun nouveau réglage. La feuille de style de l'accessibilité de l'application Moodle (1.59.10) fonctionne sur Moodle 5.0 et suivants.
- **1.59.10** : aucun nouveau réglage. Dans l'application Moodle, les préférences d'affichage « Aa » et, sur iPhone et iPad, la taille du texte du téléphone s'appliquent dans toutes les offres de l'application Moodle, avec ou sans le réglage « Application Moodle aux couleurs de la marque » (l'offre gratuite ignore la feuille de style de l'application).
- **1.59.9** : aucun nouveau réglage. La liste du catalogue commence par « Tout le catalogue » ; « Affichage » à côté de « Aa » jusqu'à 576 pixels, et dans le menu des téléphones ; « Ctrl K » affiché sur le bouton de recherche seulement au survol ou au clavier ; les activités en retard en rouge dans le détail de la progression ; « Pas encore commencé » ou « Aucune activité terminée » plutôt qu'une barre à 0 % ; le rôle sur les cartes de Mes cours seulement avec plusieurs rôles ; l'image du tableau de bord en bandeau sur téléphone ; la recherche rapide des visiteurs répond à une même recherche depuis le cache pendant cinq minutes.
- **1.59.8** : aucun nouveau réglage. Les corrections écrites par le guide « Accessibilité du cours » (alternatives textuelles, cadres, tableaux, liens, titres, couleurs, listes) sont enregistrées comme une modification faite à la main : la date de modification, les journaux et l'application mobile les voient.
- **1.59.7** : aucun nouveau réglage. Section tabs : les sections précédente et suivante ne sont plus affichées deux fois sur la page d'une section. Mode édition : « Ajouter une section », la zone sous le résumé d'une section (Moodle 5.3) et le mode de groupe d'une activité sur téléphone (Moodle 4.5) lisibles en mode sombre ; le crayon pour renommer une activité fait 24 pixels au moins. Sur les petits téléphones, le logo de l'en-tête le quitte plutôt que de rétrécir en une cible trop petite ; la barre de modification groupée masquée n'est plus atteinte au clavier.
- **1.59.6** : aucun nouveau réglage. Téléphones de 320 pixels : l'en-tête avec un logo et les pages avec un grand texte dans « Aa » ne défilent plus de côté ; le mot de passe tapé ou rempli pendant le chargement de la page de connexion est gardé ; un titre sur l'écran de notation, une étiquette pour chaque liste de licence du sélecteur de fichiers, des choix plus grands dans le guide « Accessibilité du cours ». Le pré-audit continu mesure maintenant les téléphones à leur vraie largeur.
- **1.59.5** : aucun nouveau réglage. Les tableaux du tableau de bord de gestion donnent le nom abrégé et la catégorie des cours, le chemin des catégories, et avec IOMAD l'entreprise (le campus) de chacun ; les « & » des noms ne s'affichent plus « &amp; ».
- **1.59.4** : aucun nouveau réglage. La fenêtre de choix du type d'une nouvelle question tient entière dans l'écran, ses boutons à portée, sur ordinateur comme sur téléphone.
- **1.59.3** : aucun nouveau réglage. Avec IOMAD, quand le site n'utilise pas Épure, la fiche d'une entreprise rappelle que les réglages d'Épure du site s'appliquent aussi à une entreprise en Épure, avec un lien vers ces réglages. Les logos blancs restent visibles dans le menu des entreprises de l'en-tête et sur la page de connexion, et le menu principal de l'en-tête ne déborde plus sous l'en-tête.
- **1.59.2** : aucun nouveau réglage. Dans l'application Moodle (réglage « Application Moodle aux couleurs de la marque ») : sur iPhone et iPad, le texte suit la taille choisie dans les réglages du téléphone, et la taille de « Aa » s'ajoute à celle des réglages de l'application au lieu de la remplacer ; les lecteurs audio prennent la largeur de la page. Les logos blancs restent visibles sur les fonds clairs (menu de navigation des téléphones, tableau de bord IOMAD), et le logo du menu garde la hauteur de l'en-tête. Sur téléphone, toute la fenêtre du sélecteur de fichiers défile, son bouton compris. Le texte de l'en-tête se lit sur le fond que lui donne le CSS personnalisé d'une entreprise IOMAD, et le formulaire de l'entreprise montre le contraste sous ce CSS. La page Vocabulaire ne s'arrête plus sur une erreur avec MySQL et MariaDB quand les tables du site n'ont pas toutes le même interclassement.
- **1.59.1** : aucun nouveau réglage. La page de la messagerie affiche son titre « Messages » ; la photo et le bouton « Message » de l'en-tête, invisibles mais atteignables au clavier, sont retirés.
- **1.59.0** : aucun nouveau réglage. Une nouvelle capacité, theme/epure:configure, donnée à aucun rôle : les réglages d'Épure pour un rôle de votre choix, sans le reste de l'administration (avec moodle/my:configsyspages ou moodle/tag:manage, que Moodle demande pour lire les réglages des thèmes).
- **1.58.4** : aucun nouveau réglage. Sur téléphone, les tiroirs (blocs, index du cours) s'arrêtent au-dessus de la barre de navigation, qui masquait leurs dernières lignes ; le logo de la page de connexion se place à gauche du titre, plus petit ; les titres des blocs faits d'un seul long mot se coupent au lieu de dépasser du tiroir (texte à 200 %) ; le nom de l'utilisateur (« Utilisateur connecté ») et le mois du bloc calendrier ne sont plus plus gros que le titre de leur bloc ; la vérification en direct de l'accessibilité aussi sous l'éditeur du bloc texte (formulaires dans une fenêtre).
- **1.58.3** : aucun nouveau réglage. Le bloc calendrier dans le tiroir des blocs d'un téléphone : les noms des mois ne chevauchent plus le titre. La page de connexion en deux colonnes : le logo ne s'affiche plus en double à partir de Moodle 5.2, et il est plus grand.
- **1.58.2** : aucun nouveau réglage. Les couleurs que Moodle, Bootstrap et les plugins fixent pour une page blanche (résumés des sections de Moodle 5.x, citations, badges, alertes, tableaux, Edwiser, Designer) lisibles dans tous les affichages.
- **1.58.1** : aucun nouveau réglage. Les citations lisibles en mode sombre.
- **1.58.0** : aucun nouveau réglage ; mettez le site à jour. « Marquer comme fait » dans les cartes des activités précédente et suivante. Moodle 5.3 et 6.0 : leur barre des activités précédente et suivante prend la place des cartes ; prêt pour Moodle 6.0, la barre de navigation des téléphones reste en dessous.
- **1.57.0** : un nouveau réglage avec IOMAD, « Le CSS personnalisé des entreprises » (onglet Cours), coché par défaut. Le CSS personnalisé des entités et des entreprises IOMAD ne peut plus envoyer le contenu de la page vers un autre site (@import et adresses d'autres sites retirés).
- **1.56.0** : aucun nouveau réglage ; mettez le site à jour. Section tabs : « Continuer » mène là où l'apprenant s'était arrêté (Section tabs 1.4), et sur téléphone la barre de navigation propose la section précédente et la suivante. Le titre d'un lien ne reprend plus ses textes masqués.
- **1.55.0** : aucun nouveau réglage ; mettez le site à jour. Jaune sur noir prioritaire partout, par-dessus les couleurs de la marque, des entités, des entreprises, des cours et des plugins ; les préférences d'affichage « Aa » aussi dans les cadres de la page (éditeur, H5P, SCORM) et dans l'application Moodle, avec leur page dans son menu. Section tabs : la couleur d'un cours lisible dans tous les affichages. Couleurs forcées de Windows. Tests dans Firefox, WebKit (Safari, iPhone) et des 47 activités d'autres plugins les plus installées.
- **1.54.0** : aucun nouveau réglage ; mettez le site à jour. Entités : le choix de l'utilisateur (« Mon entité ») et une priorité pour les rattachements multiples, les e-mails, une page de connexion et un CSS par entité. Aperçu en direct des couleurs dans les réglages, les entités et les entreprises IOMAD. Formats de cours d'autres plugins testés (Grid, Collapsed Topics, Flexible Sections, Tiles, Section tabs) et leurs défauts réparés. Guide de contribution et page « Réparations de Moodle ».
- **1.53.0** : aucun nouveau réglage ; mettez le site à jour. Plusieurs entités sans IOMAD : une apparence par catégorie (couleurs, logo, en-tête, pages, pied de page) et son vocabulaire, pour ses cours et les membres de ses cohortes, sans copie du thème ; Épure reconnaît les catégories et cohortes dont le thème est Épure, et aide à quitter les copies de thèmes de catégorie (page « Entités »). L'aperçu des fichiers s'ouvre aussi en affichage « Automatique » (c'était déjà le cas, la documentation disait le contraire).
- **1.52.1** : aucun nouveau réglage ; mettez le site à jour. Le guide « Accessibilité du cours » lit les contenus H5P comme les paquets SCORM (vidéos sans sous-titres, sons, textes, types qu'une partie des apprenants ne peut pas utiliser), et repère les noms de sections qui ne disent rien, renommées dans le guide. « Aa » : la règle et le masque de lecture fonctionnent sur les écrans tactiles.
- **1.52.0** : aucun nouveau réglage ; mettez le site à jour. « Ce que couvre Épure » donne la grille entière du référentiel du pays (106 critères du RGAA, EN 301 549, WCAG 2.2), avec qui répond à chacun et son état dans le pré-audit de référence, à télécharger ; d'autres défauts de Moodle réparés dans la page ; contraste renforcé à 7:1.
- **1.51.1** : aucun nouveau réglage ; mettez le site à jour. Mode sombre : les encadrés, lignes et liens restés clairs sur certaines pages de Moodle (mises à jour de plugins, rapports, visites guidées, événements, liens du pied de page) sont sombres.
- **1.51.0** : aucun nouveau réglage ; mettez le site à jour. Le texte du pied de page, du site et des entreprises IOMAD, s'écrit dans l'éditeur de Moodle (colonnes, liens, images) ; les textes écrits en Markdown deviennent du HTML à la mise à jour.
- **1.50.2** : une nouvelle préférence d'affichage du panneau « Aa », désactivée par défaut (et son réglage de l'affichage par défaut du site) : le focus clavier renforcé. Graphiques nommés, focus rendu après une fenêtre, listes écrites à la main, longues adresses en guise de lien et textes en majuscules repérés par le vérificateur et le guide ; listes faites et tableaux marqués de mise en page en un clic.
- **1.50.1** : aucun nouveau réglage ; mettez le site à jour. De plus petits défauts de Moodle réparés dans la page : session maintenue pendant la rédaction, minuteur des tests annoncé, titres de page manquants, nouvelles fenêtres, champs de données personnelles, titres des liens, colonnes triées, navigation des tests, cadres H5P, actions répétées des tableaux.
- **1.50.0** : aucun nouveau réglage ; mettez le site à jour. D’autres défauts de Moodle réparés dans la page : libellés masqués donnés en titre, listes qui mettent la page à jour qui le disent, liens devenus boutons, messages d’état annoncés.
- **1.49.1** : aucun nouveau réglage ; mettez le site à jour. Le guide lit les paquetages IMS comme les paquets SCORM.
- **1.49.0** : aucun nouveau réglage ; mettez le site à jour. Le guide « Accessibilité du cours » lit les paquets SCORM (Storyline, Rise, pages HTML) : images et boutons sans texte alternatif utile, sons sans sous-titres, documents ; l’outil est nommé, avec ses conseils.
- **1.48.2** : aucun nouveau réglage ; mettez le site à jour. Le score d’accessibilité d’un cours arrondi à l’inférieur : 100 % seulement quand il ne reste aucune erreur.
- **1.48.1** : aucun nouveau réglage ; mettez le site à jour. Le lien vers « Épure et les données personnelles » dans Présentation › Thèmes et dans la carte « Présentation » de l’accueil de l’administration.
- **1.48.0** : aucun nouveau réglage ; mettez le site à jour. La page publique « Épure et les données personnelles » (`/theme/epure/dataprotection.php`), pour le délégué à la protection des données.
- **1.47.0** : aucun nouveau réglage ; mettez le site à jour. Deux capacités pour le guide « Accessibilité du cours » (clonées de « Modifier les paramètres du cours » : rien ne change tant qu’un rôle n’est pas modifié), l’état du calcul des scores dans le tableau de bord de gestion, la page publique « Ce que couvre Épure » (`/theme/epure/coverage.php`), et les pages d’accessibilité du thème dans une catégorie « Accessibilité (Épure) » des rapports et dans les tâches courantes de l’administration.
- **1.46.0** : aucun nouveau réglage ; mettez le site à jour. Le texte d’un PDF dans l’aperçu des fichiers (« Afficher le texte ») et sous un PDF affiché dans la page d’une ressource, lu à voix haute par « Aa » ; lu par une bibliothèque fournie (smalot/pdfparser).
- **1.45.0** : aucun nouveau réglage ; mettez le site à jour. La lecture à voix haute de « Aa » lit les encadrés de C4L (« Concept clé », « Astuce »…) et les autres textes écrits sans paragraphe, chaque encadré avec son nom, et le texte alternatif des images.
- **1.44.0** : aucun nouveau réglage ; mettez le site à jour. Les points d’accessibilité confirmés dans le guide d’un cours sont sauvegardés et restaurés avec le cours (qui les a confirmés, avec les utilisateurs).
- **1.43.0** : aucun nouveau réglage ; mettez le site à jour. Des défauts de Moodle relevés par un audit RGAA réparés dans la page : le tableau du mois du calendrier a un titre et des en-têtes de colonnes ; la touche Espace actionne les liens faits boutons ; un champ obligatoire dit « (obligatoire) » dans son libellé ; les navigations sans nom en reçoivent un ; la recherche de « Mes cours » a un libellé visible.
- **1.42.0** : aucun nouveau réglage ; mettez le site à jour. « Aa » indique quand l’affichage est celui que l’utilisateur a choisi (un point, « personnalisées » dans son nom) ; une fiche « Quel profil choisir ? » à imprimer ou à donner (`/theme/epure/profiles.php`).
- **1.41.0** : aucun nouveau réglage ; mettez le site à jour. Le PDF de « Ma synthèse » est balisé pour les lecteurs d’écran (PDF/UA-1), avec PHP 8.2 et plus (une bibliothèque fournie, tc-lib-pdf) ; avec PHP 8.1, comme avant.
- **1.40.0** : aucun nouveau réglage ; mettez le site à jour. Avec IOMAD, chaque entreprise peut publier sa propre déclaration d’accessibilité (profil de l’entreprise › Apparence › Pied de page) ; ses utilisateurs, sa page de connexion et son adresse l’affichent.
- **1.39.0** : aucun nouveau réglage ; mettez le site à jour. Le score d’accessibilité de chaque cours dans le tableau « Mes cours » des enseignants et dans la barre du mode édition ; l’accessibilité de tous les cours dans un fichier, depuis le tableau de bord de gestion.
- **1.38.0** : aucun nouveau réglage ; mettez le site à jour. Le tableau de bord de gestion : l’accessibilité de tous les cours, par catégorie, semaine après semaine, lue chaque nuit par une nouvelle tâche planifiée (et gardée dans une nouvelle table).
- **1.37.0** : aucun nouveau réglage ; mettez le site à jour. Accessibilité du cours : la gravité de chaque problème (bloquant, gênant, mineur), un score du cours, « À corriger en premier » et un filtre.
- **1.36.0** : aucun nouveau réglage ; mettez le site à jour. « Aa » : lecture à voix haute avec les voix de l’appareil, et pour les visiteurs aussi (gardé dans leur navigateur, page de connexion comprise). Accessibilité du cours : titres vides, textes qui bougent, ordre de la touche Tab à part, identifiants en double.
- **1.35.0** : aucun nouveau réglage ; mettez le site à jour. « Aa » : profils (dyslexie, basse vision, concentration, sans clignotement), texte jusqu’à 200 %, règle ou masque de lecture, couleurs jaune sur noir et crème, police Lexend ; le réglage « Bouton Aa » prévient quand local_accessibility, local_a11y ou local_accessibilitywidget est installé.
- **1.34.2** : aucun nouveau réglage ; mettez le site à jour. Le cercle de « Moodle travaille » tourne dans Chrome pendant l’attente de la page suivante ; avec moins d’animations demandées, il avance d’un quart de tour chaque seconde.
- **1.34.1** : aucun nouveau réglage ; mettez le site à jour. Le numéro de version sous forme de date, comme le demande l’annuaire des plugins de Moodle.
- **1.34.0** : aucun nouveau réglage ; mettez le site à jour. Accessibilité du cours : donnez un texte aux liens vagues, remettez les niveaux de titres dans l’ordre et retirez les couleurs trop peu contrastées sur place.
- **1.33.0** : aucun nouveau réglage ; mettez le site à jour. Accessibilité du cours : titrez les cadres, dites où mènent les liens d’images et marquez l’en-tête des tableaux sur place.
- **1.32.0** : aucun nouveau réglage ; mettez le site à jour. Accessibilité du cours : renommez sur place une activité dont le nom est partagé ou ne dit rien.
- **1.31.1** : aucun nouveau réglage ; mettez le site à jour. Sur Moodle 5.3, les liens de l’en-tête et l’interrupteur « Mode d’édition » lisibles sur un en-tête coloré par le SCSS personnalisé du thème.
- **1.31.0** : aucun nouveau réglage ; mettez le site à jour. Avec IOMAD, le tableau de bord de gestion de chaque entreprise, depuis le tableau de bord IOMAD ; qui voit toutes les entreprises en choisit une dans une liste.
- **1.30.0** : aucun nouveau réglage ; mettez le site à jour. Un tableau de bord de gestion (Administration du site › Rapports) : l'activité des 30 derniers jours comparée aux 30 jours précédents, les cours les plus suivis, l'achèvement des cours.
- **1.29.0** : aucun nouveau réglage ; mettez le site à jour. Les pages de réglages de l'administration sont en cartes, une par titre.
- **1.28.0** : aucun nouveau réglage ; mettez le site à jour. Pendant une tentative de test, le panneau des questions indique combien de questions sont répondues, sur combien.
- **1.27.0** : aucun nouveau réglage ; mettez le site à jour. La barre des boutons d'enregistrement des formulaires longs indique si les modifications sont enregistrées, ou les champs à corriger, annoncé aux lecteurs d'écran.
- **1.26.0** : aucun nouveau réglage ; mettez le site à jour. La progression des sections et de la bannière d'un cours suit une activité marquée comme faite sur la page, sans rechargement.
- **1.25.0** : aucun nouveau réglage ; mettez le site à jour. Après chaque mise à jour, l'accueil de l'administration présente les nouveautés depuis la version installée avant.
- **1.24.0** : deux nouvelles préférences d'affichage du panneau « Aa », désactivées par défaut (et deux réglages de l'affichage par défaut du site) : arrêter les images animées, toujours montrer les barres de défilement.
- **1.23.0** : aucun nouveau réglage ; mettez le site à jour. Des touches de navigation (activité ou section suivante et précédente, tableau de bord, « Mes cours », calendrier, « À faire »), désactivées par défaut, que chacun active dans l'aide des raccourcis.
- **1.22.0** : aucun nouveau réglage ; mettez le site à jour. Une page « À faire » pour les apprenants : leurs activités restantes dans tous leurs cours, groupées par échéance et filtrables par cours et par période.
- **1.21.0** : aucun nouveau réglage ; mettez le site à jour. L'aperçu des fichiers montre le texte des documents bureautiques (Word, PowerPoint, Excel, LibreOffice) : titres, listes, tableaux, diapositives et feuilles. La mise en route d'Épure affiche les onglets des réglages du thème eux-mêmes ; avec IOMAD, chaque entreprise a la sienne, proposée à ses gestionnaires sur le tableau de bord d'IOMAD.
- **1.20.0** : aucun nouveau réglage ; mettez le site à jour. Les activités ajoutées depuis la dernière visite d'un apprenant sont marquées « Nouveau » sur la page du cours, et comptées sur sa carte.
- **1.19.0** : aucun nouveau réglage ; mettez le site à jour. Les fichiers d'un cours (PDF, image, vidéo, son, texte) s'ouvrent dans un aperçu sur la page du cours, avec les fichiers précédent et suivant.
- **1.18.0** : aucun nouveau réglage ; mettez le site à jour. Le tableau des cours que l'on anime dans « Mes cours » ; la mise en route d'Épure, proposée une fois sur l'accueil de l'administration (y compris sur un site déjà réglé : « Ne plus proposer » la ferme).
- **1.17.2** : aucun nouveau réglage. Les badges du système de design de Moodle (dates des activités de Moodle 6.0) lisibles en mode sombre.
- **1.17.1** : aucun nouveau réglage. Sous Moodle 5.3, les modes de couleur expérimentaux de Boost sont ignorés sur les pages d'Épure, dont le mode sombre décide.
- **1.17.0** : aucun nouveau réglage ; mettez le site à jour. Les widgets de Moodle (test, formulaires, évaluation, carnet de notes) dans le pré-audit, corrigés là où le thème le peut ; une régression visuelle dans les tests.
- **1.16.0** : aucun nouveau réglage ; mettez le site à jour. Le guide vérifie les couleurs et les langues des textes, exporte son bilan et décrit les images sur place.
- **1.15.2** : aucun nouveau réglage.
- **1.15.1** : aucun nouveau réglage ; mettez le site à jour (un nouveau cache).
- **1.15.0** : aucun nouveau réglage ; mettez le site à jour pour que Moodle lise le nouvel observateur d'Épure (ou purgez les caches).
- **1.14.0** : aucun nouveau réglage. Le guide juge aussi Learning map, Lightbox Gallery et Mindmap.
- **1.13.0** : aucun nouveau réglage ; mettez le site à jour pour que Moodle lise les nouveaux hooks d'Épure (ou purgez les caches).
- **1.12.0** : aucun nouveau réglage. Le SCSS personnalisé peut utiliser les jetons `--epure-motion`, `--epure-ease` et `--epure-lift`, que la réduction des animations annule.
- **1.11.0** : aucun nouveau réglage ; une nouvelle tâche planifiée (effacer le contenu des documents « Ma synthèse » expirés). Les documents émis avant gardent une validité sans limite, et peuvent désormais être révoqués ou supprimés par leur apprenant.
- **1.10.0** : aucun nouveau réglage. Le guide « Accessibilité du cours » lit les 44 modules d'autres plugins les plus installés (annuaire de Moodle, par installations), à partir de leurs tables telles qu'elles sont publiées.
- **1.9.0** : aucun nouveau réglage. Le guide « Accessibilité du cours » couvre tous les modules de Moodle (aussi ateliers, glossaires, feedbacks, bases de données), fait confirmer le contenu des paquets et outils externes, et liste les modules d'autres plugins ; un plugin peut faire lire son contenu (docs/Accessibilité.md).
- **1.8.0** : aucun réglage ne change. IOMAD 5.0 est testé ; le champ du SCSS personnalisé donne une vérification partielle pour un fond d'en-tête transparent ou en variable ; le guide lit les textes en Markdown.
- **1.7.0** : aucun nouveau réglage. La couleur de l'en-tête a un troisième choix, un dégradé de la couleur de marque vers la couleur d'accent ; un en-tête peint par le SCSS personnalisé reçoit le texte et les icônes de la couleur qui s'y lit, et le champ du SCSS dit le contraste obtenu ; la palette calculée s'affiche sous les couleurs.
- **1.6.2** : aucun réglage ne change. Le lecteur SCORM ne déborde plus sur les activités précédente et suivante ; le tiroir blanc des téléphones montre le logo pour fond clair.
- **1.6.1** : aucun réglage ne change. La page d'une section mène aux sections précédente et suivante, et à l'activité suivante.
- **1.6.0** : aucun nouveau réglage. **La déclaration d'accessibilité suit le pays par défaut du site** (paramètres de localisation) : modèle français en France ou sans pays, modèle européen (EN 301 549) dans le reste de l'UE et de l'EEE, WCAG 2.1 AA ailleurs. Vérifiez ce pays avant de publier.
- **1.5.3** : aucun réglage ne change. En mode sombre, les boutons des tiroirs prennent la couleur de marque, et les contours des champs et des boutons secondaires atteignent 3:1.
- **1.5.2** : aucun nouveau réglage. **Le vérificateur de contenu suit désormais le réglage « Accessibilité du cours »** (onglet Accessibilité, désactivé par défaut) : un site qui le veut sans avoir activé le guide active ce réglage.
- **1.5.1** : aucun réglage ne change. Sur téléphone, le bandeau du cours donne le mode édition à ses enseignants, et l'en-tête garde son interrupteur à l'écran quoi qu'y ajoutent les plugins (Boost dark, Moodle Adminer).
- **1.5.0** : aucun réglage ne change. Le guide « Accessibilité du cours » lit les documents Word, PowerPoint, Excel et LibreOffice et les PDF déposés dans les cours ; un nouveau cache `documentcheck` garde ce qu'il trouve, par contenu de fichier.
- **1.4.1** : aucun réglage ne change. Les documents avec macros et les fichiers RTF sont des documents à confirmer.
- **1.4.0** : aucun réglage ne change. Une ligne sous chaque éditeur indique les défauts d'accessibilité pendant la saisie ; le guide « Accessibilité du cours » donne chaque défaut avec son chapitre, sa page ou sa question. Le mode lecture des activités est mis de côté en mode édition.
- **1.3.0** : aucun réglage ne change. La touche « ? » ouvre l'aide des raccourcis clavier ; chaque utilisateur peut désactiver la touche dans cette fenêtre (nouvelle préférence `theme_epure_shortcuts`).
- **1.2.0** : aucun réglage ne change. La recherche rapide est aussi proposée aux visiteurs non connectés et aux invités (sur un site ouvert sans connexion), avec un service web public `theme_epure_quick_search_public` qui répond ce qu'un visiteur voit : les cours du catalogue, les catégories et les pages publiques.
- **1.1.0** : un nouveau réglage, **Accessibilité du cours** (onglet Accessibilité), désactivé par défaut. La mise à jour crée la table `theme_epure_a11ycheck` (les points confirmés par les enseignants) et deux caches. Le pense-bête `theme/epure/checklist.php` est ouvert sans connexion.
- **1.0.2** : aucun réglage ne change. La mise à jour crée la table `theme_epure_summary` (les documents « Ma synthèse » émis en PDF), et la page de vérification `theme/epure/verify.php` est ouverte sans connexion. La chaîne `quicksearch_searching` est retirée, car elle n'est plus affichée.
- **1.0.0** : le plugin a rejoint son propre dépôt, [moodle-theme_epure](https://github.com/ericfalcon/moodle-theme_epure), le plugin à sa racine. Le dossier reste `theme/epure` et les réglages sont conservés ; téléchargez les nouvelles versions depuis ses releases.
- **0.28.5** : les choix du style des coins s'appellent « Peu arrondis (coins presque droits) », « Moyennement arrondis » et « Très arrondis » au lieu de « Net », « Doux » et « Arrondi ». Les valeurs enregistrées ne changent pas.
- **0.26.0** : les réglages sont rangés en onglets (Identité, Navigation, Cours, Accessibilité, Apparence, Mobile, Page de connexion, Pied de page, Réglages avancés). Leurs noms et leurs valeurs enregistrées ne changent pas.
- **0.22.0** : les réglages sont présentés dans un autre ordre (identité de la marque, typographie et affichage, pages et navigation…), sans être renommés.
- L'ancien plugin compagnon « Outils Épure » (`local_epure`) : le thème a repris ses réglages. Désinstallez-le dans Administration du site › Plugins › Vue d'ensemble des plugins ; la page du vocabulaire le signale tant qu'il est installé.

## Réglages

Administration du site › Apparence › Thèmes › Épure.

Les réglages sont rangés par sujet en onglets : Identité, Navigation, Cours, Accessibilité, Apparence, Mobile, Page de connexion, Pied de page et Réglages avancés. Les réglages gardent leur nom d'une version à l'autre ; quand l'un est déplacé ou renommé, les [notes de mise à jour](#notes-de-mise-à-jour) l'indiquent.

### Identité

Les logos viennent en premier : leurs couleurs sont ensuite proposées pour la couleur de marque, juste en dessous.

| Réglage | Effet |
|---|---|
| Logo | Affiché dans l'en-tête et sur la page de connexion. Les fonds transparents sont pris en charge (SVG, PNG, WebP). Sans logo, ceux d'Apparence › Logos sont utilisés. |
| Logo pour l'en-tête en couleur | Facultatif : une version lisible sur la couleur de marque, souvent blanche sur fond transparent. |
| Logo pour téléphone | Facultatif : une version petite ou carrée du logo, affichée dans l'en-tête des téléphones à côté du bouton de menu, là où Moodle n'affiche aucun logo. |
| Favicon | Facultatif : l'icône du site dans les onglets des navigateurs et les favoris (ICO, PNG ou SVG). Sans elle, celle de Présentation › Logos. |
| Couleur de marque | Toute la palette en est déduite : survols, fonds teintés, couleur des liens. Les couleurs sont ajustées automatiquement pour respecter les contrastes AA des WCAG 2.2, et le contraste obtenu est affiché sous le réglage. |
| Couleur d'accent | Facultative : la couleur des barres de progression et des sections terminées, pour les distinguer de la couleur de marque. Vide : la couleur de marque. Avec IOMAD, une entreprise qui a sa propre couleur la garde partout. |
| Couleur de l'en-tête | Blanc avec soulignement de la couleur de marque, rempli de la couleur de marque, ou dégradé de la couleur de marque vers la couleur d'accent. Les textes et icônes prennent la couleur la plus lisible ; sur un dégradé, celle qui se lit sur ses deux extrémités, ajustées au minimum pour atteindre 4,5:1. |

Sous la couleur de marque, le thème propose les **couleurs du logo**, y compris les couleurs d'accent qui occupent peu de place (lettrage fin, petit emblème), et celles d'un logo tout juste déposé plus haut, avant même l'enregistrement : cliquez sur une pastille, ou directement sur un point du logo (pipette), puis enregistrez. Seuls les codes hexadécimaux sont acceptés, car la palette accessible en est calculée.

L'onglet se termine par les **e-mails** aux couleurs de la marque (voir E-mails aux couleurs de la marque) et un lien vers la page « Épure : vocabulaire ».

### Navigation

| Réglage | Effet |
|---|---|
| Barre principale | Le menu principal de Moodle et les éléments du menu personnalisé, réglés dans Présentation › Réglages thème avancés (l'onglet y mène). |
| Recherche rapide | La fenêtre de recherche de l'en-tête, Ctrl+K (voir Recherche rapide). |
| Fil d'Ariane | Le chemin de la page au-dessus de son titre : affiché, affiché sur les grands écrans seulement, ou masqué. |
| Menu utilisateur | Des liens s'ajoutent dans Présentation › Réglages thème avancés (Éléments du menu utilisateur) ; l'onglet y mène. |

### Cours

| Réglage | Effet |
|---|---|
| Mes cours par rôle | Voir Page Mes cours. |
| Toutes les entreprises dans Mes cours (IOMAD) | Décoché : comme IOMAD, seulement les cours de l’entreprise où l’utilisateur est connecté. Coché : un apprenant de plusieurs entreprises voit tous ses cours, ceux de ses autres entreprises avec le nom de l’entreprise, et chaque cours s’ouvre dans son entreprise (à ses couleurs, son activité comptée pour elle). Pas pour les gestionnaires ni les administrateurs. |
| Catalogue des cours | Voir Catalogue des cours. |
| Bannière des cours | Voir Page de cours. |
| Progression des sections | Sur la page du cours, combien de ses activités l'apprenant a terminées dans chaque section et sous-section. |
| Aperçu de l'apprenant sur le tableau de bord | Voir Tableau de bord de l'apprenant. |
| Icônes d'activités | Dans la couleur de marque (par défaut), dans les couleurs de Moodle, une par type d'activité (évaluation, contenu, communication…), ou masquées pour des pages de cours plus sobres (le sélecteur d'activités les garde). Avec IOMAD, chaque entreprise peut faire un autre choix. |
| Pages d'activité | La bande en haut et les activités précédente et suivante (voir Pages d'activité). |

### Accessibilité

Les **préférences d'affichage** : le bouton « Aa » de l'en-tête peut être désactivé, et l'affichage par défaut du site se règle pour les visiteurs et pour les utilisateurs qui n'ont pas choisi le leur (voir Accessibilité). Le guide **Accessibilité du cours** pour les enseignants, désactivé par défaut. Puis la **déclaration d'accessibilité**.

### Apparence

| Réglage | Effet |
|---|---|
| Police | Polices fournies : IBM Plex Sans, Inter, Source Sans 3, Figtree, Lato, et pour la lisibilité Atkinson Hyperlegible, Lexend, OpenDyslexic. Ou votre propre police téléversée. |
| Police téléversée | Nom de la police et fichiers `.woff2` ou `.woff` (normal obligatoire, gras facultatif). Vérifiez que la licence de la police autorise l'usage sur un site web. |
| Arrondis | Peu arrondis (coins presque droits), moyennement arrondis (par défaut) ou très arrondis : cartes, boutons, champs, pastilles, et sections et activités des pages de cours, chaque niveau un peu moins arrondi que celui qui le contient (section, puis activités et sous-sections, puis activités d'une sous-section). Avec « Peu arrondis », les pastilles deviennent des rectangles aux coins adoucis. |
| Densité | Confortable, ou compacte : moins d'espace autour et entre les éléments, pour plus de contenu à l'écran. |
| Mode sombre | Jamais, automatique comme l'appareil, ou toujours. |

Toutes les polices sont servies par votre propre site. Le thème ne fait **aucun appel à Google Fonts** ni à un autre service externe.

### Mobile

| Réglage | Effet |
|---|---|
| Barre de navigation mobile | Voir Barre de navigation mobile. |
| Blocs sur téléphone | Dans leur tiroir, ouvert par un bouton sur le côté de l'écran, ou masqués, pour des pages réduites à leur contenu. |
| Tableau de bord sur téléphone | La vue d'ensemble de l'apprenant et les blocs, ou la vue d'ensemble seule. |
| Application Moodle aux couleurs de la marque | Voir Application Moodle. |
| Application web installable | Désactivée par défaut ; avec son nom et son icône (voir Application web installable). |

### Page Mes cours

Les cours que vous **animez** et ceux que vous **suivez** sont présentés en deux sections (« Formations que j'anime », « Formations que je suis », avec vos mots de vocabulaire). Avec un seul rôle, la page affiche une liste unique.

| Carte d'un cours suivi | Carte d'un cours animé |
|---|---|
| Progression, prochaine activité à faire, prochaine échéance, bouton Commencer / Continuer / Revoir, mention Terminé | Bandeau et badge de rôle, participants, apprenants actifs cette semaine, devoirs à corriger, accès directs Participants, Notes, Paramètres |

Les cours que vous animez s'affichent en **cartes** ou en **tableau** (bouton Cartes / Tableau, choix gardé dans vos préférences) : apprenants, actifs cette semaine, à relancer (sans accès au cours depuis 14 jours), achèvement des apprenants, à corriger, prochaine échéance. Chaque colonne se trie au clavier ; sur téléphone, chaque ligne devient une carte ; le tableau se télécharge (CSV, Excel, ODS, PDF…).

Une recherche (insensible aux accents) et des filtres En cours, À venir, Passés complètent la page. Les cours favoris viennent en premier, puis les plus récemment consultés ; les cours que vous avez masqués restent masqués. Un enseignant est reconnu à sa capacité de voir toutes les notes du cours (`moodle/grade:viewall`). Avec IOMAD, qui remplace le bloc de Moodle par le sien (« Mes cours » avec les onglets disponibles, en cours, terminés), la même présentation s'applique, avec en plus une section « Formations disponibles » et le bouton de téléchargement des certificats d'IOMAD. Réglage « Mes cours par rôle » (onglet Cours) : décochez pour retrouver le bloc de Moodle ou d'IOMAD.

### Page de connexion

| Réglage | Effet |
|---|---|
| Disposition | Écran partagé : un visuel de la couleur de marque à côté du formulaire de Moodle (sur téléphone, seul le formulaire s'affiche). Ou formulaire centré. |
| Accroche et texte d'accompagnement | Affichés sur le visuel. Sans accroche, une phrase par défaut est utilisée. |
| Image de fond | Facultative. Un voile de la couleur de marque est posé dessus, avec l'opacité nécessaire pour que le texte reste lisible (contraste AA) quelle que soit l'image. |

Le formulaire lui-même reste celui de Moodle : il suit chaque version (4.5 à 5.3) et les méthodes d'authentification configurées.

### Avec IOMAD

Épure applique l'apparence que vous définissez pour chaque entreprise dans IOMAD (Tableau de bord IOMAD › Modifier l'entreprise › Apparence) :

| Réglage IOMAD de l'entreprise | Effet dans Épure |
|---|---|
| Couleur des titres (à défaut, couleur des liens) | Devient la couleur de marque de l'entreprise : la palette accessible est recalculée pour elle (en-tête, boutons, liens, contrastes AA). |
| Logo de l'entreprise | Remplace le logo d'Épure pour les utilisateurs de l'entreprise, dans l'en-tête des téléphones aussi. |
| CSS personnalisé | Ajouté aux pages des utilisateurs de l'entreprise. |

Ces réglages s'appliquent aux utilisateurs rattachés à l'entreprise, et à l'administrateur qui a sélectionné l'entreprise dans le tableau de bord IOMAD. Seuls les codes couleur hexadécimaux sont pris en compte. La couleur principale (fond de page) d'IOMAD n'est pas appliquée, pour préserver la lisibilité.

**Tableau de bord IOMAD** : le tableau de bord d'IOMAD garde ses actions, ses onglets et ses droits, mais Épure en change la présentation :

- l'entreprise sélectionnée en en-tête, avec son logo, un accès direct à sa catégorie de cours et à ses sous-catégories (page de gestion pour qui gère les cours, liste des cours sinon), lien repris en tête de l'onglet Cours, et le sélecteur d'entreprise à côté ;
- les chiffres clés de l'entreprise : utilisateurs (et actifs cette semaine), cours, licences utilisées sur celles attribuées, achèvements des 30 derniers jours ; chacun mène à la page d'IOMAD correspondante ;
- des onglets sobres, soulignés de la couleur de marque, qui défilent sur mobile ;
- les actions en cartes, **regroupées par intention** dans chaque onglet : Créer, Paramétrer, Gérer, Importer et exporter, Suivre ;
- la palette de l'entreprise à la place des couleurs fixes d'IOMAD, et des onglets accessibles aux lecteurs d'écran.

**Gérer les cours** (paramètres IOMAD des cours) : le tableau d'IOMAD gagne une colonne **Catégorie**, après celle du cours, avec le chemin complet de sa catégorie (par exemple « Clinique des Tilleuls / Soins infirmiers »).

**Tout se règle dans la fiche de l'entreprise** (Tableau de bord IOMAD › Créer une entreprise ou Modifier l'entreprise › Apparence). Épure range cette partie en étapes numérotées, organisées comme les onglets des réglages du thème, et y regroupe les champs d'IOMAD :

1. **Thème** : le thème de l'entreprise.
2. **Identité** : *Logos* (logo, logo compact et favicon d'IOMAD, puis le logo pour l'en-tête en couleur), puis *Couleurs* (couleur de marque, couleur de l'en-tête, couleurs des icônes d'activités), puis *Attestations*. Les logos viennent avant les couleurs, car leurs couleurs sont proposées pour la couleur de marque.
3. **Apparence** : police, mode sombre.
4. **Pages et navigation** : *Navigation* (barre de navigation mobile), *Pages* (bannière de cours, aperçu de l'apprenant).
5. **Pied de page**.
6. **Vocabulaire**.
7. **Réglages avancés** : CSS personnalisé et menu personnalisé d'IOMAD.

Dans les réglages du thème, les réglages de l'étape 4 sont rangés dans les onglets Cours (bannière, aperçu de l'apprenant) et Mobile (barre de navigation mobile).

Si l'entreprise choisit un autre thème qu'Épure, il ne reste rien d'Épure : le formulaire d'IOMAD s'affiche tel qu'IOMAD le présente (ordre, champs, remarque), et les utilisateurs de l'entreprise voient ce thème tel qu'il est sans Épure (mots d'origine du paquet de langue, e-mails de Moodle). Les réglages d'Épure de l'entreprise sont conservés et s'appliquent de nouveau si elle revient à Épure.

Une entreprise peut choisir Épure quel que soit le thème du site : même si le site utilise Iomad, les réglages d'Épure apparaissent dans le formulaire dès qu'Épure est choisi pour l'entreprise.

Le changement de thème s'applique dès la page suivante aux utilisateurs de l'entreprise déjà connectés (Moodle gardait sinon l'ancien thème jusqu'à leur prochaine connexion). Les pages prennent le thème de l'entreprise sélectionnée, y compris pour un administrateur : en choisissant une entreprise dans IOMAD, il voit les pages comme ses utilisateurs, dans son thème ; sans entreprise sélectionnée, c'est le thème du site.

Les réglages propres à Épure :

| Réglage de l'entreprise | Effet |
|---|---|
| Couleur de marque | Code couleur libre, sélecteur de couleur, ou couleurs du logo de l'entreprise (pastilles et pipette, y compris pour un logo tout juste téléversé). Vide : la couleur du titre d'IOMAD, sinon celle du site. La palette accessible est recalculée. Elle remplace aussi la couleur d'accent du site. |
| Couleur d'accent | Barres de progression et sections terminées. Vide : la couleur de marque de l'entreprise, sinon la couleur d'accent du site. |
| Couleur de l'en-tête | Comme le site, blanc, couleur de marque, ou dégradé de la couleur de marque vers la couleur d'accent. |
| Arrondis | Comme le site, peu, moyennement ou très arrondis. Sur Moodle 4.5, les coins compilés dans Bootstrap 4 (champs, boutons de Moodle) gardent ceux du site ; ceux d'Épure et, à partir de Moodle 5.0, ceux de Bootstrap suivent l'entreprise. |
| E-mails aux couleurs de la marque | Comme le site, activé ou désactivé, selon l'entreprise du destinataire. |
| Bannière des cours | Comme le site, affichée ou masquée, pour les utilisateurs de l'entreprise. |
| Aperçu de l'apprenant sur le tableau de bord | Comme le site, affiché ou masqué. |
| Barre de navigation mobile | Comme le site, affichée ou masquée. |
| Mode sombre | Comme le site, jamais, automatique selon l'appareil, ou toujours. |
| Navigation | Comme le site, ou un autre choix pour le fil d'Ariane, la recherche rapide, les pages d'activité, les blocs et le tableau de bord sur téléphone. |
| Pages | Comme le site, ou un autre choix pour le catalogue des cours, la progression des sections et « Mes cours » par rôle. |
| Page de connexion | Disposition, accroche et texte d'accompagnement de sa page de connexion (son adresse propre ou son lien `login/index.php?id=…&code=…`), qui prend aussi ses couleurs, son logo et son nom. Champs vides : ceux du site. |
| Pied de page | Texte (dans l'éditeur de Moodle), mentions légales, données personnelles, contact, autres liens ; un champ vide reprend la valeur du site, affichée en grisé. |
| Logo pour l'en-tête en couleur | Facultatif : une version du logo lisible sur la couleur de marque de l'entreprise, souvent blanche sur fond transparent. |
| Police | Comme le site, l'une des 8 polices fournies, la police téléversée du site, ou une police téléversée pour l'entreprise (nom, fichiers normal et gras en woff2 ou woff ; vérifiez que sa licence autorise l'usage sur un site web). Sans fichier normal, la police du site est gardée. |

Les champs natifs d'IOMAD (logos, CSS et menu personnalisés) sont rangés dans ces étapes ; Épure se déclare thème IOMAD pour qu'IOMAD les affiche. Les couleurs d'IOMAD (titre, principale, lien), qui ne servent qu'aux thèmes IOMAD, sont masquées tant que l'entreprise utilise Épure ; une couleur du titre déjà enregistrée est reprise comme couleur de marque. Enfin, la section **Vocabulaire** règle les mots de l'entreprise, c'est-à-dire ses mots pour « entreprise » et « département », en français et en anglais (« client » et « équipe » pour l'une, « agence » et « service » pour une autre). Épure se déclare thème IOMAD pour qu'IOMAD affiche ces champs. Les mots pour toutes les entreprises se choisissent sur la page Épure : vocabulaire ; une entreprise sans mots propres utilise ceux-là.

Les paquets de langue étant communs à tout le site, ces mots sont appliqués au chargement des chaînes par un gestionnaire de chaînes que le thème active à chaque page (le mécanisme `$CFG->customstringmanager` de Moodle), avec un cache par entreprise. **Aucune modification de `config.php` n'est nécessaire.** Il n'est activé que si des mots sont choisis ; si `config.php` définit déjà un autre gestionnaire de chaînes, celui-ci est conservé et la page Épure : vocabulaire l'indique.

### Vocabulaire

Administration du site › Présentation › Thèmes › Épure : vocabulaire (lien aussi dans l'onglet Identité du thème).

Choisissez, pour le français et l'anglais, les mots qui désignent :

| Objet | Mots proposés en français | Mots proposés en anglais |
|---|---|---|
| Cours | cours, formation, parcours, module, autre | course, program, programme, module, class, learning path, autre |
| Étudiants | étudiant, apprenant, stagiaire, participant, collaborateur, autre | student, learner, trainee, participant, employee, autre |
| Enseignants | enseignant, formateur, tuteur, intervenant, professeur, coach, autre | teacher, trainer, tutor, instructor, facilitator, coach, autre |

Le vocabulaire s'applique à **tout Moodle** : menus, tableau de bord, listes de cours, participants, rôles, rapports, notifications, ainsi qu'aux pages des plugins et d'IOMAD.

En français, le plugin ne se contente pas de remplacer un mot : les articles, l'élision et les accords suivent le mot choisi. « Tous les cours » devient « Toutes les formations », « Ce cours est masqué » « Cette formation est masquée », « l'étudiant » « le stagiaire ». Pour un mot de votre choix, indiquez son singulier, son pluriel et son genre.

Fonctionnement :

- les chaînes sont écrites avec l'outil natif **Personnalisation de la langue** de Moodle (paquets `fr_local`, `en_local`) : aucun fichier de Moodle ni `config.php` n'est modifié ;
- les chaînes que vous avez personnalisées vous-même dans cet outil sont conservées, jamais écrasées ;
- chaque chaîne réécrite reste modifiable dans l'outil de personnalisation ;
- « Rétablir la formulation de Moodle » retire uniquement les chaînes écrites par le thème, tout comme la désinstallation du thème ;
- les mots restent en place quel que soit le thème utilisé par un cours ou un utilisateur ;
- la première application prend une vingtaine de secondes par langue (Moodle charge le paquet de langue dans l'outil), les suivantes quelques secondes.

Après chaque mise à jour de Moodle ou d'un paquet de langue, appliquez à nouveau le vocabulaire pour couvrir les nouvelles chaînes (voir [Mise à jour](#mise-à-jour)).

**Langues.** Le vocabulaire s'applique en français et en anglais, dont le thème connaît la grammaire : en français, les articles, l'élision et les accords suivent le mot choisi ; en anglais, le singulier et le pluriel. Les autres langues installées gardent la formulation de Moodle. Le même mécanisme conviendrait à l'espagnol, à l'italien ou au portugais (genre et élision) ; l'allemand demanderait davantage (déclinaisons, mots composés). Chaque nouvelle langue demande un relecteur natif et des phrases de test (voir la feuille de route).

Avec IOMAD, la même page propose les mots « entreprise » et « département » pour toutes les entreprises ; chaque entreprise peut choisir les siens dans sa fiche (voir la section IOMAD).

### Réglages avancés

SCSS initial (pour redéfinir des variables) et SCSS ajouté à la fin de la feuille de style.

## Pied de page

En bas de chaque page, page de connexion comprise : le nom du site, un texte libre écrit dans l'éditeur de Moodle (l'adresse de l'établissement, en colonnes si vous voulez : un tableau, ou une ligne de Bootstrap dans le code source), puis les liens **Mentions légales**, **Données personnelles**, **Accessibilité : …** (une fois la déclaration publiée) et **Contact**, et des liens libres. Il se règle dans l'onglet **Pied de page** des réglages du thème ; avec IOMAD, chaque entreprise peut avoir ses propres texte et liens (fiche de l'entreprise › Apparence). Laissés vides, les liens « Données personnelles » et « Contact » reprennent ceux de Moodle quand il en a (politiques du site, formulaire du support).

## Chiffres clés

Sur un Moodle sans IOMAD, le tableau de bord des gestionnaires de la plateforme commence par ses chiffres clés : utilisateurs (et actifs cette semaine), cours (et cours visibles), inscriptions actives, achèvements des 30 derniers jours. Avec IOMAD, ce sont ceux de l'entreprise sélectionnée, en tête du tableau de bord IOMAD.

## Installation et mises à jour : « Moodle travaille… »

Sur les pages d'installation et de mise à jour (mise à jour de Moodle, nouveaux réglages, plugins, installation depuis un fichier ZIP, vérification de l'environnement), un clic sur « Continuer », « Installer le plugin » ou « Mettre à jour la base de données maintenant » affiche, après une demi-seconde, une fenêtre « Moodle travaille… Ne fermez pas et ne rechargez pas cette page ». Elle évite un second clic et est annoncée aux lecteurs d'écran. Le script est écrit dans la page, sans le chargeur JavaScript de Moodle, pour fonctionner aussi pendant une mise à jour.

## Activités aux couleurs de la marque

- **H5P** : H5P affiche ses contenus dans un cadre à part, que les styles du thème n'atteignent pas. Épure leur ajoute une feuille de style dans la couleur de marque (celle de l'entreprise avec IOMAD) : boutons, réponses choisies, barres de score et de progression, pour les types de contenus récents (variables de thème de H5P) et plus anciens (Course Presentation, Interactive Video…). Le vert et le rouge des réponses justes et fausses sont gardés. Les contenus qui viennent d'ailleurs (paquets SCORM, outils externes, PDF, vidéos intégrées) gardent leurs propres couleurs.
- **Tests** : la question sur une teinte légère de la marque, les commentaires dans un cadre neutre, et une navigation du test plus lisible (numéro au centre, page en cours dans la couleur de marque, questions répondues teintées, réponses justes et fausses marquées en bas de leur bouton).
- **Leçons** : les réponses les unes sous les autres, en cartes, celle choisie mise en valeur, et la barre de progression dans la couleur de marque.
- **Boutons radio et cases à cocher**, partout, dans la couleur de marque.
- **Forums** : les messages en cartes, le premier marqué dans la couleur de marque, les réponses sur une ligne qui montre le fil. **Glossaires** : l'index en boutons, les entrées en cartes. **Devoirs** : l'état de la remise en carte. **SCORM** : les informations en encadrés, et dans le lecteur un sommaire avec l'élément en cours dans la couleur de marque. **Livres et pages** : le chapitre en cours, les flèches des chapitres et les citations dans la couleur de marque, le texte à une largeur lisible.
- **Administration en cartes** : l'accueil de l'administration du site commence par des « Tâches courantes » en cartes (Utilisateurs, Cours, Apparence, Plugins, Rapports, Serveur et, avec IOMAD, IOMAD) ; chaque onglet de l'administration présente ses rubriques en cartes. Rien n'est retiré : tous les onglets et leurs liens restent.
- **Prise en main par rôle** : trois courtes visites guidées, chacune ouverte par un message d'accueil : l'apprenant sur le tableau de bord, le formateur sur la page de cours, le gestionnaire sur le tableau de bord. Ce sont des visites guidées de Moodle, créées une fois avec le thème : l'administrateur peut les modifier, les désactiver ou les supprimer (Administration du site › Présentation › Visites guidées). Elles ne s'affichent qu'avec Épure, et à leur public grâce au filtre « Public d'Épure » (apprenant, formateur, gestionnaire).
- **Mode édition du cours** : un bandeau « Mode édition activé » avec un bouton « Terminer l'édition » ; les boutons d'ajout de contenu et de section bien visibles (les « + » entre les activités toujours affichés sur écran tactile) ; les menus des sections et des activités plus lisibles, « Supprimer » à part et en rouge ; « Édition groupée » en bouton. L'éditeur de cours de Moodle fonctionne comme avant.
- **Sélecteur de fichiers** : la fenêtre aux coins arrondis, les dépôts en menu latéral (en pastilles sur téléphone), les boutons des barres d'outils discrets, les fichiers en vignettes, la liste et l'arborescence lisibles en mode sombre, la zone de dépôt et le bouton « Choisir un fichier » dans le style du thème. Le fonctionnement de Moodle est inchangé.
- **Badges** : les badges de l'utilisateur en cartes ; la page d'un badge avec son image sur une teinte de la marque.
- **Rapports** : la ligne sous le pointeur mise en valeur dans le carnet de notes, le rapport d'achèvement et les rapports IOMAD.
- **Attestations IOMAD** : dans la fiche entreprise (Identité › Attestations), un cadre dans la couleur de marque de l'entreprise peut remplacer le cadre de ses attestations. Quand l'entreprise, ou le site pour une entreprise sans thème propre, n'utilise plus Épure, son ancien cadre et son réglage « Utiliser un cadre » reviennent avant toute création d'attestation.

### Application Moodle

Avec le réglage « Application Moodle aux couleurs de la marque » (onglet Mobile), l'application Moodle prend la couleur de marque, l'en-tête et la police du thème, en mode clair et sombre, et avec IOMAD ceux de l'entreprise de l'utilisateur (ceux du site sur l'écran de connexion). Le thème règle la feuille de style de l'application (Administration du site › Application mobile › Apparence mobile › CSS) et lui donne une nouvelle adresse à chaque changement d'apparence ; désactivé, il la retire. Les utilisateurs qui voient le site avec un autre thème reçoivent une feuille vide.

L'application n'applique cette feuille de style que si l'offre de l'application Moodle du site comprend les **thèmes distants** : l'offre gratuite ne les comprend pas, et l'application y garde ses propres couleurs (Administration du site › App mobile › Abonnement app Moodle indique si l'offre les comprend). Les préférences d'affichage « Aa » (leur page est dans le menu de l'application) et, sur iPhone et iPad, la taille du texte du téléphone n'en dépendent pas : l'extension de site du thème les donne à l'application dans toutes les offres, avec ou sans le réglage.

## Application web installable

Avec le réglage « Application web installable » (onglet Mobile, désactivé par défaut), la plateforme peut être ajoutée à l'écran d'accueil des téléphones et des ordinateurs depuis le navigateur, comme une application : son icône, son nom, sa couleur, sans barre d'adresse. Sans passer par les magasins d'applications ni par l'application Moodle.

- Le thème ajoute un manifeste d'application web (nom du site, nom court tiré du réglage « Nom de l'application web » ou du nom abrégé du site, couleur de marque, icônes de 192 et 512 pixels), une icône pour iOS et la couleur de la barre du navigateur. Avec IOMAD, la couleur est celle de l'entreprise de l'utilisateur.
- L'icône est celle déposée (« Icône de l'application web », un PNG carré d'au moins 512 × 512 pixels) ; sans elle, le thème dessine l'initiale du site sur la couleur de marque.
- Un service worker, servi par `theme/epure/webapp/sw.php` pour tout le site, ne garde qu'une page « Vous êtes hors ligne », affichée quand une page ne peut pas se charger. Rien d'autre n'est mis en cache : les pages de Moodle viennent toujours du réseau.
- Quand l'application web est désactivée, ou pour un utilisateur qui ne voit plus Épure, le service worker se retire avec son cache. Les pages d'Épure le retirent tout de suite quand le réglage est désactivé ; avec un autre thème, le navigateur reçoit un service worker qui se retire de lui-même à sa vérification suivante (au plus une heure d'utilisation, ou la vérification quotidienne du navigateur).

Une fois le thème désinstallé, ses fichiers n'existent plus et les navigateurs gardent le dernier service worker, qui n'affiche la page hors ligne que sans réseau : désactivez l'application web et laissez les utilisateurs revenir sur le site avant de désinstaller Épure.

## Mode sombre

Le réglage **Mode sombre** (onglet Apparence du thème) vaut *Jamais*, *Automatique, selon l'appareil* ou *Toujours*. Avec IOMAD, chaque entreprise peut faire un autre choix dans sa fiche. Chaque utilisateur peut aussi choisir son affichage dans ses préférences (bouton « Aa ») : comme le site, clair, sombre, ou selon son appareil.

Les couleurs sombres sont calculées à partir de la couleur de marque, avec les mêmes contrastes AA ; l'en-tête aux couleurs de la marque garde sa couleur. Les pages de Moodle et d'IOMAD (tableaux de bord, cours, formulaires, menus, tableaux) passent en sombre ; l'éditeur de texte garde l'apparence de son propre thème. Les boutons qui ouvrent les tiroirs (sommaire du cours, blocs) prennent la couleur de marque ; les contours des champs et des boutons secondaires atteignent 3:1 sur les fonds sombres (WCAG 1.4.11).

## Pages d'erreur, visites guidées et impression

- **Pages d'erreur** : au lieu de l'encadré rouge de Moodle, une carte aux couleurs de la marque dit en clair ce qui s'est passé (*Page introuvable*, *Accès refusé*, *Contenu inaccessible*, *Session expirée*, ou *Une erreur s'est produite*), garde le message de Moodle en dessous et mène au tableau de bord, ou à la page de connexion. La page « introuvable » de Moodle (`error/index.php`) prend la même carte.
- **Visites guidées** : leurs étapes prennent les couleurs du thème, en clair comme en sombre, et l'élément montré est entouré de la couleur de marque. Les visites livrées avec Moodle sont réservées par Moodle au thème Boost (filtre *Thème* de chaque visite) : pour les montrer avec Épure, ajoutez-le à ce filtre dans Administration › Apparence › Visites guidées.
- **Pages imprimées et PDF** (impression du navigateur) : en tête, le logo et le nom du site, ou de l'entreprise IOMAD, sur un filet de la couleur de marque ; puis le titre de la page et son contenu, sans les menus, panneaux et boutons de l'écran. Toujours en clair, même quand l'écran est en mode sombre.

## Tableau de bord de l'apprenant

Pour un utilisateur qui suit des cours, le tableau de bord commence par un aperçu, au-dessus des blocs de Moodle :

- **Reprendre où vous en étiez** : le dernier cours visité et pas encore terminé, avec son image, sa progression, sa prochaine activité et un bouton pour continuer ;
- **En cours** : les autres cours en cours, avec leur progression, et un lien vers « Mes cours » ;
- **Cette semaine** : sa semaine jour par jour dans tous ses cours (échéances des activités avec leur état, séances et événements du calendrier), les activités en retard d'abord ;
- **Terminé** : les cours terminés, avec leur date, et un lien vers ses attestations quand la plateforme en délivre (IOMAD, Certificate, Custom certificate).

L'aperçu se désactive dans l'onglet Cours du thème (« Aperçu de l'apprenant sur le tableau de bord ») ; avec IOMAD, chaque entreprise peut faire un autre choix dans sa fiche. Sur téléphone, le tableau de bord peut ne montrer que l'aperçu, sans les blocs (onglet Mobile, « Tableau de bord sur téléphone »).

### Ma synthèse

Avec le réglage « Ma synthèse » (onglet Cours, désactivé par défaut), l'apprenant trouve un lien « Ma synthèse » dans la partie « Terminé » de sa vue d'ensemble, dans le menu utilisateur (après « Notes ») et dans les rapports de son profil. La page liste les cours qu'il suit avec leur progression, la date d'achèvement, sa note (quand le cours montre les notes aux apprenants) et les activités terminées avec leur date, puis ses attestations. Ses propres données seulement. Un bouton imprime la page, aux couleurs de la marque. Une note dit ce qu'elle prouve : ce que la plateforme a enregistré, pas à elle seule l'assiduité ni l'atteinte des objectifs.

**PDF avec un code de vérification.** « Télécharger le PDF » émet un document : la synthèse de ce moment, aux couleurs de la marque (de l'entreprise IOMAD de l'apprenant avec IOMAD), avec un code de vérification (douze lettres et chiffres, par exemple ABCD-EFGH-JKMN) et un QR code. Chaque document est conservé avec ce qu'il montrait, sa date et son code. Qui le reçoit (employeur, financeur, auditeur) scanne le QR code ou saisit le code sur la page de vérification (`/theme/epure/verify.php`, ouverte sans connexion, comme les codes des attestations de Moodle) : la plateforme montre ce qu'elle a émis sous ce code, à quelle date, pour le comparer au document. Un code inconnu indique qu'aucun document ne le porte. Avant le téléchargement, la page liste ce que verra le destinataire, et l'apprenant choisit combien de temps le document est vérifiable : 3 mois, 1 an (par défaut) ou sans limite. En dessous, les documents émis, chacun avec son code, sa date, sa validité et son état, se révoquent (la page de vérification indique alors seulement qu'il a été émis puis révoqué) ou se suppriment (le code n'existe plus). Une tâche planifiée efface le contenu des documents expirés. Le PDF est balisé pour les lecteurs d’écran (PDF/UA-1, ISO 14289-1) : ses titres, paragraphes, tableaux, liens et le QR code avec son texte sont dans sa structure, dans la langue de la page, avec des polices intégrées (DejaVu Sans, pour les lettres de presque toutes les langues) ; le bandeau de la marque et le pied de page sont des décorations, que les lecteurs d’écran sautent. Il est produit par tc-lib-pdf, le successeur de TCPDF par le même auteur (LGPL, fourni dans `thirdparty/tclib`), qui demande PHP 8.2 ; chaque version d’Épure le vérifie avec veraPDF, le validateur du PDF/UA. Avec PHP 8.1 (Moodle 4.5), le PDF est produit par la bibliothèque PDF de Moodle (TCPDF), non balisé : la page reste alors la version accessible, et le dit. Les documents sont exportés et supprimés par l'API de confidentialité, et supprimés avec l'utilisateur.

## Page de cours

En tête de chaque cours, une **bannière** reprend l'image du cours (ou un motif généré), sa catégorie et son titre, avec le fil d'Ariane et les actions habituelles de Moodle. Ensuite, selon le rôle :

- **apprenant** : sa progression, la prochaine activité à faire, la prochaine échéance, et un bouton **Continuer** qui y mène ;
- **enseignant** : les participants, les apprenants actifs cette semaine, les devoirs à corriger, et des accès directs (participants, notes, paramètres), avec, sur téléphone, « Activer le mode édition » (l'interrupteur de l'en-tête peut être poussé hors de l'écran par les boutons de plugins) ;
- **visiteur** (invité, utilisateur non inscrit) : l'image, la catégorie et le titre seulement.

Pour l'apprenant, le titre de chaque section indique combien de ses activités il a terminées (« 2/5 », coche une fois la section terminée). La bannière se désactive dans l'onglet Cours du thème (« Bannière des cours ») ; avec IOMAD, chaque entreprise peut faire un autre choix dans sa fiche. La progression des sections reste affichée sans la bannière, et se désactive à part (« Progression des sections »). Les barres de progression et les sections terminées prennent la couleur d'accent, si elle est réglée (onglet Identité).

**Sous-sections** (Moodle 4.5 et suivants) : une section compte les activités de ses sous-sections dans sa progression, et chaque sous-section a la sienne. Les activités d'une sous-section viennent à la place de la sous-section dans l'ordre du cours, pour la prochaine activité (bannière, Mes cours, tableau de bord), la position dans le cours et les activités précédente et suivante. Sur la page du cours, les sous-sections se distinguent par un fond teinté et une bande de la couleur de marque, en clair comme en sombre.

**Aperçu des fichiers.** Sur la page du cours, un clic sur une ressource « Fichier » ouvre son fichier dans une fenêtre au-dessus du cours, sans le quitter : PDF, image, vidéo, son, fichier texte, et le texte des documents Word, PowerPoint, Excel et LibreOffice ; avec les fichiers précédent et suivant, « Ouvrir dans un nouvel onglet » et « Télécharger ». Aucun réglage : l'aperçu s'ouvre quand

- l'utilisateur est connecté (pas en invité) et le **mode édition est désactivé** ;
- le clic part de la **page du cours** ou de celle d'une section (pas de l'index du cours ni d'une autre page), sans Ctrl, Maj ni le bouton du milieu ;
- la ressource a, dans ses paramètres (Apparence → Affichage), **Automatique** (la valeur par défaut de Moodle), **Intégrer**, **Dans un cadre** ou **Ouvrir**. Avec **Forcer le téléchargement**, **Nouvelle fenêtre** ou **Pop-up**, Moodle garde son comportement habituel.

Si rien ne s'ouvre, vérifiez d'abord l'affichage de la ressource (« Forcer le téléchargement », « Nouvelle fenêtre » ou « Pop-up ») et le type du fichier (une archive ZIP se télécharge).

## E-mails aux couleurs de la marque

Les e-mails HTML du site (notifications, messages, forums, devoirs, e-mails d'IOMAD…) reçoivent :

- le **logo** en tête (sinon le nom du site) et un **filet de la couleur de marque** ;
- le message dans une carte, ses liens dans la couleur de marque ;
- un **pied** avec le nom du site, le texte du pied de page et un lien « Gérer mes notifications ».

Avec IOMAD, ce sont le logo, la couleur, le nom et le texte du pied de page de **l'entreprise du destinataire**. Le gabarit utilise des tableaux et des styles en ligne, que lisent les logiciels de messagerie, et s'adapte aux écrans étroits. Épure remplace pour cela le gabarit `core/email_html` de Moodle, y compris pour les e-mails envoyés par les tâches planifiées. Les e-mails se désactivent dans l'onglet Identité du thème (« E-mails aux couleurs de la marque ») : ils reprennent alors la présentation de Moodle.

## Recherche rapide (Ctrl+K)

Un bouton **Rechercher** dans l'en-tête, ou **Ctrl+K** (**⌘K** sur Mac) depuis n'importe quelle page, ouvre une fenêtre de recherche. Elle trouve, sans tenir compte des majuscules ni des accents :

- les **pages des menus** : navigation principale, menu utilisateur, onglets du cours ou de la page (donc le tableau de bord IOMAD, l'administration, le calendrier, les notes… selon les droits de chacun) ;
- **mes cours** et les **activités** de mes cours, les plus pertinents d'abord (le nom lui-même, puis un nom qui commence par la recherche, puis un nom dont les mots commencent par elle), dans les 30 cours ouverts en dernier ; quand il reste d'autres résultats, un lien ouvre la page de tous les résultats dans mes cours (`/theme/epure/search.php`), qui les lit tous ;
- les autres cours du **catalogue**, avec un lien vers la recherche complète ;
- pour les administrateurs, les **pages de l'administration** dont le nom ou un réglage correspond, avec un lien vers la recherche de l'administration.

Les visiteurs non connectés et les invités l'ont aussi, sur un site ouvert sans connexion : elle trouve les cours du **catalogue** (jamais un cours caché), les **catégories** qu'ils peuvent voir et les **pages publiques** (connexion, création de compte quand les inscriptions sont ouvertes, les cours, la déclaration d'accessibilité une fois publiée). Un service web public ne répond que ce qu'un visiteur voit ; rien n'est proposé quand le site impose la connexion (`forcelogin`, activé par défaut à partir de Moodle 5.2 et avec IOMAD). Avec IOMAD, où les cours et les catégories appartiennent aux entreprises, un visiteur ne cherche que dans les pages publiques.

Les flèches ↑ ↓ choisissent un résultat, Entrée l'ouvre (Ctrl+Entrée dans un nouvel onglet), Échap ferme. La fenêtre est une boîte de dialogue accessible (liste de choix annoncée aux lecteurs d'écran, nombre de résultats). La recherche se désactive dans l'onglet Navigation du thème (« Recherche rapide »).

La recherche rapide remplace le bouton de recherche de Moodle dans l'en-tête. Quand la recherche globale de Moodle est activée, les résultats se terminent par « Rechercher … dans tout le site », qui l'ouvre.

## Barre de navigation mobile

Sur téléphone, une barre fixée en bas de l'écran, à portée de pouce, mène au **tableau de bord** (ou à l'accueil du site si le tableau de bord est désactivé), à **mes cours**, au **catalogue**, aux **messages** (avec le nombre de conversations non lues) et au **profil** ; l'entrée de la page en cours est mise en évidence. Les boutons flottants de Moodle (aide, sommaire du cours) remontent au-dessus d'elle ; sur les pages qui ont leur propre barre d'actions en bas (notation, par exemple), elle s'efface. Elle se désactive dans l'onglet Mobile du thème (« Barre de navigation mobile ») et, avec IOMAD, pour chaque entreprise dans sa fiche.

**L'en-tête sur téléphone** garde à l'écran le menu utilisateur et l'interrupteur du mode édition, quoi qu'y ajoutent les plugins : le bouton de Boost dark (`local_boost_dark`) ne garde que son icône, le lien de Moodle Adminer (`local_adminer`) reste dans l'administration, les messages (dans la barre du bas) et la flèche du menu utilisateur le quittent, et le logo pour téléphone rétrécit le premier.

## Catalogue des cours

La page des cours (`/course/index.php`) devient un **catalogue** : les sous-catégories en pastilles avec leur nombre de cours, puis les cours de la catégorie et de ses sous-catégories en **cartes** (image, catégorie, nom, résumé, enseignants). Chaque carte indique si l'utilisateur est **inscrit**, ou comment entrer dans le cours (**inscription libre**, **accès invité**). La barre de Moodle reste en haut (menu des catégories, recherche, actions de gestion). Les résultats de la recherche de cours s'affichent avec les mêmes cartes.

Avant l'inscription, la page d'inscription d'un cours le **présente** : bannière avec l'image et un bouton vers les options d'inscription, résumé, **programme** (sections et nombre d'activités), enseignants, dates, contenu par type d'activité et champs personnalisés du cours. Les sections et activités cachées n'y figurent pas.

Avec IOMAD, le catalogue ne montre que les catégories et les cours qu'IOMAD autorise à l'utilisateur. Le catalogue et la présentation se désactivent dans l'onglet Cours du thème (« Catalogue des cours »).

## Pages d'activité

Dans Moodle 4 et 5, avec le sommaire latéral, les liens vers l'activité précédente et suivante ont disparu. Épure les rétablit sur chaque page d'activité :

- **en haut**, une bande avec le cours (lien de retour), la position de l'activité (« Activité 3 sur 12 »), la progression de l'apprenant et un bouton **Mode lecture** ;
- **en bas**, l'activité précédente et la suivante en cartes (icône, nom, section, ou « Section › Sous-section » pour une activité d'une sous-section) ; après la dernière, une carte ramène au cours. Les étiquettes et les activités invisibles pour l'utilisateur sont ignorées.

Le **mode lecture** masque les panneaux latéraux et centre le contenu ; il est gardé dans le profil de l'utilisateur, et la touche Échap le quitte. Le bouton **Marquer comme terminé** est agrandi et prend la couleur de la marque. Ces ajouts se désactivent dans l'onglet Cours du thème (« Pages d'activité »).

## Accessibilité

Le thème vise les WCAG 2.2 niveau AA, le RGAA 4.1.2 et l'EN 301 549 : contrastes calculés (le texte sur la couleur de marque à 4,5:1 au moins, quelle qu'elle soit, au survol compris), focus clavier toujours visible, lien d'évitement, cibles d'au moins 24 × 24 px, liens soulignés dans le texte, respect du réglage « réduire les animations ».

**Accessibilité des contenus.** Pendant la saisie, une ligne sous chaque éditeur indique ce qui rend le contenu plus difficile à utiliser : images sans texte alternatif, images servant de lien sans texte alternatif, liens sans texte ou comme « cliquez ici », tableaux sans en-têtes, niveaux de titres sautés, texte long sans aucun titre, listes écrites à la main (lignes qui commencent par un tiret ou un numéro), longues adresses en guise de texte de lien, textes écrits en majuscules. Son bouton « Montrer » sélectionne chaque élément concerné dans l'éditeur. À l'enregistrement du formulaire, Épure les liste de nouveau, avec « Corriger », « Ouvrir le vérificateur d'accessibilité » (celui de TinyMCE) et « Enregistrer quand même ». Rien n'est jamais bloqué. Le vérificateur accompagne le guide « Accessibilité du cours » ci-dessous : là où le guide est désactivé (par défaut), il l'est aussi.

**Accessibilité de tout un cours.** Là où les critères des WCAG 2.1 AA s'appliquent (le RGAA en France, l'EN 301 549 en Europe, les lois de la plupart des pays ; organismes publics, certaines entreprises), l'administrateur active le guide « Accessibilité du cours » (onglet Accessibilité ; une entreprise IOMAD peut faire un autre choix). Les enseignants qui peuvent modifier un cours le trouvent alors dans le menu du cours (« Plus »), sur une ligne sous la barre du mode édition (« Accessibilité : 3 points à corriger, 2 à confirmer — Ouvrir le guide »), à côté de chaque activité concernée en mode édition (« 2 points d'accessibilité »), et depuis la fenêtre du vérificateur de contenu. Le guide passe en revue chaque partie du cours :

- repéré par Épure : dans la présentation du cours, les résumés des sections et les textes des activités (description de chaque activité, pages, devoirs, chapitres de livres, pages de leçons, questions de tests, consignes et conclusion des ateliers, entrées des enseignants dans les glossaires, textes des feedbacks, modèles des bases de données, et les textes des modules d'autres plugins les plus installés — Questionnaire, Unilabel, Content Pages, Interactive Video, Booking, Scheduler… — ; en HTML ou en Markdown), les erreurs du vérificateur de contenu, les cadres sans titre et les vidéos sans sous-titres ; les PDF sans structure (non balisés), sans langue ou faits d'images numérisées ; dans les documents Word, PowerPoint, Excel et LibreOffice, les images sans texte alternatif, les textes longs sans style de titre, les tableaux sans ligne d'en-tête, les diapositives sans titre, les feuilles au nom par défaut et le titre du document absent ; les noms d'activités qui ne disent rien (« Document 2 ») ou que deux activités partagent, et les noms de sections qui ne disent rien (« Section 2 », « Nouvelle section ») ou que deux sections partagent (mineur ; un champ les renomme sur place) ;
- les contenus H5P (activité H5P et plugin H5P mod_hvp) : le guide lit leur contenu, déployé ou dans le paquet .h5p, comme il lit les paquets SCORM. Les images sans texte alternatif ; les vidéos déposées sans sous-titres (bloquant) ; dans leurs textes, les liens vagues, tableaux, textes qui bougent ou peu contrastés (gênant). Les vidéos en ligne (YouTube…) sont à confirmer pour leurs sous-titres, les sons pour leur transcription ; les types qu'une partie des apprenants ne peut pas utiliser (points sur une image, réponse à voix haute, frise) sont à confirmer, avec une autre façon de répondre ;
- les paquets SCORM et les paquetages IMS : le guide lit leur contenu tel que Moodle l'a décompressé, sans exécuter leurs scripts, et nomme leur outil auteur. Articulate Storyline : chaque diapositive est lue ; les images et boutons vus par les lecteurs d'écran dont le texte alternatif ne dit rien (aucun, ou un nom de fichier ou de forme) sont comptés une fois chacun (bloquant), comme les sons sans sous-titres. Articulate Rise : ses images sans texte alternatif (sauf celles de décoration : couverture, fonds, avatars des citations), ses liens vagues et tableaux, ses blocs Storyline ; ses sons et contenus intégrés (Genially…) à confirmer. Un paquet de pages HTML est lu comme un texte du cours ; Captivate et iSpring sont nommés, avec leurs conseils. Dans tous, les PDF et documents sont vérifiés comme ceux du cours. Un paquet se corrige dans son outil auteur puis se republie : le guide dit quoi corriger ;
- à confirmer par un enseignant : le contenu des outils externes, le clavier et les interactions des paquets SCORM et IMS, le contenu des modules d'autres plugins qu'Épure ne connaît pas et qui ne le donnent pas, et des vidéos et réunions d'autres plugins (Zoom, Jitsi, Video Time…) (le réglage du guide les liste), les sous-titres des vidéos qu'il ne peut pas lire (YouTube, Vimeo, fichiers vidéo), la transcription des audios, les documents bureautiques, le temps supplémentaire des tests chronométrés et des devoirs avec échéance (avec un lien vers leurs dérogations), les consignes des activités où les apprenants agissent (devoirs, tests, ateliers, forums…), quand elles en donnent, et l'usage des couleurs dans les textes qui en utilisent (texte coloré, surlignage) : un cours sans consignes ni couleurs n'a rien de tel à confirmer. Un devoir ou un atelier sans aucune consigne est une erreur (gênante) : le guide propose de l'écrire sur place, dans les instructions de l'activité. Une case cochée est confirmée pour tous les enseignants du cours, avec qui l'a confirmée et quand ; un fichier remplacé est à confirmer de nouveau.

Chaque point dit quoi faire, avec un lien pour modifier l'activité. Le guide s'imprime comme bilan du cours (« Imprimer le bilan »). Le pense-bête « Rendre mes cours accessibles » (`theme/epure/checklist.php`, ouvert sans connexion, à donner en formation) liste les points à vérifier sur une page à imprimer, une étoile marquant ceux que le guide repère lui-même. Ce que le guide lit est gardé en cache jusqu'à ce que le cours change ; les confirmations sont déclarées à l'API de confidentialité. Les apprenants n'en voient rien.

**L'accessibilité de tous les cours.** Sur le tableau de bord de gestion (Administration du site › Rapports, et le tableau de bord de chaque entreprise IOMAD), la section « Accessibilité des cours » donne le score moyen des cours, combien ont un problème bloquant, leurs problèmes par gravité, les cours aux scores les plus bas (chacun lié à son guide), les catégories aux moyennes les plus basses, et le score semaine après semaine sur les 12 dernières semaines, avec les points gagnés ou perdus. Une liste la restreint à une catégorie, sous-catégories comprises ; toute la liste se télécharge en fichier (CSV, Excel, ODS, PDF…), chaque cours avec sa catégorie, son score, ses problèmes par gravité et sa date de lecture. Les enseignants retrouvent le score de chacun de leurs cours dans le tableau « Mes cours » (colonne « Accessibilité ») et dans la barre du mode édition du cours. Lire chaque cours à chaque affichage serait trop lent sur une grande plateforme : les scores sont calculés en arrière-plan par le cron. Un cours modifié est relu quelques minutes après sa dernière modification (la tâche ad hoc « Score d’accessibilité d’un cours modifié », une fois pour plusieurs modifications) ; chaque nuit, la tâche planifiée « Scores d’accessibilité des cours » lit les cours pas encore lus cette semaine, comme leur guide (depuis son cache quand le cours n'a pas changé), 10 minutes par nuit au plus, les autres la nuit suivante. Elle garde un score par cours et par semaine, pendant un an. Aucun réglage : là où le guide est activé (onglet Accessibilité, ou une entreprise IOMAD qui l’a activé pour elle) ; désactivé partout, rien n'est lu et la section n'est pas affichée. Rien n'est gardé sur les utilisateurs.

**Préférences d'affichage.** Le bouton **Aa** de l'en-tête (raccourci Alt + A ; il est ignoré pendant la saisie dans un champ ou l'éditeur de texte, où cette combinaison peut écrire un caractère selon le système et la disposition du clavier : « å » avec Option + A sur Mac, « æ » ou « á » avec AltGr + A sur certaines dispositions) ouvre un panneau où chaque utilisateur connecté choisit :

- la taille du texte, de 90 à 200 % (90, 100, 115, 130, 150, 175 ou 200 %), la page se réorganisant sans défilement horizontal jusqu'à 320 pixels ;
- une police de lecture : celle du site, Atkinson Hyperlegible, OpenDyslexic ou Lexend ;
- les couleurs : clair, sombre, comme l'appareil, jaune sur noir ou crème ; images figées, barres de défilement toujours visibles, focus clavier renforcé (un anneau blanc dans un anneau noir), une règle ou un masque de lecture ; la lecture à voix haute de la sélection ou de la page, avec les seules voix que le navigateur signale comme locales ; sans voix locale pour la langue, rien n'est lu ;
- un profil en un clic (Dyslexie, Basse vision, Concentration, Sans clignotement), chaque choix se changeant ensuite à volonté ;
- un texte plus espacé (valeurs du critère WCAG 1.4.12), des lignes courtes, un contraste renforcé, des liens soulignés, des animations réduites ;
- **lignes courtes** : les textes longs des cours (pages, livres, leçons, descriptions et consignes des activités, résumés des sections, messages des forums) à 70 caractères par ligne au plus (WCAG 1.4.8). La largeur suit la taille du texte : avec un zoom à 200 % ou un texte agrandi, une ligne garde au plus 70 caractères et tient dans l'écran, sans défilement horizontal.

Le changement est immédiat, puis enregistré dans les préférences de son profil Moodle, une requête à la fois, pour que le dernier choix soit celui gardé même quand plusieurs sont changés très vite : il vaut sur toutes les pages et tous ses appareils, dès le premier affichage. Les visiteurs non connectés et les invités ont aussi « Aa », page de connexion comprise : leurs choix sont gardés dans un cookie de leur navigateur (`theme_epure_a11y`, un an), et rien sur le serveur. Tant qu'ils n'ont pas choisi, ils ont l'affichage par défaut du site, comme les utilisateurs qui n'ont pas choisi le leur : dans l'onglet Accessibilité du thème, l'administrateur règle par défaut la taille du texte, la police de lecture, le texte plus espacé, les lignes courtes, le contraste renforcé, les liens soulignés et les animations réduites. Le bouton « Aa » se désactive dans le même onglet ; les préférences déjà choisies continuent de s'appliquer. Ces préférences sont déclarées à l'API de confidentialité et exportées avec les données de l'utilisateur. Quand l’affichage est celui que l’utilisateur a choisi, et non celui du site, le bouton le dit : un point dans son coin et « (personnalisées) » dans son nom. La fiche « Quel profil choisir ? » (`/theme/epure/profiles.php`, ouverte sans connexion, liée depuis le panneau et la déclaration d’accessibilité) dit aux apprenants et à ceux qui les aident à qui s’adresse chaque profil et ce qu’il change, sur une page à imprimer.

**Raccourcis clavier.** La touche **?** ouvre une fenêtre qui liste les raccourcis de la page : « ? » lui-même, Ctrl + K (recherche rapide), Alt + A (préférences d'affichage), Tab (lien d'évitement), Échap, les touches de la recherche rapide et de l'éditeur de texte (Alt + F10, Alt + 0) ; sur Mac, ⌘ et ⌥. La touche est ignorée pendant la saisie, et chacun peut la désactiver dans la fenêtre (WCAG 2.1.4) ; l'aide s'ouvre aussi depuis « Raccourcis clavier (?) » dans la fenêtre « ? » du pied de page et depuis le panneau « Aa ».

**Déclaration d'accessibilité.** L'onglet **Accessibilité** des réglages du thème la remplit sur le modèle du pays par défaut du site (France : RGAA, loi de 2005, Défenseur des droits ; reste de l'Union européenne et EEE : norme EN 301 549 et directive (UE) 2016/2102 ; ailleurs : WCAG 2.1 niveau AA) : état de conformité, entité, taux de conformité, auditeur et date de l'audit, non-conformités, dérogations, contenus non soumis, contact (par défaut, le courriel du support). Tant qu'aucun état n'est choisi, rien n'est publié. Une fois l'état choisi :

- la déclaration est publiée à l'adresse `/theme/epure/accessibility.php`, lisible sans compte. Elle liste aussi les mesures d'accessibilité prises par le thème (contrastes, clavier, structure, agrandissement, préférences d'affichage, tests automatiques), et les voies de recours de son modèle (en France, le Défenseur des droits ; dans le reste de l'Union européenne, l'organisme de contrôle du pays ; ailleurs, aucune fixée par le thème) ; une adresse électronique saisie comme contact devient un lien ;
- la mention « Accessibilité : partiellement conforme » (selon l'état) apparaît en bas de chaque page, et un lien dans le pied de page.

Le pays du site n'indique pas à lui seul le droit qui s'applique à l'organisme : vérifiez que le modèle lui convient. **Avec IOMAD**, la déclaration du site vaut pour toute la plateforme, toutes entreprises confondues. Une entreprise responsable de son propre service publie la sienne : depuis le profil de l’entreprise (Apparence › Pied de page, « La remplir étape par étape »), avec le même formulaire guidé, par ceux qui modifient l’apparence de l’entreprise. Une fois publiée, ses utilisateurs, sa page de connexion et son adresse l’affichent, au nom de l’entreprise par défaut, et la mention du pied de page y mène ; d’ici là, la déclaration de la plateforme.

**Pas à pas.** Les mêmes réglages se remplissent dans un formulaire guidé (Administration du site › Présentation › Thèmes › « Déclaration d'accessibilité, pas à pas », aussi lié depuis l'onglet Accessibilité et, pour les administrateurs, depuis la déclaration elle-même) : qui publie la déclaration, l'audit, l'état de conformité, les contenus non accessibles, le contact. Chaque étape dit ce que demande le modèle du pays, et le modèle lui-même avec un lien vers les paramètres de localisation ; l'étape de l'état rappelle le taux saisi et la règle du modèle (RGAA : totalement conforme à 100 %, partiellement à partir de 50 %, non conforme en dessous ou sans audit ; ailleurs : totalement si tous les critères sont respectés, partiellement si la plupart le sont, non conforme sinon ou sans audit), mais le thème ne calcule jamais l'état : l'audit le donne. La déclaration a un bouton pour l'imprimer, ou l'enregistrer en PDF.

**Défauts de Moodle réparés dans la page.** Certains défauts sont dans Moodle lui-même, quel que soit le thème ; un audit RGAA d'une plateforme Moodle en a relevé plusieurs. Là où un thème le peut, Épure les répare dans la page, sur toutes les versions de Moodle et d'IOMAD, et de nouveau quand Moodle affiche quelque chose de nouveau : le mois du calendrier reçoit le mois comme titre de son tableau et ses en-têtes de jours titrent leurs colonnes (RGAA 5.4, 5.7) ; les liens que Moodle fait boutons (sections à replier, notifications, menus) obéissent à la touche Espace comme à Entrée (7.3) ; un champ obligatoire dit « (obligatoire) » dans le texte de son libellé, et la note qui explique la marque est lue (11.10) ; les navigations sans nom en reçoivent un (les lettres des participants, « Prénom » et « Nom », le choix de la page, l'index du cours ; 12.6) ; les deux menus de Moodle, celui du site et celui de la page, se distinguent ; le choix caché « Effacer mon choix » du test est tenu hors du clavier ; un champ dont le libellé est masqué, ou qui n'a de nom que pour les lecteurs d'écran (recherches, liste des cours du calendrier, message à écrire), reçoit ce nom comme titre, affiché au survol (11.1) ; les listes qui mettent la page à jour dès le choix (cours du calendrier, filtres de « Mes cours » et de la chronologie, choix d'une page) le disent aux lecteurs d'écran (7.4) ; les liens qui agissent comme des boutons sans mener nulle part (flèches du mois et événements du calendrier, actions sur un cours, contact du délégué à la protection des données) deviennent des boutons (7.1) ; les messages d'état sont annoncés : l'erreur du formulaire de connexion, le nombre de messages sélectionnés, la première notification, « Aucun cours » (7.5). Plus petits, réparés de la même façon : la session reste ouverte pendant la rédaction d'un texte (remise d'un devoir, message de forum, base de données, glossaire, wiki, atelier ; 13.1) ; le minuteur d'un test annonce « Il reste 5 minutes » puis « 1 minute » aux lecteurs d'écran (13.1) ; une page laissée sans titre par un plugin en reçoit un (8.5) ; un lien qui ouvre une nouvelle fenêtre le dit ; les champs de données personnelles du profil indiquent leur nature (11.13) ; l'avatar qui répète un nom voisin se tait (1.2) ; le titre d'un lien commence par son texte visible, et un lien fait d'un seul symbole (« ◄ ») prend son titre pour nom (6.1) ; la colonne triée d'un tableau dit son ordre ; les menus disent dès le départ s'ils sont ouverts (7.1) ; les boutons de la navigation d'un test disent l'état de leur question, pas seulement par la couleur (3.1) ; le bouton « Marquer la question » porte le nom de son texte visible ; le cadre d'un contenu H5P a un titre (2.1) ; les actions répétées dans un tableau (« Modifier », « Déplacer ») disent la ligne qu'elles touchent (6.1, 11.9) ; les liens et boutons faits d'une seule icône prennent le titre de l'icône pour nom (6.2) ; les graphiques des rapports sont des images nommées par leur titre, leurs données dans le tableau qui suit (1.1) ; le focus clavier revient au contrôle qui a ouvert une fenêtre, même quand la page l'a redessiné entre-temps (12.8) ; les actions des messages d'un forum disent le message qu'elles touchent ; les abréviations de l'interface (H5P, SCORM, LTI…) sont expliquées ; les formulaires disent combien de temps la session dure sans activité ; les icônes de l'éditeur sont ignorées et son chemin nommé (1.2, 12.6) ; les attributs de présentation de l'éditeur et des tableaux disparaissent (10.1) ; les identifiants répétés par le tiroir des messages sont uniques (8.2) ; les tableaux du résumé des données et le rapport de l'utilisateur du carnet de notes reçoivent leur titre, leurs en-têtes et un résumé (5.1, 5.4, 5.6) ; une page sans titre de niveau 1 en reçoit un (9.1). Ce qu'un thème ne peut pas réparer est listé dans la déclaration d'accessibilité et signalé à Moodle.

Un thème ne rend pas une plateforme conforme à lui seul : les contenus des cours comptent aussi, et un audit manuel reste nécessaire avant de déclarer la conformité.

## Développement

- **Styles** : `scss/epure.scss` importe, dans l'ordre de compilation, les fichiers de `scss/epure/`, un par sujet (en-tête, page de cours, activités, mode sombre…). La palette, les formes et les états sont exposés en propriétés CSS `--epure-*`, à utiliser dans un SCSS personnalisé ou un plugin : leur référence est dans [docs/Variables-CSS.md](docs/Variables-CSS.md).
- **IOMAD** : tout ce qu'Épure utilise d'IOMAD passe par `theme_epure\iomad` (détection, API, contexte d'entreprise, noms des tables, adresses des pages). IOMAD 5.1 a renommé ses tables et ses classes ; cette classe connaît les deux.
- **Ordre du cours** : `theme_epure\course_structure` donne les activités d'un cours dans l'ordre de la page du cours, celles d'une sous-section à la place de la sous-section (Moodle les range à la fin du cours) ; la prochaine activité, la position et les activités précédente et suivante le suivent.
- **Cache** : la progression, la prochaine activité et la prochaine échéance de chaque cours d'un apprenant, et les événements de sa semaine, sont gardées 5 minutes dans le cache `learnerprogress`, et oubliées aussitôt quand une activité ou un cours est terminé, un devoir ou une tentative de test remis, ou que les activités ou l'achèvement du cours changent.
- **Compatibilité** : l'intégration continue teste Moodle 4.5 à 5.3 et IOMAD 4.5, 5.0, 5.1 et 5.2 ; les tests Behat couvrent les formats de cours thématique, hebdomadaire (avec une sous-section), activité unique et informel, avec axe-core, et tournent aussi sur IOMAD (un apprenant d'une entreprise voit sa couleur et son logo, un utilisateur sans entreprise la couleur du site, « Mes cours » d'IOMAD est la page par rôle d'Épure). Les scénarios IOMAD portent l'étiquette `@theme_epure_iomad`.
- **Performances** (Moodle 4.5, apprenant, face à Boost) : feuille de style +9 %, JavaScript inchangé, HTML d'environ +10 à 15 %, aucun décalage de mise en page ; même temps serveur, sauf sur le tableau de bord, où la vue d'ensemble de l'apprenant calcule la progression de chaque cours (+130 ms avant le cache de 0.26.0 ; une fois en cache, la vue d'ensemble prend environ 5 ms au lieu de 60 à 80 ms). Détails dans la documentation ([Développement](docs/D%C3%A9veloppement.md)).

Les variables de la palette sont exposées en propriétés CSS (`--epure-brand`, `--epure-brand-text`, `--epure-on-brand`, etc.) pour les SCSS personnalisés.

Tests :

```
vendor/bin/phpunit --testsuite theme_epure_testsuite
vendor/bin/behat --config <behat_dataroot>/behatrun/behat/behat.yml --tags @theme_epure
```

Les tests Behat passent l'audit axe-core de Moodle (« the page should meet accessibility standards ») sur le tableau de bord, les préférences d'affichage, la déclaration d'accessibilité et son formulaire pas à pas, la page de cours, les pages d'activité, le catalogue, la recherche rapide, les formulaires longs, la fenêtre « Ajouter un bloc », Ma synthèse et le réglage des émoticônes. Le pré-audit de la version courante (Moodle 4.5, Moodle 5.3 et IOMAD, par rôle, en clair, en sombre et sur téléphone, contrôles au clavier) est dans la documentation ([Pré-audit d'accessibilité](docs/Pr%C3%A9-audit-d%E2%80%99accessibilit%C3%A9.md)).

## Licence

GNU GPL v3 ou ultérieure. Les polices fournies sont sous SIL Open Font License 1.1 (voir `fonts/` et `thirdpartylibs.xml`).
