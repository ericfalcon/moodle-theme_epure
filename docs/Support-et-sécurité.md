# Support et sécurité

Cette page s'adresse aux administrateurs et aux responsables d'une plateforme qui envisagent Épure, ou qui l'exploitent : ce qui est pris en charge, comment les problèmes sont traités, ce que le thème embarque et ce qu'il expose sans connexion.

## L'essentiel en six étapes

1. **Compatibilité** : la [matrice](#compatibilité) ci-dessous.
2. **Installation** : [Installation](Installation.md), puis [Mise en production](Mise-en-production.md) pour un site en service (sauvegarde, mode maintenance, retour arrière).
3. **Démonstration** : [demo.ericfalcon.fr](https://demo.ericfalcon.fr), pour voir le thème avant de l'installer.
4. **Accessibilité** : [Accessibilité](Accessibilit%C3%A9.md) et le [rapport de pré-audit](Pr%C3%A9-audit-d%E2%80%99accessibilit%C3%A9.md).
5. **Données personnelles** : [Données personnelles](Donn%C3%A9es-personnelles.md), à transmettre à votre délégué à la protection des données.
6. **Support** : les [sections ci-dessous](#signaler-un-problème).

## Compatibilité

| | Pris en charge | Testé en intégration continue |
|---|---|---|
| Moodle | 4.5 LTS, 5.0, 5.1, 5.2, 5.3 | toutes, à chaque modification ; la version de développement (6.0) chaque semaine |
| IOMAD | 4.5, 5.0, 5.1, 5.2 | toutes, à chaque modification. **IOMAD 5.3 n'est pas encore pris en charge** : il n'est pas encore publié |
| PHP | 8.1 à 8.4 | 8.1, 8.3, 8.4. Avec PHP 8.1, le PDF de « Ma synthèse » n'est pas balisé (PDF/UA à partir de PHP 8.2) |
| Base de données | PostgreSQL, MariaDB, MySQL, dans les versions exigées par votre version de Moodle | PostgreSQL pour toutes les versions ; MariaDB 11.4 avec Moodle 4.5 et 5.3. MySQL n'est pas testé séparément |
| Navigateurs | les navigateurs pris en charge par Moodle | Chrome à chaque modification ; Firefox et WebKit (le moteur de Safari et de l'iPhone) sur une version de Moodle chacun |

Les formats de cours, activités et plugins vérifiés avec Épure sont dans [Plugins compatibles](Plugins-compatibles.md).

## Versions et mises à jour

- **Une seule branche** (`main`) couvre toutes les versions de Moodle et d'IOMAD prises en charge : il n'y a pas de paquet à choisir selon votre version de Moodle.
- **Seule la dernière version reçoit des correctifs**, y compris de sécurité. Mettre à jour Épure ne demande pas de mettre à jour Moodle, tant que votre version de Moodle reste dans la matrice.
- **On met à jour depuis n'importe quelle version antérieure** : la mise à jour de la base de données reprend les réglages et les migre si besoin. Chaque version indique dans le [journal des modifications](../CHANGES.md) si elle ajoute des réglages (la plupart n'en ajoutent aucun).
- **Chaque version publiée a son étiquette** `v<version>` sur GitHub et son paquet attaché à la release : le paquet de la Marketplace Moodle est reproductible depuis le code.
- La version d'Épure est vérifiée avant chaque publication par toute l'intégration continue (PHPUnit, Behat avec les contrôles axe-core dans chaque affichage, comparaison visuelle des pages, contrôles de code de Moodle).

## Ce que le thème embarque

Épure est un thème enfant de Boost, mais il ne se limite pas à un habillage : il apporte des fonctions que les administrateurs doivent connaître pour l'exploiter.

- **Quatre tables** dans la base de données : le vocabulaire, les documents de « Ma synthèse », les résultats et les scores du guide d'accessibilité des cours. Les données personnelles qu'elles contiennent (les documents de « Ma synthèse », les points d'accessibilité confirmés par les enseignants) sont exportées et effacées par l'API de confidentialité de Moodle, comme les préférences d'affichage, enregistrées en préférences d'utilisateur.
- **Deux tâches planifiées** (effacement des documents expirés de « Ma synthèse », calcul des scores d'accessibilité des cours), visibles dans Administration du site › Serveur › Tâches planifiées.
- **Des services web**, pour les pages du thème et l'application Moodle ; deux seulement sont ouverts sans connexion (ci-dessous).
- **Des caches** de Moodle (progression des apprenants, résultats du guide d'accessibilité, recherche des visiteurs…), purgés avec les autres.
- **Des envois d'e-mails** aux couleurs de la marque, par le système de messagerie de Moodle.
- **Aucun service externe** n'est appelé ; aucune police, aucun script n'est chargé depuis un autre site.

Une mise à jour d'Épure peut donc modifier la base de données : faites-la comme celle d'un plugin, selon [Mise en production](Mise-en-production.md).

## Quitter Épure

Revenir à Boost se fait en deux temps, le premier réversible. **Choisir Boost** (Administration du site › Présentation › Thèmes, et pour les catégories, cohortes ou entreprises IOMAD dont le thème est Épure) ne touche ni aux cours, ni aux activités, ni aux notes ; les corrections acceptées dans le guide d'accessibilité restent dans les textes des cours, et le vocabulaire reste en place, écrit dans la personnalisation de la langue. On perd ce que le thème affiche : les tableaux de bord de l'apprenant et de l'enseignant, le panneau « Aa » et ses préférences, la page de connexion et le pied de page, les entités, le guide « Accessibilité du cours » et ses scores, « Ma synthèse ». Les réglages et les données d'Épure sont gardés : le choisir de nouveau rend tout. **Désinstaller** ensuite (Administration du site › Plugins › Vue d'ensemble des plugins) retire définitivement ses réglages et ses tables et rend à Moodle ses chaînes d'origine ; désactivez d'abord l'application web installable si vous l'aviez activée ([Installation](Installation.md#désinstaller)). Pour garder le guide d'accessibilité avec Boost, installez avant le plugin [local_epurea11y](https://github.com/ericfalcon/moodle-local_epurea11y) ([Moodle Marketplace](https://marketplace.moodle.com/plugins/local_epurea11y)), qui reprend les confirmations et les scores.

## Ce qui est ouvert sans connexion

Sur un site où la connexion n'est pas obligatoire, deux fonctions d'Épure répondent aux visiteurs :

- **La recherche rapide des visiteurs** (service `theme_epure_quick_search_public`). Elle ne cherche que ce qu'un visiteur voit déjà : les cours visibles du catalogue, les catégories, les pages publiques (connexion, création de compte, déclaration d'accessibilité). Elle demande deux caractères au moins, rend six résultats par groupe au plus, et ne répond rien avec IOMAD (les cours y appartiennent aux entreprises) ni quand la connexion est obligatoire. Une même recherche est servie par le cache pendant cinq minutes : un robot qui interroge le catalogue en boucle coûte une lecture du cache plutôt qu'une recherche. En contrepartie, un cours rendu visible ou caché apparaît ou disparaît de ses résultats dans les cinq minutes (ou tout de suite, en purgeant les caches).
- **La page de vérification de « Ma synthèse »** (`/theme/epure/verify.php`). Elle ne montre un document qu'à qui possède son code (environ 59 bits de hasard) et bloque pendant dix minutes une adresse qui essaie 20 codes inconnus.

Tous les autres services du thème exigent une connexion, valident le contexte (l'activité, le cours) et vérifient la capacité de l'utilisateur.

## Accessibilité : ce que garantit le pré-audit

Le [pré-audit](Pr%C3%A9-audit-d%E2%80%99accessibilit%C3%A9.md) vérifie automatiquement, à chaque modification, les pages de Moodle avec axe-core dans tous les affichages d'Épure, plus des contrôles écrits pour le thème (contrastes, cibles, zoom, clavier). **Il ne remplace pas un audit manuel** RGAA ou WCAG : une partie des critères ne peut être jugée que par une personne (pertinence des alternatives, ordre de lecture, compréhension). La déclaration d'accessibilité de votre plateforme doit reposer sur un audit de votre site, avec vos contenus.

## Signaler un problème

- **Un défaut ou une demande** : une [issue sur GitHub](https://github.com/ericfalcon/moodle-theme_epure/issues), en français ou en anglais, avec les versions d'Épure, de Moodle (ou d'IOMAD), de PHP et de la base, la page, le rôle et l'affichage (clair ou sombre, préférences « Aa », téléphone ou ordinateur). Le [guide de contribution](../CONTRIBUTING.md) détaille ce qui aide.
- **Une faille de sécurité** : jamais dans une issue publique. Signalez-la en privé sur GitHub : dans le dépôt, **Security** › **Report a vulnerability**. Vous recevez une réponse sous une semaine. Une fois corrigée, la faille est décrite dans le journal des modifications avec la version qui la corrige, et vous êtes crédité si vous le souhaitez. La politique complète est dans [SECURITY.md](../SECURITY.md).

Épure est un logiciel libre (GNU GPL v3 ou ultérieure), maintenu sans contrat de support : les réponses sont données au mieux, les failles de sécurité en priorité.
