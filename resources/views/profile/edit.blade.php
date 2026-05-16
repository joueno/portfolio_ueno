@extends('layouts.app')

@section('content')

<div style="max-width:600px;margin:auto;padding:60px 20px;">

    <h1 style="font-weight:300;">Account Settings</h1>

    @if (session('status'))
        <p style="color:green;">
            {{ session('status') }}
        </p>
    @endif

    <form method="POST" action="{{ route('profile.update') }}">
        @csrf
        @method('PATCH')

        <label>Name</label>
        <input type="text" name="name"
            value="{{ old('name', $user->name) }}"
            style="width:100%;padding:10px;margin-bottom:15px;border:1px solid #ddd;">

        <label>Email</label>
        <input type="email" name="email"
            value="{{ old('email', $user->email) }}"
            style="width:100%;padding:10px;margin-bottom:15px;border:1px solid #ddd;">

        <button type="submit"
            style="border:1px solid #000;padding:10px 15px;background:#fff;cursor:pointer;">
            Save Changes
        </button>
    </form>

</div>

@endsection