{{-- Update Order Status --}}
<form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST">

    @csrf
    @method('PUT')

    <label>Update Status:</label>

    <select name="status">
        <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>
            Pending
        </option>

        <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>
            Processing
        </option>

        <option value="shipped" {{ $order->status === 'shipped' ? 'selected' : '' }}>
            Shipped
        </option>

        <option value="delivered" {{ $order->status === 'delivered' ? 'selected' : '' }}>
            Delivered
        </option>
    </select>

    <button type="submit">Update Status</button>

</form>