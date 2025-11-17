@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="text-center mb-4">Assign Roles</h2>
    
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card p-4">
        <form action="{{ route('assign.roles.post') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="user_id" class="form-label">Select User</label>
                <select class="form-select" name="user_id" required>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                    @endforeach
                </select>
            </div>
            
            <div class="mb-3">
                <label for="role_type" class="form-label">Select Role</label>
                <select class="form-select" name="role_type" required>
                    @foreach($roles as $role)
                        <option value="{{ $role->role_type }}">{{ $role->role_type }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Assign Role</button>
        </form>
    </div>
</div>
@endsection
