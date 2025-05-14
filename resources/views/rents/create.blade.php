@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Add New Rent</h1>
    <form action="{{ route('rents.store') }}" method="POST">
        @csrf
        
        <div class="mb-3">
            <label for="entry_date" class="form-label">Entry date</label>
            <input value="{{ $errors->has('entry_date') ? '' : old('entry_date', $rent->entry_date ?? '') }}" type="date" class="form-control @error('entry_date') is-invalid @enderror" name="entry_date" required>
            @error('entry_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        
        <div class="mb-3">
            <label for="exit_date" class="form-label">Exit date</label>
            <input value="{{ $errors->has('exit_date') ? '' : old('exit_date', $rent->exit_date ?? '') }}" type="date" class="form-control @error('exit_date') is-invalid @enderror" name="entry_date" required>
            @error('exit_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        
        <div class="mb-3">
            <label for="days" class="form-label">Days</label>
            <input value="{{ $errors->has('days') ? '' : old('days', $rent->days ?? '') }}" type="number" step="any" class="form-control @error('days') is-invalid @enderror" name="days" required>
            @error('days') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="guests" class="form-label">Guests</label>
            <input value="{{ $errors->has('guests') ? '' : old('guests', $rent->guests ?? '') }}" type="number" step="any" class="form-control @error('guests') is-invalid @enderror" name="guests" required>
            @error('guests') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        
        <div class="mb-3">
            <label for="total_price" class="form-label">Total price</label>
            <input value="{{ $errors->has('total_price') ? '' : old('total_price', $rent->total_price ?? '') }}" type="number" step="any" class="form-control @error('total_price') is-invalid @enderror" name="total_price" required>
            @error('total_price') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        
        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select class="form-control @error('status') is-invalid @enderror" name="status">
                <option value="1" {{ old('status') == '1' ? 'selected' : '' }}>Available</option>
                <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>Not available</option>
            </select>
            @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        
        <button type="submit" class="btn btn-success">Save</button>
    </form>
</div>
@endsection