@extends('layouts.app')

@section('title', 'Tambah Tugas')

@section('content')
    <div class="card mx-auto max-w-2xl">
        <div class="card-body lg:p-8">
            <h2 class="card-title mb-4 text-xl">Tambah Tugas</h2>
            <form method="POST" action="{{ route('assignments.store') }}" enctype="multipart/form-data">
                @csrf
                @include('assignments._form', ['assignment' => null])
            </form>
        </div>
    </div>
@endsection