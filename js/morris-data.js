$(function() {
 Morris.Bar({
        element: 'violation-bar-chart',
        data: [{
            y: 'Ajman FH',
            a: 10

        }, {
            y: 'Darby Group',
            a: 4

        }, {
            y: 'Darby INC',
            a: 8

        }],
        xkey: 'y',
        ykeys: ['a'],
        labels: ['Total violations'],
        hideHover: 'auto',
        barColors:["#B21516", "#1531B2", "#1AB244", "#B29215"],
        resize: true
    });

});

//Flot Pie Chart
$(function() {

    var data = [{
        label: "UnSuccessful Inspections",
        data: 2
    }, {
        label: "Successful Inspection",
        data: 5
    }, {
        label: "No of Violations",
        data: 6
    }];

    var plotObj = $.plot($("#individual-company-bar-chart"), data, {
        series: {
            pie: {
                show: true
            }
        },
        grid: {
            hoverable: true
        },
        tooltip: true,
        tooltipOpts: {
            content: "%p.0%, %s", // show percentages, rounding to 2 decimal places
            shifts: {
                x: 20,
                y: 0
            },
            defaultTheme: false
        }
    });

});

$('.individual_report').fadeOut();