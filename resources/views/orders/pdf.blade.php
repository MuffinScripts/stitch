<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Order #{{ $order->serial_number ?? $order->id }}</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 12px; line-height: 1.5; margin: 20px; }
        .logo-container { text-align: center; margin-bottom: 10px; }
        .logo { width: 120px; }
        h2 { text-align: center; margin: 8px 0 12px; border-bottom: 1px solid #000; padding-bottom: 6px; }

        .section { margin-bottom: 18px; }
        .heading { font-size: 14px; margin: 15px 0 6px; border-bottom: 1px dashed #333; font-weight: bold; }

        /* PDF-safe table layout: 2 fields per row (label/value + label/value) */
        table.kv { width: 100%; border-collapse: collapse; }
        table.kv td { padding: 5px 5px; vertical-align: top; }
        td.kv-label { font-weight: bold; width: 30%; }
        td.kv-value { width: 35%; }

        /* fallback if a row has only one field, the last two tds stay empty but keep the row width */
        .muted { color: #666; }
    </style>
</head>
<body>

    <!-- Logo + Title -->
    <div class="logo-container">
        <img src="{{ public_path('assets/images/logo/sidelogo.jpg') }}" class="logo" alt="Company Logo">
    </div>
    <h2>Order Details - #{{ $order->serial_number ?? $order->id }}</h2>

    @php
        // Helper: treat null/'' as empty, but keep numeric 0
        $isFilled = function($v) {
            return !(is_null($v) || $v === '');
        };

        // Helper: filter & chunk into rows of 2 fields (=> 4 tds per table row)
        $makeRows = function(array $pairs) use ($isFilled) {
            $filtered = [];
            foreach ($pairs as $label => $value) {
                if ($isFilled($value)) $filtered[$label] = $value;
            }
            // Make rows of 2 key=>value items
            return array_chunk($filtered, 2, true);
        };
    @endphp

    <!-- Basic Info (packed into 2 fields per row) -->
    <div class="section">
        @php
            $basicInfo = [
                'Name'   => $order->customer_name,
                'Phone'           => $order->customer_phone,
                'Serial No'   => $order->serial_number,
                'Date'            => $order->date,
                'Qty'        => $order->quantity,
                'Branch ID'       => $order->branch_id,
                'Order Amount'    => $order->total_amount,
                    'Received Amount'=> number_format($order->received_amount ?? 0, 2),
                    'Total Amount'=> number_format($order->balance_amount ?? 0, 2)
                
            ];
            $rows = $makeRows($basicInfo);
        @endphp
        <table class="kv">
            @foreach($rows as $row)
                <tr>
                    @php $i = 0; @endphp
                    @foreach($row as $label => $value)
                        <td class="kv-label">{{ $label }}:</td>
                        <td class="kv-value">{{ $value }}</td>
                        @php $i++; @endphp
                    @endforeach
                    @if($i === 1)
                        <!-- pad the row if only one field -->
                        <td class="kv-label"></td><td class="kv-value"></td>
                    @endif
                </tr>
            @endforeach
        </table>
    </div>

    <!-- Measurements -->
    <div class="section">
        <div class="heading">Cutting Requirements</div>
        @php
            $measurements = [
                'Shirt Length'          => $order->shirt_length,
                'Sleeves'               => $order->sleeves,
                'Shoulder'              => $order->shoulder,
                'Kolar Measurement'     => $order->kolar_measurement,
                'Sherwani'              => $order->sherwani_number,
                'Chest'                 => $order->chest,
                'Upar Lossing'          => $order->upar_lossing,
                'Lower Lossing'         => $order->lower_lossing,
                'Shalwar Length'        => $order->shalwar_length,
                'Bottom'                => $order->bottom,
                'Pocket Pajama Length'  => $order->pocket_pajama_length,
                'Normal Pajama Length'  => $order->normal_pajama_length,
                'Round Daman'           => $order->round_daman,
                'Square Daman'          => $order->square_daman,
                'Caff Sleeves'          => $order->caff_sleeves,
                'Round Sleeves Cutting' => $order->round_sleeves_cutting,
                'Shalwar Lossing'       => $order->shalwar_lossing,
                'Pocket Pajama'         => $order->pocket_pajama,
                'Normal Pajama'         => $order->normal_pajama,
                'Shoulder Down'         => $order->shoulder_down,
                'Arm Hole'              => $order->arm_hole,
                'Sleeves Lossing'       => $order->sleeves_lossing,
                'Asan Length'           => $order->asan_length,
                'Free Tex Cutting'      => $order->free_tex_cutting,

            ];
            $rows = $makeRows($measurements);
        @endphp
        <table class="kv">
            @foreach($rows as $row)
                <tr>
                    @php $i = 0; @endphp
                    @foreach($row as $label => $value)
                        <td class="kv-label">{{ $label }}:</td>
                        <td class="kv-value">{{ $value }}</td>
                        @php $i++; @endphp
                    @endforeach
                    @if($i === 1)
                        <td class="kv-label"></td><td class="kv-value"></td>
                    @endif
                </tr>
            @endforeach
        </table>
    </div>

    <!-- Tailoring Options -->
    <div class="section">
        <div class="heading">🧵 Stitching Requirements</div>
        @php
            $tailoring = [
                'Front Pocket'          => $order->front_pocket,
                'Side Pockets'          => $order->side_pockets,
                'Trouser Zip'           => $order->trouser_zip,
                'Trouser Side Pockets'  => $order->trouserside_pockets,
                'Single Caff'           => $order->single_caff,
                'Double Caff'           => $order->double_caff,
                'Kolar Style'           => $order->kolar_style,
                'Sherwani'           => $order->sherwani_text,
                'Full Sherwani'         => $order->full_sherwani,
                'Front Pati Length'     => $order->front_pati_length,
                'Front Pati Button'     => $order->front_pati_button,
                'Button Choice'         => $order->button_choice,
                'Round Sleeves'         => $order->round_sleeves,
                'Chak Pati Button'      => $order->chak_pati_button,
                'Single Stitch'         => $order->single_stitch,
                'Hidden Stitch'         => $order->hidden_stitch,
                'Full Hidden Stitch'    => $order->full_hidden_stitch,
                'Shining Stitch'        => $order->shining_stitch,
                'Double Stitch'         => $order->double_stitch,
                'Bottom Embroidery'     => $order->bottom_embroidery,
                'Free Tex Stitching'    => $order->free_tex_stitching,
              
              
            ];
            $rows = $makeRows($tailoring);
        @endphp
        <table class="kv">
            @foreach($rows as $row)
                <tr>
                    @php $i = 0; @endphp
                    @foreach($row as $label => $value)
                        <td class="kv-label">{{ $label }}:</td>
                        <td class="kv-value">{{ $value }}</td>
                        @php $i++; @endphp
                    @endforeach
                    @if($i === 1)
                        <td class="kv-label"></td><td class="kv-value"></td>
                    @endif
                </tr>
            @endforeach
        </table>
    </div>

</body>
</html>
