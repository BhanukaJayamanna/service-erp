{{-- Legacy app layout - redirects to enterprise layout for consistency --}}
{{-- This file is maintained for backward compatibility but all new development should use layouts.enterprise --}}

@extends('layouts.enterprise')

{{-- All content will be passed through to enterprise layout --}}
@section('content')
    @if(isset($slot))
        {{ $slot }}
    @else
        @yield('content')
    @endif
@endsection

{{-- Pass through any additional styles --}}
@if(View::hasSection('styles'))
    @section('styles')
        @parent
        @yield('styles')
    @endsection
@endif

{{-- Pass through any additional scripts --}}
@if(View::hasSection('scripts'))
    @section('scripts')
        @parent
        @yield('scripts')
    @endsection
@endif
