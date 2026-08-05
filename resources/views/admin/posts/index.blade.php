@extends('layouts.admin')

@section('title', 'Posts — Admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Blog Posts</h4>
    <a href="{{ route('admin.posts.create') }}" class="btn btn-dark btn-sm rounded-0">+ New Post</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr><th>Title</th><th>Author</th><th>Published</th><th>Status</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse($posts as $post)
                <tr>
                    <td class="fw-bold">{{ $post->title }}</td>
                    <td class="small text-muted">{{ $post->author->name }}</td>
                    <td class="small text-muted">{{ $post->published_at?->format('M d, Y') ?? '—' }}</td>
                    <td><span class="badge {{ $post->is_published ? 'bg-success' : 'bg-secondary' }}">{{ $post->is_published ? 'Published' : 'Draft' }}</span></td>
                    <td class="d-flex gap-1">
                        <a href="{{ route('admin.posts.edit', $post) }}" class="btn btn-sm btn-outline-dark">Edit</a>
                        <a href="{{ route('blog.show', $post->slug) }}" target="_blank" class="btn btn-sm btn-outline-secondary">View</a>
                        <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" onsubmit="return confirm('Delete post?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted py-4">No posts yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $posts->links() }}</div>
@endsection
