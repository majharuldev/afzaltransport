/* global Chart:false */

$(function () {
    'use strict'

    var ticksStyle = {
        fontColor: '#495057',
        fontStyle: 'bold'
    }

    var mode = 'index'
    var intersect = true

    //Admin Trip Report
  
    //-------------
    //-SALES BAR CHART -
    //-------------
    $(document).ready(function () {
        // Fetch the data from the API
        $.ajax({
            url: 'https://afzal.construction.ltd.tramessy.com/tramessy/api/api.php',
            method: 'GET',
            dataType: 'json',
            success: function (response) {
                // Extract labels and datasets from API response
                var labels = response.labels;
                var currentYearData = response.datasets[0].data;
                var previousYearData = response.datasets[1].data;

                // Chart.js code to create the bar chart
                var $salesChart = $('#sales-chart')
                // eslint-disable-next-line no-unused-vars
                var salesChart = new Chart($salesChart, {
                    type: 'bar',
                    data: {
                        labels: labels, // Use dynamic labels from API
                        datasets: [
                            {
                                label: response.datasets[0].label, // Current year
                                backgroundColor: '#11375b',
                                borderColor: '#11375b',
                                data: currentYearData // Current year data from API
                    },
                            {
                                label: response.datasets[1].label, // Previous year
                                backgroundColor: '#ced4da',
                                borderColor: '#ced4da',
                                data: previousYearData // Previous year data from API
                    }
                  ]
                    },
                    options: {
                        maintainAspectRatio: false,
                        tooltips: {
                            mode: 'index',
                            intersect: false
                        },
                        hover: {
                            mode: 'index',
                            intersect: false
                        },
                        legend: {
                            display: true
                        },
                        scales: {
                            yAxes: [{
                                gridLines: {
                                    display: true,
                                    lineWidth: '3px',
                                    color: 'rgba(0, 0, 0, .2)',
                                    zeroLineColor: 'transparent'
                                },
                                ticks: {
                                    beginAtZero: true,
                                    callback: function (value) {
                                        if (value >= 1000) {
                                            value /= 1000;
                                            value += 'k';
                                        }
                                        return '' + value;
                                    }
                                }
                    }],
                            xAxes: [{
                                display: true,
                                gridLines: {
                                    display: false
                                }
                    }]
                        }
                    }
                });
            },
            error: function () {
                alert('Failed to load data');
            }
        });
    });
  

    //-------------
    //- Dealer Sales Report -
    //-------------
    $(document).ready(function () {
        var dealerId = $('#dealer_id').val(); // Ensure dealerId is properly fetched

        // Fetch the data from the API
        $.ajax({
            url: 'https://afzal.construction.ltd.tramessy.com/tramessy/api/api-tms.php',
            method: 'GET',
            dataType: 'json',
            data: {
                dealer_id: dealerId
            },
            success: function (response) {
                // Extract labels and datasets from API response
                var labels = response.labels;
                var currentYearData = response.datasets[0].data;
                var previousYearData = response.datasets[1].data;

                // Chart.js code to create the bar chart
                var $dealersalesChart = $('#dealer-sales-chart');
                var dealersalesChart = new Chart($dealersalesChart, {
                    type: 'bar',
                    data: {
                        labels: labels, // Use dynamic labels from API
                        datasets: [
                            {
                                label: response.datasets[0].label, // Current year label
                                backgroundColor: response.datasets[0].backgroundColor,
                                borderColor: response.datasets[0].borderColor,
                                data: currentYearData // Current year data from API
                            },
                            {
                                label: response.datasets[1].label, // Previous year label
                                backgroundColor: response.datasets[1].backgroundColor,
                                borderColor: response.datasets[1].borderColor,
                                data: previousYearData // Previous year data from API
                            }
                        ]
                    },
                    options: {
                        maintainAspectRatio: false,
                        tooltips: {
                            mode: 'index',
                            intersect: false
                        },
                        hover: {
                            mode: 'index',
                            intersect: false
                        },
                        legend: {
                            display: true
                        },
                        scales: {
                            yAxes: [{
                                gridLines: {
                                    display: true,
                                    lineWidth: '3px',
                                    color: 'rgba(0, 0, 0, .2)',
                                    zeroLineColor: 'transparent'
                                },
                                ticks: {
                                    beginAtZero: true,
                                    callback: function (value) {
                                        if (value >= 1000) {
                                            value /= 1000;
                                            value += 'k';
                                        }
                                        return value;
                                    }
                                }
                            }],
                            xAxes: [{
                                display: true,
                                gridLines: {
                                    display: false
                                }
                            }]
                        }
                    }
                });
            },
            error: function () {
                alert('Failed to load data');
            }
        });
    });

    
    //-------------
    //- Visitor Chart -
    //-------------
    $(document).ready(function () {
        // Select the chart element
        var $visitorsChart = $('#visitors-chart');

        // Make AJAX call to the API
        $.ajax({
            url: 'https://afzal.construction.ltd.tramessy.com/tramessy/api/week-report.php', // Replace with your API URL
            method: 'GET',
            dataType: 'json',
            success: function (data) {
                console.log('API Data:', data); // Debugging: Check API response

                // Extract labels and datasets from API response
                var labels = data.labels;
                var datasets = data.datasets.map(dataset => ({
                    type: 'line',
                    label: dataset.label,
                    data: dataset.data,
                    backgroundColor: 'transparent',
                    borderColor: dataset.borderColor,
                    pointBorderColor: dataset.borderColor,
                    pointBackgroundColor: dataset.borderColor,
                    fill: false
                }));

                // Create the chart with the dynamic data
                var ctx = document.getElementById('visitors-chart').getContext('2d');
                var visitorsChart = new Chart(ctx, {
                    type: 'line', // Specify chart type
                    data: {
                        labels: labels,
                        datasets: datasets
                    },
                    options: {
                        maintainAspectRatio: false,
                        tooltips: {
                            mode: 'index',
                            intersect: false
                        },
                        hover: {
                            mode: 'nearest',
                            intersect: true
                        },
                        legend: {
                            display: true // Enable legend to show labels like "Current Week" and "Previous Week"
                        },
                        scales: {
                            yAxes: [{
                                gridLines: {
                                    display: true,
                                    lineWidth: '4px',
                                    color: 'rgba(0, 0, 0, .2)',
                                    zeroLineColor: 'transparent'
                                },
                                ticks: {
                                    beginAtZero: true,
                                    suggestedMax: 5 // Adjust based on your dataset range
                                }
                }],
                            xAxes: [{
                                gridLines: {
                                    display: false
                                }
                }]
                        }
                    }
                });
            },
            error: function (jqXHR, textStatus, errorThrown) {
                console.error('Error fetching the API data:', textStatus, errorThrown);
            }
        });
    });

  
    //-------------
    //- BAR CHART -
    //-------------
    $(document).ready(function () {
        // Fetch data from the API using AJAX
        $.ajax({
            url: 'https://afzal.construction.ltd.tramessy.com/tramessy/api/yearly-cost.php',
            method: 'GET',
            dataType: 'json',
            success: function (data) {
                // Create the bar chart data structure
                var barChartData = {
                    labels: data.labels,
                    datasets: [
                        {
                            label: data.datasets[1].label, // 2023
                            backgroundColor: '#ced4da',
                            borderColor: '#ced4da',
                            pointRadius: false,
                            pointColor: '#3b8bba',
                            pointStrokeColor: 'rgba(60, 141, 188, 1)',
                            pointHighlightFill: '#fff',
                            pointHighlightStroke: '#ced4da',
                            data: data.datasets[1].data.map(Number) // Convert string to number
                    },
                        {
                            label: data.datasets[0].label, // 2024
                            backgroundColor: '#3d9970',
                            borderColor: '#3d9970',
                            pointRadius: false,
                            pointColor: 'rgba(210, 214, 222, 1)',
                            pointStrokeColor: '#c1c7d1',
                            pointHighlightFill: '#fff',
                            pointHighlightStroke: '#007bff',
                            data: data.datasets[0].data.map(Number) // Convert string to number
                    }
                ]
                };

                // Initialize the chart with barChartData
                var barChartCanvas = $('#barChart').get(0).getContext('2d')
                var barChartData = $.extend(true, {}, barChartData)
                var temp0 = barChartData.datasets[0]
                var temp1 = barChartData.datasets[1]
                barChartData.datasets[0] = temp1
                barChartData.datasets[1] = temp0

                var barChartOptions = {
                    responsive: true,
                    maintainAspectRatio: false,
                    datasetFill: false
                }

                new Chart(barChartCanvas, {
                    type: 'bar',
                    data: barChartData,
                    options: barChartOptions
                })
            },
            error: function (jqXHR, textStatus, errorThrown) {
                console.error('Error fetching data:', textStatus, errorThrown);
            }
        });


    });


  
    //-------------
    //-Dealer Individul BAR CHART -
    //-------------
    $(document).ready(function () {
         var dealerId = $('#dealer_id').val(); // Ensure dealerId is properly fetched
    // Fetch data from the API using AJAX
    $.ajax({
        url: 'https://afzal.construction.ltd.tramessy.com/tramessy/api/product-type-count.php',
        method: 'GET',
        dataType: 'json',
        data: {
                dealer_id: dealerId
        },
        success: function (data) {
            // Process API data to extract labels and quantities
            var labels = data.map(function(item) {
                return item.product_type;
            });
            var quantities = data.map(function(item) {
                return Number(item.total_qty); // Ensure the values are numbers
            });

            // Create the bar chart data structure
            var barChartData = {
                labels: labels,
                datasets: [
                    {
                        label: 'Product Quantity',
                        backgroundColor: '#17a2b8', // You can change the color
                        borderColor: '#17a2b8',
                        pointRadius: false,
                        pointColor: 'rgba(210, 214, 222, 1)',
                        pointStrokeColor: '#c1c7d1',
                        pointHighlightFill: '#fff',
                        pointHighlightStroke: '#007bff',
                        data: quantities
                    }
                ]
            };

            // Initialize the chart with barChartData
            var barChartCanvas = $('#totalDeliveryBarChart').get(0).getContext('2d');
            var barChartOptions = {
                responsive: true,
                maintainAspectRatio: false,
                datasetFill: false
            };

            new Chart(barChartCanvas, {
                type: 'bar',
                data: barChartData,
                options: barChartOptions
            });
        },
        error: function (jqXHR, textStatus, errorThrown) {
            console.error('Error fetching data:', textStatus, errorThrown);
        }
    });
});


  
})

// lgtm [js/unused-local-variable]
