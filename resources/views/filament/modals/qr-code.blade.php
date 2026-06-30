<div>
    <div id="printable-area" class="text-center">
        <h2 class="text-2xl font-bold mb-1">{{ $record->user->name }}</h2>
        <p class="text-gray-500 mb-4">{{ $record->nis }}</p>

        <div class="my-6 flex justify-center">
            {!! $qrCodeSvg !!}
        </div>
    </div>

    <div class="mt-6 text-center no-print">
        <x-filament::button
            x-data
            x-on:click="
                console.log('Tombol cetak diklik (alpine)');
                const content = document.getElementById('printable-area').outerHTML;
                const win = window.open('', '', 'height=600,width=800');
                if (!win) { alert('Popup blocked! Izinkan pop-up untuk mencetak.'); return; }
                win.document.write(`
                    <html>
                        <head>
                            <title>Cetak QR Code</title>
                            <link href='https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css' rel='stylesheet'>
                        </head>
                        <body class='bg-white flex flex-col justify-center items-center min-h-screen'>
                            ${content}
                        </body>
                    </html>
                `);
                win.document.close();
                win.focus();
                setTimeout(() => { win.print(); win.close(); }, 500);
            "
            icon="heroicon-o-printer"
        >
            Cetak atau Simpan sebagai PDF
        </x-filament::button>
    </div>

    <style>
        @media print {
            .no-print {
                display: none !important;
            }
        }
    </style>
</div>
