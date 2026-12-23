@extends('layouts.app')

@section('title', 'Manage Sellers - ShopSphere')

@section('content')

    <h2>Manage Sellers</h2>

    @if($sellers->count() > 0)

        @foreach($sellers as $seller)

            <div>
                <h3>{{ $seller->store_name }}</h3>

                <p>Owner: {{ $seller->user?->name ?? 'N/A' }}</p>
                <p>Email: {{ $seller->user?->email ?? 'N/A' }}</p>
                <p>Phone: {{ $seller->phone ?? 'N/A' }}</p>
                <p>Description: {{ $seller->description ?? 'N/A' }}</p>
                <form action="{{ route('admin.sellers.updateStatus', $seller->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <button type="submit" name="approval_status" value="approved">
                    Approve
                    </button>

                    <button type="submit" name="approval_status" value="rejected">
                    Reject
                    </button>
                </form>
                
                    <p>Approval Status: {{ ucfirst($seller->approval_status) }}</p>
                    </div>

                    <hr>

        @endforeach

    @else
        <p>No sellers found.</p>
    @endif

    {{ $sellers->links() }}

@endsection