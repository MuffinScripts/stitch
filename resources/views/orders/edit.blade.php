@include('partial.header')

<div class="content-page">
    <div class="container-fluid">
        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <div class="header-title">
                            <h4 class="card-title">Edit Form</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        {{-- Step 1: Check phone number for autofill --}}
                        <!-- <form action="{{ route('orders.fetchCustomer') }}" method="POST" class="mb-4">
              @csrf
              <div class="form-group">
                <label for="phone_check">Enter Phone Number to Autofill:</label>
                <input type="text" id="phone_check" name="customer_phone" class="form-control" required value="{{ old('customer_phone') }}">
              </div>
              <button type="submit" class="btn btn-primary">Check Customer</button>
            </form> -->

                        @if(!empty($not_found))
                        <div class="alert alert-warning">
                            No previous record found for this phone number.
                        </div>
                        @endif

                        {{-- Step 2: Order creation form --}}
                        <form action="{{ route('orders.editUpdate', $order->id) }}" method="POST">
                            @csrf
                            @method('PUT')



                            <div class="row">


                                <div class="form-group col-md-3">
                                    <label for="customer_name">Customer Name:</label>
                                    <input type="text" id="customer_name" name="customer_name" class="form-control"
                                        value="{{ old('customer_name', $order->customer_name) }}" required>


                                </div>
                                <div class="form-group col-md-2">
                                    <label for="customer_phone">Mobile Number:</label>
                                    <input type="text" id="customer_phone" name="customer_phone" class="form-control"
                                    value="{{ old('customer_phone', $order->customer_phone) }}"   required>
                                </div>

                                <div class="form-group col-md-2">
                                    <label for="serial_number">Serial Number:</label>
                                    <input type="text" id="serial_number" name="serial_number" class="form-control"   value="{{ old('serial_number', $order->serial_number) }}"
                                        required>
                                </div>

                                <div class="form-group col-md-2">
                                    <label for="date">Date:</label>
                                    <input type="date" id="date" name="date" class="form-control"   value="{{ old('date', $order->date) }}" required >
                                </div>

                                <div class="form-group col-md-2">
                                    <label for="quantity">Quantity</label>
                                    <input type="number" name="quantity" id="quantity" class="form-control"   value="{{ old('quantity', $order->quantity) }}">
                                </div>

                                <div class="form-group col-md-2">
                                    <label for="shirt_length">Shirt Length</label>
                                    <input type="number" step="0.01" name="shirt_length" id="shirt_length"  value="{{ old('shirt_length', $order->shirt_length) }}"
                                        class="form-control">
                                </div>

                                <div class="form-group col-md-2">
                                    <label for="sleeves">Sleeves</label>
                                    <input type="number" step="0.01" name="sleeves" id="sleeves" class="form-control"   value="{{ old('sleeves', $order->sleeves) }}">
                                </div>

                                <div class="form-group col-md-2">
                                    <label for="shoulder">Shoulder</label>
                                    <input type="number" step="0.01" name="shoulder" id="shoulder" class="form-control"   value="{{ old('shoulder', $order->shoulder) }}">
                                </div>

                                <!-- Measurement Section -->
                                <div class="form-group col-md-2">
                                    <label for="kolar_measurement">Kolar </label>
                                    <input type="number" step="0.01" name="kolar_measurement" id="kolar_measurement"   value="{{ old('kolar_measurement', $order->kolar_measurement) }}"
                                        class="form-control">
                                </div>

                                <div class="form-group col-md-2">
                                    <label for="sherwani_num">Sherwani</label>
                                    <input type="number" step="0.01" name="sherwani_number" id="sherwani_number"  value="{{ old('sherwani_number', $order->sherwani_number) }}"
                                        class="form-control">
                                </div>

                                <div class="form-group col-md-2">
                                    <label for="chest">Chest</label>
                                    <input type="number" step="0.01" name="chest" id="chest" class="form-control"  value="{{ old('chest', $order->chest) }}">
                                </div>

                                <div class="form-group col-md-2">
                                    <label for="upar_lossing">Upper Lossing</label>
                                    <input type="number" step="0.01" name="upar_lossing" id="upar_lossing"  value="{{ old('upar_lossing', $order->upar_lossing) }}"
                                        class="form-control">
                                </div>

                                <div class="form-group col-md-2">
                                    <label for="lower_lossing">Lower Lossing</label>
                                    <input type="number" step="0.01" name="lower_lossing" id="lower_lossing"  value="{{ old('lower_lossing', $order->lower_lossing) }}"
                                        class="form-control">
                                </div>

                                <div class="form-group col-md-2">
                                    <label for="shalwar_length">Shalwar Length</label>
                                    <input type="number" step="0.01" name="shalwar_length" id="shalwar_length"  value="{{ old('shalwar_length', $order->shalwar_length) }}"
                                        class="form-control">
                                </div>

                                <div class="form-group col-md-2">
                                    <label for="bottom">Bottom</label>
                                    <input type="number" step="0.01" name="bottom" id="bottom" class="form-control"  value="{{ old('bottom', $order->bottom) }}"> 
                                </div>

                                <div class="form-group col-md-2">
                                    <label for="pocket_pajama_length">Pocket Pajama Length</label>
                                    <input type="number" step="0.01" name="pocket_pajama_length"   value="{{ old('pocket_pajama_length', $order->pocket_pajama_length) }}"
                                        id="pocket_pajama_length" class="form-control">
                                </div>

                                <div class="form-group col-md-2">
                                    <label for="normal_pajama_length">Normal Pajama Length</label>
                                    <input type="number" step="0.01" name="normal_pajama_length"   value="{{ old('normal_pajama_length', $order->normal_pajama_length) }}"
                                        id="normal_pajama_length" class="form-control">

                                </div>



                                <div class="form-group col-md-12">
                                    <hr>
                                    <h4>Cutting Requirements</h4>

                                    <div class="row mt-3">

                               
                               
                               
                               
                                        <div class="col-md-3">
                                            <label for="round_daman">Round Daman</label>
                                            <input type="text" name="round_daman" id="round_daman" class="form-control"  value="{{ old('round_daman', $order->round_daman) }}">
                                        </div>
                                        <div class="col-md-3">
                                            <label for="square_daman">Square Daman</label>
                                            <input type="text" name="square_daman" id="square_daman" value="{{ old('square_daman', $order->square_daman) }}"
                                                class="form-control">
                                        </div>
                                        <div class="col-md-3">
                                            <label for="caff_sleeves">Caff Sleeves</label>
                                            <input type="text" name="caff_sleeves" id="caff_sleeves" value="{{ old('caff_sleeves', $order->caff_sleeves) }}"
                                                class="form-control">
                                        </div>
                                        <div class="col-md-3">
                                            <label for="round_sleeves">Round Sleeves</label>
                                            <input type="text" name="round_sleeves_cutting" id="round_sleeves_cutting" value="{{ old('round_sleeves_cutting', $order->round_sleeves_cutting) }}"
                                                class="form-control">
                                        </div>
                                        <div class="col-md-3">
                                            <label for="shalwar_lossing">Shalwar Lossing (Gheer)</label>
                                            <input type="text" name="shalwar_lossing" id="shalwar_lossing" value="{{ old('shalwar_lossing', $order->shalwar_lossing) }}"
                                                class="form-control">
                                        </div>
                                        <div class="col-md-3">
                                            <label for="pocket_pajama">Pocket Pajama</label>
                                            <input type="text" name="pocket_pajama" id="pocket_pajama" value="{{ old('pocket_pajama', $order->pocket_pajama) }}"
                                                class="form-control">
                                        </div>
                                        <div class="col-md-3">
                                            <label for="normal_pajama">Normal Pajama</label>
                                            <input type="text" name="normal_pajama" id="normal_pajama" value="{{ old('normal_pajama', $order->normal_pajama) }}"
                                                class="form-control">
                                        </div>
                                        <div class="col-md-3">
                                            <label for="shoulder_down">Shoulder Down</label>
                                            <input type="text" name="shoulder_down" id="shoulder_down" value="{{ old('shoulder_down', $order->shoulder_down) }}"
                                                class="form-control">
                                        </div>
                                        <div class="col-md-3">
                                            <label for="arm_hole">Arm Hole</label>
                                            <input type="text" name="arm_hole" id="arm_hole" class="form-control"  value="{{ old('arm_hole', $order->arm_hole) }}">
                                        </div>
                                        <div class="col-md-3">
                                            <label for="sleeves_lossing">Sleeves Lossing</label>
                                            <input type="text" name="sleeves_lossing" id="sleeves_lossing" value="{{ old('sleeves_lossing', $order->sleeves_lossing) }}"
                                                class="form-control">
                                        </div>
                                        <div class="col-md-3">
                                            <label for="asan_length">Asan Length</label>
                                            <input type="text" name="asan_length" id="asan_length" class="form-control"  value="{{ old('asan_length', $order->asan_length) }}">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="free-tex-cutting ">Free Text</label>
                                            <input type="text" name="free_tex_cutting" id="free_tex_cutting"  value="{{ old('free_tex_cutting', $order->free_tex_cutting) }}"
                                                class="form-control">
                                        </div>
                               
                                    </div>
                                   
                                   
                                        <hr>
                                        <h4>Stitching Requirements</h4>

                                        
                                    <div class="row mt-3">


                                    <div class="col-md-3">
                                            <label for="front_pocket">Front Pocket</label>
                                            <input type="text" name="front_pocket" id="front_pocket"   value="{{ old('front_pocket', $order->front_pocket) }}"
                                                class="form-control">
                                        </div>
                                        <div class="col-md-3">
                                            <label for="side_pockets">Side Pockets</label>
                                            <input type="text" name="side_pockets" id="side_pockets"   value="{{ old('side_pockets', $order->side_pockets) }}"
                                                class="form-control">
                                        </div>
                                        <div class="col-md-3">
                                            <label for="trouser_zip">Shalwar Zip</label>
                                            <input type="text" name="trouser_zip" id="trouser_zip" class="form-control"   value="{{ old('trouser_zip', $order->trouser_zip) }}">
                                        </div>
                                        <div class="col-md-3">
                                            <label for="trouserside_pockets">Shalwar Side Pockets</label>
                                            <input type="text" name="trouserside_pockets" id="trouserside_pockets"   value="{{ old('trouserside_pockets', $order->trouserside_pockets) }}"
                                                class="form-control">
                                        </div>

                                        <div class="col-md-3">
                                            <label for="single_caff">Single Caff</label>
                                            <input type="text" name="single_caff" id="single_caff" class="form-control"   value="{{ old('single_caff', $order->single_caff) }}">
                                        </div>
                                        <div class="col-md-3">
                                            <label for="double_caff">Double Caff</label>
                                            <input type="text" name="double_caff" id="double_caff" class="form-control"   value="{{ old('double_caff', $order->double_caff) }}">
                                        </div>
                                        <!-- Stitching Section -->
                                        <div class="col-md-3">
                                            <label for="kolar_style">Kolar (Style)</label>
                                            <input type="text" name="kolar_style" id="kolar_style" class="form-control"   value="{{ old('kolar_style', $order->kolar_style) }}">
                                        </div>
                                        <div class="col-md-3">
                                            <label for="sherwani_text">Sherwani Style</label>
                                            <input type="text" name="sherwani_text" id="sherwani_text"   value="{{ old('sherwani_text', $order->sherwani_text) }}"
                                                class="form-control">
                                        </div>

                                        <div class="col-md-3">
                                            <label for="full_sherwani">Full Sherwani</label>
                                            <input type="text" name="full_sherwani" id="full_sherwani"  value="{{ old('full_sherwani', $order->full_sherwani) }}"
                                                class="form-control">
                                        </div>
                                        <div class="col-md-3">
                                            <label for="front_pati_length">Front Pati Length</label>
                                            <input type="text" name="front_pati_length" id="front_pati_length"   value="{{ old('front_pati_length', $order->front_pati_length) }}"
                                                class="form-control">
                                        </div>
                                        <div class="col-md-3">
                                            <label for="front_pati_button">Front Pati Button</label>
                                            <input type="text" name="front_pati_button" id="front_pati_button"   value="{{ old('front_pati_button', $order->front_pati_button) }}"
                                                class="form-control">
                                        </div>
                                        <div class="col-md-3">
                                            <label for="button_choice">Button Choice</label>
                                            <input type="text" name="button_choice" id="button_choice"   value="{{ old('button_choice', $order->button_choice) }}"
                                                class="form-control">
                                        </div>

                                        <div class="col-md-3">
                                            <label for="round_sleeves">Round Sleeves</label>
                                            <input type="text" name="round_sleeves" id="round_sleeves"  value="{{ old('round_sleeves', $order->round_sleeves) }}"
                                                class="form-control">
                                        </div>
                                        <div class="col-md-3">
                                            <label for="chak_pati_button">Chak Pati Button</label>
                                            <input type="text" name="chak_pati_button" id="chak_pati_button"  value="{{ old('chak_pati_button', $order->chak_pati_button) }}"
                                                class="form-control">
                                        </div>
                                        <div class="col-md-3">
                                            <label for="single_stitch">Single Stitch</label>
                                            <input type="text" name="single_stitch" id="single_stitch"  value="{{ old('single_stitch', $order->single_stitch) }}"
                                                class="form-control">
                                        </div>
                                        <div class="col-md-3">
                                            <label for="hidden_stitch">Hidden Stitch</label>
                                            <input type="text" name="hidden_stitch" id="hidden_stitch"  value="{{ old('hidden_stitch', $order->hidden_stitch) }}"
                                                class="form-control">
                                        </div>

                                        <div class="col-md-3">
                                            <label for="full_hidden_stitch">Full Hidden Stitch</label>
                                            <input type="text" name="full_hidden_stitch" id="full_hidden_stitch"  value="{{ old('full_hidden_stitch', $order->full_hidden_stitch) }}"
                                                class="form-control">
                                        </div>
                                        <div class="col-md-3">
                                            <label for="shining_stitch">Shining Stitch</label>
                                            <input type="text" name="shining_stitch" id="shining_stitch"  value="{{ old('shining_stitch', $order->shining_stitch) }}"
                                                class="form-control">
                                        </div>
                                        <div class="col-md-3">
                                            <label for="double_stitch">Double Stitch</label>
                                            <input type="text" name="double_stitch" id="double_stitch"  value="{{ old('double_stitch', $order->double_stitch) }}"
                                                class="form-control">
                                        </div>
                                        <div class="col-md-3">
                                            <label for="bottom_embroidery">Bottom Embroidery</label>
                                            <input type="text" name="bottom_embroidery" id="bottom_embroidery" value="{{ old('bottom_embroidery', $order->bottom_embroidery) }}"
                                                class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="free-tex-sitching ">Free Text</label>
                                            <input type="text" name="free_tex_stitching" id="free_tex_stitching" value="{{ old('free_tex_stitching', $order->free_tex_stitching) }}" 
                                                class="form-control">
                                        </div>



                                    
                                      <div class="col-md-3">
    <label for="total_amount">Total Amount:</label>
    <input type="number" name="total_amount" id="total_amount"
        class="form-control" readonly
        value="{{ old('total_amount', $order->total_amount) }}">
</div>

<div class="col-md-3">
    <label for="received_amount">Received Amount:</label>
    <input type="number" name="received_amount" id="received_amount"
        class="form-control" readonly
        value="{{ old('received_amount', $order->received_amount) }}">
</div>

<div class="col-md-3">
    <label for="balance_amount">Balance Amount:</label>
   <input type="number" id="balance_amount" class="form-control" readonly
       value="{{ old('balance_amount', $order->balance_amount) }}">

</div>

<div class="col-md-3">
    <label for="makhrooz_amount">Previous Amount:</label>
    <input type="number" id="makhrooz_amount"
        class="form-control" readonly
        value="{{ abs(($order->total_amount - $order->received_amount) - $order->balance_amount) }}">
</div>

                                    </div>
                                    <br>
                                    <div class="col-md-12">

                                        <button type="submit" class=" col-md-12 btn btn-success">Save Order</button>
                                    </div>
                                </div>

                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


<script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const totalInput = document.querySelector('#total_amount');
    const receivedInput = document.querySelector('#received_amount');
    const balanceInput = document.querySelector('#balance_amount');

    function toNumber(value) {
        const num = parseFloat(value);
        return isNaN(num) ? 0 : num;
    }

    function updateBalance() {
        const total = toNumber(totalInput.value);
        const received = toNumber(receivedInput.value);
        balanceInput.value = (total - received).toFixed(2); // dynamically recalc balance
    }

    totalInput.addEventListener('input', updateBalance);
    receivedInput.addEventListener('input', updateBalance);
});
</script>


</script>



@include('partial.footer')