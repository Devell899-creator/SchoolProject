@extends('backend.layouts.app')
@section('section')

<div class="container-fluid">

    <div class="row justify-content-center">

        <div class="col-md-8">

            <div class="card shadow">

                <div class="card-header bg-primary text-white">

                    <h4 class="mb-0">
                        Add Classroom
                    </h4>

                </div>

                <div class="card-body">

                    @if($errors->any())

                    <div class="alert alert-danger">

                        <ul class="mb-0">

                            @foreach($errors->all() as $error)

                                <li>{{ $error }}</li>

                            @endforeach

                        </ul>

                    </div>

                    @endif

                    <form action="{{ route('classroom.store') }}" method="POST">

                        @csrf

                        <div class="form-group">

                            <label>
                                Class Name
                            </label>

                            <input
                                type="text"
                                name="name"
                                class="form-control"
                                value="{{ old('name') }}"
                                placeholder="Enter Class Name">

                        </div>

                        <div class="form-group">

                            <label>
                                Section
                            </label>

                            <input
                                type="text"
                                name="section"
                                class="form-control"
                                value="{{ old('section') }}"
                                placeholder="Enter Section">

                        </div>

                        <div class="mt-4">

                            <button type="submit" class="btn btn-success">

                                <i class="fas fa-save"></i>
                                Save Classroom

                            </button>

                            <a href="{{ route('classroom.index') }}" class="btn btn-secondary">

                                <i class="fas fa-arrow-left"></i>
                                Back

                            </a>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection