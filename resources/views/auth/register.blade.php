@extends('layouts.app')

@section('content')
<div class="container py-16 max-w-md mx-auto">
  <h1 class="text-2xl font-bold text-tumphes-text mb-2">Create an account</h1>
  <p class="text-sm text-tumphes-light-text mb-8">Book stays and track your reservations.</p>

  @if ($errors->any())
    <ul class="mb-4 text-sm text-red-600 list-disc pl-5">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  @endif

  <form method="post" action="{{ route('register') }}" class="space-y-4">
    @csrf
    <div>
      <label class="input-label block mb-1" for="name">Name</label>
      <input type="text" name="name" id="name" value="{{ old('name') }}" required
        class="w-full border border-tumphes-border rounded-lg px-3 py-2 text-tumphes-text">
    </div>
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
    <div>
      <label class="input-label block mb-1" for="password_confirmation">Confirm password</label>
      <input type="password" name="password_confirmation" id="password_confirmation" required
        class="w-full border border-tumphes-border rounded-lg px-3 py-2 text-tumphes-text">
    </div>
    <button type="submit" class="airbnb-reserve-btn">Register</button>
  </form>

  <p class="text-sm text-tumphes-light-text mt-6">
    Already have an account? <a href="{{ route('login') }}" class="text-tumphes-primary font-semibold underline">Sign in</a>
  </p>
</div>
@endsection
