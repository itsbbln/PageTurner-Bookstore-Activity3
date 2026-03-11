@extends('layouts.app')

@section('title', 'Profile')

@section('header')
    <h1 class="text-2xl font-bold">
        Profile
    </h1>
@endsection

@section('content')
    <div class="space-y-6">
        <div class="bg-white p-6 rounded shadow">
            <div class="max-w-xl">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <div class="bg-white p-6 rounded shadow">
            <div class="max-w-xl">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <div class="bg-white p-6 rounded shadow">
            <div class="max-w-xl">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
@endsection
