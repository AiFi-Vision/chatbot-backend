window.AIQAWebUserPage = (() => {
    const setFormValidation = function () {
        $(".pg-signup-form").validate({
            errorClass: 'app-form-validation-error',
            rules: {
                username: {
                    required: true,
                    // minlength: 5
                },
                password: {
                    required: true,
                    minlength: 6
                },
                password1: {
                    required: true,
                    equalTo: '.pg-signup-form input[name="password"]'
                }
            },
            messages: {
                username: {
                    required: "Please enter your username.",
                    // minlength: "The username must be at least 5 characters long.",
                },
                password: {
                    required: "Please enter your password.",
                    minlength: "The password must be at least 6 characters long.",
                },
                password1: {
                    required: "Please enter Confirm Password.",
                    equalTo: 'Passwords does not match.'
                }
            },
            submitHandler: function(element, event) {
                event.preventDefault();
                const data = AIQAWeb.getFormData(element);
                const loadingElem = AIQAWebUser.showPageLoading();
                AIQAWeb.ajax('post', '/web/auth/signup', data, (success, data, error) => {
                    AIQAWebUser.hidePageLoading(loadingElem);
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
