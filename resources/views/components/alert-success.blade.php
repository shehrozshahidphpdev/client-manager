<div>
    @props(['message' => session('success')])

    @if ($message)
        <div class="alert alert-success bg-green-200 text-black border-start ps-3 small shadow-sm mb-4"
            id="successMessage">
            {{ $message }}
        </div>
    @endif

</div>
