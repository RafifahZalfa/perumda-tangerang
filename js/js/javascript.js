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
        document.body.style.letterSpacing = `${e.target.value}px`;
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
        speechSynthesis.cancel();
        voiceEnabled = false;
        document.querySelectorAll('[title]').forEach(el => el.removeAttribute('title'));
    });
});
