@extends('layouts.app')

@section('content')
    <div class="container my-5">
        <div class="p-5 bg-light rounded-3 border">
            <h2>My Profile</h2>
            <hr>

            <p><strong>Name:</strong> {{ $user->name }}</p>
            <p><strong>Email:</strong> {{ $user->email }}</p>
        </div>
    </div>
@endsection
