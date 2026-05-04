@extends('layouts.app')

@section('title', 'Profile UID:' . $gameUser->uid . ' — GameDonate')

@section('content')
<section style="padding:3rem 0;">
    <div class="container" style="max-width:900px;">

        {{-- Profile Card --}}
        <div class="card card-glow mb-3">
            <div style="display:flex;align-items:center;gap:2rem;flex-wrap:wrap;">
                <div style="position:relative;">
                    <img src="{{ $gameUser->avatar }}" alt="{{ $gameUser->display_name }}"
                         style="width:100px;height:100px;border-radius:50%;border:3px solid var(--purple);box-shadow:0 0 30px rgba(124,58,237,.4);">
                    @if($rank <= 3)
                    <span style="position:absolute;bottom:-4px;right:-4px;font-size:1.4rem;">
                        {{ ['🥇','🥈','🥉'][$rank-1] }}
                    </span>
                    @endif
                </div>

                <div style="flex:1;">
                    <div style="display:flex;align-items:center;gap:.75rem;flex-wrap:wrap;margin-bottom:.4rem;">
                        <h1 style="font-family:'Orbitron',monospace;font-size:1.5rem;font-weight:700;">
                            {{ $gameUser->display_name }}
                        </h1>
                        @if($rank <= 10)
                        <span class="badge badge-warning">Rank #{{ $rank }}</span>
                        @endif
                    </div>
                    <p class="text-muted text-sm">🎮 Game UID: <strong style="color:var(--text);">{{ $gameUser->uid }}</strong></p>
                    @if($gameUser->created_at)
                    <p class="text-muted text-sm mt-1">🗓 Member since {{ $gameUser->created_at->format('M Y') }}</p>
                    @endif
                </div>

                <div style="text-align:center;">
                    <div style="font-family:'Orbitron',monospace;font-size:2.2rem;font-weight:900;color:var(--gold);">
                        ${{ number_format($gameUser->total_donated, 2) }}
                    </div>
                    <div class="text-muted text-sm">Total Donated</div>
                </div>
            </div>

            <hr style="margin:1.5rem 0;">

            <div class="grid grid-3" style="text-align:center;">
                <div>
                    <div style="font-family:'Orbitron',monospace;font-size:1.4rem;font-weight:700;color:var(--purple-lt);">
                        {{ $donationCount }}
                    </div>
                    <div class="text-muted text-sm">Donations Made</div>
                </div>
                <div>
                    <div style="font-family:'Orbitron',monospace;font-size:1.4rem;font-weight:700;color:var(--cyan);">
                        @if($donationCount > 0)
                            ${{ number_format($gameUser->total_donated / $donationCount, 2) }}
                        @else 0
                        @endif
                    </div>
                    <div class="text-muted text-sm">Avg per Donation</div>
                </div>
                <div>
                    <div style="font-family:'Orbitron',monospace;font-size:1.4rem;font-weight:700;color:var(--green);">
                        #{{ $rank }}
                    </div>
                    <div class="text-muted text-sm">Global Rank</div>
                </div>
            </div>
        </div>

        {{-- Donation History --}}
        <div class="card">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.25rem;">
                <h2 style="font-family:'Orbitron',monospace;font-size:1.1rem;font-weight:700;">📋 Donation History</h2>
                <a href="{{ route('home') }}?uid={{ $gameUser->uid }}" class="btn btn-primary">+ Donate Again</a>
            </div>

            @if($donations->isEmpty())
            <div class="text-center py-2">
                <p style="font-size:2.5rem;">🎮</p>
                <p class="text-muted">No completed donations yet.</p>
                <a href="{{ route('home') }}?uid={{ $gameUser->uid }}" class="btn btn-primary mt-2">Make First Donation</a>
            </div>
            @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Amount</th>
                            <th>Gateway</th>
                            <th>Transaction ID</th>
                            <th>Message</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($donations as $donation)
                        <tr>
                            <td class="text-muted text-sm">{{ $donation->created_at->format('M d, Y H:i') }}</td>
                            <td style="font-weight:700;color:var(--green);">{{ $donation->formatted_amount }}</td>
                            <td>
                                <span class="badge {{ $donation->payment_gateway === 'payoneer' ? 'badge-info' : 'badge-warning' }}"
                                      style="font-size:.7rem;">
                                    {{ $donation->gateway_label }}
                                </span>
                            </td>
                            <td class="text-muted text-sm" style="font-family:monospace;font-size:.8rem;">
                                {{ $donation->transaction_id ? Str::limit($donation->transaction_id, 20) : '—' }}
                            </td>
                            <td class="text-muted text-sm">{{ $donation->message ?? '—' }}</td>
                            <td><span class="badge {{ $donation->status_badge }}">{{ ucfirst($donation->status) }}</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($donations->hasPages())
            <div class="pagination">
                @if($donations->onFirstPage())
                    <span class="page-link" style="opacity:.4;">‹ Prev</span>
                @else
                    <a href="{{ $donations->previousPageUrl() }}" class="page-link">‹ Prev</a>
                @endif

                @foreach($donations->getUrlRange(1, $donations->lastPage()) as $page => $url)
                    <a href="{{ $url }}" class="page-link {{ $donations->currentPage() === $page ? 'active' : '' }}">{{ $page }}</a>
                @endforeach

                @if($donations->hasMorePages())
                    <a href="{{ $donations->nextPageUrl() }}" class="page-link">Next ›</a>
                @else
                    <span class="page-link" style="opacity:.4;">Next ›</span>
                @endif
            </div>
            @endif
            @endif
        </div>

        <div class="text-center mt-3">
            <a href="{{ route('home') }}" class="btn btn-outline">← Back to Home</a>
        </div>

    </div>
</section>
@endsection
