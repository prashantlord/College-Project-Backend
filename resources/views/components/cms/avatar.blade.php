@props(['user', 'size' => 'medium'])

@php
    $sizeClasses = [
        'small' => 'w-8 h-8 text-xs',
        'medium' => 'w-12 h-12 text-sm',
        'large' => 'w-20 h-20 text-2xl',
    ];
    
    $sizeClass = $sizeClasses[$size] ?? $sizeClasses['medium'];
    
    // Get initials
    $nameParts = explode(' ', $user->name);
    $initials = '';
    if (count($nameParts) >= 2) {
        $initials = strtoupper(substr($nameParts[0], 0, 1) . substr($nameParts[1], 0, 1));
    } else {
        $initials = strtoupper(substr($user->name, 0, 2));
    }
    
    // Generate a consistent color based on user ID
    $colors = ['bg-blue-500', 'bg-green-500', 'bg-purple-500', 'bg-pink-500', 'bg-indigo-500', 'bg-red-500', 'bg-yellow-500', 'bg-teal-500'];
    $colorClass = $colors[$user->id % count($colors)];
@endphp

@if($user->profile_image_path && file_exists(public_path($user->profile_image_path)))
    <img src="{{ asset($user->profile_image_path) }}" alt="{{ $user->name }}" class="rounded-full {{ $sizeClass }} object-cover">
@else
    <div class="rounded-full {{ $sizeClass }} {{ $colorClass }} flex items-center justify-center text-white font-semibold">
        {{ $initials }}
    </div>
@endif
