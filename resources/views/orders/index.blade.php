@extends('layouts.app')

@section('title', 'My Orders')

@section('header')
    <h1 class="text-2xl font-bold">My Orders</h1>
@endsection

@section('content')
    @if ($orders->count())
        <div class="space-y-6">
            @foreach ($orders as $order)
                <div class="bg-white p-4 rounded shadow">
                    <div class="flex justify-between items-center mb-2">
                        <div>
                            <strong>Order #{{ $order->id }}</strong>
                            <div class="text-sm text-gray-600">Placed: {{ $order->created_at->format('Y-m-d H:i') }}</div>
                        </div>
                        <div class="text-right">
                            <div class="font-semibold">₱{{ number_format($order->total_amount, 2) }}</div>
                            <div class="text-sm text-gray-600">Status: {{ ucfirst($order->status) }}</div>
                        </div>
                    </div>

                    <div class="border-t pt-3">
                        @foreach ($order->orderItems as $item)
                            <div class="flex items-center gap-4 py-2">
                                <div class="flex-1">
                                    @if($item->book)
                                        <a href="{{ route('books.show', $item->book) }}" class="font-medium text-indigo-600 hover:underline">
                                            {{ $item->book->title }}
                                        </a>
                                        <div class="text-xs text-gray-500">
                                            View details and add a review
                                        </div>
                                    @else
                                        <div class="font-medium">Deleted book</div>
                                    @endif
                                    <div class="text-sm text-gray-600">
                                        Qty: {{ $item->quantity }} × {{ number_format($item->unit_price,2) }}
                                    </div>
                                </div>
                                <div class="font-semibold">{{ '₱'.number_format($item->subtotal,2) }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $orders->links() }}
        </div>
    @else
        <x-alert type="info">You have not placed any orders yet.</x-alert>
    @endif
@endsection
