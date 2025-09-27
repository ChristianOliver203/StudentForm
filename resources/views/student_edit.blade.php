@extends('layout')

@section('title', 'Edit Student')

@section('content')
  <div class="container">
    <h2 class="text-center mb-4">Edit Student</h2>

    <div class="card p-4 shadow-sm">
      <form action="{{ route('student.update', $index) }}" method="POST">
        @csrf
        <div class="row g-3">
          <div class="col-md-2">
            <input type="text" name="id" class="form-control" value="{{ $student['id'] }}" required>
          </div>
          <div class="col-md-6">
            <input type="text" name="name" class="form-control" value="{{ $student['name'] }}" required>
          </div>
          <div class="col-md-3">
            <input type="text" name="courseyear" class="form-control" value="{{ $student['courseyear'] }}" required>
          </div>
          <div class="col-md-1 d-grid">
            <button type="submit" class="btn btn-success">Update</button>
          </div>
        </div>
      </form>
    </div>
  </div>
@endsection
