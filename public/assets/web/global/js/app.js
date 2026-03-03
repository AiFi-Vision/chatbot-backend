const AIQAWeb = (() => {
    const isEmpty = (value) => {
        if (
            value === undefined ||
            value === null ||
            typeof value === 'string' && value.length === 0 ||
            typeof value === 'object' && Object.keys(value).length === 0
        ) {
            return true;
        }
        return false;
    }

    const ajax = (type, url, data, fileUpload, callback) => {
        if (typeof data === 'function') {
            callback = data;
            data = null;
        }

        if (typeof fileUpload === 'function') {
            callback = fileUpload;
            fileUpload = false;
        }

        if (
            type !== 'GET' &&
            type !== 'get' &&
            type !== 'POST' &&
            type !== 'post' &&
            type !== 'DELETE' &&
            type !== 'delete'
        ) {
            callback(false, null, 'Invalid ajax option.');
        }

        $.ajax({
            type: type,
            url: url,
            data: data,
            dataType: 'json',
            // async: false,
            processData: !fileUpload,
            contentType: fileUpload ? false : 'application/x-www-form-urlencoded',
            success: function (response) {
                console.log()
                if (typeof response === 'object') {
                    if (Number(response.status) === 1) {
                        callback(true, response.data);
                    } else {
                        callback(false, null, response.error);
                    }
                } else {
                    callback(false, null, 'Invalid Response.');
                }
            },
            error: function (err) {
                callback(false, null, 'Ajax error occured.');
            }
        });
    };

    const getFormData = (formElem) => {
        const formData = {};
        const serializedData = $(formElem).serializeArray();
        serializedData.forEach((dataObj) => {
            formData[dataObj.name] = dataObj.value;
        });
        return formData;
    }

    const getTZOffset = () => {
        const tzOffsetMinutes = new Date().getTimezoneOffset();
        const tzOffsetHours = Math.abs(Math.floor(tzOffsetMinutes / 60));
        const tzOffsetMinutesRemainder = Math.abs(tzOffsetMinutes % 60);
        const tzOffsetSign = tzOffsetMinutes < 0 ? '+' : '-';
        return tzOffsetSign + tzOffsetHours.toString().padStart(2, '0') + ':' + tzOffsetMinutesRemainder.toString().padStart(2, '0');
    }

    const getDateRange = (dates) => {
        if (!Array.isArray(dates)) {
            return [];
        }
        for (let i = 0; i < dates.length; i++) {
            dates[i] = moment(dates[i]);
            if (!dates[i].isValid()) {
                dates.splice(i, 1);
                i--;
            }
        }
        if (dates.length === 0) {
            return [];
        }
        dates.sort((a, b) => {
            if (a.isBefore(b)) {
                return -1;
            } else if (a.isAfter(b)) {
                return 1;
            } else {
                return 0;
            }
        });
        const range = [];
        console.log(dates);
        console.log(dates[0].isSameOrBefore(dates[dates.length - 1]));
        i = i.add(1, 'days')
        console.log(i.add(1, 'days'));
        console.log(i);
        // for (let i = dates[0]; i.isSameOrBefore(dates[dates.length - 1]); i.add(1, 'days')) {
        //     console.log(i.isSameOrBefore(dates[dates.length - 1]));
        //     range.push(i.format('YYYY-MM-DD'));
        // }
        console.log(range);
        return range;
    }

    const getChartData = (data, categories) => {
        return categories.map((c) => data[c] || null);
    }

    return {
        isEmpty,
        ajax,
        getFormData,
        getTZOffset,
        getDateRange,
        getChartData,
    }
})();
