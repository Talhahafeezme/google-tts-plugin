let currentRange = null;
let currentAudio = null;

console.log("Brexil TTS: Script loaded and active.");

function showBrexilMenu(x, y, text) {
    console.log("Brexil TTS: Attempting to show menu at", x, y);
    
    let old = document.getElementById('brexil-menu');
    if (old) {
        console.log("Brexil TTS: Removing old menu.");
        old.remove();
    }
    
    let div = document.createElement('div');
    div.id = 'brexil-menu';
    div.style = `position:absolute; left:${x}px; top:${y-60}px; background:#1a1a1a; color:#fff; padding:10px 15px; border-radius:30px; z-index:99999; display:flex; gap:12px; align-items:center; font-family:sans-serif; box-shadow:0 10px 25px rgba(0,0,0,0.5);`;
    
    // Clean text for injection into onclick string
    let safeText = text.replace(/[`'"]/g, "");

    div.innerHTML = `
        <span onclick="playBrexilTTS('${safeText}','en-US', false)">🇬🇧 Listen</span>
        <span style="opacity:0.2">|</span>
        <span onclick="playBrexilTTS('${safeText}','ar-XA', true)">🇦🇪 Translate & Speak</span>
    `;
    document.body.appendChild(div);
    console.log("Brexil TTS: Menu successfully added to DOM.");
}

function playBrexilTTS(text, lang, translate) {
    console.log(`Brexil TTS: playBrexilTTS triggered. Lang: ${lang}, Translate: ${translate}`);
    
    if (currentAudio) {
        console.log("Brexil TTS: Stopping existing audio.");
        currentAudio.pause();
        document.querySelectorAll('.brexil-active-reading').forEach(el => el.replaceWith(el.innerText));
    }

    const menu = document.getElementById('brexil-menu');
    if (menu) menu.remove();
    
    let span = document.createElement('span');
    span.className = 'brexil-active-reading';
    
    try {
        currentRange.surroundContents(span);
        console.log("Brexil TTS: Text highlighted.");
    } catch(e) {
        console.error("Brexil TTS: Highlighting failed (likely multi-tag selection):", e);
    }

    console.log("Brexil TTS: Sending AJAX request to:", brexilSettings.ajaxurl);

    jQuery.post(brexilSettings.ajaxurl, {
        action: 'brexil_speak',
        text: text,
        lang: lang,
        translate: translate,
        nonce: brexilSettings.nonce
    }, function(res) {
        console.log("Brexil TTS: AJAX Response received:", res);
        
        if (res.audioContent) {
            console.log("Brexil TTS: Audio content found, starting playback.");
            currentAudio = new Audio("data:audio/mp3;base64," + res.audioContent);
            currentAudio.onended = () => {
                console.log("Brexil TTS: Audio finished.");
                span.replaceWith(span.innerText);
            };
            currentAudio.play();
        } else {
            console.error("Brexil TTS: No audio content in response. Check Google API settings.");
            span.replaceWith(span.innerText);
        }
    }).fail(function(xhr, status, error) {
        console.error("Brexil TTS: AJAX request failed:", status, error);
        console.log("Server Response:", xhr.responseText);
    });
}

// Ensure selection is captured
document.addEventListener('mouseup', function(e) {
    let sel = window.getSelection();
    let text = sel.toString().trim();

    if (text.length > 2) {
        console.log("Brexil TTS: Text selection detected:", text);
        currentRange = sel.getRangeAt(0).cloneRange();
        showBrexilMenu(e.pageX, e.pageY, text);
    }
});