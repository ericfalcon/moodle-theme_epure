# Plugins compatibles

Les plugins d'autres auteurs vérifiés avec Épure : les formats de cours, les modules d'activité et quelques autres. Pour chacun, ce qui est vérifié, sur quelle version de Moodle, et ce qu'Épure a dû corriger pour qu'il s'affiche correctement.

Deux sortes de vérifications :

- **Intégration continue (CI)** : à chaque modification du thème, et chaque samedi, le plugin est installé et sa page passe l'audit d'accessibilité axe-core dans tous les affichages d'Épure (clair, sombre, jaune sur noir, crème, téléphone, texte à 200 %). Une régression se voit avant la publication.
- **À la main** : la page vérifiée dans un navigateur, en clair et en sombre, au moment indiqué, sans contrôle automatique depuis.

« Aucune correction nécessaire » signifie que le plugin s'affiche correctement avec Épure tel qu'il est. Les corrections sont faites dans le thème, sans modifier le plugin.

## Formats de cours

La page d'un cours de chaque format, côté apprenant, passe l'audit axe-core dans tous les affichages (`tests/behat/course_formats_plugins.feature`). Les formats de Moodle (Thématique, Hebdomadaire, Activité unique, Informel), avec les sous-sections, sont testés de la même façon.

| Format | Vérifié | Moodle | Ce qu'Épure corrige |
|---|---|---|---|
| Grid (`format_grid`) | CI | 4.5 | Aucune correction nécessaire. |
| Collapsed Topics (`format_topcoll`) | CI | 4.5, 5.2 | Les sections, que le format présente comme des régions, redeviennent les éléments de leur liste (RGAA 9.3). Les boutons de dépliage, gris clair sur bleu clair (3,9:1), prennent la couleur de la marque. |
| Flexible Sections (`format_flexsections`) | CI | 5.2, 5.3 | Aucune correction nécessaire. |
| Tiles (`format_tiles`) | CI ; à la main en 5.0 | 5.2 | Les titres et les libellés de progression, en gris clairs (2,6:1 à 3,9:1), prennent le texte du thème. Mode sombre : les couleurs du format. |
| Section tabs (`format_sectiontabs`) | CI | 4.5, 5.2, 5.3 | L'onglet actif garde sa couleur de texte en sombre et en jaune sur noir. La couleur choisie pour le cours est ajustée au plus près pour atteindre 4,5:1 dans tous les affichages. Avec Section tabs 1.4, « Continuer » mène là où l'apprenant s'était arrêté ; sur téléphone, une rangée offre la section précédente et suivante, à la place de la barre du format. |
| OneTopic (`format_onetopic`) | CI | 4.5, 5.2, 5.3 | Aucune correction nécessaire. |
| Buttons (`format_buttons`) | CI | 4.5, 5.2, 5.3 | Les listes aux enfants qui n'en sont pas des éléments, la liste déroulante sans nom, « Tout replier » laissé vide. Sur téléphone, avec un grand texte, l'en-tête de section passe sur deux lignes. |
| Multitopic (`format_multitopic`) | CI | 5.3 | Aucune correction nécessaire. |
| Designer (`format_designer`) | CI | 5.2 | Les types et visites des activités, en gris clair ; les liens vides et les liens faits d'une seule photo ; les sections de l'index du cours, sans leur rôle d'élément d'arbre ; « Marquer comme fait » en mode sombre. |
| Edwiser Course Formats (`format_remuiformat`) | CI (archive du Marketplace) | 4.5, 5.3 | Mode sombre : ses cartes, les activités de la section générale, les sections de sa liste et ses badges, peints en blanc quel que soit le mode. Les barres de progression sans nom ; le badge de catégorie, vert clair sur blanc (2,4:1), aux couleurs de la marque. |
| Trail (`format_trail`) | À la main (5.0.0.0) | 4.5 | Mode sombre : la boîte d'une section ouverte depuis le parcours et les actions d'édition de ses images, restées blanches. |

## Modules d'activité

Les 47 modules d'autres plugins les plus installés (annuaire de Moodle, par nombre d'installations). Pour chacun, deux vérifications :

- **Affichage** : la page de l'activité, côté apprenant, passe l'audit axe-core dans tous les affichages, sur une version de Moodle que prend en charge sa branche (`tests/behat/activity_plugins.feature`).
- **Guide « Accessibilité du cours »** : le guide lit ce que l'enseignant y a écrit (liste dans `theme_epure\content_sources::KNOWN`), de l'une de ces trois façons :
  - **contenu** : le guide lit leurs tables, en plus de la description et des fichiers ;
  - **description et fichiers** : ils contiennent tout ce qu'écrit l'enseignant ; le reste est fait des contributions des apprenants, d'une attestation, d'un registre ou d'une notification ;
  - **à confirmer** : le contenu vient d'ailleurs (vidéo, réunion, exercice externe) ; l'enseignant le confirme, comme pour un paquet SCORM.

Un plugin qui n'est pas dans cette liste peut donner son contenu au guide par une fonction : voir [Accessibilité](Accessibilit%C3%A9.md).

| Module | Moodle (CI) | Guide | Ce qu'Épure corrige |
|---|---|---|---|
| 360° feedback (`mod_threesixo`) | 5.3 | Description et fichiers | Aucune correction nécessaire. |
| Attendance (`mod_attendance`) | 5.3 | Description et fichiers | Les cases à cocher et les flèches de dates, agrandies à 24 px (WCAG 2.5.8). |
| Attendance Register (`mod_attendanceregister`) | 4.5 | Description et fichiers | Les tableaux qui défilent en largeur sans aucun contrôle, rendus atteignables au clavier. |
| Board (`mod_board`) | 5.3 | Description et fichiers | Les en-têtes de colonnes, en mode sombre et en jaune sur noir. |
| Booking (`mod_booking`) | 5.3 | Contenu (les options) | Aucune correction nécessaire. |
| Certificate Beautiful (`mod_certificatebeautiful`) | 5.3 | Description et fichiers | Les cadres dans la page, sans titre. |
| Checklist (`mod_checklist`) | 5.3 | Description et fichiers | Aucune correction nécessaire. |
| Choice group (`mod_choicegroup`) | 5.3 | Description et fichiers | Aucune correction nécessaire. |
| Content pages (`mod_icontent`) | 5.3 | Contenu (les pages) | Aucune correction nécessaire. |
| Course certificate (`mod_coursecertificate`) | 4.5 à 5.2, IOMAD 4.5 à 5.2 | Description et fichiers | En jaune sur noir, les fonds clairs, textes gris et alertes. Épure fournit un modèle d'attestation aux couleurs de la marque. |
| Custom certificate (`mod_customcert`) | 5.3 | Description et fichiers | Aucune correction nécessaire. |
| Dialogue (`mod_dialogue`) | 4.5 | Description et fichiers | En mode sombre et en jaune sur noir, ses encadrés, menus, onglets et boutons, dessinés avec les couleurs claires de Bootstrap 2. Les listes aux enfants qui n'en sont pas des éléments. |
| Diary (`mod_diary`) | 5.3 | Contenu (les consignes) | Les champs nommés par le texte qui les précède. |
| Face-to-face (`mod_facetoface`) | 4.5 | Contenu (les sessions) | Aucune correction nécessaire. |
| Game (`mod_game`) | 5.3 | Contenu (textes avant et après le jeu) | Aucune correction nécessaire. |
| GeoGebra (`mod_geogebra`) | 5.2 | À confirmer | Aucune correction nécessaire. |
| H5P (`mod_hvp`) | 5.2 (guide seulement) | Contenu des paquets H5P | Page non testée : elle ne peut pas afficher une activité sans son paquet. |
| HotPot (`mod_hotpot`) | 5.3 | Contenu (pages d'entrée et de sortie) ; exercice à confirmer | Les couleurs des exercices, en mode sombre et en jaune sur noir. |
| Interactive Video (`mod_interactivevideo`) | 5.3 | Contenu (interactions, écran de fin) ; vidéo à confirmer | Aucune correction nécessaire. |
| Jitsi (`mod_jitsi`) | 5.3 | À confirmer | Les éléments de ses listes d'onglets. |
| Journal (`mod_journal`) | 5.3 | Description et fichiers | Aucune correction nécessaire. |
| Learning map (`mod_learningmap`) | 5.1 (guide seulement) | Contenu (la carte) | Page non testée : un avertissement PHP dans son propre code arrête le test. |
| Lightbox Gallery (`mod_lightboxgallery`) | 5.3 | Contenu (images et légendes) | Aucune correction nécessaire. |
| Media collection (`mod_mediagallery`) | 5.3 | Description et fichiers | Aucune correction nécessaire. |
| Mindmap (`mod_mindmap`) | 5.0 | Contenu (la carte) | Aucune correction nécessaire. |
| MS Teams (`mod_msteams`) | 4.5 (guide seulement) | À confirmer | Page non testée : elle appelle une fonction que Moodle a retirée (`url_print_heading`). |
| Offline Quiz (`mod_offlinequiz`) | 5.2 | Description et fichiers | Aucune correction nécessaire. |
| Open Forum (`mod_hsuforum`) | 5.1 | Description et fichiers | Aucune correction nécessaire. |
| Organizer (`mod_organizer`) | 5.2 | Description et fichiers | Les icônes nommées sans rôle ; les champs nommés par le texte qui les précède ; les tableaux plus larges que la page, mis dans un cadre qui défile ; les cases à cocher à 24 px, limitées à ses pages ; les couleurs de sens de Bootstrap en mode sombre ; sur Moodle 5.x, le texte d'information plus foncé (4,35:1 seulement sur le gris de la page). |
| PDF Annotation (`mod_pdfannotator`) | 5.0 | Description et fichiers | Aucune correction nécessaire. |
| PDF Protect (`mod_pdfprotect`) | 5.3 | Description et fichiers | Les cadres sans titre, nommés par le titre de la page. |
| Pulse (`mod_pulse`) | 5.0 | Description et fichiers | Aucune correction nécessaire. |
| Questionnaire (`mod_questionnaire`) | 5.3 | Contenu (questions, introduction, page de fin) | Aucune correction nécessaire. |
| Realtime Quiz (`mod_realtimequiz`) | 5.3 | Contenu (les questions) | En jaune sur noir, les boutons de formulaire sans les classes de Bootstrap. |
| Reengagement (`mod_reengagement`) | 4.5 | Description et fichiers | Aucune correction nécessaire. |
| Scheduler (`mod_scheduler`) | 5.2 | Contenu (consignes de réservation) | Aucune correction nécessaire. |
| Simple Certificate (`mod_simplecertificate`) | 5.1 | Description et fichiers | Aucune correction nécessaire. |
| Sticky Notes (`mod_stickynotes`) | 5.1 | Description et fichiers | Aucune correction nécessaire. |
| Student folder (`mod_publication`) | 5.2 | Description et fichiers | Aucune correction nécessaire. |
| StudentQuiz (`mod_studentquiz`) | 5.1 | Description et fichiers | Les compteurs de mauvaises réponses et de désapprobations, en rouge plus foncé (sous 4,5:1 avec le fond crème). |
| Subcourse (`mod_subcourse`) | 5.3 | Description et fichiers | Aucune correction nécessaire. |
| Super Video (`mod_supervideo`) | 5.3 | À confirmer | Aucune correction nécessaire. |
| Turnitin (`mod_turnitintooltwo`) | 5.3 (guide seulement) | À confirmer | Page non testée : elle ne peut pas afficher une activité sans compte Turnitin. |
| Unilabel (`mod_unilabel`) | 5.3 | Contenu (accordéons, grilles, carrousels, tableaux d'images) | Aucune correction nécessaire. |
| Video Time (`mod_videotime`) | 5.2 | Contenu (description de la vidéo) ; vidéo à confirmer | Aucune correction nécessaire. |
| Virtual Programming Lab (`mod_vpl`) | 5.3 | Description et fichiers | Le numéro de version en bas de ses pages, dans un encadré blanc, en mode sombre. |
| Zoom (`mod_zoom`) | 5.3 | À confirmer | Aucune correction nécessaire. |

## Autres plugins

| Plugin | Vérifié | Moodle | Ce qu'Épure corrige |
|---|---|---|---|
| Components for Learning (`tiny_c4l`) | À la main (3.3.2) | 5.0 | Mode sombre : les couleurs de ses encadrés. La lecture à voix haute de « Aa » lit leur texte (« Astuce », « Attention »…). |
| Certificate (`tool_certificate`) | CI, avec Course certificate | 4.5 à 5.2, IOMAD 4.5 à 5.2 | Épure fournit un modèle d'attestation aux couleurs de la marque. |
| Boost dark (`local_boost_dark`) | À la main (1.4.8) | 5.0 | Sur téléphone, son bouton « Light mode » ne garde que son icône, pour laisser à l'écran l'interrupteur du mode édition. Il fait double emploi avec le mode sombre d'Épure, qui calcule ses contrastes : préférez celui d'Épure. |
| Moodle Adminer (`local_adminer`) | À la main | 5.0 | Sur téléphone, son lien quitte l'en-tête ; l'outil reste dans Administration du site › Serveur. |

## Un plugin qui n'est pas dans cette page

Un plugin qui impose ses propres couleurs (fonds blancs, textes gris) peut devenir illisible en mode sombre. Vérifiez-le en clair et en sombre, avec un compte d'apprenant, avant de l'ouvrir aux utilisateurs. Signalez un défaut sur le [dépôt du thème](https://github.com/ericfalcon/moodle-theme_epure/issues), pour qu'Épure le prenne en charge et que le plugin rejoigne cette page.
