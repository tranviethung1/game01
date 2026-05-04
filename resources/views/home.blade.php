@extends('layouts.app')

@section('title', 'GameDonate - Tip / Donation')

@push('head')
<!-- PayPal JS SDK -->
<script src="https://www.paypal.com/sdk/js?client-id={{ config('paypal.mode') === 'sandbox' ? config('paypal.sandbox.client_id') : config('paypal.live.client_id') }}&currency=USD" defer></script>
@endpush

@section('content')

{{-- ── HERO ── --}}
<section style="padding: 5rem 0 3rem; text-align: center;">
    <div class="container">
        <div style="display:inline-flex;align-items:center;gap:.5rem;background:rgba(124,58,237,.12);border:1px solid rgba(124,58,237,.3);border-radius:20px;padding:.35rem 1rem;font-size:.82rem;color:var(--purple-lt);margin-bottom:1.5rem;">
            ⚡ Secure Donations — PayPal & Payoneer
            @if(config('paypal.mode') === 'sandbox' || config('payoneer.mode') === 'sandbox')
                &nbsp;<span style="color:var(--gold);">• SANDBOX MODE</span>
            @endif
        </div>
        <h1 style="font-family:'Orbitron',monospace;font-size:clamp(2rem,5vw,3.5rem);font-weight:900;line-height:1.1;margin-bottom:1rem;">
            <span class="text-gradient">Tip / Donation</span><br>
            <span style="color:var(--text);">Support the Dev</span>
        </h1>
        <p style="max-width:560px;margin:0 auto 2.5rem;color:var(--text-muted);font-size:1.05rem;line-height:1.7;">
            Your support helps us build better gameplay, more content, and keep the servers running.
            Every dollar makes a difference! 🎮
        </p>

        {{-- Stats Row --}}
        <div class="grid grid-3" style="max-width:700px;margin:0 auto 3rem;">
            <div class="stat-card">
                <div class="stat-value">${{ number_format($totalRaised, 0) }}</div>
                <div class="stat-label">Total Raised</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">{{ $topDonors->count() }}</div>
                <div class="stat-label">Top Donors</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">{{ $recentDonations->count() }}</div>
                <div class="stat-label">Recent Donations</div>
            </div>
        </div>
    </div>
</section>

{{-- ── MAIN CONTENT ── --}}
<section class="section" style="padding-top:0;">
    <div class="container">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:2rem;align-items:start;">

            {{-- ── DONATE FORM ── --}}
            <div class="card card-glow">
                <h2 style="font-family:'Orbitron',monospace;font-size:1.2rem;font-weight:700;margin-bottom:.4rem;">
                    💳 Tip / Donation
                </h2>
                <p class="text-muted text-sm mb-3">Enter your Game UID and choose an amount</p>

                <div id="alert-box" style="display:none;" class="alert"></div>

                <div class="form-group">
                    <label class="form-label" for="uid">🎮 Game UID</label>
                    <input type="text" id="uid" class="form-control"
                           placeholder="e.g. 1234444"
                           maxlength="50"
                           value="{{ request('uid') }}">
                    <div class="form-error" id="uid-error"></div>
                </div>

                <div class="form-group">
                    <label class="form-label">💵 Amount (USD)</label>
                    <div style="display:flex;gap:.5rem;flex-wrap:wrap;margin-bottom:.6rem;">
                        @foreach([5, 10, 20, 50, 100] as $preset)
                        <button type="button" class="btn btn-outline preset-btn"
                                data-amount="{{ $preset }}"
                                onclick="selectPreset({{ $preset }})">
                            ${{ $preset }}
                        </button>
                        @endforeach
                    </div>
                    <input type="number" id="amount" class="form-control"
                           placeholder="Or enter custom amount"
                           min="1" max="1000" step="0.01">
                    <div class="form-error" id="amount-error"></div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="reward">🎁 Reward Perk</label>
                    <select id="reward" class="form-control">
                        <option value="thank you perk">Thank You Perk</option>
                        <option value="cosmetic">Cosmetic</option>
                        <option value="early access (no guarantee)">Early Access (no guarantee)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="message">💬 Message (optional)</label>
                    <input type="text" id="message" class="form-control"
                           placeholder="Support dev"
                           maxlength="200"
                           value="Support dev">
                </div>

                {{-- Payment Gateway Tabs --}}
                <div style="margin-top:1rem;">
                    <label class="form-label">💳 Payment Method</label>
                    <div style="display:flex;gap:.5rem;margin-bottom:1rem;">
                        <button type="button" class="btn btn-outline gateway-tab active-tab" data-gateway="paypal"
                                onclick="switchGateway('paypal')"
                                style="flex:1;border-color:var(--purple);color:var(--purple-lt);">
                            PayPal
                        </button>
                        <button type="button" class="btn btn-outline gateway-tab" data-gateway="payoneer"
                                onclick="switchGateway('payoneer')"
                                style="flex:1;">
                            Payoneer
                        </button>
                    </div>
                </div>

                {{-- PayPal Button Container --}}
                <div id="paypal-section">
                    <div id="paypal-button-container"></div>
                    <div id="paypal-loading" style="display:none;text-align:center;padding:1rem;">
                        <div class="spinner" style="margin:0 auto;"></div>
                        <p class="text-muted text-sm mt-1">Processing payment...</p>
                    </div>
                </div>

                {{-- Payoneer Button Container --}}
                <div id="payoneer-section" style="display:none;">
                    <button type="button" id="payoneer-btn" class="btn btn-primary btn-full btn-lg"
                            onclick="payWithPayoneer()"
                            style="background:linear-gradient(135deg, #ff6b00, #ff8c33);">
                        Pay with Payoneer
                    </button>
                    <div id="payoneer-loading" style="display:none;text-align:center;padding:1rem;">
                        <div class="spinner" style="margin:0 auto;"></div>
                        <p class="text-muted text-sm mt-1">Redirecting to Payoneer...</p>
                    </div>
                    @if(config('payoneer.mode') === 'sandbox')
                    <p class="text-muted text-sm mt-1" style="text-align:center;color:var(--gold);">
                        Sandbox Mode — No real charges will be made.
                    </p>
                    @endif
                </div>

                <p class="text-muted text-sm mt-2" style="text-align:center;">
                    🔒 Secured payments. We never store your card info.
                </p>

                <div style="margin-top:1.25rem;padding:1rem;background:rgba(255,255,255,.03);border:1px solid var(--border);border-radius:10px;">
                    <p class="text-muted text-sm" style="line-height:1.6;margin-bottom:.5rem;">
                        ⚠️ All payments are voluntary donations.<br>
                        We do not guarantee any in-game items or services.<br>
                        Refunds are not supported.
                    </p>
                    <p class="text-muted text-sm" style="margin-top:.5rem;">
                        By donating you agree to our
                        <a href="{{ route('terms') }}" style="color:var(--purple-lt);text-decoration:underline;">Terms of Service</a> and
                        <a href="{{ route('refund-policy') }}" style="color:var(--purple-lt);text-decoration:underline;">Refund Policy</a>.
                    </p>
                </div>
            </div>

            {{-- ── TOP DONORS ── --}}
            <div>
                <div class="card mb-2">
                    <h2 style="font-family:'Orbitron',monospace;font-size:1.1rem;font-weight:700;margin-bottom:1.25rem;">
                        🏆 Top Donors
                    </h2>

                    @forelse($topDonors as $i => $donor)
                    <a href="{{ route('profile.show', $donor->uid) }}"
                       style="display:flex;align-items:center;gap:1rem;padding:.8rem 0;text-decoration:none;border-bottom:1px solid rgba(255,255,255,.04);">
                        <span style="font-size:1.3rem;min-width:28px;text-align:center;font-family:'Orbitron',monospace;font-weight:700;"
                              class="{{ $i === 0 ? 'medal-1' : ($i === 1 ? 'medal-2' : ($i === 2 ? 'medal-3' : 'text-muted')) }}">
                            {{ $i < 3 ? ['🥇','🥈','🥉'][$i] : '#' . ($i+1) }}
                        </span>
                        <img src="{{ $donor->avatar }}" alt="{{ $donor->display_name }}"
                             style="width:38px;height:38px;border-radius:50%;border:2px solid var(--border);">
                        <div style="flex:1;min-width:0;">
                            <div style="font-weight:600;color:var(--text);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                {{ $donor->display_name }}
                            </div>
                            <div class="text-muted text-sm">UID: {{ $donor->uid }}</div>
                        </div>
                        <div style="font-family:'Orbitron',monospace;font-size:.95rem;font-weight:700;color:var(--gold);white-space:nowrap;">
                            ${{ number_format($donor->total_donated, 0) }}
                        </div>
                    </a>
                    @empty
                    <div class="text-center text-muted py-2">
                        <p style="font-size:2rem;">🎮</p>
                        <p>Be the first to donate!</p>
                    </div>
                    @endforelse
                </div>

                {{-- Recent Activity --}}
                <div class="card">
                    <h2 style="font-family:'Orbitron',monospace;font-size:1.1rem;font-weight:700;margin-bottom:1.25rem;">
                        ⚡ Recent Donations
                    </h2>

                    @forelse($recentDonations as $donation)
                    <div style="display:flex;align-items:center;justify-content:space-between;padding:.6rem 0;border-bottom:1px solid rgba(255,255,255,.04);">
                        <div>
                            <a href="{{ route('profile.show', $donation->uid) }}"
                               style="color:var(--purple-lt);text-decoration:none;font-weight:600;">
                                UID: {{ $donation->uid }}
                            </a>
                            @if($donation->message)
                            <div class="text-muted text-sm" style="margin-top:.1rem;">
                                "{{ Str::limit($donation->message, 40) }}"
                            </div>
                            @endif
                        </div>
                        <div style="text-align:right;">
                            <div style="font-weight:700;color:var(--green);">${{ number_format($donation->amount, 2) }}</div>
                            <div class="text-muted text-sm">{{ $donation->created_at->diffForHumans() }}</div>
                        </div>
                    </div>
                    @empty
                    <p class="text-muted text-sm">No donations yet.</p>
                    @endforelse

                    <a href="{{ route('transactions') }}" class="btn btn-outline btn-full mt-2">View All Transactions →</a>
                </div>
            </div>

        </div>
    </div>
</section>

@push('scripts')
<script>
const CSRF = document.querySelector('meta[name="csrf-token"]').content;
let currentGateway = 'paypal';

function switchGateway(gateway) {
    currentGateway = gateway;
    document.querySelectorAll('.gateway-tab').forEach(btn => {
        const isActive = btn.dataset.gateway === gateway;
        btn.style.borderColor = isActive ? 'var(--purple)' : '';
        btn.style.color       = isActive ? 'var(--purple-lt)' : '';
        btn.classList.toggle('active-tab', isActive);
    });
    document.getElementById('paypal-section').style.display   = gateway === 'paypal'   ? 'block' : 'none';
    document.getElementById('payoneer-section').style.display  = gateway === 'payoneer' ? 'block' : 'none';
    document.getElementById('alert-box').style.display = 'none';
}

function selectPreset(amount) {
    document.getElementById('amount').value = amount;
    document.querySelectorAll('.preset-btn').forEach(b => {
        b.style.borderColor = b.dataset.amount == amount ? 'var(--purple)' : '';
        b.style.color = b.dataset.amount == amount ? 'var(--purple-lt)' : '';
    });
}

function getFormData() {
    return {
        uid:     document.getElementById('uid').value.trim(),
        amount:  parseFloat(document.getElementById('amount').value),
        message: document.getElementById('message').value.trim(),
        reward:  document.getElementById('reward').value,
    };
}

function validate() {
    const { uid, amount } = getFormData();
    let ok = true;

    document.getElementById('uid-error').textContent    = '';
    document.getElementById('amount-error').textContent = '';

    if (!uid || !/^[a-zA-Z0-9_-]+$/.test(uid)) {
        document.getElementById('uid-error').textContent = 'Please enter a valid Game UID (letters, numbers, - _)';
        ok = false;
    }
    if (!amount || amount < 1 || amount > 1000) {
        document.getElementById('amount-error').textContent = 'Amount must be between $1 and $1000';
        ok = false;
    }
    return ok;
}

function showAlert(msg, type = 'error') {
    const el = document.getElementById('alert-box');
    el.className = `alert alert-${type}`;
    el.textContent = msg;
    el.style.display = 'block';
}

/* ── Payoneer ── */
function payWithPayoneer() {
    if (!validate()) return;

    const { uid, amount, message, reward } = getFormData();
    const btn = document.getElementById('payoneer-btn');
    const loading = document.getElementById('payoneer-loading');

    btn.disabled = true;
    loading.style.display = 'block';

    fetch('/payoneer/create', {
        method:  'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF },
        body:    JSON.stringify({ uid, amount, message, reward }),
    })
    .then(r => r.json())
    .then(data => {
        if (data.errors || data.error) {
            const msg = data.error || Object.values(data.errors).flat().join(', ');
            showAlert(msg);
            btn.disabled = false;
            loading.style.display = 'none';
            return;
        }
        if (data.redirect_url) {
            window.location.href = data.redirect_url;
        } else {
            showAlert('Invalid response from payment provider.');
            btn.disabled = false;
            loading.style.display = 'none';
        }
    })
    .catch(() => {
        showAlert('Network error. Please try again.');
        btn.disabled = false;
        loading.style.display = 'none';
    });
}

/* ── PayPal ── */
window.addEventListener('load', () => {
    if (typeof paypal === 'undefined') {
        document.getElementById('paypal-button-container').innerHTML =
            '<div class="alert alert-error">PayPal SDK failed to load. Check your Client ID configuration.</div>';
        return;
    }

    paypal.Buttons({
        style: {
            shape: 'rect',
            color: 'blue',
            layout: 'vertical',
            label: 'pay',
            height: 48,
        },

        onClick(data, actions) {
            if (!validate()) return actions.reject();
        },

        createOrder() {
            const { uid, amount, message, reward } = getFormData();
            document.getElementById('paypal-loading').style.display = 'block';

            return fetch('/donation/create', {
                method:  'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF },
                body:    JSON.stringify({ uid, amount, message, reward }),
            })
            .then(r => r.json())
            .then(data => {
                document.getElementById('paypal-loading').style.display = 'none';
                if (data.errors || data.error) {
                    const msg = data.error || Object.values(data.errors).flat().join(', ');
                    showAlert(msg);
                    return Promise.reject(new Error(msg));
                }
                if (!data.order_id) {
                    const msg = 'Invalid response from server: missing order_id';
                    showAlert(msg);
                    return Promise.reject(new Error(msg));
                }
                return data.order_id;
            })
            .catch(err => {
                document.getElementById('paypal-loading').style.display = 'none';
                if (!(err instanceof Error && err.message.includes('order_id'))) {
                    showAlert('Network error. Please try again.');
                }
                return Promise.reject(err);
            });
        },

        onApprove(data) {
            document.getElementById('paypal-loading').style.display = 'block';

            return fetch('/donation/capture', {
                method:  'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF },
                body:    JSON.stringify({ order_id: data.orderID }),
            })
            .then(r => r.json())
            .then(resp => {
                document.getElementById('paypal-loading').style.display = 'none';
                if (resp.success) {
                    showToast('🎉 Thank you for your donation!', 'success');
                    setTimeout(() => window.location.href = `/profile/${resp.uid}/success`, 1500);
                } else {
                    showAlert(resp.error || 'Payment capture failed.');
                }
            });
        },

        onError(err) {
            document.getElementById('paypal-loading').style.display = 'none';
            showAlert('PayPal error: ' + err);
            console.error(err);
        },

        onCancel() {
            showAlert('Payment was cancelled.', 'error');
        }
    }).render('#paypal-button-container');
});
</script>
@endpush
@endsection
