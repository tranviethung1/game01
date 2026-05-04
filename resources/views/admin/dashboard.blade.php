<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Dashboard — GameDonate</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=Orbitron:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --bg-dark: #080a12; --bg-card: #0f1120; --bg-card2: #141630;
            --border: rgba(239,68,68,.15); --border-purple: rgba(124,58,237,.25);
            --red: #ef4444; --red-lt: #f87171; --orange: #f59e0b;
            --purple: #7c3aed; --purple-lt: #9d5bff; --cyan: #06b6d4;
            --green: #10b981; --text: #e2e8f0; --text-muted: #64748b;
            --radius: 14px;
        }
        body {
            font-family: 'Outfit', sans-serif; background: var(--bg-dark); color: var(--text);
            min-height: 100vh; overflow-x: hidden;
        }
        body::before {
            content: ''; position: fixed; inset: 0; z-index: 0;
            background: radial-gradient(ellipse 80% 50% at 50% -20%, rgba(239,68,68,.1) 0%, transparent 60%),
                        radial-gradient(ellipse 50% 40% at 90% 80%, rgba(245,158,11,.06) 0%, transparent 60%);
            pointer-events: none;
        }

        .navbar {
            position: sticky; top: 0; z-index: 100;
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 2rem; height: 64px;
            background: rgba(8,10,18,.9); backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--border);
        }
        .navbar-brand {
            font-family: 'Orbitron', monospace; font-weight: 900; font-size: 1.2rem;
            background: linear-gradient(135deg, var(--red-lt), var(--orange));
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            text-decoration: none;
        }
        .navbar-right { display: flex; align-items: center; gap: 1rem; }
        .admin-tag {
            padding: .15rem .6rem; border-radius: 15px; font-size: .7rem; font-weight: 700;
            background: rgba(239,68,68,.15); color: var(--red-lt); border: 1px solid rgba(239,68,68,.3);
            text-transform: uppercase; letter-spacing: .08em;
        }
        .btn-logout {
            padding: .4rem .9rem; border-radius: 8px; border: 1px solid rgba(239,68,68,.3);
            background: transparent; color: var(--red-lt); font-family: 'Outfit', sans-serif;
            font-size: .85rem; font-weight: 600; cursor: pointer; text-decoration: none; transition: all .2s;
        }
        .btn-logout:hover { background: rgba(239,68,68,.12); }

        .container { max-width: 1400px; margin: 0 auto; padding: 0 1.5rem; position: relative; z-index: 1; }
        .section { padding: 2rem 0; }

        .grid { display: grid; gap: 1rem; }
        .grid-4 { grid-template-columns: repeat(4, 1fr); }
        .stat-card {
            background: var(--bg-card2); border: 1px solid var(--border); border-radius: var(--radius);
            padding: 1.25rem 1.5rem; text-align: center;
        }
        .stat-value {
            font-family: 'Orbitron', monospace; font-size: 1.6rem; font-weight: 700;
        }
        .stat-value.green { color: var(--green); }
        .stat-value.purple { color: var(--purple-lt); }
        .stat-value.orange { color: var(--orange); }
        .stat-value.red { color: var(--red-lt); }
        .stat-label { font-size: .82rem; color: var(--text-muted); margin-top: .3rem; font-weight: 500; }

        .card {
            background: var(--bg-card); border: 1px solid var(--border); border-radius: var(--radius);
            padding: 1.5rem; margin-bottom: 1rem;
        }
        .card-title { font-weight: 700; font-size: 1.1rem; margin-bottom: 1rem; }

        .filter-form { display: flex; gap: .75rem; flex-wrap: wrap; align-items: flex-end; }
        .filter-form .fg { flex: 1; min-width: 140px; }
        .form-label { display: block; margin-bottom: .35rem; font-size: .8rem; font-weight: 500; color: #94a3b8; }
        .form-control {
            width: 100%; padding: .55rem .8rem; background: rgba(255,255,255,.04);
            border: 1px solid var(--border-purple); border-radius: 8px; color: var(--text);
            font-family: 'Outfit', sans-serif; font-size: .88rem; outline: none; transition: border-color .2s;
        }
        .form-control:focus { border-color: var(--purple); }

        .btn {
            display: inline-flex; align-items: center; justify-content: center; gap: .4rem;
            padding: .5rem 1rem; border-radius: 8px; font-family: 'Outfit', sans-serif;
            font-weight: 600; font-size: .85rem; cursor: pointer; border: none; transition: all .2s;
            text-decoration: none;
        }
        .btn-primary { background: linear-gradient(135deg, var(--purple), #5b21b6); color: #fff; }
        .btn-primary:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(124,58,237,.3); }
        .btn-outline { background: transparent; border: 1px solid var(--border-purple); color: var(--text-muted); }
        .btn-outline:hover { border-color: var(--purple); color: var(--text); }
        .btn-danger { background: rgba(239,68,68,.15); color: var(--red-lt); border: 1px solid rgba(239,68,68,.25); }
        .btn-danger:hover { background: rgba(239,68,68,.25); }
        .btn-sm { padding: .3rem .6rem; font-size: .78rem; }

        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th {
            text-align: left; padding: .7rem .8rem; font-size: .72rem; font-weight: 600;
            text-transform: uppercase; letter-spacing: .08em; color: var(--text-muted);
            border-bottom: 1px solid var(--border);
        }
        td {
            padding: .65rem .8rem; font-size: .88rem;
            border-bottom: 1px solid rgba(255,255,255,.03);
        }
        tr:hover td { background: rgba(255,255,255,.02); }

        .badge {
            display: inline-flex; align-items: center; padding: .15rem .55rem;
            border-radius: 15px; font-size: .72rem; font-weight: 600;
        }
        .badge-success { background: rgba(16,185,129,.15); color: var(--green); border: 1px solid rgba(16,185,129,.3); }
        .badge-warning { background: rgba(245,158,11,.15); color: var(--orange); border: 1px solid rgba(245,158,11,.3); }
        .badge-danger { background: rgba(239,68,68,.15); color: var(--red); border: 1px solid rgba(239,68,68,.3); }
        .badge-info { background: rgba(6,182,212,.15); color: var(--cyan); border: 1px solid rgba(6,182,212,.3); }
        .badge-secondary { background: rgba(100,116,139,.15); color: var(--text-muted); border: 1px solid rgba(100,116,139,.3); }

        .status-select {
            padding: .25rem .4rem; border-radius: 6px; background: rgba(255,255,255,.06);
            border: 1px solid var(--border-purple); color: var(--text); font-size: .8rem;
            font-family: 'Outfit', sans-serif; outline: none; cursor: pointer;
        }
        .status-select:focus { border-color: var(--purple); }

        .actions { display: flex; gap: .4rem; align-items: center; }

        .alert {
            padding: .8rem 1rem; border-radius: 10px; margin-bottom: 1rem; font-size: .9rem;
        }
        .alert-success { background: rgba(16,185,129,.12); border: 1px solid rgba(16,185,129,.3); color: var(--green); }
        .alert-error { background: rgba(239,68,68,.12); border: 1px solid rgba(239,68,68,.3); color: var(--red); }

        .pagination { display: flex; gap: .3rem; justify-content: center; margin-top: 1.25rem; }
        .page-link {
            padding: .35rem .7rem; border-radius: 6px; border: 1px solid var(--border);
            color: var(--text-muted); text-decoration: none; font-size: .82rem; transition: all .2s;
        }
        .page-link:hover, .page-link.active { background: var(--red); color: #fff; border-color: var(--red); }

        .mono { font-family: monospace; font-size: .78rem; color: var(--text-muted); }

        @media (max-width: 768px) {
            .grid-4 { grid-template-columns: repeat(2, 1fr); }
            .filter-form { flex-direction: column; }
            .filter-form .fg { min-width: auto; }
        }
    </style>
</head>
<body>

<nav class="navbar">
    <a href="{{ route('admin.dashboard') }}" class="navbar-brand">ADMIN PANEL</a>
    <div class="navbar-right">
        <span class="admin-tag">{{ Auth::guard('admin')->user()->name }}</span>
        <form method="POST" action="{{ route('admin.logout') }}" style="display:inline;">
            @csrf
            <button type="submit" class="btn-logout">Logout</button>
        </form>
    </div>
</nav>

<div class="container section">

    <h1 style="font-family:'Orbitron',monospace;font-size:1.5rem;font-weight:900;margin-bottom:1.5rem;">
        Transaction Management
    </h1>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="grid grid-4" style="margin-bottom:1.5rem;">
        <div class="stat-card">
            <div class="stat-value green">${{ number_format($totalRaised, 2) }}</div>
            <div class="stat-label">Total Raised</div>
        </div>
        <div class="stat-card">
            <div class="stat-value purple">{{ $totalDonors }}</div>
            <div class="stat-label">Unique Donors</div>
        </div>
        <div class="stat-card">
            <div class="stat-value orange">{{ $pending }}</div>
            <div class="stat-label">Pending</div>
        </div>
        <div class="stat-card">
            <div class="stat-value red">{{ $failed }}</div>
            <div class="stat-label">Failed</div>
        </div>
    </div>

    <div class="card">
        <div class="card-title">Filters</div>
        <form method="GET" class="filter-form">
            <div class="fg">
                <label class="form-label">Game UID</label>
                <input type="text" name="uid" class="form-control" placeholder="UID..." value="{{ request('uid') }}">
            </div>
            <div class="fg">
                <label class="form-label">Status</label>
                <select name="status" class="form-control">
                    <option value="">All</option>
                    <option value="completed" {{ request('status')==='completed'?'selected':'' }}>Completed</option>
                    <option value="pending"   {{ request('status')==='pending'?'selected':'' }}>Pending</option>
                    <option value="failed"    {{ request('status')==='failed'?'selected':'' }}>Failed</option>
                    <option value="refunded"  {{ request('status')==='refunded'?'selected':'' }}>Refunded</option>
                </select>
            </div>
            <div class="fg">
                <label class="form-label">Gateway</label>
                <select name="gateway" class="form-control">
                    <option value="">All</option>
                    <option value="paypal"   {{ request('gateway')==='paypal'?'selected':'' }}>PayPal</option>
                    <option value="payoneer" {{ request('gateway')==='payoneer'?'selected':'' }}>Payoneer</option>
                </select>
            </div>
            <div class="fg">
                <label class="form-label">From</label>
                <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
            </div>
            <div class="fg">
                <label class="form-label">To</label>
                <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
            </div>
            <div>
                <button type="submit" class="btn btn-primary">Filter</button>
            </div>
            @if(request()->hasAny(['uid','status','gateway','date_from','date_to']))
            <div>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-outline">Clear</a>
            </div>
            @endif
        </form>
    </div>

    <div class="card">
        @if($donations->isEmpty())
        <div style="text-align:center;padding:3rem 0;">
            <p style="font-size:2rem;">📭</p>
            <p class="text-muted" style="margin-top:.5rem;">No transactions found.</p>
        </div>
        @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>UID</th>
                        <th>Donor</th>
                        <th>Amount</th>
                        <th>Gateway</th>
                        <th>Transaction ID</th>
                        <th>Message</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($donations as $donation)
                    <tr>
                        <td class="mono">{{ $donation->id }}</td>
                        <td style="font-weight:600;color:var(--purple-lt);">{{ $donation->uid }}</td>
                        <td>
                            @if($donation->payer_name)
                                <div style="font-weight:500;">{{ $donation->payer_name }}</div>
                                <div class="mono">{{ $donation->payer_email }}</div>
                            @else
                                <span style="color:var(--text-muted);">—</span>
                            @endif
                        </td>
                        <td style="font-weight:700;color:var(--green);">{{ $donation->formatted_amount }}</td>
                        <td>
                            <span class="badge {{ $donation->payment_gateway === 'payoneer' ? 'badge-info' : 'badge-warning' }}">
                                {{ $donation->gateway_label }}
                            </span>
                        </td>
                        <td class="mono">
                            @if($donation->transaction_id)
                                {{ Str::limit($donation->transaction_id, 20) }}
                            @elseif($donation->paypal_order_id)
                                {{ Str::limit($donation->paypal_order_id, 20) }}
                            @else
                                —
                            @endif
                        </td>
                        <td style="max-width:150px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;color:var(--text-muted);font-size:.85rem;">
                            {{ $donation->message ?? '—' }}
                        </td>
                        <td>
                            <form method="POST" action="{{ route('admin.transaction.update', $donation) }}" style="display:inline;">
                                @csrf @method('PATCH')
                                <select name="status" class="status-select" onchange="this.form.submit()">
                                    @foreach(['pending','completed','failed','refunded'] as $s)
                                    <option value="{{ $s }}" {{ $donation->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                                    @endforeach
                                </select>
                            </form>
                        </td>
                        <td class="mono" style="white-space:nowrap;">
                            {{ $donation->created_at->format('Y-m-d') }}<br>
                            {{ $donation->created_at->format('H:i:s') }}
                        </td>
                        <td>
                            <div class="actions">
                                <form method="POST" action="{{ route('admin.transaction.delete', $donation) }}"
                                      onsubmit="return confirm('Delete transaction #{{ $donation->id }}?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($donations->hasPages())
        <div class="pagination">
            @if($donations->onFirstPage())
                <span class="page-link" style="opacity:.4;">Prev</span>
            @else
                <a href="{{ $donations->previousPageUrl() }}" class="page-link">Prev</a>
            @endif

            @foreach($donations->getUrlRange(max(1, $donations->currentPage()-2), min($donations->lastPage(), $donations->currentPage()+2)) as $page => $url)
                <a href="{{ $url }}" class="page-link {{ $donations->currentPage() === $page ? 'active' : '' }}">{{ $page }}</a>
            @endforeach

            @if($donations->hasMorePages())
                <a href="{{ $donations->nextPageUrl() }}" class="page-link">Next</a>
            @else
                <span class="page-link" style="opacity:.4;">Next</span>
            @endif
        </div>
        @endif
        @endif
    </div>

    <div style="text-align:center;padding:1.5rem;color:var(--text-muted);font-size:.8rem;">
        GameDonate Admin Panel &copy; {{ date('Y') }}
    </div>
</div>

</body>
</html>
