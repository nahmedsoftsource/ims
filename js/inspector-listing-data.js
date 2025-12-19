//Flot Pie Chart
$(function() {

    var data = [{
        label: "Active Inspectors",
        data: 3
    }, {
        label: "Inactive Inspectors",
        data: 2
    }];

    var plotObj = $.plot($("#inspectors-report-chart"), data, {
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
        colors:["#0AC92B", "#B21516",]
    });

});

$(function() {

    var data = [{
        label: "Active Tasks",
        data: 20
    }, {
        label: "Completed Tasks",
        data: 40
    }, {
        label: "Pending Tasks",
        data: 28
    }];

    var plotObj = $.plot($("#task-report-chart"), data, {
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
        colors:["#0000FF" , "#0AC92B", "#B21516"]
    });

});



/*

$(function() {
 Morris.Bar({
        element: 'warning-bar-chart',
        data: [{
            y: 'Jonny',
            a: 5

        }, {
            y: 'Darby',
            a: 3

        }, {
            y: 'David',
            a: 1

        }, {
            y: 'Anthony',
            a: 7

        }, {
            y: 'Ali',
            a: 5

        }],
        xkey: 'y',
        ykeys: ['a'],
        labels: ['Total Warnings'],
        hideHover: 'auto',
        barColors:["#bb5d07"],
        resize: true
    });

});
*/
