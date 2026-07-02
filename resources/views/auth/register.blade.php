@extends('layouts.guest')

@section('title', 'Register')

@section('content')
    <div class="text-center mb-6">
        <h2 class="text-2xl font-bold text-gray-900">Join CraftyCorner</h2>
        <p class="text-gray-600 mt-2">Choose your account type to get started</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Buyer Registration -->
        <a href="{{ route('register.buyer') }}" class="block">
            <div class="border border-gray-200 rounded-lg p-6 hover:border-indigo-500 hover:shadow-md transition duration-200">
                <div class="text-center">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">I want to buy crafts</h3>
                    <p class="text-sm text-gray-600">Browse and purchase authentic Tanzanian handmade crafts from local artisans</p>
                </div>
            </div>
        </a>

        <!-- Seller Registration -->
        <a href="{{ route('register.seller') }}" class="block">
            <div class="border border-gray-200 rounded-lg p-6 hover:border-indigo-500 hover:shadow-md transition duration-200">
                <div class="text-center">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-4m-5 0H9m0 0H7m2 0v-5a2 2 0 012-2h2a2 2 0 012 2v5m-6 0V9a2 2 0 012-2h2a2 2 0 012 2v8"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">I want to sell crafts</h3>
                    <p class="text-sm text-gray-600">Showcase and sell your handmade crafts to customers worldwide</p>
                </div>
            </div>
        </a>
    </div>

    <div class="text-center mt-6">
        <p class="text-sm text-gray-600">
            Already have an account? 
            <a href="{{ route('login') }}" class="font-medium text-indigo-600 hover:text-indigo-500">
                Sign in
            </a>
        </p>
    </div>
@endsection
