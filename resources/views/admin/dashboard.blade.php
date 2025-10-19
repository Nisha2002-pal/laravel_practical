@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Admin Dashboard</h4>
            </div>
            <div class="card-body">

                <div class="mb-4">
                    <h5>Welcome, <strong>{{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</strong>!</h5>
                    <p class="text-muted">You are logged in as an <span class="badge bg-success">Admin</span>.</p>
                </div>

                <div class="mt-4">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-danger">
                            Logout
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
