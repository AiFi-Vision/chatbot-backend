(() => {
    if (window.PtDocumentModal !== undefined) return;
    window.PtDocumentModal = (() => {
        const partId = 'pt-modal-document';

        const getInstance = (assignedId) => {
            const realId = '.' + partId + '.' + assignedId;

            let ptDocumentForm = null;

            let documentData = null;

            let cbSubmitted = () => {
                console.log('cbSubmitted is not defined');
            };

            const showModal = (op, data) => {
                ptDocumentForm.reset();
                if (op === 'create') {
                    $(realId + ' .modal-title').html('Create Document');
                    documentData = null;
                } else if (op === 'update') {
                    $(realId + ' .modal-title').html('Edit Document');
                    ptDocumentForm.setData(data);
                    documentData = data;
                } else {
                    AIQAWebUser.alert('warning', 'Properties for modal is incorrect.');
                }
                $(realId).modal('show');
            }

            const hideModal = () => {
                $(realId).modal('hide');
            }

            const setClickEvent = () => {
                $(realId + ' .pt-modal-document-submit').click(() => {
                    ptDocumentForm.submit();
                });
            };

            const cbWithDocumentData = (formData) => {
                if (documentData) {
                    formData.append('id', documentData.id);
                }
                const loadingElem = AIQAWebUser.showPageLoading();
                AIQAWeb.ajax('post', '/web/documents', formData, true, (success, data, error) => {
                    AIQAWebUser.hidePageLoading(loadingElem);
                    if (!success) {
                        AIQAWebUser.alert('warning', error);
                        cbSubmitted(false);
                        return;
                    }
                    AIQAWebUser.alert('success', 'Submitted successfully!');
                    hideModal();
                    cbSubmitted(true);
                });
            }

            return {
                init: (params) => {
                    ptDocumentForm = PtDocumentForm.getInstance(partId + '-' + assignedId + '-form');
                    ptDocumentForm.init({
                        cbWithData: cbWithDocumentData
                    });
                    setClickEvent();
                    cbSubmitted = params.cbSubmitted;
                },
                showModal,
                hideModal
            }
        }

        return {
            getInstance
        }
    })();
})();
