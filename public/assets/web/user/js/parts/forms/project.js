(() => {
    if (window.PtProjectForm !== undefined) return;
    window.PtProjectForm = (() => {
        const partId = 'pt-form-project';
        const deafaultChatBotIcon = '/assets/web/user/images/svg/chatbot.svg';

        const getInstance = (assignedId) => {
            const realId = '.' + partId + '.' + assignedId;

            // let ptImageInput = null;

            let formValidator = null;

            let cbWithData = () => {
                console.log('cbWithData is not defined');
            };

            const reset = () => {
                // ptImageInput.reset();
                // ptImageInput.setImage(deafaultChatBotIcon);
                formValidator.resetForm();
                $(realId)[0].reset();
            }

            const setFormValidation = () => {
                formValidator = $(realId).validate({
                    errorClass: 'app-form-validation-error',
                    rules: {
                        name: {
                            required: true,
                        },
                        // chatbot_title: {
                        //     required: true,
                        // },
                        llm_id: {
                            required: true,
                        },
                        embedding_id: {
                            required: true,
                        },
                        distance: {
                            required: true,
                        },
                    },
                    messages: {
                        name: {
                            required: 'Please enter project name.',
                        },
                        // chatbot_title: {
                        //     required: 'Please enter ChatBot title.',
                        // },
                        llm_id: {
                            required: 'Please select LLM.',
                        },
                        embedding_id: {
                            required: 'Please select embedding.',
                        },
                        distance: {
                            required: 'Please enter distance.',
                        },

                    },
                    // ignore: realId + ' input[type="file"], ' + realId + ' input[type="hidden"]',
                    submitHandler: function (element, event) {
                        event.preventDefault();
                        const data = AIQAWeb.getFormData(realId);
                        const formData = new FormData();
                        for (const key in data) {
                            formData.append(key, data[key]);
                        }
                        // const chatboticonFile = ptImageInput.getImage();
                        // if (!AIQAWeb.isEmpty(chatboticonFile)) {
                        //     formData.append('chatboticonFile', chatboticonFile);
                        // }
                        formData.append('_token', csrf_token);
                        cbWithData(formData);
                    }
                });
            }

            const setDataToEmbeddingSelect = () => {
                AIQAWeb.ajax('get', '/web/embeddings', (success, data, error) => {
                    if (!success) {
                        AIQAWebUser.alert('warning', error);
                        return;
                    }
                    const platforms = {};
                    for (let i = 0; i < data.length; i++) {
                        const {id, name, platform} = data[i];
                        platforms[platform] = platforms[platform] || {htmlTxt: ''};
                        platforms[platform].htmlTxt += '<option value="' + id + '">' + name + '</option>';
                    }
                    let htmlTxt = '';
                    const platformNames = {
                        openai: 'OpenAI',
                        huggingface: 'Hugging Face'
                    };
                    for (const platform in platforms) {
                        htmlTxt += '<optgroup label="' + (platformNames[platform] || platform) + '">';
                        htmlTxt += platforms[platform].htmlTxt;
                        htmlTxt += '</optgroup>';
                    }
                    $(realId + ' select[name="embedding_id"]').html(htmlTxt);
                });
            }

            const setDataToLLMSelect = () => {
                AIQAWeb.ajax('get', '/web/llms', (success, data, error) => {
                    if (!success) {
                        AIQAWebUser.alert('warning', error);
                        return;
                    }
                    let htmlTxt = '';
                    for (let i = 0; i < data.length; i++) {
                        htmlTxt += '<option value="' + data[i].id + '">' + data[i].name + '</option>';
                    }
                    $(realId + ' select[name="llm_id"]').html(htmlTxt);
                });
            }

            const setData = (data) => {
                // ptImageInput.setImage(data.chatbot_icon);
                $(realId + ' input[name="name"]').val(data.name);
                // $(realId + ' input[name="chatbot_title"]').val(data.chatbot_title);
                $(realId + ' select[name="llm_id"]').val(data.llm.id);
                $(realId + ' select[name="embedding_id"]').val(data.embedding.id);
                $(realId + ' input[name="distance"]').val(data.distance);
                $(realId + ' input[name="api_key"]').val(data.api_key);
            };

            const submit = () => {
                $(realId).submit();
            };

            const setEmbeddingDisabled = () => {
                $(realId + ' select[name="embedding_id"]').prop('disabled', true);
            }

            const setEmbeddingEnabled = () => {
                $(realId + ' select[name="embedding_id"]').prop('disabled', false);
            }

            const showAPIKey = () => {
                $(realId + ' input[name="api_key"]').parents('.form-group').show();
            }

            const hideAPIKey = () => {
                $(realId + ' input[name="api_key"]').parents('.form-group').hide();
            }

            return {
                init: (params) => {
                    // ptImageInput = PtImageInput.getInstance(partId + '-' + assignedId + '-image-input');
                    // ptImageInput.init();
                    setFormValidation();
                    setDataToEmbeddingSelect();
                    setDataToLLMSelect();
                    cbWithData = params.cbWithData;
                },
                reset,
                setData,
                submit,
                setEmbeddingDisabled,
                setEmbeddingEnabled,
                showAPIKey,
                hideAPIKey,
            }
        }

        return {
            getInstance
        }
    })();
})();

