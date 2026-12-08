@extends('layouts.site')
@section('title', __('site.nav.services'))
@section('content')
<div class="page-hero"><div class="container"><div class="crumbs"><a href="{{ route('home') }}">{{ __('site.nav.home') }}</a> / {{ __('site.nav.services') }}</div><h1>{{ __('site.services.title') }}</h1><p>{{ __('site.services.text') }}</p></div></div>
<section class="page"><div class="container">
  <div class="svc-grid">
    @foreach($departments as $i => $d)
      <a href="{{ route('service', $d->slug) }}" class="svc {{ $d->image_url ? 'has-img' : '' }} {{ $i === 0 && $d->image_url ? 'svc--glass' : '' }}">
        @if($d->image_url)<span class="svc-img"><img src="{{ $d->image_url }}" alt="{{ $d->t('name') }}" loading="lazy"></span>@endif
        <span class="num n">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
        <div class="svc-body"><span class="ic"><x-icon :name="$d->icon" size="26"/></span>
        <h3>{{ $d->t('name') }}</h3><p>{{ $d->t('description') }}</p>
        <span class="more">{{ __('site.services.more') }} <x-icon name="arrow" size="16"/></span></div>
      </a>
    @endforeach
  </div>
  @include('site._cta-band', ['style' => 'margin-top:56px'])
</div></section>
@endsection
