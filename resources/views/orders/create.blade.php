@include('partial.header')

<div class="content-page">
    <div class="container-fluid">
        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <div class="header-title">
                            <h4 class="card-title">Create New Order</h4>
                        </div>
                    </div>
                    <div class="card-body">

                        @if(!empty($not_found))
                        <div class="alert alert-warning">
                            No previous record found for this phone number.
                        </div>
                        @endif

                        {{-- Step 2: Order creation form --}}
                        <form action="{{ route('orders.store') }}" method="POST">
                            @csrf


                            <div class="row">
                                <div class="form-group col-md-3">
                                    <label for="customer_name">Customer Name:</label>
                                    <select id="customer_name" name="customer_name" class="form-control">
                                        <option value="">-- Select or Type Name --</option>
                                    </select>

                                </div>

                                <div class="form-group col-md-2">
                                    <label for="customer_phone">Mobile Number:</label>
                                    <input type="text" id="customer_phone" name="customer_phone" class="form-control"
                                        required>
                                </div>

                                <div class="form-group col-md-2">
                                    <label for="serial_number">Serial Number:</label>
                                    <input type="text" id="serial_number" name="serial_number" class="form-control"
                                        required>
                                </div>

                                <div class="form-group col-md-2">
                                    <label for="date">Date:</label>
                                    <input type="date" id="date" name="date" class="form-control" required>
                                </div>

                                <div class="form-group col-md-2">
                                    <label for="quantity">Quantity</label>
                                    <input type="number" name="quantity" id="quantity" class="form-control">
                                </div>

                                <div class="form-group col-md-2">
                                    <label for="shirt_length">Shirt Length</label>
                                    <input type="number" step="0.01" name="shirt_length" id="shirt_length"
                                        class="form-control">
                                </div>

                                <div class="form-group col-md-2">
                                    <label for="sleeves">Sleeves</label>
                                    <input type="number" step="0.01" name="sleeves" id="sleeves" class="form-control">
                                </div>

                                <div class="form-group col-md-2">
                                    <label for="shoulder">Shoulder</label>
                                    <input type="number" step="0.01" name="shoulder" id="shoulder" class="form-control">
                                </div>

                                <!-- Measurement Section -->
                                <div class="form-group col-md-2">
                                    <label for="kolar_measurement">Kolar</label>
                                    <input type="number" step="0.01" name="kolar_measurement" id="kolar_measurement"
                                        class="form-control">
                                </div>

                                <div class="form-group col-md-2">
                                    <label for="sherwani_number">Sherwani</label>
                                    <input type="number" step="0.01" name="sherwani_number" id="sherwani_number"
                                        class="form-control">
                                </div>

                                <div class="form-group col-md-2">
                                    <label for="chest">Chest</label>
                                    <input type="number" step="0.01" name="chest" id="chest" class="form-control">
                                </div>

                                <div class="form-group col-md-2">
                                    <label for="upar_lossing">Upper Lossing</label>
                                    <input type="number" step="0.01" name="upar_lossing" id="upar_lossing"
                                        class="form-control">
                                </div>

                                <div class="form-group col-md-2">
                                    <label for="lower_lossing">Lower Lossing</label>
                                    <input type="number" step="0.01" name="lower_lossing" id="lower_lossing"
                                        class="form-control">
                                </div>

                                <div class="form-group col-md-2">
                                    <label for="shalwar_length">Shalwar Length</label>
                                    <input type="number" step="0.01" name="shalwar_length" id="shalwar_length"
                                        class="form-control">
                                </div>

                                <div class="form-group col-md-2">
                                    <label for="bottom">Bottom</label>
                                    <input type="number" step="0.01" name="bottom" id="bottom" class="form-control">
                                </div>

                                <div class="form-group col-md-2">
                                    <label for="pocket_pajama_length">Pocket Pajama Length</label>
                                    <input type="number" step="0.01" name="pocket_pajama_length"
                                        id="pocket_pajama_length" class="form-control">
                                </div>

                                <div class="form-group col-md-2">
                                    <label for="normal_pajama_length">Normal Pajama Length</label>
                                    <input type="number" step="0.01" name="normal_pajama_length"
                                        id="normal_pajama_length" class="form-control">

                                </div>


                                <div class="form-group col-md-12">
                                    <hr>

                                



                                    <h4>Cutting Requirements</h4>
                                    <div class="row mt-3">
                                        <div class="col-md-3">
                                            <label for="round_daman">Round Daman</label>
                                            <input type="text" name="round_daman" id="round_daman" class="form-control">
                                        </div>
                                        <div class="col-md-3">
                                            <label for="square_daman">Square Daman</label>
                                            <input type="text" name="square_daman" id="square_daman"
                                                class="form-control">
                                        </div>
                                        <div class="col-md-3">
                                            <label for="caff_sleeves">Caff Sleeves</label>
                                            <input type="text" name="caff_sleeves" id="caff_sleeves"
                                                class="form-control">
                                        </div>
                                        <div class="col-md-3">
                                            <label for="round_sleeves">Round Sleeves</label>
                                            <input type="text" name="round_sleeves_cutting" id="round_sleeves_cutting"
                                                class="form-control">
                                        </div>
                                        <div class="col-md-3">
                                            <label for="shalwar_lossing">Shalwar Lossing (Gheer)</label>
                                            <input type="text" name="shalwar_lossing" id="shalwar_lossing"
                                                class="form-control">
                                        </div>
                                        <div class="col-md-3">
                                            <label for="pocket_pajama">Pocket Pajama</label>
                                            <input type="text" name="pocket_pajama" id="pocket_pajama"
                                                class="form-control">
                                        </div>
                                        <div class="col-md-3">
                                            <label for="normal_pajama">Normal Pajama</label>
                                            <input type="text" name="normal_pajama" id="normal_pajama"
                                                class="form-control">
                                        </div>
                                        <div class="col-md-3">
                                            <label for="shoulder_down">Shoulder Down</label>
                                            <input type="text" name="shoulder_down" id="shoulder_down"
                                                class="form-control">
                                        </div>
                                        <div class="col-md-3">
                                            <label for="arm_hole">Arm Hole</label>
                                            <input type="text" name="arm_hole" id="arm_hole" class="form-control">
                                        </div>
                                        <div class="col-md-3">
                                            <label for="sleeves_lossing">Sleeves Lossing</label>
                                            <input type="text" name="sleeves_lossing" id="sleeves_lossing"
                                                class="form-control">
                                        </div>
                                        <div class="col-md-3">
                                            <label for="asan_length">Asan Length</label>
                                            <input type="text" name="asan_length" id="asan_length" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="free-tex-cutting ">Free Text</label>
                                            <input type="text" name="free_tex_cutting" id="free_tex_cutting"
                                                class="form-control">
                                        </div>



                                    </div>
                                    <hr>

                                    <h4>Stitching Requirements</h4>

<div class="row mt-3">
    <div class="col-md-3">
        <label for="front_pocket">Front Pocket</label>
        <input type="text" name="front_pocket" id="front_pocket"
            class="form-control">
    </div>
    <div class="col-md-3">
        <label for="side_pockets">Side Pockets</label>
        <input type="text" name="side_pockets" id="side_pockets"
            class="form-control">
    </div>
    <div class="col-md-3">
        <label for="trouser_zip">Shalwar Zip</label>
        <input type="text" name="trouser_zip" id="trouser_zip" class="form-control">
    </div>
    <div class="col-md-3">
        <label for="trouserside_pockets">Shalwar Side Pockets</label>
        <input type="text" name="trouserside_pockets" id="trouserside_pockets"
            class="form-control">
    </div>

    <div class="col-md-3">
        <label for="single_caff">Single Caff</label>
        <input type="text" name="single_caff" id="single_caff" class="form-control">
    </div>
    <div class="col-md-3">
        <label for="double_caff">Double Caff</label>
        <input type="text" name="double_caff" id="double_caff" class="form-control">
    </div>
    <!-- Stitching Section -->
    <div class="col-md-3">
        <label for="kolar_style">Kolar (Style)</label>
        <input type="text" name="kolar_style" id="kolar_style" class="form-control">
    </div>
    <div class="col-md-3">
        <label for="sherwani_text">Sherwani Style</label>
        <input type="text" name="sherwani_text" id="sherwani_text"
            class="form-control">
    </div>

    <div class="col-md-3">
        <label for="full_sherwani">Full Sherwani</label>
        <input type="text" name="full_sherwani" id="full_sherwani"
            class="form-control">
    </div>
    <div class="col-md-3">
        <label for="front_pati_length">Front Pati Length</label>
        <input type="text" name="front_pati_length" id="front_pati_length"
            class="form-control">
    </div>
    <div class="col-md-3">
        <label for="front_pati_button">Front Pati Button</label>
        <input type="text" name="front_pati_button" id="front_pati_button"
            class="form-control">
    </div>
    <div class="col-md-3">
        <label for="button_choice">Button Choice</label>
        <input type="text" name="button_choice" id="button_choice"
            class="form-control">
    </div>

    <div class="col-md-3">
        <label for="round_sleeves">Round Sleeves</label>
        <input type="text" name="round_sleeves" id="round_sleeves"
            class="form-control">
    </div>
    <div class="col-md-3">
        <label for="chak_pati_button">Chak Pati Button</label>
        <input type="text" name="chak_pati_button" id="chak_pati_button"
            class="form-control">
    </div>
    <div class="col-md-3">
        <label for="single_stitch">Single Stitch</label>
        <input type="text" name="single_stitch" id="single_stitch"
            class="form-control">
    </div>
    <div class="col-md-3">
        <label for="hidden_stitch">Hidden Stitch</label>
        <input type="text" name="hidden_stitch" id="hidden_stitch"
            class="form-control">
    </div>

    <div class="col-md-3">
        <label for="full_hidden_stitch">Full Hidden Stitch</label>
        <input type="text" name="full_hidden_stitch" id="full_hidden_stitch"
            class="form-control">
    </div>
    <div class="col-md-3">
        <label for="shining_stitch">Shining Stitch</label>
        <input type="text" name="shining_stitch" id="shining_stitch"
            class="form-control">
    </div>
    <div class="col-md-3">
        <label for="double_stitch">Double Stitch</label>
        <input type="text" name="double_stitch" id="double_stitch"
            class="form-control">
    </div>
    <div class="col-md-3">
        <label for="bottom_embroidery">Bottom Embroidery</label>
        <input type="text" name="bottom_embroidery" id="bottom_embroidery"
            class="form-control">
    </div>
    <div class="col-md-12">
        <label for="free-tex-sitching ">Free Text</label>
        <input type="text" name="free_tex_stitching" id="free_tex_stitching"
            class="form-control">
    </div>


    <!-- Payments -->
    <div class="col-md-3">
        <label for="total_amount">Total Amount:</label>
        <input type="number" name="total_amount" id="total_amount"
            class="form-control">
    </div>
    <div class="col-md-3">
        <label for="received_amount">Received Amount:</label>
        <input type="number" name="received_amount" id="received_amount"
            class="form-control">
    </div>
    <div class="col-md-3">
        <label for="balance_amount">Balance Amount:</label>
        <input type="number" name="balance_amount" id="balance_amount"
            class="form-control" readonly>
    </div>
    <div class="col-md-3">
        <label for="makhrooz_amount">Previous Amount:</label>
        <input type="number" name="makhrooz_amount" id="makhrooz_amount"
            class="form-control" readonly>
    </div>

</div>

                                    <br>
                                    <div class="col-md-12">

                                        <button type="submit" class=" col-md-12 btn btn-info">Save Order</button>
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
document.addEventListener('DOMContentLoaded', function() {
    const totalInput = document.querySelector('#total_amount');
    const receivedInput = document.querySelector('#received_amount');
    const makhroozInput = document.querySelector('#makhrooz_amount');
    const balanceField = document.querySelector('#balance_amount');

    function calculateBalance() {
        const total = parseFloat(totalInput.value) || 0;
        const received = parseFloat(receivedInput.value) || 0;
        const oldMakhrooz = parseFloat(makhroozInput.value) || 0;

        const balance = (total - received) + oldMakhrooz;
        balanceField.value = balance < 0 ? 0 : balance; // Optional: don't allow negative
    }

    totalInput.addEventListener('input', calculateBalance);
    receivedInput.addEventListener('input', calculateBalance);

    // Also trigger it when makhrooz is auto-filled from AJAX
    makhroozInput.addEventListener('input', calculateBalance);
});


$(document).ready(function() {

    // Initialize Select2
    $('#customer_name').select2({
        tags: true, // allow manual typing
        placeholder: "-- Select or Type Name --",
        allowClear: true
    });

    // On phone blur → fetch customer names
    $('#customer_phone').on('blur', function() {
        const phone = $(this).val().trim();
        if (phone.length < 4) return;

        $.ajax({
            url: "{{ route('orders.fetchCustomer') }}",
            type: "POST",
            data: {
                customer_phone: phone,
                _token: "{{ csrf_token() }}"
            },
            success: function(response) {
                if (response.success && response.names.length > 0) {
                    $('#customer_name').empty().append('<option></option>');
                    response.names.forEach(name => {
                        $('#customer_name').append(
                            `<option value="${name}">${name}</option>`);
                    });
                } else {
                    $('#customer_name').empty().append('<option></option>');
                    alert(
                        "⚠️ No customer found with this phone number. You can type a new name.");
                }
            },
            error: function() {
                alert("⚠️ Error occurred while fetching customer names.");
            }
        });
    });

    // On name change → fetch latest record for that name


    // On name change → fetch customer data + total makhrooz
    $('#customer_name').on('change', function() {
        const phone = $('#customer_phone').val().trim();
        const name = $(this).val();

        if (!phone || !name) return;

        $.ajax({
            url: "{{ route('orders.fetchCustomer') }}",
            type: "POST",
            data: {
                customer_phone: phone,
                customer_name: name,
                _token: "{{ csrf_token() }}"
            },
            success: function(res) {
                if (res.success && res.data) {
                    const d = res.data;

                    // ✅ Autofill all measurement fields
                    $('#serial_number').val(d.serial_number);
                    $('#quantity').val(d.quantity);
                    $('#shirt_length').val(d.shirt_length);
                    $('#sleeves').val(d.sleeves);
                    $('#shoulder').val(d.shoulder);
                    $('#kolar_measurement').val(d.kolar_measurement);
                    $('#sherwani_number').val(d.sherwani_number);
                    $('#chest').val(d.chest);
                    $('#upar_lossing').val(d.upar_lossing);
                    $('#lower_lossing').val(d.lower_lossing);
                    $('#shalwar_length').val(d.shalwar_length);
                    $('#bottom').val(d.bottom);
                    $('#pocket_pajama_length').val(d.pocket_pajama_length);
                    $('#normal_pajama_length').val(d.normal_pajama_length);
                    $('#front_pocket').val(d.front_pocket);
                    $('#side_pockets').val(d.side_pockets);
                    $('#trouser_zip').val(d.trouser_zip);
                    $('#trouserside_pockets').val(d.trouserside_pockets);
                    $('#single_caff').val(d.single_caff);
                    $('#double_caff').val(d.double_caff);
                    $('#kolar_style').val(d.kolar_style);
                    $('#sherwani_text').val(d.sherwani_text);
                    $('#full_sherwani').val(d.full_sherwani);
                    $('#front_pati_length').val(d.front_pati_length);
                    $('#front_pati_button').val(d.front_pati_button);
                    $('#button_choice').val(d.button_choice);
                    $('#round_sleeves').val(d.round_sleeves);
                    $('#chak_pati_button').val(d.chak_pati_button);
                    $('#single_stitch').val(d.single_stitch);
                    $('#hidden_stitch').val(d.hidden_stitch);
                    $('#full_hidden_stitch').val(d.full_hidden_stitch);
                    $('#shining_stitch').val(d.shining_stitch);
                    $('#double_stitch').val(d.double_stitch);
                    $('#bottom_embroidery').val(d.bottom_embroidery);
                    $('#free_tex_stitching').val(d.free_tex_stitching);
                    $('#round_daman').val(d.round_daman);
                    $('#square_daman').val(d.square_daman);
                    $('#caff_sleeves').val(d.caff_sleeves);
                    $('#round_sleeves_cutting').val(d.round_sleeves_cutting);
                    $('#shalwar_lossing').val(d.shalwar_lossing);
                    $('#pocket_pajama').val(d.pocket_pajama);
                    $('#normal_pajama').val(d.normal_pajama);
                    $('#shoulder_down').val(d.shoulder_down);
                    $('#arm_hole').val(d.arm_hole);
                    $('#sleeves_lossing').val(d.sleeves_lossing);
                    $('#asan_length').val(d.asan_length);
                    $('#free_tex_cutting').val(d.free_tex_cutting);

                    // ✅ Autofill total makhrooz (sum of all orders)
                    $('#makhrooz_amount')
                        .val(res.total_makhrooz || 0)
                        .prop('readonly', true);
                } else {
                    // If no record found → reset makhrooz to 0
                    $('#makhrooz_amount').val(0).prop('readonly', true);
                }
            }
        });
    });


});

document.addEventListener('DOMContentLoaded', function() {
    const dateField = document.getElementById('date');
    const today = new Date();
    const yyyy = today.getFullYear();
    const mm = String(today.getMonth() + 1).padStart(2, '0'); // Months start at 0
    const dd = String(today.getDate()).padStart(2, '0');
    const formattedDate = `${yyyy}-${mm}-${dd}`;

    dateField.value = formattedDate;
});
</script>


@include('partial.footer')