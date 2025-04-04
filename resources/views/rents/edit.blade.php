@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit rent</h1>
    <form action="{{ route('rents.update', $rent) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="mb-3">
            <label for="entry_date" class="form-label">Entry date</label>
            <input type="date" class="form-control @error('entry_date') is-invalid @enderror" name="entry_date" value="{{ old('entry_date', $rent->entry_date) }}" required>
            @error('entry_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="exit_date" class="form-label">Exit date</label>
            <input type="date" class="form-control @error('exit_date') is-invalid @enderror" name="exit_date" value="{{ old('exit_date', $rent->exit_date) }}" required>
            @error('exit_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="days" class="form-label">Days</label>
            <input type="number" step="any" class="form-control @error('days') is-invalid @enderror" name="days" value="{{ old('days', $rent->days) }}" required>
            @error('days') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="total_price" class="form-label">Total price</label>
            <input type="number" step="any" class="form-control @error('total_price') is-invalid @enderror" name="total_price" value="{{ old('total_price', $rent->total_price) }}" required>
            @error('total_price') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select class="form-control @error('status') is-invalid @enderror" name="status">
                <option value="1" {{ old('status', $rent->status) == '1' ? 'selected' : '' }}>Available</option>
                <option value="0" {{ old('status', $rent->status) == '0' ? 'selected' : '' }}>Not available</option>
            </select>
            @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        
        <button type="submit" class="btn btn-success">Update</button>
    </form>
</div>
@endsection