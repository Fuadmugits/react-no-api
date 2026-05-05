@extends('layouts.app')
@section('header', 'Edit Transaksi')

@section('content')
<div class="card" style="max-width: 600px;">
    <form action="{{ route('transactions.update', $transaction->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label class="form-label">Tanggal</label>
            <input type="date" name="date" class="form-control" value="{{ old('date', $transaction->date) }}" required>
        </div>

        <div class="form-group">
            <label class="form-label">Kategori</label>
            <select name="category_id" class="form-control" required>
                <option value="">-- Pilih Kategori --</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id', $transaction->category_id) == $category->id ? 'selected' : '' }}>
                        {{ $category->name }} ({{ $category->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label class="form-label">Jumlah (Rp)</label>
            <input type="number" name="amount" class="form-control" value="{{ old('amount', $transaction->amount) }}" min="0" required>
        </div>

        <div class="form-group">
            <label class="form-label">Deskripsi (Opsional)</label>
            <textarea name="description" class="form-control" rows="3">{{ old('description', $transaction->description) }}</textarea>
        </div>

        <div class="flex gap-2 mt-4">
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('transactions.index') }}" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection
