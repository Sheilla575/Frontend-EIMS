// let category_options = {
//     series: [44, 55, 41, 17],
//     labels: ['Cloths', 'Devices', 'Bags', 'Watches'],
//     chart: {
//         type: 'donut',
//     },
//     colors: ['#6ab04c', '#2980b9', '#f39c12', '#d35400']
// }

// let category_chart = new ApexCharts(document.querySelector("#category-chart"), category_options)
// category_chart.render()


let progress_project = {
    series: [ 
    {
        name: "Cumulative Actual Progress",
        data: [35, 25, 35, 25, 75, 10, 12, 13, 67, 14, 30, 40]
    }, {
        name: "Cumulative Planned Progress",
        data: [35, 25, 45, 55, 23, 22, 67, 87, 23, 35, 12, 34]
    }],
    colors: ['#3C21F7', '#FFCA1F'],
    // colors: ['#3C21F7', '#FFCA1F','#6ab04c', '#2980b9', '#f39c12', '#d35400'],
    chart: {
        height: 600,
        type: 'bar',
    },
    dataLabels: {
        enabled: false
    },
    stroke: {
        curve: 'smooth'
    },
    xaxis: {
        categories: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Des'],
    },


}

let progress_chart = new ApexCharts(document.querySelector("#progress-chart"), progress_project)
progress_chart.render()




