@extends('layouts.app')

@section('header', 'Dashboard')

@section('content')
<div class="stats-grid">
    <div class="card stat-card">
        <span class="text-muted">Total Pemasukan</span>
        <span class="stat-value text-success">Rp {{ number_format($totalIncome, 0, ',', '.') }}</span>
    </div>
    <div class="card stat-card">
        <span class="text-muted">Total Pengeluaran</span>
        <span class="stat-value text-danger">Rp {{ number_format($totalExpense, 0, ',', '.') }}</span>
    </div>
    <div class="card stat-card">
        <span class="text-muted">Sisa Saldo</span>
        <span class="stat-value {{ $balance >= 0 ? 'text-success' : 'text-danger' }}">
            Rp {{ number_format($balance, 0, ',', '.') }}
        </span>
    </div>
</div>

<div class="card mt-4">
    <div class="flex justify-between items-center mb-4">
        <h3>Transaksi Terakhir</h3>
        <a href="{{ route('transactions.index') }}" class="btn btn-outline">Lihat Semua</a>
    </div>

    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Kategori</th>
                    <th>Deskripsi</th>
                    <th>Jumlah</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentTransactions as $transaction)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($transaction->date)->format('d M Y') }}</td>
                    <td>
                        <span class="badge {{ $transaction->category->type === 'income' ? 'badge-income' : 'badge-expense' }}">
                            {{ $transaction->category->name }}
                        </span>
                    </td>
                    <td>{{ $transaction->description ?: '-' }}</td>
                    <td class="{{ $transaction->category->type === 'income' ? 'text-success' : 'text-danger' }}">
                        {{ $transaction->category->type === 'income' ? '+' : '-' }} Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center text-muted">Belum ada transaksi.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
