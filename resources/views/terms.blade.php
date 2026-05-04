@extends('layouts.app')

@section('title', 'Terms of Service')

@section('content')
<section class="section">
    <div class="container" style="max-width:800px;">
        <div class="card">
            <h1 style="font-family:'Orbitron',monospace;font-size:1.6rem;font-weight:900;margin-bottom:1.5rem;">
                <span class="text-gradient">Terms of Service</span>
            </h1>
            <p class="text-muted text-sm" style="margin-bottom:2rem;">Last updated: {{ date('F j, Y') }}</p>

            <div style="color:var(--text);line-height:1.8;font-size:.95rem;">
                <h2 style="font-size:1.1rem;font-weight:700;margin:1.5rem 0 .75rem;color:var(--purple-lt);">1. Overview</h2>
                <p>This website ("GameDonate") provides a platform for users to make voluntary tips and donations to support game development. By using this service, you agree to these terms.</p>

                <h2 style="font-size:1.1rem;font-weight:700;margin:1.5rem 0 .75rem;color:var(--purple-lt);">2. Nature of Payments</h2>
                <p>All payments made through this platform are classified as <strong>Goods &amp; Services</strong> purchases. When you make a payment, you are purchasing a digital perk (e.g. "Thank You Perk", "Cosmetic", or "Early Access") as described at the time of purchase.</p>

                <h2 style="font-size:1.1rem;font-weight:700;margin:1.5rem 0 .75rem;color:var(--purple-lt);">3. Digital Goods Disclaimer</h2>
                <ul style="padding-left:1.5rem;margin:.75rem 0;">
                    <li>All payments are <strong>voluntary donations</strong> to support development.</li>
                    <li>We do <strong>not guarantee</strong> any specific in-game items, services, or delivery timelines.</li>
                    <li>"Early Access" perks carry <strong>no guarantee</strong> of availability or timing.</li>
                    <li>Cosmetic and perk rewards are offered on a <strong>best-effort</strong> basis.</li>
                </ul>

                <h2 style="font-size:1.1rem;font-weight:700;margin:1.5rem 0 .75rem;color:var(--purple-lt);">4. Eligibility</h2>
                <p>You must be at least 18 years old (or have parental consent) to make a payment. You confirm that the payment method used belongs to you or that you have authorization to use it.</p>

                <h2 style="font-size:1.1rem;font-weight:700;margin:1.5rem 0 .75rem;color:var(--purple-lt);">5. Refund Policy</h2>
                <p>All sales are final. Refunds are <strong>not supported</strong>. Please review the full <a href="{{ route('refund-policy') }}" style="color:var(--purple-lt);text-decoration:underline;">Refund Policy</a> before making a purchase.</p>

                <h2 style="font-size:1.1rem;font-weight:700;margin:1.5rem 0 .75rem;color:var(--purple-lt);">6. Acceptable Use</h2>
                <p>You agree not to use this service for fraudulent purposes, chargebacks, or any activity that violates applicable laws. We reserve the right to refuse service to anyone.</p>

                <h2 style="font-size:1.1rem;font-weight:700;margin:1.5rem 0 .75rem;color:var(--purple-lt);">7. Modifications</h2>
                <p>We may update these terms at any time. Continued use of the platform after changes constitutes acceptance of the revised terms.</p>

                <h2 style="font-size:1.1rem;font-weight:700;margin:1.5rem 0 .75rem;color:var(--purple-lt);">8. Contact</h2>
                <p>If you have questions about these terms, please reach out through our in-game support channels or community Discord.</p>
            </div>

            <div style="margin-top:2rem;text-align:center;">
                <a href="{{ route('home') }}" class="btn btn-outline">← Back to Home</a>
            </div>
        </div>
    </div>
</section>
@endsection
