//Flot Pie Chart
$(function() {

    var data = [{
        label: "AL MAHA TRAVEL & TOURISM (L.L.C)",
        data: 13
    }, {
        label: "APOLLO FLIGHT CENTRE (L.L.C)",
        data: 20
    }, {
        label: "GOLDEN CROWN TRAVEL & TOURISM (L.L.C)",
        data: 30
    }, {
        label: "I.T.L TOURISM & TRAVEL (L.L.C)",
        data: 10
    }, {
        label: "NABEELA TRAVELS ( L.L.C )",
        data: 3
    }];

    var plotObj = $.plot($("#violation-report-chart"), data, {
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
        colors:["#0AC92B", "#B21516",'#0000FF', '#87CEEB', '#FFFF00']
    });

});




$(function() {
 Morris.Bar({
        element: 'violation-bar-chart',
        data: [{
            y: '9342',
            a: 12

        }, {
            y: '9345',
            a: 12

        }, {
            y: '9188',
            a: 8

        }, {
            y: '9191',
            a: 8

        }, {
            y: '9190',
            a: 7

        }, {
            y: '9192',
            a: 5

        }, {
            y: '9193',
            a: 2

        }
            , {
            y: '9194',
            a: 4

        }  , {
            y: '9197',
            a: 6

        }, {
            y: '9198',
            a: 7

        }, {
            y: '9202',
            a: 3

        }],
        xkey: 'y',
        ykeys: ['a'],
        labels: ['Total violations'],
        hideHover: 'auto',
        barColors:["#B21516", "#1531B2", "#1AB244", "#B29215"],
        resize: true
    });

});

