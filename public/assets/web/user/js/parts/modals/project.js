(() => {
    if (window.PtProjectModal !== undefined) return;
    window.PtProjectModal = (() => {
        const partId = 'pt-modal-project';

        const getInstance = (assignedId) => {
            const realId = '.' + partId + '.' + assignedId;

            let ptProjectForm = null;

            let projectData = null;

            let cbSubmitted = () => {
                console.log('cbSubmitted is not defined');
            };

            const showModal = (op, data) => {
                ptProjectForm.reset();
                if (op === 'create') {
                    $(realId + ' .modal-title').html('Create Project');
                    projectData = null;
                    ptProjectForm.setEmbeddingEnabled();
                    ptProjectForm.hideAPIKey();
                } else if (op === 'update') {
                    $(realId + ' .modal-title').html('Edit Project');
                    ptProjectForm.setData(data);
                    projectData = data;
                    ptProjectForm.setEmbeddingDisabled();
                    ptProjectForm.showAPIKey();
                } else {
                    AIQAWebUser.alert('warning', 'Properties for modal is incorrect.');
                }
                $(realId).modal('show');
            }

            const hideModal = () => {
                $(realId).modal('hide');
            }

            const setClickEvent = () => {
                $(realId + ' .pt-modal-project-submit').click(() => {
                    ptProjectForm.submit();
                });
            };

            const cbWithProjectData = (formData) => {
                if (projectData) {
                    formData.append('id', projectData.id);
                }
                const loadingElem = AIQAWebUser.showPageLoading();
                AIQAWeb.ajax('post', '/web/projects', formData, true, (success, data, error) => {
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
                    ptProjectForm = PtProjectForm.getInstance(partId + '-' + assignedId + '-form');
                    ptProjectForm.init({
                        cbWithData: cbWithProjectData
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
