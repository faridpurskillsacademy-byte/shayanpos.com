<label>{{ $label ?? 'পাসওয়ার্ড' }}
<span class="passwrap">
<input type="password" name="{{ $name ?? 'password' }}" required autocomplete="{{ $autocomplete ?? 'current-password' }}" placeholder="{{ $placeholder ?? 'পাসওয়ার্ড দিন' }}">
<button type="button" class="eye" aria-label="পাসওয়ার্ড দেখুন" aria-pressed="false" title="পাসওয়ার্ড দেখুন/লুকান">
<svg class="eye-open" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
<svg class="eye-closed" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" hidden><path d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19M14.12 14.12A3 3 0 119.88 9.88"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
</button></span></label>
