(() => {
    if (window.PtMessagesModal !== undefined) return;
    window.PtMessagesModal = (() => {
        const partId = 'pt-modal-messages';

        const getInstance = (assignedId) => {
            const realId = '.' + partId + '.' + assignedId;

            const showModal = (data) => {
                $(realId + ' .' + partId + '-title').html('Messages For ' + data.project.name);
                $(realId + ' .' + partId + '-session-id').html(data.session_id);
                AIQAWeb.ajax('get', '/web/history/channels/' + data.project.id + '/' + data.session_id + '/messages', (success, data, error) => {
                    if (!success) {
                        AIQAWebUser.alert('warning', error);
                        return;
                    }
                    data.sort((a, b) => {
                        return new Date(a.created_at) - new Date(b.created_at);
                    });
                    let htmlTxt = '';
                    const marks = {
                        failed: '<span class="badge badge-danger">Failed</span>',
                        unresponded: '<span class="badge badge-warning">No Info</span>',
                        succeed: '<span class="badge badge-success">Succeed</span>'
                    };
                    for (let i = 0; i < data.length; i++) {
                        htmlTxt += '<div class="d-flex justify-content-end mb-10">';
                        htmlTxt += '<div class="d-flex flex-column align-items-end">';
                        htmlTxt += '<div class="d-flex align-items-center mb-2">';
                        htmlTxt += '<div class="me-3">';
                        htmlTxt += '<span class="text-muted fs-7 mb-1">' + moment(data[i].created_at).format('H:mm M/DD') + '</span>';
                        htmlTxt += '</div>';
                        htmlTxt += '</div>';
                        htmlTxt += '<div class="p-5 rounded bg-light-primary text-gray-900 fw-semibold mw-lg-400px text-start" data-kt-element="message-text">';
                        htmlTxt += data[i].message;
                        htmlTxt += '</div>';
                        htmlTxt += '</div>';
                        htmlTxt += '</div>';
                        htmlTxt += '<div class="d-flex justify-content-start mb-10">';
                        htmlTxt += '<div class="d-flex flex-column align-items-start">';
                        htmlTxt += '<div class="d-flex align-items-center mb-2">';
                        htmlTxt += '<div class="ms-3">';
                        htmlTxt += '<span class="text-muted fs-7 mb-1">' + moment(data[i].created_at).format('H:mm M/DD') + '</span>';
                        htmlTxt += '</div>';
                        htmlTxt += '</div>';
                        htmlTxt += '<div class="p-5 rounded bg-light-info text-gray-900 fw-semibold mw-lg-400px text-start" data-kt-element="message-text">';
                        htmlTxt += '<div>';
                        htmlTxt += '<label class="fw-bolder me-1">Status:</label>';
                        htmlTxt += marks[data[i].status];
                        htmlTxt += '</div>';
                        htmlTxt += '<div>';
                        htmlTxt += '<label class="fw-bolder me-1">Distance:</label>';
                        htmlTxt += data[i].distance_limit + ' (' + data[i].distance_min + ' ~ ' + data[i].distance_max + ')';
                        htmlTxt += '</div>';
                        htmlTxt += '<div>';
                        htmlTxt += '<label class="fw-bolder">Response: </label>';
                        htmlTxt += '<div>';
                        htmlTxt += data[i].response;
                        htmlTxt += '</div>';
                        htmlTxt += '</div>';
                        htmlTxt += '</div>';
                        htmlTxt += '</div>';
                        htmlTxt += '</div>';
                    }
                    $(realId + ' .' + partId + '-messages').html(htmlTxt);
                    $(realId).modal('show');
                });
            }

            const hideModal = () => {
                $(realId).modal('hide');
            }

            return {
                init: () => {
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
