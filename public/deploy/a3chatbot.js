(() => {
    if (window.A3ChatBot) {
        return;
    }
    window.A3ChatBot = {};
    const scripts = Array.from(document.getElementsByTagName("script"));
    const a3script = scripts.filter((script) => {
        if (
            typeof script.src === "string" &&
            script.src.includes("a3chatbot.js")
        ) {
            return 1;
        }
    })[0];
    if (!a3script) {
        return;
    }
    const { src } = a3script;
    if (!src) {
        return;
    }
    const query = src.replace(/^[^\?]+\??/, "");
    const params = new URLSearchParams(query);
    const apikey = params.get("apikey");
    const lang = params.get("lang");
    const title = params.get("title");
    const helloMessage = params.get("hello_message");
    if (!apikey) {
        return;
    }
    const div = document.getElementById("a3chatbot");
    if (!div) {
        return;
    }
    const baseUrl = 'https://aeonai.ai';
    let loading = true;
    div.innerHTML = "<iframe id='a3chatbot-iframe' src='" + baseUrl + "/_chatbot?apikey=" + apikey + "&lang=" + lang + (title ? "&title=" + title : "") + (helloMessage ? "&hello_message=" + helloMessage : "") + "'></iframe>";
    div.innerHTML += "<button id='a3chatbot-toggle'></button>";
    const iframe = document.getElementById("a3chatbot-iframe");
    iframe.onload = () => {
        loading = false;
    };
    const toggle = document.getElementById("a3chatbot-toggle");
    const xhr = new XMLHttpRequest();
    xhr.open('GET', baseUrl + '/chatbot/style?apikey=' + apikey);
    xhr.setRequestHeader('Content-Type', 'application/json');
    xhr.onload = () => {
        const response = JSON.parse(xhr.responseText);
        const setIframeBorder = () => {
            const screenWidth = window.innerWidth;
            if (screenWidth > 768) {
                iframe.style.border = '2px solid ' + response.data?.iframe_border_color;
            } else {
                iframe.style.border = 'unset';
            }
        }
        setIframeBorder();
        window.addEventListener('resize', () => {
            setIframeBorder();
        });
        const defaultOpened = '/assets/global/images/svg/close_chatbot.svg';
        const defaultClosed = '/assets/global/images/svg/open_chatbot.svg';
        const bgOpened = 'url("' + baseUrl + (response.data?.close_chatbot_icon || defaultOpened) + '") no-repeat center';
        const bgClosed = 'url("' + baseUrl + (response.data?.open_chatbot_icon || defaultClosed) + '") no-repeat center';
        let opened = null;
        const open = () => {
            opened = true;
            iframe.style.display = "block";
            setTimeout(() => {
                iframe.classList.add("open");
            }, 50);
            toggle.style.background = bgOpened;
        }
        const close = () => {
            opened = false;
            iframe.classList.remove("open");
            setTimeout(() => {
                iframe.style.display = "none";
            }, 300);
            toggle.style.background = bgClosed;
        }
        close();
        toggle.addEventListener("click", () => {
            if (opened) {
                close();
            } else {
                open();
            }
        });
        window.A3ChatBot.sendMessage = (message) => {
            open();
            iframe.contentWindow.postMessage({type: 'new-message', message}, baseUrl);
        }
        window.A3ChatBot.setPosition = (bottom, right) => {
            div.style.bottom = bottom + 'px';
            div.style.right = right + 'px';
        }
        window.A3ChatBot.setUserAvatar = (url) => {
            let counter = 100;
            let intervalId = setInterval(function() {
                if (counter === 0 || !loading) {
                    clearInterval(intervalId);
                }
                if (!loading) {
                    iframe.contentWindow.postMessage({type: 'set-useravatar', url}, baseUrl);
                }
                counter--;
            }, 100);
        }
    };
    xhr.onerror = () => {
    };
    xhr.send();
})();
