@extends('dashbord.layout.main')

@section('body')

@if(isset($message))
<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card border-primary">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="card-title mb-0">Message Details</h4>
                    <a href="{{ route('message.index') }}" class="btn btn-gradient-danger btn-sm">Close</a>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Name:</strong> {{ $message->name }}</p>
                        <p><strong>Email:</strong> {{ $message->email }}</p>
                        <p><strong>Phone:</strong> {{ $message->phone }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Date:</strong> {{ $message->created_at->format('M d, Y h:i A') }}</p>
                        <p><strong>Status:</strong>
                            <span class="badge badge-gradient-success">Read</span>
                        </p>
                    </div>
                </div>
                <hr>
                <p><strong>Message:</strong></p>
                <p class="text-muted">{{ $message->message }}</p>
            </div>
        </div>
    </div>
</div>
@endif

<div class="row">
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Messages</h4>
                <p class="card-description">Contact form messages from the website</p>
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Message</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($messages as $key => $value)
                        <tr class="{{ $value->view === 'unread' ? 'table-warning' : '' }}">
                            <td>{{ ++$key }}</td>
                            <td>{{ $value->name }}</td>
                            <td>{{ $value->email }}</td>
                            <td>{{ $value->phone }}</td>
                            <td>{{ Str::limit($value->message, 40) }}</td>
                            <td>
                                @if($value->view === 'unread')
                                    <span class="badge badge-gradient-warning">Unread</span>
                                @else
                                    <span class="badge badge-gradient-success">Read</span>
                                @endif
                            </td>
                            <td>{{ $value->created_at->format('M d, Y') }}</td>
                            <td class="d-flex gap-2">
                                <a class="btn btn-gradient-primary btn-sm" href="{{ route('message.show', $value->id) }}">View</a>
                                <form action="{{ route('message.destroy', $value->id) }}" method="post">
                                    @method('delete')
                                    @csrf
                                    <button class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted">No messages yet.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection
