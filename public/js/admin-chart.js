
$(function(){
    function monthlyChart() {
        var site_url = $('.site_url').val();
        $.get(site_url + '/get-monthly-sale', function(data){
            if ($("#monthly-chart").length) {
                Highcharts.chart('monthly-chart', {
                    chart: {
                        type: 'column',
                        options3d: {
                            enabled: true,
                            alpha: 10,
                            beta: 25,
                            depth: 70
                        }
                    },
                    title: {
                        text: 'Monthly sales chart'
                    },
                    subtitle: {
                        text: 'Previous 12 months sales data including this month'
                    },
                    plotOptions: {
                        column: {
                            depth: 25
                        }
                    },
                    xAxis: {
                        categories: data.months,
                        labels: {
                            skew3d: true,
                            style: {
                                fontSize: '16px'
                            }
                        }
                    },
                    yAxis: {
                        title: {
                            text: null
                        }
                    },
                    series: [{
                        name: 'Sales',
                        data: data.sum_data//[2, 3, null, 4, 0, 5, 1, 4, 6, 3]
                    }]
                });
            }

        }, 'json');
    }


    function orderChart() {
        var site_url = $('.site_url').val();
        $.get(site_url + '/partner-wise-order', function(data){
            if ($("#monthly-chart").length) {
                Highcharts.chart('order-pie', {
                    chart: {
                        type: 'pie',
                        margin: [0, 0, 0, 0],
                        spacingTop: 0,
                        spacingBottom: 0,
                        spacingLeft: 0,
                        spacingRight: 0,
                        options3d: {
                            enabled: true,
                            alpha: 35,
                            beta: 0
                        }
                    },
                    title: {
                        text: 'Partner order'
                    },
                    accessibility: {
                        point: {
                            valueSuffix: '%'
                        }
                    },
                    tooltip: {
                        pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>'
                    },
                    plotOptions: {
                        pie: {
                            allowPointSelect: true,
                            cursor: 'pointer',
                            size: 180,
                            depth: 35,
                            dataLabels: {
                                size:'100%',
                                enabled: true,
                                format: '{point.name}'
                            }
                        }
                    },
                    series: [{
                        type: 'pie',
                        name: 'Partner Order',
                        data: data
                    }]
                });
            }

        }, 'json');
    }
    monthlyChart();
    orderChart();
});



