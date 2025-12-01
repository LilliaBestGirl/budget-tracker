import ApexCharts from "apexcharts";

export function renderAreaChart() {
    var options = {
        series: [
            {
                name: "Income",
                data: [
                    ["2025-12-1", 100],
                    ["2025-12-2", 210],
                    ["2025-12-3", 150],
                ],
            },
            {
                name: "Expense",
                data: [
                    ["2025-12-1", 50],
                    ["2025-12-2", 120],
                    ["2025-12-3", 230],
                ],
            },
        ],
        chart: {
            id: "area-chart",
            type: "area",
            stacked: false,
            height: 350,
            zoom: {
                enabled: false,
            },
        },
        dataLabels: {
            enabled: false,
        },
        markers: {
            size: 0,
        },
        fill: {
            type: "gradient",
            gradient: {
                shadeIntensity: 1,
                inverseColors: false,
                opacityFrom: 0.45,
                opacityTo: 0.05,
                stops: [20, 100, 100, 100],
            },
        },
        yaxis: {
            labels: {
                style: {
                    colors: "#8e8da4",
                },
                offsetX: 0,
            },
            axisBorder: {
                show: false,
            },
            axisTicks: {
                show: false,
            },
        },
        xaxis: {
            type: "datetime",
            tickAmount: 8,
            min: new Date("12/01/2025").getTime() + 100,
            max: new Date("12/31/2025").getTime(),
            labels: {
                rotate: -15,
                rotateAlways: true,
            },
        },
        legend: {
            position: "top",
            horizontalAlign: "left",
        },
    };

    var chart = new ApexCharts(document.querySelector("#area-chart"), options);
    chart.render();
}
