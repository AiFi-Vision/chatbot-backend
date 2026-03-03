window.AIQAWebUserPage = (() => {
    const setFormValidation = function () {
        $(".pg-signin-form").validate({
            errorClass: 'app-form-validation-error',
            rules: {
                username: {
                    required: true,
                    // minlength: 5
                },
                password: {
                    required: true,
                    minlength: 6
                }
            },
            messages: {
                username: {
                    required: "Please enter your username.",
                    // minlength: "The username must be at least 5 characters long.",
                },
                password: {
                    minlength: "The password must be at least 6 characters long.",
                    required: "Please enter your password.",
                }
            },
            submitHandler: function(element, event) {
                event.preventDefault();
                console.log($('meta[name="csrf-token"]').attr('content'));
                const data = AIQAWeb.getFormData(element);
                const loadingElem = AIQAWebUser.showPageLoading();

                console.log(data);

                AIQAWeb.ajax('post', '/web/auth/signin', data, (success, data, error) => {
                    console.log(111111);
                    AIQAWebUser.hidePageLoading(loadingElem);
                    console.log(2222222222);
                    console.log(success);
                    console.log(data);
                    console.log(data);
                    if (!success) {
                        AIQAWebUser.alert('warning', error);
                        return;
                    }
                    window.location.href = '/user';
                });
            },
        });
    }

    return {
        init: function () {
            setFormValidation();
        }
    }
})();
