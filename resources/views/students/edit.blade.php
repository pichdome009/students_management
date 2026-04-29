@extends('layouts.app')

@section('content')
<div class="card" style="max-width:520px; margin:auto;">
    <div class="card-header">
        <h1 class="page-title">Edit Student</h1>
        <a href="{{ route('students.index') }}" class="btn-clear">&#8592; Back</a>
    </div>
    <div class="card-body">
        <form action="{{ route('students.update', $student->id) }}" method="POST">
            @csrf
            @include('students._form')
            @method('PUT')
            @include('students._form')
            <button type="submit" class="btn-add"
                style="width:100%; justify-content:center; height:38px; margin-top:4px; background:#059669;">
                Save Changes
            </button>
        </form>
    </div>
</div>
@endsection