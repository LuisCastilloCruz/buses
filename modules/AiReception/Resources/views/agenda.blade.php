@extends('tenant.layouts.app')
@section('content')
@if($module === 'aireception')
@include('aireception::modern.agenda')
@else
@include('aireception::modern.legacy-agenda')
@endif
@endsection
@push('styles')<link rel="stylesheet" href="{{ asset($module === 'aireception' ? 'css/aireception-modern.css' : 'css/aireception-native.css') }}">@endpush
@push('scripts')<script defer src="{{ asset($module === 'aireception' ? 'js/aireception-modern-agenda.js' : 'js/aireception-native.js') }}"></script>@endpush