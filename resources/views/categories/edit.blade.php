@extends('layouts.app')
@section('header', 'Edit Kategori')

@section('content')
<div class="card" style="max-width: 600px;">
    <form action="{{ route('categories.update', $category->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label class="form-label">Nama Kategori</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $category->name) }}" required>
        </div>

        <div class="form-group">
            <label class="form-label">Tipe</label>
            <select name="type" class="form-control" required>
                <option value="income" {{ old('type', $category->type) == 'income' ? 'selected' : '' }}>Pemasukan</option>
                <option value="expense" {{ old('type', $category->type) == 'expense' ? 'selected' : '' }}>Pengeluaran</option>
            </select>
        </div>

        <div class="flex gap-2 mt-4">
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('categories.index') }}" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection
