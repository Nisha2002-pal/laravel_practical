@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Email Verification</h4>
            </div>
            <div class="card-body">

                @if(session('status'))
                    <div class="alert alert-success">{{ session('status') }}</div>
                @endif

                <form method="POST" action="{{ route('verification.post') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input 
                            name="email" 
                            id="email" 
                            class="form-control" 
                            placeholder="Enter your email" 
                            value="{{ old('email', $email ?? '') }}">
                    </div>

                    <div class="mb-3">
                        <label for="code" class="form-label">Verification Code</label>
                        <input 
                            name="code" 
                            id="code" 
                            class="form-control" 
                            placeholder="6-digit verification code">
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Verify</button>
                </form>

                @if($errors->any())
                    <div class="alert alert-danger mt-3">
                        <ul class="mb-0">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

            </div>
        </div>
    </div>
</div>
@endsection
