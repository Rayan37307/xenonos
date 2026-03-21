@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div style="flex: 1; display: flex; align-items: center; justify-content: center; padding: 40px 24px;">
  <div style="background: rgba(49, 53, 64, 0.5); border-radius: 12px; padding: 40px; text-align: center; border: 1px solid rgba(70, 69, 84, 0.5);">
    <h2 style="color: rgba(255, 255, 255, 0.9); font-size: 28px; margin-bottom: 12px; font-family: Inter, sans-serif;">Welcome to Your Dashboard!</h2>
    <p style="color: rgba(255, 255, 255, 0.62); font-size: 16px; font-family: Inter, sans-serif;">You are successfully logged in.</p>
  </div>
</div>
@endsection
