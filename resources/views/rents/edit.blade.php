@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit rent</h1>
    <form action="{{ route('rents.update', $rent) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="mb-3">
            <label for="entryDate" class="form-label">Entry date</label>
            <input type="date" class="form-control @error('entryDate') is-invalid @enderror" name="entryDate" value="{{ old('entryDate', $rent->entryDate) }}" required>
            @error('entryDate') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="exitDate" class="form-label">Exit date</label>
            <input type="date" class="form-control @error('exitDate') is-invalid @enderror" name="exitDate" value="{{ old('exitDate', $rent->exitDate) }}" required>
            @error('exitDate') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        
        <input type="hidden" name="guests" value="{{ $rent->guests }}">
        <input type="hidden" name="property_id" value="{{ $rent->property_id }}">
        
        <button type="submit" class="btn btn-success">Update</button>
    </form>
</div>
@endsection