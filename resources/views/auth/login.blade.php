@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h3 class="card-title mb-3">{{ isset($is_admin) && $is_admin ? 'Admin Login' : 'User Login' }}</h3>

                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ request()->is('admin/*') ? route('admin.login') : route('login') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    @if(isset($is_admin) && $is_admin)
                        <input type="hidden" name="is_admin" value="1" />
                    @endif
                    <div class="d-flex justify-content-between align-items-center">
                        <button class="btn btn-primary">Login</button>
                        <a href="{{ request()->is('admin/*') ? route('admin.register.form') : route('register.form') }}">Register</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

