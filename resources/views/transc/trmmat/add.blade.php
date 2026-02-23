@extends('layouts.app', ['class' => 'g-sidenav-show bg-gray-100'])
{{-- section content --}}
@section('content')
    @include('layouts.navbars.auth.topnav', ['title' => ''])
    <div class="card shadow-lg mx-4">
        <div class="card-body p-3">
            <div class="row gx-4">
                <div class="col-lg">
                    <div class="nav-wrapper">
                        {{-- button back --}}
                        <button class="btn btn-secondary mb-0" onclick="history.back()"><i class="fas fa-circle-left me-1">
                            </i><span class="font-weight-bold">Kembali</button>
                        {{-- check authorize add --}}
                        @if ($authorize->add == '1')
                            {{-- button save --}}
                            <button type="button" class="btn btn-primary mb-0" id="saveButton"
                                onclick="validateFormAndSubmit()">
                                <i class="fas fa-floppy-disk me-1"></i>
                                <span class="font-weight-bold">Simpan</span>
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <form role="form" method="POST" action="{{ URL::to($url_menu) }}" id="{{ $dmenu }}-form"
                        enctype="multipart/form-data">
                        @csrf
                        <div class="card-body">
                            <p class="text-uppercase text-sm">Insert {{ $title_menu }}</p>
                            <hr class="horizontal dark mt-0">
                            <div class="row">
                                <div class="table-responsive">
                                    <input type="number" class="form-control" name="list_material" max="99" hidden>
                                    <table class="table table-hover excel-table" id="list-material">
                                        <thead style="background-color: #00b7bd4f;">
                                            <tr>
                                                <th scope="col" class="freeze-col col-1">Action</th>
                                                <th scope="col" class="freeze-col col-2">Kode Baru FG <code>*</code></th>
                                                <th scope="col">ID Material Group <code>*</code></th>
                                                <th scope="col">Customer <code>*</code></th>
                                                <th scope="col">Product Name <code>*</code></th>
                                                <th scope="col">Division <code>*</code></th>
                                                <th scope="col">Mat G1 <code>*</code></th>
                                                <th scope="col">Mat G2 <code>*</code></th>
                                                <th scope="col">Mat G3 <code>*</code></th>
                                                <th scope="col">Length (M) <code>*</code></th>
                                                <th scope="col">UOM <code>*</code></th>
                                                <th scope="col">Width (M)</th>
                                                <th scope="col">Weight (KG)</th>
                                                <th scope="col">Top Load</th>
                                                <th scope="col">Keterangan</th>
                                                {{-- <th scope="col">Status</th> --}}
                                            </tr>
                                        </thead>
                                        <tbody id="table-data">

                                        </tbody>
                                    </table>
                                    <button type="button" class="btn btn-primary" id="list-addMaterial">
                                        Add Item <i class="bi bi-file-earmark-plus"></i>
                                    </button>
                                    {{-- <button type="button" class="btn btn-success" id="list-addMaterial">
                                        <i class="fas fa fa-copy"></i> Copy
                                    </button> --}}
                                    <input type="hidden" id="item_number" value="0" />
                                </div>
                                {{-- <div class="row px-4 py-2">
                                    <div class="col-lg">
                                        <div class="nav-wrapper" id="noted"><code>Note : <i aria-hidden="true"
                                                    style="color: #ffc2cd;" class="fas fa-circle"></i> Temuan memerlukan
                                                proses
                                                pembuatan Surat Peringatan.</code>
                                        </div>
                                    </div>
                                </div> --}}
                            </div>
                            <hr class="horizontal dark">
                        </div>



                    </form>
                    <div class="row px-4 py-2">
                        <div class="col-lg">
                            <div class="nav-wrapper" id="noted"><code>Note : (<code>*</code>) Wajib diisi. Harap isi
                                    Width,
                                    Weight,
                                    dan Top Load ketika memilih UOM BAL/BOX.</code>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <p></p>
            <div class="col-md-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body">

                        <h5 class="alert-heading"><i class="fas fa-info-circle"></i> Attention</h5>
                        <hr>
                        <p class="mb-1"><strong>ID Material Group</strong></p>
                        <ul class="mb-2">
                            @foreach ($matgrup as $m)
                                <li>
                                    <h8>{{ $m->name }}</h8>
                                </li>
                            @endforeach
                        </ul>

                        <p class="mb-1"><strong>Product Name</strong></p>
                        <ul class="mb-0">
                            @foreach ($prodname as $p)
                                <li>
                                    <h8>{{ $p->name }}</h8>
                                </li>
                            @endforeach
                        </ul>

                    </div>
                </div>
            </div>

        </div>


    </div>

    <style>
        .loading-message {
            display: none;
            font-size: 12px;
            color: #0d6efd;
            align-items: center;
            gap: 6px;
            margin-top: 4px;
        }

        .loading-message .spinner {
            width: 14px;
            height: 14px;
            border: 2px solid #cfe2ff;
            border-top-color: #0d6efd;
            border-radius: 50%;
            animation: spin .8s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }
    </style>


    <script>
        var id_item = 0;
        var jumlah_item = 0;
        var id_mat_groupSelect = @json($idmatgroup);
        var product_nameSelect = @json($product);
        var divisionSelect = @json($division);
        var mat_g1Select = @json($mat_g1);
        var mat_g2Select = @json($mat_g2);
        var mat_g3Select = @json($mat_g3);
        var alt_uomSelect = @json($alt_uom);
        var statusSelect = @json($status_mat);
        var lengthInp = @json($length);
        var tempUom = [];
        var uomReady = [];

        function validateCustomerMultiple(inputElement) {
            const value = inputElement.value;
            const maxLength = 20;
            const td = inputElement.closest("td");

            let messageElement = td.querySelector(".customer-error-message");
            if (!messageElement) {
                messageElement = document.createElement('p');
                messageElement.className = 'customer-error-message text-danger text-xs mt-1';
                messageElement.style.display = 'none';
                td.appendChild(messageElement);
            }

            let counterElement = td.querySelector(".customer-counter");
            if (!counterElement) {
                counterElement = document.createElement('small');
                counterElement.className = 'customer-counter';
                counterElement.style.float = 'right';
                counterElement.style.fontSize = '11px';
                counterElement.style.marginTop = '3px';
                counterElement.style.display = 'block';
                td.appendChild(counterElement);
            }

            const saveBtn = document.getElementById("saveButton");

            // Reset styles dulu
            inputElement.classList.remove("is-invalid");
            inputElement.style.borderColor = ""; // Reset ke default
            inputElement.style.borderWidth = "";
            messageElement.style.display = "none";

            counterElement.textContent = `${value.length}/${maxLength}`;

            if (value.length > maxLength) {
                messageElement.textContent = `Customer tidak boleh lebih dari ${maxLength} karakter!`;
                messageElement.style.display = "block";
                inputElement.classList.add("is-invalid");
                inputElement.style.borderColor = "#fd5c70";
                inputElement.style.borderWidth = "1px";
                counterElement.style.color = 'red';

                if (saveBtn) {
                    saveBtn.disabled = true;
                    saveBtn.style.opacity = "0.5";
                }
            } else {
                messageElement.style.display = "none";

                if (value.length >= maxLength - 2) {
                    counterElement.style.color = 'orange';
                } else {
                    counterElement.style.color = '#6c757d';
                    counterElement.style.fontWeight = 'normal';
                }

                if (saveBtn) {
                    const allCustomerInputs = document.querySelectorAll('input[name="customer[]"]');
                    let hasError = false;

                    allCustomerInputs.forEach(inp => {
                        if (inp.value.length > maxLength) hasError = true;
                    });

                    if (!hasError) {
                        saveBtn.disabled = false;
                        saveBtn.style.opacity = "1";
                    }
                }
            }
        }
        // console.log('uom', alt_uomSelect);

        $("#list-addMaterial").click(function() {

            // jumlah item akan bertambah
            jumlah_item++;
            // id_item akan bertambah kelipatan 10
            id_item = id_item + 10;

            // Tambahkan baris baru
            var newRow = $(
                `
                        <tr class="listmaterial-row">
                            <td scope="row" class="freeze-col col-1"><button class="btn btn-danger delete-item" type="button">X</button> <button class="btn btn-info copy-item" type="button" onclick="copyItem(this)"><i class="fas fa fa-copy"></i></button></td>
                                    <td scope="row" style="display: none;">
                                        <input type="hidden" name="item_number[]" value="` + id_item + `">
                                    </td>
                                    <td scope="row" class="freeze-col col-2">
                                        <div class="input-group code_material" style="width:265px">
                                            <input type="text" class="form-control upper notspace kode_baru_fg" id="kode_baru_fg[]" name="kode_baru_fg[]" placeholder="Code Material" aria-describedby="code-mat" maxlength="29" oninput="handleMaterialInput(this)">
                                            </div>
                                            <p class="text-danger text-xs mt-1 validation-message" style="display:none;"></p>
                                            <p class="text-success text-xs mt-1 info-message data-info" style="display:none;"></p>
                                           
                                    </td>

                                    <td scope="row">
                                        <select name="id_mat_group[]" class="form-select select2_init" id="id_mat_group[]" style="width: 150px;">
                                        </select>
                                         
                                    </td>

                                    <td scope="row"><input type="text" class="form-control upper" name="customer[]" placeholder="Customer" style="width: 200px; text-transform:uppercase;" id="customer[]" oninput="validateCustomerMultiple(this)"></td>

                                    <td scope="row">
                                        <select name="product_name[]" class="form-select select2_init" id="product_name[]" style="width: 180px;">
                                        </select>
                                    </td>

                                    <td scope="row">
                                        <select name="division[]" class="form-select select2_init" id="division[]" style="width: 150px;">
                                        </select>
                                    </td>
                                    <td scope="row">
                                        <select name="mat_g1[]" class="form-select select2_init" id="mat_g1[]" style="width: 150px;">
                                        </select>
                                    </td>
                                        <td scope="row">
                                        <select name="mat_g2[]" class="form-select select2_init" id="mat_g2[]" style="width: 150px;">
                                        </select>
                                    </td>
                                        <td scope="row">
                                        <select name="mat_g3[]" class="form-select select2_init" id="mat_g3[]" style="width: 150px;">
                                        </select>
                                    </td>

                                    <td scope="row"><input type="text" class="form-control decimal-input" name="length[]"
                                       oninput="handleLengthInput(this)" max="9999999999" style="width: 100px;" required min='1'>
                                       <p class="text-danger text-xs mt-1 validation-message" style="display:none;"></p>
                                            <p class="text-success text-xs mt-1 info-message data-info" style="display:none;"></p>
                                        </td>

                                    <td scope="row">
                                        <select class="form-select" name="alt_uom[]" id="alt_uom" onchange="uomChecker(this, this.value)" style="width: 100px;">
                                        </select>
                                        <p class="text-danger text-xs pt-1 message-uom" style="display:none;"></p>
                                        <p class="text-success text-xs mt-1 message-info data-info" style="display:none;"></p>

                                    </td>

                                    <td scope="row"><input type="text" class="form-control decimal-input" name="width[]"
                                    max="9999999999" style="width: 100px;" required  readonly></td>
                                                                        
                                    <td scope="row"><input type="text" class="form-control decimal-input" name="weight[]"
                                        max="9999999999" style="width: 100px;" required  readonly></td>
                                    
                                    <td scope="row"><input type="top_load" class="form-control" name="top_load[]"
                                        max="9999999999" style="width: 100px;" required  readonly></td>
                                    
                                    <td scope="row"><input type="text" class="form-control" name="keterangan[]" placeholder="Keterangan" style="width: 200px;" id="keterangan[]"></td>
                                    
                                  

                        </tr>
                        <style>
                            .data-info {
                                max-height: 80px;
                                overflow-y: auto;
                                white-space: pre-wrap;
                                word-break: break-word;
                                background-color: #f7f7f7;
                                padding: 4px 8px;
                                border: 1px dashed #ccc;
                                border-radius: 4px;
                                max-width: 600px;
                            }
                            </style>
                        `);


            // add value dropdown type id_mat_group
            var id_mat_group = newRow.find("select[name='id_mat_group[]']");
            id_mat_groupSelect.forEach(function(type) {
                id_mat_group.append(

                    `<option value="" selected disabled hidden>Pilih opsi</option>
                    <option value="${type.value}">${type.value} - ${type.name}</option>`
                );
            });

            // add value dropdown type product_name
            var product_name = newRow.find("select[name='product_name[]']");
            product_nameSelect.forEach(function(type) {
                product_name.append(
                    `<option value="" selected disabled hidden>Pilih opsi</option>
                    <option value="${type.name}">${type.name}</option>`
                );
            });

            // add value dropdown type division
            var division = newRow.find("select[name='division[]']");
            divisionSelect.forEach(function(type) {
                division.append(
                    `<option value="" selected disabled hidden>Pilih opsi</option>
                    <option value="${type.value}">${type.value} - ${type.name}</option>`
                );
            });

            // add value dropdown type mat_g1
            var mat_g1 = newRow.find("select[name='mat_g1[]']");
            mat_g1Select.forEach(function(type) {
                mat_g1.append(
                    `<option value="" selected disabled hidden>Pilih opsi</option>
                    <option value="${type.value}">${type.value} - ${type.name}</option>`
                );
            });

            // add value dropdown type mat_g2
            var mat_g2 = newRow.find("select[name='mat_g2[]']");
            mat_g2Select.forEach(function(type) {
                mat_g2.append(
                    `<option value="" selected disabled hidden>Pilih opsi</option>
                    <option value="${type.value}">${type.value} - ${type.name}</option>`
                );
            });

            // add value dropdown type mat_g3
            var mat_g3 = newRow.find("select[name='mat_g3[]']");
            mat_g3Select.forEach(function(type) {
                mat_g3.append(
                    `<option value="" selected disabled hidden>Pilih opsi</option>
                    <option value="${type.value}">${type.value} - ${type.name}</option>`
                );
            });

            // add value dropdown type alt_uom
            var alt_uom = newRow.find("select[name='alt_uom[]']");
            alt_uomSelect.forEach(function(type) {
                alt_uom.append(
                    `<option value="" selected disabled hidden>Pilih opsi</option>
                    <option value="${type.value}">${type.name}</option>`
                );
            });

            // add value dropdown type status
            // var status = newRow.find("select[name='status[]']");
            // statusSelect.forEach(function(type) {
            //     status.append(
            //         `<option value="" selected disabled hidden>Pilih opsi</option>
        //         <option value="${type.value}">${type.name}</option>`
            //     );
            // });


            // Fungsi klik untuk tombol hapus
            newRow.find('.delete-item').on('click', function() {
                const btn = $(this); // simpan reference biar bisa dipakai di dalam .then()

                Swal.fire({
                    icon: 'warning',
                    title: 'Hapus Material!',
                    text: 'Harap isi ulang UoM untuk material yang sama jika masih ada di daftar.',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, hapus',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // baru lanjut proses di sini
                        btn.closest('tr').remove();
                        jumlah_item--;

                        const kode_hapus = btn.closest('tr').find('input[name="kode_baru_fg[]"]')
                            .val();

                        // tempUom = tempUom.filter(item => item.kodefg !== item_no);
                        tempUom = tempUom.filter(item => item.kodefg !== kode_hapus);

                        $('#list-material input[name="kode_baru_fg[]"]').trigger('input');

                        $('#list-material tbody tr').each(function() {
                            let row = $(this);
                            let inputKode = row.find('input[name="kode_baru_fg[]"]').val();
                            if (inputKode === kode_hapus) {
                                row.find('select[name="alt_uom[]"]').val(
                                    ""); // reset select
                                // row.find('select[name="alt_uom[]"]').trigger('change');
                            }
                        });
                    }
                });
            });


            // Tambahkan baris baru ke dalam tabel
            // $('#table-data').append(newRow);
            $('#list-material tbody').append(newRow);


            reinitAllSelect2();
        });

        document.addEventListener("input", function(e) {
            if (e.target.classList.contains("decimal-input")) {
                let val = e.target.value;

                // ubah koma jadi titik
                val = val.replace(/,/g, ".");

                // hanya izinkan angka + titik
                val = val.replace(/[^0-9.]/g, "");

                // batasi cuma boleh 1 titik
                const parts = val.split(".");
                if (parts.length > 2) {
                    val = parts[0] + "." + parts.slice(1).join("");
                }

                e.target.value = val;
            }
        });



        function reinitAllSelect2() {
            $('.select2_init').each(function() {
                if ($(this).hasClass("select2-hidden-accessible")) {
                    // $(this).select2('destroy');
                }

                $(this).select2({
                    placeholder: 'Pilih opsi',
                    allowClear: true,
                    width: 'resolve'
                });
            });
        }

        function handleMaterialInput(inputEl) {
            const td = inputEl.closest("td");
            const messageEl = inputEl.closest("td").querySelector(".validation-message");
            const infoEl = inputEl.closest("td").querySelector(".info-message");

            const row = inputEl.closest('tr');
            const kode = inputEl.value.trim();
            const lengthEl = row.querySelector('input[name="length[]"]');
            const saveBtn = document.getElementById("saveButton");

            var tableDetail = JSON.parse(`{!! json_encode($table_detail) !!}`);

            let loadingEl = td.querySelector(".loading-message");
            if (!loadingEl) {
                loadingEl = document.createElement('div');
                loadingEl.className = 'loading-message';
                loadingEl.innerHTML = '<span class="spinner"></span><span>Sedang memuat data...</span>';
                td.appendChild(loadingEl);
            }

            // Reset
            messageEl.style.display = "none";
            infoEl.style.display = "none";
            inputEl.classList.remove("is-invalid");

            const isValid = kode.length === 29;

            lengthEl.disabled = !isValid;

            let cleanValue = inputEl.value.toUpperCase().replace(/\s/g, '');
            if (inputEl.value !== cleanValue) {
                inputEl.value = cleanValue;
            }

            if (cleanValue.length >= 4) {
                const ptoCheck = cleanValue.substring(1, 4);

                if (ptoCheck === 'PT0') {
                    const idMatGroupSelect = row.querySelector('select[name="id_mat_group[]"]');
                    const productNameSelect = row.querySelector('select[name="product_name[]"]');

                    // Set ID Material Group ke 'SS'
                    if (idMatGroupSelect) {
                        const ssOption = Array.from(idMatGroupSelect.options).find(opt =>
                            opt.value === 'SS' || opt.value.startsWith('SS')
                        );

                        if (ssOption) {
                            idMatGroupSelect.value = ssOption.value;
                            $(idMatGroupSelect).trigger('change');

                            idMatGroupSelect.style.borderColor = '#28a745';
                            setTimeout(() => {
                                idMatGroupSelect.style.borderColor = '';
                            }, 2000);
                        }
                    }

                    // Set Product Name ke 'SAP SHEET'
                    setTimeout(() => {
                        if (productNameSelect) {
                            const options = Array.from(productNameSelect.options);
                            const sapSheetOption = options.find(opt =>
                                opt.value === 'SAP SHEET' ||
                                opt.value.toUpperCase() === 'SAP SHEET' ||
                                opt.textContent.toUpperCase().includes('SAP SHEET')
                            );

                            if (sapSheetOption) {
                                productNameSelect.value = sapSheetOption.value;
                                $(productNameSelect).trigger('change');

                                productNameSelect.style.borderColor = '#28a745';
                                setTimeout(() => {
                                    productNameSelect.style.borderColor = '';
                                }, 2000);
                            }
                        }
                    }, 400);
                }
            }

            if (!isValid) {
                saveBtn.disabled = true;
            } else {
                saveBtn.disabled = false;
            }

            if (kode.length < 29) {
                messageEl.textContent = "Kode minimal 29 karakter";
                messageEl.style.display = "block";
                inputEl.classList.add("is-invalid");
                return;
            }

            if (kode.length > 29) {
                messageEl.textContent = "Kode maksimal 29 karakter";
                messageEl.style.display = "block";
                inputEl.classList.add("is-invalid");
                return;
            }

            // Kalau sudah pas 29, lakukan pengecekan ke API
            const url = @json(env('API_ALT_UOM')) + kode;

            loadingEl.style.display = "inline-flex";
            saveBtn.disabled = true;

            fetch(url)
                .then(res => {
                    if (!res.ok) throw new Error("API Error");
                    return res.json();
                })
                .then(data => {
                    // Gabungkan data dari API + tableDetail
                    const dataTable = data.ET_MARD.concat(tableDetail.map(item => ({
                        MANDT: '110',
                        MATNR: item.kode_baru_fg,
                        MEINH: item.alt_uom,
                        LAENG: item.length
                    })));

                    const result = dataTable.filter(data => data.MATNR === kode);

                    const tempuom = tempUom.filter(data => data.kodefg === kode);

                    console.log('Result from API + tableDetail:', result);
                    console.log('TempUom:', tempuom);

                    uomReady = result.map(({
                        MATNR,
                        LAENG,
                        MEINH
                    }) => ({
                        MATNR,
                        LAENG,
                        MEINH
                    }));

                    if (result.length > 0 || tempuom.length > 0) {
                        let infoText;

                        if (tempuom.length > 0) {
                            const tempUomFormatted = tempuom.map(item => ({
                                MATNR: item.kodefg,
                                MEINH: item.uom,
                                LAENG: item.length
                            }));

                            console.log('tempuomformatted', tempUomFormatted);

                            const gabungan = [...result, ...tempUomFormatted];

                            infoText = gabungan
                                .map(item => `${item.MEINH}:${item.LAENG}`)
                                .join(", ");
                        } else {
                            infoText = result
                                .map(item => `${item.MEINH}:${item.LAENG}`)
                                .join(", ");
                        }

                        infoEl.textContent = `UOM Terpakai: (${infoText})`;
                        infoEl.style.display = "block";
                        inputEl.classList.remove("is-invalid");
                    } else {
                        infoEl.innerHTML = `<span style="color:green;">✓ Material baru</span>`;
                        infoEl.style.display = "block";
                        inputEl.classList.remove("is-invalid");
                    }
                })
                .catch(err => {
                    console.error('API Error:', err);
                    messageEl.textContent = "Gagal menghubungi server.";
                    messageEl.style.display = "block";
                    inputEl.classList.add("is-invalid");
                })
                .finally(() => {
                    loadingEl.style.display = "none";
                    saveBtn.disabled = !isValid;
                });
        }

        function handleLengthInput(inputEl) {
            const kode = inputEl.closest('tr').querySelector('input[name="kode_baru_fg[]"]').value.trim();
            const valLength = Number.parseFloat(String(inputEl.value).trim().replace(',', '.'));

            const lengthEl = inputEl.closest("td").querySelector(".info-message");
            const messageEl = inputEl.closest("td").querySelector(".validation-message");

            const tr = inputEl.closest('tr');
            const uomSelect = tr.querySelector('select[name="alt_uom[]"]');
            const messageUOM = tr.querySelector('.message-uom');
            const messageInfoUOM = tr.querySelector('.message-info');

            const rawValue = inputEl.closest('tr').querySelector('select[name="alt_uom[]"]').value.trim();
            const rowIndex = tr.querySelector("input[name='item_number[]']").value.trim();

            const saveBtn = document.getElementById("saveButton");
            lengthEl.style.display = "none";
            messageEl.style.display = "none";

            inputEl.classList.remove("is-invalid");

            if (!kode) {
                messageEl.textContent = "Kode FG masih belum terisi!!";
                messageEl.style.display = "block";
                inputEl.classList.add("is-invalid");
                return;
            }

            const lastKode = kode.slice(-1).toUpperCase();
            const found = lengthInp.find(item => item.kode === lastKode);

            if (isNaN(valLength)) {
                messageEl.textContent = `Length wajib diisi!`;
                messageEl.style.color = "red";
                messageEl.style.display = "block";
                return;
            }

            if (!found) {
                lengthEl.textContent = `Kode akhir '${lastKode}' tidak ditemukan di range`;
                lengthEl.style.color = "red";
                lengthEl.style.display = "block";
                return;
            }

            if (valLength < found.panjang_min || valLength > found.panjang_max) {
                lengthEl.textContent =
                    `Range nilai harus antara ${found.panjang_min} - ${found.panjang_max} untuk kode '${lastKode}'`;
                lengthEl.style.color = "red";
                lengthEl.style.display = "block";
                inputEl.classList.add("is-invalid");
                saveBtn.disabled = true;
                return;
            }

            if (tempUom.length > 0) {
                const existingItem = tempUom.find(item => item.idx === rowIndex);
                if (existingItem) {
                    tempUom = tempUom.filter(item => item.idx !== rowIndex);
                    console.log('Length berubah, hapus dari tempUom untuk idx:', rowIndex);
                    console.log('TempUom setelah dihapus:', tempUom);
                }
            }

            if (uomSelect) {
                uomSelect.value = "";
            }

            if (messageUOM) {
                messageUOM.style.display = "none";
                messageUOM.textContent = "";
            }

            if (messageInfoUOM) {
                messageInfoUOM.style.display = "none";
                messageInfoUOM.textContent = "";
            }

            const isValid = !(valLength < found.panjang_min || valLength > found.panjang_max);
            if (!isValid) {
                saveBtn.disabled = true;
            } else {
                saveBtn.disabled = false;
            }
        }

        function getUomBase(val) {
            val = val.toUpperCase();
            if (/^RL[0-9A-Z]$/.test(val)) return 'ROL';
            if (/^BL[0-9]$/.test(val)) return 'BAL';
            if (/^PL[0-9]$/.test(val)) return 'PAL';
            if (/^CS[0-9]$/.test(val)) return 'CAS';
            if (/^BX[0-9]$/.test(val)) return 'BOX';

            return val;
        }

        function uomChecker(selectEl, rawValue) {
            var tableDetail = JSON.parse(`{!! json_encode($table_detail) !!}`);
            value = rawValue;
            const tr = selectEl.closest("tr");
            const rowIndex = tr.querySelector("input[name='item_number[]']").value.trim();
            const td = selectEl.closest("td");

            const width = tr.querySelector("input[name='width[]']");
            const weight = tr.querySelector("input[name='weight[]']");
            const topLoad = tr.querySelector("input[name='top_load[]']");
            const inpKode = tr.querySelector('input[name="kode_baru_fg[]"]');
            const saveBtn = document.getElementById("saveButton");

            if (width) {
                width.value = '';
                width.style.borderColor = "#d2d6da";
            }
            if (weight) {
                weight.value = '';
                weight.style.borderColor = "#d2d6da";
            }
            if (topLoad) {
                topLoad.value = '';
                topLoad.style.borderColor = "#d2d6da";
            }

            count = 0;
            loop = true;
            kode_baru_fg = tr.querySelector("input[name='kode_baru_fg[]']").value;
            var length = tr.querySelector("input[name='length[]']").value.trim();
            const messageElement = selectEl.nextElementSibling;

            let loadingEl = td.querySelector(".loading-message");
            if (!loadingEl) {
                loadingEl = document.createElement('div');
                loadingEl.className = 'loading-message';
                loadingEl.innerHTML = '<span class="spinner"></span><span>Sedang memuat data...</span>';
                td.appendChild(loadingEl);
            }

            const uomUpper = value.toUpperCase();
            const isEditable = (
                ["BAL", "BOX", "BX", "BL"].includes(uomUpper) ||
                /^BL[0-9A-Z]$/.test(uomUpper) ||
                /^BX[0-9A-Z]$/.test(uomUpper)
            );

            [width, weight, topLoad].forEach(el => {
                if (el) {
                    if (isEditable) {
                        el.removeAttribute("readonly");
                    } else {
                        el.setAttribute("readonly", true);
                    }
                }
            });

            messageElement.style.display = "none";

            if (kode_baru_fg === undefined || kode_baru_fg === null) {
                messageElement.textContent = "Kode FG masih belum terisi!!";
                messageElement.style.color = "red";
                messageElement.style.display = "block";
                document.getElementById("saveButton").disabled = true;
                return;
            }
            if (length === undefined || length === null || isNaN(parseInt(length, 10))) {
                messageElement.textContent = "Length masih belum terisi!!";
                messageElement.style.color = "red";
                messageElement.style.display = "block";
                document.getElementById("saveButton").disabled = true;
                return;
            }

            if (rawValue === "BOX" || rawValue === "BAL") {
                const isValid = validateBoxBalFieldsForRow(tr);
                if (!isValid) {
                    if (isValid) {
                        saveBtn.disabled = false;
                    }
                } else {
                    saveBtn.disabled = false;
                }
            }

            const url = @json(env('API_ALT_UOM')) + kode_baru_fg;

            loadingEl.style.display = "inline-flex";
            saveBtn.disabled = true;
            let keepSaveDisabled = false;

            fetch(url)
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    const dataTable = data.ET_MARD.concat(tableDetail.map(item => ({
                        MANDT: '110',
                        MATNR: item.kode_baru_fg,
                        MEINH: item.alt_uom,
                        LAENG: item.length
                    })));

                    const combined = dataTable.filter(data => data.MATNR === kode_baru_fg);

                    if ((combined && Array.isArray(combined) && combined.length > 0) || (combined.length == 0 && tempUom
                            .length > 0)) {
                        while (loop) {
                            var result = [];

                            if (tempUom.length > 0) {
                                result = [
                                    ...combined.filter(item => item.MEINH === value && item.MATNR === kode_baru_fg),
                                    ...tempUom.filter(item => item.uom === value && item.kodefg === kode_baru_fg)
                                ];
                            } else {
                                result = combined.filter(item => item.MEINH === value);
                            }

                            var cekTemp = tempUom.find(item => item.idx === rowIndex);
                            if (cekTemp) {
                                tempUom = tempUom.filter(item => item.idx !== rowIndex);
                            }

                            if (result.length < 1) {
                                if (tempUom.length > 0) {
                                    const existingItem = tempUom.find(item => item.idx === rowIndex);
                                    if (existingItem) {
                                        existingItem.uom = value;
                                    } else {
                                        setSelectValue(value, selectEl);
                                        tempUom.push({
                                            'idx': rowIndex,
                                            'kodefg': kode_baru_fg,
                                            'uom': value,
                                            'length': length
                                        });
                                    }
                                } else {
                                    tempUom.push({
                                        'idx': rowIndex,
                                        'kodefg': kode_baru_fg,
                                        'uom': value,
                                        'length': length
                                    });
                                }

                                messageElement.style.display = "none";
                                if (document.getElementById("saveButton").disabled == false)
                                    document.getElementById("saveButton").disabled = false;
                                loop = false;
                                setSelectValue(value, selectEl);
                                return;
                            }

                            if (length == result[0].LAENG || tempUom.find(item => item.length === length && item
                                    .kodefg === kode_baru_fg)) {
                                messageElement.textContent = "Material Sudah ada dengan UOM " + result[0].MEINH;
                                messageElement.style.color = "red";
                                messageElement.style.display = "block";
                                document.getElementById("saveButton").disabled = true;
                                loop = false;
                                setSelectValue(value, selectEl);

                                saveBtn.disabled = true;
                                keepSaveDisabled = true;
                                return;
                            }

                            count++;

                            let suffix;
                            if (count >= 10 && count <= 35) {
                                suffix = String.fromCharCode(65 + (count - 10));
                                value = rawValue.substring(0, 1) + rawValue.substring(rawValue.length - 1) + suffix;
                            } else {
                                value = rawValue.substring(0, 1) + rawValue.substring(rawValue.length - 1) + count;
                            }
                        }
                    } else {
                        var cekTemp = tempUom.find(item => item.idx === rowIndex);
                        if (cekTemp) {
                            tempUom = tempUom.filter(item => item.idx !== rowIndex);
                        }
                        if (tempUom.length > 0) {
                            const existingItem = tempUom.find(item => item.idx === rowIndex);
                            if (existingItem) {
                                existingItem.uom = value;
                            } else {
                                setSelectValue(value, selectEl);
                                tempUom.push({
                                    'idx': rowIndex,
                                    'kodefg': kode_baru_fg,
                                    'uom': value,
                                    'length': length
                                });
                            }
                        } else {
                            tempUom.push({
                                'idx': rowIndex,
                                'kodefg': kode_baru_fg,
                                'uom': value,
                                'length': length
                            });
                        }
                    }
                })
                .catch(error => {
                    console.error('Error fetching data:', error);
                })
                .finally(() => {
                    loadingEl.style.display = "none";
                    if (!keepSaveDisabled) {
                        saveBtn.disabled = false;
                        const sb = document.getElementById("saveButton");
                        if (sb) sb.disabled = false;
                    }
                });

            inpKode.readOnly = true;
        }


        function setSelectValue(value, selectEl) {
            var tr = selectEl.closest("tr");
            var uomSelect = tr.querySelector('select[name="alt_uom[]"]');

            var optionExists = Array.from(uomSelect.options).some(option => option
                .value === value);

            if (!optionExists) {
                const newOption = document.createElement('option');
                newOption.value = value;
                newOption.textContent = value;
                newOption.hidden = true;
                uomSelect.appendChild(newOption);
            }

            uomSelect.value = value;

        }

        function copyItem(button) {
            const oldRow = button.closest('tr');

            const elements = oldRow.querySelectorAll('input, select, textarea');

            const allowedNames = [
                'kode_baru_fg[]',
                'id_mat_group[]',
                'customer[]',
                'product_name[]',
                'division[]',
                'mat_g1[]',
                'mat_g2[]',
                'mat_g3[]',
            ];

            const data = {};

            // Ambil semua value variabel yg berwarna merah
            const fg_kode = oldRow.querySelector('input[name="kode_baru_fg[]"]').value.trim();
            const mat_group = oldRow.querySelector('select[name="id_mat_group[]"]').value;
            const cstmr = oldRow.querySelector('input[name="customer[]"]').value;
            const pd_name = oldRow.querySelector('select[name="product_name[]"]').value;
            const divis = oldRow.querySelector('select[name="division[]"]').value;
            const mg1 = oldRow.querySelector('select[name="mat_g1[]"]').value;
            const mg2 = oldRow.querySelector('select[name="mat_g2[]"]').value;
            const mg3 = oldRow.querySelector('select[name="mat_g3[]"]').value;
            const lgt = oldRow.querySelector('input[name="length[]"]').value;
            const altUom = oldRow.querySelector('select[name="alt_uom[]"]').value;

            elements.forEach(el => {
                const name = el.name;
                if (!name || !allowedNames.includes(name)) return; // hanya field yang diizinkan

                if (el.type === 'checkbox') {
                    data[name] = el.checked;
                } else if (el.type === 'radio') {
                    if (el.checked) data[name] = el.value;
                } else {
                    data[name] = el.value;
                }
            });

            if (fg_kode == "" || mat_group == "" || cstmr == "" || pd_name == "" || divis == "" || mg1 == "" || mg2 == "" ||
                mg3 == "" || lgt == "" || lgt == 0 || altUom == "") {
                Swal.fire({
                    icon: 'warning',
                    title: 'Lengkapi dulu, ya!',
                    text: 'Harap isi semua field yang bertanda merah.',
                    confirmButtonText: 'Oke',
                    showConfirmButton: true,
                });
            } else {
                addCopiedRow(data);
            }

        }

        function addCopiedRow(copiedData) {
            jumlah_item++;
            id_item += 10;

            // Template baris baru (seperti yang sudah kamu buat)
            var newRow = $(
                `
                        <tr class="listmaterial-row">
                            <td scope="row"><button class="btn btn-danger delete-item" type="button">X</button> <button class="btn btn-info copy-item" type="button" onclick="copyItem(this)"><i class="fas fa fa-copy"></i></button></td>
                                    <td scope="row" style="display: none;">
                                        <input type="hidden" name="item_number[]" value="` + id_item + `">
                                    </td>
                                    <td scope="row">
                                        <div class="input-group code_material" style="width:265px">
                                            <input type="text" class="form-control upper notspace kode_baru_fg" id="kode_baru_fg[]" name="kode_baru_fg[]" placeholder="Code Material" aria-describedby="code-mat" maxlength="29" oninput="handleMaterialInput(this)">
                                            </div>
                                            <p class="text-danger text-xs mt-1 validation-message" style="display:none;"></p>
                                            <p class="text-success text-xs mt-1 info-message data-info" style="display:none;"></p>
                                           
                                    </td>

                                    <td scope="row">
                                        <select name="id_mat_group[]" class="form-select select2_init" id="id_mat_group[]" style="width: 150px;">
                                        </select>
                                         
                                    </td>

                                    <td scope="row"><input type="text" class="form-control upper" name="customer[]" placeholder="Customer" style="width: 200px; text-transform:uppercase;" id="customer[]" oninput="validateCustomerMultiple(this)"></td>

                                    <td scope="row">
                                        <select name="product_name[]" class="form-select select2_init" id="product_name[]" style="width: 180px;">
                                        </select>
                                    </td>

                                    <td scope="row">
                                        <select name="division[]" class="form-select select2_init" id="division[]" style="width: 150px;">
                                        </select>
                                    </td>
                                    <td scope="row">
                                        <select name="mat_g1[]" class="form-select select2_init" id="mat_g1[]" style="width: 150px;">
                                        </select>
                                    </td>
                                        <td scope="row">
                                        <select name="mat_g2[]" class="form-select select2_init" id="mat_g2[]" style="width: 150px;">
                                        </select>
                                    </td>
                                        <td scope="row">
                                        <select name="mat_g3[]" class="form-select select2_init" id="mat_g3[]" style="width: 150px;">
                                        </select>
                                    </td>

                                    <td scope="row"><input type="number" class="form-control" name="length[]"
                                        oninput="handleLengthInput(this)" max="9999999999" style="width: 100px;" required min='1'>
                                       <p class="text-danger text-xs mt-1 validation-message" style="display:none;"></p>
                                            <p class="text-success text-xs mt-1 info-message data-info" style="display:none;"></p>
                                        </td>

                                    <td scope="row">
                                        <select class="form-select" name="alt_uom[]" id="alt_uom" onchange="uomChecker(this, this.value)" style="width: 100px;">
                                        </select>
                                        <p class="text-danger text-xs pt-1 message-uom" style="display:none;"></p>
                                          <p class="text-success text-xs mt-1 message-info data-info" style="display:none;"></p>
                                    </td>

                                    <td scope="row"><input type="width" class="form-control" name="width[]"
                                    max="9999999999" style="width: 100px;" required  readonly></td>
                                                                        
                                    <td scope="row"><input type="weight" class="form-control" name="weight[]"
                                        max="9999999999" style="width: 100px;" required  readonly></td>
                                    
                                    <td scope="row"><input type="top_load" class="form-control" name="top_load[]"
                                        max="9999999999" style="width: 100px;" required  readonly></td>
                                    
                                    <td scope="row"><input type="text" class="form-control" name="keterangan[]" placeholder="Keterangan" style="width: 200px;" id="keterangan[]"></td>
                                    
                            </tr>
                        <style>
                            .data-info {
                                max-height: 80px;
                                overflow-y: auto;
                                white-space: pre-wrap;
                                word-break: break-word;
                                background-color: #f7f7f7;
                                padding: 4px 8px;
                                border: 1px dashed #ccc;
                                border-radius: 4px;
                                max-width: 600px;
                            }
                            </style>
                        `);
            // Append semua dropdown option seperti biasa
            // add value dropdown type id_mat_group
            var id_mat_group = newRow.find("select[name='id_mat_group[]']");
            id_mat_groupSelect.forEach(function(type) {
                id_mat_group.append(

                    `<option value="" selected disabled hidden>Pilih opsi</option>
                    <option value="${type.value}">${type.value} - ${type.name}</option>`
                );
            });

            // add value dropdown type product_name
            var product_name = newRow.find("select[name='product_name[]']");
            product_nameSelect.forEach(function(type) {
                product_name.append(
                    `<option value="" selected disabled hidden>Pilih opsi</option>
                    <option value="${type.name}">${type.name}</option>`
                );
            });

            // add value dropdown type division
            var division = newRow.find("select[name='division[]']");
            divisionSelect.forEach(function(type) {
                division.append(
                    `<option value="" selected disabled hidden>Pilih opsi</option>
                    <option value="${type.value}">${type.value} - ${type.name}</option>`
                );
            });

            // add value dropdown type mat_g1
            var mat_g1 = newRow.find("select[name='mat_g1[]']");
            mat_g1Select.forEach(function(type) {
                mat_g1.append(
                    `<option value="" selected disabled hidden>Pilih opsi</option>
                    <option value="${type.value}">${type.value} - ${type.name}</option>`
                );
            });

            // add value dropdown type mat_g2
            var mat_g2 = newRow.find("select[name='mat_g2[]']");
            mat_g2Select.forEach(function(type) {
                mat_g2.append(
                    `<option value="" selected disabled hidden>Pilih opsi</option>
                    <option value="${type.value}">${type.value} - ${type.name}</option>`
                );
            });

            // add value dropdown type mat_g3
            var mat_g3 = newRow.find("select[name='mat_g3[]']");
            mat_g3Select.forEach(function(type) {
                mat_g3.append(
                    `<option value="" selected disabled hidden>Pilih opsi</option>
                    <option value="${type.value}">${type.value} - ${type.name}</option>`
                );
            });

            // add value dropdown type alt_uom
            var alt_uom = newRow.find("select[name='alt_uom[]']");
            alt_uomSelect.forEach(function(type) {
                alt_uom.append(
                    `<option value="" selected disabled hidden>Pilih opsi</option>
                    <option value="${type.value}">${type.name}</option>`
                );
            });

            // add value dropdown type status
            var status = newRow.find("select[name='status[]']");
            statusSelect.forEach(function(type) {
                status.append(
                    `<option value="" selected disabled hidden>Pilih opsi</option>
                    <option value="${type.value}">${type.name}</option>`
                );
            });

            // Masukkan value ke dalam input/select di baris baru
            setTimeout(function() {
                Object.keys(copiedData).forEach(function(name) {
                    const selector = `[name="${name}"]`;
                    const input = newRow.find(selector);

                    if (input.length) {
                        if (input.attr('type') === 'checkbox') {
                            input.prop('checked', copiedData[name]);
                        } else {
                            input.val(copiedData[name]);
                        }
                        // Trigger event supaya function seperti handleMaterialInput dijalankan
                        input.trigger('input').trigger('change');

                        // Jika pakai Select2, perlu trigger change
                        // if (input.hasClass('select2_init')) {
                        //     input.trigger('change');
                        // }
                    }
                });
            }, 10); // kasih delay sedikit untuk memastikan dropdown sudah ter-render

            // Fungsi hapus baris
            newRow.find('.delete-item').on('click', function() {
                const $btn = $(this);
                const $row = $btn.closest('tr');
                const item_no = $row.find('input[name="item_number[]"]').val(); // ambil dulu sebelum hapus
                const kode_hapus = $row.find('input[name="kode_baru_fg[]"]')
                    .val(); // ini untuk reset alt_uom baris lain
                Swal.fire({
                    icon: 'warning',
                    title: 'Hapus item?',
                    text: 'Harap isi ulang UoM untuk material yang sama jika masih ada di daftar.',
                    showCancelButton: true,
                    confirmButtonText: 'OK',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // kode asli kamu, urutan & variabel tetap sama
                        $row.remove();
                        jumlah_item--;
                        // tempUom = tempUom.filter(item => item.idx !== item_no);
                        tempUom = tempUom.filter(item => item.kodefg !== kode_hapus);
                        $('#list-material input[name="kode_baru_fg[]"]').trigger('input');

                        $('#list-material tbody tr').each(function() {
                            const $r = $(this);
                            const kode_skrg = $r.find('input[name="kode_baru_fg[]"]').val();
                            if (kode_skrg === kode_hapus) {
                                $r.find('select[name="alt_uom[]"]').val(""); // reset select
                                // kalau perlu memicu listener lain:
                                // $r.find('select[name="alt_uom[]"]').trigger('change');
                            }
                        });
                    }
                    // jika batal: tidak melakukan apa-apa
                });
            });

            // Tambahkan baris ke tabel
            $('#table-data').append(newRow);

            // Reinit select2 (asumsinya kamu punya fungsi reinitAllSelect2)
            reinitAllSelect2();
        }

        // Shortcut: Ctrl + S or Cmd + S
        document.addEventListener("keydown", function(e) {
            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === "s") {
                e.preventDefault(); // Mencegah aksi default browser (save page)
                const saveButton = document.getElementById("saveButton");
                if (saveButton) saveButton.click(); // Trigger klik tombol
            }
        });

        $(document).on('input', 'input[name="customer[]"]', function() {
            this.value = this.value.toUpperCase();
            validateCustomerMultiple(this);
        });

        function checkIfAnyRowValid() {
            const rows = document.querySelectorAll("#list-material tbody tr");
            let anyValid = false;

            rows.forEach(tr => {
                const kode = tr.querySelector("input[name='kode_baru_fg[]']");
                const group = tr.querySelector("select[name='id_mat_group[]']");
                const pname = tr.querySelector("input[name='product_name[]']");
                const g1 = tr.querySelector("input[name='mat_g1[]']");
                const g2 = tr.querySelector("input[name='mat_g2[]']");

                // Cek apakah semua field wajib terisi di baris tersebut
                if (
                    kode?.value.trim() &&
                    group?.value.trim() &&
                    pname?.value.trim() &&
                    g1?.value.trim() &&
                    g2?.value.trim()
                ) {
                    anyValid = true;
                }
            });

            // Enable/Disable tombol save
            const saveButton = document.getElementById("saveButton");
            if (saveButton) saveButton.disabled = !anyValid;
        }

        document.addEventListener("DOMContentLoaded", function() {
            checkIfAnyRowValid();

            // Pasang listener ke semua input terkait
            document.querySelectorAll(
                "input[name='kode_baru_fg[]'], select[name='id_mat_group[]'], input[name='product_name[]'], input[name='mat_g1[]'], input[name='mat_g2[]']"
            ).forEach(input => {
                input.addEventListener("input", checkIfAnyRowValid);
                input.addEventListener("change", checkIfAnyRowValid);
            });
        });

        document.getElementById("saveButton").addEventListener("click", function(e) {
            e.preventDefault();

            let isValid = true;
            let errorMessages = [];
            let firstInvalidEl = null;

            const rows = document.querySelectorAll("#list-material tbody tr");

            rows.forEach((tr, index) => {
                // Ambil field
                const kode = tr.querySelector("input[name='kode_baru_fg[]']");
                const group = tr.querySelector("select[name='id_mat_group[]']");
                const pname = tr.querySelector("select[name='product_name[]']");
                const g1 = tr.querySelector("select[name='mat_g1[]']");
                const g2 = tr.querySelector("select[name='mat_g2[]']");
                const g3 = tr.querySelector("select[name='mat_g3[]']");
                const length = tr.querySelector("input[name='length[]']");

                const uom = tr.querySelector("select[name='alt_uom[]']");
                const width = tr.querySelector("input[name='width[]']");
                const weight = tr.querySelector("input[name='weight[]']");
                const topLoad = tr.querySelector("input[name='top_load[]']");

                // Reset warna dulu
                [kode, group, pname, g1, g2, uom, width, weight, topLoad].forEach(el => {
                    if (el) el.classList.remove("is-invalid");
                });

                const missingFields = [];

                // Validasi wajib
                if (!kode || !kode.value.trim()) {
                    isValid = false;
                    missingFields.push("Kode FG");
                    if (kode) kode.classList.add("is-invalid");
                    if (!firstInvalidEl) firstInvalidEl = kode;
                }
                if (!group || !group.value.trim()) {
                    isValid = false;
                    missingFields.push("Group");
                    if (group) group.classList.add("is-invalid");
                    if (!firstInvalidEl) firstInvalidEl = group;
                }
                if (!pname || !pname.value.trim()) {
                    isValid = false;
                    missingFields.push("Product Name");
                    if (pname) pname.classList.add("is-invalid");
                    if (!firstInvalidEl) firstInvalidEl = pname;
                }
                if (!g1 || !g1.value.trim()) {
                    isValid = false;
                    missingFields.push("Material G1");
                    if (g1) g1.classList.add("is-invalid");
                    if (!firstInvalidEl) firstInvalidEl = g1;
                }
                if (!g2 || !g2.value.trim()) {
                    isValid = false;
                    missingFields.push("Material G2");
                    if (g2) g2.classList.add("is-invalid");
                    if (!firstInvalidEl) firstInvalidEl = g2;
                }

                if (!g3 || !g3.value.trim()) {
                    isValid = false;
                    missingFields.push("Material G3");
                    if (g3) g3.classList.add("is-invalid");
                    if (!firstInvalidEl) firstInvalidEl = g3;
                }

                const customer = tr.querySelector("input[name='customer[]']");
                if (!customer || !customer.value.trim()) {
                    isValid = false;
                    missingFields.push("Customer");
                    if (customer) customer.classList.add("is-invalid");
                    if (!firstInvalidEl) firstInvalidEl = customer;
                } else if (customer.value.length > 20) {
                    isValid = false;
                    missingFields.push("Customer (maksimal 20 karakter)");
                    if (customer) customer.classList.add("is-invalid");
                    if (!firstInvalidEl) firstInvalidEl = customer;
                }

                if (!length || !length.value.trim()) {
                    isValid = false;
                    missingFields.push("Length");
                    if (length) length.classList.add("is-invalid");
                    if (!firstInvalidEl) firstInvalidEl = length;
                } else {
                    const valLength = Number.parseFloat(String(length.value).trim().replace(',', '.'));
                    const kodeValue = kode?.value?.trim() || "";

                    if (kodeValue) {
                        const lastKode = kodeValue.slice(-1).toUpperCase();
                        const found = lengthInp.find(item => item.kode === lastKode);

                        if (isNaN(valLength) || valLength === 0) {
                            isValid = false;
                            missingFields.push("Length (harus diisi dengan angka)");
                            if (length) length.classList.add("is-invalid");
                            if (!firstInvalidEl) firstInvalidEl = length;
                        } else if (!found) {
                            isValid = false;
                            missingFields.push(`Length (kode '${lastKode}' tidak ditemukan di master)`);
                            if (length) length.classList.add("is-invalid");
                            if (!firstInvalidEl) firstInvalidEl = length;
                        } else if (valLength < found.panjang_min || valLength > found.panjang_max) {
                            isValid = false;
                            missingFields.push(
                                `Length (harus ${found.panjang_min}-${found.panjang_max} untuk kode '${lastKode}')`
                            );
                            if (length) length.classList.add("is-invalid");
                            if (!firstInvalidEl) firstInvalidEl = length;
                        }
                    }
                }

                if (!uom || !uom.value.trim()) {
                    isValid = false;
                    missingFields.push("UOM");
                    if (uom) uom.classList.add("is-invalid");
                    if (!firstInvalidEl) firstInvalidEl = uom;
                }

                // Validasi BAL/BOX/BX*/BL*
                const uomVal = uom?.value?.toUpperCase() || "";
                const isSpecialUOM = ["BAL", "BOX", "BX", "BL"].includes(uomVal) || /^BX[0-9A-Z]$/.test(
                    uomVal) || /^BL[0-9A-Z]$/.test(uomVal);

                if (isSpecialUOM) {
                    if (!width || !width.value.trim()) {
                        isValid = false;
                        missingFields.push("Width");
                        if (width) width.classList.add("is-invalid");
                        if (!firstInvalidEl) firstInvalidEl = width;
                    }
                    if (!weight || !weight.value.trim()) {
                        isValid = false;
                        missingFields.push("Weight");
                        if (weight) weight.classList.add("is-invalid");
                        if (!firstInvalidEl) firstInvalidEl = weight;
                    }
                    if (!topLoad || !topLoad.value.trim()) {
                        isValid = false;
                        missingFields.push("Top Load");
                        if (topLoad) topLoad.classList.add("is-invalid");
                        if (!firstInvalidEl) firstInvalidEl = topLoad;
                    }
                }

                if (missingFields.length > 0) {
                    errorMessages.push(`Baris ${index + 1}: ${missingFields.join(", ")}`);
                }
            });

            // Jika tidak valid, tampilkan alert
            if (!isValid) {
                Swal.fire({
                    icon: 'error',
                    title: 'Validasi Gagal!',
                    html: `Mohon lengkapi data berikut:<br><ul style="text-align:left;">` +
                        errorMessages.map(msg => `<li>${msg}</li>`).join('') +
                        `</ul>`
                });

                if (firstInvalidEl) {
                    firstInvalidEl.focus();
                }

                return;
            }

            // Submit form jika valid
            document.getElementById("{{ $dmenu }}-form").submit();
        });

        function refreshUom() {
            $('#list-material tbody tr').each(function(index) {
                let row = $(this);
                let inputNama = row.find('input[name="kode_baru_fg[]"]');
                inputNama.focus();
                // row.find('select, input').each(function() {
                //     // trigger event onchange agar function-functionnya jalan lagi
                //     $(this).trigger('change');
                // });

                handleMaterialInput(row);
                // handleLengthInput(row);
                // uomChecker(row, row.value);
            });
        }

        function validateBoxBalFieldsForRow(tr) {
            const uomSelect = tr.querySelector('select[name="alt_uom[]"]');
            const topLoadInput = tr.querySelector('input[name="top_load[]"]');
            const widthInput = tr.querySelector('input[name="width[]"]');
            const weightInput = tr.querySelector('input[name="weight[]"]');
            const saveButton = document.getElementById("saveButton");

            if (!uomSelect) return true;

            const uomValue = uomSelect.value;

            if (uomValue === "BOX" || uomValue === "BAL") {
                let isValid = true;
                let errorMessages = [];

                // Validasi Top Load
                if (!topLoadInput || !topLoadInput.value || parseFloat(topLoadInput.value) < 1) {
                    isValid = false;
                    errorMessages.push("Top Load");
                    if (topLoadInput) {
                        topLoadInput.style.borderColor = "red";
                    }
                } else if (topLoadInput) {
                    topLoadInput.style.borderColor = "#d2d6da";
                }

                if (!widthInput || !widthInput.value || parseFloat(widthInput.value) <= 0) {
                    isValid = false;
                    errorMessages.push("Width");
                    if (widthInput) {
                        widthInput.style.borderColor = "red";
                    }
                } else if (widthInput) {
                    widthInput.style.borderColor = "#d2d6da";
                }

                if (!weightInput || !weightInput.value || parseFloat(weightInput.value) <= 0) {
                    isValid = false;
                    errorMessages.push("Weight");
                    if (weightInput) {
                        weightInput.style.borderColor = "red";
                    }
                } else if (weightInput) {
                    weightInput.style.borderColor = "#d2d6da";
                }

                const td = uomSelect.closest('td');
                let errorElement = td.querySelector('.box-bal-error');
                if (!isValid) {
                    if (!errorElement) {
                        errorElement = document.createElement('div');
                        errorElement.className = 'box-bal-error';
                        errorElement.style.color = 'red';
                        errorElement.style.fontSize = '12px';
                        errorElement.style.marginTop = '5px';
                        td.appendChild(errorElement);
                    }
                    errorElement.style.display = 'block';
                } else {
                    if (errorElement) {
                        errorElement.style.display = 'none';
                    }
                }

                return isValid;
            } else {
                if (topLoadInput) topLoadInput.style.borderColor = "#d2d6da";
                if (widthInput) widthInput.style.borderColor = "#d2d6da";
                if (weightInput) weightInput.style.borderColor = "#d2d6da";

                const td = uomSelect.closest('td');
                const errorElement = td?.querySelector('.box-bal-error');
                if (errorElement) {
                    errorElement.style.display = 'none';
                }

                return true;
            }
        }

        $(document).on('input', 'input[name="top_load[]"], input[name="width[]"], input[name="weight[]"]', function() {
            const tr = this.closest('tr');
            const uomSelect = tr.querySelector('select[name="alt_uom[]"]');
            const uomValue = uomSelect?.value;

            if (uomValue === "BOX" || uomValue === "BAL") {
                validateBoxBalFieldsForRow(tr);
            }
        });
    </script>
@endsection
