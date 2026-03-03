(() => {
    if (window.PtStyleModal !== undefined) return;
    window.PtStyleModal = (() => {
        const partId = 'pt-modal-style';

        const getInstance = (assignedId) => {
            const realId = '.' + partId + '.' + assignedId;

            let ptStyleForm = null;

            let styleData = null;

            let cbSubmitted = () => {
                console.log('cbSubmitted is not defined');
            };

            const showModal = (data = {}) => {
                ptStyleForm.reset();
                styleData = data;
                ptStyleForm.setData(data);
                $(realId).modal('show');
            }

            const hideModal = () => {
                $(realId).modal('hide');
            }

            const setClickEvent = () => {
                $(realId + ' .pt-modal-style-submit').click(() => {
                    ptStyleForm.submit();
                });
            };

            const cbWithStyleData = (formData) => {
                if (styleData.id) {
                    formData.append('id', styleData.id);
                }
                formData.append('project_id', styleData.project_id);
                const loadingElem = AIQAWebUser.showPageLoading();
                AIQAWeb.ajax('post', '/web/styles', formData, true, (success, data, error) => {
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
                    ptStyleForm = PtStyleForm.getInstance(partId + '-' + assignedId + '-form');
                    ptStyleForm.init({
                        cbWithData: cbWithStyleData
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
