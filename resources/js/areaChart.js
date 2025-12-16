import ApexCharts from "apexcharts";
import { getTransactionHistory } from "./api";

export function renderAreaChart(history, selector) {
    var options = {
        series: [
            {
                name: history.series[0].name,
                data: history.series[0].data,
            },
            {
                name: history.series[1].name,
                data: history.series[1].data,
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
            min: history.startOfMonth,
            max: history.endOfMonth,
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

    var chart = new ApexCharts(document.querySelector(selector), options);
    chart.render();
}
