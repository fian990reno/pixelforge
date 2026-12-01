@extends('layouts.app')

@section('title', 'Login - PixelForge')

@section('content')
<div class="min-h-[80vh] flex items-center justify-center px-4 py-12">
    <div class="card-pixelforge w-full max-w-md p-8">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold font-['Space_Grotesk'] text-[#F8FAFC]">Welcome Back!</h1>
            <p class="text-sm text-[#9698A9] mt-2">Login to continue your adventure.</p>
        </div>

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-medium text-[#F8FAFC] mb-2">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                       placeholder="you@example.com"
                       class="w-full bg-[#11121B] border border-[#303142] rounded-lg px-4 py-3 text-sm text-[#F8FAFC] focus:outline-none focus:border-[#8B5CF6]">
                @error('email')
                    <p class="text-xs text-[#F97362] mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-[#F8FAFC] mb-2">Password</label>
                <input type="password" name="password" required
                       placeholder="Enter your password"
                       class="w-full bg-[#11121B] border border-[#303142] rounded-lg px-4 py-3 text-sm text-[#F8FAFC] focus:outline-none focus:border-[#8B5CF6]">
                @error('password')
                    <p class="text-xs text-[#F97362] mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-between text-xs text-[#9698A9]">
                <label class="flex items-center space-x-2">
                    <input type="checkbox" name="remember" class="rounded bg-[#11121B] border-[#303142]">
                    <span>Remember me</span>
                </label>
            </div>

            <button type="submit" class="btn-primary w-full py-3 text-sm">Login</button>
        </form>

        <p class="text-center text-xs text-[#9698A9] mt-6">
            Don't have an account? <a href="{{ route('register') }}" class="text-[#8B5CF6] hover:underline">Register</a>
        </p>
    </div>
</div>
@endsection