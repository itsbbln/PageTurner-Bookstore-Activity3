@extends('layouts.app')

@section('title', 'Admin Dashboard - PageTurner')

@section('header')
    <h1 class="text-3xl font-bold text-white">
        Admin Dashboard
    </h1>
@endsection

@section('content')
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
        {{-- Total Books --}}
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-sm font-medium text-gray-500 uppercase tracking-wide">Total Books</h2>
            <p class="mt-3 text-3xl font-bold text-matcha-900">{{ $totalBooks }}</p>
        </div>

        {{-- Total Categories --}}
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-sm font-medium text-gray-500 uppercase tracking-wide">Total Categories</h2>
            <p class="mt-3 text-3xl font-bold text-matcha-900">{{ $totalCategories }}</p>
        </div>

        {{-- Total Customers --}}
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-sm font-medium text-gray-500 uppercase tracking-wide">Total Customers</h2>
            <p class="mt-3 text-3xl font-bold text-matcha-900">{{ $totalCustomers }}</p>
        </div>

        {{-- Total Orders --}}
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-sm font-medium text-gray-500 uppercase tracking-wide">Total Orders</h2>
            <p class="mt-3 text-3xl font-bold text-matcha-900">{{ $totalOrders }}</p>
        </div>

        {{-- Completed Orders --}}
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-sm font-medium text-gray-500 uppercase tracking-wide">Completed Orders</h2>
            <p class="mt-3 text-3xl font-bold text-matcha-900">{{ $completedOrders }}</p>
        </div>

        {{-- Pending Orders --}}
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-sm font-medium text-gray-500 uppercase tracking-wide">Pending Orders</h2>
            <p class="mt-3 text-3xl font-bold text-matcha-900">{{ $pendingOrders }}</p>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-bold mb-4">Quick Links</h2>
        <div class="flex flex-wrap gap-4">
            <a href="{{ route('admin.books.create') }}" class="px-4 py-2 rounded bg-matcha-800 text-white hover:bg-matcha-900 transition">
                Add New Book
            </a>
            <a href="{{ route('admin.categories.create') }}" class="px-4 py-2 rounded bg-indigo-600 text-white hover:bg-indigo-700 transition">
                Add New Category
            </a>
            <a href="{{ route('admin.orders.index') }}" class="px-4 py-2 rounded bg-gray-800 text-white hover:bg-gray-900 transition">
                View All Orders
            </a>
        </div>
    </div>
@endsection
