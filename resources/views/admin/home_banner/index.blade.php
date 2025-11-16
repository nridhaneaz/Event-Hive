@extends('admin.layout.master')
@section('main_content')
@include('admin.layout.nav')
@include('admin.layout.sidebar')

<div class="main-content">
    <section class="section">
        <div class="section-header d-flex justify-content-between">
            <h1>Home Banners</h1>
            <a href="{{ route('admin_home_banner_create') }}" class="btn btn-primary">Add New Banner</a>
        </div>
        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>SL</th>
                                            <th>Image</th>
                                            <th>Heading</th>
                                            <th>Event Date</th>
                                            <th>Event Time</th>
                                            <th>Status</th>
                                            <th>Order</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($home_banners as $banner)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>
                                                <img src="{{ asset('uploads/'.$banner->background) }}" 
                                                     alt="" style="width: 100px; height: 60px; object-fit: cover;">
                                            </td>
                                            <td>{{ $banner->heading }}</td>
                                            <td>{{ $banner->event_date }}</td>
                                            <td>{{ $banner->event_time }}</td>
                                            <td>
                                                <span class="badge badge-{{ $banner->status == 'active' ? 'success' : 'danger' }}">
                                                    {{ ucfirst($banner->status) }}
                                                </span>
                                            </td>
                                            <td>{{ $banner->order }}</td>
                                            <td>
                                                <a href="{{ route('admin_home_banner_edit', $banner->id) }}" 
                                                   class="btn btn-primary btn-sm">Edit</a>
                                                <a href="{{ route('admin_home_banner_delete', $banner->id) }}" 
                                                   class="btn btn-danger btn-sm" 
                                                   onClick="return confirm('Are you sure?')">Delete</a>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection