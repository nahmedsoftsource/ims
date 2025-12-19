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

$(function() {

    var data = [{
        label: "Active Tasks",
        data: 3
    }, {
        label: "Completed Tasks",
        data: 15
    }, {
        label: "Pending Tasks",
        data: 8
    }];

    var plotObj = $.plot($("#ind-inspectors-report-chart"), data, {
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


$(function() {
 Morris.Bar({
        element: 'violation-bar-chart',
        data: [{
            y: 'Code 204(100 AED)',
            a: 4

        }, {
            y: 'Code 404(340 AED)',
            a: 6

        }, {
            y: 'Code 102(300 AED)',
            a: 2

        }],
        xkey: 'y',
        ykeys: ['a'],
        labels: ['Total violations'],
        hideHover: 'auto',
        barColors:["#B21516", "#1531B2", "#1AB244", "#B29215"],
        resize: true
    });

});

$(function() {
 Morris.Bar({
        element: 'warning-bar-chart',
        data: [{
            y: 'Ahmad Darraj',
            a: 5

        }, {
            y: 'Amal Al Johari',
            a: 3

        }, {
            y: 'Banan Abdalla',
            a: 1

        }, {
            y: 'Anthony',
            a: 7

        }, {
            y: 'Muhammad ali',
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
$(function() {
 Morris.Bar({
        element: 'ins-warning-bar-chart',
        data: [{
            y: 'Ajman FH',
            a: 2

        }, {
            y: 'Darby Group',
            a: 3

        }, {
            y: 'Darby INC',
            a: 6

        }],
        xkey: 'y',
        ykeys: ['a'],
        labels: ['Total Warnings'],
        hideHover: 'auto',
        barColors:["#bb5d07"],
        resize: true
    });

});

$('.individual_ins_container').hide();