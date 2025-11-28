@extends('layouts.public')

@section('content')

    {{-- resources/views/legal/privacy-policy.blade.php --}}

    @php
        use Carbon\Carbon;

        // ---- Configurable Variables (override from controller or @section) ----
        $brandName     = $brandName     ?? 'VeracityHub';
        $legalName     = $legalName     ?? 'Metrix Holdings, LLC';
        $dbaLine       = $dbaLine       ?? "$brandName (a d/b/a of $legalName)";
        $effectiveDt   = isset($effectiveDate) ? Carbon::parse($effectiveDate) : now();
        $effectiveStr  = $effectiveDt->timezone(config('app.timezone', 'UTC'))->format('F j, Y');

        $street        = $street        ?? '817 West Peachtree St NE';
        $city          = $city          ?? 'Atlanta';
        $state         = $state         ?? 'GA';
        $zip           = $zip           ?? '30306';
        $privacyEmail  = $privacyEmail  ?? 'privacy@veracityhub.io';
    @endphp

    <section class="container my-5">
        <article class="mx-auto" style="max-width: 1000px;">
            <header class="mb-4">
                <h1 class="h2 mb-1">{{ $brandName }} Privacy Policy</h1>
                <p class="text-muted mb-0"><strong>Effective Date:</strong> {{ $effectiveStr }}</p>
            </header>

            <p>
                {{ $dbaLine }} (“we,” “us,” or “our”) respects your privacy. This Privacy Policy describes how we collect,
                use, and share personal information when you use our verification, identity, and phone validation services,
                including when those services are embedded in third-party websites.
            </p>
            <p>
                If you are a California resident, this policy also explains your rights under the California Consumer Privacy
                Act (CCPA) and the California Privacy Rights Act (CPRA).
            </p>

            <h2 id="categories" class="h5 mt-4">1. Categories of Personal Information We Collect</h2>
            <p>We may collect the following categories of personal information:</p>

            <div class="table-responsive">
                <table class="table table-sm table-striped align-middle">
                    <thead class="table-light">
                    <tr>
                        <th style="width: 22%">Category</th>
                        <th>Examples</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td>Identifiers</td>
                        <td>Name, email, phone number, IP address, device ID</td>
                    </tr>
                    <tr>
                        <td>Personal Records</td>
                        <td>Address, employment information, SSN (full or partial), date of birth</td>
                    </tr>
                    <tr>
                        <td>Commercial Information</td>
                        <td>Transaction history with {{ $brandName }} services (non-financial)</td>
                    </tr>
                    <tr>
                        <td>Internet Activity</td>
                        <td>Browsing activity, referral URLs, timestamps, OTP verification logs</td>
                    </tr>
                    <tr>
                        <td>Geolocation Data</td>
                        <td>Approximate location from IP or carrier lookup</td>
                    </tr>
                    <tr>
                        <td>Inferences</td>
                        <td>Fraud risk scores, identity confidence levels</td>
                    </tr>
                    <tr>
                        <td>Sensitive Personal Info</td>
                        <td>Government ID numbers, financial account details, authentication data</td>
                    </tr>
                    <tr>
                        <td>Credit Information</td>
                        <td>Soft credit pull data (score range, tradelines, risk flags), if authorized</td>
                    </tr>
                    </tbody>
                </table>
            </div>

            <h2 id="sources" class="h5 mt-4">2. Sources of Personal Information</h2>
            <p>We collect this data directly from:</p>
            <ul>
                <li>You (the consumer) when you fill out a form or verify your phone;</li>
                <li>Our business partners who embed our services;</li>
                <li>Consumer reporting agencies (with your consent);</li>
                <li>Telecommunications providers and data brokers;</li>
                <li>Verification platforms and fraud detection services.</li>
            </ul>

            <h2 id="uses" class="h5 mt-4">3. How We Use Your Information</h2>
            <ul>
                <li>Verify your identity and phone number;</li>
                <li>Authenticate one-time passcodes (OTP);</li>
                <li>Conduct soft credit pulls (with authorization);</li>
                <li>Match your information against fraud and identity signals;</li>
                <li>Support our clients in determining your eligibility for services;</li>
                <li>Detect, prevent, and respond to fraud and abuse;</li>
                <li>Comply with legal or regulatory obligations.</li>
            </ul>
            <p class="mb-0">
                We do <strong>not</strong> use your data for cross-site behavioral advertising and do <strong>not</strong> sell your
                personal information.
            </p>

            <h2 id="disclosure" class="h5 mt-4">4. Disclosure of Information</h2>
            <p>We may disclose your personal information to:</p>
            <ul>
                <li>Our service providers (e.g., identity verifiers, credit bureaus, OTP processors);</li>
                <li>Our clients/partners (e.g., financial providers evaluating your submission);</li>
                <li>Regulators, auditors, or law enforcement when legally required.</li>
            </ul>
            <p class="mb-0">All third-party vendors are subject to strict contractual obligations under CPRA.</p>

            <h2 id="rights" class="h5 mt-4">5. Your California Privacy Rights</h2>
            <p>If you are a California resident, you have the following rights:</p>
            <h3 class="h6">a. Right to Know</h3>
            <p>You may request to know the categories and specific pieces of personal information we have collected about you in the past 12 months.</p>
            <h3 class="h6">b. Right to Delete</h3>
            <p>You may request that we delete personal information we have collected, subject to certain exceptions.</p>
            <h3 class="h6">c. Right to Correct</h3>
            <p>You may request correction of inaccurate personal information we maintain.</p>
            <h3 class="h6">d. Right to Limit Use of Sensitive Personal Information</h3>
            <p>You may request that we restrict our use of sensitive data (e.g., SSN, financials) to only those uses necessary to perform our services.</p>
            <h3 class="h6">e. Right to Opt-Out of Sale/Sharing</h3>
            <p>{{ $brandName }} does not sell or share personal information for cross-context behavioral advertising. Therefore, no opt-out mechanism is required under CPRA.</p>

            <h2 id="exercise" class="h5 mt-4">6. Exercising Your Rights</h2>
            <p>To submit a request under CCPA/CPRA, please contact us:</p>
            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <div class="p-3 border rounded-3 h-100">
                        <div class="fw-semibold mb-1">Email</div>
                        <a href="mailto:{{ $privacyEmail }}">{{ $privacyEmail }}</a>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="p-3 border rounded-3 h-100">
                        <div class="fw-semibold mb-1">Address</div>
                        <address class="mb-0">
                            {{ $brandName }} / {{ $legalName }}<br>
                            {{ $street }}<br>
                            {{ $city }}, {{ $state }} {{ $zip }}
                        </address>
                    </div>
                </div>
            </div>
            <p class="mt-3">
                We will verify your identity before fulfilling your request. You may also designate an authorized agent to
                make a request on your behalf.
            </p>

            <h2 id="retention" class="h5 mt-4">7. Retention of Data</h2>
            <p>
                We retain your personal information only as long as necessary for the purposes outlined above, or as required
                by applicable law (e.g., regulatory recordkeeping, dispute resolution).
            </p>

            <h2 id="security" class="h5 mt-4">8. Security Practices</h2>
            <p>
                We use reasonable and appropriate administrative, technical, and physical safeguards to protect your data
                against unauthorized access, loss, misuse, or alteration.
            </p>

            <h2 id="changes" class="h5 mt-4">9. Changes to This Policy</h2>
            <p class="mb-0">
                We may update this Privacy Policy periodically. We will notify users of material changes by updating the
                <em>Effective Date</em> at the top of this page.
            </p>
        </article>
    </section>

@endsection
