(() => {
    if (window.PtStyleForm !== undefined) return;
    window.PtStyleForm = (() => {
        const partId = 'pt-form-style';
        const deafaultChatBotIcon = '/assets/global/images/svg/chatbot.svg';
        const deafaultUserIcon = '/assets/global/images/svg/user.svg';
        const deafaultOpenChatBotIcon = '/assets/global/images/svg/open_chatbot.svg';
        const deafaultCloseChatBotIcon = '/assets/global/images/svg/close_chatbot.svg';

        const getInstance = (assignedId) => {
            const realId = '.' + partId + '.' + assignedId;

            let ptChatBotIcon = null;
            let ptUserIcon = null;
            let ptOpenChatBotIcon = null;
            let ptCloseChatBotIcon = null;

            let formValidator = null;

            let cbWithData = () => {
                console.log('cbWithData is not defined');
            };

            const reset = () => {
                ptChatBotIcon.reset();
                ptUserIcon.reset();
                ptOpenChatBotIcon.reset();
                ptCloseChatBotIcon.reset();

                ptChatBotIcon.setImage(deafaultChatBotIcon);
                ptUserIcon.setImage(deafaultChatBotIcon);
                ptOpenChatBotIcon.setImage(deafaultOpenChatBotIcon);
                ptCloseChatBotIcon.setImage(deafaultCloseChatBotIcon);

                formValidator.resetForm();
                $(realId)[0].reset();
            }

            const setFormValidation = () => {
                formValidator = $(realId).validate({
                    errorClass: 'app-form-validation-error',
                    ignore: realId + ' input[type="file"], ' + realId + ' input[type="hidden"]',
                    submitHandler: function (element, event) {
                        event.preventDefault();
                        const data = AIQAWeb.getFormData(realId);
                        const formData = new FormData();
                        for (const key in data) {
                            formData.append(key, data[key]);
                        }
                        const chatboticonFile = ptChatBotIcon.getImage();
                        const usericonFile = ptUserIcon.getImage();
                        const openChatboticonFile = ptOpenChatBotIcon.getImage();
                        const closeChatboticonFile = ptCloseChatBotIcon.getImage();
                        if (chatboticonFile) {
                            formData.append('chatboticonFile', chatboticonFile);
                        }
                        if (usericonFile) {
                            formData.append('usericonFile', usericonFile);
                        }
                        if (openChatboticonFile) {
                            formData.append('openchatboticonFile', openChatboticonFile);
                        }
                        if (closeChatboticonFile) {
                            formData.append('closechatboticonFile', closeChatboticonFile);
                        }
                        formData.append('_token', csrf_token);
                        cbWithData(formData);
                    }
                });
            }

            const setData = (data) => {
                ptChatBotIcon.setImage(data.chatbot_icon || deafaultChatBotIcon);
                ptUserIcon.setImage(data.user_icon || deafaultUserIcon);
                ptOpenChatBotIcon.setImage(data.open_chatbot_icon || deafaultOpenChatBotIcon);
                ptCloseChatBotIcon.setImage(data.close_chatbot_icon || deafaultCloseChatBotIcon);
                $(realId + ' input[name="chatbot_title"]').val(data.chatbot_title || '');
                $(realId + ' input[name="iframe_border_color"]').val(data.iframe_border_color || '#000000');
                $(realId + ' input[name="header_color"]').val(data.header_color || '#000000');
                $(realId + ' input[name="background_color"]').val(data.background_color || '#000000');
                $(realId + ' input[name="input_color"]').val(data.input_color || '#000000');
                $(realId + ' input[name="button_color"]').val(data.button_color || '#000000');
                $(realId + ' input[name="border_color"]').val(data.border_color || '#000000');
                $(realId + ' input[name="icon_color"]').val(data.icon_color || '#000000');
                $(realId + ' input[name="message_received_color"]').val(data.message_received_color || '#000000');
                $(realId + ' input[name="message_sent_color"]').val(data.message_sent_color || '#000000');
                $(realId + ' input[name="scrollbar_width"]').val(data.scrollbar_width);
                $(realId + ' input[name="scrollbar_background_color"]').val(data.scrollbar_background_color || '#000000');
                $(realId + ' input[name="scrollbar_thumb_color"]').val(data.scrollbar_thumb_color || '#000000');
                $(realId + ' input[name="chatbot_icon_mobile_width"]').val(data.chatbot_icon_mobile_width || '');
                $(realId + ' input[name="chatbot_icon_bottom_desktop"]').val(data.chatbot_icon_bottom_desktop || '');
                $(realId + ' input[name="chatbot_icon_right_desktop"]').val(data.chatbot_icon_right_desktop || '');
                $(realId + ' input[name="chatbot_icon_bottom_mobile"]').val(data.chatbot_icon_bottom_mobile || '');
                $(realId + ' input[name="chatbot_icon_right_mobile"]').val(data.chatbot_icon_right_mobile || '');
            };

            const submit = () => {
                $(realId).submit();
            };

            return {
                init: (params) => {
                    ptChatBotIcon = PtImageInput.getInstance(partId + '-' + assignedId + '-chatboticon');
                    ptUserIcon = PtImageInput.getInstance(partId + '-' + assignedId + '-usericon');
                    ptOpenChatBotIcon = PtImageInput.getInstance(partId + '-' + assignedId + '-openchatboticon');
                    ptCloseChatBotIcon = PtImageInput.getInstance(partId + '-' + assignedId + '-closechatboticon');
                    ptChatBotIcon.init();
                    ptUserIcon.init();
                    ptOpenChatBotIcon.init();
                    ptCloseChatBotIcon.init();
                    setFormValidation();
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

