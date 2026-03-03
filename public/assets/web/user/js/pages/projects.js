window.AIQAWebUserPage = (() => {
    let tableProjects = null;

    let ptProjectModal = null;
    let ptStyleModal = null;

    const loadAndDisplayProjects = () => {
        if (tableProjects) {
            tableProjects.ajax.reload();
            return;
        }
        tableProjects = $(".pg-projects-table").DataTable({
            responsive: true,
            columns: [
                {title: 'Created At', data: '_created_at'},
                {title: 'Name', data: 'name'},
                {title: 'Count of Docs', data: 'cntofdocs', class: 'text-center'},
                {title: 'Embedding', data: '_embedding'},
                {title: 'LLM', data: '_llm'},
                {title: 'Distance', data: 'distance'},
                {title: 'Actions', data: 'actions'},
            ],
            ajax: {
                type: 'get',
                url: '/web/projects',
                data: (query) => {
                    query.with = ['documents', 'llm', 'embedding'];
                },
                dataType: 'json',
                dataSrc: (response) => {
                    if (!response.status) {
                        AIQAWebUser.alert('error', response.error);
                        return [];
                    }
                    const {data: projects} = response;
                    for (let i = 0; i < projects.length; i++) {
                        projects[i]._created_at = moment(projects[i].created_at).format('YYYY-MM-DD HH:mm');
                        projects[i].cntofdocs = projects[i].documents.length;
                        projects[i]._embedding = projects[i].embedding.name;
                        projects[i]._llm = projects[i].llm.name;
                        projects[i].actions = '<div class="btn-group">';
                        projects[i].actions += '<a data-id="' + projects[i].id + '" class="btn btn-sm btn-icon btn-primary pg-projects-edit"><i class="las la-edit fs-2"></i></a>';
                        projects[i].actions += '<a data-id="' + projects[i].id + '" class="btn btn-sm btn-icon btn-info pg-projects-style"><i class="las la-robot fs-2"></i></a>';
                        projects[i].actions += '<a data-id="' + projects[i].id + '" class="btn btn-sm btn-icon btn-danger pg-projects-delete"><i class="las la-trash fs-2"></i></a>';
                        projects[i].actions += '</div>';
                    }
                    return projects;
                }
            },
            "order": [[0, 'desc']],
            drawCallback: () => {
                setClickEvent();
            }
        });
    }

    const setClickEvent = () => {
        $('.pg-projects-create').off('click').click(() => {
            ptProjectModal.showModal('create');
        });

        $('.pg-projects-edit').off('click').click(function () {
            const id = $(this).data('id');
            AIQAWeb.ajax('get', '/web/projects/' + id, {with: ['llm', 'embedding']}, (success, data, error) => {
                if (!success) {
                    AIQAWebUser.alert('warning', error);
                    return;
                }
                ptProjectModal.showModal('update', data);
            })
        });

        $('.pg-projects-style').off('click').click(function () {
            const id = $(this).data('id');
            AIQAWeb.ajax('get', '/web/projects/' + id + '/style', (success, data, error) => {
                if (!success) {
                    AIQAWebUser.alert('warning', error);
                    return;
                }
                let style = {};
                if (data[0]) style = data[0];
                else style.project_id = id;
                ptStyleModal.showModal(style);
            });
        });

        $('.pg-projects-delete').off('click').click(function () {
            const id = $(this).data('id');
            AIQAWebUser.alert(
                'question',
                'Are you sure you want to delete this project?',
                () => {
                    AIQAWeb.ajax('delete', '/web/projects', {
                        _token: csrf_token,
                        id
                    }, (success, data, error) => {
                        if (success) {
                            AIQAWebUser.alert('success', 'Deleted Successfully!');
                            loadAndDisplayProjects();
                        } else {
                            AIQAWebUser.alert('warning', error);
                        }
                    });
                });
        });
    };

    const cbProjectDataSubmitted = (success) => {
        if (success) {
            loadAndDisplayProjects();
        }
    }

    const cbStyleDataSubmitted = (success) => {
    }

    return {
        init: function () {
            PtMenu.setActive('projects');
            ptProjectModal = PtProjectModal.getInstance('pg-projects-modal-project');
            ptStyleModal = PtStyleModal.getInstance('pg-projects-modal-style');
            ptProjectModal.init({cbSubmitted: cbProjectDataSubmitted});
            ptStyleModal.init({cbSubmitted: cbStyleDataSubmitted});
            loadAndDisplayProjects();
            setClickEvent();
        }
    }
})();
