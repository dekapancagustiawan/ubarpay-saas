@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="flex-grow-1 p-4">
            <h3>Welcome, {{ Auth::user()->name }}</h3>
            <p>Your Role: {{ Auth::user()->role->name }}</p>
        </div>
    </div>
@endsection
