
<div class="container">
    <h2>Order Details</h2>

    <div class="card p-4">
        <h4>Customer Info</h4>
        <p><strong>Name:</strong> {{ $order->customer_name }}</p>
        <p><strong>Phone:</strong> {{ $order->customer_phone }}</p>
        <p><strong>Status:</strong> {{ ucfirst($order->status) }}</p>
        <p><strong>Quantity:</strong> {{ $order->quantity ?? '-' }}</p>

        <hr>

        <h4>Measurements</h4>
        <ul>
            <li><strong>Lambai:</strong> {{ $order->lambai }}</li>
            <li><strong>Baazu:</strong> {{ $order->baazu }}</li>
            <li><strong>Teera:</strong> {{ $order->teera }}</li>
            <li><strong>Collar:</strong> {{ $order->collar }}</li>
            <li><strong>Sherwani:</strong> {{ $order->sherwani }}</li>
            <li><strong>Chorai:</strong> {{ $order->chorai }}</li>
            <li><strong>Lambai Shalwar:</strong> {{ $order->lambai_shalwar }}</li>
            <li><strong>Paincha:</strong> {{ $order->paincha }}</li>
        </ul>

        <hr>

        <h4>Selected Styles</h4>
        @php
            $styles = [
                'aik_samny' => 'Aik Samny',
                'chakor_daman' => 'Chakor Daman',
                'do_side' => 'Do Side',
                'gol_daman' => 'Gol Daman',
                'collar_detailed' => 'Collar Detailed',
                'single_silai' => 'Single Silai',
                'half_sherwani' => 'Half Sherwani',
                'ghum_silai' => 'Ghum Silai',
                'full_sherwani' => 'Full Sherwani',
                'chamak_silai' => 'Chamak Silai',
                'gol_bazo_bukram' => 'Gol Bazo Bukram',
                'shalwar_zip' => 'Shalwar Zip',
                'kaf' => 'Kaf',
                'paincha_karahi' => 'Paincha Karahi',
                'double_kaf' => 'Double Kaf',
                'simple_pajama' => 'Simple Pajama',
                'chak_pati_button' => 'Chak Pati Button',
                'pocket_pajama' => 'Pocket Pajama',
            ];
        @endphp

        <ul>
            @foreach($styles as $key => $label)
                @if($order->$key)
                    <li>{{ $label }}
                        @php $size = $order->{$key . '_size'}; @endphp
                        @if($size)
                            - <strong>{{ $size }}</strong>
                        @endif
                    </li>
                @endif
            @endforeach
        </ul>

        <hr>

        <h4>Total Amount</h4>
        <p><strong>Rs:</strong> {{ $order->total_amount }}</p>

        <a href="{{ route('orders.index') }}" class="btn btn-secondary mt-3">Back to Orders</a>
    </div>
</div>