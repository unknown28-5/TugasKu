@extends('layouts.app')

@section('title', 'Edit Tugas')

@section('content')
    <div class="card mx-auto max-w-2xl">
        <div class="card-body lg:p-8">
            <h2 class="card-title mb-4 text-xl">Edit Tugas</h2>
            <form method="POST" action="{{ route('assignments.update', $assignment) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @include('assignments._form')
            </form>
        </div>
    </div>
@endsection