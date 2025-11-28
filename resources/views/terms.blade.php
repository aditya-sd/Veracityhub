@extends('layouts.public')

@section('content')

    @php
        use Carbon\Carbon;

        $brandName    = $brandName    ?? 'VeracityHub';
        $legalName    = $legalName    ?? 'Metrix Holdings, LLC';
        $dbaLine      = $dbaLine      ?? "$brandName (a d/b/a of $legalName)";
        $effectiveDt  = isset($effectiveDate) ? Carbon::parse($effectiveDate) : now();
        $effectiveStr = $effectiveDt->timezone(config('app.timezone', 'UTC'))->format('F j, Y');

        $street       = $street       ?? '817 West Peachtree St NE';
        $city         = $city         ?? 'Atlanta';
        $state        = $state        ?? 'GA';
        $zip          = $zip          ?? '30306';
        $contactEmail = $contactEmail ?? 'privacy@veracityhub.com';
        $privacyUrl   = $privacyUrl   ?? url('/privacy');
    @endphp

    <section class="container my-5">
        <article class="mx-auto" style="max-width: 900px;">
            <header class="mb-4">
                <h1 class="h2 mb-1">{{ $brandName }} Terms of Use</h1>
                <p class="text-muted mb-0"><strong>Effective Date:</strong> {{ $effectiveStr }}</p>
            </header>

            <p>
                These Terms of Use (“Terms”) govern your use of services provided via the {{ $dbaLine }} platform, including
                identity verification, reverse phone lookup, one-time passcode authentication, and soft credit inquiries.
                By accessing or using any site that integrates {{ $brandName }}, you agree to the following Terms.
            </p>

            <h2 class="h5 mt-4">1. Acceptance of Terms</h2>
            <p>
                By using this website or interacting with any {{ $brandName }}-powered service, you accept and agree to be
                bound by these Terms and all applicable laws. If you do not agree, do not use the services.
            </p>

            <h2 class="h5 mt-4">2. Description of Services</h2>
            <p>This website may use the {{ $brandName }} platform to assist in verifying your identity and evaluating your eligibility for certain products or services. This includes:</p>
            <ul>
                <li>Phone number validation (carrier, line type, and real-time status);</li>
                <li>Reverse phone lookup to associate numbers with identity and fraud-risk signals;</li>
                <li>One-Time Passcode (OTP) verification to authenticate your mobile phone;</li>
                <li>Soft credit inquiries to assess financial standing;</li>
                <li>Identity matching using data you provide and public/private records.</li>
            </ul>
            <p>
                These services may be used to determine eligibility, detect fraud, verify your identity, and ensure
                compliance with federal and state regulations.
            </p>

            <h2 class="h5 mt-4">3. Consumer Consent and Authorization</h2>
            <p>
                By proceeding, you provide explicit consent for the use of these services and understand that your
                information may be shared with third-party vendors for verification purposes.
            </p>
            <h3 class="h6">Consent Notice</h3>
            <blockquote class="border-start ps-3">
                <p class="mb-2"><em>“By proceeding, you authorize us to run a soft credit check.”</em></p>
                <p class="mb-0">
                    <strong>Authorization to Obtain a Credit Report and Credit Score:</strong> You understand and agree that
                    by submitting your loan/unsecured credit evaluation request, you are providing written instruction under
                    the Fair Credit Reporting Act authorizing us and/or the lenders and financial services with whom your
                    request is shared to obtain your consumer credit report, credit score, and/or other information from any
                    consumer reporting agency. This information is used to provide you with personalized quotes, verify your
                    identity, and assess eligibility.
                </p>
            </blockquote>
            <p class="mt-3 mb-1">You also authorize us and our partners to:</p>
            <ul>
                <li>Send a one-time passcode (OTP) to your mobile phone to confirm your identity;</li>
                <li>Use third-party verification services to confirm data you provide (e.g., phone number, address, SSN, employment, banking details);</li>
                <li>Conduct reverse phone lookups to validate identity and detect fraud.</li>
            </ul>

            <h2 class="h5 mt-4">4. Sharing of Information</h2>
            <p>
                Your data may be shared with trusted third-party service providers for the purpose of identity verification,
                credit evaluation, fraud prevention, and compliance. These third parties are contractually obligated to
                handle your data securely and only for the purposes described.
            </p>

            <h2 class="h5 mt-4">5. Data Privacy</h2>
            <p>All data shared and processed via {{ $brandName }} services is subject to applicable data protection laws, including:</p>
            <ul>
                <li>Fair Credit Reporting Act (FCRA)</li>
                <li>Gramm-Leach-Bliley Act (GLBA)</li>
                <li>California Consumer Privacy Act (CCPA), where applicable</li>
            </ul>
            <p>
                For more details, see our
                <a href="{{ $privacyUrl }}">Privacy Policy</a>.
            </p>

            <h2 class="h5 mt-4">6. Disclaimers</h2>
            <p>
                {{ $brandName }} is a data service provider and does not make credit decisions, issue loans, or provide financial
                advice. We do not guarantee the availability, accuracy, or completeness of any third-party data used in our services.
            </p>

            <h2 class="h5 mt-4">7. Limitation of Liability</h2>
            <p>
                To the fullest extent permitted by law, {{ $brandName }} shall not be liable for any indirect, incidental, special,
                or consequential damages, even if advised of the possibility thereof.
            </p>

            <h2 class="h5 mt-4">8. Changes to These Terms</h2>
            <p>
                We may update these Terms from time to time. Continued use of the services following any changes constitutes
                acceptance of the revised Terms.
            </p>

            <h2 class="h5 mt-4">9. Contact</h2>
            <address class="mb-0">
                <strong>{{ $brandName }} / {{ $legalName }}</strong><br>
                {{ $street }}<br>
                {{ $city }}, {{ $state }} {{ $zip }}<br>
                Email: <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>
            </address>
        </article>
    </section>

@endsection
