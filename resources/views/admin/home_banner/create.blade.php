@extends('admin.layout.master')
@section('main_content')
@include('admin.layout.nav')
@include('admin.layout.sidebar')

<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Add New Banner</h1>
        </div>
        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <form action="{{ route('admin_home_banner_store') }}" method="post" enctype="multipart/form-data">
                                @csrf

                                <div class="mb-4">
                                    <label class="form-label">Background Image *</label>
                                    <div><input type="file" name="background" required></div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label">Heading *</label>
                                    <input type="text" class="form-control" name="heading" value="{{ old('heading') }}" required>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label">Subheading *</label>
                                    <input type="text" class="form-control" name="subheading" value="{{ old('subheading') }}" required>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label">Text</label>
                                    <textarea name="text" class="form-control h_100" cols="30" rows="10">{{ old('text') }}</textarea>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-4">
                                            <label class="form-label">Event Date *</label>
                                            <input type="text" class="form-control" name="event_date" value="{{ old('event_date') }}" required>
                                            <small class="text-muted">Format: mm/dd/yyyy</small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-4">
                                            <label class="form-label">Event Time *</label>
                                            <input type="text" class="form-control" name="event_time" value="{{ old('event_time') }}" required>
                                            <small class="text-muted">Format: HH:MM:SS</small>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label">Status *</label>
                                    <select name="status" class="form-select" required>
                                        <option value="active">Active</option>
                                        <option value="inactive">Inactive</option>
                                    </select>
                                </div>

                                <div class="mb-4">
                                    <button type="submit" class="btn btn-primary">Add Banner</button>
                                    <a href="{{ route('admin_home_banner_index') }}" class="btn btn-secondary">Cancel</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection