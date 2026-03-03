(() => {
    if (window.PtInputProject !== undefined) return;
    window.PtInputProject = (() => {
        const partId = 'pt-input-project';

        const getInstance = (assignedId) => {
            const realId = '.' + partId + '.' + assignedId;

            let onChanged = () => {console.log('onChanged not defined')};

            const setOptions = () => {
                AIQAWeb.ajax('get', '/web/projects', (success, data, error) => {
                    if (!success) {
                        AIQAWebUser.alert('warning', error);
                        return;
                    }
                    for (let i = 0; i < data.length; i++) {
                        $(realId).append('<option value="' + data[i].id + '">' + data[i].name + '</option>');
                    }
                });
            }

            const setChangeEvent = () => {
                $(realId).change(function () {
                    onChanged($(this).val() !== "-1" ? $(this).val() : null);
                });
            }

            return {
                init: (params) => {
                    setOptions();
                    setChangeEvent();
                    onChanged = params.onChanged;
                },
            }
        }

        return {
            getInstance
        }
    })();
})();

