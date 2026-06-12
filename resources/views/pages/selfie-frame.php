<?php
/**
 * Public Selfie Frame Generator — /selfie-frame
 * Photo processing is 100% client-side; no photos are sent to the server.
 */
?>

<!-- ── Hero ──────────────────────────────────────────────────── -->
<section class="bg-[#0A0A0A] text-white py-16 relative overflow-hidden">
    <div class="absolute inset-0 opacity-10" style="background:radial-gradient(ellipse at 60% 50%,#22C55E 0%,transparent 70%)" aria-hidden="true"></div>
    <div class="ctr relative">
        <div class="max-w-2xl">
            <span class="mlabel mlabel-p mb-4">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                Selfie Frame Generator
            </span>
            <h1 class="text-4xl sm:text-5xl font-black font-display leading-tight mb-4">
                Create Your <span class="tg">Faith &amp; Fitness</span> Rally Frame
            </h1>
            <p class="text-white/60 text-lg leading-relaxed mb-6">
                Upload your photo, generate your official 1080×1080 rally frame, and share your excitement with the world.
            </p>
            <div class="inline-flex items-center gap-2 rounded-full bg-white/5 border border-white/10 px-4 py-2 text-xs text-white/50">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#22C55E" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                Your photo is processed in your browser and is not stored on our server.
            </div>
        </div>
    </div>
</section>

<!-- ── How It Works ───────────────────────────────────────────── -->
<section class="bg-[#F8F8F8] sec-sm">
    <div class="ctr">
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <?php foreach ([
                ['1','Upload Photo',  'Choose a JPG or PNG from your device'],
                ['2','Crop & Fit',    'Adjust your photo to fit the frame'],
                ['3','Generate',      'Create your branded 1080×1080 image'],
                ['4','Share & Join',  'Download, share, and register'],
            ] as $s): ?>
            <div class="card p-5 text-center fade-up">
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-[#22C55E]/10 text-[#22C55E] font-black font-display text-lg mx-auto mb-3"><?= e($s[0]) ?></div>
                <p class="font-bold text-[#111] font-display text-sm mb-1"><?= e($s[1]) ?></p>
                <p class="text-xs text-[#6B7280] leading-snug"><?= e($s[2]) ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ── Generator ─────────────────────────────────────────────── -->
<section class="sec bg-white">
    <div class="ctr">
        <div id="sf-main" class="max-w-2xl mx-auto">

            <!-- Loading -->
            <div id="sf-loading" class="text-center py-16">
                <div class="flex h-12 w-12 items-center justify-center rounded-full bg-[#22C55E]/10 mx-auto mb-4">
                    <svg class="spin text-[#22C55E]" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83"/></svg>
                </div>
                <p class="text-[#6B7280] text-sm">Loading frame configuration&hellip;</p>
            </div>

            <!-- Disabled -->
            <div id="sf-disabled" class="sf-disabled-banner hidden" role="alert">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#D97706" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mx-auto mb-2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                <p class="font-bold text-amber-800 mb-1">Frame Generator Unavailable</p>
                <p class="text-sm text-amber-700">The selfie frame generator is temporarily disabled. Please check back soon.</p>
                <a href="/register" class="btn btn-primary mt-4 inline-flex">Register For Event</a>
            </div>

            <!-- Config error -->
            <div id="sf-config-error" class="hidden rounded-xl border border-red-200 bg-red-50 p-5 text-center" role="alert">
                <p class="font-bold text-red-700 mb-1">Unable to load frame configuration.</p>
                <p class="text-sm text-red-600 mb-3" id="sf-config-error-msg">Please refresh the page or try again later.</p>
                <button onclick="window.location.reload()" class="btn btn-outline" style="color:#991B1B;border-color:#FCA5A5">Retry</button>
            </div>

            <!-- ── Wizard ── -->
            <div id="sf-wizard" class="hidden">

                <div class="sf-step-indicator" aria-label="Progress" role="progressbar">
                    <div class="sf-step-dot active" id="dot-1" title="Step 1: Campaign text"></div>
                    <div class="sf-step-dot" id="dot-2" title="Step 2: Upload photo"></div>
                    <div class="sf-step-dot" id="dot-3" title="Step 3: Crop & adjust"></div>
                    <div class="sf-step-dot" id="dot-4" title="Step 4: Preview & share"></div>
                </div>

                <!-- Step 1: Campaign text -->
                <div id="sf-step-text" class="sf-active">
                    <h2 class="text-xl font-black font-display text-[#111] mb-2">Choose Your Campaign Message</h2>
                    <p class="text-sm text-[#6B7280] mb-5">This text will appear on your frame image.</p>
                    <div id="sf-text-options" class="grid gap-3 mb-6" role="radiogroup" aria-label="Campaign message options"></div>
                    <button id="sf-text-next" class="btn btn-primary" disabled aria-disabled="true">
                        Continue
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </button>
                </div>

                <!-- Step 2: Upload -->
                <div id="sf-step-upload">
                    <h2 class="text-xl font-black font-display text-[#111] mb-2">Upload Your Photo</h2>
                    <p class="text-sm text-[#6B7280] mb-5">JPG, JPEG, or PNG &mdash; up to 10&nbsp;MB. Minimum 600&times;600&nbsp;px recommended.</p>

                    <label id="sf-upload-zone" class="sf-upload-zone block" for="sf-file-input">
                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#22C55E" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="mx-auto mb-3" aria-hidden="true"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                        <p class="font-bold text-[#111] mb-1">Click to upload or drag &amp; drop</p>
                        <p class="text-xs text-[#6B7280]">JPG, JPEG, PNG &bull; Max 10&nbsp;MB</p>
                        <input id="sf-file-input" type="file" accept="image/jpeg,image/jpg,image/png" class="sr-only" aria-label="Choose photo file">
                    </label>

                    <div id="sf-upload-error" class="hidden mt-3 rounded-lg border border-red-200 bg-red-50 p-3" role="alert">
                        <p class="text-sm font-semibold text-red-700" id="sf-upload-error-msg"></p>
                    </div>

                    <div class="flex gap-3 mt-5">
                        <button id="sf-upload-back" class="btn btn-outline">Back</button>
                    </div>
                </div>

                <!-- Step 3: Crop -->
                <div id="sf-step-crop">
                    <h2 class="text-xl font-black font-display text-[#111] mb-2">Adjust Your Photo</h2>
                    <p class="text-sm text-[#6B7280] mb-4">Drag to reposition &bull; Scroll or pinch to zoom.</p>

                    <div id="sf-crop-area" class="mb-4">
                        <img id="sf-crop-img" src="" alt="" style="display:block;max-width:100%">
                    </div>

                    <div class="flex flex-wrap gap-2 mb-5">
                        <button id="sf-zoom-in"    class="btn btn-outline" style="padding:.5rem 1rem;font-size:.875rem" aria-label="Zoom in">+ Zoom In</button>
                        <button id="sf-zoom-out"   class="btn btn-outline" style="padding:.5rem 1rem;font-size:.875rem" aria-label="Zoom out">&minus; Zoom Out</button>
                        <button id="sf-reset-crop" class="btn btn-outline" style="padding:.5rem 1rem;font-size:.875rem" aria-label="Reset crop">Reset</button>
                    </div>

                    <div class="flex gap-3">
                        <button id="sf-crop-back" class="btn btn-outline">Back</button>
                        <button id="sf-generate-btn" class="btn btn-primary">
                            <span id="sf-gen-label">Generate My Frame</span>
                            <svg id="sf-gen-spin" class="spin hidden" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83"/></svg>
                        </button>
                    </div>

                    <div id="sf-gen-error" class="hidden mt-3 rounded-lg border border-red-200 bg-red-50 p-3" role="alert">
                        <p class="text-sm font-semibold text-red-700">Image generation failed. Please try again.</p>
                    </div>
                </div>

                <!-- Step 4: Preview & actions -->
                <div id="sf-step-preview">
                    <h2 class="text-xl font-black font-display text-[#111] mb-2">Your Frame Is Ready!</h2>
                    <p class="text-sm text-[#6B7280] mb-5">Download it, share on social media, or register for the event.</p>

                    <canvas id="sf-preview-canvas" width="1080" height="1080" aria-label="Your generated Faith &amp; Fitness Rally selfie frame"></canvas>

                    <div class="flex flex-wrap gap-3 mt-6">
                        <button id="sf-download-btn" class="btn btn-primary" data-analytics="selfie-frame-download">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                            Download Image
                        </button>
                        <button id="sf-another-btn" class="btn btn-outline">Generate Another</button>
                    </div>

                    <!-- Social share -->
                    <div class="mt-6">
                        <p class="text-xs font-bold uppercase tracking-widest text-[#6B7280] mb-3">Share your frame</p>
                        <div class="flex flex-wrap gap-2">
                            <a id="sf-share-wa" href="#" target="_blank" rel="noopener noreferrer" class="sf-share-btn sf-share-wa" data-analytics="selfie-frame-share-whatsapp" aria-label="Share on WhatsApp">
                                <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413z"/><path d="M12.004 2C6.477 2 2 6.477 2 12.004c0 1.776.463 3.448 1.271 4.9L2.05 21.95l5.153-1.195A9.96 9.96 0 0012.004 22C17.527 22 22 17.527 22 12.004 22 6.477 17.527 2 12.004 2zm0 18.215a8.198 8.198 0 01-4.184-1.145l-.299-.178-3.09.716.744-2.99-.195-.308A8.199 8.199 0 013.804 12.004c0-4.525 3.677-8.201 8.2-8.201 4.524 0 8.2 3.676 8.2 8.2 0 4.524-3.676 8.2-8.2 8.2z"/></svg>
                                WhatsApp
                            </a>
                            <a id="sf-share-fb" href="#" target="_blank" rel="noopener noreferrer" class="sf-share-btn sf-share-fb" data-analytics="selfie-frame-share-facebook" aria-label="Share on Facebook">
                                <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                                Facebook
                            </a>
                            <a id="sf-share-x" href="#" target="_blank" rel="noopener noreferrer" class="sf-share-btn sf-share-x" data-analytics="selfie-frame-share-x" aria-label="Share on X">
                                <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                                X (Twitter)
                            </a>
                            <button id="sf-share-ig-btn" class="sf-share-btn sf-share-ig" data-analytics="selfie-frame-share-instagram" aria-label="How to share on Instagram" aria-expanded="false">
                                <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                                Instagram
                            </button>
                        </div>
                        <div id="sf-ig-instructions" class="hidden mt-3 rounded-xl border border-[#E5E7EB] bg-[#F9FAFB] p-4" role="region" aria-label="Instagram sharing instructions">
                            <p class="font-semibold text-sm text-[#111] mb-2">How to share on Instagram:</p>
                            <ol class="list-decimal pl-5 space-y-1 text-sm text-[#374151]">
                                <li>Download your frame using the button above.</li>
                                <li>Open the Instagram app on your phone.</li>
                                <li>Create a new post or story and select the downloaded image.</li>
                                <li>Add your caption and share with your friends!</li>
                            </ol>
                        </div>
                    </div>

                    <!-- Register CTA -->
                    <div class="mt-8 rounded-2xl bg-[#0A0A0A] text-white p-6 text-center fade-up">
                        <h3 class="text-lg font-black font-display mb-2">Ready to join us?</h3>
                        <p class="text-white/60 text-sm mb-4">Secure your spot at Faith &amp; Fitness Rally Lagos.</p>
                        <a href="/register?source=selfie-frame" id="sf-register-btn" class="btn btn-primary pulse" data-analytics="selfie-frame-register-click">
                            Register For Event
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                </div><!-- /sf-step-preview -->

            </div><!-- /sf-wizard -->

        </div><!-- /sf-main -->
    </div>
</section>
