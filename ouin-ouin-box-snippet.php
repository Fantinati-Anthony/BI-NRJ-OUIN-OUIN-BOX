<!--
=====================================================================
  🍌 OUIN-OUIN BOX — Snippet WordPress  (AUCUN <?php : pur front-end)
  ---------------------------------------------------------------
  Colle TOUT ce fichier dans un snippet de type HTML / "Content" :
    • Plugin "Code Snippets"  -> type "Content"  (PAS "Function (PHP)")
    • Plugin "WPCode"         -> type "HTML Snippet"
    • OU un bloc Gutenberg "HTML personnalisé"
  Puis place-le via son shortcode, ou en auto-insert (en-tête/pied de page,
  ce qui evite que wpautop ajoute des <p> parasites).
  Le mode "Instantané" marche sans rien d'autre. Le mode "IA Replicate"
  necessite le snippet PHP companion : ouin-ouin-replicate-proxy.php
=====================================================================
-->
<!-- OOB ========================== OUIN-OUIN BOX ========================== -->
<div class="oob-widget">
  <div class="oob-head">
    <h2 class="oob-title"><span class="oob-banane">🍌</span> OUIN-OUIN BOX</h2>
    <p class="oob-baseline">Transforme n'importe quelle chanson en chant de Minion <em>« ba-ba-ba ouin ouin&nbsp;! »</em></p>
  </div>

  <!-- 1. Upload -->
  <div class="oob-drop" tabindex="0" role="button" aria-label="Choisir un fichier audio">
    <p>📂 Clique ou glisse une chanson ici</p>
    <small>MP3, WAV, M4A, OGG…</small>
    <input type="file" class="oob-file" accept="audio/*" hidden />
  </div>
  <audio class="oob-player" controls hidden></audio>

  <!-- Onglets -->
  <div class="oob-tabs">
    <button type="button" class="oob-tab oob-tab--active" data-tab="instant">⚡ Instantané</button>
    <button type="button" class="oob-tab" data-tab="ia">🤖 IA Replicate</button>
  </div>

  <!-- Mode instantané -->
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

  <!-- Mode IA -->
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
    <input type="text" class="oob-proxy" placeholder="URL du proxy (défaut : /wp-json/oob/v1/generate)" />
    <button type="button" class="oob-btn oob-ia" disabled>🚀 Transformer avec l'IA</button>
    <p class="oob-note">⚠️ L'IA Replicate passe OBLIGATOIREMENT par un proxy serveur (ta clé ne doit jamais être dans la page). Active le snippet PHP companion <code>ouin-ouin-replicate-proxy.php</code>.</p>
  </div>

  <p class="oob-status" aria-live="polite"></p>
  <p class="oob-foot">Fait avec 🍌 et beaucoup de ouin-ouin. Bello&nbsp;!</p>
</div>
<style>
.oob-widget{
  --oob-jaune:#ffe21f; --oob-jaune2:#f5c518; --oob-bleu:#1d6fd6; --oob-bleu2:#14508f; --oob-noir:#1a1a1a;
  font:16px/1.45 "Trebuchet MS","Comic Sans MS",system-ui,sans-serif;
  color:var(--oob-noir); max-width:560px; margin:24px auto; padding:24px;
  background:radial-gradient(circle at 20% 15%,#fff39b 0,transparent 45%),var(--oob-jaune);
  border:4px solid var(--oob-noir); border-radius:22px; box-shadow:0 12px 34px rgba(0,0,0,.22);
}
.oob-widget *{ box-sizing:border-box; }
.oob-head{ text-align:center; margin-bottom:16px; }
.oob-title{ margin:0; font-size:1.9rem; color:var(--oob-bleu2); text-shadow:2px 2px 0 #fff; }
.oob-banane{ display:inline-block; animation:oob-wobble 1.4s ease-in-out infinite; }
@keyframes oob-wobble{ 0%,100%{transform:rotate(-8deg)} 50%{transform:rotate(8deg) translateY(-3px)} }
.oob-baseline{ margin:.4em 0 0; font-size:.95rem; color:#5a4a00; }
.oob-drop{
  border:3px dashed var(--oob-bleu); border-radius:16px; padding:26px 16px; text-align:center;
  background:#f3f8ff; cursor:pointer; transition:.15s; outline:none; color:var(--oob-bleu2);
}
.oob-drop:hover,.oob-drop:focus,.oob-drop.oob-drag{ background:#d9ebff; transform:scale(1.01); }
.oob-drop p{ margin:0 0 4px; font-weight:bold; }
.oob-drop small{ color:#777; }
.oob-player{ display:block; width:100%; margin-top:14px; }
.oob-tabs{ display:flex; gap:8px; margin:18px 0 14px; }
.oob-tab{
  flex:1; padding:10px; border:3px solid var(--oob-noir); border-radius:12px; background:#fff;
  font:inherit; font-weight:bold; cursor:pointer; transition:.15s; color:var(--oob-noir);
}
.oob-tab--active{ background:var(--oob-jaune); }
.oob-presets{ display:flex; flex-wrap:wrap; gap:8px; margin-bottom:14px; }
.oob-preset{
  border:2px solid var(--oob-noir); background:var(--oob-jaune); border-radius:999px;
  padding:6px 13px; font:inherit; font-weight:bold; font-size:.82rem; cursor:pointer; transition:.15s; color:var(--oob-noir);
}
.oob-preset:hover{ background:var(--oob-jaune2); transform:translateY(-2px); }
.oob-ctrl{ display:block; margin:14px 0; }
.oob-ctrl > span{ display:flex; justify-content:space-between; font-weight:bold; font-size:.9rem; margin-bottom:6px; }
.oob-v{ color:var(--oob-bleu); font-weight:bold; }
.oob-range{ -webkit-appearance:none; appearance:none; width:100%; height:10px; border-radius:10px; background:var(--oob-jaune2); outline:none; }
.oob-range::-webkit-slider-thumb{ -webkit-appearance:none; appearance:none; width:24px; height:24px; border-radius:50%; background:var(--oob-bleu); border:3px solid #fff; cursor:pointer; box-shadow:0 2px 6px rgba(0,0,0,.3); }
.oob-range::-moz-range-thumb{ width:24px; height:24px; border-radius:50%; background:var(--oob-bleu); border:3px solid #fff; cursor:pointer; }
.oob-voice,.oob-proxy{ width:100%; padding:11px; border:3px solid var(--oob-noir); border-radius:12px; font:inherit; background:#fff; color:var(--oob-noir); }
.oob-voice{ margin-top:4px; }
.oob-proxy{ margin:10px 0; }
.oob-btns{ display:flex; gap:10px; }
.oob-btn{
  flex:1; width:100%; padding:14px; margin-top:10px; border:4px solid var(--oob-noir); border-radius:14px;
  background:var(--oob-bleu); color:#fff; font:inherit; font-weight:bold; font-size:1.05rem; cursor:pointer; transition:.15s;
}
.oob-btn:hover:not(:disabled){ background:var(--oob-bleu2); transform:translateY(-2px); }
.oob-btn--jaune{ background:var(--oob-jaune); color:var(--oob-noir); }
.oob-btn--jaune:hover:not(:disabled){ background:var(--oob-jaune2); }
.oob-btn:disabled{ opacity:.45; cursor:not-allowed; }
.oob-note{ background:#fff8d6; border-left:5px solid var(--oob-jaune2); padding:11px 13px; border-radius:8px; font-size:.82rem; line-height:1.4; margin:12px 0 0; color:#5a4a00; }
.oob-note code{ background:#fff; padding:1px 5px; border-radius:4px; }
.oob-status{ text-align:center; font-weight:bold; min-height:22px; margin:12px 0 0; }
.oob-foot{ text-align:center; font-size:.78rem; color:#5a4a00; margin:10px 0 0; }
.oob-hidden{ display:none !important; }
</style>
<script>
(function () {
  "use strict";
  var me = document.currentScript;

  function init() {
    // --- résolution de l'instance (multi-instances OK, pas d'ID en dur) ---
    // On remonte les frères précédents du <script> (il y a le <style> entre les deux)
    // jusqu'à trouver SA propre .oob-widget ; sinon 1re instance non initialisée.
    var root = null;
    if (me) {
      var node = me.previousElementSibling;
      while (node && !(node.classList && node.classList.contains("oob-widget"))) {
        node = node.previousElementSibling;
      }
      root = node;
    }
    if (!root) root = document.querySelector(".oob-widget:not([data-oob-init])");
    if (!root || root.dataset.oobInit) return;
    root.dataset.oobInit = "1";

    var q  = function (s) { return root.querySelector(s); };
    var qa = function (s) { return root.querySelectorAll(s); };

    // --- état ---
    var ctx = null, audioBuffer = null, currentFile = null, live = null, polling = null;
    var params = { pitch: 7, depth: 400, rate: 3, nasal: 15, iapitch: 10 };

    var drop   = q(".oob-drop");
    var file   = q(".oob-file");
    var player = q(".oob-player");
    var status = q(".oob-status");
    var playBtn = q(".oob-play"), stopBtn = q(".oob-stop"), dlBtn = q(".oob-dl"), iaBtn = q(".oob-ia");

    function say(m) { status.textContent = m; }
    function fmt(k, v) {
      if (k === "pitch" || k === "iapitch") return (v > 0 ? "+" : "") + v + " demi-tons";
      if (k === "depth") return v + " cents";
      if (k === "rate")  return v + " Hz";
      if (k === "nasal") return v + " dB";
      return v;
    }
    function getCtx() {
      if (!ctx) ctx = new (window.AudioContext || window.webkitAudioContext)();
      return ctx;
    }

    // ---------- UPLOAD ----------
    drop.addEventListener("click", function () { file.click(); });
    drop.addEventListener("keydown", function (e) { if (e.key === "Enter" || e.key === " ") { e.preventDefault(); file.click(); } });
    ["dragenter", "dragover"].forEach(function (ev) {
      drop.addEventListener(ev, function (e) { e.preventDefault(); drop.classList.add("oob-drag"); });
    });
    ["dragleave", "drop"].forEach(function (ev) {
      drop.addEventListener(ev, function (e) { e.preventDefault(); drop.classList.remove("oob-drag"); });
    });
    drop.addEventListener("drop", function (e) {
      if (e.dataTransfer && e.dataTransfer.files[0]) handleFile(e.dataTransfer.files[0]);
    });
    file.addEventListener("change", function () { if (file.files[0]) handleFile(file.files[0]); });

    function handleFile(f) {
      if (!f.type || f.type.indexOf("audio") !== 0) { say("❌ Ce n'est pas un fichier audio."); return; }
      currentFile = f;
      if (player.src) URL.revokeObjectURL(player.src);
      player.src = URL.createObjectURL(f);
      player.hidden = false;
      iaBtn.disabled = false;
      say("⏳ Décodage de l'audio…");
      f.arrayBuffer().then(function (buf) {
        return getCtx().decodeAudioData(buf.slice(0));
      }).then(function (decoded) {
        audioBuffer = decoded;
        playBtn.disabled = false; dlBtn.disabled = false;
        say("✅ Prêt ! Choisis un preset et écoute.");
      }).catch(function () {
        audioBuffer = null;
        playBtn.disabled = true; dlBtn.disabled = true;
        say("⚠️ Format non décodable pour le mode instantané. L'IA reste dispo.");
      });
    }

    // ---------- SLIDERS / PRESETS ----------
    qa(".oob-range").forEach(function (r) {
      var k = r.dataset.k;
      r.addEventListener("input", function () {
        params[k] = parseFloat(r.value);
        var label = q('.oob-v[data-for="' + k + '"]');
        if (label) label.textContent = fmt(k, params[k]);
      });
    });
    var PRESETS = {
      bebe:     { pitch: 5,  depth: 500, rate: 4,   nasal: 16 },
      minion:   { pitch: 7,  depth: 400, rate: 3,   nasal: 15 },
      chipmunk: { pitch: 11, depth: 200, rate: 6,   nasal: 8  },
      pleureur: { pitch: 6,  depth: 750, rate: 2,   nasal: 20 }
    };
    qa(".oob-preset").forEach(function (b) {
      b.addEventListener("click", function () {
        var p = PRESETS[b.dataset.preset];
        Object.keys(p).forEach(function (k) {
          params[k] = p[k];
          var slider = q('.oob-range[data-k="' + k + '"]');
          if (slider) slider.value = p[k];
          var label = q('.oob-v[data-for="' + k + '"]');
          if (label) label.textContent = fmt(k, p[k]);
        });
        say("🎚️ Preset « " + b.textContent.trim() + " » chargé.");
      });
    });

    // ---------- ONGLETS ----------
    qa(".oob-tab").forEach(function (t) {
      t.addEventListener("click", function () {
        qa(".oob-tab").forEach(function (x) { x.classList.remove("oob-tab--active"); });
        t.classList.add("oob-tab--active");
        q(".oob-pane--instant").hidden = (t.dataset.tab !== "instant");
        q(".oob-pane--ia").hidden = (t.dataset.tab !== "ia");
      });
    });

    // ---------- MOTEUR OUIN-OUIN ----------
    function buildGraph(audioCtx, buffer, dest) {
      var src = audioCtx.createBufferSource();
      src.buffer = buffer;
      src.playbackRate.value = Math.pow(2, params.pitch / 12); // pitch aigu (+ accélère = effet chipmunk)

      var hp = audioCtx.createBiquadFilter();
      hp.type = "highpass"; hp.frequency.value = 750; hp.Q.value = 0.7;
      var peak = audioCtx.createBiquadFilter();
      peak.type = "peaking"; peak.frequency.value = 1700; peak.Q.value = 5; peak.gain.value = params.nasal;

      // vibrato "ouin-ouin" : LFO (Hz) -> gain (cents) -> src.detune (cents)
      var lfo = audioCtx.createOscillator();
      lfo.type = "triangle"; lfo.frequency.value = params.rate;
      var lfoGain = audioCtx.createGain();
      lfoGain.gain.value = params.depth;
      lfo.connect(lfoGain).connect(src.detune);

      src.connect(hp).connect(peak).connect(dest);
      return { src: src, lfo: lfo };
    }

    function stopLive() {
      if (live) {
        try { live.src.onended = null; live.src.stop(); live.lfo.stop(); } catch (e) {}
        live = null;
      }
      stopBtn.disabled = true;
    }

    playBtn.addEventListener("click", function () {
      if (!audioBuffer) return;
      var c = getCtx();
      c.resume().then(function () {
        stopLive();
        live = buildGraph(c, audioBuffer, c.destination);
        live.lfo.start();
        live.src.start();
        stopBtn.disabled = false;
        say("🔊 Ça fait ouin-ouin !");
        live.src.onended = function () { stopLive(); say("✅ Terminé."); };
      });
    });
    stopBtn.addEventListener("click", function () { stopLive(); say("⏹️ Stop."); });

    // ---------- DOWNLOAD (OfflineAudioContext -> WAV) ----------
    dlBtn.addEventListener("click", function () {
      if (!audioBuffer) return;
      say("⏺️ Rendu du ouin-ouin…");
      dlBtn.disabled = true;
      try {
        var rate = Math.pow(2, params.pitch / 12);
        var sr = audioBuffer.sampleRate;
        var frames = Math.ceil((audioBuffer.duration / rate) * sr) + Math.ceil(sr * 0.4);
        var off = new OfflineAudioContext(audioBuffer.numberOfChannels || 2, frames, sr);
        var g = buildGraph(off, audioBuffer, off.destination);
        g.lfo.start(0); g.src.start(0);
        off.startRendering().then(function (rendered) {
          var blob = audioBufferToWav(rendered);
          var url = URL.createObjectURL(blob);
          var a = document.createElement("a");
          a.href = url; a.download = "ouin-ouin.wav";
          document.body.appendChild(a); a.click(); a.remove();
          setTimeout(function () { URL.revokeObjectURL(url); }, 4000);
          dlBtn.disabled = false;
          say("💾 Fichier ouin-ouin téléchargé !");
        }).catch(function (e) { dlBtn.disabled = false; say("❌ Rendu impossible : " + e.message); });
      } catch (e) { dlBtn.disabled = false; say("❌ " + e.message); }
    });

    function audioBufferToWav(buf) {
      var numCh = buf.numberOfChannels, sr = buf.sampleRate, n = buf.length;
      var bytes = 44 + n * numCh * 2;
      var ab = new ArrayBuffer(bytes), view = new DataView(ab);
      var ws = function (o, s) { for (var i = 0; i < s.length; i++) view.setUint8(o + i, s.charCodeAt(i)); };
      ws(0, "RIFF"); view.setUint32(4, bytes - 8, true); ws(8, "WAVE");
      ws(12, "fmt "); view.setUint32(16, 16, true); view.setUint16(20, 1, true);
      view.setUint16(22, numCh, true); view.setUint32(24, sr, true);
      view.setUint32(28, sr * numCh * 2, true); view.setUint16(32, numCh * 2, true);
      view.setUint16(34, 16, true); ws(36, "data"); view.setUint32(40, n * numCh * 2, true);
      var chans = [];
      for (var c = 0; c < numCh; c++) chans.push(buf.getChannelData(c));
      var off = 44;
      for (var i = 0; i < n; i++) {
        for (var ch = 0; ch < numCh; ch++) {
          var s = Math.max(-1, Math.min(1, chans[ch][i]));
          view.setInt16(off, s < 0 ? s * 0x8000 : s * 0x7FFF, true);
          off += 2;
        }
      }
      return new Blob([view], { type: "audio/wav" });
    }

    // ---------- MODE IA (proxy serveur) ----------
    iaBtn.addEventListener("click", function () {
      if (!currentFile) { say("❌ Charge d'abord une chanson."); return; }
      var base = (q(".oob-proxy").value || "").trim() || "/wp-json/oob/v1/generate";
      // Sécurité : le proxy doit être sur le même domaine (jamais d'envoi du fichier ailleurs).
      try {
        if (new URL(base, window.location.href).origin !== window.location.origin) {
          say("❌ Le proxy doit être sur le même domaine (sécurité)."); return;
        }
      } catch (e) { say("❌ URL de proxy invalide."); return; }
      var statusUrl = base.replace(/\/generate\/?$/, "/status");
      var voice = q(".oob-voice").value;
      iaBtn.disabled = true;
      if (polling) { clearInterval(polling); polling = null; }
      say("🤖 Envoi à l'IA…");

      var fd = new FormData();
      fd.append("audio", currentFile);
      fd.append("voice", voice);
      fd.append("pitch", String(params.iapitch));

      fetch(base, { method: "POST", body: fd })
        .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, d: d }; }); })
        .then(function (res) {
          var d = res.d || {};
          if (!res.ok || d.error) throw new Error(d.error || ("HTTP " + res.status));
          if (d.output) return finishIA(d.output);
          if (!d.id) throw new Error("Réponse inattendue du proxy.");
          say("⏳ L'IA travaille… (ça peut prendre 1-2 min)");
          var tries = 0, errs = 0;
          function stopPoll(msg) { clearInterval(polling); polling = null; iaBtn.disabled = false; if (msg) say(msg); }
          polling = setInterval(function () {
            if (++tries > 160) { stopPoll("⌛ Délai dépassé — réessaie."); return; } // ~6-7 min max
            fetch(statusUrl + "?id=" + encodeURIComponent(d.id))
              .then(function (r) { return r.json(); })
              .then(function (s) {
                errs = 0;
                if (s.status === "succeeded" && s.output) { clearInterval(polling); polling = null; finishIA(s.output); }
                else if (s.status === "failed" || s.status === "canceled") { stopPoll("❌ L'IA a échoué : " + (s.error || s.status)); }
              })
              .catch(function () { if (++errs >= 5) stopPoll("❌ Connexion au proxy perdue."); });
          }, 2500);
        })
        .catch(function (e) { iaBtn.disabled = false; say("❌ " + e.message + " — le proxy PHP est-il actif ?"); });

      function finishIA(out) {
        var url = Array.isArray(out) ? out[0] : out;
        if (player.src && player.src.indexOf("blob:") === 0) URL.revokeObjectURL(player.src);
        player.src = url; player.hidden = false; player.play();
        iaBtn.disabled = false;
        say("✅ Voix IA reçue !");
      }
    });
  }

  if (document.readyState !== "loading") init();
  else document.addEventListener("DOMContentLoaded", init);
})();
</script>
<!-- /OOB ===================================================================== -->
