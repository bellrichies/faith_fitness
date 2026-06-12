<!-- Privacy Policy Page -->
<article class="mx-auto max-w-3xl px-4 py-16 sm:px-6">
    <header class="mb-10 border-b border-slate-200 pb-8">
        <h1 class="text-3xl font-black text-[#17211f] sm:text-4xl">Privacy Policy</h1>
        <p class="mt-3 text-sm text-slate-500">
            Version <?= e($privacyVersion ?? '1.0') ?> &middot; Last updated: [PENDING: Legal review required]
        </p>
    </header>

    <div class="prose prose-slate max-w-none leading-relaxed text-slate-700">

        <!-- PENDING NOTICE -->
        <div class="rounded-xl border border-amber-200 bg-amber-50 px-6 py-4 mb-8">
            <p class="font-bold text-amber-800">⚠ Content Pending Legal Review</p>
            <p class="mt-1 text-sm text-amber-700">
                This privacy policy is a placeholder. Final content must be reviewed and approved by the event organizer
                or legal counsel before the platform launches publicly. All sections marked [PENDING] require client confirmation.
            </p>
        </div>

        <section class="mb-8">
            <h2 class="text-xl font-black text-[#17211f] mb-3">1. Who We Are</h2>
            <p>
                The Faith &amp; Fitness Rally Lagos event and this registration platform are operated by
                <strong><?= e(company_name()) ?></strong> (Registered Business No. <strong><?= e(company_reg()) ?></strong>),
                referred to as &ldquo;we,&rdquo; &ldquo;our,&rdquo; or &ldquo;us.&rdquo;
                This Privacy Policy explains how we collect, use, and protect your personal information in accordance
                with the Nigeria Data Protection Regulation (NDPR) and applicable data protection law.
            </p>
        </section>

        <section class="mb-8">
            <h2 class="text-xl font-black text-[#17211f] mb-3">2. Information We Collect</h2>
            <p>We collect the following personal information when you register for the event:</p>
            <ul class="mt-3 space-y-1 list-disc pl-6">
                <li>Full name</li>
                <li>Email address</li>
                <li>Phone number</li>
                <li>Gender and age range (optional)</li>
                <li>Emergency contact (optional)</li>
                <li>Fitness level (optional)</li>
                <li>Medical notes relevant to participation (optional)</li>
                <li>Payment reference and transaction status (no card data is stored)</li>
                <li>Registration timestamp and IP address</li>
            </ul>
            <p class="mt-3">
                If you submit a sponsorship enquiry, we collect your organization name, contact name, email, and phone number.
            </p>
            <p class="mt-3">
                If you use our pre-launch notification form, we collect your email address and WhatsApp number.
            </p>
        </section>

        <section class="mb-8">
            <h2 class="text-xl font-black text-[#17211f] mb-3">3. How We Use Your Information</h2>
            <p>We use your personal information to:</p>
            <ul class="mt-3 space-y-1 list-disc pl-6">
                <li>Process your event registration and payment</li>
                <li>Send you a registration confirmation email</li>
                <li>Provide your registration code for event check-in</li>
                <li>Send event-related communication (reminders, updates)</li>
                <li>Manage event operations and attendee welfare</li>
                <li>Respond to enquiries and provide support</li>
                <li>Comply with legal and regulatory obligations</li>
            </ul>
        </section>

        <section class="mb-8">
            <h2 class="text-xl font-black text-[#17211f] mb-3">4. Lawful Basis for Processing</h2>
            <p>
                We process your personal data on the following lawful bases:
            </p>
            <ul class="mt-3 space-y-1 list-disc pl-6">
                <li><strong>Contract:</strong> To process your registration and fulfill the event agreement.</li>
                <li><strong>Consent:</strong> For optional communications and marketing (which you may withdraw at any time).</li>
                <li><strong>Legitimate Interests:</strong> For event security, safety, and fraud prevention.</li>
                <li><strong>Legal Obligation:</strong> Where required by Nigerian law.</li>
            </ul>
        </section>

        <section class="mb-8">
            <h2 class="text-xl font-black text-[#17211f] mb-3">5. Data Sharing</h2>
            <p>
                We do not sell your personal information. We may share your data with:
            </p>
            <ul class="mt-3 space-y-1 list-disc pl-6">
                <li><strong>Paystack</strong>: Our payment processor, who handles payment transactions securely. Their privacy policy governs their data handling.</li>
                <li><strong>Email service providers:</strong> To send transactional emails on our behalf.</li>
                <li><strong>Event staff:</strong> Limited to the information necessary for event operations (check-in staff have restricted access).</li>
            </ul>
            <p class="mt-3">
                We will not share your data with third parties for marketing purposes without your explicit consent.
            </p>
        </section>

        <section class="mb-8">
            <h2 class="text-xl font-black text-[#17211f] mb-3">6. Data Retention</h2>
            <p>[PENDING: Retention policy to be confirmed by organizer and legal counsel.]</p>
            <p class="mt-3">
                As a general principle, registration and payment records are retained for at least 7 years for accounting and audit purposes.
                Lead capture records and marketing data are retained for the duration of the marketing campaign and then deleted or anonymized.
            </p>
        </section>

        <section class="mb-8">
            <h2 class="text-xl font-black text-[#17211f] mb-3">7. Your Rights</h2>
            <p>Under the Nigeria Data Protection Regulation (NDPR), you have the right to:</p>
            <ul class="mt-3 space-y-1 list-disc pl-6">
                <li>Access the personal data we hold about you</li>
                <li>Correct inaccurate data</li>
                <li>Request deletion of your data (subject to legal obligations)</li>
                <li>Object to or restrict processing</li>
                <li>Data portability</li>
                <li>Withdraw consent at any time where consent is the lawful basis</li>
            </ul>
            <p class="mt-3">
                To exercise your rights, contact us at: <strong>[PENDING: contact email]</strong>
            </p>
        </section>

        <section class="mb-8">
            <h2 class="text-xl font-black text-[#17211f] mb-3">8. Security</h2>
            <p>
                We implement appropriate technical and organizational security measures to protect your personal data, including encrypted connections (HTTPS),
                hashed passwords, and restricted staff access to sensitive fields. Payment processing is handled entirely by our payment gateway provider;
                we do not store card details.
            </p>
        </section>

        <section class="mb-8">
            <h2 class="text-xl font-black text-[#17211f] mb-3">9. Cookies</h2>
            <p>
                [PENDING: Cookie policy to be confirmed.] This platform uses session cookies necessary for secure login and CSRF protection.
                We do not use tracking or advertising cookies without consent.
            </p>
        </section>

        <section class="mb-8">
            <h2 class="text-xl font-black text-[#17211f] mb-3">10. Contact</h2>
            <p>
                If you have questions about this Privacy Policy or how we handle your data, please contact:
            </p>
            <address class="mt-3 not-italic">
                <strong>Faith &amp; Fitness Rally Lagos</strong><br>
                Email: <a href="mailto:[PENDING]" class="text-[#16A34A] underline">[PENDING: contact email]</a><br>
                Phone: [PENDING: contact phone]
            </address>
        </section>

        <section class="mb-8">
            <h2 class="text-xl font-black text-[#17211f] mb-3">11. Selfie Frame Generator</h2>
            <p>
                When you use the Selfie Frame Generator, your uploaded photo is processed locally in your browser to generate
                your downloadable event image. <strong>We do not store your uploaded photo on our server</strong> unless a future
                feature clearly asks for your consent. We may record anonymous usage events such as frame generation, download
                clicks, and registration clicks to improve the campaign experience. These analytics events do not contain your
                photo or any directly identifiable personal information.
            </p>
        </section>

        <section>
            <h2 class="text-xl font-black text-[#17211f] mb-3">12. Changes to This Policy</h2>
            <p>
                We may update this Privacy Policy from time to time. Material changes will be communicated via the website or by email.
                Continued use of the platform after changes constitutes acceptance of the updated policy.
            </p>
        </section>
    </div>

    <div class="mt-12 rounded-xl border border-slate-200 bg-slate-50 px-6 py-4">
        <p class="text-xs text-slate-500">
            This policy is effective from Version <?= e($privacyVersion ?? '1.0') ?>.
            By registering for Faith &amp; Fitness Rally Lagos, you acknowledge that you have read and understood this Privacy Policy.
        </p>
    </div>

    <div class="mt-8">
        <a href="/" class="inline-flex items-center gap-2 text-sm font-semibold text-[#16A34A] hover:underline">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Back to Home
        </a>
    </div>
</article>
