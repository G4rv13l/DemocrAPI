{{-- Message de confirmation après un ajout, une modification ou une suppression --}}
@if (session('status'))
    <p class="message success">{{ session('status') }}</p>
@endif
