<?php
/**
 * Markup du widget rendu par le shortcode [ouin_ouin_box].
 *
 * @package OuinOuinBox
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="oob-widget">
	<div class="oob-head">
		<h2 class="oob-title"><span class="oob-banane">🍌</span> OUIN-OUIN BOX</h2>
		<p class="oob-baseline">Transforme n'importe quelle chanson en chant de Minion <em>« ba-ba-ba ouin ouin&nbsp;! »</em></p>
	</div>

	<div class="oob-drop" tabindex="0" role="button" aria-label="Choisir un fichier audio">
		<p>📂 Clique ou glisse une chanson ici</p>
		<small>MP3, WAV, M4A, OGG…</small>
		<input type="file" class="oob-file" accept="audio/*" hidden />
	</div>
	<audio class="oob-player" controls hidden></audio>

	<div class="oob-tabs">
		<button type="button" class="oob-tab oob-tab--active" data-tab="instant">⚡ Instantané</button>
		<button type="button" class="oob-tab" data-tab="ia">🤖 IA Replicate</button>
	</div>

	<div class="oob-pane oob-pane--instant">
		<div class="oob-presets">
			<button type="button" class="oob-preset" data-preset="bebe">😭 Bébé chougne</button>
			<button type="button" class="oob-preset" data-preset="minion">🟡 Minion</button>
			<button type="button" class="oob-preset" data-preset="chipmunk">🐿️ Écureuil</button>
			<button type="button" class="oob-preset" data-preset="pleureur">💧 Ultra ouin-ouin</button>
		</div>

		<label class="oob-ctrl">
			<span>Hauteur (aigu) <b class="oob-v" data-for="pitch">+7 demi-tons</b></span>
			<input type="range" class="oob-range" data-k="pitch" min="0" max="14" step="0.5" value="7" />
		</label>
		<label class="oob-ctrl">
			<span>Profondeur du ouin-ouin <b class="oob-v" data-for="depth">400 cents</b></span>
			<input type="range" class="oob-range" data-k="depth" min="0" max="800" step="10" value="400" />
		</label>
		<label class="oob-ctrl">
			<span>Vitesse du ouin-ouin <b class="oob-v" data-for="rate">3 Hz</b></span>
			<input type="range" class="oob-range" data-k="rate" min="0.5" max="9" step="0.1" value="3" />
		</label>
		<label class="oob-ctrl">
			<span>Nasillard 👃 <b class="oob-v" data-for="nasal">15 dB</b></span>
			<input type="range" class="oob-range" data-k="nasal" min="0" max="22" step="1" value="15" />
		</label>

		<div class="oob-btns">
			<button type="button" class="oob-btn oob-btn--jaune oob-play" disabled>▶️ Écouter</button>
			<button type="button" class="oob-btn oob-stop" disabled>⏹️ Stop</button>
		</div>
		<button type="button" class="oob-btn oob-dl" disabled>⬇️ Télécharger le .wav</button>
		<p class="oob-note">Tout se passe dans ton navigateur : pitch aigu + vibrato « ouin-ouin » + timbre nasillard. Aucune clé, aucun serveur.</p>
	</div>

	<div class="oob-pane oob-pane--ia" hidden>
		<label class="oob-ctrl">
			<span>Voix Replicate</span>
			<select class="oob-voice">
				<option value="Squidward">Squidward (aigu)</option>
				<option value="Plankton">Plankton</option>
				<option value="MrKrabs">Mr Krabs</option>
			</select>
		</label>
		<label class="oob-ctrl">
			<span>Pitch global <b class="oob-v" data-for="iapitch">+10 demi-tons</b></span>
			<input type="range" class="oob-range" data-k="iapitch" min="0" max="14" step="1" value="10" />
		</label>
		<button type="button" class="oob-btn oob-ia" disabled>🚀 Transformer avec l'IA</button>
		<p class="oob-note oob-ia-note">⚠️ Le mode IA nécessite une clé Replicate (Réglages → Ouin-Ouin Box). Le fichier transite uniquement par ton propre site.</p>
	</div>

	<p class="oob-status" aria-live="polite"></p>
	<p class="oob-foot">Fait avec 🍌 et beaucoup de ouin-ouin. Bello&nbsp;!</p>
</div>
