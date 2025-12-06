import ApexCharts from "apexcharts";
import { getTransactions } from "./api";

const transactions = await getTransactions();

export async function renderAreaChart() {
    let transactions;
    try {
        transactions = await getTransactions();
    } catch (error) {
        console.error("Error loading chart data:", error);
        return;
    }

    var options = {
        series: [
            {
                name: transactions.series[0].name,
                data: transactions.series[0].data,
            },
            {
                name: transactions.series[1].name,
                data: transactions.series[1].data,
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
