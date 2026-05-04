@extends('layouts.app')

@section('title', 'Refund Policy')

@section('content')
<section class="section">
    <div class="container" style="max-width:800px;">
        <div class="card">
            <h1 style="font-family:'Orbitron',monospace;font-size:1.6rem;font-weight:900;margin-bottom:1.5rem;">
                <span class="text-gradient">Refund Policy</span>
            </h1>
            <p class="text-muted text-sm" style="margin-bottom:2rem;">Last updated: {{ date('F j, Y') }}</p>

            <div style="color:var(--text);line-height:1.8;font-size:.95rem;">
                <h2 style="font-size:1.1rem;font-weight:700;margin:1.5rem 0 .75rem;color:var(--purple-lt);">No Refunds</h2>
                <p>All payments made through GameDonate are <strong>final and non-refundable</strong>.</p>

                <div style="margin:1.5rem 0;padding:1.25rem;background:rgba(239,68,68,.08);border:1px solid rgba(239,68,68,.25);border-radius:10px;">
                    <p style="font-weight:700;color:var(--red);margin-bottom:.5rem;">⚠️ Important</p>
                    <ul style="padding-left:1.5rem;color:var(--text);">
                        <li>All payments are <strong>voluntary donations</strong>.</li>
                        <li>We do <strong>not guarantee</strong> any in-game items or services.</li>
                        <li>Refunds are <strong>not supported</strong> under any circumstances.</li>
                        <li>By completing a payment, you acknowledge and accept this policy.</li>
                    </ul>
                </div>

                <h2 style="font-size:1.1rem;font-weight:700;margin:1.5rem 0 .75rem;color:var(--purple-lt);">Why No Refunds?</h2>
                <p>Your contribution goes directly toward game development, server costs, and creating new content. Once a payment is processed, the funds are allocated to ongoing development efforts and cannot be reversed.</p>

                <h2 style="font-size:1.1rem;font-weight:700;margin:1.5rem 0 .75rem;color:var(--purple-lt);">Digital Goods Acknowledgment</h2>
                <p>When purchasing a digital perk (Thank You Perk, Cosmetic, or Early Access), you understand that:</p>
                <ul style="padding-left:1.5rem;margin:.75rem 0;">
                    <li>These are digital goods delivered on a best-effort basis.</li>
                    <li>"Early Access" does not guarantee any specific timeline or feature.</li>
                    <li>Cosmetic items may change or be updated as the game evolves.</li>
                    <li>Delivery of perks is at the sole discretion of the development team.</li>
                </ul>

                <h2 style="font-size:1.1rem;font-weight:700;margin:1.5rem 0 .75rem;color:var(--purple-lt);">Chargebacks</h2>
                <p>Filing a chargeback or payment dispute without first contacting us may result in your Game UID being permanently suspended. If you believe a payment was made in error, please contact us through our community channels before taking any action with your bank or payment provider.</p>

                <h2 style="font-size:1.1rem;font-weight:700;margin:1.5rem 0 .75rem;color:var(--purple-lt);">Contact</h2>
                <p>For payment-related inquiries, please reach out through our in-game support channels or community Discord before filing any disputes.</p>
            </div>

            <div style="margin-top:2rem;text-align:center;">
                <a href="{{ route('home') }}" class="btn btn-outline">← Back to Home</a>
            </div>
        </div>
    </div>
</section>
@endsection
