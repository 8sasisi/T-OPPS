@props([
    'user' => null,
    'size' => 'md',
    'class' => ''
])

@php
    $user = $user ?? auth()->user();
    
    // Size mappings
    $sizeClasses = [
        'sm' => '2rem',
        'md' => '2.5rem',
        'lg' => '3rem',
        'xl' => '4rem',
    ];
    
    $size = $sizeClasses[$size] ?? $sizeClasses['md'];
    
    // Get initials from name
    $initials = collect(explode(' ', trim($user->name ?? 'User')))
        ->take(2)
        ->map(fn($word) => strtoupper(substr($word, 0, 1)))
        ->join('');
    
    // Generate color based on user ID for consistency
    $colors = ['#016a4e', '#00897b', '#00695c', '#004d40', '#00563b', '#003d2f'];
    $colorIndex = (($user->id ?? 0) % count($colors));
    $bgColor = $colors[$colorIndex];
@endphp

<div class="avatar-circle" 
     style="
         width: {{ $size }};
         height: {{ $size }};
         min-width: {{ $size }};
         min-height: {{ $size }};
         background-color: {{ $bgColor }};
         border-radius: 50%;
         display: flex;
         align-items: center;
         justify-content: center;
         color: white;
         font-weight: 600;
         font-size: calc({{ $size }} / 2.5);
         box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
         cursor: pointer;
         user-select: none;
     "
     title="{{ $user->name ?? 'User' }}"
     {{ $attributes->merge(['class' => $class]) }}>
    {{ $initials }}
</div>

<style>
    .avatar-circle {
        transition: all 0.3s ease;
    }
    
    .avatar-circle:hover {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        transform: scale(1.05);
    }
</style>
