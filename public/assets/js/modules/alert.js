function showAlert(button) {
    const needsConfirm = button.dataset.shortcut?.includes('confirm');

    if (needsConfirm) {
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: 'Pastikan semua data sudah benar.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Lanjutkan',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33'
        }).then(result => {
            if (result.isConfirmed) {
                triggerAction(button);
            }
        });
    } else {
        triggerAction(button);
    }
}

function triggerAction(button) {
    const inlineOnclick = button.getAttribute('onclick');
    button.dataset.triggered = 'true';
    if (inlineOnclick) {
        Function('"use strict";return (function(event){' + inlineOnclick + '})')().call(button, new Event('click'));
    } else if (button.form) {
        button.form.submit();
    } else {
        button.click();
    }
    setTimeout(() => {
        delete button.dataset.triggered;
    }, 100);
}
