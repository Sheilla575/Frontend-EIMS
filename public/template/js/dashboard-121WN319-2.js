(function ($) {
    /* "use strict" */

    var dzChartlist = (function () {
        let draw = Chart.controllers.line.__super__.draw; //draw shadow
        var screenWidth = $(window).width();

        var donutChart1 = function () {
            $("span.donut-1").peity("donut", {
                width: "86",
                height: "86",
            });
        };
        var donutChart2 = function () {
            $("span.donut-2").peity("donut", {
                width: "232",
                height: "232",
            });
        };
        var lineChart = function () {
            //dual line chart
            if (jQuery("#lineChart").length > 0) {
                const lineChart = document
                    .getElementById("lineChart")
                    .getContext("2d");

                Chart.controllers.line = Chart.controllers.line.extend({
                    draw: function () {
                        draw.apply(this, arguments);
                        let nk = this.chart.chart.ctx;
                        let _stroke = nk.stroke;
                        nk.stroke = function () {
                            nk.save();
                            // nk.shadowColor = 'rgba(78, 54, 226, .5)';
                            nk.shadowBlur = 10;
                            nk.shadowOffsetX = 0;
                            nk.shadowOffsetY = 0;
                            _stroke.apply(this, arguments);
                            nk.restore();
                        };
                    },
                });

                lineChart.height = 20;

                new Chart(lineChart, {
                    type: "line",
                    data: {
                        defaultFontFamily: "Poppins",
                        labels: [
                            "Jan",
                            "Feb",
                            "Mar",
                            "Apr",
                            "May",
                            "Jun",
                            "Jul",
                            "Aug",
                            "Sep",
                            "Oct",
                            "Nov",
                            "Dec",
                        ],
                        datasets: [
                            {
                                label: "My First dataset",
                                data: [
                                    120, 125, 220, 440, 430, 310, 350, 490, 505,
                                    500, 560, 580,
                                ],
                                borderColor: "rgb(60,33,247)",
                                borderWidth: "5",
                                pointHoverRadius: 10,
                                backgroundColor: "transparent",
                                pointBackgroundColor: "rgba(78, 54, 226, 1)",
                            },
                            {
                                label: "My First dataset",
                                data: [
                                    200, 180, 50, 50, 330, 430, 380, 390, 480,
                                    390, 350, 500,
                                ],
                                borderColor: "rgb(255,202,31)",
                                borderWidth: "5",
                                backgroundColor: "transparent",
                                pointHoverRadius: 10,
                                pointBorderWidth: 5,
                                pointBorderColor: "rgba(255, 255, 255, 1)",
                                pointBackgroundColor: "rgba(27, 208, 132, 1)",
                            },
                        ],
                    },
                    options: {
                        legend: false,
                        tooltips: {
                            mode: "index",
                            intersect: false,
                        },
                        hover: {
                            mode: "nearest",
                            intersect: true,
                        },
                        scales: {
                            yAxes: [
                                {
                                    ticks: {
                                        beginAtZero: true,
                                        max: 700,
                                        min: 0,
                                        stepSize: 100,
                                        padding: 10,
                                    },
                                },
                            ],
                            xAxes: [
                                {
                                    ticks: {
                                        padding: 5,
                                    },
                                },
                            ],
                        },
                        elements: {
                            point: {
                                radius: 0,
                            },
                        },
                    },
                });
            }
        };
        // Grafik Progress
        var grafikProgress = function () {
            var options = {
                series: [
                    {
                        name: "Plan Progress",
                        data: [14, 2, 25, 15, 25, 28, 38, 46],
                    },
                    {
                        name: "Actual Progress",
                        data: [11, 20, 31, 20, 41, 49, 65, 85],
                    },
                ],
                chart: {
                    height: 350,
                    type: "bar",
                    stacked: false,
                },
                dataLabels: {
                    enabled: false,
                },
                stroke: {
                    // width: [1, 1, 4]
                    width: [1, 1, 4],
                    curve: "straight",
                    dashArray: [0, 0, 5, 8],
                },
                title: {
                    text: "",
                    align: "left",
                    offsetX: 110,
                },
                xaxis: {
                    categories: [
                        "Januari",
                        "Febuary",
                        "Maret",
                        "April",
                        "Mei",
                        "Juni",
                        "July",
                        "'Agustus",
                        "September",
                    ],
                },
                yaxis: [
                    {
                        axisTicks: {
                            show: true,
                        },
                        axisBorder: {
                            show: true,
                            color: "#008FFB",
                        },
                        labels: {
                            formatter: function (y) {
                                return y.toFixed(0) + "% ";
                            },
                        },
                        title: {
                            text: "Persentase",
                            style: {
                                color: "#008FFB",
                            },
                        },
                        tooltip: {
                            enabled: true,
                        },
                    },
                ],
                tooltip: {
                    fixed: {
                        enabled: true,
                        position: "topLeft", // topRight, topLeft, bottomRight, bottomLeft
                        offsetY: 30,
                        offsetX: 60,
                    },
                },
                legend: {
                    horizontalAlign: "left",
                    offsetX: 40,
                },
            };

            var grafikProgress = new ApexCharts(
                document.querySelector("#grafikProgress"),
                options
            );
            grafikProgress.render();
        };

        // Chart Erning & Cost
        var chartBar2 = function () {
            function formatRupiah(value) {
                const formatter = new Intl.NumberFormat("id-ID", {
                    style: "currency",
                    currency: "IDR",
                });
                return formatter.format(value);
            }
            var options = {
                series: [
                    {
                      name: "Cum. Actual Cost",
                      data: [
                        5000000, 10000000, 15000000, 20000000, 25000000, 30000000,
                        null, null, null, null, null, null
                      ],
                    },
                    {
                      name: "Cum. Cost Forecast",
                      data: [
                        null, null, null, null, null, 30000000,
                        40000000, 55000000, 70000000, 85000000, 100000000, 120000000
                      ],
                    },
                    {
                      name: "Cum. Actual Earning",
                      data: [
                        13261622, 26523244, 39784867, 53046489, 66308111, 79569733,
                        null, null, null, null, null, null
                      ],
                    },
                    {
                      name: "Cum. Earning Forecast",
                      data: [
                        null, null, null, null, null, 79569733,
                        92831356, 106831978, 116100400, 125000000, 135000000, 145000000
                      ],
                    },
                    {
                      name: "Cum. Actual Progress",
                      data: [
                        5000000, 10000000, 15000000, 20000000, 25000000, 30000000,
                        null, null, null, null, null, null
                      ],
                    },
                    {
                      name: "Cum. Progress Forecast",
                      data: [
                        null, null, null, null, null, 30000000,
                        45000000, 60000000, 80000000, 95000000, 110000000, 125000000
                      ],
                    }
                  ],
                  
                chart: {
                    height: 550,
                    type: "area",
                    width: '100%',
                    zoom: {
                        enabled: false,
                    }
                },
                colors: ['#D62828','#D62828', '#FCBF49','#FCBF49','#003049','#003049'], 
                fill: {
                    type: 'gradient', // atau 'gradient' jika pakai gradasi
                    opacity: 0.1   // nilai antara 0 (transparan) sampai 1 (solid)
                  },
                dataLabels: {
                    enabled: false,
                },
                stroke: {
                    width: [9, 5, 9, 5, 9, 5],
                    curve: "smooth",
                    dashArray: [0, 9, 0, 9, 0, 9],
                },
                yaxis: {
                    labels: {
                        formatter: function (value) {
                            return formatRupiah(value);
                        },
                        show: true,
                        align: 'left',
                        minWidth: 0,
                        maxWidth: 760,  // pastikan cukup untuk angka besar
                        style: {
                            fontSize: '18px',
                        },
                        offsetX: 0 // bisa ditambah ke negatif kalau perlu geser kiri
                    },
                    tickAmount: 5,
                },
                title: {
                    // text: 'Product Trends by Month',
                    align: "left",
                },
                grid: {
                    row: {
                        colors: ["transparent"], // takes an array which will be repeated on columns
                        opacity: 0.5,
                    },
                    padding: {
                        left: 50,  // tambahkan ini untuk memberi ruang di kiri (Y-axis)
                        right: 9,
                        top: 30,
                        bottom: 30
                    }
                },
                xaxis: {
                    categories: [
                        "Jan",
                        "Feb",
                        "Mar",
                        "Apr",
                        "May",
                        "Jun",
                        "Jul",
                        "Aug",
                        "Sep",
                        "Okt",
                        "Nov",
                        "Dec",
                    ],
                },
            };

            var chartBar2 = new ApexCharts(
                document.querySelector("#chartBar2"),
                options
            );
            chartBar2.render();
        };

        // Chart Erning & Cost v.2
        var chartdashboard = function () {
            function formatRupiah(value) {
                const formatter = new Intl.NumberFormat("id-ID", {
                    style: "currency",
                    currency: "IDR",
                });
                return formatter.format(value);
            }
            var options = {
                series: [
                    {
                      name: "Cum. Actual Earning",
                      data: [
                        5100772331, 5898242331, 37806166993, 39502206993, 41058726993,
                        42900000000, 44900000000, 44900000000, 44900000000, 44900000000,
                        44900000000, 44900000000
                      ]
                    },
                    {
                      name: "Cum. Actual Cost",
                      data: [
                        205125387, 32559636, 5000099642, 5564124642, 5960525549,
                        4669684885, 4669684885, 4669684885, 4669684885, 4669684885,
                        4669684885, 4669684885
                      ]
                    },
                    {
                      name: "Cum. Actual Income",
                      data: [
                        4895646944, 5865642695, 32806067351, 33938082351, 35098201444,
                        38230315115, 40230315115, 40230315115, 40230315115, 40230315115,
                        40230315115, 40230315115
                      ]
                    }
                ],
                chart: {
                    height: 550,
                    width: "100%",
                    type: "line",
                    zoom: {
                        enabled: false,
                    }, 
                    toolbar: { show: !1 }
                },
                colors: ['#FCBF49','#D62828','#003049'], 
                grid: {
                    padding: {
                      left: 80,     // ubah dari default (biasanya 30) ke 80 atau lebih
                      right: 30,
                      top: 30,
                      bottom: 30
                    }
                },
                forecastDataPoints: {
                    count: [8],
                },
                stroke: {
                    show: !0,
                    width: [5, 5, 5],
                    curve: "smooth",
                    dashArray: [0, 0, 0],
                },
                tooltip: {
                    y: {
                        formatter: function (value) {
                            return formatRupiah(value);
                        },
                    },
                    style:{
                        backgroundColor: "#000",
                    }
                },
                dataLabels: { enabled: !1 },
                responsive: [
                {
                    breakpoint: 480,
                    options: { legend: { position: 'bottom', offsetX: -10, offsetY: 0 } }
                }
                ],
                yaxis: {
                    labels: 
                        {
                        formatter: function (value) {
                            return formatRupiah(value);
                        },
                        style:{
                            fontSize: "18px",
                            colors: "#fff",
                            backgroundColor: "#000",
                        },
                        show: true,
                        align: 'left',
                        minWidth: 0,
                        maxWidth: 960, 
                        offsetX: 0,
                    },
                    
                },
                xaxis: {
                    categories: [
                        "Jan",
                        "Feb",
                        "Mar",
                        "Apr",
                        "May",
                        "Jun",
                        "Jul",
                        "Aug",
                        "Sep",
                        "Okt",
                        "Des",
                    ],
                    labels:{
                        style:{
                            color: "#fff",
                            fontSize: "22px",
                    }}
                },
                // title: {
                //     text: "Grafik Earning, Cost & Income 2024",
                //     align: "left",
                //     style: {
                //         fontSize: "18px",
                //         color: '#fff',
                //     },
                // },
                legend: {
                    position: 'top',
                    fontSize: "20px",
                    color: "#fff",
                    labels:{
                        color: "#fff",
                    },
                },
                
            };

            var chartdashboard = new ApexCharts(
                document.querySelector("#chartdashboard"),
                options
            );
            chartdashboard.render();
        };

        // Chart Page Main-Report Chart Erning & Cost
        var chartIncome = function () {
            function formatRupiah(value) {
                const formatter = new Intl.NumberFormat("id-ID", {
                    style: "currency",
                    currency: "IDR",
                });
                return formatter.format(value);
            }
            var options = {
                series: [
                    {
                        name: "Actual Income",
                        data: [
                            300, 100, 450,  0, 0, 0, 0, 0, 0, 0, 0, 0
                        ],
                    },
                    {
                        name: "Plan Income",
                        data: [
                            235, 455, 200, 100, 560,
                            543, 200, 450, 350, 550, 654, 654
                        ],
                    },
                ],
                chart: {
                    height: 550,
                    width: "100%",
                    type: "bar",
                    stacked: !1,
                    columnWidth: '50%',
                },
                grid: {
                    row: {
                        colors: ["transparent"], // takes an array which will be repeated on columns
                        opacity: 0.5,
                    },
                    padding: {
                        left: 80,  // tambahkan ini untuk memberi ruang di kiri (Y-axis)
                        right: 90,
                        top: 30,
                        bottom: 30
                    }
                },
                colors: ['#F44336', '#ed8030'], 
                dataLabels: {
                    enabled: false,
                },
                plotOptions: {
                    bar: {
                        horizontal: !1,
                        columnWidth: '70%',
                        borderRadius: 9,
                    }, 
                    stroke: {
                    curve: 'smooth'
                    },
                },
                title: {
                    // text: 'Product Trends by Month',
                    align: "left",
                },
                tooltip: {
                    y: {
                        formatter: function (value) {
                            return formatRupiah(value);
                        }, 
                    },
                    style:{
                        fontSize:"16px"
                    }
                    
                }, 
                legend:{
                    position: 'top',         // posisi vertikal: top / bottom / left / right
                    horizontalAlign: 'center', 
                    fontSize: "22px",
                    margin:{
                        right: "8px"
                    }
                },
                yaxis: {
                    labels: {
                        show: true,
                        align: 'right',
                        minWidth: 0,
                        maxWidth: 960,  // pastikan cukup untuk angka besar
                        style: {
                            fontSize: '12px',
                        },
                        offsetX: 0 // bisa ditambah ke negatif kalau perlu geser kiri
                    },
                    tickAmount: 5,
                },
                xaxis: {
                    categories: [
                        "Jan",
                        "Feb",
                        "Mar",
                        "Apr",
                        "May",
                        "Jun",
                        "Jul",
                        "Aug",
                        "Sep",
                        "Okt",
                        "Nov",
                        "Dec",
                    ],
                    style:{
                        align:"center"
                    }
                },
                title: {
                    text: "",
                    align: "left",
                    style: {
                        fontSize: "22px",
                    },
                },
               
            };

            var chartIncome = new ApexCharts(
                document.querySelector("#chartIncome"),
                options
            );
            chartIncome.render();
        };

        // Chart EAC Dasboard
        var cahrtEACDashboard = function () {
            function formatRupiah(value) {
                const formatter = new Intl.NumberFormat("id-ID", {
                    style: "currency",
                    currency: "IDR",
                });
                return formatter.format(value);
            }
            var options = {
                series: [
                    {
                        name: "Plan Balance",
                        type: "column",
                        data: [
                            140000000, 20000000, 250000000, 150000000,
                            250000000, 280000000, 380000000, 460000000,
                            850000000, 41000000, 605000000, 65000000,
                        ],
                    },
                    {
                        name: "Plan Balance",
                        type: "column",
                        data: [
                            110000000, 30000000, 310000000, 40000000, 490000000,
                            650000000, 850000000, 41000000, 605000000, 65000000,
                            401000000, 850000000,
                        ],
                    },
                    {
                        name: "Planned Value (PV)",
                        type: "line",
                        data: [
                            20500000, 290000000, 370000000, 360000000,
                            440000000, 450000000, 500000000, 580000000,
                            110000000, 30000000, 310000000, 40000000,
                        ],
                    },
                    {
                        name: "Earned Value (EV)",
                        type: "line",
                        data: [
                            290000000, 37000000, 36000000, 45000000, 507000000,
                            58000000, 490000000, 65000000, 850000000, 41000000,
                            605000000, 50000000,
                        ],
                    },
                    {
                        name: "Actual Cost",
                        type: "line",
                        data: [
                            140000000, 252900000, 37000000, 310000000, 40000000,
                            490000000, 490000000, 850000000, 850000000,
                            41000000, 605000000,
                        ],
                    },

                    {
                        name: "Cash-In Plan",
                        type: "line",
                        data: [20, 29, 37, 36, 44, 45, 50, 58],
                    },

                    {
                        name: "Cash-Out Plan",
                        type: "line",
                        data: [20, 29, 37, 36, 44, 45, 50, 58],
                    },
                ],
                chart: {
                    height: 350,
                    type: "line",
                    stacked: false,
                },
                forecastDataPoints: {
                    count: [4],
                },
                dataLabels: {
                    enabled: false,
                },
                stroke: {
                    width: [1, 1, 4],
                    curve: "smooth",
                },
                title: {
                    text: "Data Analysis 2024",
                    align: "left",
                    offsetX: 110,
                },
                xaxis: {
                    categories: [
                        "Jan 2024",
                        "Feb 2024",
                        "Mar 2024",
                        "Apr 2024",
                        "May 2024",
                        "Jun 2024",
                        "Jul 2024",
                        "Aug 2024",
                        "Sep 2024",
                        "Okt 2024",
                        "Nov 2024",
                        "Des 2024",
                    ],
                },
                yaxis: [
                    {
                        seriesName: "Income",
                        axisTicks: {
                            show: true,
                        },
                        axisBorder: {
                            show: true,
                            color: "#008FFB",
                        },
                        labels: {
                            formatter: function (value) {
                                return formatRupiah(value);
                            },
                            style: {
                                colors: "#008FFB",
                            },
                        },
                        title: {
                            text: "Income (thousand crores)",
                            style: {
                                color: "#008FFB",
                            },
                        },
                        tooltip: {
                            enabled: true,
                        },
                    },
                ],
                tooltip: {
                    y: {
                        formatter: function (value) {
                            return formatRupiah(value);
                        },
                    },
                    fixed: {
                        enabled: true,
                        position: "topLeft", // topRight, topLeft, bottomRight, bottomLeft
                        offsetY: 30,
                        offsetX: 60,
                    },
                },
                legend: {
                    horizontalAlign: "left",
                    offsetX: 40,
                },
            };

            var cahrtEACDashboard = new ApexCharts(
                document.querySelector("#cahrtEACDashboard"),
                options
            );
            cahrtEACDashboard.render();
        };
        // chart pada detail project
        var chartEAC = function () {
            var options = {
                series: [
                    {
                        name: "Value",
                        data: [
                            5000000, 10000000, 15000000, 20000000, 25000000,
                            30000000, 35000000, 40000000, 20000000,
                        ],
                    },
                    {
                        name: "EAC",
                        data: [
                            101100000, 101523244, 101308111, 101784867,
                            101046489, 101569733, 1019354600, 1012831356,
                            10692978,
                        ],
                    },
                ],

                chart: {
                    height: 350,
                    type: "line",
                    zoom: {
                        enabled: false,
                    },
                },
                dataLabels: {
                    enabled: false,
                },
                stroke: {
                    curve: "straight",
                },
                title: {
                    // text: 'Product Trends by Month',
                    align: "left",
                },
                grid: {
                    row: {
                        colors: ["transparent"], // takes an array which will be repeated on columns
                        opacity: 0.5,
                    },
                },
                xaxis: {
                    categories: [
                        "Jan",
                        "Feb",
                        "Mar",
                        "Apr",
                        "May",
                        "Jun",
                        "Jul",
                        "Aug",
                        "Sep",
                    ],
                },
            };

            var chartEAC = new ApexCharts(
                document.querySelector("#chartEAC"),
                options
            );
            chartEAC.render();
        };

        var chartSPI = function () {
            var options = {
                series: [
                    {
                        name: "CPI",
                        data: [
                            0.0, 0.54, 0.2, 0.29, 0.39, 0.49, 0.59, 0.0, 0.0,
                        ],
                    },
                    {
                        name: "SPI",
                        data: [
                            0.0, 0.67, 0.8, 0.86, 0.89, 0.71, 0.75, 0.0, 0.0,
                        ],
                    },
                ],

                chart: {
                    height: 350,
                    type: "line",
                    zoom: {
                        enabled: false,
                    },
                },
                dataLabels: {
                    enabled: false,
                },
                stroke: {
                    curve: "straight",
                },
                title: {
                    // text: 'Product Trends by Month',
                    align: "left",
                },
                grid: {
                    row: {
                        colors: ["transparent"], // takes an array which will be repeated on columns
                        opacity: 0.5,
                    },
                },
                xaxis: {
                    categories: [
                        "Jan",
                        "Feb",
                        "Mar",
                        "Apr",
                        "May",
                        "Jun",
                        "Jul",
                        "Aug",
                        "Sep",
                    ],
                },
            };

            var chartSPI = new ApexCharts(
                document.querySelector("#chartSPI"),
                options
            );
            chartSPI.render();
        };

        var charTimeline = function () {
            var options = {
                series: [
                    {
                        data: [
                            {
                                x: "Analysis",
                                y: [
                                    new Date("2023-03-01").getTime(),
                                    new Date("2023-03-04").getTime(),
                                ],
                                fillColor: "#008FFB",
                            },
                            {
                                x: "Design",
                                y: [
                                    new Date("2023-03-04").getTime(),
                                    new Date("2023-03-08").getTime(),
                                ],
                                fillColor: "#00E396",
                            },
                            {
                                x: "Coding",
                                y: [
                                    new Date("2023-03-07").getTime(),
                                    new Date("2023-03-10").getTime(),
                                ],
                                fillColor: "#775DD0",
                            },
                            {
                                x: "Testing",
                                y: [
                                    new Date("2023-03-08").getTime(),
                                    new Date("2023-03-12").getTime(),
                                ],
                                fillColor: "#FEB019",
                            },
                            {
                                x: "Deployment",
                                y: [
                                    new Date("2023-03-12").getTime(),
                                    new Date("2023-03-17").getTime(),
                                ],
                                fillColor: "#FF4560",
                            },
                        ],
                    },
                ],
                chart: {
                    height: 350,
                    type: "rangeBar",
                },
                plotOptions: {
                    bar: {
                        horizontal: true,
                        distributed: true,
                        dataLabels: {
                            hideOverflowingLabels: false,
                        },
                    },
                },
                dataLabels: {
                    enabled: true,
                    formatter: function (val, opts) {
                        var label = opts.w.globals.labels[opts.dataPointIndex];
                        var a = moment(val[0]);
                        var b = moment(val[1]);
                        var diff = b.diff(a, "days");
                        return (
                            label + ": " + diff + (diff > 1 ? " days" : " day")
                        );
                    },
                    style: {
                        colors: ["#f3f4f5", "#fff"],
                    },
                },
                xaxis: {
                    type: "datetime",
                },
                yaxis: {
                    show: false,
                },
                grid: {
                    row: {
                        colors: ["#f3f4f5", "#fff"],
                        opacity: 1,
                    },
                },
            };

            var charTimeline = new ApexCharts(
                document.querySelector("#charTimeline"),
                options
            );
            charTimeline.render();
        };

        var chartBar3 = function () {
            var options = {
                series: [
                    {
                        name: "",
                        data: [50, 18, 70, 40, 90, 50],
                        //radius: 12,
                    },
                    {
                        name: "",
                        data: [80, 40, 55, 20, 50, 70],
                    },
                ],
                chart: {
                    type: "bar",
                    height: 300,

                    toolbar: {
                        show: false,
                    },
                },
                plotOptions: {
                    bar: {
                        horizontal: false,
                        columnWidth: "70%",
                        borderRadius: 10,
                    },
                },
                states: {
                    hover: {
                        filter: "none",
                    },
                },
                colors: ["#80ec67", "#fe7d65"],
                dataLabels: {
                    enabled: false,
                },
                markers: {
                    shape: "circle",
                },

                legend: {
                    position: "top",
                    horizontalAlign: "right",
                    show: false,
                    fontSize: "12px",
                    labels: {
                        colors: "#000000",
                    },
                    markers: {
                        width: 18,
                        height: 18,
                        strokeWidth: 0,
                        strokeColor: "#fff",
                        fillColors: undefined,
                        radius: 12,
                    },
                },
                stroke: {
                    show: true,
                    width: 5,
                    colors: ["transparent"],
                },
                grid: {
                    borderColor: "#eee",
                },
                xaxis: {
                    categories: ["Sun", "Mon", "Tue", "Wed", "Thu", "Fri"],
                    labels: {
                        style: {
                            colors: "#3e4954",
                            fontSize: "13px",
                            fontFamily: "poppins",
                            fontWeight: 400,
                            cssClass: "apexcharts-xaxis-label",
                        },
                    },
                    crosshairs: {
                        show: false,
                    },
                },
                yaxis: {
                    labels: {
                        offsetX: -16,
                        style: {
                            colors: "#3e4954",
                            fontSize: "13px",
                            fontFamily: "poppins",
                            fontWeight: 400,
                            cssClass: "apexcharts-xaxis-label",
                        },
                    },
                },
                fill: {
                    opacity: 1,
                    colors: ["#3C21F7", "#FFBB00"],
                },
                tooltip: {
                    y: {
                        formatter: function (val) {
                            return "" + val + "";
                        },
                    },
                },
                responsive: [
                    {
                        breakpoint: 575,
                        options: {
                            chart: {
                                height: 250,
                            },
                        },
                    },
                ],
            };

            var chartBar3 = new ApexCharts(
                document.querySelector("#chartBar3"),
                options
            );
            chartBar3.render();
        };

        var chartBar4 = function () {
            var options1 = {
                    series: [
                        { data: [25, 66, 41, 89, 63, 25, 44, 20, 36, 40, 54] },
                    ],
                    fill: { colors: ["#3C21F7"] },
                    chart: {
                        type: "line",
                        width: 70,
                        height: 40,
                        sparkline: { enabled: !0 },
                    },
                    plotOptions: { bar: { columnWidth: "50%" } },
                    labels: [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11],
                    xaxis: { crosshairs: { width: 1 } },
                    tooltip: {
                        fixed: { enabled: !1 },
                        x: { show: !1 },
                        y: {
                            title: {
                                formatter: function (e) {
                                    return "";
                                },
                            },
                        },
                        marker: { show: !1 },
                    },
                },
                chart1 = new ApexCharts(
                    document.querySelector("#total-revenue-chart"),
                    options1
                );
            chart1.render();
        };

        var chartBar5 = function () {
            var options1 = {
                    series: [
                        { data: [55, 56, 51, 49, 63, 35, 44, 40, 36, 40, 54] },
                    ],
                    fill: { colors: ["#3C21F7"] },
                    chart: {
                        type: "line",
                        width: 70,
                        height: 40,
                        sparkline: { enabled: !0 },
                    },
                    plotOptions: { bar: { columnWidth: "50%" } },
                    labels: [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11],
                    xaxis: { crosshairs: { width: 1 } },
                    tooltip: {
                        fixed: { enabled: !1 },
                        x: { show: !1 },
                        y: {
                            title: {
                                formatter: function (e) {
                                    return "";
                                },
                            },
                        },
                        marker: { show: !1 },
                    },
                },
                chart1 = new ApexCharts(
                    document.querySelector("#total-revenue-chart-1"),
                    options1
                );
            chart1.render();
        };

        var budgetPlan = function () {
            var options = {
                series: [75],
                chart: {
                    height: 350,
                    type: "radialBar",
                    toolbar: {
                        show: true,
                    },
                },
                plotOptions: {
                    radialBar: {
                        startAngle: -135,
                        endAngle: 225,
                        hollow: {
                            margin: 0,
                            size: "70%",
                            background: "#fff",
                            image: undefined,
                            imageOffsetX: 0,
                            imageOffsetY: 0,
                            position: "front",
                            dropShadow: {
                                enabled: true,
                                top: 3,
                                left: 0,
                                blur: 4,
                                opacity: 0.24,
                            },
                        },
                        track: {
                            background: "#fff",
                            strokeWidth: "67%",
                            margin: 0, // margin is in pixels
                            dropShadow: {
                                enabled: true,
                                top: -3,
                                left: 0,
                                blur: 4,
                                opacity: 0.35,
                            },
                        },

                        dataLabels: {
                            show: true,
                            name: {
                                offsetY: -10,
                                show: true,
                                color: "#888",
                                fontSize: "17px",
                            },
                            value: {
                                formatter: function (val) {
                                    return parseInt(val);
                                },
                                color: "#111",
                                fontSize: "36px",
                                show: true,
                            },
                        },
                    },
                },
                fill: {
                    type: "gradient",
                    gradient: {
                        shade: "dark",
                        type: "horizontal",
                        shadeIntensity: 0.5,
                        gradientToColors: ["#ABE5A1"],
                        inverseColors: true,
                        opacityFrom: 1,
                        opacityTo: 1,
                        stops: [0, 100],
                    },
                },
                stroke: {
                    lineCap: "round",
                },
                labels: ["Percent"],
            };
            budgetPlan = new ApexCharts(
                document.querySelector("#budgetPlan"),
                options
            );
            budgetPlan.render();
        };

        var grosProfit = function () {
            var options = {
                series: [{
                name: 'Very Low Risk',
                data: [10]
              }, {
                name: 'Low Risk',
                data: [10]
              }, {
                name: 'Medium Risk',
                data: [10]
              }, {
                name: 'High Risk',
                data: [10]
              }, {
                name: 'Very High Risk',
                data: [10]
              }],
                chart: {
                type: 'bar',
                height: 250,
                stacked: true,
                stackType: '100%'
              },
              plotOptions: {
                bar: {
                  horizontal: true,
                },
              },
              stroke: {
                enabled: false
              },
              xaxis: {
                // categories: [2008, 2009, 2010, 2011, 2012, 2013, 2014],
              },
              tooltip: {
                y: {
                  formatter: function (val) {
                    return val + "%"
                  }
                }
              },
              fill: {
                opacity: 1
              
              },
              };

            var grosProfit = new ApexCharts(
                document.querySelector("#grosProfit"),
                options
            );
            grosProfit.render();
        };

        // var grosProfit2 = function(){
        //     var options = {
        //         series: [76],
        //         chart: {
        //         type: 'radialBar',
        //         offsetY: -20,
        //         sparkline: {
        //           enabled: true
        //         }
        //     },
        //     plotOptions: {
        //     radialBar: {
        //         startAngle: -90,
        //         endAngle: 90,
        //         track: {
        //         background: "#e7e7e7",
        //         strokeWidth: '97%',
        //         margin: 5, // margin is in pixels
        //         dropShadow: {
        //             enabled: true,
        //             top: 2,
        //             left: 0,
        //             color: '#999',
        //             opacity: 1,
        //             blur: 2
        //         }
        //         },
        //         dataLabels: {
        //         name: {
        //             show: false
        //         },
        //         value: {
        //             offsetY: -2,
        //             fontSize: '22px'
        //         }
        //         }
        //     }
        //     },
        //     grid: {
        //     padding: {
        //         top: -10
        //     }
        //     },
        //     fill: {
        //     type: 'gradient',
        //     gradient: {
        //         shade: 'light',
        //         shadeIntensity: 0.4,
        //         inverseColors: false,
        //         opacityFrom: 1,
        //         opacityTo: 1,
        //         stops: [0, 50, 53, 91]
        //     },
        //     },
        //     labels: ['Average Results'],
        //     };

        //     var grosProfit2 = new ApexCharts(document.querySelector("#grosProfit2"), options);
        //     grosProfit2.render();
        // }

        // Grafik Bar untuk Provit income project
        var chartProvitMonth = function () {
            var options = {
                series: [
                    {
                        name: "Cash Flow",
                        data: [
                            -13261622, -79569733, -92831356, -7061622, 39784867,
                            53046489, 66308111, 14261622, 92831356, 106092978,
                            119354600, 39784867,
                        ],
                    },
                ],
                chart: {
                    type: "bar",
                    height: 350,
                },
                plotOptions: {
                    bar: {
                        colors: {
                            ranges: [
                                {
                                    from: -92831356,
                                    to: -10261622,
                                    color: "#F15B46",
                                },
                                {
                                    from: 39784867,
                                    to: 0,
                                    color: "#FEB019",
                                },
                            ],
                        },
                        columnWidth: "80%",
                    },
                },
                dataLabels: {
                    enabled: false,
                },
                yaxis: {
                    title: {
                        text: "Growth",
                    },
                    labels: {
                        formatter: function (y) {
                            return "Rp " + y.toFixed(0);
                        },
                    },
                },
                xaxis: {
                    type: "text",
                    categories: [
                        "Januari",
                        "Febuari",
                        "Maret",
                        "April",
                        "Mei",
                        "Juni",
                        "Juli",
                        "Agustus",
                        "September",
                        "October",
                        "November",
                        "December",
                    ],
                    labels: {
                        rotate: -90,
                    },
                },
            };

            var chartProvitMonth = new ApexCharts(
                document.querySelector("#chartProvitMonth"),
                options
            );
            chartProvitMonth.render();
        };

        // Grafik Progress Vs Budget
        var grafikProgressBudget = function () {
            var options = {
                series: [
                    {
                        name: "Plan Progress",
                        type: "line",
                        data: [14, 2, 25, 15, 25, 28, 38, 46],
                    },
                    {
                        name: "Actual Progress",
                        type: "line",
                        data: [11, 20, 31, 20, 41, 49, 65, 85],
                    },
                    {
                        name: "Plan Cost",
                        type: "line",
                        data: [20, 29, 37, 36, 44, 45, 50, 58],
                    },
                    {
                        name: "Actual Cost",
                        type: "line",
                        data: [20, 29, 37, 36, 44, 45, 50, 58],
                    },
                ],
                chart: {
                    height: 350,
                    type: "line",
                    stacked: false,
                },
                dataLabels: {
                    enabled: false,
                },
                stroke: {
                    // width: [1, 1, 4]
                    width: [2, 2, 6, 2],
                    curve: "straight",
                    dashArray: [0, 0, 5, 0],
                },
                title: {
                    text: "",
                    align: "left",
                    offsetX: 110,
                },
                xaxis: {
                    categories: [
                        "Januari",
                        "Febuary",
                        "Maret",
                        "April",
                        "Mei",
                        "Juni",
                        "July",
                        "'Agustus",
                        "September",
                    ],
                },
                yaxis: [
                    {
                        axisTicks: {
                            show: true,
                        },
                        axisBorder: {
                            show: true,
                            color: "#008FFB",
                        },
                        labels: {
                            formatter: function (y) {
                                return y.toFixed(0) + "% ";
                            },
                        },
                        title: {
                            text: "Persentase",
                            style: {
                                color: "#008FFB",
                            },
                        },
                        tooltip: {
                            enabled: true,
                        },
                    },
                ],
                tooltip: {
                    fixed: {
                        enabled: true,
                        position: "topLeft", // topRight, topLeft, bottomRight, bottomLeft
                        offsetY: 30,
                        offsetX: 60,
                    },
                },
                legend: {
                    horizontalAlign: "left",
                    offsetX: 40,
                },
            };

            var grafikProgressBudget = new ApexCharts(
                document.querySelector("#grafikProgressBudget"),
                options
            );
            grafikProgressBudget.render();
        };

        // Grafik project Cost
        var grafikProjectCost = function () {
            var options = {
                series: [
                    {
                        name: "Plan",
                        data: [
                            66308111, 14261622, 92831356, 106092978, 119354600,
                            39784867,
                        ],
                    },
                    {
                        name: "Actual Project Cost",
                        data: [
                            39784867, 119354600, 39784867, 66308111, 14261622,
                            92831356,
                        ],
                    },
                    {
                        name: "Opex",
                        data: [
                            119354600, 14261622, 39784867, 66308111, 14261622,
                            92831356,
                        ],
                    },
                    {
                        name: "Total",
                        data: [
                            66308111, 119354600, 39784867, 66308111, 14261622,
                            92831356,
                        ],
                    },
                ],
                colors: ["#3C21F7", "#FFCA1F", "#6ab04c", "#2980b9"],
                // colors: ['#3C21F7', '#FFCA1F','#6ab04c', '#2980b9', '#f39c12', '#d35400'],
                chart: {
                    height: 600,
                    type: "bar",
                },
                dataLabels: {
                    enabled: false,
                },
                stroke: {
                    curve: "smooth",
                },
                xaxis: {
                    categories: ["Jan", "Feb", "Mar", "Apr", "May", "Jun"],
                },
            };

            var grafikProjectCost = new ApexCharts(
                document.querySelector("#grafikProjectCost"),
                options
            );
            grafikProjectCost.render();
        };

        // Grafik Plan BAP
        var grafikPlanBAP = function () {
            var options = {
                series: [
                    {
                        name: "Cumm. Plan (BAP/PC)",
                        data: [
                            {
                                x: "Januari",
                                y: 1000000000,
                                goals: [
                                    {
                                        name: "Plan (BAP/PC)",
                                        value: 1050000000,
                                        strokeHeight: 13,
                                        strokeWidth: 0,
                                        strokeLineCap: "round",
                                        strokeColor: "#775DD0",
                                    },
                                ],
                            },
                            {
                                x: "February",
                                y: 1400000000,
                                goals: [
                                    {
                                        name: "Plan (BAP/PC)",
                                        value: 400000000,
                                        strokeHeight: 13,
                                        strokeWidth: 0,
                                        strokeLineCap: "round",
                                        strokeColor: "#775DD0",
                                    },
                                ],
                            },
                            {
                                x: "March",
                                y: 1800000000,
                                goals: [
                                    {
                                        name: "Plan (BAP/PC)",
                                        value: 400000000,
                                        strokeHeight: 13,
                                        strokeWidth: 0,
                                        strokeLineCap: "round",
                                        strokeColor: "#775DD0",
                                    },
                                ],
                            },
                            {
                                x: "April",
                                y: 2100000000,
                                goals: [
                                    {
                                        name: "Plan (BAP/PC)",
                                        value: 400000000,
                                        strokeHeight: 13,
                                        strokeWidth: 0,
                                        strokeLineCap: "round",
                                        strokeColor: "#775DD0",
                                    },
                                ],
                            },
                            {
                                x: "Mei",
                                y: 2400000000,
                                goals: [
                                    {
                                        name: "Plan (BAP/PC)",
                                        value: 400000000,
                                        strokeHeight: 13,
                                        strokeWidth: 0,
                                        strokeLineCap: "round",
                                        strokeColor: "#775DD0",
                                    },
                                ],
                            },
                            {
                                x: "June",
                                y: 2800000000,
                                goals: [
                                    {
                                        name: "Plan (BAP/PC)",
                                        value: 400000000,
                                        strokeHeight: 13,
                                        strokeWidth: 0,
                                        strokeLineCap: "round",
                                        strokeColor: "#775DD0",
                                    },
                                ],
                            },
                            {
                                x: "July",
                                y: 3200000000,
                                goals: [
                                    {
                                        name: "Plan (BAP/PC)",
                                        value: 400000000,
                                        strokeHeight: 13,
                                        strokeWidth: 0,
                                        strokeLineCap: "round",
                                        strokeColor: "#775DD0",
                                    },
                                ],
                            },
                            {
                                x: "August",
                                y: 3200000000,
                                goals: [
                                    {
                                        name: "Plan (BAP/PC)",
                                        value: 400000000,
                                        strokeHeight: 13,
                                        strokeWidth: 0,
                                        strokeLineCap: "round",
                                        strokeColor: "#775DD0",
                                    },
                                ],
                            },
                            {
                                x: "September",
                                y: 3800000000,
                                goals: [
                                    {
                                        name: "Plan (BAP/PC)",
                                        value: 400000000,
                                        strokeHeight: 13,
                                        strokeWidth: 0,
                                        strokeLineCap: "round",
                                        strokeColor: "#775DD0",
                                    },
                                ],
                            },
                        ],
                    },
                    {
                        name: "Cumm. Actual (BAP/PC)",
                        data: [
                            {
                                x: "Januari",
                                y: 1000000000,
                                goals: [
                                    {
                                        name: "Plan (BAP/PC)",
                                        value: 1050000000,
                                        strokeHeight: 13,
                                        strokeWidth: 0,
                                        strokeLineCap: "round",
                                        strokeColor: "#d35400",
                                    },
                                ],
                            },
                            {
                                x: "February",
                                y: 1400000000,
                                goals: [
                                    {
                                        name: "Plan (BAP/PC)",
                                        value: 400000000,
                                        strokeHeight: 13,
                                        strokeWidth: 0,
                                        strokeLineCap: "round",
                                        strokeColor: "#d35400",
                                    },
                                ],
                            },
                            {
                                x: "March",
                                y: 1800000000,
                                goals: [
                                    {
                                        name: "Plan (BAP/PC)",
                                        value: 400000000,
                                        strokeHeight: 13,
                                        strokeWidth: 0,
                                        strokeLineCap: "round",
                                        strokeColor: "#d35400",
                                    },
                                ],
                            },
                            {
                                x: "April",
                                y: 2100000000,
                                goals: [
                                    {
                                        name: "Plan (BAP/PC)",
                                        value: 400000000,
                                        strokeHeight: 13,
                                        strokeWidth: 0,
                                        strokeLineCap: "round",
                                        strokeColor: "#d35400",
                                    },
                                ],
                            },
                            {
                                x: "Mei",
                                y: 2400000000,
                                goals: [
                                    {
                                        name: "Plan (BAP/PC)",
                                        value: 400000000,
                                        strokeHeight: 13,
                                        strokeWidth: 0,
                                        strokeLineCap: "round",
                                        strokeColor: "#d35400",
                                    },
                                ],
                            },
                            {
                                x: "June",
                                y: 2800000000,
                                goals: [
                                    {
                                        name: "Plan (BAP/PC)",
                                        value: 400000000,
                                        strokeHeight: 13,
                                        strokeWidth: 0,
                                        strokeLineCap: "round",
                                        strokeColor: "#d35400",
                                    },
                                ],
                            },
                            {
                                x: "July",
                                y: 3200000000,
                                goals: [
                                    {
                                        name: "Plan (BAP/PC)",
                                        value: 400000000,
                                        strokeHeight: 13,
                                        strokeWidth: 0,
                                        strokeLineCap: "round",
                                        strokeColor: "#d35400",
                                    },
                                ],
                            },
                            {
                                x: "August",
                                y: 3200000000,
                                goals: [
                                    {
                                        name: "Plan (BAP/PC)",
                                        value: 400000000,
                                        strokeHeight: 13,
                                        strokeWidth: 0,
                                        strokeLineCap: "round",
                                        strokeColor: "#d35400",
                                    },
                                ],
                            },
                            {
                                x: "September",
                                y: 3800000000,
                                goals: [
                                    {
                                        name: "Plan (BAP/PC)",
                                        value: 400000000,
                                        strokeHeight: 13,
                                        strokeWidth: 0,
                                        strokeLineCap: "round",
                                        strokeColor: "#d35400",
                                    },
                                ],
                            },
                        ],
                    },
                ],
                chart: {
                    height: 350,
                    type: "bar",
                },
                plotOptions: {
                    bar: {
                        columnWidth: "60%",
                    },
                },
                colors: ["#00E396", "#2980b9"],
                dataLabels: {
                    enabled: false,
                },
                legend: {
                    show: true,
                    showForSingleSeries: true,
                    customLegendItems: [
                        "Cumm. Plan Earning (BAP/PC)",
                        "Plan Earning (BAP/PC)",
                        "Cum.Actual Earning(BAP/PC)",
                        "Actual Earning (BAP/PC)",
                    ],
                    markers: {
                        fillColors: [
                            "#00E396",
                            "#775DD0",
                            "#00E396",
                            "#2980b9",
                        ],
                    },
                },
            };

            var grafikPlanBAP = new ApexCharts(
                document.querySelector("#grafikPlanBAP"),
                options
            );
            grafikPlanBAP.render();
        };

        // Chart Progress Project grosProfit3 s/d
        var grosProfit1 = function () {
            var options = {
                series: [76, 67],
                chart: {
                    height: 390,
                    type: "radialBar",
                },
                plotOptions: {
                    radialBar: {
                        offsetY: 0,
                        startAngle: 0,
                        endAngle: 270,
                        hollow: {
                            margin: 5,
                            size: "30%",
                            background: "transparent",
                            image: undefined,
                        },
                        dataLabels: {
                            name: {
                                show: false,
                            },
                            value: {
                                show: false,
                            },
                        },
                    },
                },
                colors: ["#1ab7ea", "#FFCA1F"],
                labels: ["Planned Progress", "Actual Progress"],
                legend: {
                    show: true,
                    floating: true,
                    fontSize: "16px",
                    position: "center",
                    offsetX: 160,
                    offsetY: 15,
                    labels: {
                        useSeriesColors: true,
                    },
                    markers: {
                        size: 0,
                    },
                    formatter: function (seriesName, opts) {
                        return (
                            seriesName +
                            ":  " +
                            opts.w.globals.series[opts.seriesIndex] +
                            "%"
                        );
                    },
                    itemMargin: {
                        vertical: 3,
                    },
                },
                responsive: [
                    {
                        breakpoint: 480,
                        options: {
                            legend: {
                                show: false,
                            },
                        },
                    },
                ],
            };

            var grosProfit1 = new ApexCharts(
                document.querySelector("#grosProfit1"),
                options
            );
            grosProfit1.render();
        };

        var grosProfit2 = function () {
            var options = {
                series: [76, 67],
                chart: {
                    height: 390,
                    type: "radialBar",
                },
                plotOptions: {
                    radialBar: {
                        offsetY: 0,
                        startAngle: 0,
                        endAngle: 270,
                        hollow: {
                            margin: 5,
                            size: "30%",
                            background: "transparent",
                            image: undefined,
                        },
                        dataLabels: {
                            name: {
                                show: false,
                            },
                            value: {
                                show: false,
                            },
                        },
                    },
                },
                colors: ["#1ab7ea", "#FFCA1F"],
                labels: ["Planned Progress", "Actual Progress"],
                legend: {
                    show: true,
                    floating: true,
                    fontSize: "16px",
                    position: "center",
                    offsetX: 160,
                    offsetY: 15,
                    labels: {
                        useSeriesColors: true,
                    },
                    markers: {
                        size: 0,
                    },
                    formatter: function (seriesName, opts) {
                        return (
                            seriesName +
                            ":  " +
                            opts.w.globals.series[opts.seriesIndex] +
                            "%"
                        );
                    },
                    itemMargin: {
                        vertical: 3,
                    },
                },
                responsive: [
                    {
                        breakpoint: 480,
                        options: {
                            legend: {
                                show: false,
                            },
                        },
                    },
                ],
            };

            var grosProfit2 = new ApexCharts(
                document.querySelector("#grosProfit2"),
                options
            );
            grosProfit2.render();
        };

        var grosProfit3 = function () {
            var options = {
                series: [76, 67],
                chart: {
                    height: 390,
                    type: "radialBar",
                },
                plotOptions: {
                    radialBar: {
                        offsetY: 0,
                        startAngle: 0,
                        endAngle: 270,
                        hollow: {
                            margin: 5,
                            size: "30%",
                            background: "transparent",
                            image: undefined,
                        },
                        dataLabels: {
                            name: {
                                show: false,
                            },
                            value: {
                                show: false,
                            },
                        },
                    },
                },
                colors: ["#1ab7ea", "#FFCA1F"],
                labels: ["Planned Progress", "Actual Progress"],
                legend: {
                    show: true,
                    floating: true,
                    fontSize: "16px",
                    position: "center",
                    offsetX: 160,
                    offsetY: 15,
                    labels: {
                        useSeriesColors: true,
                    },
                    markers: {
                        size: 0,
                    },
                    formatter: function (seriesName, opts) {
                        return (
                            seriesName +
                            ":  " +
                            opts.w.globals.series[opts.seriesIndex] +
                            "%"
                        );
                    },
                    itemMargin: {
                        vertical: 3,
                    },
                },
                responsive: [
                    {
                        breakpoint: 480,
                        options: {
                            legend: {
                                show: false,
                            },
                        },
                    },
                ],
            };

            var grosProfit3 = new ApexCharts(
                document.querySelector("#grosProfit3"),
                options
            );
            grosProfit3.render();
        };

        var grosProfit4 = function () {
            var options = {
                series: [76, 67],
                chart: {
                    height: 390,
                    type: "radialBar",
                },
                plotOptions: {
                    radialBar: {
                        offsetY: 0,
                        startAngle: 0,
                        endAngle: 270,
                        hollow: {
                            margin: 5,
                            size: "30%",
                            background: "transparent",
                            image: undefined,
                        },
                        dataLabels: {
                            name: {
                                show: false,
                            },
                            value: {
                                show: false,
                            },
                        },
                    },
                },
                colors: ["#1ab7ea", "#FFCA1F"],
                labels: ["Planned Progress", "Actual Progress"],
                legend: {
                    show: true,
                    floating: true,
                    fontSize: "16px",
                    position: "center",
                    offsetX: 160,
                    offsetY: 15,
                    labels: {
                        useSeriesColors: true,
                    },
                    markers: {
                        size: 0,
                    },
                    formatter: function (seriesName, opts) {
                        return (
                            seriesName +
                            ":  " +
                            opts.w.globals.series[opts.seriesIndex] +
                            "%"
                        );
                    },
                    itemMargin: {
                        vertical: 3,
                    },
                },
                responsive: [
                    {
                        breakpoint: 480,
                        options: {
                            legend: {
                                show: false,
                            },
                        },
                    },
                ],
            };

            var grosProfit4 = new ApexCharts(
                document.querySelector("#grosProfit4"),
                options
            );
            grosProfit4.render();
        };

        var grosProfit5 = function () {
            var options = {
                series: [76, 67],
                chart: {
                    height: 390,
                    type: "radialBar",
                },
                plotOptions: {
                    radialBar: {
                        offsetY: 0,
                        startAngle: 0,
                        endAngle: 270,
                        hollow: {
                            margin: 5,
                            size: "30%",
                            background: "transparent",
                            image: undefined,
                        },
                        dataLabels: {
                            name: {
                                show: false,
                            },
                            value: {
                                show: false,
                            },
                        },
                    },
                },
                colors: ["#1ab7ea", "#FFCA1F"],
                labels: ["Planned Progress", "Actual Progress"],
                legend: {
                    show: true,
                    floating: true,
                    fontSize: "16px",
                    position: "center",
                    offsetX: 160,
                    offsetY: 15,
                    labels: {
                        useSeriesColors: true,
                    },
                    markers: {
                        size: 0,
                    },
                    formatter: function (seriesName, opts) {
                        return (
                            seriesName +
                            ":  " +
                            opts.w.globals.series[opts.seriesIndex] +
                            "%"
                        );
                    },
                    itemMargin: {
                        vertical: 3,
                    },
                },
                responsive: [
                    {
                        breakpoint: 480,
                        options: {
                            legend: {
                                show: false,
                            },
                        },
                    },
                ],
            };

            var grosProfit5 = new ApexCharts(
                document.querySelector("#grosProfit5"),
                options
            );
            grosProfit5.render();
        };

        var grosProfit6 = function () {
            var options = {
                series: [76, 67],
                chart: {
                    height: 390,
                    type: "radialBar",
                },
                plotOptions: {
                    radialBar: {
                        offsetY: 0,
                        startAngle: 0,
                        endAngle: 270,
                        hollow: {
                            margin: 5,
                            size: "30%",
                            background: "transparent",
                            image: undefined,
                        },
                        dataLabels: {
                            name: {
                                show: false,
                            },
                            value: {
                                show: false,
                            },
                        },
                    },
                },
                colors: ["#1ab7ea", "#FFCA1F"],
                labels: ["Planned Progress", "Actual Progress"],
                legend: {
                    show: true,
                    floating: true,
                    fontSize: "16px",
                    position: "center",
                    offsetX: 160,
                    offsetY: 15,
                    labels: {
                        useSeriesColors: true,
                    },
                    markers: {
                        size: 0,
                    },
                    formatter: function (seriesName, opts) {
                        return (
                            seriesName +
                            ":  " +
                            opts.w.globals.series[opts.seriesIndex] +
                            "%"
                        );
                    },
                    itemMargin: {
                        vertical: 3,
                    },
                },
                responsive: [
                    {
                        breakpoint: 480,
                        options: {
                            legend: {
                                show: false,
                            },
                        },
                    },
                ],
            };

            var grosProfit6 = new ApexCharts(
                document.querySelector("#grosProfit6"),
                options
            );
            grosProfit6.render();
        };
        var grosProfit7 = function () {
            var options = {
                series: [76, 67],
                chart: {
                    height: 390,
                    type: "radialBar",
                },
                plotOptions: {
                    radialBar: {
                        offsetY: 0,
                        startAngle: 0,
                        endAngle: 270,
                        hollow: {
                            margin: 5,
                            size: "30%",
                            background: "transparent",
                            image: undefined,
                        },
                        dataLabels: {
                            name: {
                                show: false,
                            },
                            value: {
                                show: false,
                            },
                        },
                    },
                },
                colors: ["#1ab7ea", "#FFCA1F"],
                labels: ["Planned Progress", "Actual Progress"],
                legend: {
                    show: true,
                    floating: true,
                    fontSize: "16px",
                    position: "center",
                    offsetX: 160,
                    offsetY: 15,
                    labels: {
                        useSeriesColors: true,
                    },
                    markers: {
                        size: 0,
                    },
                    formatter: function (seriesName, opts) {
                        return (
                            seriesName +
                            ":  " +
                            opts.w.globals.series[opts.seriesIndex] +
                            "%"
                        );
                    },
                    itemMargin: {
                        vertical: 3,
                    },
                },
                responsive: [
                    {
                        breakpoint: 480,
                        options: {
                            legend: {
                                show: false,
                            },
                        },
                    },
                ],
            };

            var grosProfit7 = new ApexCharts(
                document.querySelector("#grosProfit7"),
                options
            );
            grosProfit7.render();
        };
        var grosProfit8 = function () {
            var options = {
                series: [76, 67],
                chart: {
                    height: 390,
                    type: "radialBar",
                },
                plotOptions: {
                    radialBar: {
                        offsetY: 0,
                        startAngle: 0,
                        endAngle: 270,
                        hollow: {
                            margin: 5,
                            size: "30%",
                            background: "transparent",
                            image: undefined,
                        },
                        dataLabels: {
                            name: {
                                show: false,
                            },
                            value: {
                                show: false,
                            },
                        },
                    },
                },
                colors: ["#1ab7ea", "#FFCA1F"],
                labels: ["Planned Progress", "Actual Progress"],
                legend: {
                    show: true,
                    floating: true,
                    fontSize: "16px",
                    position: "center",
                    offsetX: 160,
                    offsetY: 15,
                    labels: {
                        useSeriesColors: true,
                    },
                    markers: {
                        size: 0,
                    },
                    formatter: function (seriesName, opts) {
                        return (
                            seriesName +
                            ":  " +
                            opts.w.globals.series[opts.seriesIndex] +
                            "%"
                        );
                    },
                    itemMargin: {
                        vertical: 3,
                    },
                },
                responsive: [
                    {
                        breakpoint: 480,
                        options: {
                            legend: {
                                show: false,
                            },
                        },
                    },
                ],
            };

            var grosProfit8 = new ApexCharts(
                document.querySelector("#grosProfit8"),
                options
            );
            grosProfit8.render();
        };
        var grosProfit9 = function () {
            var options = {
                series: [76, 67],
                chart: {
                    height: 390,
                    type: "radialBar",
                },
                plotOptions: {
                    radialBar: {
                        offsetY: 0,
                        startAngle: 0,
                        endAngle: 270,
                        hollow: {
                            margin: 5,
                            size: "30%",
                            background: "transparent",
                            image: undefined,
                        },
                        dataLabels: {
                            name: {
                                show: false,
                            },
                            value: {
                                show: false,
                            },
                        },
                    },
                },
                colors: ["#1ab7ea", "#FFCA1F"],
                labels: ["Planned Progress", "Actual Progress"],
                legend: {
                    show: true,
                    floating: true,
                    fontSize: "16px",
                    position: "center",
                    offsetX: 160,
                    offsetY: 15,
                    labels: {
                        useSeriesColors: true,
                    },
                    markers: {
                        size: 0,
                    },
                    formatter: function (seriesName, opts) {
                        return (
                            seriesName +
                            ":  " +
                            opts.w.globals.series[opts.seriesIndex] +
                            "%"
                        );
                    },
                    itemMargin: {
                        vertical: 3,
                    },
                },
                responsive: [
                    {
                        breakpoint: 480,
                        options: {
                            legend: {
                                show: false,
                            },
                        },
                    },
                ],
            };

            var grosProfit9 = new ApexCharts(
                document.querySelector("#grosProfit9"),
                options
            );
            grosProfit9.render();
        };
        var grosProfit10 = function () {
            var options = {
                series: [76, 67],
                chart: {
                    height: 390,
                    type: "radialBar",
                },
                plotOptions: {
                    radialBar: {
                        offsetY: 0,
                        startAngle: 0,
                        endAngle: 270,
                        hollow: {
                            margin: 5,
                            size: "30%",
                            background: "transparent",
                            image: undefined,
                        },
                        dataLabels: {
                            name: {
                                show: false,
                            },
                            value: {
                                show: false,
                            },
                        },
                    },
                },
                colors: ["#1ab7ea", "#FFCA1F"],
                labels: ["Planned Progress", "Actual Progress"],
                legend: {
                    show: true,
                    floating: true,
                    fontSize: "16px",
                    position: "center",
                    offsetX: 160,
                    offsetY: 15,
                    labels: {
                        useSeriesColors: true,
                    },
                    markers: {
                        size: 0,
                    },
                    formatter: function (seriesName, opts) {
                        return (
                            seriesName +
                            ":  " +
                            opts.w.globals.series[opts.seriesIndex] +
                            "%"
                        );
                    },
                    itemMargin: {
                        vertical: 3,
                    },
                },
                responsive: [
                    {
                        breakpoint: 480,
                        options: {
                            legend: {
                                show: false,
                            },
                        },
                    },
                ],
            };

            var grosProfit10 = new ApexCharts(
                document.querySelector("#grosProfit10"),
                options
            );
            grosProfit10.render();
        };

        //Chart PGN Lini Bisniss
        var chartBisniss = function () {
            var options = {
                series: [{
                data: [4, 5, 1, 3]
              }],
                chart: {
                type: 'bar',
                height: 350,
              },
              grid: {
                padding: {
                  left: 30,
                  right: 30,
                  top: 30,
                  bottom: 30
                }
              },
              plotOptions: {
                bar: {
                  borderRadius: 4,
                  borderRadiusApplication: 'end',
                  horizontal: true,
                }
              },
              dataLabels: {
                enabled: false
              },
              xaxis: {
                categories: ['Lini A', 'Lini B', 'Lini C', 'Lini D'
                ],     
                labels: {
                    style: {
                      fontSize: '18px'
                    }
                }             
              }
              };

            var chartBisniss = new ApexCharts(
                document.querySelector("#chartBisniss"),
                options
            );
            chartBisniss.render();
        };

        var chartprofitPGN = function () {
            var options = {
                series: [20, 80],
                chart: {
                type: 'donut',
              },
              dataLabels:{
                enabled: true,
                formatter: function (val) {
                    return val + "%"
                },
                fontSize: "22px"
              },
              plotOptions: {
                pie: {
                  expandOnClick: true
                }
              },
              responsive: [{
                breakpoint: 380,
                options: {
                  chart: {
                    width: 200
                  },
                  legend: {
                    position: 'bottom',
                  }
                }
              }]
              };

            var chartprofitPGN = new ApexCharts(
                document.querySelector("#chartprofitPGN"),
                options
            );
            chartprofitPGN.render();
        };

        $(".canvas-container").each(function (index, el) {
            var width = $(this).width();
            var height = width + width * 0.25;
            var data = [];
            var colors = [];
            var labels = [];
            $(el)
                .find(".chart-data > *")
                .each(function () {
                    data.push(parseInt($(this).attr("data-percent")));
                    colors.push($(this).attr("data-color"));
                    labels.push($(this).attr("data-label"));
                });
            console.log(data);
            $("#chartjs-4").attr("width", width).attr("height", height);
            new Chart(document.getElementById("chartjs-4"), {
                type: "doughnut",
                responsive: true,
                options: {
                    legend: {
                        display: false,
                    },
                },
                maintainAspectRatio: false,
                data: {
                    labels: labels,
                    datasets: [
                        {
                            data: data,
                            backgroundColor: colors,
                        },
                    ],
                },
            });
        });

        $(".canvas-container-ECI").each(function (index, el) {
            var width = $(this).width();
            var height = width + width * 0.15;
            var data = [];
            var colors = [];
            var labels = [];
            $(el)
                .find(".chart-data > *")
                .each(function () {
                    data.push(parseInt($(this).attr("data-percent")));
                    colors.push($(this).attr("data-color"));
                    labels.push($(this).attr("data-label"));
                });
            console.log(data);
            $("#chartjs-ECI").attr("width", width).attr("height", height);
            new Chart(document.getElementById("chartjs-ECI"), {
                type: "doughnut",
                responsive: true,
                options: {
                    legend: {
                        display: false,
                    },
                },
                maintainAspectRatio: false,
                data: {
                    labels: labels,
                    datasets: [
                        {
                            data: data,
                            backgroundColor: colors,
                        },
                    ],
                },
            });
        });

        /* Function ============ */
        return {
            init: function () {},

            load: function () {
                donutChart1();
                donutChart2();
                lineChart();
                chartBar2();
                chartdashboard();
                cahrtEACDashboard();
                chartBar3();
                chartBar4();
                chartBar5();
                budgetPlan();
                grosProfit();
                grosProfit1();
                grosProfit2();
                grosProfit3();
                grosProfit4();
                grosProfit5();
                grosProfit6();
                grosProfit7();
                grosProfit8();
                grosProfit9();
                grosProfit10();
                charTimeline();
                chartIncome();
                chartEAC();
                chartSPI();
                grafikProgressBudget();
                grafikPlanBAP();
                grafikProjectCost();
                chartProvitMonth();
                grafikProgress();
                chartBisniss();
                chartprofitPGN();
            },

            resize: function () {},
        };
    })();

    jQuery(document).ready(function () {});

    jQuery(window).on("load", function () {
        setTimeout(function () {
            dzChartlist.load();
        }, 1000);
    });

    jQuery(window).on("resize", function () {});
})(jQuery);
