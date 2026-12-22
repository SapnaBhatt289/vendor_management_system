var config = {
    paths: {
        'datatables.net': 'https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min',
        'datatables.net-colreorder': 'https://cdn.datatables.net/colreorder/1.6.2/js/dataTables.colReorder.min',
        'qz-tray': 'https://cdn.jsdelivr.net/npm/qz-tray@2.2.5/qz-tray'
    },
    shim: {
        'datatables.net': {
            deps: ['jquery']
        },
        'datatables.net-colreorder': {
            deps: ['jquery', 'datatables.net']
        },
        'qz-tray': {
            exports: 'qz'
        }
    }
};
