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
                        {{-- check authorize edi --}}
                        @if ($authorize->edit == '1')
                            {{-- button save --}}
                            <button class="btn btn-primary mb-0" id="{{ $dmenu }}-save" data-shortcut="save-confirm"
                                onclick="event.preventDefault(); document.getElementById('{{ $dmenu }}-form').submit();"><i
                                    class="fas fa-floppy-disk me-1"> </i><span class="font-weight-bold">Simpan</button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <form role="form" method="POST" action="{{ URL::to($url_menu . '/' . $idencrypt) }}"
                        enctype="multipart/form-data" id="{{ $dmenu }}-form">
                        @csrf
                        @method('PUT')
                        <div class="card-body">
                            <p class="text-uppercase text-sm">Edit {{ $title_menu }}</p>
                            <hr class="horizontal dark mt-0">
                            <div class="row">
                                {{-- retrieve table header --}}
                                @foreach ($table_header as $header)
                                    @php
                                        $primary = false;
                                        $generateid = false;
                                        foreach ($table_primary as $p) {
                                            $primary == false
                                                ? ($p->field == $header->field
                                                    ? ($primary = true)
                                                    : ($primary = false))
                                                : '';
                                            $generateid == false
                                                ? ($p->generateid == $header->field
                                                    ? ($generateid = true)
                                                    : ($generateid = false))
                                                : '';
                                        }
                                        $header->class == 'readonly' ? ($primary = true) : '';
                                    @endphp
                                    <div class="col-md-12">
                                        <div class="form-group" name="{{ $header->field }}">
                                            {{-- display label alias on type field not hidden --}}
                                            @if ($header->type != 'hidden')
                                                <label for="example-text-input"
                                                    class="form-control-label">{{ $header->alias }}</label>
                                            @endif
                                            {{-- field type char and string --}}
                                            @if ($header->type == 'char' || $header->type == 'string')
                                                @if ($primary)
                                                    <br>
                                                    <span for="example-text-input" style="margin: 10px;"
                                                        class="form-control-label">{{ $list->{$header->field} }}</span>
                                                @endif
                                                @if ($header->field == 'kode_baru_fg')
                                                    <br>
                                                    <div class="form-control bg-light" style="cursor: not-allowed;">
                                                        {{ $list->{$header->field} }}
                                                    </div>
                                                    <input type="hidden" name="{{ $header->field }}"
                                                        value="{{ $list ? $list->{$header->field} : old($header->field) }}">
                                                @else
                                                    <input class="form-control {{ $header->class }}"
                                                        {{ $primary ? ' key=true type=hidden' : ' type=text' }}
                                                        value="{{ $list ? $list->{$header->field} : old($header->field) }}"
                                                        name="{{ $header->field }}" maxlength="{{ $header->length }}"
                                                        @if ($header->field == 'customer') oninput="validateCustomerEdit(this)" @endif>
                                                    @if ($header->field == 'customer')
                                                        <div class="customer-error-message text-danger text-xs mt-1"
                                                            style="display: none;"></div>
                                                    @endif
                                                @endif
                                                @if ($header->note != '')
                                                    <p class='text-secondary text-xs pt-1 px-1'>
                                                        {{ '*) ' . $header->note }}
                                                    </p>
                                                @endif
                                                {{-- field type email --}}
                                            @elseif ($header->type == 'email')
                                                @if ($primary)
                                                    <br>
                                                    <span for="example-text-input" style="margin: 10px;"
                                                        class="form-control-label">{{ $list->{$header->field} }}</span>
                                                @endif
                                                <input class="form-control {{ $header->class }}"
                                                    {{ $primary ? ' key=true type=hidden' : ' type=email' }}
                                                    value="{{ $list ? $list->{$header->field} : old($header->field) }}"
                                                    name="{{ $header->field }}" maxlength="{{ $header->length }}">
                                                @if ($header->note != '')
                                                    <p class='text-secondary text-xs pt-1 px-1'>
                                                        {{ '*) ' . $header->note }}
                                                    </p>
                                                @endif
                                                {{-- field type text --}}
                                            @elseif ($header->type == 'text')
                                                <textarea class="form-control" name="{{ $header->field }}" maxlength="{{ $header->length }}">{{ $list ? $list->{$header->field} : old($header->field) }}</textarea>
                                                @if ($header->note != '')
                                                    <p class='text-secondary text-xs pt-1 px-1'>
                                                        {{ '*) ' . $header->note }}
                                                    </p>
                                                @endif
                                                {{-- field type number --}}
                                            @elseif ($header->type == 'number')
                                                @if ($primary)
                                                    <br>
                                                    <span for="example-text-input" style="margin: 10px;"
                                                        class="form-control-label">
                                                        {{ $list->{$header->field} }}
                                                    </span>
                                                @endif
                                                <input class="form-control {{ $header->class }}"
                                                    {{ $primary ? 'key=true type=hidden' : 'type=number' }}
                                                    value="{{ $list ? $list->{$header->field} : old($header->field) }}"
                                                    name="{{ $header->field }}" max="{{ $header->length }}"
                                                    @if ($header->field == 'length') oninput="handleNumberChange(this, this.value)" @endif>

                                                <div class="error-message" style="display: none; color: red;"></div>
                                                <script>
                                                    document.addEventListener("DOMContentLoaded", function() {
                                                        const formGroup = document.querySelector('div[name="top_load"]');
                                                        const width = document.querySelector('div[name="width"]');
                                                        const weight = document.querySelector('div[name="weight"]');
                                                        const select = document.querySelector(
                                                            'select[name="alt_uom"]');
                                                        const length = document.querySelector('div[name="length"] input');


                                                        length.readOnly = true;
                                                        if (select.value.startsWith('BOX') ||
                                                            select.value.startsWith('BAL') ||
                                                            select.value.startsWith('BX') ||
                                                            select.value.startsWith('BL')) {
                                                            formGroup.style.display =
                                                                "block";
                                                            width.style.display =
                                                                "block";
                                                            weight.style.display =
                                                                "block";
                                                        } else {
                                                            formGroup.style.display =
                                                                "none";
                                                            width.style.display =
                                                                "none";
                                                            weight.style.display =
                                                                "none";
                                                        }

                                                        select.addEventListener('change', function() {
                                                            const rawValue = select.value;

                                                            if (rawValue === "BOX" || rawValue === "BAL") {
                                                                formGroup.style.display =
                                                                    "block"; // Menampilkan grup form
                                                                width.style.display =
                                                                    "block";
                                                                weight.style.display =
                                                                    "block";
                                                            } else {
                                                                formGroup.style.display =
                                                                    "none"; // Menyembunyikan grup form
                                                                width.style.display =
                                                                    "none";
                                                                weight.style.display =
                                                                    "none";
                                                            }
                                                        });

                                                        let inputElement = document.querySelector("input[name='kode_baru_fg']");
                                                        let inputElements2;
                                                        inputElements2 = inputElement.value;

                                                        inputElement.addEventListener("input", function() {
                                                            inputElements2 = inputElement.value;
                                                        });

                                                        function handleNumberChange(inputElement, rawValue) {
                                                            const ranges = {
                                                                'A': [0, 249],
                                                                'B': [250, 499],
                                                                'C': [500, 749],
                                                                'D': [750, 999],
                                                                'E': [1000, 1499],
                                                                'F': [1500, 1999],
                                                                'G': [2000, 2499],
                                                                'H': [2500, 2999],
                                                                'I': [3000, 3499],
                                                                'J': [3500, 3999],
                                                                'K': [4000, 4499],
                                                                'L': [4500, 4999],
                                                                'M': [5000, 5999],
                                                                'N': [6000, 6999],
                                                                'O': [7000, 7999],
                                                                'P': [8000, 8999],
                                                                'Q': [9000, 9999],
                                                                'R': [10000, 10999],
                                                                'S': [11000, 11999],
                                                                'T': [12000, 12999],
                                                                'U': [13000, 13999],
                                                                'V': [14000, 14999],
                                                                'W': [15000, 16999],
                                                                'X': [17000, 18999],
                                                            };

                                                            const messageElement = inputElement.nextElementSibling;
                                                            messageElement.style.display = "none"; // Hide message initially

                                                            // Check if the FG code is filled
                                                            if (inputElements2 === undefined || inputElements2 === null ||
                                                                inputElements2.trim() === "") {
                                                                messageElement.textContent = "Kode FG masih belum terisi!!";
                                                                messageElement.style.color = "red";
                                                                messageElement.style.display = "block"; // Show the message
                                                                document.getElementById("{{ $dmenu }}-save").disabled = true;
                                                                return;
                                                            }

                                                            let kodeFGValue = inputElements2.substring(inputElements2.length -
                                                                1).toUpperCase();

                                                            // Check if kodeFGValue matches the valid range (A-X)
                                                            if (!kodeFGValue.match(/[A-X]/)) {
                                                                messageElement.textContent =
                                                                    "Kode akhir FG Tidak sesuai dengan ketentuan";
                                                                messageElement.style.color = "red";
                                                                messageElement.style.display = "block";
                                                                document.getElementById("{{ $dmenu }}-save").disabled = true;
                                                                return;
                                                            }

                                                            // Check if the rawValue is a valid number
                                                            if (rawValue === undefined || rawValue === null || isNaN(parseInt(
                                                                    rawValue, 10))) {
                                                                messageElement.textContent = "Masukkan nilai yang valid!";
                                                                messageElement.style.color = "red";
                                                                messageElement.style.display = "block";
                                                                return;
                                                            }

                                                            const value = parseInt(rawValue);

                                                            // Check if value is within the acceptable range for the kodeFGValue
                                                            if (value >= ranges[kodeFGValue][0] && value <= ranges[kodeFGValue][
                                                                    1
                                                                ]) {
                                                                messageElement.style.display =
                                                                    "none"; // Hide the message if valid
                                                                document.getElementById("{{ $dmenu }}-save").disabled = false;
                                                                return;
                                                            } else {
                                                                messageElement.textContent =
                                                                    `Nilai tidak sesuai dengan range code, yaitu : ${ranges[kodeFGValue][0]} - ${ranges[kodeFGValue][1]}`;
                                                                messageElement.style.color = "red";
                                                                messageElement.style.display =
                                                                    "block"; // Show the error message
                                                                document.getElementById("{{ $dmenu }}-save").disabled = true;
                                                                return;
                                                            }
                                                        }

                                                        // Attach the function globally (if not already defined)
                                                        window.handleNumberChange = handleNumberChange;
                                                    });
                                                </script>

                                                @if ($header->note != '')
                                                    <p class='text-secondary text-xs pt-1 px-1'>
                                                        {{ '*) ' . $header->note }}
                                                    </p>
                                                @endif

                                                {{-- field type currency --}}
                                            @elseif ($header->type == 'currency')
                                                @if ($primary)
                                                    <br>
                                                    <span for="example-text-input" style="margin: 10px;"
                                                        class="form-control-label">{{ $list->{$header->field} }}</span>
                                                @endif
                                                <input class="form-control {{ $header->class }}"
                                                    {{ $primary ? ' key=true type=hidden' : ' type=number' }}
                                                    value="{{ $list ? $list->{$header->field} : old($header->field) }}"
                                                    name="{{ $header->field }}" max="{{ $header->length }}">
                                                @if ($header->note != '')
                                                    <p class='text-secondary text-xs pt-1 px-1'>
                                                        {{ '*) ' . $header->note }}
                                                    </p>
                                                @endif
                                                {{-- field type password --}}
                                            @elseif ($header->type == 'password')
                                                <div class="flex flex-col mb-2 input-group pass">
                                                    <input class="form-control {{ $header->class }}"
                                                        {{ $primary ? ' key=true type=hidden' : ($header->filter == '1' ? ' type=password' : ' type=hidden') }}
                                                        value="{{ $list ? '' : $header->default }}"
                                                        name="{{ $header->field }}" max="{{ $header->length }}">
                                                    <span class="input-group-text" id="button-addon"
                                                        style="border-color:#d2d6da;"><i class="fas fa-eye showpass"
                                                            style="cursor: pointer;"></i></span>
                                                </div>
                                                <p class='text-primary text-xs pt-1'>Default Password :
                                                    <b>{{ $header->default }}</b>
                                                </p>
                                                {{-- field type file --}}
                                            @elseif ($header->type == 'file')
                                                <input class="form-control {{ $header->class }}" type="file"
                                                    id="{{ $header->field }}edit"
                                                    value="{{ $list ? $list->{$header->field} : old($header->field) }}"
                                                    name="{{ $header->field }}">
                                                <p class='text-info text-xs pt-1 px-1 mb-1'>
                                                    {{ $list ? $list->{$header->field} : old($header->field) }}
                                                </p>
                                                <p class='text-primary text-xs pt-3 mb-0'>Maksimal Size :
                                                    <b>{{ $header->length }} KB</b>
                                                </p>
                                                @if ($header->note != '')
                                                    <p class='text-primary text-xs pt-1'>
                                                        {{ $header->note }}
                                                    </p>
                                                @else
                                                    <p class='text-primary text-xs pt-1'>Format File :
                                                        <b>pdf,xls,xlsx</b>
                                                    </p>
                                                @endif
                                                {{-- field type date --}}
                                            @elseif ($header->type == 'date')
                                                @if ($primary)
                                                    <br>
                                                    <span for="example-text-input" style="margin: 10px;"
                                                        class="form-control-label">{{ $list->{$header->field} }}</span>
                                                @endif
                                                <input class="form-control {{ $header->class }}"
                                                    {{ $primary ? ' key=true type=hidden' : ' type=date' }}
                                                    value="{{ $list ? $list->{$header->field} : old($header->field) }}"
                                                    name="{{ $header->field }}">
                                                @if ($header->note != '')
                                                    <p class='text-secondary text-xs pt-1 px-1'>
                                                        {{ '*) ' . $header->note }}
                                                    </p>
                                                @endif
                                                {{-- field type hidden --}}
                                            @elseif ($header->type == 'hidden')
                                                <input class="form-control {{ $header->class }}" type="hidden"
                                                    value="{{ $header->default }}" name="{{ $header->field }}"
                                                    max="{{ $header->length }}">
                                                {{-- field type search --}}
                                            @elseif ($header->type == 'search')
                                                <div class="flex flex-col mb-2 input-group">
                                                    <input {{ $primary ? ' key=true type=hidden' : ' type=text' }}
                                                        name="{{ $header->field }}"
                                                        class="form-control {{ $header->class }}"
                                                        value="{{ $list ? $list->{$header->field} : old($header->field) }}">
                                                    <span class="input-group-text bg-primary text-light"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#searchModal{{ $header->field }}"
                                                        style="border-color:#d2d6da;border-left:3px solid #d2d6da;cursor: pointer;"><i
                                                            class="fas fa-search"></i></span>
                                                </div>
                                                <!-- Modal -->
                                                <div class="modal fade" id="searchModal{{ $header->field }}"
                                                    tabindex="-1" role="dialog" aria-labelledby="searchModalLabel"
                                                    aria-hidden="true">
                                                    <div class="modal-dialog modal-dialog-centered" role="document">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="searchModalLabel">
                                                                    List Data
                                                                </h5>
                                                                <button type="button" class="btn-close"
                                                                    data-bs-dismiss="modal" aria-label="Close">
                                                                    <span aria-hidden="true">&times;</span>
                                                                </button>
                                                            </div>
                                                            @if ($header->query != '')
                                                                @php
                                                                    $table_result = DB::select($header->query);
                                                                @endphp
                                                            @endif
                                                            <div class="modal-body">
                                                                <table class="table display"
                                                                    id="list_{{ $dmenu }}">
                                                                    @if ($table_result)
                                                                        <thead class="thead-light"
                                                                            style="background-color: #00b7bd4f;">
                                                                            <tr>
                                                                                <th width="20px">Action</th>
                                                                                @foreach ($table_result as $result)
                                                                                    @php
                                                                                        $sAsArray = array_keys(
                                                                                            (array) $result,
                                                                                        );
                                                                                    @endphp
                                                                                @endforeach
                                                                                @foreach ($sAsArray as $modal_h)
                                                                                    <th>{{ $modal_h }}</th>
                                                                                @endforeach
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            @foreach ($table_result as $modal_d)
                                                                                <tr>
                                                                                    @foreach ($table_result as $result)
                                                                                        @php
                                                                                            $field = array_keys(
                                                                                                (array) $result,
                                                                                            );
                                                                                        @endphp
                                                                                    @endforeach
                                                                                    <td width="20px"><span
                                                                                            class="btn badge bg-primary badge-lg"
                                                                                            onclick="select_modal('{{ $modal_d->{$field[0]} }}')"><i
                                                                                                class="bi bi-check-circle me-1"></i>
                                                                                            Select</span>
                                                                                    </td>
                                                                                    @foreach ($field as $header_field)
                                                                                        @php
                                                                                            $string = $header_field;
                                                                                        @endphp
                                                                                        <td
                                                                                            class="text-sm font-weight-normal">
                                                                                            {{ $modal_d->$string }}
                                                                                        </td>
                                                                                    @endforeach
                                                                                </tr>
                                                                            @endforeach
                                                                        </tbody>
                                                                    @endif
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                @if ($header->note != '')
                                                    <p class='text-secondary text-xs pt-1 px-1'>
                                                        {{ '*) ' . $header->note }}
                                                    </p>
                                                @endif
                                                <script>
                                                    function select_modal(id, name) {
                                                        $('input[name="{{ $header->field }}"]').val(id);
                                                        $('#searchModal{{ $header->field }}').modal('hide');
                                                    }
                                                </script>
                                                {{-- field type image --}}
                                            @elseif ($header->type == 'image')
                                                <div class="col-sm-auto">
                                                    <div class="position-relative">
                                                        <div>
                                                            <label for="file-input" style="left: -5px !important;"
                                                                id="{{ $header->field }}edit"
                                                                class="btn btn-xxl btn-icon-only bg-gradient-primary position-absolute bottom-0 mb-n2">
                                                                <i class="fa fa-pen top-0" data-bs-toggle="tooltip"
                                                                    data-bs-placement="top" title=""
                                                                    aria-hidden="true" data-bs-original-title="Edit Image"
                                                                    aria-label="Edit Image"></i>
                                                                <span class="sr-only">Edit Image</span>
                                                            </label>
                                                            <span
                                                                class="h-12 w-12 rounded-full overflow-hidden bg-gray-100">
                                                                <img src="{{ asset('/storage' . '/' . $list->{$header->field}) }}"
                                                                    id="{{ $header->field }}preview" alt="image"
                                                                    data-bs-toggle="modal" data-bs-target="#imageModal"
                                                                    class="w-30 border-radius-lg shadow-sm">
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <input class="form-control {{ $header->class }}" type="file"
                                                    value="{{ $list ? $list->{$header->field} : old($header->field) }}"
                                                    id="{{ $header->field }}" name="{{ $header->field }}"
                                                    style="display: none;">
                                                <p class='text-primary text-xs pt-3 mb-0'>Maksimal Size :
                                                    <b>{{ $header->length }} KB</b>
                                                </p>
                                                @if ($header->note != '')
                                                    <p class='text-primary text-xs pt-1'>
                                                        {{ $header->note }}
                                                    </p>
                                                @else
                                                    <p class='text-primary text-xs pt-1'>Format Image :
                                                        <b>PNG,JPG,JPEG</b>
                                                    </p>
                                                @endif
                                                <!-- Modal -->
                                                <div class="modal fade" id="imageModal" tabindex="-1" role="dialog"
                                                    aria-labelledby="imageModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog modal-dialog-centered" role="document">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="imageModalLabel">Preview Image
                                                                </h5>
                                                                <button type="button" class="btn-close"
                                                                    data-bs-dismiss="modal" aria-label="Close">
                                                                    <span aria-hidden="true">&times;</span>
                                                                </button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <img src="{{ asset('/storage' . '/' . $list->{$header->field}) }}"
                                                                    alt="image"
                                                                    class="w-100 border-radius-lg shadow-sm">
                                                            </div>
                                                            <div class="modal-footer">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <script>
                                                    {
                                                        {
                                                            $header - > field
                                                        }
                                                    }.onchange = evt => {
                                                        const [file] = {
                                                            {
                                                                $header - > field
                                                            }
                                                        }.files
                                                        if (file) {
                                                            {
                                                                {
                                                                    $header - > field.
                                                                    'preview'
                                                                }
                                                            }.src = URL.createObjectURL(file)
                                                        }
                                                    }
                                                    $('#{{ $header->field }}edit').click(function() {
                                                        $('input[name="{{ $header->field }}"]').click();

                                                    });
                                                </script>
                                                {{-- field type enum --}}
                                            @elseif ($header->type == 'enum')
                                                @if ($primary)
                                                    @if ($header->query == '')
                                                        <br>
                                                        <span for="example-text-input" style="margin: 10px;"
                                                            class="form-control-label">{{ $list->{$header->field} == '0' ? 'Belum Upload' : ($list->{$header->field} == '1' ? 'Sudah Upload' : ($list->{$header->field} == '2' ? 'Sudah Inspect' : $list->{$header->field})) }}</span>
                                                    @else
                                                        <br>
                                                        <span for="example-text-input" style="margin: 10px;"
                                                            class="form-control-label">{{ $list->{$header->field} }}</span>
                                                    @endif
                                                @elseif ($generateid)
                                                    @if ($header->query == '')
                                                        <br>
                                                        <span for="example-text-input" style="margin: 10px;"
                                                            class="form-control-label">{{ $list->{$header->field} == '0' ? 'Belum Upload' : ($list->{$header->field} == '1' ? 'Sudah Upload' : ($list->{$header->field} == '2' ? 'Sudah Inspect' : $list->{$header->field})) }}</span>
                                                    @else
                                                        <br>
                                                        <span for="example-text-input" style="margin: 10px;"
                                                            class="form-control-label">{{ $list->{$header->field} }}</span>
                                                    @endif
                                                @endif

                                                {{-- ADDED: Check if field is alt_uom, make it disabled with hidden input backup --}}
                                                @if ($header->field == 'alt_uom')
                                                    <select class="form-select {{ $header->class }} bg-light"
                                                        name="{{ $header->field }}_display" disabled
                                                        style="cursor: not-allowed;"
                                                        {{ $primary ? ' key=true style=display:none' : ($generateid ? ' style=display:none' : '') }}>
                                                        @if ($header->query == '')
                                                            <option value=""></option>
                                                            <option value={{ $list->{$header->field} }} selected></option>
                                                        @endif
                                                        @if ($header->query != '')
                                                            @php
                                                                $data_query = DB::select($header->query);
                                                                $isSelected = false;
                                                            @endphp

                                                            @foreach ($data_query as $q)
                                                                <?php $sAsArray = array_values((array) $q); ?>
                                                                @if ($sAsArray[0] == $list->{$header->field})
                                                                    @php $isSelected = true; @endphp
                                                                @endif
                                                            @endforeach

                                                            @if (!$isSelected)
                                                                <option value="{{ $list->{$header->field} }}" selected
                                                                    readonly>
                                                                    {{ $list->{$header->field} }}
                                                                </option>
                                                            @else
                                                                <option value=""></option>
                                                                @foreach ($data_query as $q)
                                                                    <?php $sAsArray = array_values((array) $q); ?>
                                                                    <option value="{{ $sAsArray[0] }}"
                                                                        {{ $sAsArray[0] == $list->{$header->field} ? 'selected' : '' }}>
                                                                        {{ $sAsArray[1] ?? $sAsArray[0] }}
                                                                    </option>
                                                                @endforeach
                                                            @endif
                                                        @endif
                                                    </select>
                                                    {{-- Hidden input untuk mengirim value alt_uom saat submit --}}
                                                    <input type="hidden" name="{{ $header->field }}"
                                                        value="{{ $list->{$header->field} }}">
                                                @else
                                                    {{-- Field enum lainnya tetap editable --}}
                                                    <select class="form-select {{ $header->class }}"
                                                        name="{{ $header->field }}"
                                                        {{ $primary ? ' key=true style=display:none' : ($generateid ? ' style=display:none' : '') }}>
                                                        @if ($header->query == '')
                                                            <option value=""></option>
                                                            <option value={{ $list->{$header->field} }} selected></option>
                                                        @endif
                                                        @if ($header->query != '')
                                                            @php
                                                                $data_query = DB::select($header->query);
                                                                $isSelected = false;
                                                            @endphp

                                                            @foreach ($data_query as $q)
                                                                <?php $sAsArray = array_values((array) $q); ?>
                                                                @if ($sAsArray[0] == $list->{$header->field})
                                                                    @php $isSelected = true; @endphp
                                                                @endif
                                                            @endforeach

                                                            @if (!$isSelected)
                                                                <option value="{{ $list->{$header->field} }}" selected
                                                                    readonly>
                                                                    {{ $list->{$header->field} }}
                                                                </option>
                                                            @else
                                                                <option value=""></option>
                                                                @foreach ($data_query as $q)
                                                                    <?php $sAsArray = array_values((array) $q); ?>
                                                                    <option value="{{ $sAsArray[0] }}"
                                                                        {{ $sAsArray[0] == $list->{$header->field} ? 'selected' : '' }}>
                                                                        {{ $sAsArray[1] ?? $sAsArray[0] }}
                                                                    </option>
                                                                @endforeach
                                                            @endif
                                                        @endif
                                                    </select>
                                                @endif

                                                @if ($header->note != '')
                                                    <p class='text-secondary text-xs pt-1 px-1'>
                                                        {{ '*) ' . $header->note }}
                                                    </p>
                                                @endif
                                                <script>
                                                    $(this).val('{{ $list->{$header->field} }}')
                                                </script>
                                            @endif
                                            @error($header->field)
                                                <p class='text-danger text-xs pt-1'> {{ $message }} </p>
                                            @enderror
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <hr class="horizontal dark">
                        </div>
                        <div class="card-footer align-items-center pt-0 pb-2">

                        </div>
                    </form>
                </div>
            </div>
        </div>


    </div>

    {{-- check flag js on dmenu --}}
    @if ($jsmenu == '1')
        @if (view()->exists("js.{$dmenu}"))
            @push('addjs')
                {{-- file js in folder (resources/views/js) --}}
                @include('js.' . $dmenu);
            @endpush
        @else
            @push('addjs')
                <script>
                    Swal.fire({
                        title: 'JS Not Found!!',
                        text: 'Please Create File JS',
                        icon: 'error',
                        confirmButtonColor: '#028284'
                    });
                </script>
            @endpush
        @endif
    @endif
@endsection
@push('js')
    <script>
        $(document).ready(function() {});

        function validateCustomerEdit(inputElement) {
            const value = inputElement.value;
            const maxLength = 20;
            
            let messageElement = inputElement.nextElementSibling;
            
            if (!messageElement || !messageElement.classList.contains('customer-error-message')) {
                messageElement = inputElement.parentElement.querySelector('.customer-error-message');
            }
            
            if (!messageElement) {
                messageElement = document.createElement('p');
                messageElement.className = 'customer-error-message text-danger text-xs mt-1';
                messageElement.style.display = 'none';
                inputElement.parentElement.appendChild(messageElement);
            }
            
            const formGroup = inputElement.closest('.form-group');
            let counterElement = formGroup ? formGroup.querySelector('.customer-counter') : null;
            
            if (!counterElement && formGroup) {
                counterElement = document.createElement('small');
                counterElement.className = 'customer-counter';
                counterElement.style.float = 'right';
                counterElement.style.fontSize = '11px';
                counterElement.style.marginTop = '3px';
                
                const label = formGroup.querySelector('label');
                if (label) {
                    label.style.display = 'flex';
                    label.style.justifyContent = 'space-between';
                    label.appendChild(counterElement);
                }
            }
            
            const saveBtn = document.getElementById("{{ $dmenu }}-save");
            
            inputElement.classList.remove("is-invalid");
            messageElement.style.display = "none";
            
            if (counterElement) {
                counterElement.textContent = `${value.length}/${maxLength}`;
            }
            
            if (value.length > maxLength) {
                messageElement.textContent = `Customer tidak boleh lebih dari ${maxLength} karakter!`;
                messageElement.style.display = "block";
                
                inputElement.classList.add("is-invalid");
                inputElement.style.borderColor = "red";
                inputElement.style.borderWidth = "1px";
                
                if (counterElement) {
                    counterElement.style.color = 'red';
                }
                
                if (saveBtn) {
                    saveBtn.disabled = true;
                    saveBtn.style.opacity = "0.5";
                    saveBtn.style.cursor = "not-allowed";
                }
                
            } else {
                messageElement.style.display = "none";
                inputElement.style.borderColor = "#d2d6da";
                inputElement.style.borderWidth = "1px";
                
                if (counterElement) {
                    if (value.length >= maxLength - 2) {
                        counterElement.style.color = 'orange';

                    } else {
                        counterElement.style.color = '#6c757d';
                        counterElement.style.fontWeight = 'normal';
                    }
                }
                
                if (saveBtn) {
                    const otherErrors = document.querySelectorAll('.customer-error-message');
                    let hasOtherError = false;
                    
                    otherErrors.forEach(function(errorMsg) {
                        if (errorMsg !== messageElement && errorMsg.style.display === 'block') {
                            hasOtherError = true;
                        }
                    });
                    
                    if (!hasOtherError) {
                        saveBtn.disabled = false;
                        saveBtn.style.opacity = "1";
                        saveBtn.style.cursor = "pointer";
                    }
                }
            }
        }

        document.addEventListener("DOMContentLoaded", function() {
            const customerInput = document.querySelector('input[name="customer"]');
            
            if (customerInput) {
                customerInput.removeAttribute('maxlength');
                
                customerInput.addEventListener('input', function() {
                    validateCustomerEdit(this);
                });
                
                customerInput.addEventListener('blur', function() {
                    validateCustomerEdit(this);
                });
                
                if (customerInput.value) {
                    validateCustomerEdit(customerInput);
                }
            }
        });
    </script>
@endpush
