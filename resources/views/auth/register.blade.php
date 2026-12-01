@extends('layouts.app')

@section('title', 'Register - PixelForge')

@section('content')
<div class="min-h-[80vh] flex items-center justify-center px-4 py-12">
    <div class="card-pixelforge w-full max-w-md p-8">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold font-['Space_Grotesk'] text-[#F8FAFC]">Create Account</h1>
            <p class="text-sm text-[#9698A9] mt-2">Join PixelForge and start exploring.</p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium text-[#F8FAFC] mb-2">Full Name</label>
                <input type="text" name="name" value="{{ old('name') }}" required autofocus
                       placeholder="Enter your name"
                       class="w-full bg-[#11121B] border border-[#303142] rounded-lg px-4 py-3 text-sm text-[#F8FAFC] focus:outline-none focus:border-[#8B5CF6]">
                @error('name')
                    <p class="text-xs text-[#F97362] mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-[#F8FAFC] mb-2">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                       placeholder="you@example.com"
                       class="w-full bg-[#11121B] border border-[#303142] rounded-lg px-4 py-3 text-sm text-[#F8FAFC] focus:outline-none focus:border-[#8B5CF6]">
                @error('email')
                    <p class="text-xs text-[#F97362] mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-[#F8FAFC] mb-2">Password</label>
                <input type="password" name="password" required
                       placeholder="Create a password"
                       class="w-full bg-[#11121B] border border-[#303142] rounded-lg px-4 py-3 text-sm text-[#F8FAFC] focus:outline-none focus:border-[#8B5CF6]">
                @error('password')
                    <p class="text-xs text-[#F97362] mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-[#F8FAFC] mb-2">Confirm Password</label>
                <input type="password" name="password_confirmation" required
                       placeholder="Confirm your password"
                       class="w-full bg-[#11121B] border border-[#303142] rounded-lg px-4 py-3 text-sm text-[#F8FAFC] focus:outline-none focus:border-[#8B5CF6]">
            </div>

            <button type="submit" class="btn-primary w-full py-3 text-sm mt-2">Register</button>
        </form>

        <p class="text-center text-xs text-[#9698A9] mt-6">
            Already have an account? <a href="{{ route('login') }}" class="text-[#8B5CF6] hover:underline">Login</a>
        </p>
    </div>
</div>
@endsection