/* 🍌 OUIN-OUIN BOX — moteur front-end (vanilla JS, aucune dépendance) */
(function () {
  "use strict";

  var CFG = window.OOB_CONFIG || {};
  var REST = CFG.restUrl || "/wp-json/oob/v1/";
  if (REST.charAt(REST.length - 1) !== "/") REST += "/";

  function initAll() {
    var widgets = document.querySelectorAll(".oob-widget:not([data-oob-init])");
    for (var i = 0; i < widgets.length; i++) initOne(widgets[i]);
  }

  function initOne(root) {
    root.dataset.oobInit = "1";

    var q  = function (s) { return root.querySelector(s); };
    var qa = function (s) { return root.querySelectorAll(s); };

    var ctx = null, audioBuffer = null, currentFile = null, live = null, polling = null;
    var params = { pitch: 7, depth: 400, rate: 3, nasal: 15, iapitch: 10 };

    var drop    = q(".oob-drop");
    var file    = q(".oob-file");
    var player  = q(".oob-player");
    var status  = q(".oob-status");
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
    drop.addEventListener("keydown", function (e) {
      if (e.key === "Enter" || e.key === " ") { e.preventDefault(); file.click(); }
    });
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
      if (player.src && player.src.indexOf("blob:") === 0) URL.revokeObjectURL(player.src);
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
      bebe:     { pitch: 5,  depth: 500, rate: 4, nasal: 16 },
      minion:   { pitch: 7,  depth: 400, rate: 3, nasal: 15 },
      chipmunk: { pitch: 11, depth: 200, rate: 6, nasal: 8  },
      pleureur: { pitch: 6,  depth: 750, rate: 2, nasal: 20 }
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

      // vibrato « ouin-ouin » : LFO (Hz) -> gain (cents) -> src.detune (cents)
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
        if (frames > 100000000) { dlBtn.disabled = false; say("❌ Morceau trop long pour le rendu local — raccourcis-le."); return; }
        var off = new OfflineAudioContext(audioBuffer.numberOfChannels || 2, frames, sr);
        var g = buildGraph(off, audioBuffer, off.destination);
        g.lfo.start(0); g.src.start(0);
        g.lfo.stop(frames / sr); // arrêt programmé en fin de rendu
        off.startRendering().then(function (rendered) {
          var blob = audioBufferToWav(rendered);
          var url = URL.createObjectURL(blob);
          var a = document.createElement("a");
          a.href = url; a.download = "ouin-ouin.wav";
          document.body.appendChild(a); a.click(); a.remove();
          setTimeout(function () { URL.revokeObjectURL(url); }, 30000);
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

    // ---------- MODE IA (proxy REST same-origin) ----------
    iaBtn.addEventListener("click", function () {
      if (!currentFile) { say("❌ Charge d'abord une chanson."); return; }
      if (CFG.hasToken === false) { say("⚠️ Aucune clé Replicate (Réglages → Ouin-Ouin Box)."); return; }

      var headers = CFG.nonce ? { "X-WP-Nonce": CFG.nonce } : {};
      var voice = q(".oob-voice").value;
      iaBtn.disabled = true;
      if (polling) { clearInterval(polling); polling = null; }
      say("🤖 Envoi à l'IA…");

      var fd = new FormData();
      fd.append("audio", currentFile);
      fd.append("voice", voice);
      fd.append("pitch", String(params.iapitch));

      fetch(REST + "generate", { method: "POST", headers: headers, body: fd })
        .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, d: d }; }); })
        .then(function (res) {
          var d = res.d || {};
          if (!res.ok || d.error) throw new Error(d.error || ("HTTP " + res.status));
          if (d.output) return finishIA(d.output);
          if (!d.id) throw new Error("Réponse inattendue du serveur.");
          say("⏳ L'IA travaille… (ça peut prendre 1-2 min)");
          var tries = 0, errs = 0;
          function stopPoll(msg) { clearInterval(polling); polling = null; iaBtn.disabled = false; if (msg) say(msg); }
          if (polling) { clearInterval(polling); polling = null; } // anti-fuite si une requête était déjà en vol
          polling = setInterval(function () {
            if (++tries > 160) { stopPoll("⌛ Délai dépassé — réessaie."); return; } // ~6-7 min max
            fetch(REST + "status?id=" + encodeURIComponent(d.id), { headers: headers })
              .then(function (r) { return r.json(); })
              .then(function (s) {
                errs = 0;
                if (s.status === "succeeded" && s.output) { clearInterval(polling); polling = null; finishIA(s.output); }
                else if (s.status === "failed" || s.status === "canceled") { stopPoll("❌ L'IA a échoué : " + (s.error || s.status)); }
              })
              .catch(function () { if (++errs >= 5) stopPoll("❌ Connexion au serveur perdue."); });
          }, 2500);
        })
        .catch(function (e) { iaBtn.disabled = false; say("❌ " + e.message); });

      function finishIA(out) {
        var url = Array.isArray(out) ? out[0] : out;
        if (player.src && player.src.indexOf("blob:") === 0) URL.revokeObjectURL(player.src);
        player.src = url; player.hidden = false; player.play();
        iaBtn.disabled = false;
        say("✅ Voix IA reçue !");
      }
    });
  }

  if (document.readyState !== "loading") initAll();
  else document.addEventListener("DOMContentLoaded", initAll);
})();
