# Site de démonstration d'Épure

Ce dossier construit un site de démonstration d'Épure sur un Moodle neuf, et le remet dans son état de départ toutes les heures. Il n'est pas dans l'archive du plugin (`.gitattributes`) : récupérez ce dépôt sur le serveur de la démo.

## Ce que montre la démo

- **Quatre comptes**, affichés sur la page de connexion, mot de passe `Demo-2026!` :
  - `learner` : une apprenante déjà en route (trois activités faites, un devoir à rendre dans trois jours, un cours à continuer) ;
  - `teacher` : le mode édition, le guide « Accessibilité du cours », des devoirs à corriger, un forum ;
  - `manager` : le tableau de bord de gestion et la gestion des cours ;
  - `admin` : un administrateur du site, pour essayer les réglages d'Épure (Administration du site › Présentation › Épure). C'est un autre compte que celui du propriétaire de la démo, qui reste le seul à l'enregistrer (`snapshot.sh`).
- **Deux entités** : la catégorie « Health and safety », aux couleurs du site, avec sa cohorte, et « Management », en violet avec un en-tête en dégradé.
- **Trois cours** : « Safety at work » (format Thématique, avec une page « Formatting examples » qui contient tous les éléments de l'éditeur), « First aid » (format **Section tabs** s'il est installé, sinon Thématique) et « Managing a team » (format Hebdomadaire).
- Huit autres apprenants, pour remplir les participants, les notes et les travaux à corriger.
- Le logo d'Épure (celui de sa fiche sur le Moodle Plugins directory, `demo/logo.png`) dans l'en-tête, sur la page de connexion, sur téléphone et dans l'onglet du navigateur, et son bleu (#2a62b5) comme couleur de marque.
- Un bandeau en haut de chaque page, qui donne les comptes, rappelle la remise à zéro et mène à la fiche d'Épure sur moodle.org ; sur un ordinateur, il reste entre l'index du cours et le tiroir des blocs quand ils sont ouverts.

## Les verrous

Entre deux remises à zéro, un visiteur ne peut pas gêner les suivants :

- personne ne change son mot de passe, son profil ou ses fichiers privés ;
- le gestionnaire ne crée, ne modifie ni ne supprime de compte, ne supprime ni ne réinitialise de cours, ne touche pas aux rôles ;
- l'enseignant ne renomme ni ne déplace un cours, ne le réinitialise pas et n'y restaure pas de sauvegarde ;
- pas d'inscription libre ni d'accès invité, pas de thème de cours ou d'utilisateur, 2 Mo au plus par fichier déposé.

Le compte `admin` passe outre ces verrous : un administrateur peut tout faire de ce que Moodle permet depuis le web. Ce qui protège alors le serveur, ce sont les trois lignes du `config.php` ci-dessous, que `setup.php` exige avant de créer le compte : aucun programme lancé depuis un chemin réglé dans l'administration, aucun plugin installé depuis le web, aucun e-mail envoyé. Le reste (réglages, comptes, cours, mot de passe du compte `admin` lui-même, et celui du propriétaire) est défait par la remise à zéro de l'heure suivante. Ce qui reste possible entre deux remises : publier un contenu de son choix sur la démo (bloc Texte, HTML additionnel), et lire la configuration de PHP du serveur (Administration du site › Serveur › Info PHP). Pour couper cette dernière page, ajoutez au `.htaccess` du dossier web de Moodle (`public/` à partir de Moodle 5.1) :

```apache
<Files "phpinfo.php">
    Require all denied
</Files>
```

À ajouter dans le `config.php` de Moodle, avant la ligne `require_once(__DIR__ . '/lib/setup.php');` :

```php
$CFG->noemailever = true;          // Aucun e-mail ne part du site.
$CFG->preventexecpath = true;      // Les chemins des programmes ne se changent pas depuis le site.
$CFG->disableupdateautodeploy = true; // Aucun plugin ne s'installe depuis le site.
```

## Installation

Sur le serveur (Linux, avec PHP en ligne de commande, `rsync`, et `pg_dump`/`psql` ou `mysqldump`/`mysql`) :

1. Installez un Moodle 5.3 neuf (ou 4.5 à 5.2) sur son propre sous-domaine, par exemple `demo.votre-domaine.fr`, avec sa propre base de données et son propre dossier moodledata. Moodle 5.3 demande PostgreSQL 17 ou MariaDB 11.4 au moins.
2. Installez Épure dans `theme/epure` et, si vous voulez le montrer, le format Section tabs dans `course/format/sectiontabs`, puis lancez la mise à jour (Administration du site › Notifications, ou `php admin/cli/upgrade.php`).
3. Ajoutez les trois lignes du `config.php` ci-dessus.
4. Construisez la démo, en tant qu'utilisateur du serveur web (`www-data` par exemple) :

   ```bash
   git clone https://github.com/ericfalcon/moodle-theme_epure.git /opt/epure
   sudo -u www-data php /opt/epure/demo/setup.php --moodle=/var/www/demo
   ```

   `--password=…` change le mot de passe des quatre comptes (celui de la page de connexion suit). Le compte `admin` du site, s'il existe et n'est pas celui de la démo (l'administrateur qui a installé Moodle), arrête le script : renommez-le d'abord, son mot de passe serait affiché à tous.
5. Enregistrez l'état de départ :

   ```bash
   sudo -u www-data /opt/epure/demo/snapshot.sh /var/www/demo /var/lib/epure-demo
   ```

6. Programmez la remise à zéro toutes les heures, dans la crontab de l'utilisateur du serveur web (`sudo crontab -u www-data -e`) :

   ```
   0 * * * * /opt/epure/demo/reset.sh /var/www/demo /var/lib/epure-demo >> /var/log/epure-demo-reset.log 2>&1
   ```

   Gardez aussi la tâche cron habituelle de Moodle (`admin/cli/cron.php`, toutes les minutes).

## Remise à zéro

`reset.sh` met le site en maintenance, recharge la base de données de l'état de départ, remet les fichiers de moodledata (sans ses caches, sessions et fichiers temporaires), recale les dates sur le jour même (`refresh.php` : l'échéance du devoir de l'apprenante dans trois jours, celle du devoir à corriger passée de deux jours, la semaine du cours hebdomadaire, les dernières visites), vide les caches et rouvre le site : moins d'une minute pour la démo. Les visiteurs connectés sont déconnectés.

`php demo/setup.php --moodle=… --logo` installe le logo d'Épure et son bleu sur une démo déjà construite ; enregistrez ensuite l'état de départ avec `snapshot.sh`.

`php demo/setup.php --moodle=… --admin` ajoute le compte `admin` des visiteurs sur une démo déjà construite ; lancez ensuite `--texts` (le bandeau et la page de connexion le citent), puis `snapshot.sh`.

`php demo/setup.php --moodle=… --texts` remet le bandeau, le texte de la page de connexion et la navigation (Accueil, Tableau de bord, Mes cours) sur une démo déjà construite ; enregistrez ensuite l'état de départ avec `snapshot.sh`.

## Mettre la démo à jour

Après une nouvelle version d'Épure ou de Section tabs : remplacez le dossier du plugin, lancez la mise à jour de Moodle, puis enregistrez de nouveau l'état de départ avec `snapshot.sh`. Sans cela, la remise à zéro suivante remettrait l'ancienne base de données sous le nouveau code.

Pour changer le contenu de la démo, connectez-vous en administrateur, faites vos changements, puis lancez `snapshot.sh`.

## Ensuite

Indiquez l'adresse de la démo dans le champ « Demo URL » de la fiche d'Épure sur le Moodle Plugins directory, et dans le README du thème.
