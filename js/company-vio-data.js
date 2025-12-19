//Flot Pie Chart



$(function() {
 Morris.Bar({
        element: 'company-violation-bar-chart',
        data: [{
            y: 'Code 204(100 AED)',
            a: 2

        }, {
            y: 'Code 404(340 AED)',
            a: 1

        }, {
            y: 'Code 102(300 AED)',
            a: 5

        }],
        xkey: 'y',
        ykeys: ['a'],
        labels: ['Total violations'],
        hideHover: 'auto',
        barColors:["#a8160a"],
        resize: true
    });

});

$(function() {

    var data = [{
        label: "Successful Tasks",
        data: 20
    }, {
        label: "UnSuccessful Task",
        data: 15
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
        },
        colors:["#0AC92B", "#B21516"]
    });

});


$(function() {
 Morris.Bar({
        element: 'company-warning-bar-chart',
        data: [{
            y: 'Change color',
            a: 10

        }, {
            y: 'First time Warning',
            a: 4

        }, {
            y: 'Third time Warning',
            a: 8

        }],
        xkey: 'y',
        ykeys: ['a'],
        labels: ['Total Warnings'],
        hideHover: 'auto',
        barColors:["#bb5d07"],
        resize: true
    });

});

