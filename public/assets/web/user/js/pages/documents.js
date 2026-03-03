window.AIQAWebUserPage = (() => {
    let tableDocuments = null;

    let ptDocumentModal = null;

    const loadAndDisplayDocuments = () => {
        if (tableDocuments) {
            tableDocuments.ajax.reload();
            return;
        }
        tableDocuments = $(".pg-documents-table").DataTable({
            responsive: true,
            columns: [
                {title: 'Created At', data: '_created_at'},
                {title: 'Project', data: '_project'},
                {title: 'FileName', data: 'filename'},
                {title: 'Actions', data: 'actions'},
            ],
            ajax: {
                type: 'get',
                url: '/web/documents',
                data: (query) => {
                    query.with = ['project'];
                },
                dataType: 'json',
                dataSrc: (response) => {
                    if (!response.status) {
                        AIQAWebUser.alert('error', response.error);
                        return [];
                    }
                    const {data: documents} = response;
                    for (let i = 0; i < documents.length; i++) {
                        documents[i]._created_at = moment(documents[i].created_at).format('YYYY-MM-DD HH:mm');
                        documents[i]._project = documents[i].project.name;
                        documents[i].actions = '<div class="btn-group">'
                        documents[i].actions += '<a href="/web/documents/' + documents[i].id + '/download" data-id="' + documents[i].id + '" data-filename="' + documents[i].filename + '" class="btn btn-sm btn-icon btn-info"><i class="las la-download fs-2"></i></a>';
                        documents[i].actions += '<a data-id="' + documents[i].id + '" class="btn btn-sm btn-icon btn-danger pg-documents-delete"><i class="las la-trash fs-2"></i></a>';
                        documents[i].actions += '</div>';
                    }
                    return documents;
                }
            },
            "order": [[ 0, 'desc' ]],
            drawCallback: () => {
                setClickEvent();
            }
        });
    }

    const setClickEvent = () => {
        $('.pg-documents-create').click(() => {
            ptDocumentModal.showModal('create');
        });

        $('.pg-documents-delete').click(function () {
            const id = $(this).data('id');
            AIQAWebUser.alert(
                'question',
                'Are you sure you want to delete this document?',
                () => {
                    AIQAWeb.ajax('delete', '/web/documents', {
                        _token: csrf_token,
                        id
                    }, (success, data, error) => {
                        if (success) {
                            AIQAWebUser.alert('success', 'Deleted Successfully!');
                            loadAndDisplayDocuments();
                        } else {
                            AIQAWebUser.alert('warning', error);
                        }
                    });
                });
        });
    }

    const cbDocumentDataSubmitted = (success) => {
        if (success) {
            loadAndDisplayDocuments();
        }
    }

    return {
        init: function () {
            PtMenu.setActive('documents');
            ptDocumentModal = PtDocumentModal.getInstance('pg-documents-modal-document');
            ptDocumentModal.init({cbSubmitted: cbDocumentDataSubmitted});
            loadAndDisplayDocuments();
            setClickEvent();
        }
    }
})();
