(() => {
    if (window.PtDocumentForm !== undefined) return;
    window.PtDocumentForm = (() => {
        const partId = 'pt-form-document';

        const getInstance = (assignedId) => {
            const realId = '.' + partId + '.' + assignedId;

            let formValidator = null;

            let cbWithData = () => {
                console.log('cbWithData is not defined');
            };

            const reset = () => {
                formValidator.resetForm();
                $(realId)[0].reset();
            }

            const setDataToProjectSelect = () => {
                AIQAWeb.ajax('get', '/web/projects', (success, data, error) => {
                    if (!success) {
                        AIQAWebUser.alert('warning', error);
                        return;
                    }
                    let htmlTxt = '';
                    for (let i = 0; i < data.length; i++) {
                        htmlTxt += '<option value="' + data[i].id + '">' + data[i].name + '</option>';
                    }
                    $(realId + ' select[name="project_id"]').html(htmlTxt);
                });
            }

            const setFormValidation = () => {
                formValidator = $(realId).validate({
                    errorClass: 'app-form-validation-error',
                    rules: {
                        project_id: {
                            required: true,
                        },
                        documentFile: {
                            required: true,
                        }
                    },
                    messages: {
                        project_id: {
                            required: 'Please select a project.',
                        },
                        documentFile: {
                            required: 'Please choose file.',
                        }
                    },
                    submitHandler: function (element, event) {
                        event.preventDefault();
                        const data = AIQAWeb.getFormData(realId);
                        const formData = new FormData();
                        for (const key in data) {
                            formData.append(key, data[key]);
                        }
                        const documentFile = $(realId + ' input[name="documentFile"]')[0].files[0];
                        formData.append('documentFile', documentFile);
                        formData.append('_token', csrf_token);
                        cbWithData(formData);
                    }
                });
            }


            const setData = (data) => {
                $(realId + ' input[name="name"]').val(data.name);
            };


            const submit = () => {
                $(realId).submit();
            };

            return {
                init: (params) => {
                    setFormValidation();
                    setDataToProjectSelect();
                    cbWithData = params.cbWithData;
                },
                reset,
                setData,
                submit,
            }
        }

        return {
            getInstance
        }
    })();
})();

