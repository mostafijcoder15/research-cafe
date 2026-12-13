@extends('research_cafe.layouts.master')

@push('title')
My Café Wallet
@endpush

@push('css')
<style>
    .wallet-page { max-width: 980px; margin: 36px auto; }
    .wallet-panel { background: #fff; border: 1px solid #e8e7ef; border-radius: 16px; padding: 24px; margin-bottom: 20px; }
    .wallet-balance { background: linear-gradient(135deg, #50519e, #34356f); color: #fff; border-radius: 14px; padding: 24px; }
    .wallet-balance small { color: rgba(255,255,255,.75); }
    .wallet-balance strong { display: block; font-size: 36px; line-height: 1.2; margin: 8px 0; }
    .wallet-table th, .wallet-table td { padding: 12px 10px; vertical-align: middle; }
    @media (max-width: 575px) { .wallet-panel { padding: 16px; } }
</style>
@endpush

@section('content')
<div class="wallet-page">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
            <h2 class="mb-1">My Café Wallet</h2>
            <p class="text-muted mb-0">Wallet balance and transaction history</p>
        </div>
        <a class="btn btn-outline-secondary" href="{{ route('cafe-home') }}">Back to dashboard</a>
    </div>

    @if(!$cafeWallet)
        <div class="wallet-panel">
            <h5>Wallet not activated yet</h5>
            <p class="text-muted mb-0">Your wallet will appear here after Research Café activates it.</p>
        </div>
    @else
        <div class="wallet-panel">
            <div class="wallet-balance">
                <small>Available balance · {{ $cafeWallet->currency }}</small>
                <strong>£{{ number_format((float) $cafeWallet->balance, 2) }}</strong>
                <small>£{{ number_format((float) $cafeWallet->held_balance, 2) }} currently on hold</small>
            </div>
            <div class="row mt-3">
                <div class="col-sm-6"><span class="text-muted">Wallet number</span><br><strong>{{ $cafeWallet->wallet_number }}</strong></div>
                <div class="col-sm-6"><span class="text-muted">Status</span><br><strong>{{ ucfirst(str_replace('_', ' ', $cafeWallet->status)) }}</strong></div>
            </div>
            @if($cafeWallet->status_reason)
                <p class="text-muted mt-3 mb-0">Status note: {{ $cafeWallet->status_reason }}</p>
            @endif
        </div>

        <div class="wallet-panel">
            <h5 class="mb-3">Transaction history</h5>
            <div class="table-responsive">
                <table class="table wallet-table mb-0">
                    <thead><tr><th>Date</th><th>Reference</th><th>Description</th><th>Type</th><th class="text-end">Amount</th><th class="text-end">Available balance</th></tr></thead>
                    <tbody>
                    @forelse($cafeWallet->transactions as $transaction)
                        <tr>
                            <td>{{ optional($transaction->created_at)->format('d M Y, H:i') }}</td>
                            <td>{{ $transaction->transaction_ref }}</td>
                            <td>{{ $transaction->description }}</td>
                            <td>{{ ucfirst(str_replace('_', ' ', $transaction->type)) }}</td>
                            <td class="text-end">{{ in_array($transaction->type, ['debit', 'hold']) ? '−' : '+' }}£{{ number_format((float) $transaction->amount, 2) }}</td>
                            <td class="text-end">£{{ number_format((float) $transaction->balance_after, 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted">No transactions yet.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection
