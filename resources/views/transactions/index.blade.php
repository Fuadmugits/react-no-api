@extends('layouts.app')
@section('header', 'Transaksi')

@section('content')
<div class="card">
    <div class="flex justify-between items-center mb-4">
        <h3>Daftar Transaksi</h3>
        <a href="{{ route('transactions.create') }}" class="btn btn-primary"><i data-feather="plus"></i> Tambah Transaksi</a>
    </div>

    <!-- Filter Form -->
    <form action="{{ route('transactions.index') }}" method="GET" class="flex gap-4 mb-6">
        <div class="form-group" style="margin-bottom: 0;">
            <select name="month" class="form-control">
                <option value="">Semua Bulan</option>
                @for($i=1; $i<=12; $i++)
                    <option value="{{ str_pad($i, 2, '0', STR_PAD_LEFT) }}" {{ request('month') == str_pad($i, 2, '0', STR_PAD_LEFT) ? 'selected' : '' }}>
                        {{ date('F', mktime(0, 0, 0, $i, 1)) }}
                    </option>
                @endfor
            </select>
        </div>
        <div class="form-group" style="margin-bottom: 0;">
            <select name="year" class="form-control">
                <option value="">Semua Tahun</option>
                @for($i=date('Y'); $i>=date('Y')-5; $i--)
                    <option value="{{ $i }}" {{ request('year') == $i ? 'selected' : '' }}>{{ $i }}</option>
                @endfor
            </select>
        </div>
        <button type="submit" class="btn btn-outline">Filter</button>
    </form>

    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Kategori</th>
                    <th>Deskripsi</th>
                    <th>Jumlah</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $transaction)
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
                    <td class="flex gap-2">
                        <a href="{{ route('transactions.edit', $transaction->id) }}" class="btn btn-outline"><i data-feather="edit-2"></i></a>
                        <form action="{{ route('transactions.destroy', $transaction->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus transaksi ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger"><i data-feather="trash-2"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">Belum ada transaksi.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
