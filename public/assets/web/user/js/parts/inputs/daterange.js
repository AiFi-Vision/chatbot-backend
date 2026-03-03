(() => {
    if (window.PtInputDateRange !== undefined) return;
    window.PtInputDateRange = (() => {
        const partId = 'pt-input-daterange';

        const getInstance = (assignedId) => {
            const realId = '.' + partId + '.' + assignedId;

            let onApplied = () => {console.log('onApplied not defined')};

            const setClickEvent = () => {
                $(realId + ' button').click(() => {
                    $(realId + ' input').val('');
                    onApplied();
                });
            }

            const setChangeEvent = () => {
                $(realId).on('apply.daterangepicker', function(e, i) {
                    onApplied(i.startDate, i.endDate);
                });
            }

            return {
                init: (params) => {
                    $(realId + ' input').daterangepicker().val('');
                    setClickEvent();
                    setChangeEvent();
                    onApplied = params.onApplied;
                },
            }
        }

        return {
            getInstance
        }
    })();
})();

