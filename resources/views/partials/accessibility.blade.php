<!-- Accessibility Widget -->
<div id="accessibility-widget" 
     style="position: fixed; bottom: 20px; right: 20px; z-index: 9999; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; max-width: 90vw;">

  <button id="toggle-widget"
    style="background:#3949ab; color: white; padding: 10px; border: none; border-radius: 50%; font-size: 20px; box-shadow: 0 4px 6px rgba(0,0,0,0.3); cursor: pointer;"
    aria-label="Toggle Accessibility Options">
    ♿
  </button>

  <div id="accessibility-options"
       style="display: none; width: 260px; max-width: 90vw; margin-top: 10px; padding: 15px; background: #f0f4ff; border-radius: 10px; box-shadow: 0 6px 12px rgba(0,0,0,0.2); animation: fadeIn 0.3s ease; overflow-y: auto; max-height: 80vh;">
    <h4 style="margin-bottom: 12px; text-align: center; color:#222; font-size: 16px;">Aksesibilitas</h4>

    <label><input type="checkbox" id="zoomText"> Zoom Teks</label><br>
    <label><input type="checkbox" id="voiceMode"> Mode Suara</label><br>
    <label><input type="checkbox" id="desaturate"> Desaturasi</label><br>
    <label><input type="checkbox" id="highContrast"> Kontras Tinggi</label><br>
    <label><input type="checkbox" id="dyslexiaFont"> Font Disleksia</label><br>
    <label><input type="checkbox" id="hideImages"> Sembunyikan Gambar</label><br>

    <label> Rata Tulisan:
      <select id="textAlign">
        <option value="">Default</option>
        <option value="left">Kiri</option>
        <option value="center">Tengah</option>
        <option value="right">Kanan</option>
      </select>
    </label><br>

    <label> Spasi Teks:
      <input type="range" id="textSpacing" min="0" max="10" value="0">
    </label><br>

    <label> Tinggi Garis:
      <input type="range" id="lineHeight" min="1" max="3" step="0.1" value="1.5">
    </label><br>

    <label><input type="checkbox" id="pauseAnimation"> Jeda Animasi</label><br>
    <label><input type="checkbox" id="bigCursor"> Kursor Besar</label><br>
    <label><input type="checkbox" id="underlineLinks"> Garis Bawah Tautan</label><br>
    <label><input type="checkbox" id="enableTooltip"> Tooltip Aktif</label><br>
    <label><input type="checkbox" id="moveWidget"> Pindah Posisi Widget</label><br>

    <button id="resetAccessibility"
      style="margin-top: 12px; padding: 8px 12px; background: #d32f2f; color: white; border: none; border-radius: 6px; cursor: pointer; width: 100%;">
      Reset Aksesibilitas
    </button>
  </div>
</div>

<!-- Font Disleksia -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/antijingoist/open-dyslexic/webkit.css">

<!-- Styles -->
<style>
  @keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
  }
  .zoomed { font-size: 120% !important; }
  .grayscale { filter: grayscale(100%) !important; }
  .high-contrast { filter: contrast(200%) !important; background-color: black !important; color: yellow !important; }
  .dyslexia-font { font-family: 'OpenDyslexic', Arial, sans-serif !important; }
  .hide-images img { display: none !important; }
  .paused-animations * { animation: none !important; transition: none !important; }
  .big-cursor { cursor: url('https://cur.cursors-4u.net/cursors/cur-11/cur1007.cur'), auto !important; }
  .underline-links a { text-decoration: underline !important; }

  @media (max-width: 480px) {
    #accessibility-options {
      bottom: 70px !important;
      max-width: 95vw !important;
    }
  }
</style>

<!-- Script -->
<script>
  document.addEventListener('DOMContentLoaded', () => {
    const toggle = id => document.getElementById(id);
    const panel = toggle('accessibility-options');

    toggle('toggle-widget')?.addEventListener('click', () => {
      panel.style.display = (panel.style.display === 'none' || panel.style.display === '') ? 'block' : 'none';
    });

    const toggleClass = (id, className) => {
      const el = toggle(id);
      el?.addEventListener('change', e => {
        document.body.classList.toggle(className, e.target.checked);
      });
    };

    toggleClass('zoomText', 'zoomed');
    toggleClass('desaturate', 'grayscale');
    toggleClass('highContrast', 'high-contrast');
    toggleClass('dyslexiaFont', 'dyslexia-font');
    toggleClass('hideImages', 'hide-images');
    toggleClass('pauseAnimation', 'paused-animations');
    toggleClass('bigCursor', 'big-cursor');
    toggleClass('underlineLinks', 'underline-links');

    toggle('textAlign')?.addEventListener('change', e => {
      document.body.style.textAlign = e.target.value || '';
    });

    toggle('textSpacing')?.addEventListener('input', e => {
      document.body.style.letterSpacing = ${e.target.value}px;
    });

    toggle('lineHeight')?.addEventListener('input', e => {
      document.body.style.lineHeight = e.target.value;
    });

    toggle('moveWidget')?.addEventListener('change', e => {
      const widget = toggle('accessibility-widget');
      widget.style.left = e.target.checked ? '20px' : 'auto';
      widget.style.right = e.target.checked ? 'auto' : '20px';
    });

    // Voice Mode
    let voiceEnabled = false;
    let lastSpoken = '';
    let indonesianVoice = null;
    let firstInteraction = false;

    function loadVoices() {
      const voices = speechSynthesis.getVoices();
      indonesianVoice = voices.find(v => v.lang.includes('id')) || voices[0];
    }

    if ('speechSynthesis' in window) {
      speechSynthesis.onvoiceschanged = loadVoices;
      loadVoices();

      toggle('voiceMode')?.addEventListener('change', e => {
        voiceEnabled = e.target.checked;
        if (voiceEnabled && indonesianVoice) {
          const msg = new SpeechSynthesisUtterance("Selamat datang di website Perumda Pasar Kota Tangerang.");
          msg.voice = indonesianVoice;
          speechSynthesis.speak(msg);
        } else {
          speechSynthesis.cancel();
        }
      });

      document.body.addEventListener('click', () => {
        if (!firstInteraction) {
          firstInteraction = true;
          if (voiceEnabled && indonesianVoice) {
            const silent = new SpeechSynthesisUtterance('');
            silent.voice = indonesianVoice;
            speechSynthesis.speak(silent);
          }
        }
      });

      document.body.addEventListener('mouseover', e => {
        if (!voiceEnabled || !indonesianVoice || !firstInteraction) return;
        const target = e.target;
        const text = target.innerText || target.alt || target.title || '';
        const clean = text.trim();
        if (clean && clean !== lastSpoken) {
          speechSynthesis.cancel();
          const utter = new SpeechSynthesisUtterance(clean);
          utter.voice = indonesianVoice;
          speechSynthesis.speak(utter);
          lastSpoken = clean;
        }
      });
    }

    toggle('enableTooltip')?.addEventListener('change', e => {
      if (e.target.checked) {
        document.querySelectorAll('*:not(script):not(style)').forEach(el => {
          if (!el.title && el.innerText.trim()) {
            el.title = el.innerText.trim();
          }
        });
      } else {
        document.querySelectorAll('[title]').forEach(el => el.removeAttribute('title'));
      }
    });

    toggle('resetAccessibility')?.addEventListener('click', () => {
      document.body.className = '';
      document.body.style = '';
      toggle('accessibility-widget').style.left = 'auto';
      toggle('accessibility-widget').style.right = '20px';
      document.querySelectorAll('#accessibility-options input[type="checkbox"]').forEach(cb => cb.checked = false);
      toggle('textAlign').value = '';
      toggle('textSpacing').value = 0;
      toggle('lineHeight').value = 1.5;
      if ('speechSynthesis' in window) {
        speechSynthesis.cancel();
      }
      voiceEnabled = false;
      document.querySelectorAll('[title]').forEach(el => el.removeAttribute('title'));
    });
  });
</script>