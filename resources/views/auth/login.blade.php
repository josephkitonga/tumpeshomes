@extends('layouts.app')

@section('content')
<div class="container py-16 max-w-md mx-auto">
  <h1 class="text-2xl font-bold text-tumphes-text mb-2">Sign in</h1>
  <p class="text-sm text-tumphes-light-text mb-8">Use your Tumphes account to manage reservations.</p>

  @if ($errors->any())
    <div class="mb-4 text-sm text-red-600">{{ $errors->first() }}</div>
  @endif

  <form method="post" action="{{ route('login') }}" class="space-y-4">
    @csrf
    <div>
      <label class="input-label block mb-1" for="email">Email</label>
      <input type="email" name="email" id="email" value="{{ old('email') }}" required
        class="w-full border border-tumphes-border rounded-lg px-3 py-2 text-tumphes-text">
    </div>
    <div>
      <label class="input-label block mb-1" for="password">Password</label>
      <input type="password" name="password" id="password" required
        class="w-full border border-tumphes-border rounded-lg px-3 py-2 text-tumphes-text">
    </div>
    <label class="flex items-center gap-2 text-sm text-tumphes-text">
      <input type="checkbox" name="remember" value="1" class="rounded border-tumphes-border">
      Remember me
    </label>
    <button type="submit" class="airbnb-reserve-btn">Sign in</button>
  </form>

  <p class="text-sm text-tumphes-light-text mt-6">
    No account? <a href="{{ route('register') }}" class="text-tumphes-primary font-semibold underline">Register</a>
  </p>
  <p class="text-sm text-tumphes-light-text mt-2">
    Admin? <a href="{{ route('admin.login') }}" class="underline">Admin login</a>
  </p>
</div>
@endsection
