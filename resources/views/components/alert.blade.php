
{{-- Success --}}
@if(session('success'))
    <div class="alert alert-success" role="alert">
        <span>✅ {{ session('success') }}</span>
        <button onclick="this.parentElement.remove()">✕</button>
    </div>
@endif

{{-- Error (flash) --}}
@if(session('error'))
    <div class="alert alert-error" role="alert">
        <span>❌ {{ session('error') }}</span>
        <button onclick="this.parentElement.remove()">✕</button>
    </div>
@endif

{{-- Validation errors (general bag) --}}
@if($errors->any())
    <div class="alert alert-warning" role="alert">
        <strong>⚠️ Please fix the following errors:</strong>
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button onclick="this.parentElement.remove()">✕</button>
    </div>
@endif