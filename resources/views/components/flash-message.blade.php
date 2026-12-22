<div class="flash-message">
    @if(session()->has('success'))
        <div class="alert alert-success rounded-none">
            {{ session('success') }}
        </div>
    @endif
    @if(session()->has('error'))
        <div class="alert alert-error rounded-none">
            {{ session('error') }}
        </div>
    @endif
</div>