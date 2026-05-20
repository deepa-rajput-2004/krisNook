@extends('layouts.app')

@section('content')

{{-- Hero Section --}}
@include('site.components.hero')

{{-- Features Section --}}
@include('site.components.features')

{{-- categories Section --}}
@include('site.components.categories')

{{-- summer Section --}}
@include('site.components.summer', ['products' => $products])

{{-- newarrials Section --}}
@include('site.components.newarrivals')

{{-- Blogs Section --}}
@include('site.components.blogs')

{{-- FAQs Section --}}
@include('site.components.faqs')

@endsection

