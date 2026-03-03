window.AIQAWebUserPage = (() => {
    const setDataToProjectSelect = () => {
        AIQAWeb.ajax('get', '/web/projects', (success, data, error) => {
            if (!success) {
                AIQAWebUser.alert('warning', error);
                return;
            }
            let htmlTxt = '';
            for (let i = 0; i < data.length; i++) {
                htmlTxt += '<option value="' + data[i].api_key + '">' + data[i].name + '</option>';
            }
            $('.pg-test-projects').html(htmlTxt);
        });
    }

    const addMessage = function (message, type) {
        const templateClass = 'pg-test-message-template-' + type;
        const jElemMessages = $('.pg-test-messages');
        const jElemTemplate = $('.' + templateClass);
        const jElemTemplateCloned = jElemTemplate.clone();
        jElemTemplateCloned.removeClass('d-none ' + templateClass);
        jElemTemplateCloned.find('.pg-test-message-text').html(message);
        jElemMessages.append(jElemTemplateCloned);
        jElemMessages.scrollTop(jElemMessages.prop('scrollHeight'));
    }

    const sendMessage = function () {
        const jElemInputMessage = $('.pg-test-input-message');
        const message = jElemInputMessage.val();
        if (0 !== message.length) {
            addMessage(message, 'out');
            jElemInputMessage.val('');
            AIQAWeb.ajax(
                'get',
                '/chatbot/chatting/response',
                {
                    apikey: $('.pg-test-projects').val(),
                    message
                },
                (success, data, error) => {
                if (!success) {
                    AIQAWebUser.alert('warning', error);
                    return;
                }
                addMessage(data, 'in');
            });
        }
    };

    const setClickEvent = () => {
        $('.pg-test-send-message').click(() => {
            sendMessage();
        });
    }

    // const setKeyEvent = () => {
    //     $('.pg-test-input-message').keydown((e) => {
    //         if (e.keyCode === 13) {
    //             sendMessage();
    //         }
    //     })
    // }

    return {
        init: function () {
            PtMenu.setActive('test');
            setDataToProjectSelect();
            setClickEvent();
            // setKeyEvent();
        }
    }
})();
