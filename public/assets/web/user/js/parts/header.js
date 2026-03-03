(() => {
    if (window.PtHeader !== undefined) return;
    window.PtHeader = function () {
        const partId = 'pt-header';
        const realId = '.' + partId;

        const setClickEvent = () => {
            $(realId + ' .pt-header-signout').click(() => {
                AIQAWeb.ajax('post', '/web/auth/signout', { _token: csrf_token }, (success, data, error) => {
                    if (success) {
                        window.location.href = '/user';
                    } else {
                        AIQAWebUser.alert(error);
                    }
                });
            });
        }

        return {
            init: function () {
                setClickEvent();
            }
        }
    }();
})();
