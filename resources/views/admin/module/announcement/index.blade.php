@extends('main.layout.main')

@section('content')
    <div class="page-title">
        <h3>Announcement</h3>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Send Announcement</h5>
                <form action="{{ route('admin.announcement.send') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="name">Subject</label>
                        <input type="text" class="form-control" id="name" name="subject" placeholder="Enter subject"
                            required>
                    </div>
                    <div class="form-group">
                        <label for="message">Message</label>
                        <textarea class="form-control" id="message" name="message" rows="4" placeholder="Enter message" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Send Announcement</button>
                    <a href="{{ route('admin.announcement.index') }}" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </section>
@endsection
