@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Edit Product" />

    @if (session('success'))
        <div class="mb-6">
            <x-ui.alert variant="success" :message="session('success')" />
        </div>
    @endif

    <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
        @include('products._form', ['product' => $product, 'categories' => $categories])
    </div>
@endsection
