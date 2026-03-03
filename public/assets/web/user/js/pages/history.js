window.AIQAWebUserPage = (() => {
    const pageId = "pg-history";

    let tableHistory = null;

    let ptMessagesModal = null;

    let searchValue = null;
    let startDate = null;
    let endDate = null;

    const loadAndDisplayHistory = () => {
        if (tableHistory) {
            tableHistory.ajax.reload();
            return;
        }
        tableHistory = $('.' + pageId + '-table').DataTable({
            responsive: true,
            columns: [
                {title: 'Created At', data: '_created_at'},
                {title: 'Project', data: '_project'},
                {title: 'Session ID', data: 'session_id'},
                {title: 'Topic', data: 'topic'},
                {title: 'Count Of Messages', data: 'count_of_messages'},
                {title: 'Actions', data: 'actions'},
            ],
            ajax: {
                type: 'get',
                url: '/web/history/channels',
                data: (query) => {
                    query.with = ['project', 'messages'];
                    query.searchKey = 'message';
                    query.searchValue = searchValue;
                    query.startDate = startDate;
                    query.endDate = endDate;
                },
                dataType: 'json',
                dataSrc: (response) => {
                    if (!response.status) {
                        AIQAWebUser.alert('error', response.error);
                        return [];
                    }
                    const {data: channels} = response;
                    for (let i = 0; i < channels.length; i++) {
                        channels[i]._created_at = moment(channels[i].created_at).format('YYYY-MM-DD HH:mm');
                        channels[i]._project = channels[i].project.name;
                        const {messages} = channels[i];
                        messages.sort((a, b) => {
                            return new Date(a.created_at) - new Date(b.created_at);
                        });
                        channels[i].topic = messages[0].message;
                        const failed = messages.filter((message) => message.status === 'failed');
                        const unresponded = messages.filter((message) => message.status === 'unresponded');
                        channels[i].count_of_messages =
                            'Total: ' + channels[i].messages.length +
                            ', Failed: ' + '<span class="' + (failed.length > 0 ? 'text-danger' : '') + '">' + failed.length + '</span>' +
                            ', No Info: ' + '<span class="' + (unresponded.length > 0 ? 'text-danger' : '') + '">' + unresponded.length + '</span>';
                        channels[i].actions = '<div class="btn-group">'
                        channels[i].actions += '<a data-project-id="' + channels[i].project_id + '" data-session-id="' + channels[i].session_id + '" class="btn btn-sm btn-icon btn-primary ' + pageId + '-messages"><i class="las la-comment fs-2"></i></a>';
                        channels[i].actions += '</div>';
                    }
                    return channels;
                }
            },
            "order": [[ 0, 'desc' ]],
            drawCallback: () => {
                setClickEvent();
            }
        });
    }

    const setClickEvent = () => {
        $('.' + pageId + '-messages').off('click').click(function () {
            const projectId = $(this).data('project-id');
            const sessionId = $(this).data('session-id');
            const loadingElem = AIQAWebUser.showPageLoading();
            AIQAWeb.ajax('get', '/web/history/channels/' + projectId + '/' + sessionId, {with: ['project']}, (success, data, error) => {
                AIQAWebUser.hidePageLoading(loadingElem);
                if (!success) {
                    AIQAWebUser.alert('warning', error);
                    return;
                }
                ptMessagesModal.showModal(data);
            });
        });

        $('.' + pageId + '-daterange-clear').off('click').click(() => {
            $('.' + pageId + '-daterange').val('');
            startDate = null;
            endDate = null;
            loadAndDisplayHistory();
        });
    }

    const setChangeEvent = () => {
        $('.' + pageId + '-search').change(function () {
            searchValue =  $(this).val();
            loadAndDisplayHistory();
        });

        $('.' + pageId + '-daterange').on('apply.daterangepicker', function(e, i) {
            startDate = i.startDate.format();
            endDate = i.endDate.format();
            loadAndDisplayHistory();
        });
    }

    const initPickDateRange = () => {
        $('.' + pageId + '-daterange').daterangepicker().val('');
    }

    return {
        init: function () {
            PtMenu.setActive('history');
            ptMessagesModal = PtMessagesModal.getInstance(pageId + '-modal-messages');
            ptMessagesModal.init();
            initPickDateRange();
            setChangeEvent();
            loadAndDisplayHistory();
        }
    }
})();
