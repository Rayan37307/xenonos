@props(['type' => 'button'])

<!-- From Uiverse.io by benjimich --> 
<div class="container" type="{{ $type }}" {{ $attributes->merge(['class' => 'animated-button']) }}>
  <button class="button">{{ $slot }}</button>
  <span class="arrow first">
    <svg viewBox="0 0 24 24"  xmlns="http://www.w3.org/2000/svg">
      <path fill='white' d="M16.1716 10.9999L10.8076 5.63589L12.2218 4.22168L20 11.9999L12.2218 19.778L10.8076 18.3638L16.1716 12.9999H4V10.9999H16.1716Z"></path>
    </svg>
  </span>
  <span class="arrow second">
    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
      <path fill='white' d="M16.1716 10.9999L10.8076 5.63589L12.2218 4.22168L20 11.9999L12.2218 19.778L10.8076 18.3638L16.1716 12.9999H4V10.9999H16.1716Z"></path>
    </svg>
  </span>
  <span class="arrow third">
    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
      <path fill='white' d="M16.1716 10.9999L10.8076 5.63589L12.2218 4.22168L20 11.9999L12.2218 19.778L10.8076 18.3638L16.1716 12.9999H4V10.9999H16.1716Z"></path>
    </svg>
  </span>
</div>