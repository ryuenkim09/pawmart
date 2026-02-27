@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Profile</h1>
    <form method="POST" action="{{ route('user.profile.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3 text-center">
            <label>Profile Picture</label>
            <div class="mb-2">
                @if($user->images->isNotEmpty())
                    <img src="{{ Storage::url($user->images->first()->path) }}" width="150" class="rounded-circle" style="border:2px solid #000;">
                @else
                    <img src="https://via.placeholder.com/150?text=No+Image" width="150" class="rounded-circle" style="border:2px solid #000;">
                @endif
            </div>
        </div>

        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name',$user->name) }}">
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email',$user->email) }}">
        </div>

        <div class="mb-3">
            <label>Address</label>
            <textarea name="address" class="form-control" rows="3">{{ old('address',$user->address) }}</textarea>
        </div>

        <div class="mb-3">
            <label>Phone</label>
            <input type="tel" name="phone" class="form-control" value="{{ old('phone',$user->phone) }}" placeholder="e.g., 09XXXXXXXXX">
        </div>

        <div class="mb-3">
            <label>Password (leave blank to keep current)</label>
            <input type="password" name="password" class="form-control">
        </div>
        <div class="mb-3">
            <label>Confirm Password</label>
            <input type="password" name="password_confirmation" class="form-control">
        </div>

        <div class="mb-3">
            <label>Additional Images</label>
            <div class="mb-2">
                @foreach($user->images as $img)
                    <div class="d-inline-block position-relative me-2">
                        <img src="{{ Storage::url($img->path) }}" width="80" class="rounded">
                        <form method="POST" action="{{ route('user.profile.images.destroy',$img) }}" class="position-absolute top-0 end-0">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger" style="font-size:.6rem;">&times;</button>
                        </form>
                    </div>
                @endforeach
            </div>
            <input type="file" name="images[]" multiple class="form-control" accept="image/png,image/jpeg">
        </div>
        <button class="btn btn-primary">Save</button>
    </form>
</div>
@endsection
