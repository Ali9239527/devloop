<div class="tab-pane fade show active" id="profile" role="tabpanel" aria-labelledby="profile-tab">
    <div class="form-group mb-3">
        <label for="image">Profile Image</label>
        <input type="file" class="form-control" name="image" value="{{ old('image') }}">
        @error('image')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>
    <div class="form-group mb-3">
        <label for="designation">Designation</label>
        <input type="text" class="form-control" name="designation" value="{{ old('designation') }}">
        @error('designation')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>
    <div class="form-group mb-3">
        <label for="description">Description</label>
        <textarea class="form-control" name="description">{{ old('description') }}</textarea>
        @error('description')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>
    <div class="form-group mb-3">
        <label for="phone1">Phone 1</label>
        <input type="text" class="form-control" name="phone1" value="{{ old('phone1') }}">
        @error('phone1')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>
    <div class="form-group mb-3">
        <label for="phone2">Phone 2</label>
        <input type="text" class="form-control" name="phone2" value="{{ old('phone2') }}">
        @error('phone2')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>
    <div class="form-group mb-3">
        <label for="email">Email</label>
        <input type="email" class="form-control" name="email" value="{{ old('email') }}">
        @error('email')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>
    <div class="form-group mb-3">
        <label for="address">Address</label>
        <input type="text" class="form-control" name="address" value="{{ old('address') }}">
        @error('address')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>
    <div class="form-group mb-3">
        <label for="linkedin">LinkedIn</label>
        <input type="url" class="form-control" name="linkedin" value="{{ old('linkedin') }}">
        @error('linkedin')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>
    <div class="form-group mb-3">
        <label for="facebook">Facebook</label>
        <input type="url" class="form-control" name="facebook" value="{{ old('facebook') }}">
        @error('facebook')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>
    <div class="form-group mb-3">
        <label for="instagram">Instagram</label>
        <input type="url" class="form-control" name="instagram" value="{{ old('instagram') }}">
        @error('instagram')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>
</div>
