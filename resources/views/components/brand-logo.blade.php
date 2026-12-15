@props(['company'])
@if (! empty($company['logo']))
    <img class="brand-logo" src="{{ media_url($company['logo']) }}" alt="{{ $company['name'] }} logo">
@elseif (! empty($company['logo_text']))
    <span class="brand-logo brand-logo--text" role="img" aria-label="{{ $company['name'] }} logo">{{ $company['logo_text'] }}</span>
@endif
