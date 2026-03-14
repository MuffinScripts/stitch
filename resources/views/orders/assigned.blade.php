<div class="container">
    <h2>Assigned Labor Orders</h2>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Phone</th>
                <th>Labor Name</th>
                <th>Labor Cost</th>
                <th>Total  Amount</th>

                <th>Status</th>

                {{-- Measurements --}}
                <th>Lambai</th>
                <th>Baazu</th>
                <th>Teera</th>
                <th>Collar</th>
                <th>Sherwani</th>
                <th>Chorai</th>
                <th>Lambai Shalwar</th>
                <th>Paincha</th>

                {{-- Stitching Options --}}
                <th>Aik Samny</th>
                <th>Chakor Daman</th>
                <th>Do Side</th>
                <th>Gol Daman</th>
                <th>Collar Detailed</th>
                <th>Single Silai</th>
                <th>Half Sherwani</th>
                <th>Ghum Silai</th>
                <th>Full Sherwani</th>
                <th>Chamak Silai</th>
                <th>Gol Bazo Bukram</th>
                <th>Shalwar Zip</th>
                <th>Kaf</th>
                <th>Paincha Karahi</th>
                <th>Double Kaf</th>
                <th>Simple Pajama</th>
                <th>Chak Pati Button</th>
                <th>Pocket Pajama</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
            <tr>
                <td>{{ $order->id }}</td>
                <td>{{ $order->customer_name }}</td>
                <td>{{ $order->customer_phone }}</td>
                <td>{{ $order->labor->name ?? 'N/A' }}</td>
                <td>{{ $order->labor_cost ?? '-' }}</td>
                <td>{{ $order->total_amount ?? '-' }}</td>

                <td>{{ ucfirst($order->status) }}</td>

                {{-- Measurements --}}
                <td>{{ $order->lambai }}</td>
                <td>{{ $order->baazu }}</td>
                <td>{{ $order->teera }}</td>
                <td>{{ $order->collar }}</td>
                <td>{{ $order->sherwani }}</td>
                <td>{{ $order->chorai }}</td>
                <td>{{ $order->lambai_shalwar }}</td>
                <td>{{ $order->paincha }}</td>

                {{-- Stitching Options --}}
                <td>{{ $order->aik_samny ? '✔️' : '❌' }}</td>
                <td>{{ $order->chakor_daman ? '✔️' : '❌' }}</td>
                <td>{{ $order->do_side ? '✔️' : '❌' }}</td>
                <td>{{ $order->gol_daman ? '✔️' : '❌' }}</td>
                <td>{{ $order->collar_detailed ? '✔️' : '❌' }}</td>
                <td>{{ $order->single_silai ? '✔️' : '❌' }}</td>
                <td>{{ $order->half_sherwani ? '✔️' : '❌' }}</td>
                <td>{{ $order->ghum_silai ? '✔️' : '❌' }}</td>
                <td>{{ $order->full_sherwani ? '✔️' : '❌' }}</td>
                <td>{{ $order->chamak_silai ? '✔️' : '❌' }}</td>
                <td>{{ $order->gol_bazo_bukram ? '✔️' : '❌' }}</td>
                <td>{{ $order->shalwar_zip ? '✔️' : '❌' }}</td>
                <td>{{ $order->kaf ? '✔️' : '❌' }}</td>
                <td>{{ $order->paincha_karahi ? '✔️' : '❌' }}</td>
                <td>{{ $order->double_kaf ? '✔️' : '❌' }}</td>
                <td>{{ $order->simple_pajama ? '✔️' : '❌' }}</td>
                <td>{{ $order->chak_pati_button ? '✔️' : '❌' }}</td>
                <td>{{ $order->pocket_pajama ? '✔️' : '❌' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
