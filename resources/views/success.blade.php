@extends('layouts.app')

@section('title', 'Thank You! — GameDonate')

@section('content')
<section style="padding:5rem 0;text-align:center;">
    <div class="container" style="max-width:600px;">

        <div class="card card-glow">
            {{-- Success icon --}}
            <div style="font-size:4rem;margin-bottom:1rem;">🎉</div>

            <h1 style="font-family:'Orbitron',monospace;font-size:1.8rem;font-weight:900;margin-bottom:.75rem;">
                <span class="text-gradient">Thank You!</span>
            </h1>

            <p style="color:var(--text-muted);font-size:1.05rem;line-height:1.7;margin-bottom:2rem;">
                Your donation has been received successfully!<br>
                The game team deeply appreciates your support. 🙏
            </p>

            @if($lastDonation)
            <div style="background:rgba(16,185,129,.08);border:1px solid rgba(16,185,129,.25);border-radius:12px;padding:1.25rem;margin-bottom:2rem;text-align:left;">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:.6rem;">
                    <span class="text-muted text-sm">Amount</span>
                    <span style="font-family:'Orbitron',monospace;font-size:1.4rem;font-weight:700;color:var(--green);">
                        {{ $lastDonation->formatted_amount }}
                    </span>
                </div>
                <div style="display:flex;justify-content:space-between;margin-bottom:.4rem;">
                    <span class="text-muted text-sm">Game UID</span>
                    <span style="font-weight:600;color:var(--purple-lt);">{{ $uid }}</span>
                </div>
                @if($lastDonation->transaction_id)
                <div style="display:flex;justify-content:space-between;margin-bottom:.4rem;">
                    <span class="text-muted text-sm">Payment via</span>
                    <span style="font-weight:500;">{{ $lastDonation->gateway_label }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;">
                    <span class="text-muted text-sm">Transaction ID</span>
                    <span style="font-family:monospace;font-size:.82rem;color:var(--text-muted);">{{ $lastDonation->transaction_id }}</span>
                </div>
                @endif
            </div>
            @endif

            <div style="display:flex;gap:1rem;justify-content:center;flex-wrap:wrap;">
                @if($gameUser)
                <a href="{{ route('profile.show', $uid) }}" class="btn btn-primary btn-lg">
                    👤 View My Profile
                </a>
                @endif
                <a href="{{ route('home') }}" class="btn btn-outline btn-lg">
                    🏠 Back to Home
                </a>
            </div>
        </div>

        {{-- Confetti animation --}}
        <div id="confetti" style="position:fixed;top:0;left:0;width:100%;height:100%;pointer-events:none;z-index:999;"></div>
    </div>
</section>

@push('scripts')
<script>
// Simple confetti
const colors = ['#7c3aed','#06b6d4','#f59e0b','#10b981','#ec4899'];
const c = document.getElementById('confetti');
for (let i = 0; i < 80; i++) {
    const el = document.createElement('div');
    el.style.cssText = `
        position:absolute;
        width:${6+Math.random()*8}px;height:${6+Math.random()*8}px;
        background:${colors[Math.floor(Math.random()*colors.length)]};
        border-radius:${Math.random()>.5?'50%':'2px'};
        top:${-10+Math.random()*20}%;
        left:${Math.random()*100}%;
        opacity:${.6+Math.random()*.4};
        animation: fall ${2+Math.random()*3}s ${Math.random()*1.5}s ease-in forwards;
    `;
    c.appendChild(el);
}
const style = document.createElement('style');
style.textContent = '@keyframes fall { to { transform: translateY(110vh) rotate(720deg); opacity:0; } }';
document.head.appendChild(style);
setTimeout(() => c.remove(), 5000);
</script>
@endpush
@endsection
