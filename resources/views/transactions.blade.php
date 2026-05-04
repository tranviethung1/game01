@extends('layouts.app')

@section('title', 'Transaction History — GameDonate')

@section('content')
<section style="padding:3rem 0;">
    <div class="container">

        <div style="margin-bottom:2rem;">
            <h1 style="font-family:'Orbitron',monospace;font-size:1.8rem;font-weight:900;margin-bottom:.4rem;">
                📋 <span class="text-gradient">Transaction History</span>
            </h1>
            <p class="text-muted">All donation records across the platform.</p>
        </div>

        {{-- Stats --}}
        <div class="grid grid-3 mb-3">
            <div class="stat-card">
                <div class="stat-value">${{ number_format($totalRaised, 2) }}</div>
                <div class="stat-label">Total Raised</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">{{ $totalDonors }}</div>
                <div class="stat-label">Unique Donors</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">{{ $donations->total() }}</div>
                <div class="stat-label">Total Transactions</div>
            </div>
        </div>

        {{-- Filters --}}
        <div class="card mb-2">
            <form method="GET" style="display:flex;gap:1rem;flex-wrap:wrap;align-items:flex-end;">
                <div style="flex:1;min-width:200px;">
                    <label class="form-label">🎮 Filter by UID</label>
                    <input type="text" name="uid" class="form-control"
                           placeholder="Game UID..." value="{{ request('uid') }}">
                </div>
                <div style="min-width:160px;">
                    <label class="form-label">📊 Status</label>
                    <select name="status" class="form-control">
                        <option value="">All Statuses</option>
                        <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="pending"   {{ request('status') === 'pending'   ? 'selected' : '' }}>Pending</option>
                        <option value="failed"    {{ request('status') === 'failed'    ? 'selected' : '' }}>Failed</option>
                        <option value="refunded"  {{ request('status') === 'refunded'  ? 'selected' : '' }}>Refunded</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">🔍 Filter</button>
                @if(request()->hasAny(['uid','status']))
                <a href="{{ route('transactions') }}" class="btn btn-outline">✕ Clear</a>
                @endif
            </form>
        </div>

        {{-- Table --}}
        <div class="card">
            @if($donations->isEmpty())
            <div class="text-center py-4">
                <p style="font-size:2.5rem;">📭</p>
                <p class="text-muted">No transactions found.</p>
            </div>
            @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Game UID</th>
                            <th>Donor</th>
                            <th>Amount</th>
                            <th>Gateway</th>
                            <th>Transaction</th>
                            <th>Message</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($donations as $donation)
                        <tr>
                            <td class="text-muted text-sm">{{ $donation->id }}</td>
                            <td>
                                <a href="{{ route('profile.show', $donation->uid) }}"
                                   style="color:var(--purple-lt);text-decoration:none;font-weight:600;">
                                    {{ $donation->uid }}
                                </a>
                            </td>
                            <td>
                                @if($donation->payer_name)
                                    <div style="font-weight:500;">{{ $donation->payer_name }}</div>
                                    <div class="text-muted text-sm">{{ $donation->payer_email }}</div>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td style="font-weight:700;color:var(--green);">{{ $donation->formatted_amount }}</td>
                            <td>
                                <span class="badge {{ $donation->payment_gateway === 'payoneer' ? 'badge-info' : 'badge-warning' }}"
                                      style="font-size:.7rem;">
                                    {{ $donation->gateway_label }}
                                </span>
                            </td>
                            <td style="font-family:monospace;font-size:.78rem;color:var(--text-muted);">
                                @if($donation->transaction_id)
                                    {{ Str::limit($donation->transaction_id, 25) }}
                                @elseif($donation->paypal_order_id)
                                    <span title="{{ $donation->paypal_order_id }}">
                                        Order: {{ Str::limit($donation->paypal_order_id, 15) }}
                                    </span>
                                @elseif($donation->payoneer_list_id)
                                    <span title="{{ $donation->payoneer_list_id }}">
                                        List: {{ Str::limit($donation->payoneer_list_id, 15) }}
                                    </span>
                                @else
                                    —
                                @endif
                            </td>
                            <td class="text-muted text-sm">{{ $donation->message ? Str::limit($donation->message, 30) : '—' }}</td>
                            <td><span class="badge {{ $donation->status_badge }}">{{ ucfirst($donation->status) }}</span></td>
                            <td class="text-muted text-sm" style="white-space:nowrap;">
                                {{ $donation->created_at->format('M d, Y') }}<br>
                                {{ $donation->created_at->format('H:i') }}
                            </td>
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

                @foreach($donations->getUrlRange(max(1, $donations->currentPage()-2), min($donations->lastPage(), $donations->currentPage()+2)) as $page => $url)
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

    </div>
</section>
@endsection
