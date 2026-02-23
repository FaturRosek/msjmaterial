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
                            <button class="btn btn-primary mb-0" id="saveButton" data-shortcut="save-confirm"
                                onclick="event.preventDefault(); document.getElementById('{{ $dmenu }}-form').submit();"><i
                                    class="fas fa-floppy-disk me-1"> </i><span class="font-weight-bold">Simpan</button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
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
        document.addEventListener("DOMContentLoaded", function() {
            const formGroup = document.querySelector('div[name="top_load"]');
            const width = document.querySelector('div[name="width"]');
            const weight = document.querySelector('div[name="weight"]');

            const select = document.querySelector(
                'select[name="alt_uom"]');

            if (select.value === "BOX" || select.value === "BAL" || select.value ===
                "BX" || select.value === "BL") {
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
            let inputElements = document.querySelector(
                "input[name='kode_baru_fg']");
            let inputElements2;
            inputElements.addEventListener("input", function() {
                inputElements2 = inputElements.value;
            });

            document.querySelector("input[name='kode_baru_fg']").onchange =
                function() {
                    setSelectValue(document.querySelector("select[name='alt_uom']"),
                        "");
                    setSelectValue(document.querySelector("input[name='length']"),
                        "");

                };

            document.querySelector("input[name='length']").nextElementSibling.style
                .display

            function handleNumberChange(inputElement, rawValue) {
                setSelectValue(document.querySelector(
                        "select[name='alt_uom']"),
                    "")
                document.querySelector("select[name='alt_uom']").nextElementSibling
                    .style.display = 'none';
                document.querySelector('div[name="top_load"]').style.display =
                    "none";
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

                if (inputElements2 === undefined || inputElements2 === null) {
                    messageElement.textContent = "Kode FG masih belum terisi!!";
                    messageElement.style.color = "red";
                    messageElement.style.display = "block"; // Show the message
                    document.getElementById("saveButton").disabled = true;
                    return;
                }

                let kodeFGValue = inputElements2.substring(inputElements2.length -
                    1, inputElements2.length).toUpperCase();

                if (!kodeFGValue.match(/[A-X]/)) {
                    messageElement.textContent =
                        "Kode akhir FG Tidak sesuai dengan ketentuan";
                    messageElement.style.color = "red";
                    messageElement.style.display = "block";
                    document.getElementById("saveButton").disabled = true;
                    return;
                }

                if (rawValue === undefined || rawValue === null || isNaN(parseInt(
                        rawValue, 10))) {
                    messageElement.textContent = "Masukkan nilai yang valid!";
                    messageElement.style.color = "red";
                    messageElement.style.display = "block";
                    return;
                }

                const value = parseInt(rawValue);

                if (value >= ranges[kodeFGValue][0] && value <= ranges[kodeFGValue][
                        1
                    ]) {
                    messageElement.style.display =
                        "none"; // Hide the message if valid
                    document.getElementById("saveButton").disabled = false;
                    return
                } else {
                    messageElement.textContent =
                        `Nilai tidak sesuai dengan range code, yaitu : ${ranges[kodeFGValue][0]} - ${ranges[kodeFGValue][1]}`;
                    messageElement.style.color = "red";
                    messageElement.style.display =
                        "block"; // Show the error message
                    document.getElementById("saveButton").disabled = true;
                    return;
                }
            }

            const kodeFGInput = document.querySelector('input[name="kode_baru_fg"]');
            const idMatGroupSelect = document.querySelector('select[name="id_mat_group"]');
            const productSelect = document.querySelector('select[name="product_name"]');

            if (kodeFGInput) {
                kodeFGInput.addEventListener('input', function() {
                    const value = this.value.toUpperCase();
                    if (value.length >= 4) {
                        const ptoCheck = value.substring(1, 4);

                        if (ptoCheck === 'PT0') {
                            // Set ID Material Group ke 'SS'
                            if (idMatGroupSelect) {
                                setSelectValue(idMatGroupSelect, 'SS');
                                idMatGroupSelect.dispatchEvent(new Event('change'));

                                setTimeout(() => {
                                    if (productSelect) {
                                        const options = Array.from(productSelect.options);
                                        const sapSheetOption = options.find(opt =>
                                            opt.value === 'SAP SHEET' ||
                                            opt.value.toUpperCase() === 'SAP SHEET' ||
                                            opt.textContent.toUpperCase().includes('SAP SHEET')
                                        );

                                        if (sapSheetOption) {
                                            productSelect.value = sapSheetOption.value;
                                            productSelect.dispatchEvent(new Event('change'));

                                            console.log('Product set to:', sapSheetOption.value);
                                        } else {
                                            console.log(
                                                'SAP SHEET option not found. Available options:',
                                                options.map(o => o.value));
                                        }
                                    }
                                }, 300);
                            }
                        }
                    }
                });
            }


            // Attach the function globally (if not already defined)
            window.handleNumberChange = handleNumberChange;

        });


        function setSelectValue(element, value) {
            if (element.tagName === 'SELECT') {
                const optionExists = Array.from(element.options).some(option => option.value === value);

                if (!optionExists) {
                    const newOption = document.createElement('option');
                    newOption.value = value;
                    newOption.textContent = value;
                    element.appendChild(newOption);
                }

                element.value = value;
            } else if (element.tagName === 'INPUT') {
                element.value = value;
            }
        }

        function materialCheck() {
            var tableDetail = JSON.parse(`{!! json_encode($table_detail) !!}`);
            console.log("hai");
            const kode_baru_fg = document.querySelector("input[name='kode_baru_fg']").value;
            const messageElement = document.querySelector("input[name='kode_baru_fg']").nextElementSibling;
            messageElement.style.display = "none";
            if (kode_baru_fg === undefined || kode_baru_fg === null) {
                messageElement.textContent = "Kode FG masih belum terisi!!";
                messageElement.style.color = "red";
                messageElement.style.display = "block";
                document.getElementById("saveButton").disabled = true;
                return;
            }
            if (kode_baru_fg.length < 29) {
                messageElement.textContent = "Kode FG minimal 29 Karakter";
                messageElement.style.color = "red";
                messageElement.style.display = "block";
                document.getElementById("saveButton").disabled = true;
                return;
            } else {

                const url = @json(env('API_ALT_UOM')) + kode_baru_fg;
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

                        let text = "(";
                        for (let i = 0; i < combined.length; i++) {
                            const item = combined[i];
                            text += item.MEINH + ":" + item.LAENG;
                            if (i === combined.length - 1) {
                                text += ")";
                            } else {
                                text += ",  ";
                            }
                        }
                        if (text == '(') {
                            messageElement.textContent = "✓ Material baru";
                            messageElement.style.color = "green";
                        } else {
                            messageElement.textContent = text;
                            messageElement.style.color = "red";
                        }
                        messageElement.style.display = "block";
                        return;
                    })
                    .catch(error => {
                        console.error('Error fetching data:', error);
                    });

            }

        }

        function validateCustomer(inputElement) {
            const value = inputElement.value;
            const maxLength = 20;

            let messageElement = inputElement.nextElementSibling;

            if (!messageElement || !messageElement.classList.contains('error-message')) {
                messageElement = inputElement.parentElement.querySelector('.error-message');
            }

            const saveBtn = document.getElementById("saveButton");

            if (value.length > maxLength) {
                if (messageElement) {
                    messageElement.textContent =
                        `Customer tidak boleh lebih dari ${maxLength} karakter!`;
                    messageElement.style.color = "red";
                    messageElement.style.display = "block";
                    messageElement.style.marginTop = "1px";
                    messageElement.setAttribute('data-active-error', 'true');
                }

                if (saveBtn) {
                    saveBtn.disabled = true;
                    saveBtn.style.opacity = "0.5";
                    saveBtn.style.cursor = "not-allowed";
                }

                inputElement.style.borderColor = "red";
                inputElement.style.borderWidth = "1px";

            } else {
                if (messageElement) {
                    messageElement.style.display = "none";
                    messageElement.removeAttribute('data-active-error');
                }

                inputElement.style.borderColor = "#d2d6da";
                inputElement.style.borderWidth = "1px";

                if (saveBtn) {
                    setTimeout(function() {
                        const allErrorMessages = document.querySelectorAll(
                            '.error-message[data-active-error="true"]');

                        if (allErrorMessages.length === 0) {
                            saveBtn.disabled = false;
                            saveBtn.style.opacity = "1";
                            saveBtn.style.cursor = "pointer";
                        }
                    }, 50);
                }
            }

            updateCharacterCounter(inputElement, value.length, maxLength);
        }

        function updateCharacterCounter(inputElement, currentLength, maxLength) {
            const formGroup = inputElement.closest('.form-group');
            if (!formGroup) return;

            let counter = formGroup.querySelector('.char-counter');

            if (!counter) {
                counter = document.createElement('small');
                counter.className = 'char-counter';
                counter.style.float = 'right';
                counter.style.fontSize = '12px';
                counter.style.marginTop = '5px';

                const label = formGroup.querySelector('label');
                if (label) {
                    label.style.display = 'flex';
                    label.style.justifyContent = 'space-between';
                    label.appendChild(counter);
                }
            }

            counter.textContent = `${currentLength}/${maxLength}`;

            if (currentLength > maxLength) {
                counter.style.color = 'red';
                counter.style.fontWeight = 'bold';
            } else if (currentLength >= maxLength - 2) {
                counter.style.color = 'orange';
                counter.style.fontWeight = 'bold';
            } else {
                counter.style.color = '#6c757d';
                counter.style.fontWeight = 'normal';
            }
        }

        document.addEventListener("DOMContentLoaded", function() {
            const customerInput = document.querySelector('input[name="customer"]');

            if (customerInput) {
                customerInput.removeAttribute('maxlength');

                customerInput.addEventListener('input', function() {
                    validateCustomer(this);
                });
            }
        });

        document.addEventListener("DOMContentLoaded", function() {
            const selectUom = document.querySelector('select[name="alt_uom"]');
            const topLoadDiv = document.querySelector('div[name="top_load"]');
            const widthDiv = document.querySelector('div[name="width"]');
            const weightDiv = document.querySelector('div[name="weight"]');
            const saveButton = document.getElementById("saveButton");

            function validateBoxBalFields() {
                const uomValue = selectUom.value;

                if (uomValue === "BOX" || uomValue === "BAL") {
                    const topLoadInput = document.querySelector('input[name="top_load"]');
                    const widthInput = document.querySelector('input[name="width"]');
                    const weightInput = document.querySelector('input[name="weight"]');

                    let isValid = true;
                    let errorMessages = [];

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

                    let errorElement = selectUom.parentElement.querySelector('.box-bal-error');
                    if (!isValid) {
                        if (!errorElement) {
                            errorElement = document.createElement('div');
                            errorElement.className = 'box-bal-error';
                            errorElement.style.color = 'red';
                            errorElement.style.fontSize = '12px';
                            errorElement.style.marginTop = '5px';
                            selectUom.parentElement.appendChild(errorElement);
                        }
                        errorElement.textContent =
                            `Untuk UOM ${uomValue}, wajib mengisi: ${errorMessages.join(', ')}`;
                        errorElement.style.display = 'block';
                    } else {
                        if (errorElement) {
                            errorElement.style.display = 'none';
                        }
                    }

                    if (saveButton) {
                        saveButton.disabled = !isValid;
                        saveButton.style.opacity = isValid ? "1" : "0.5";
                        saveButton.style.cursor = isValid ? "pointer" : "not-allowed";
                    }

                    return isValid;
                } else {
                    const topLoadInput = document.querySelector('input[name="top_load"]');
                    const widthInput = document.querySelector('input[name="width"]');
                    const weightInput = document.querySelector('input[name="weight"]');

                    if (topLoadInput) topLoadInput.style.borderColor = "#d2d6da";
                    if (widthInput) widthInput.style.borderColor = "#d2d6da";
                    if (weightInput) weightInput.style.borderColor = "#d2d6da";

                    const errorElement = selectUom.parentElement.querySelector('.box-bal-error');
                    if (errorElement) {
                        errorElement.style.display = 'none';
                    }

                    return true;
                }
            }

            if (selectUom) {
                selectUom.addEventListener('change', function() {
                    const rawValue = selectUom.value;

                    const topLoadInput = document.querySelector('input[name="top_load"]');
                    const widthInput = document.querySelector('input[name="width"]');
                    const weightInput = document.querySelector('input[name="weight"]');

                    if (topLoadInput) {
                        topLoadInput.value = '';
                        topLoadInput.style.borderColor = "#d2d6da";
                    }
                    if (widthInput) {
                        widthInput.value = '';
                        widthInput.style.borderColor = "#d2d6da";
                    }
                    if (weightInput) {
                        weightInput.value = '';
                        weightInput.style.borderColor = "#d2d6da";
                    }

                    if (rawValue === "BOX" || rawValue === "BAL") {
                        topLoadDiv.style.display = "block";
                        widthDiv.style.display = "block";
                        weightDiv.style.display = "block";

                        validateBoxBalFields();
                    } else {
                        topLoadDiv.style.display = "none";
                        widthDiv.style.display = "none";
                        weightDiv.style.display = "none";

                        const errorElement = selectUom.parentElement.querySelector('.box-bal-error');
                        if (errorElement) {
                            errorElement.style.display = 'none';
                        }

                        if (saveButton) {
                            saveButton.disabled = false;
                            saveButton.style.opacity = "1";
                            saveButton.style.cursor = "pointer";
                        }
                    }
                });
            }

            const fieldsToWatch = ['top_load', 'width', 'weight'];
            fieldsToWatch.forEach(fieldName => {
                const input = document.querySelector(`input[name="${fieldName}"]`);
                if (input) {
                    input.addEventListener('input', function() {
                        const uomValue = selectUom.value;
                        if (uomValue === "BOX" || uomValue === "BAL") {
                            validateBoxBalFields();
                        }
                    });
                }
            });

            if (selectUom && (selectUom.value === "BOX" || selectUom.value === "BAL")) {
                topLoadDiv.style.display = "block";
                widthDiv.style.display = "block";
                weightDiv.style.display = "block";
                validateBoxBalFields();
            }
        });


        function uomChecker(inputElement, rawValue) {
            var tableDetail = JSON.parse(`{!! json_encode($table_detail) !!}`);
            value = rawValue;

            count = 0;
            loop = true;
            kode_baru_fg = document.querySelector("input[name='kode_baru_fg']").value;
            length = document.querySelector("input[name='length']").value;
            const messageElement = inputElement.nextElementSibling;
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
                const topLoadInput = document.querySelector('input[name="top_load"]');
                const widthInput = document.querySelector('input[name="width"]');
                const weightInput = document.querySelector('input[name="weight"]');

                let validationFailed = false;

                if (!topLoadInput || !topLoadInput.value || parseFloat(topLoadInput.value) < 1) {
                    validationFailed = true;
                }
                if (!widthInput || !widthInput.value || parseFloat(widthInput.value) <= 0) {
                    validationFailed = true;
                }
                if (!weightInput || !weightInput.value || parseFloat(weightInput.value) <= 0) {
                    validationFailed = true;
                }

                if (validationFailed) {
                    messageElement.style.color = "red";
                    messageElement.style.display = "block";
                    document.getElementById("saveButton").disabled = true;
                    return;
                }
            }

            const url = @json(env('API_ALT_UOM')) + kode_baru_fg;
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
                    if (combined && Array.isArray(combined) && combined.length > 0) {
                        while (loop) {
                            const result = combined.filter(item => item.MEINH === value);
                            if (result.length < 1) {
                                messageElement.style.display = "none";
                                if (document.getElementById("saveButton").disabled == false)
                                    document.getElementById("saveButton").disabled = false;
                                loop = false;
                                setSelectValue(document.querySelector("select[name='alt_uom']"), value);
                                return;
                            }
                            if (length == result[0].LAENG) {
                                messageElement.textContent = "Material Sudah ada dengan UOM " + result[0].MEINH;
                                messageElement.style.color = "red";
                                messageElement.style.display = "block";
                                document.getElementById("saveButton").disabled = true;
                                loop = false;
                                setSelectValue(document.querySelector("select[name='alt_uom']"), value);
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
                    }
                })
                .catch(error => {
                    console.error('Error fetching data:', error);
                });
        }


        // function uomChecker(inputElement, rawValue) {
        //     const tableDetail = JSON.parse(`{!! json_encode($table_detail) !!}`);
        //     let value = rawValue;
        //     let count = 0;
        //     let loop = true;
        //     const kode_baru_fg = document.querySelector("input[name='kode_baru_fg']").value;
        //     const length = document.querySelector("input[name='length']").value;

        //     const messageElement = inputElement.nextElementSibling;
        //     const saveBtn = document.getElementById("saveButton");

        //     // Buat elemen spinner (hanya jika belum ada)
        //     let spinner = inputElement.parentElement.querySelector('.js-spinner');
        //     if (!spinner) {
        //         spinner = document.createElement("span");
        //         spinner.classList.add("js-spinner");
        //         spinner.style.marginLeft = "5px";
        //         spinner.style.display = "inline-block";
        //         spinner.style.width = "16px";
        //         spinner.style.height = "16px";
        //         spinner.style.border = "2px solid #ccc";
        //         spinner.style.borderTop = "2px solid #333";
        //         spinner.style.borderRadius = "50%";
        //         spinner.style.animation = "spin 1s linear infinite";
        //         inputElement.parentElement.insertBefore(spinner, messageElement);
        //     }

        //     // Tampilkan spinner & disable tombol simpan
        //     spinner.style.display = "inline-block";
        //     saveBtn.disabled = true;

        //     if (!kode_baru_fg) {
        //         spinner.remove();
        //         messageElement.textContent = "Kode FG masih belum terisi!!";
        //         messageElement.style.color = "red";
        //         messageElement.style.display = "block";
        //         return;
        //     }

        //     if (!length || isNaN(parseInt(length, 10))) {
        //         spinner.remove();
        //         messageElement.textContent = "Length masih belum terisi!!";
        //         messageElement.style.color = "red";
        //         messageElement.style.display = "block";
        //         return;
        //     }

        //     const url = @json(env('API_ALT_UOM')) + kode_baru_fg;

        //     fetch(url)
        //         .then(response => {
        //             if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
        //             return response.json();
        //         })
        //         .then(data => {
        //             const dataTable = data.ET_MARD.concat(tableDetail.map(item => ({
        //                 MANDT: '110',
        //                 MATNR: item.kode_baru_fg,
        //                 MEINH: item.alt_uom,
        //                 LAENG: item.length
        //             })));

        //             const combined = dataTable.filter(d => d.MATNR === kode_baru_fg);
        //             if (combined.length > 0) {
        //                 while (loop) {
        //                     const result = combined.filter(item => item.MEINH === value);

        //                     if (result.length < 1) {
        //                         messageElement.style.display = "none";
        //                         saveBtn.disabled = false;
        //                         spinner.remove();
        //                         loop = false;
        //                         setSelectValue(document.querySelector("select[name='alt_uom']"), value);
        //                         return;
        //                     }

        //                     if (length == result[0].LAENG) {
        //                         messageElement.textContent = "Material Sudah ada dengan UOM " + result[0].MEINH;
        //                         messageElement.style.color = "red";
        //                         messageElement.style.display = "block";
        //                         saveBtn.disabled = true;
        //                         spinner.remove();
        //                         loop = false;
        //                         setSelectValue(document.querySelector("select[name='alt_uom']"), value);
        //                         return;
        //                     }

        //                     count++;
        //                     let suffix = (count >= 10 && count <= 35) ?
        //                         String.fromCharCode(65 + (count - 10)) :
        //                         count;
        //                     value = rawValue.substring(0, 1) + rawValue.slice(-1) + suffix;
        //                 }
        //             }

        //             // Kalau data tidak ketemu
        //             spinner.remove();
        //             saveBtn.disabled = false;
        //         })
        //         .catch(error => {
        //             console.error('Error fetching data:', error);
        //             messageElement.textContent = "Terjadi kesalahan saat mengambil data UOM.";
        //             messageElement.style.color = "red";
        //             messageElement.style.display = "block";
        //             saveBtn.disabled = true;
        //             spinner.remove();
        //         });
        // }



        function setSelectValue(element, value) {
            // Periksa apakah elemen adalah <select>
            if (element.tagName === 'SELECT') {
                const optionExists = Array.from(element.options).some(option => option
                    .value === value);

                if (!optionExists) {
                    const newOption = document.createElement('option');
                    newOption.value = value;
                    newOption.textContent = value;
                    newOption.hidden = true;
                    element.appendChild(newOption);
                }

                element.value = value;
            } else if (element.tagName === 'INPUT') {
                element.value = value;
            }
        }
    </script>
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <form role="form" method="POST" action="{{ URL::to($url_menu) }}" id="{{ $dmenu }}-form"
                        enctype="multipart/form-data">
                        @csrf
                        <div class="card-body">
                            <p class="text-uppercase text-sm">Insert {{ $title_menu }}</p>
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
                                                ? ($p->generateid != ''
                                                    ? ($generateid = true)
                                                    : ($generateid = false))
                                                : '';
                                        }
                                    @endphp
                                    <div class="col-md-12">
                                        <div class="form-group" name={{ $header->field }}>

                                            {{-- display label alias on type field not hidden --}}
                                            <label for="example-text-input" class="form-control-label"
                                                {{ $primary ? ($generateid ? ' style=display:none;' : '') : '' }}>{{ $header->alias }}</label>
                                            {{-- field type char and string --}}
                                            @if ($header->type == 'char' || $header->type == 'string')
                                                <input class="form-control {{ $header->class }}" type="text"
                                                    value="{{ old($header->field) ? old($header->field) : $header->default }}"
                                                    name="{{ $header->field }}" maxlength="{{ $header->length }}"
                                                    @if ($header->field == 'kode_baru_fg') oninput="materialCheck()" @endif
                                                    @if ($header->field == 'customer') oninput="validateCustomer(this)" @endif>
                                                <div class="error-message" style="display: none; color: red;"></div>

                                                @if ($header->note != '')
                                                    <p class='text-secondary text-xs pt-1 px-1'>
                                                        {{ '*) ' . $header->note }}
                                                    </p>
                                                @endif
                                                {{-- field type email --}}
                                            @elseif ($header->type == 'email')
                                                <input class="form-control {{ $header->class }}"
                                                    {{ $primary ? ($generateid ? ' key=true type=hidden' : ' type=email') : ' type=email' }}
                                                    value="{{ old($header->field) ? old($header->field) : $header->default }}"
                                                    name="{{ $header->field }}" maxlength="{{ $header->length }}">
                                                @if ($header->note != '')
                                                    <p class='text-secondary text-xs pt-1 px-1'>
                                                        {{ '*) ' . $header->note }}
                                                    </p>
                                                @endif
                                                {{-- field type text --}}
                                            @elseif ($header->type == 'text')
                                                <textarea class="form-control {{ $header->class }}" name="{{ $header->field }}" maxlength="{{ $header->length }}">{{ old($header->field) ? old($header->field) : $header->default }}</textarea>
                                                @if ($header->note != '')
                                                    <p class='text-secondary text-xs pt-1 px-1'>
                                                        {{ '*) ' . $header->note }}
                                                    </p>
                                                @endif
                                                {{-- field type number --}}
                                            @elseif ($header->type == 'number')
                                                <input class="form-control {{ $header->class }}"
                                                    {{ $primary ? ($generateid ? ' key=true type=hidden' : ' type=number') : ' type=number' }}
                                                    value="{{ old($header->field) ? old($header->field) : $header->default }}"
                                                    name="{{ $header->field }}" max="{{ $header->length }}"
                                                    @if ($header->field == 'length') oninput="handleNumberChange(this, this.value)" @endif>
                                                <div class="error-message" style="display: none; color: red;"></div>


                                                @if ($header->note != '')
                                                    <p class='text-secondary text-xs pt-1 px-1'>
                                                        {{ '*) ' . $header->note }}
                                                    </p>
                                                @endif
                                                {{-- field type currency --}}
                                            @elseif ($header->type == 'currency')
                                                <input class="form-control {{ $header->class }}"
                                                    {{ $primary ? ($generateid ? ' key=true type=hidden' : ' type=number') : ' type=number' }}
                                                    value="{{ old($header->field) ? old($header->field) : $header->default }}"
                                                    name="{{ $header->field }}" max="{{ $header->length }}">
                                                @if ($header->note != '')
                                                    <p class='text-secondary text-xs pt-1 px-1'>
                                                        {{ '*) ' . $header->note }}
                                                    </p>
                                                @endif
                                                {{-- field type file --}}
                                            @elseif ($header->type == 'file')
                                                <input class="form-control {{ $header->class }}" type="file"
                                                    value="{{ old($header->field) }}" name="{{ $header->field }}">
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
                                                {{-- field type search --}}
                                            @elseif ($header->type == 'search')
                                                <div class="flex flex-col mb-2 input-group">
                                                    <input
                                                        {{ $primary ? ($generateid ? ' key=true type=hidden' : ' type=text') : ' type=text' }}
                                                        name="{{ $header->field }}"
                                                        class="form-control {{ $header->class }}"
                                                        value="{{ old($header->field) ? old($header->field) : $header->default }}">
                                                    <span class="input-group-text bg-primary text-light"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#searchModal{{ $header->field }}"
                                                        style="border-color:#d2d6da;border-left:3px solid #d2d6da;cursor: pointer;"><i
                                                            class="fas fa-search"></i></span>
                                                </div>
                                                <!-- Modal -->
                                                <div class="modal fade" id="searchModal{{ $header->field }}" tabindex="-1"
                                                    role="dialog" aria-labelledby="searchModalLabel" aria-hidden="true">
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
                                                                <table class="table display" id="list_{{ $dmenu }}">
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
                                                                <img src="{{ asset('/storage/noimage.png') }}"
                                                                    id="{{ $header->field }}preview" alt="image"
                                                                    class="w-30 border-radius-lg shadow-sm">
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <input class="form-control {{ $header->class }}" type="file"
                                                    value="{{ old($header->field) }}" id="{{ $header->field }}"
                                                    name="{{ $header->field }}" style="display: none;">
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
                                                {{-- field type password --}}
                                            @elseif ($header->type == 'password')
                                                <input class="form-control {{ $header->class }}" type="hidden"
                                                    value="{{ $header->default }}" name="{{ $header->field }}"
                                                    max="{{ $header->length }}">
                                                <p class='text-primary text-xs pt-1'>Default Password :
                                                    <b>{{ $header->default }}</b>
                                                </p>
                                                {{-- field type date --}}
                                            @elseif ($header->type == 'date')
                                                <input class="form-control {{ $header->class }}"
                                                    {{ $primary ? ($generateid ? ' key=true type=hidden' : ' type=date') : ' type=date' }}
                                                    value="{{ old($header->field) }}" name="{{ $header->field }}">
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
                                                {{-- field type enum --}}
                                            @elseif ($header->type == 'enum')
                                                <select class="form-select {{ $header->class }}"
                                                    name="{{ $header->field }}"
                                                    @if ($header->field == 'alt_uom') onchange="uomChecker(this, this.value)" @endif>
                                                    @if ($header->query != '')
                                                        <option value=""></option>
                                                        @php
                                                            $data_query = DB::select($header->query);
                                                        @endphp
                                                        @foreach ($data_query as $q)
                                                            <?php $sAsArray = array_values((array) $q); ?>
                                                            @if (count($sAsArray) === 1)
                                                                <option value="{{ $sAsArray[0] }}">
                                                                    {{ $sAsArray[0] }}
                                                                </option>
                                                            @elseif(count($sAsArray) > 1)
                                                                <option value="{{ $sAsArray[0] }}"
                                                                    where="{{ $header->sub != '' ? $sAsArray[2] : '' }}">
                                                                    {{ $sAsArray[0] }} - {{ $sAsArray[1] }}
                                                                </option>
                                                            @endif
                                                        @endforeach
                                                    @else
                                                        <option value="0" selected>Belum Upload</option>
                                                    @endif
                                                </select>
                                                <div class="error-message" style="display: none; color: red;"></div>

                                                @if ($header->sub != '')
                                                    <script>
                                                        $('select[name="{{ $header->field }}"] option').hide();
                                                        $('select[name="{{ $header->field }}"] option[where="' + $(
                                                                'select[name="{{ $header->sub }}"]').val() + '"]')
                                                            .show();
                                                        $('select[name="{{ $header->sub }}"]').change(function() {
                                                            $('select[name="{{ $header->field }}"] option').hide();
                                                            $('select[name="{{ $header->field }}"] option[where="' + $(this).val() +
                                                                '"]').show();
                                                        });
                                                    </script>
                                                @endif
                                                @if ($header->note != '')
                                                    <p class='text-secondary text-xs pt-1 px-1'>
                                                        {{ '*) ' . $header->note }}
                                                    </p>
                                                @endif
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
            <div class="col-md-6">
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

    {{-- <div class="card shadow-lg mx-4">
        <div class="card-body p-3">
            <div class="row gx-4">
                <div class="col-lg">
                    <div class="nav-wrapper">

                        <button class="btn btn-secondary mb-0" onclick="history.back()"><i
                                class="fas fa-circle-left me-1">
                            </i><span class="font-weight-bold">Kembali</button>


                        <button class="btn btn-primary mb-0" id="saveButton"
                            onclick="event.preventDefault(); document.getElementById('{{ $dmenu }}-form').submit();"><i
                                class="fas fa-floppy-disk me-1"> </i><span class="font-weight-bold">Simpan</button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div> --}}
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
    </script>
@endpush
