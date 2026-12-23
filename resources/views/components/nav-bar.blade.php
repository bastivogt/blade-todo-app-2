@props([
    'title' => ''
])
<div class="navbar bg-base-300 shadow-sm">
  <div class="flex-1">
    <a class="btn btn-ghost text-xl" href="{{ route('todos.index') }}">{{ $title }}</a>
  </div>
  <div class="flex-none">
    <ul class="menu menu-horizontal px-1">
        @guest
            <li><a href="{{ route('login.form') }}">Login</a></li>    
        @endguest
        @auth
            <li><a href="{{ route('user.profile') }}">Hello, {{ auth()->user()->name }}!</a></li>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <li><button type="submit" class="">Logout</button></li>
            </form>
        @endauth  
    </ul>
  </div>
</div>