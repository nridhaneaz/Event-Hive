@extends('admin.layout.master')
@section('main_content')
@include('admin.layout.nav')
@include('admin.layout.sidebar')
<div class="main-content">
    <section class="section">
        <div class="section-header justify-content-between">
            <h1>Edit Sponsor Category</h1>
            <div class="section-header-button">
                <a href="{{ route('admin_sponsor_category_index') }}" class="btn btn-primary">View All</a>
            </div>
        </div>
        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <form action="{{ route('admin_sponsor_category_update',$sponsor_category->id) }}" method="post">
                                @csrf
                                <div class="mb-4">
                                    <label class="form-label">Name *</label>
                                    <input type="text" class="form-control" name="name" value="{{ $sponsor_category->name }}">
                                </div>
                                <div class="mb-4">
                                    <label class="form-label">Description</label>
                                     <textarea name="description" class="form-control h_100" cols="30" rows="10">{{ ($sponsor_category->description) }}</textarea>
                                </div>
                               
                                </div>
                                
                                <div class="mb-4">
                                    <label class="form-label"></label>
                                    <button type="submit" class="btn btn-primary">Update</button>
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