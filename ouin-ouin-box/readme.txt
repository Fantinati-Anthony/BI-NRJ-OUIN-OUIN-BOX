=== Ouin-Ouin Box ===
Contributors: anthonyfantinati
Tags: audio, minion, voice, fun, replicate
Requires at least: 5.6
Tested up to: 6.7
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Transforme n'importe quelle chanson en chant de Minion « ouin-ouin » : effet instantané dans le navigateur + conversion IA optionnelle via Replicate.

== Description ==

Ajoute le shortcode `[ouin_ouin_box]` sur n'importe quelle page ou article pour afficher le widget Ouin-Ouin Box.

Deux modes :

* **⚡ Instantané** — l'utilisateur charge une chanson et l'entend transformée en voix aiguë de Minion directement dans le navigateur (Web Audio API). Pitch aigu réglable, vibrato « ouin-ouin », timbre nasillard, et téléchargement du résultat en .wav. Aucune clé ni serveur requis.
* **🤖 IA Replicate** — conversion vocale via le modèle `zsxkib/realistic-voice-cloning`. Nécessite un token Replicate. Le token reste côté serveur : le navigateur ne parle qu'à un proxy REST same-origin (`/wp-json/oob/v1/`), protégé par nonce et limiteur de débit.

== Installation ==

1. Copie le dossier `ouin-ouin-box` dans `wp-content/plugins/` (ou zippe-le et installe via Extensions → Ajouter → Téléverser).
2. Active l'extension.
3. Place `[ouin_ouin_box]` dans une page/article.
4. (Optionnel, pour le mode IA) Réglages → Ouin-Ouin Box : colle ton token Replicate. Mieux : définis `define('OOB_REPLICATE_TOKEN', 'r8_...');` dans wp-config.php.

== Frequently Asked Questions ==

= Le mode IA est-il obligatoire ? =
Non. Le mode Instantané fonctionne entièrement dans le navigateur, sans configuration.

= Ma clé Replicate est-elle exposée ? =
Non. Elle reste sur le serveur ; le navigateur n'appelle qu'un proxy REST de ton propre site.

== Changelog ==

= 1.0.0 =
* Version initiale : mode instantané (Web Audio) + mode IA (Replicate) + page de réglages.
