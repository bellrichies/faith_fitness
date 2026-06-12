/**
 * Faith & Fitness Rally Lagos — Selfie Frame Generator
 * All photo processing is client-side only. No user photos are sent to the server.
 */
(function () {
    'use strict';

    window.FaithFitnessSelfieFrameBooted = true;

    // ── Config ────────────────────────────────────────────────────
    var API_CONFIG   = '/api/selfie-frame/config';
    var API_EVENTS   = '/api/selfie-frame/events';
    var CROP_CSS_URL = 'https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.css';
    var CROP_JS_URL  = 'https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.js';
    var MAX_BYTES    = 10 * 1024 * 1024; // 10 MB
    var ALLOWED_MIME = ['image/jpeg', 'image/jpg', 'image/png'];
    var SHARE_MSG    = "I’ve joined the movement! Join me at Faith & Fitness Rally Lagos. 🏋️‍♂️🙏";
    var SITE_URL     = 'https://faithfitness.cardinapoints.com.ng/selfie-frame';

    // ── State ─────────────────────────────────────────────────────
    var config      = null;
    var cropper     = null;
    var objectUrl   = null;
    var selectedText = '';
    var cropperLoadPromise = null;

    // ── DOM helpers ───────────────────────────────────────────────
    function el(id) { return document.getElementById(id); }
    function show(id) { var e = el(id); if (e) e.classList.remove('hidden'); }
    function hide(id) { var e = el(id); if (e) e.classList.add('hidden'); }

    function showConfigError(message) {
        var msg = el('sf-config-error-msg');
        if (msg && message) msg.textContent = message;
        hide('sf-loading');
        hide('sf-wizard');
        hide('sf-disabled');
        show('sf-config-error');
    }

    function showStep(step) {
        ['sf-step-text','sf-step-upload','sf-step-crop','sf-step-preview'].forEach(function (id) {
            var s = el(id);
            if (s) s.classList.remove('sf-active');
        });
        var target = el('sf-step-' + step);
        if (target) target.classList.add('sf-active');
        updateDots(step);
    }

    function updateDots(step) {
        var map = { text: 1, upload: 2, crop: 3, preview: 4 };
        var cur = map[step] || 1;
        [1,2,3,4].forEach(function (i) {
            var dot = el('dot-' + i);
            if (!dot) return;
            dot.classList.remove('active','done');
            if (i < cur) dot.classList.add('done');
            else if (i === cur) dot.classList.add('active');
        });
    }

    // ── Analytics ─────────────────────────────────────────────────
    function trackEvent(eventType, extra) {
        try {
            var payload = { event_type: eventType };
            if (config && config.active_template) {
                payload.template_id = config.active_template.id;
            }
            if (selectedText) payload.campaign_text = selectedText;
            payload.source = 'selfie-frame-page';
            if (extra) Object.assign(payload, extra);

            fetch(API_EVENTS, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify(payload),
            }).catch(function () {}); // silently ignore network failures
        } catch (e) {}
    }

    // ── Init ──────────────────────────────────────────────────────
    function init() {
        fetchConfig();
        wireListeners();
    }

    function fetchConfig() {
        show('sf-loading');
        hide('sf-wizard');
        hide('sf-disabled');
        hide('sf-config-error');

        fetchWithTimeout(API_CONFIG, { headers: { 'Accept': 'application/json' } }, 8000)
            .then(function (res) {
                if (!res.ok) {
                    throw new Error('Config request failed with HTTP ' + res.status + ' at ' + API_CONFIG + '.');
                }

                return res.json();
            })
            .then(function (res) {
                hide('sf-loading');
                if (!res.success || !res.data) {
                    showConfigError(res.message || 'Frame configuration was not available from the server.');
                    return;
                }
                config = res.data;
                // Fire page_view only after config loads — avoids concurrent session
                // lock contention with this fetch on PHP file-based sessions.
                trackEvent('page_view');
                if (!config.enabled) {
                    show('sf-disabled');
                    return;
                }
                buildCampaignOptions();
                show('sf-wizard');
                showStep('text');
            })
            .catch(function (error) {
                var message = error && error.message
                    ? error.message
                    : 'Unable to reach the frame configuration endpoint.';
                showConfigError(message);
            });
    }

    // ── Async helpers ──────────────────────────────────────────────
    function fetchWithTimeout(url, options, timeoutMs) {
        if (!window.AbortController) {
            return fetch(url, options);
        }

        var controller = new AbortController();
        var timer = window.setTimeout(function () {
            controller.abort();
        }, timeoutMs);

        var requestOptions = Object.assign({}, options || {}, { signal: controller.signal });

        return fetch(url, requestOptions).finally(function () {
            window.clearTimeout(timer);
        });
    }

    function ensureCropperReady() {
        if (window.Cropper) {
            return Promise.resolve();
        }

        if (cropperLoadPromise) {
            return cropperLoadPromise;
        }

        cropperLoadPromise = Promise.all([
            loadStylesheet(CROP_CSS_URL, 'sf-cropper-css'),
            loadScript(CROP_JS_URL, 'sf-cropper-js'),
        ]).then(function () {
            if (!window.Cropper) {
                throw new Error('Cropper library unavailable');
            }
        }).catch(function (error) {
            cropperLoadPromise = null;
            throw error;
        });

        return cropperLoadPromise;
    }

    function loadStylesheet(href, id) {
        return new Promise(function (resolve, reject) {
            var existing = document.getElementById(id);

            if (existing) {
                if (existing.getAttribute('data-loaded') === 'true') {
                    resolve();
                    return;
                }

                existing.addEventListener('load', resolve, { once: true });
                existing.addEventListener('error', reject, { once: true });
                return;
            }

            var link = document.createElement('link');
            var timer = window.setTimeout(function () {
                link.remove();
                reject(new Error('Stylesheet load timeout'));
            }, 8000);

            link.id = id;
            link.rel = 'stylesheet';
            link.href = href;
            link.crossOrigin = 'anonymous';
            link.onload = function () {
                window.clearTimeout(timer);
                link.setAttribute('data-loaded', 'true');
                resolve();
            };
            link.onerror = function () {
                window.clearTimeout(timer);
                link.remove();
                reject(new Error('Stylesheet load failed'));
            };
            document.head.appendChild(link);
        });
    }

    function loadScript(src, id) {
        return new Promise(function (resolve, reject) {
            var existing = document.getElementById(id);

            if (existing) {
                if (existing.getAttribute('data-loaded') === 'true') {
                    resolve();
                    return;
                }

                existing.addEventListener('load', resolve, { once: true });
                existing.addEventListener('error', reject, { once: true });
                return;
            }

            var script = document.createElement('script');
            var timer = window.setTimeout(function () {
                script.remove();
                reject(new Error('Script load timeout'));
            }, 8000);

            script.id = id;
            script.src = src;
            script.async = true;
            script.crossOrigin = 'anonymous';
            script.onload = function () {
                window.clearTimeout(timer);
                script.setAttribute('data-loaded', 'true');
                resolve();
            };
            script.onerror = function () {
                window.clearTimeout(timer);
                script.remove();
                reject(new Error('Script load failed'));
            };
            document.head.appendChild(script);
        });
    }

    // ── Step 1: Campaign text ──────────────────────────────────────
    function buildCampaignOptions() {
        var container = el('sf-text-options');
        if (!container || !config) return;

        container.innerHTML = '';

        if (!config.allow_text_selection) {
            selectedText = config.default_campaign_text || '';
            container.innerHTML = '<div class="rounded-xl border-2 border-[#22C55E] bg-[#F0FDF4] p-4 font-bold text-[#111] text-center">' +
                escHtml(selectedText) + '</div>';
            var nextBtn = el('sf-text-next');
            if (nextBtn) { nextBtn.disabled = false; nextBtn.removeAttribute('aria-disabled'); }
            return;
        }

        var texts = config.campaign_texts || [];
        if (!texts.length) {
            selectedText = config.default_campaign_text || 'I\'M JOINING THE MOVEMENT';
            container.innerHTML = '<div class="rounded-xl border-2 border-[#22C55E] bg-[#F0FDF4] p-4 font-bold text-[#111] text-center">' +
                escHtml(selectedText) + '</div>';
            var nb = el('sf-text-next');
            if (nb) { nb.disabled = false; nb.removeAttribute('aria-disabled'); }
            return;
        }

        texts.forEach(function (text) {
            var btn = document.createElement('button');
            btn.type = 'button';
            btn.setAttribute('role', 'radio');
            btn.setAttribute('aria-checked', 'false');
            btn.className = 'sf-text-option w-full text-left rounded-xl border-2 border-[#E5E7EB] px-4 py-3 font-bold text-[#111] transition-all hover:border-[#22C55E] hover:bg-[#F0FDF4] focus:outline-none focus:border-[#22C55E]';
            btn.textContent = text;
            btn.setAttribute('data-text', text);
            btn.addEventListener('click', function () { selectCampaignText(text); });
            container.appendChild(btn);
        });
    }

    function selectCampaignText(text) {
        selectedText = text;
        document.querySelectorAll('.sf-text-option').forEach(function (btn) {
            var isSelected = btn.getAttribute('data-text') === text;
            btn.setAttribute('aria-checked', isSelected ? 'true' : 'false');
            btn.classList.toggle('border-[#22C55E]', isSelected);
            btn.classList.toggle('bg-[#F0FDF4]', isSelected);
            btn.classList.remove('border-[#E5E7EB]');
            if (!isSelected) btn.classList.add('border-[#E5E7EB]');
        });
        var nextBtn = el('sf-text-next');
        if (nextBtn) { nextBtn.disabled = false; nextBtn.removeAttribute('aria-disabled'); }
    }

    // ── Step 2: Upload ─────────────────────────────────────────────
    function validateFile(file) {
        if (!file) return 'Please select a photo.';
        if (file.type === 'image/svg+xml' || file.name.toLowerCase().endsWith('.svg')) {
            return 'SVG files are not supported. Please upload a JPG or PNG.';
        }
        if (!ALLOWED_MIME.includes(file.type)) {
            return 'Please upload a JPG, JPEG, or PNG image.';
        }
        if (file.size > MAX_BYTES) {
            return 'Your image is larger than 10 MB. Please choose a smaller file.';
        }
        return null;
    }

    function handleFile(file) {
        var err = validateFile(file);
        var errDiv = el('sf-upload-error');
        var errMsg = el('sf-upload-error-msg');

        if (err) {
            if (errMsg) errMsg.textContent = err;
            if (errDiv) errDiv.classList.remove('hidden');
            return;
        }
        if (errDiv) errDiv.classList.add('hidden');

        trackEvent('photo_uploaded');

        // Revoke previous object URL
        if (objectUrl) { URL.revokeObjectURL(objectUrl); objectUrl = null; }

        objectUrl = URL.createObjectURL(file);

        // Load into cropper
        var img = el('sf-crop-img');
        if (img) {
            img.src = objectUrl;
            img.onload = function () {
                ensureCropperReady()
                    .then(function () {
                        showStep('crop');
                        window.requestAnimationFrame(initCropper);
                    })
                    .catch(function () {
                        trackEvent('generation_failed', { source: 'cropper_load_error' });
                        if (errMsg) errMsg.textContent = 'The photo editor could not load. Please refresh and try again.';
                        if (errDiv) errDiv.classList.remove('hidden');
                    });
            };
            img.onerror = function () {
                trackEvent('generation_failed', { source: 'image_load_error' });
                if (errMsg) errMsg.textContent = 'We could not read this image. Please try another photo.';
                if (errDiv) errDiv.classList.remove('hidden');
                URL.revokeObjectURL(objectUrl);
                objectUrl = null;
            };
        }
    }

    function initCropper() {
        if (cropper) { cropper.destroy(); cropper = null; }
        var img = el('sf-crop-img');
        if (!img) return;
        if (!window.Cropper) return;
        cropper = new Cropper(img, {
            aspectRatio: 1,
            viewMode: 1,
            dragMode: 'move',
            autoCropArea: 1,
            restore: false,
            guides: false,
            center: false,
            highlight: false,
            cropBoxMovable: false,
            cropBoxResizable: false,
            toggleDragModeOnDblclick: false,
        });
    }

    // ── Step 3: Generate ───────────────────────────────────────────
    function generateFrame() {
        var genBtn   = el('sf-generate-btn');
        var genLabel = el('sf-gen-label');
        var genSpin  = el('sf-gen-spin');
        var genErr   = el('sf-gen-error');

        if (genErr) genErr.classList.add('hidden');
        if (genBtn)  genBtn.disabled = true;
        if (genLabel) genLabel.textContent = 'Generating…';
        if (genSpin) genSpin.classList.remove('hidden');

        try {
            var croppedCanvas = cropper ? cropper.getCroppedCanvas({ width: 1080, height: 1080, imageSmoothingQuality: 'high' }) : null;
            if (!croppedCanvas) throw new Error('No cropper canvas');

            var finalCanvas = el('sf-preview-canvas');
            finalCanvas.width  = 1080;
            finalCanvas.height = 1080;
            var ctx = finalCanvas.getContext('2d');

            // Layer 1: cropped user photo
            ctx.drawImage(croppedCanvas, 0, 0, 1080, 1080);

            var tpl        = (config && config.active_template) ? config.active_template : null;
            var textLayout = tpl ? tpl.text_layout : null;
            var event      = (config && config.event) ? config.event : {};

            function applyText() {
                var layout = textLayout || {};

                // Layer 3: campaign text
                var ct = layout.campaign_text || { x:540, y:820, max_width:850, font_size:54, font_weight:'700', align:'center', color:'#ffffff' };
                ctx.font      = (ct.font_weight || '700') + ' ' + (ct.font_size || 54) + 'px "Space Grotesk", Inter, Arial, sans-serif';
                ctx.textAlign = ct.align || 'center';
                ctx.fillStyle = ct.color || '#ffffff';
                wrapText(ctx, selectedText || config.default_campaign_text || '', ct.x || 540, ct.y || 820, ct.max_width || 850, (ct.font_size || 54) * 1.3);

                // Layer 4: event date
                var ed = layout.event_date || { x:540, y:900, font_size:30, font_weight:'600', align:'center', color:'#ffffff' };
                ctx.font      = (ed.font_weight || '600') + ' ' + (ed.font_size || 30) + 'px "Space Grotesk", Inter, Arial, sans-serif';
                ctx.textAlign = ed.align || 'center';
                ctx.fillStyle = ed.color || '#ffffff';
                ctx.fillText(event.date || '', ed.x || 540, ed.y || 900);

                // Layer 5: venue
                var vn = layout.venue || { x:540, y:945, font_size:20, font_weight:'500', align:'center', color:'#ffffff' };
                ctx.font      = (vn.font_weight || '500') + ' ' + (vn.font_size || 20) + 'px Inter, Arial, sans-serif';
                ctx.textAlign = vn.align || 'center';
                ctx.fillStyle = vn.color || '#ffffff';
                ctx.fillText(truncateText(ctx, event.venue || '', 900), vn.x || 540, vn.y || 945);

                // Layer 6: website URL
                var wu = layout.website_url || { x:540, y:990, font_size:22, font_weight:'500', align:'center', color:'#ffffff' };
                ctx.font      = (wu.font_weight || '500') + ' ' + (wu.font_size || 22) + 'px Inter, Arial, sans-serif';
                ctx.textAlign = wu.align || 'center';
                ctx.fillStyle = wu.color || '#ffffff';
                ctx.fillText(event.website_url || '', wu.x || 540, wu.y || 990);

                finalize();
            }

            // Layer 2: transparent frame overlay
            if (tpl && tpl.overlay_url) {
                var overlay = new Image();
                overlay.crossOrigin = 'anonymous';
                overlay.onload  = function () { ctx.drawImage(overlay, 0, 0, 1080, 1080); applyText(); };
                overlay.onerror = function () { applyText(); }; // gracefully degrade if overlay fails
                overlay.src = tpl.overlay_url;
            } else {
                applyText();
            }

        } catch (e) {
            trackEvent('generation_failed');
            if (genErr) genErr.classList.remove('hidden');
            if (genBtn) genBtn.disabled = false;
            if (genLabel) genLabel.textContent = 'Generate My Frame';
            if (genSpin) genSpin.classList.add('hidden');
        }

        function finalize() {
            if (genBtn) genBtn.disabled = false;
            if (genLabel) genLabel.textContent = 'Generate My Frame';
            if (genSpin) genSpin.classList.add('hidden');

            trackEvent('preview_generated');
            wireShareButtons();
            showStep('preview');
        }
    }

    // ── Canvas helpers ─────────────────────────────────────────────
    function wrapText(ctx, text, x, y, maxWidth, lineHeight) {
        var words = text.split(' ');
        var line  = '';
        for (var i = 0; i < words.length; i++) {
            var test = line + (line ? ' ' : '') + words[i];
            if (ctx.measureText(test).width > maxWidth && line) {
                ctx.fillText(line, x, y);
                line  = words[i];
                y    += lineHeight;
            } else {
                line = test;
            }
        }
        if (line) ctx.fillText(line, x, y);
    }

    function truncateText(ctx, text, maxWidth) {
        if (ctx.measureText(text).width <= maxWidth) return text;
        var ellipsis = '…';
        while (text.length > 0 && ctx.measureText(text + ellipsis).width > maxWidth) {
            text = text.slice(0, -1);
        }
        return text + ellipsis;
    }

    // ── Download ───────────────────────────────────────────────────
    function downloadFrame() {
        var canvas = el('sf-preview-canvas');
        if (!canvas) return;

        trackEvent('download_clicked');

        canvas.toBlob(function (blob) {
            if (!blob) return;
            var a   = document.createElement('a');
            var url = URL.createObjectURL(blob);
            a.href     = url;
            a.download = 'faith-fitness-rally-selfie-frame.png';
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            URL.revokeObjectURL(url);
        }, 'image/png');
    }

    // ── Share buttons ──────────────────────────────────────────────
    function wireShareButtons() {
        var msg       = encodeURIComponent(SHARE_MSG);
        var pageUrl   = encodeURIComponent(SITE_URL);
        var shareText = encodeURIComponent(SHARE_MSG + ' ' + SITE_URL);

        var wa = el('sf-share-wa');
        var fb = el('sf-share-fb');
        var x  = el('sf-share-x');

        if (wa) wa.href = 'https://wa.me/?text=' + msg + '%20' + pageUrl;
        if (fb) fb.href = 'https://www.facebook.com/sharer/sharer.php?u=' + pageUrl;
        if (x)  x.href  = 'https://twitter.com/intent/tweet?text=' + shareText;

        [wa, fb, x].forEach(function (link) {
            if (!link) return;
            link.addEventListener('click', function () {
                trackEvent('share_clicked');
            });
        });
    }

    // ── Reset ──────────────────────────────────────────────────────
    function resetWizard() {
        if (cropper) { cropper.destroy(); cropper = null; }
        if (objectUrl) { URL.revokeObjectURL(objectUrl); objectUrl = null; }
        selectedText = '';

        var fileInput = el('sf-file-input');
        if (fileInput) fileInput.value = '';

        var cropImg = el('sf-crop-img');
        if (cropImg) cropImg.src = '';

        var canvas = el('sf-preview-canvas');
        if (canvas) { var ctx = canvas.getContext('2d'); ctx.clearRect(0, 0, 1080, 1080); }

        buildCampaignOptions();
        show('sf-wizard');
        showStep('text');
    }

    // ── Event wiring ───────────────────────────────────────────────
    function wireListeners() {
        // Step 1 → 2
        var textNext = el('sf-text-next');
        if (textNext) textNext.addEventListener('click', function () { showStep('upload'); });

        // Step 2: back
        var uploadBack = el('sf-upload-back');
        if (uploadBack) uploadBack.addEventListener('click', function () { showStep('text'); });

        // File input
        var fileInput = el('sf-file-input');
        if (fileInput) fileInput.addEventListener('change', function () {
            if (this.files && this.files[0]) handleFile(this.files[0]);
        });

        // Drag & drop
        var zone = el('sf-upload-zone');
        if (zone) {
            zone.addEventListener('dragover', function (e) { e.preventDefault(); zone.classList.add('drag-over'); });
            zone.addEventListener('dragleave', function ()  { zone.classList.remove('drag-over'); });
            zone.addEventListener('drop', function (e) {
                e.preventDefault();
                zone.classList.remove('drag-over');
                if (e.dataTransfer && e.dataTransfer.files[0]) handleFile(e.dataTransfer.files[0]);
            });
        }

        // Step 3: controls
        var cropBack = el('sf-crop-back');
        if (cropBack) cropBack.addEventListener('click', function () {
            if (cropper) { cropper.destroy(); cropper = null; }
            showStep('upload');
        });

        var zoomIn = el('sf-zoom-in');
        if (zoomIn) zoomIn.addEventListener('click', function () { if (cropper) cropper.zoom(0.1); });

        var zoomOut = el('sf-zoom-out');
        if (zoomOut) zoomOut.addEventListener('click', function () { if (cropper) cropper.zoom(-0.1); });

        var resetCrop = el('sf-reset-crop');
        if (resetCrop) resetCrop.addEventListener('click', function () { if (cropper) cropper.reset(); });

        var generateBtn = el('sf-generate-btn');
        if (generateBtn) generateBtn.addEventListener('click', function () { generateFrame(); });

        // Step 4: download
        var downloadBtn = el('sf-download-btn');
        if (downloadBtn) downloadBtn.addEventListener('click', function () { downloadFrame(); });

        // Step 4: generate another
        var anotherBtn = el('sf-another-btn');
        if (anotherBtn) anotherBtn.addEventListener('click', function () { resetWizard(); });

        // Instagram instructions toggle
        var igBtn = el('sf-share-ig-btn');
        var igDiv = el('sf-ig-instructions');
        if (igBtn && igDiv) {
            igBtn.addEventListener('click', function () {
                var isOpen = igDiv.classList.toggle('hidden');
                igBtn.setAttribute('aria-expanded', (!isOpen).toString());
                trackEvent('share_clicked', { source: 'instagram_instructions' });
            });
            // Start hidden — toggle opens it
            igDiv.classList.add('hidden');
        }

        // Register CTA analytics
        var regBtn = el('sf-register-btn');
        if (regBtn) regBtn.addEventListener('click', function () {
            trackEvent('register_clicked');
        });
    }

    // ── HTML escape ────────────────────────────────────────────────
    function escHtml(str) {
        return String(str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    }

    // ── Boot ───────────────────────────────────────────────────────
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

})();
