window.AIQAWebUserPage = (() => {
    const pageId = "pg-stats";

    let ptInputProject = null;
    let ptInputDateRange = null;

    let projectId = null;
    let startDate = null;
    let endDate = null;

    let chartMessages = null;
    let chartSessions = null;
    let chartCountries = null;

    const chartOptions = {
        title: {
            align: 'center',
            style: {
                fontSize: '25px',
                fontWeight:  'bold',
            }
        },
        chart: {
            fontFamily: 'inherit',
            toolbar: {
                show: false
            },
        },
        plotOptions: {
            bar: {
                stacked: true,
                horizontal: false,
                endingShape: 'rounded',
                columnWidth: ['30%']
            },
        },
        legend: {
            show: true,
            showForSingleSeries: true,
            position: 'top'
        },
        dataLabels: {
            enabled: false
        },
        stroke: {
            curve: 'smooth',
            show: true,
            width: 2,
            colors: ['transparent']
        },
        xaxis: {
            axisBorder: {
                show: false,
            },
            axisTicks: {
                show: false
            },
            labels: {
                style: {
                    fontSize: '12px'
                }
            }
        },
        yaxis: {
            labels: {
                style: {
                    fontSize: '12px'
                }
            }
        },
        fill: {
            opacity: 1
        },
        states: {
            normal: {
                filter: {
                    type: 'none',
                    value: 0
                }
            },
            hover: {
                filter: {
                    type: 'none',
                    value: 0
                }
            },
            active: {
                allowMultipleDataPointsSelection: false,
                filter: {
                    type: 'none',
                    value: 0
                }
            }
        },
        tooltip: {
            style: {
                fontSize: '12px'
            },
        },
        grid: {
            strokeDashArray: 4,
            yaxis: {
                lines: {
                    show: true
                }
            },
            padding: {
                top: 0,
                right: 0,
                bottom: 0,
                left: 0
            }
        }
    };

    const loadAndDisplayStatistic = () => {
        const loadingElem = AIQAWebUser.showPageLoading();
        AIQAWeb.ajax(
            'get',
            '/web/history/statistic',
            {
                timezone: AIQAWeb.getTZOffset(),
                project_id: projectId || undefined,
                startDate: startDate || undefined,
                endDate: endDate || undefined,
            },
            (success, data, error) => {
                AIQAWebUser.hidePageLoading(loadingElem);
                if (!success) {
                    AIQAWebUser.alert('warning', error);
                    return;
                }
                $('.' + pageId + '-count-total').html(Number(data.count.total).toLocaleString());
                $('.' + pageId + '-count-succeed').html(Number(data.count.succeed).toLocaleString());
                $('.' + pageId + '-count-countries').html(Number(data.count.countries).toLocaleString());
                drawChartForMessages(data.messages);
                drawChartForSessions(data.sessions);
                drawChartForCountries(data.countries);
            });
    }

    const drawChartForMessages = (data) => {
        const element = document.getElementsByClassName(pageId + '-chart-messages')[0];
        if (!element) {
            return;
        }

        const height = parseInt(KTUtil.css(element, 'height'));

        const dates = AIQAWeb.getDateRange(startDate && endDate ? [startDate, endDate] : data.map(item => item.date));
        const succeed = dates.map(c => {
            const item = data.filter(item => item.date === c)[0];
            return item ? item.succeed : null;
        });
        const unresponded = dates.map(c => {
            const item = data.filter(item => item.date === c)[0];
            return item ? item.unresponded : null;
        });
        const failed = dates.map(c => {
            const item = data.filter(item => item.date === c)[0];
            return item ? item.failed : null;
        });

        const options = {...chartOptions};
        options.title.text = "Number of Messages(By Day)";
        options.series = [{
            name: 'Succeed',
            type: 'bar',
            stacked: true,
            data: succeed,
            color: "#4caf50",
        }, {
            name: 'No Info',
            type: 'bar',
            stacked: true,
            data: unresponded,
            color: "#ffef02"
        }, {
            name: 'Failed',
            type: 'bar',
            stacked: true,
            data: failed,
            color: "#e91e63"
        }];
        options.chart.stacked = true;
        options.chart.height = height;
        options.xaxis.categories = AIQAWeb.getDateRange(dates);
        if (chartMessages) {
            chartMessages.updateOptions(options);
        } else {
            chartMessages = new ApexCharts(element, options);
            chartMessages.render();
        }
    }

    const drawChartForSessions = (data) => {
        const element = document.getElementsByClassName(pageId + '-chart-sessions')[0];
        if (!element) {
            return;
        }

        const height = parseInt(KTUtil.css(element, 'height'));

        const dates = AIQAWeb.getDateRange(startDate && endDate ? [startDate, endDate] : data.map(item => item.date));
        const sessions = dates.map(c => {
            const item = data.filter(item => item.date === c)[0];
            return item ? item.sessions : null;
        });

        const options = {...chartOptions};
        options.title.text = "Number of Sessions(By Day)";
        options.series = [{
            name: 'Sessions',
            type: 'bar',
            data: sessions,
            color: "#3e87f4"
        }];
        options.chart.height = height;
        options.xaxis.categories = dates;
        if (chartSessions) {
            chartSessions.updateOptions(options);
        } else {
            chartSessions = new ApexCharts(element, options);
            chartSessions.render();
        }
    }

    const drawChartForCountries = (data) => {
        const element = document.getElementsByClassName(pageId + '-chart-countries')[0];
        if (!element) {
            return;
        }

        const height = parseInt(KTUtil.css(element, 'height'));

        const categories = data.map((item) => item.country);
        const sessions = data.map((item) => item.sessions);
        const messages = data.map((item) => item.messages);

        const options = {...chartOptions};
        options.title.text = "Number of Sessions(By Country)";
        options.series = [{
            name: 'Sessions',
            type: 'bar',
            data: sessions,
        }, {
            name: 'Messages',
            type: 'bar',
            data: messages,
        }];
        options.height = height;
        options.categories = categories;
        if (chartCountries) {
            chartCountries.updateOptions(options);
        } else {
            chartCountries = new ApexCharts(element, options);
            chartCountries.render();
        }
    }

    const cbInputProjectChanged = (id) => {
        projectId = id;
        loadAndDisplayStatistic();
    }

    const cbInputDateRangeApplied = (start, end) => {
        startDate = start?.format();
        endDate = end?.format();
        loadAndDisplayStatistic();
    }

    return {
        init: function () {
            PtMenu.setActive('stats');
            ptInputProject = PtInputProject.getInstance(pageId + '-input-project');
            ptInputProject.init({
                onChanged: cbInputProjectChanged
            });
            ptInputDateRange = PtInputDateRange.getInstance(pageId + '-input-daterange');
            ptInputDateRange.init({
                onApplied: cbInputDateRangeApplied
            });
            loadAndDisplayStatistic();
        }
    }
})();
